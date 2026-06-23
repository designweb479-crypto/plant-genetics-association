<!DOCTYPE html>
<?php
require_once 'security.php';
session_regenerate_id(true);
header('Cache-Control: no-store, no-cache, must-revalidate, post-check=0, pre-check=0');
header('Expires: Sat, 26 Jul 1997 05:00:00 GMT');
header('Pragma: no-cache');
$errors = $_SESSION['signup_errors'] ?? [];
$old = $_SESSION['signup_data'] ?? [];
unset($_SESSION['signup_errors'], $_SESSION['signup_data']);
?>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8" />
    <title>ثبت نام | انجمن تولید و ژنتیک گیاهی</title>
    <meta name="description" content="عضو انجمن تولید و ژنتیک گیاهی شوید" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link rel="stylesheet" href="style.css">
    <link href="https://cdn.jsdelivr.net/gh/rastikerdar/vazirmatn@v33.003/Vazirmatn-font-face.css" rel="stylesheet" type="text/css" />
    <link rel="icon" type="image/png" href="images/dna-logo.png">
    <link rel="manifest" href="/manifest.json">
    <meta name="theme-color" content="#2ecc71">
    <style>
        .auth-page {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 120px 20px 60px;
        }
        .auth-box {
            max-width: 500px;
            width: 100%;
            background: rgba(2,10,5,0.9);
            border-radius: 24px;
            padding: 40px 35px;
            border: 1px solid rgba(46,204,113,0.3);
            backdrop-filter: blur(10px);
        }
        .auth-box h1 {
            text-align: center;
            font-size: 28px;
            margin-bottom: 8px;
            background: linear-gradient(135deg, #2ecc71, #3498db);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }
        .auth-box .subtitle {
            text-align: center;
            opacity: 0.7;
            margin-bottom: 30px;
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
        .form-group input, .form-group select {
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
        .form-group input:focus, .form-group select:focus {
            outline: none;
            border-color: #2ecc71;
            box-shadow: 0 0 0 3px rgba(46,204,113,0.2);
        }
        .form-group input::placeholder {
            color: rgba(255,255,255,0.3);
        }
        .form-group select option {
            background: #0a1a0e;
        }
        .form-check {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 15px 0;
        }
        .form-check input[type="checkbox"] {
            width: 18px;
            height: 18px;
            accent-color: #2ecc71;
        }
        .form-check label {
            font-size: 13px;
            opacity: 0.8;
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
        }
        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 25px rgba(46,204,113,0.4);
        }
        .auth-switch {
            text-align: center;
            margin-top: 20px;
            font-size: 14px;
            opacity: 0.8;
        }
        .auth-switch a {
            color: #2ecc71;
            font-weight: 600;
        }
        .auth-switch a:hover {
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
        .note-text {
            font-size: 11px;
            opacity: 0.5;
            margin-top: 5px;
            display: block;
        }
        @media (max-width: 600px) {
            .auth-box { padding: 25px 20px; }
            .auth-box h1 { font-size: 24px; }
        }
    </style>
    <script>
        history.pushState(null, null, location.href);
        window.onpopstate = function () { history.go(1); };
        document.addEventListener('contextmenu', function(e) { e.preventDefault(); return false; });
        document.addEventListener('keydown', function(e) {
            if (e.key === 'F12' || (e.ctrlKey && e.shiftKey && (e.key === 'I' || e.key === 'J')) || (e.ctrlKey && e.key === 'U')) {
                e.preventDefault();
                return false;
            }
        });
        setInterval(function() {
            var before = new Date();
            debugger;
            var after = new Date();
            if (after - before > 100) {
                document.body.innerHTML = '<h1 style="text-align:center; margin-top:50px;">🔒 دسترسی غیرمجاز!</h1>';
                alert('دسترسی به ابزار توسعه ممنوع است!');
            }
        }, 1000);
    </script>
</head>
<body>
    <?php include 'header.php'; ?>
    
    <div class="auth-page">
        <div class="auth-box">
            <h1>🧬 ثبت نام</h1>
            <p class="subtitle">به جمع ما بپیوندید</p>
            
            <?php if(!empty($errors)): ?>
                <div class="error-box">
                    <?php foreach($errors as $error): ?>
                        <p>❌ <?php echo htmlspecialchars($error); ?></p>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
            
            <form action="signup_process.php" method="post">
                <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
                
                <div class="form-group">
                    <label>نام و نام خانوادگی</label>
                    <input type="text" name="fullname" placeholder="نام کامل خود را وارد کنید" value="<?php echo htmlspecialchars($old['fullname'] ?? ''); ?>" required>
                </div>
                
                <div class="form-group">
                    <label>نام کاربری</label>
                    <input type="text" name="username" placeholder="نام کاربری دلخواه" value="<?php echo htmlspecialchars($old['username'] ?? ''); ?>" required>
                </div>
                
                <div class="form-group">
                    <label>ایمیل</label>
                    <input type="email" name="email" placeholder="example@email.com" value="<?php echo htmlspecialchars($old['email'] ?? ''); ?>" required>
                </div>
                
                <div class="form-group">
                    <label>شماره تلفن همراه</label>
                    <input type="tel" name="phone" placeholder="مثال: 09123456789" value="<?php echo htmlspecialchars($old['phone'] ?? ''); ?>" required>
                </div>
                
                <div class="form-group">
                    <label>رمز عبور</label>
                    <input type="password" name="password" placeholder="حداقل ۸ کاراکتر" required>
                </div>
                
                <div class="form-group">
                    <label>تکرار رمز عبور</label>
                    <input type="password" name="password_confirm" placeholder="رمز عبور را دوباره وارد کنید" required>
                </div>
                
                <div class="form-group">
                    <label>سوال امنیتی</label>
                    <select name="security_question" required>
                        <option value="">یک سوال انتخاب کنید</option>
                        <option value="نام مادر شما چیست؟">نام مادر شما چیست؟</option>
                        <option value="نام پدر شما چیست؟">نام پدر شما چیست؟</option>
                        <option value="شهر محل تولد شما؟">شهر محل تولد شما؟</option>
                        <option value="نام اولین مدرسه‌تان؟">نام اولین مدرسه‌تان؟</option>
                        <option value="نام بهترین دوست شما؟">نام بهترین دوست شما؟</option>
                        <option value="مدل اولین موبایلتان؟">مدل اولین موبایلتان؟</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>پاسخ سوال امنیتی</label>
                    <input type="text" name="security_answer" placeholder="پاسخ را وارد کنید" required>
                    <span class="note-text">این پاسخ برای بازیابی رمز استفاده می‌شود</span>
                </div>
                
                <div class="form-check">
                    <input type="checkbox" name="terms" required id="terms">
                    <label for="terms">قوانین و مقررات انجمن را می‌پذیرم</label>
                </div>
                
                <button type="submit" class="btn-submit">ثبت نام</button>
            </form>
            
            <p class="auth-switch">قبلاً ثبت نام کرده‌اید؟ <a href="sign-in.php">ورود</a></p>
        </div>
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