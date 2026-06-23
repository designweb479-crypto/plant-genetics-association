<?php
require_once 'security.php';
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: sign-in.php');
    exit;
}

$user_id = $_SESSION['user_id'];

$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>داشبورد | انجمن تولید و ژنتیک گیاهی</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="style.css">
    <link href="https://cdn.jsdelivr.net/gh/rastikerdar/vazirmatn@v33.003/Vazirmatn-font-face.css" rel="stylesheet">
    <link rel="icon" type="image/png" href="images/dna-logo.png">
    <link rel="manifest" href="/manifest.json">
    <meta name="theme-color" content="#2ecc71">
    <style>
        .dashboard-container {
            max-width: 900px;
            margin: 120px auto 60px;
            padding: 0 20px;
        }
        .welcome-box {
            background: linear-gradient(135deg, rgba(46,204,113,0.15), rgba(52,152,219,0.1));
            border-radius: 24px;
            padding: 30px;
            border: 1px solid rgba(46,204,113,0.3);
            margin-bottom: 30px;
        }
        .welcome-box h1 {
            font-size: 28px;
            margin-bottom: 10px;
            background: linear-gradient(135deg, #2ecc71, #3498db);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }
        .welcome-box p {
            opacity: 0.7;
        }
        .profile-card {
            background: rgba(2,10,5,0.7);
            border-radius: 20px;
            padding: 25px;
            border: 1px solid rgba(46,204,113,0.2);
            display: flex;
            align-items: center;
            gap: 25px;
            flex-wrap: wrap;
        }
        .profile-avatar {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            border: 3px solid #2ecc71;
            overflow: hidden;
            flex-shrink: 0;
        }
        .profile-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .profile-avatar .placeholder {
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, #2ecc71, #3498db);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 40px;
        }
        .profile-info {
            flex: 1;
        }
        .profile-info h2 {
            font-size: 22px;
            margin-bottom: 5px;
        }
        .profile-info .email {
            opacity: 0.6;
            font-size: 14px;
        }
        .profile-info .bio {
            opacity: 0.8;
            font-size: 14px;
            margin-top: 8px;
        }
        .profile-actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-top: 15px;
        }
        .btn-outline {
            padding: 8px 20px;
            border-radius: 30px;
            border: 1px solid #2ecc71;
            color: #2ecc71;
            text-decoration: none;
            transition: 0.3s;
            font-size: 14px;
        }
        .btn-outline:hover {
            background: #2ecc71;
            color: #fff;
        }
        .btn-primary {
            padding: 8px 20px;
            border-radius: 30px;
            border: none;
            background: linear-gradient(135deg, #2ecc71, #3498db);
            color: #fff;
            text-decoration: none;
            transition: 0.3s;
            font-size: 14px;
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(46,204,113,0.3);
        }
        @media (max-width: 600px) {
            .profile-card {
                flex-direction: column;
                text-align: center;
            }
            .profile-actions {
                justify-content: center;
            }
            .welcome-box h1 {
                font-size: 22px;
            }
        }
    </style>
</head>
<body>
    <?php include 'header.php'; ?>
    
    <div class="dashboard-container">
        <div class="welcome-box">
            <h1>🧬 خوش آمدی، <?php echo htmlspecialchars($user['fullname']); ?>!</h1>
            <p>به پنل کاربری انجمن تولید و ژنتیک گیاهی خوش آمدی.</p>
        </div>
        
        <div class="profile-card">
            <div class="profile-avatar">
                <?php if($user['profile_image'] && file_exists($user['profile_image'])): ?>
                    <img src="<?php echo $user['profile_image']; ?>" alt="پروفایل">
                <?php else: ?>
                    <div class="placeholder">🧬</div>
                <?php endif; ?>
            </div>
            <div class="profile-info">
                <h2><?php echo htmlspecialchars($user['fullname']); ?></h2>
                <div class="email">📧 <?php echo htmlspecialchars($user['email']); ?></div>
                <?php if($user['bio']): ?>
                    <div class="bio">📝 <?php echo htmlspecialchars($user['bio']); ?></div>
                <?php endif; ?>
                <div class="profile-actions">
                    <a href="edit-profile.php" class="btn-outline">✏️ ویرایش پروفایل</a>
                    <a href="members.php" class="btn-primary">👥 اعضای انجمن</a>
                    <a href="ai.php" class="btn-primary" style="background: linear-gradient(135deg, #3498db, #2ecc71);">🧠 هوش مصنوعی</a>
                </div>
            </div>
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