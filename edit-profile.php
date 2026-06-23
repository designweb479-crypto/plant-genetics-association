<?php
require_once 'security.php';
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: sign-in.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$success = '';
$error = '';

$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = trim($_POST['fullname']);
    $username = trim($_POST['username']);
    $phone = trim($_POST['phone']);
    $bio = trim($_POST['bio']);
    
    $profile_image = $user['profile_image'];
    if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] === UPLOAD_ERR_OK) {
        $upload_dir = 'uploads/profiles/';
        if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);
        if ($profile_image && file_exists($profile_image)) unlink($profile_image);
        $ext = pathinfo($_FILES['profile_image']['name'], PATHINFO_EXTENSION);
        $filename = 'user_' . $user_id . '_' . time() . '.' . $ext;
        $upload_path = $upload_dir . $filename;
        if (move_uploaded_file($_FILES['profile_image']['tmp_name'], $upload_path)) {
            $profile_image = $upload_path;
        }
    }
    
    if ($username !== $user['username']) {
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE username = ? AND id != ?");
        $stmt->execute([$username, $user_id]);
        if ($stmt->fetchColumn() > 0) {
            $error = '❌ این نام کاربری قبلاً ثبت شده است';
        }
    }
    
    if (empty($error)) {
        $stmt = $pdo->prepare("UPDATE users SET fullname = ?, username = ?, phone = ?, bio = ?, profile_image = ?, profile_completed = 1 WHERE id = ?");
        $stmt->execute([$fullname, $username, $phone, $bio, $profile_image, $user_id]);
        
        $_SESSION['user_name'] = $fullname;
        $success = 'پروفایل شما با موفقیت به‌روزرسانی شد.';
        
        header('Location: edit-profile.php?success=1');
        exit;
    }
}

if (isset($_GET['success'])) {
    $success = 'پروفایل شما با موفقیت به‌روزرسانی شد.';
}
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تکمیل پروفایل | انجمن تولید و ژنتیک گیاهی</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="style.css">
    <link href="https://cdn.jsdelivr.net/gh/rastikerdar/vazirmatn@v33.003/Vazirmatn-font-face.css" rel="stylesheet">
    <link rel="icon" type="image/png" href="images/dna-logo.png">
    <link rel="manifest" href="/manifest.json">
    <meta name="theme-color" content="#2ecc71">
    <style>
        .edit-container {
            max-width: 600px;
            margin: 120px auto 60px;
            background: rgba(2,10,5,0.9);
            border-radius: 24px;
            padding: 35px;
            border: 1px solid rgba(46,204,113,0.3);
        }
        .edit-container h2 {
            text-align: center;
            margin-bottom: 25px;
            font-size: 28px;
            background: linear-gradient(135deg, #2ecc71, #3498db);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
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
        .form-group input, .form-group textarea {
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
        .form-group input:focus, .form-group textarea:focus {
            outline: none;
            border-color: #2ecc71;
            box-shadow: 0 0 0 3px rgba(46,204,113,0.2);
        }
        .form-group textarea {
            min-height: 100px;
            resize: vertical;
        }
        .profile-image-wrapper {
            text-align: center;
            margin-bottom: 25px;
        }
        .profile-image-preview {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            margin-bottom: 15px;
            border: 3px solid #2ecc71;
            box-shadow: 0 0 20px rgba(46,204,113,0.3);
        }
        .file-input-label {
            display: inline-block;
            background: rgba(46,204,113,0.2);
            border: 1px solid rgba(46,204,113,0.5);
            border-radius: 25px;
            padding: 8px 20px;
            font-size: 13px;
            cursor: pointer;
            transition: 0.3s;
        }
        .file-input-label:hover {
            background: rgba(46,204,113,0.4);
        }
        input[type="file"] {
            display: none;
        }
        .btn-save {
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
        .btn-save:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 25px rgba(46,204,113,0.4);
        }
        .btn-back {
            display: block;
            text-align: center;
            margin-top: 15px;
            color: #3498db;
            text-decoration: none;
        }
        .btn-back:hover {
            text-decoration: underline;
        }
        .success-msg {
            background: rgba(46,204,113,0.15);
            border: 1px solid #2ecc71;
            border-radius: 12px;
            padding: 12px 18px;
            margin-bottom: 20px;
            color: #8affab;
            text-align: center;
        }
        .error-msg {
            background: rgba(255,80,100,0.15);
            border: 1px solid #ff5a78;
            border-radius: 12px;
            padding: 12px 18px;
            margin-bottom: 20px;
            color: #ff8fab;
            text-align: center;
        }
        .note-text {
            font-size: 11px;
            opacity: 0.5;
            margin-top: 5px;
            display: block;
        }
        @media (max-width: 600px) {
            .edit-container { padding: 20px; margin: 100px 15px 40px; }
            .edit-container h2 { font-size: 22px; }
            .profile-image-preview { width: 100px; height: 100px; }
        }
    </style>
</head>
<body>
    <?php include 'header.php'; ?>
    
    <div class="edit-container">
        <h2>🧬 تکمیل پروفایل</h2>
        
        <?php if($success): ?>
            <div class="success-msg">✅ <?php echo $success; ?></div>
        <?php endif; ?>
        <?php if($error): ?>
            <div class="error-msg"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <form method="post" enctype="multipart/form-data">
            <div class="profile-image-wrapper">
                <?php if($user['profile_image'] && file_exists($user['profile_image'])): ?>
                    <img src="<?php echo $user['profile_image']; ?>" class="profile-image-preview" id="profilePreview" alt="پروفایل">
                <?php else: ?>
                    <img src="images/default-avatar.png" class="profile-image-preview" id="profilePreview" alt="پروفایل">
                <?php endif; ?>
                <div>
                    <label class="file-input-label">
                        📷 انتخاب عکس پروفایل
                        <input type="file" name="profile_image" accept="image/*" onchange="previewImage(this)">
                    </label>
                </div>
            </div>
            
            <div class="form-group">
                <label>نام و نام خانوادگی</label>
                <input type="text" name="fullname" value="<?php echo htmlspecialchars($user['fullname']); ?>" required>
            </div>
            
            <div class="form-group">
                <label>نام کاربری</label>
                <input type="text" name="username" value="<?php echo htmlspecialchars($user['username']); ?>" required>
            </div>
            
            <div class="form-group">
                <label>شماره تلفن همراه</label>
                <input type="tel" name="phone" value="<?php echo htmlspecialchars($user['phone']); ?>" placeholder="مثال: 09123456789">
            </div>
            
            <div class="form-group">
                <label>درباره من (بیوگرافی)</label>
                <textarea name="bio" placeholder="کمی درباره خودتان بنویسید..."><?php echo htmlspecialchars($user['bio'] ?? ''); ?></textarea>
                <span class="note-text">این متن در پروفایل شما نمایش داده می‌شود</span>
            </div>
            
            <button type="submit" class="btn-save">💾 ذخیره تغییرات</button>
            <a href="dashboard.php" class="btn-back">← بازگشت به داشبورد</a>
        </form>
    </div>
    
    <div id="stars-container"></div>
    <?php include 'footer.php'; ?>
    
    <script>
        function previewImage(input) {
            const preview = document.getElementById('profilePreview');
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                }
                reader.readAsDataURL(input.files[0]);
            }
        }
        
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