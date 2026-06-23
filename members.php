<?php
require_once 'security.php';
require_once 'config.php';
header('Cache-Control: no-store, no-cache, must-revalidate, post-check=0, pre-check=0');
header('Expires: Sat, 26 Jul 1997 05:00:00 GMT');
header('Pragma: no-cache');

// دریافت همه اعضا
$stmt = $pdo->query("SELECT * FROM members ORDER BY is_main DESC, created_at DESC");
$members = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    
    <!-- ============================================================ -->
    <!--                  متا تگ‌های سئو (SEO)                          -->
    <!-- ============================================================ -->
    
    <title>اعضای انجمن تولید و ژنتیک گیاهی | معرفی اعضای علمی</title>
    
    <meta name="description" content="لیست کامل اعضای انجمن تولید و ژنتیک گیاهی شامل اساتید، پژوهشگران و دانشجویان فعال در حوزه ژنتیک مولکولی، اصلاح نباتات و بیوتکنولوژی گیاهی.">
    
    <meta name="keywords" content="اعضای انجمن تولید و ژنتیک گیاهی, اعضای علمی, پژوهشگران گیاهی, اساتید ژنتیک, دانشجویان ژنتیک گیاهی, انجمن علمی, plant genetics members">
    
    <meta name="robots" content="index, follow">
    
    <link rel="canonical" href="https://plantgenoteamgau.ir/members.php">
    
    <!-- ============================================================ -->
    <!--             متا تگ‌های Open Graph (شبکه‌های اجتماعی)          -->
    <!-- ============================================================ -->
    
    <meta property="og:title" content="اعضای انجمن تولید و ژنتیک گیاهی | معرفی اعضای علمی">
    <meta property="og:description" content="لیست کامل اعضای انجمن تولید و ژنتیک گیاهی شامل اساتید، پژوهشگران و دانشجویان فعال در حوزه ژنتیک مولکولی، اصلاح نباتات و بیوتکنولوژی گیاهی.">
    <meta property="og:image" content="https://plantgenoteamgau.ir/images/logo_of_anjoman.png">
    <meta property="og:url" content="https://plantgenoteamgau.ir/members.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="انجمن تولید و ژنتیک گیاهی">
    <meta property="og:locale" content="fa_IR">
    
    <!-- ============================================================ -->
    <!--                  متا تگ‌های Twitter Card                      -->
    <!-- ============================================================ -->
    
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="اعضای انجمن تولید و ژنتیک گیاهی | معرفی اعضای علمی">
    <meta name="twitter:description" content="لیست کامل اعضای انجمن تولید و ژنتیک گیاهی شامل اساتید، پژوهشگران و دانشجویان فعال در حوزه ژنتیک مولکولی، اصلاح نباتات و بیوتکنولوژی گیاهی.">
    <meta name="twitter:image" content="https://plantgenoteamgau.ir/images/logo_of_anjoman.png">
    
    <!-- ============================================================ -->
    <!--                  JSON-LD (داده‌های ساختاریافته)               -->
    <!-- ============================================================ -->
    
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "WebPage",
        "name": "اعضای انجمن تولید و ژنتیک گیاهی",
        "description": "لیست کامل اعضای انجمن تولید و ژنتیک گیاهی",
        "url": "https://plantgenoteamgau.ir/members.php",
        "about": {
            "@type": "Organization",
            "name": "انجمن تولید و ژنتیک گیاهی",
            "logo": "https://plantgenoteamgau.ir/images/logo_of_anjoman.png"
        }
    }
    </script>
    
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link rel="stylesheet" href="style.css">
    <link href="https://cdn.jsdelivr.net/gh/rastikerdar/vazirmatn@v33.003/Vazirmatn-font-face.css" rel="stylesheet" type="text/css" />
    <link rel="icon" type="image/png" href="images/logo_of_anjoman.png">
    <link rel="manifest" href="/manifest.json">
    <meta name="theme-color" content="#2ecc71">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <style>
        .members-page {
            max-width: 1200px;
            margin: 0 auto;
            padding: 140px 20px 60px;
        }
        .page-header {
            text-align: center;
            margin-bottom: 50px;
        }
        .page-header h1 {
            font-size: 36px;
            background: linear-gradient(135deg, #2ecc71, #3498db);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            margin-bottom: 10px;
        }
        .page-header p {
            opacity: 0.7;
            font-size: 16px;
        }
        .members-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 25px;
        }
        .member-card {
            background: rgba(2,10,5,0.7);
            backdrop-filter: blur(10px);
            border-radius: 24px;
            padding: 25px 20px;
            text-align: center;
            border: 1px solid rgba(46,204,113,0.2);
            transition: all 0.4s ease;
            position: relative;
            overflow: hidden;
        }
        .member-card.main-member {
            border-color: rgba(46,204,113,0.5);
            box-shadow: 0 0 30px rgba(46,204,113,0.1);
        }
        .member-card.main-member::before {
            content: "⭐ عضو اصلی";
            position: absolute;
            top: 10px;
            left: 10px;
            background: linear-gradient(135deg, #2ecc71, #3498db);
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 10px;
            color: #fff;
            font-weight: bold;
        }
        .member-card:hover {
            transform: translateY(-8px);
            border-color: rgba(52,152,219,0.6);
            box-shadow: 0 10px 40px rgba(46,204,113,0.2);
        }
        .member-avatar {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            margin: 0 auto 15px;
            border: 3px solid #2ecc71;
            overflow: hidden;
            position: relative;
        }
        .member-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .member-avatar .avatar-placeholder {
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, #2ecc71, #3498db);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 48px;
            color: #fff;
        }
        .member-name {
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 5px;
            color: #2ecc71;
        }
        .member-role {
            font-size: 14px;
            opacity: 0.8;
            margin-bottom: 5px;
            color: #3498db;
        }
        .member-year {
            font-size: 13px;
            opacity: 0.5;
        }
        .member-bio {
            font-size: 13px;
            opacity: 0.7;
            margin-top: 10px;
            padding-top: 10px;
            border-top: 1px solid rgba(46,204,113,0.1);
            line-height: 1.6;
        }
        .empty-state {
            text-align: center;
            padding: 60px;
            background: rgba(2,10,5,0.5);
            border-radius: 24px;
        }
        @media (max-width: 992px) {
            .members-grid {
                grid-template-columns: repeat(3, 1fr);
            }
        }
        @media (max-width: 768px) {
            .members-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            .page-header h1 {
                font-size: 28px;
            }
        }
        @media (max-width: 480px) {
            .members-grid {
                grid-template-columns: 1fr;
            }
            .member-avatar {
                width: 100px;
                height: 100px;
            }
            .members-page {
                padding: 120px 15px 40px;
            }
        }
        .reveal {
            opacity: 0;
            transform: translateY(40px);
            transition: opacity 0.9s ease, transform 0.9s ease;
        }
        .reveal.active {
            opacity: 1;
            transform: translateY(0);
        }
    </style>
</head>
<body>
    <?php include 'header.php'; ?>
    
    <main class="members-page">
        <div class="page-header reveal">
            <h1>🧬 اعضای انجمن</h1>
            <p>لیست اعضای محترم انجمن تولید و ژنتیک گیاهی</p>
        </div>
        
        <?php if(empty($members)): ?>
            <div class="empty-state">
                <p style="font-size: 48px; margin-bottom: 20px;">🧬</p>
                <p>هنوز عضوی ثبت نشده است.</p>
            </div>
        <?php else: ?>
            <div class="members-grid">
                <?php foreach($members as $member): ?>
                    <div class="member-card <?php echo $member['is_main'] ? 'main-member' : ''; ?> reveal">
                        <div class="member-avatar">
                            <?php if($member['image'] && file_exists($member['image'])): ?>
                                <img src="<?php echo $member['image']; ?>" alt="<?php echo htmlspecialchars($member['name']); ?>">
                            <?php else: ?>
                                <div class="avatar-placeholder">🧬</div>
                            <?php endif; ?>
                        </div>
                        <div class="member-name"><?php echo htmlspecialchars($member['name']); ?></div>
                        <div class="member-role"><?php echo htmlspecialchars($member['role']); ?></div>
                        <div class="member-year">ورود: <?php echo htmlspecialchars($member['entry_year']); ?></div>
                        <?php if($member['bio']): ?>
                            <div class="member-bio"><?php echo htmlspecialchars(mb_substr($member['bio'], 0, 80)) . '...'; ?></div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </main>
    
    <div id="stars-container"></div>
    <?php include 'footer.php'; ?>
    
    <script>
        const revealItems = document.querySelectorAll(".reveal");
        if ("IntersectionObserver" in window) {
            const observer = new IntersectionObserver((entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) entry.target.classList.add("active");
                });
            }, { threshold: 0.15 });
            revealItems.forEach((el) => observer.observe(el));
        } else {
            revealItems.forEach((el) => el.classList.add("active"));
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