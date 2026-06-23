<!DOCTYPE html>
<?php
require_once 'security.php';
require_once 'config.php';

$error = '';
$success = '';
$step = $_GET['step'] ?? 'email';

// مرحله ۱: دریافت ایمیل
if ($step === 'email' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize_input($_POST['email']);
    
    if (empty($email)) {
        $error = '❌ لطفاً ایمیل خود را وارد کنید';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = '❌ ایمیل معتبر نیست';
    } else {
        $stmt = $pdo->prepare("SELECT id, fullname, security_question FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        
        if ($user && $user['security_question']) {
            $_SESSION['reset_email'] = $email;
            $_SESSION['reset_user_id'] = $user['id'];
            $_SESSION['reset_user_name'] = $user['fullname'];
            $_SESSION['reset_question'] = $user['security_question'];
            header('Location: forgot-password.php?step=question');
            exit;
        } else {
            $error = '❌ این ایمیل در سیستم ثبت نشده است یا سوال امنیتی ندارد';
        }
    }
}

// مرحله ۲: پاسخ سوال امنیتی
if ($step === 'question' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $answer = trim($_POST['security_answer']);
    $user_id = $_SESSION['reset_user_id'] ?? 0;
    
    if (empty($answer)) {
        $error = '❌ لطفاً پاسخ سوال امنیتی را وارد کنید';
    } else {
        $stmt = $pdo->prepare("SELECT security_answer FROM users WHERE id = ?");
        $stmt->execute([$user_id]);
        $user = $stmt->fetch();
        
        if ($user && password_verify($answer, $user['security_answer'])) {
            $_SESSION['can_reset'] = true;
            header('Location: forgot-password.php?step=reset');
            exit;
        } else {
            $error = '❌ پاسخ سوال امنیتی اشتباه است';
            // ثبت تلاش ناموفق برای امنیت
            $ip = $_SERVER['REMOTE_ADDR'];
            $stmt = $pdo->prepare("INSERT INTO login_attempts (email, ip) VALUES (?, ?)");
            $stmt->execute([$_SESSION['reset_email'] ?? '', $ip]);
        }
    }
}

// مرحله ۳: تنظیم رمز جدید
if ($step === 'reset' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $new_password = $_POST['password'];
    $confirm_password = $_POST['password_confirm'];
    
    if (strlen($new_password) < 8) {
        $error = '❌ رمز عبور باید حداقل ۸ کاراکتر باشد';
    } elseif ($new_password !== $confirm_password) {
        $error = '❌ رمز عبور و تکرار آن مطابقت ندارند';
    } else {
        $hashed = password_hash($new_password, PASSWORD_DEFAULT);
        $user_id = $_SESSION['reset_user_id'];
        
        $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
        $stmt->execute([$hashed, $user_id]);
        
        // پاک کردن سشن‌ها
        unset($_SESSION['reset_email']);
        unset($_SESSION['reset_user_id']);
        unset($_SESSION['reset_user_name']);
        unset($_SESSION['reset_question']);
        unset($_SESSION['can_reset']);
        
        $_SESSION['login_message'] = '✅ رمز عبور با موفقیت تغییر کرد. وارد شوید.';
        header('Location: sign-in.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>بازیابی رمز عبور | انجمن تولید و ژنتیک گیاهی</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="style.css">
    <link href="https://cdn.jsdelivr.net/gh/rastikerdar/vazirmatn@v33.003/Vazirmatn-font-face.css" rel="stylesheet">
    <link rel="icon" type="image/png" href="images/dna-logo.png">
    <link rel="manifest" href="/manifest.json">
    <meta name="theme-color" content="#2ecc71">
    <style>
        .forgot-container {
            max-width: 500px;
            margin: 150px auto 60px;
            padding: 35px;
            background: rgba(2,10,5,0.9);
            border-radius: 24px;
            border: 1px solid rgba(46,204,113,0.3);
            backdrop-filter: blur(10px);
        }
        .forgot-container h2 {
            text-align: center;
            font-size: 28px;
            margin-bottom: 8px;
            background: linear-gradient(135deg, #2ecc71, #3498db);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }
        .forgot-container .subtitle {
            text-align: center;
            opacity: 0.7;
            margin-bottom: 25px;
            font-size: 14px;
        }
        .form-group {
            margin-bottom: 18px;
        }
        .form-group label {
            display: block;
            margin-bottom: 6px;
            font-size: 13px;
            font-weight: 500;
            color: #b8f0d0;
        }
        .form-group input {
            width: 100%;
            padding: 12px 16px;
            border-radius: 12px;
            border: 1px solid rgba(46,204,113,0.3);
            background: rgba(3,10,6,0.8);
            color: #fff;
            font-size: 14px;
            transition: 0.3s;
            font-family: 'Vazirmatn', sans-serif;
        }
        .form-group input:focus {
            outline: none;
            border-color: #2ecc71;
            box-shadow: 0 0 0 3px rgba(46,204,113,0.2);
        }
        .form-group input::placeholder {
            color: rgba(255,255,255,0.3);
        }
        .btn-submit {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 30px;
            background: linear-gradient(135deg, #2ecc71, #3498db);
            color: #fff;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
            font-family: 'Vazirmatn', sans-serif;
            margin-top: 10px;
        }
        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 25px rgba(46,204,113,0.4);
        }
        .btn-back {
            display: block;
            text-align: center;
            margin-top: 15px;
            color: #3498db;
            text-decoration: none;
            font-size: 14px;
        }
        .btn-back:hover {
            text-decoration: underline;
        }
        .error-box {
            background: rgba(255,80,100,0.15);
            border: 1px solid #ff5a78;
            border-radius: 12px;
            padding: 12px 18px;
            margin-bottom: 20px;
        }
        .error-box p {
            color: #ff8fab;
            margin: 4px 0;
            font-size: 13px;
        }
        .success-box {
            background: rgba(46,204,113,0.15);
            border: 1px solid #2ecc71;
            border-radius: 12px;
            padding: 12px 18px;
            margin-bottom: 20px;
            color: #8affab;
            text-align: center;
        }
        .question-box {
            background: rgba(46,204,113,0.1);
            border: 1px solid rgba(46,204,113,0.3);
            border-radius: 12px;
            padding: 15px;
            margin-bottom: 20px;
            text-align: center;
        }
        .question-box strong {
            color: #2ecc71;
            font-size: 16px;
        }
        .question-box .user-name {
            color: #3498db;
            font-weight: bold;
        }
        @media (max-width: 600px) {
            .forgot-container {
                padding: 25px 20px;
                margin: 120px 15px 40px;
            }
            .forgot-container h2 {
                font-size: 22px;
            }
        }
    </style>
</head>
<body>
    <?php include 'header.php'; ?>
    
    <div class="forgot-container">
        <?php if ($step === 'email') { ?>
            <h2>🔑 بازیابی رمز عبور</h2>
            <p class="subtitle">ایمیل خود را وارد کنید</p>
            
            <?php if($error): ?>
                <div class="error-box"><p>❌ <?php echo $error; ?></p></div>
            <?php endif; ?>
            
            <form method="post">
                <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
                <div class="form-group">
                    <label>ایمیل</label>
                    <input type="email" name="email" placeholder="example@email.com" required>
                </div>
                <button type="submit" class="btn-submit">ادامه</button>
                <a href="sign-in.php" class="btn-back">← بازگشت به صفحه ورود</a>
            </form>
            
        <?php } elseif ($step === 'question') { ?>
            <h2>🔐 تأیید هویت</h2>
            <p class="subtitle"><?php echo htmlspecialchars($_SESSION['reset_user_name'] ?? 'کاربر'); ?> عزیز</p>
            
            <?php if($error): ?>
                <div class="error-box"><p>❌ <?php echo $error; ?></p></div>
            <?php endif; ?>
            
            <div class="question-box">
                <p>سوال امنیتی:</p>
                <strong><?php echo htmlspecialchars($_SESSION['reset_question']); ?></strong>
            </div>
            
            <form method="post">
                <div class="form-group">
                    <label>پاسخ خود را وارد کنید</label>
                    <input type="text" name="security_answer" placeholder="پاسخ سوال امنیتی" required>
                </div>
                <button type="submit" class="btn-submit">تأیید پاسخ</button>
                <a href="sign-in.php" class="btn-back">← بازگشت به صفحه ورود</a>
            </form>
            
        <?php } elseif ($step === 'reset') { ?>
            <h2>🔑 تنظیم رمز جدید</h2>
            <p class="subtitle"><?php echo htmlspecialchars($_SESSION['reset_user_name'] ?? 'کاربر'); ?> عزیز، رمز جدید خود را وارد کنید</p>
            
            <?php if($error): ?>
                <div class="error-box"><p>❌ <?php echo $error; ?></p></div>
            <?php endif; ?>
            
            <form method="post">
                <div class="form-group">
                    <label>رمز عبور جدید</label>
                    <input type="password" name="password" placeholder="حداقل ۸ کاراکتر" required>
                </div>
                <div class="form-group">
                    <label>تکرار رمز عبور</label>
                    <input type="password" name="password_confirm" placeholder="رمز را دوباره وارد کنید" required>
                </div>
                <button type="submit" class="btn-submit">تغییر رمز عبور</button>
                <a href="sign-in.php" class="btn-back">← بازگشت به صفحه ورود</a>
            </form>
            
        <?php } else { ?>
            <div class="error-box">
                <p>❌ مرحله نامعتبر</p>
            </div>
            <a href="sign-in.php" class="btn-back">← بازگشت به صفحه ورود</a>
        <?php } ?>
    </div>
    
    <div id="stars-container"></div>
    <?php include 'footer.php'; ?>
    
    <script>
        const container = document.getElementById("stars-container");
        const isMobile = /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent);
        if (!isMobile) {
            function createStar() {
                const star = document.createElement("div");
                star.classList.add("star");
                const size = Math.random() * 2 + 1;
                star.style.width = size + "px";
                star.style.height = size + "px";
                star.style.left = Math.random() * 100 + "vw";
                star.style.top = "100vh";
                const duration = Math.random() * 6 + 4;
                star.style.animationDuration = duration + "s";
                container.appendChild(star);
                setTimeout(() => star.remove(), duration * 1000);
            }
            function createSpark() {
                const spark = document.createElement("div");
                spark.classList.add("spark");
                spark.style.left = Math.random() * 100 + "vw";
                spark.style.top = Math.random() * 100 + "vh";
                container.appendChild(spark);
                setTimeout(() => spark.remove(), 1200);
            }
            setInterval(createStar, 120);
            setInterval(createSpark, 600);
        } else {
            if (container) container.style.display = 'none';
        }
    </script>
</body>
</html>