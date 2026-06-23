<!DOCTYPE html>
<?php
require_once 'security.php';
require_once 'config.php';
header('Cache-Control: no-store, no-cache, must-revalidate, post-check=0, pre-check=0');
header('Expires: Sat, 26 Jul 1997 05:00:00 GMT');
header('Pragma: no-cache');

// دریافت ۳ عضو اصلی
$stmt = $pdo->query("SELECT * FROM members WHERE is_main = 1 ORDER BY id LIMIT 3");
$main_members = $stmt->fetchAll();

// دریافت آخرین پوسترها (۴ عدد)
$stmt = $pdo->query("SELECT * FROM posters ORDER BY created_at DESC LIMIT 4");
$latest_posters = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="google-site-verification" content="h8nQeIjYwDcJxOU6jqObP7zbrUnG6s90BP8YvPVoAgQ" />
    
    <!-- ============================================================ -->
    <!--                  متا تگ‌های سئو (SEO)                          -->
    <!-- ============================================================ -->
    
    <title>انجمن تولید و ژنتیک گیاهی | مرجع تخصصی علوم گیاهی</title>
    
    <meta name="description" content="انجمن علمی تولید و ژنتیک گیاهی، بستری برای تبادل دانش، پژوهش و نوآوری در حوزه ژنتیک مولکولی، اصلاح نباتات، بیوتکنولوژی و تولید محصولات کشاورزی.">
    
    <meta name="keywords" content="انجمن تولید و ژنتیک گیاهی, ژنتیک گیاهی, تولید گیاهی, اصلاح نباتات, بیوتکنولوژی گیاهی, مهندسی ژنتیک, علوم کشاورزی, پژوهش گیاهی, انجمن علمی, plant genetics">
    
    <meta name="robots" content="index, follow">
    
    <link rel="canonical" href="https://plantgenoteamgau.ir/">
    
    <!-- ============================================================ -->
    <!--             متا تگ‌های Open Graph (شبکه‌های اجتماعی)          -->
    <!-- ============================================================ -->
    
    <meta property="og:title" content="انجمن تولید و ژنتیک گیاهی | مرجع تخصصی علوم گیاهی">
    <meta property="og:description" content="انجمن علمی تولید و ژنتیک گیاهی، بستری برای تبادل دانش، پژوهش و نوآوری در حوزه ژنتیک مولکولی، اصلاح نباتات، بیوتکنولوژی و تولید محصولات کشاورزی.">
    <meta property="og:image" content="https://plantgenoteamgau.ir/images/logo_of_anjoman.png">
    <meta property="og:url" content="https://plantgenoteamgau.ir/">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="انجمن تولید و ژنتیک گیاهی">
    <meta property="og:locale" content="fa_IR">
    
    <!-- ============================================================ -->
    <!--                  متا تگ‌های Twitter Card                      -->
    <!-- ============================================================ -->
    
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="انجمن تولید و ژنتیک گیاهی | مرجع تخصصی علوم گیاهی">
    <meta name="twitter:description" content="انجمن علمی تولید و ژنتیک گیاهی، بستری برای تبادل دانش، پژوهش و نوآوری در حوزه ژنتیک مولکولی، اصلاح نباتات، بیوتکنولوژی و تولید محصولات کشاورزی.">
    <meta name="twitter:image" content="https://plantgenoteamgau.ir/images/logo_of_anjoman.png">
    
    <!-- ============================================================ -->
    <!--                  JSON-LD (داده‌های ساختاریافته)               -->
    <!-- ============================================================ -->
    
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "Organization",
        "name": "انجمن تولید و ژنتیک گیاهی",
        "url": "https://plantgenoteamgau.ir",
        "logo": "https://plantgenoteamgau.ir/images/logo_of_anjoman.png",
        "description": "انجمن علمی تولید و ژنتیک گیاهی، بستری برای تبادل دانش، پژوهش و نوآوری در حوزه علوم گیاهی",
        "sameAs": [
            "https://t.me/plant_genetics",
            "https://instagram.com/plant_genetics"
        ],
        "contactPoint": {
            "@type": "ContactPoint",
            "telephone": "+989123456789",
            "contactType": "customer service"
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
        /* استایل‌های اختصاصی صفحه اصلی */
        main {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 0;
        }

        /* بخش اعضا */
        .members-section {
            width: 100%;
            max-width: 1200px;
            padding: 60px 7vw 40px;
            margin: 0 auto;
        }

        .section-title {
            font-size: 32px;
            text-align: center;
            margin-bottom: 40px;
            background: linear-gradient(135deg, #2ecc71, #3498db);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .members-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 30px;
        }

        .member-card {
            background: rgba(2, 10, 5, 0.7);
            backdrop-filter: blur(10px);
            border-radius: 24px;
            padding: 30px 20px;
            text-align: center;
            border: 1px solid rgba(46, 204, 113, 0.3);
            transition: all 0.4s ease;
            position: relative;
            overflow: hidden;
        }

        .member-card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #2ecc71, #3498db);
            opacity: 0;
            transition: opacity 0.4s ease;
        }

        .member-card:hover::before {
            opacity: 1;
        }

        .member-card:hover {
            transform: translateY(-8px);
            border-color: rgba(52, 152, 219, 0.6);
            box-shadow: 0 10px 40px rgba(46, 204, 113, 0.2);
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
            font-size: 22px;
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
            opacity: 0.6;
        }

        /* بخش پوسترها */
        .posters-section {
            width: 100%;
            max-width: 1200px;
            padding: 40px 7vw 60px;
            margin: 0 auto;
        }

        .posters-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 25px;
        }

        .poster-card {
            background: rgba(2, 10, 5, 0.7);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            overflow: hidden;
            border: 1px solid rgba(46, 204, 113, 0.2);
            transition: all 0.4s ease;
            cursor: pointer;
        }

        .poster-card:hover {
            transform: translateY(-5px);
            border-color: rgba(52, 152, 219, 0.5);
            box-shadow: 0 8px 30px rgba(46, 204, 113, 0.15);
        }

        .poster-image {
            width: 100%;
            height: 220px;
            object-fit: cover;
        }

        .poster-info {
            padding: 18px 20px;
        }

        .poster-title {
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 8px;
            color: #2ecc71;
        }

        .poster-description {
            font-size: 13px;
            opacity: 0.8;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            margin-bottom: 10px;
        }

        .poster-date {
            font-size: 11px;
            opacity: 0.5;
        }

        .view-all-btn {
            display: inline-block;
            margin-top: 30px;
            padding: 10px 30px;
            border-radius: 30px;
            border: 1px solid #2ecc71;
            color: #2ecc71;
            text-decoration: none;
            transition: 0.3s;
        }

        .view-all-btn:hover {
            background: #2ecc71;
            color: #fff;
        }

        /* ریسپانسیو */
        @media (max-width: 900px) {
            .members-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            .posters-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 600px) {
            .members-grid {
                grid-template-columns: 1fr;
            }
            .posters-grid {
                grid-template-columns: 1fr;
            }
            .section-title {
                font-size: 24px;
            }
            .member-avatar {
                width: 100px;
                height: 100px;
            }
            .poster-image {
                height: 180px;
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

        /* =============================================
           DNA صفحه اصلی (چرخان و ریسپانسیو)
           ============================================= */

        .dna-simple {
            position: relative;
            width: 100%;
            max-width: 280px;
            height: 160px;
            margin: 0 auto;
            display: flex;
            justify-content: center;
            align-items: center;
            perspective: 800px;
        }

        .dna-strand-left {
            position: absolute;
            left: 28%;
            top: 5%;
            width: 3px;
            height: 90%;
            background: linear-gradient(to bottom, #2ecc71, #3498db);
            border-radius: 3px;
            box-shadow: 0 0 15px rgba(46, 204, 113, 0.3);
            animation: dnaStrandPulse 2s ease-in-out infinite;
        }

        .dna-strand-right {
            position: absolute;
            right: 28%;
            top: 5%;
            width: 3px;
            height: 90%;
            background: linear-gradient(to bottom, #3498db, #2ecc71);
            border-radius: 3px;
            box-shadow: 0 0 15px rgba(52, 152, 219, 0.3);
            animation: dnaStrandPulse 2s ease-in-out infinite reverse;
        }

        @keyframes dnaStrandPulse {
            0%, 100% { transform: scaleY(1); opacity: 0.8; }
            50% { transform: scaleY(1.05); opacity: 1; }
        }

        .dna-rung {
            position: absolute;
            width: 44%;
            height: 2.5px;
            background: linear-gradient(to right, #2ecc71, #3498db, #2ecc71);
            border-radius: 3px;
            left: 28%;
            transform-origin: center;
            transform-style: preserve-3d;
            animation: dnaRungRotate 4s linear infinite;
            opacity: 0.7;
            box-shadow: 0 0 10px rgba(46, 204, 113, 0.25);
        }

        .dna-rung:nth-child(3) { top: 8%; animation-delay: 0s; }
        .dna-rung:nth-child(4) { top: 16%; animation-delay: -0.3s; }
        .dna-rung:nth-child(5) { top: 24%; animation-delay: -0.6s; }
        .dna-rung:nth-child(6) { top: 32%; animation-delay: -0.9s; }
        .dna-rung:nth-child(7) { top: 40%; animation-delay: -1.2s; }
        .dna-rung:nth-child(8) { top: 48%; animation-delay: -1.5s; }
        .dna-rung:nth-child(9) { top: 56%; animation-delay: -1.8s; }
        .dna-rung:nth-child(10) { top: 64%; animation-delay: -2.1s; }
        .dna-rung:nth-child(11) { top: 72%; animation-delay: -2.4s; }
        .dna-rung:nth-child(12) { top: 80%; animation-delay: -2.7s; }
        .dna-rung:nth-child(13) { top: 88%; animation-delay: -3.0s; }
        .dna-rung:nth-child(14) { top: 96%; animation-delay: -3.3s; }

        @keyframes dnaRungRotate {
            0% { transform: rotateX(0deg) scaleX(1); opacity: 0.7; }
            25% { transform: rotateX(90deg) scaleX(0.6); opacity: 0.4; }
            50% { transform: rotateX(180deg) scaleX(1); opacity: 0.7; }
            75% { transform: rotateX(270deg) scaleX(0.6); opacity: 0.4; }
            100% { transform: rotateX(360deg) scaleX(1); opacity: 0.7; }
        }

        .dna-center-glow {
            position: absolute;
            width: 25px;
            height: 25px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(46, 204, 113, 0.5), rgba(52, 152, 219, 0.2), transparent);
            animation: dnaGlow 3s ease-in-out infinite;
            left: 50%;
            top: 50%;
            transform: translate(-50%, -50%);
            z-index: 2;
        }

        @keyframes dnaGlow {
            0%, 100% { transform: translate(-50%, -50%) scale(1); opacity: 0.6; box-shadow: 0 0 30px rgba(46, 204, 113, 0.2); }
            50% { transform: translate(-50%, -50%) scale(1.6); opacity: 1; box-shadow: 0 0 50px rgba(46, 204, 113, 0.4); }
        }

        /* ریسپانسیو DNA */
        @media (max-width: 992px) {
            .dna-simple { max-width: 230px; height: 140px; }
            .dna-strand-left, .dna-strand-right { width: 2.5px; left: 26%; right: 26%; }
            .dna-rung { width: 48%; left: 26%; height: 2px; }
            .dna-center-glow { width: 20px; height: 20px; }
        }

        @media (max-width: 768px) {
            .dna-simple { max-width: 190px; height: 115px; }
            .dna-strand-left, .dna-strand-right { width: 2px; left: 24%; right: 24%; }
            .dna-rung { width: 52%; left: 24%; height: 2px; }
            .dna-center-glow { width: 16px; height: 16px; }
        }

        @media (max-width: 480px) {
            .dna-simple { max-width: 150px; height: 90px; }
            .dna-strand-left, .dna-strand-right { width: 1.8px; left: 22%; right: 22%; }
            .dna-rung { width: 56%; left: 22%; height: 1.5px; }
            .dna-center-glow { width: 12px; height: 12px; }
        }

        /* brain-orbit */
        .brain-orbit {
            position: relative;
            width: 100%;
            max-width: 320px;
            height: auto;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 10px 0;
            margin: 0 auto;
        }

        .ai-chip-tag {
            margin-top: 15px;
            padding: 6px 14px;
            border-radius: 999px;
            font-size: 11px;
            background: rgba(2, 10, 5, 0.9);
            border: 1px solid rgba(46, 204, 113, 0.5);
            color: #b8f0d0;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            z-index: 3;
        }

        .ai-chip-tag .dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: #2ecc71;
            box-shadow: 0 0 10px rgba(46, 204, 113, 0.9);
            animation: aiDotPulse 2s ease-in-out infinite;
        }

        /* =============================================
           مودال پوستر
           ============================================= */

        .poster-modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0,0,0,0.95);
            z-index: 9999;
            justify-content: center;
            align-items: center;
            padding: 40px;
            backdrop-filter: blur(10px);
            animation: modalFade 0.3s ease;
        }
        .poster-modal.active {
            display: flex;
        }
        @keyframes modalFade {
            from { opacity: 0; transform: scale(0.9); }
            to { opacity: 1; transform: scale(1); }
        }
        .poster-modal-content {
            max-width: 900px;
            width: 100%;
            max-height: 90vh;
            background: rgba(2,10,5,0.95);
            border-radius: 24px;
            overflow: hidden;
            border: 1px solid rgba(46,204,113,0.3);
            position: relative;
            display: flex;
            flex-direction: column;
        }
        .poster-modal-close {
            position: absolute;
            top: 15px;
            left: 15px;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            border: none;
            background: rgba(255,80,100,0.2);
            color: #ff8fab;
            font-size: 24px;
            cursor: pointer;
            z-index: 10;
            transition: 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .poster-modal-close:hover {
            background: rgba(255,80,100,0.4);
            transform: rotate(90deg);
        }
        .poster-modal-image {
            width: 100%;
            max-height: 60vh;
            object-fit: contain;
            background: #020a05;
        }
        .poster-modal-info {
            padding: 25px 30px;
        }
        .poster-modal-info h2 {
            font-size: 24px;
            color: #2ecc71;
            margin-bottom: 10px;
        }
        .poster-modal-info .description {
            font-size: 15px;
            line-height: 2;
            opacity: 0.9;
            margin-bottom: 10px;
        }
        .poster-modal-info .date {
            font-size: 13px;
            opacity: 0.4;
        }
        .poster-modal-back {
            display: inline-block;
            margin-top: 15px;
            padding: 10px 25px;
            border-radius: 30px;
            border: 1px solid #2ecc71;
            color: #2ecc71;
            text-decoration: none;
            transition: 0.3s;
            cursor: pointer;
            background: transparent;
            font-family: 'Vazirmatn', sans-serif;
            font-size: 14px;
        }
        .poster-modal-back:hover {
            background: #2ecc71;
            color: #fff;
        }

        @media (max-width: 768px) {
            .poster-modal { padding: 20px; }
            .poster-modal-info { padding: 20px; }
            .poster-modal-info h2 { font-size: 20px; }
        }
        @media (max-width: 480px) {
            .poster-modal { padding: 10px; }
            .poster-modal-info { padding: 15px; }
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
                document.body.innerHTML = '<h1 style="text-align:center; margin-top:50px;">🔒 دسترسی غیرمجاز!</h1><p style="text-align:center;">امکان مشاهده کدهای سایت وجود ندارد.</p>';
                alert('دسترسی به ابزار توسعه ممنوع است!');
            }
        }, 1000);
    </script>
</head>
<body>
    <?php include 'header.php'; ?>

    <main>
        <!-- بخش هیرو -->
        <section class="hero">
            <div class="hero-text">
                <div class="hero-kicker">🧬 PLANT GENETICS • INNOVATION • SCIENCE</div>
                <h1 class="hero-title">
                    انجمن تولید و<br />
                    <span>ژنتیک گیاهی</span>
                </h1>
                <p class="hero-subtitle">
                    بستری برای تبادل دانش، پژوهش و نوآوری در حوزه علوم گیاهی. با ما همراه شو تا آینده کشاورزی و ژنتیک را بسازیم.
                </p>
                <div class="hero-cta-group">
                    <button class="btn-primary" onclick="window.location.href='members.php'">👥 اعضای انجمن</button>
                    <button class="btn-ghost" onclick="window.location.href='posters.php'">🖼 پوسترها</button>
                </div>
            </div>
            <div class="hero-visual">
                <div class="brain-orbit">
                    <div class="dna-simple">
                        <div class="dna-strand-left"></div>
                        <div class="dna-strand-right"></div>
                        <?php for($i=0; $i<12; $i++): ?>
                            <div class="dna-rung" style="animation-delay: -<?php echo $i * 0.3; ?>s;"></div>
                        <?php endfor; ?>
                        <div class="dna-center-glow"></div>
                    </div>
                    <div class="ai-chip-tag">
                        <span class="dot"></span>
                        <span>انجمن علمی گیاهی</span>
                    </div>
                </div>
            </div>
        </section>

        <!-- بخش اعضای اصلی -->
        <section class="members-section reveal">
            <h2 class="section-title">👥 اعضای اصلی انجمن</h2>
            <div class="members-grid">
                <?php foreach($main_members as $member): ?>
                    <div class="member-card">
                        <div class="member-avatar">
                            <?php if($member['image'] && file_exists($member['image'])): ?>
                                <img src="<?php echo $member['image']; ?>" alt="<?php echo htmlspecialchars($member['name']); ?>">
                            <?php else: ?>
                                <div class="avatar-placeholder">🧬</div>
                            <?php endif; ?>
                        </div>
                        <div class="member-name"><?php echo htmlspecialchars($member['name']); ?></div>
                        <div class="member-role"><?php echo htmlspecialchars($member['role']); ?></div>
                        <div class="member-year">ورود: <?php echo $member['entry_year']; ?></div>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>

        <!-- بخش آخرین پوسترها (با مودال) -->
        <section class="posters-section reveal">
            <h2 class="section-title">🖼 آخرین پوسترها</h2>
            <?php if(empty($latest_posters)): ?>
                <p style="text-align:center; opacity:0.6; padding:40px;">هنوز پوستری ثبت نشده است.</p>
            <?php else: ?>
                <div class="posters-grid">
                    <?php foreach($latest_posters as $poster): ?>
                        <div class="poster-card" onclick="openPosterModal(<?php echo $poster['id']; ?>)">
                            <?php if($poster['image'] && file_exists($poster['image'])): ?>
                                <img src="<?php echo $poster['image']; ?>" class="poster-image" alt="<?php echo htmlspecialchars($poster['title']); ?>">
                            <?php else: ?>
                                <div style="height:220px; background: linear-gradient(135deg, #0a2e1a, #051408); display:flex; align-items:center; justify-content:center; font-size:48px;">🧬</div>
                            <?php endif; ?>
                            <div class="poster-info">
                                <div class="poster-title"><?php echo htmlspecialchars($poster['title']); ?></div>
                                <div class="poster-description"><?php echo htmlspecialchars(mb_substr($poster['description'], 0, 100)); ?>...</div>
                                <div class="poster-date">📅 <?php echo date('Y-m-d', strtotime($poster['created_at'])); ?></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
            <div style="text-align:center;">
                <a href="posters.php" class="view-all-btn">مشاهده همه پوسترها →</a>
            </div>
        </section>
    </main>

    <!-- ========== مودال پوستر ========== -->
    <div class="poster-modal" id="posterModal">
        <div class="poster-modal-content">
            <button class="poster-modal-close" onclick="closePosterModal()">✕</button>
            <img src="" class="poster-modal-image" id="modalImage" alt="">
            <div class="poster-modal-info">
                <h2 id="modalTitle"></h2>
                <div class="description" id="modalDescription"></div>
                <div class="date" id="modalDate"></div>
                <button class="poster-modal-back" onclick="closePosterModal()">← بازگشت به پوسترها</button>
            </div>
        </div>
    </div>

    <div id="stars-container"></div>

    <?php include 'footer.php'; ?>

    <script>
        // ========== مودال پوستر ==========
        const postersData = <?php echo json_encode($latest_posters); ?>;

        function openPosterModal(id) {
            const poster = postersData.find(p => p.id == id);
            if (!poster) return;

            document.getElementById('modalImage').src = poster.image || 'images/default-poster.png';
            document.getElementById('modalTitle').textContent = poster.title;
            document.getElementById('modalDescription').textContent = poster.description;
            document.getElementById('modalDate').textContent = '📅 ' + poster.created_at.substring(0, 10);

            document.getElementById('posterModal').classList.add('active');
            document.body.style.overflow = 'hidden';
        }

        function closePosterModal() {
            document.getElementById('posterModal').classList.remove('active');
            document.body.style.overflow = '';
        }

        // بستن با کلیک خارج از محتوا
        document.getElementById('posterModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closePosterModal();
            }
        });

        // بستن با کلید ESC
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closePosterModal();
            }
        });

        // انیمیشن اسکرول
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

        // ستاره‌ها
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