<?php
require_once 'security.php';
require_once 'config.php';
header('Cache-Control: no-store, no-cache, must-revalidate, post-check=0, pre-check=0');
header('Expires: Sat, 26 Jul 1997 05:00:00 GMT');
header('Pragma: no-cache');

// دریافت همه پوسترها
$stmt = $pdo->query("SELECT * FROM posters ORDER BY created_at DESC");
$posters = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
     <meta charset="UTF-8">
    
    <!-- ============================================================ -->
    <!--                  متا تگ‌های سئو (SEO)                          -->
    <!-- ============================================================ -->
    
    <title>پوسترهای علمی انجمن تولید و ژنتیک گیاهی | پژوهش‌های نوین</title>
    
    <meta name="description" content="گالری پوسترهای علمی و پژوهشی انجمن تولید و ژنتیک گیاهی شامل آخرین دستاوردها در زمینه ژنتیک مولکولی، اصلاح نباتات، بیوتکنولوژی و تولید محصولات کشاورزی.">
    
    <meta name="keywords" content="پوستر علمی, پژوهش ژنتیک گیاهی, پوستر اصلاح نباتات, بیوتکنولوژی گیاهی, تولید گیاهی, انجمن تولید و ژنتیک گیاهی, scientific posters">
    
    <meta name="robots" content="index, follow">
    
    <link rel="canonical" href="https://plantgenoteamgau.ir/posters.php">
    
    <!-- ============================================================ -->
    <!--             متا تگ‌های Open Graph (شبکه‌های اجتماعی)          -->
    <!-- ============================================================ -->
    
    <meta property="og:title" content="پوسترهای علمی انجمن تولید و ژنتیک گیاهی | پژوهش‌های نوین">
    <meta property="og:description" content="گالری پوسترهای علمی و پژوهشی انجمن تولید و ژنتیک گیاهی شامل آخرین دستاوردها در زمینه ژنتیک مولکولی، اصلاح نباتات، بیوتکنولوژی و تولید محصولات کشاورزی.">
    <meta property="og:image" content="https://plantgenoteamgau.ir/images/logo_of_anjoman.png">
    <meta property="og:url" content="https://plantgenoteamgau.ir/posters.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="انجمن تولید و ژنتیک گیاهی">
    <meta property="og:locale" content="fa_IR">
    
    <!-- ============================================================ -->
    <!--                  متا تگ‌های Twitter Card                      -->
    <!-- ============================================================ -->
    
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="پوسترهای علمی انجمن تولید و ژنتیک گیاهی | پژوهش‌های نوین">
    <meta name="twitter:description" content="گالری پوسترهای علمی و پژوهشی انجمن تولید و ژنتیک گیاهی">
    <meta name="twitter:image" content="https://plantgenoteamgau.ir/images/logo_of_anjoman.png">
    
    <!-- ============================================================ -->
    <!--                  JSON-LD (داده‌های ساختاریافته)               -->
    <!-- ============================================================ -->
    
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "CollectionPage",
        "name": "پوسترهای علمی انجمن تولید و ژنتیک گیاهی",
        "description": "گالری پوسترهای علمی و پژوهشی انجمن تولید و ژنتیک گیاهی",
        "url": "https://plantgenoteamgau.ir/posters.php",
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
        .posters-page {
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
        .posters-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 25px;
        }
        .poster-card {
            background: rgba(2,10,5,0.7);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            overflow: hidden;
            border: 1px solid rgba(46,204,113,0.2);
            transition: all 0.4s ease;
            cursor: pointer;
        }
        .poster-card:hover {
            transform: translateY(-5px);
            border-color: rgba(52,152,219,0.5);
            box-shadow: 0 8px 30px rgba(46,204,113,0.15);
        }
        .poster-image {
            width: 100%;
            height: 240px;
            object-fit: cover;
            background: linear-gradient(135deg, #0a2e1a, #051408);
        }
        .poster-image-placeholder {
            width: 100%;
            height: 240px;
            background: linear-gradient(135deg, #0a2e1a, #051408);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 64px;
        }
        .poster-info {
            padding: 20px;
        }
        .poster-title {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 8px;
            color: #2ecc71;
        }
        .poster-description {
            font-size: 14px;
            opacity: 0.8;
            line-height: 1.8;
            margin-bottom: 12px;
        }
        .poster-date {
            font-size: 12px;
            opacity: 0.4;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .empty-state {
            text-align: center;
            padding: 60px;
            background: rgba(2,10,5,0.5);
            border-radius: 24px;
        }

        /* ========== مودال نمایش بزرگ پوستر ========== */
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

        @media (max-width: 992px) {
            .posters-grid {
                grid-template-columns: repeat(3, 1fr);
            }
        }
        @media (max-width: 768px) {
            .posters-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            .page-header h1 {
                font-size: 28px;
            }
            .poster-modal {
                padding: 20px;
            }
            .poster-modal-info {
                padding: 20px;
            }
            .poster-modal-info h2 {
                font-size: 20px;
            }
        }
        @media (max-width: 480px) {
            .posters-grid {
                grid-template-columns: 1fr;
            }
            .poster-image {
                height: 200px;
            }
            .posters-page {
                padding: 120px 15px 40px;
            }
            .poster-modal {
                padding: 10px;
            }
            .poster-modal-info {
                padding: 15px;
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
    
    <main class="posters-page">
        <div class="page-header reveal">
            <h1>🖼 پوسترهای انجمن</h1>
            <p>آخرین پوسترهای علمی و پژوهشی انجمن تولید و ژنتیک گیاهی</p>
        </div>
        
        <?php if(empty($posters)): ?>
            <div class="empty-state">
                <p style="font-size: 48px; margin-bottom: 20px;">🖼</p>
                <p>هیچ پوستری ثبت نشده است.</p>
            </div>
        <?php else: ?>
            <div class="posters-grid">
                <?php foreach($posters as $poster): ?>
                    <div class="poster-card reveal" onclick="openPosterModal(<?php echo $poster['id']; ?>)">
                        <?php if($poster['image'] && file_exists($poster['image'])): ?>
                            <img src="<?php echo $poster['image']; ?>" class="poster-image" alt="<?php echo htmlspecialchars($poster['title']); ?>">
                        <?php else: ?>
                            <div class="poster-image-placeholder">🧬</div>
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
        // داده‌های پوسترها (برای مودال)
        const postersData = <?php echo json_encode($posters); ?>;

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