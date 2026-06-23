<?php
require_once 'security.php';
require_once 'config.php';
header('Cache-Control: no-store, no-cache, must-revalidate, post-check=0, pre-check=0');
header('Expires: Sat, 26 Jul 1997 05:00:00 GMT');
header('Pragma: no-cache');

// دریافت همه مقالات
$stmt = $pdo->query("SELECT * FROM articles ORDER BY created_at DESC");
$articles = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    
    <!-- ============================================================ -->
    <!--                  متا تگ‌های سئو (SEO)                          -->
    <!-- ============================================================ -->
    
    <title>مقالات علمی انجمن تولید و ژنتیک گیاهی | پژوهش‌های تخصصی</title>
    
    <meta name="description" content="مجموعه مقالات علمی و پژوهشی انجمن تولید و ژنتیک گیاهی در زمینه ژنتیک مولکولی، اصلاح نباتات، بیوتکنولوژی گیاهی، مهندسی ژنتیک و تولید محصولات کشاورزی.">
    
    <meta name="keywords" content="مقاله علمی, ژنتیک گیاهی, اصلاح نباتات, بیوتکنولوژی گیاهی, مهندسی ژنتیک, تولید گیاهی, پژوهش علمی, انجمن تولید و ژنتیک گیاهی, plant genetics articles">
    
    <meta name="robots" content="index, follow">
    
    <link rel="canonical" href="https://plantgenoteamgau.ir/articles.php">
    
    <!-- ============================================================ -->
    <!--             متا تگ‌های Open Graph (شبکه‌های اجتماعی)          -->
    <!-- ============================================================ -->
    
    <meta property="og:title" content="مقالات علمی انجمن تولید و ژنتیک گیاهی | پژوهش‌های تخصصی">
    <meta property="og:description" content="مجموعه مقالات علمی و پژوهشی انجمن تولید و ژنتیک گیاهی در زمینه ژنتیک مولکولی، اصلاح نباتات، بیوتکنولوژی گیاهی، مهندسی ژنتیک و تولید محصولات کشاورزی.">
    <meta property="og:image" content="https://plantgenoteamgau.ir/images/logo_of_anjoman.png">
    <meta property="og:url" content="https://plantgenoteamgau.ir/articles.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="انجمن تولید و ژنتیک گیاهی">
    <meta property="og:locale" content="fa_IR">
    
    <!-- ============================================================ -->
    <!--                  متا تگ‌های Twitter Card                      -->
    <!-- ============================================================ -->
    
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="مقالات علمی انجمن تولید و ژنتیک گیاهی | پژوهش‌های تخصصی">
    <meta name="twitter:description" content="مجموعه مقالات علمی و پژوهشی انجمن تولید و ژنتیک گیاهی">
    <meta name="twitter:image" content="https://plantgenoteamgau.ir/images/logo_of_anjoman.png">
    
    <!-- ============================================================ -->
    <!--                  JSON-LD (داده‌های ساختاریافته)               -->
    <!-- ============================================================ -->
    
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "CollectionPage",
        "name": "مقالات علمی انجمن تولید و ژنتیک گیاهی",
        "description": "مجموعه مقالات علمی و پژوهشی انجمن تولید و ژنتیک گیاهی",
        "url": "https://plantgenoteamgau.ir/articles.php",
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
        .articles-page {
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
        .articles-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
        }
        .article-card {
            background: rgba(2,10,5,0.7);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            overflow: hidden;
            border: 1px solid rgba(46,204,113,0.2);
            transition: all 0.4s ease;
        }
        .article-card:hover {
            transform: translateY(-5px);
            border-color: rgba(52,152,219,0.5);
            box-shadow: 0 8px 30px rgba(46,204,113,0.15);
        }
        .article-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
            background: linear-gradient(135deg, #0a2e1a, #051408);
        }
        .article-image-placeholder {
            width: 100%;
            height: 200px;
            background: linear-gradient(135deg, #0a2e1a, #051408);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 48px;
        }
        .article-info {
            padding: 20px;
        }
        .article-title {
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 8px;
            color: #2ecc71;
        }
        .article-content {
            font-size: 14px;
            opacity: 0.8;
            line-height: 1.8;
            display: -webkit-box;
            -webkit-line-clamp: 4;
            -webkit-box-orient: vertical;
            overflow: hidden;
            margin-bottom: 12px;
        }
        .article-meta {
            display: flex;
            justify-content: space-between;
            font-size: 12px;
            opacity: 0.4;
            padding-top: 10px;
            border-top: 1px solid rgba(46,204,113,0.1);
        }
        .empty-state {
            text-align: center;
            padding: 60px;
            background: rgba(2,10,5,0.5);
            border-radius: 24px;
        }
        @media (max-width: 992px) {
            .articles-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }
        @media (max-width: 768px) {
            .articles-grid {
                grid-template-columns: 1fr;
            }
            .page-header h1 {
                font-size: 28px;
            }
            .articles-page {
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
    
    <main class="articles-page">
        <div class="page-header reveal">
            <h1>📝 مقالات</h1>
            <p>مقالات علمی و پژوهشی انجمن تولید و ژنتیک گیاهی</p>
        </div>
        
        <?php if(empty($articles)): ?>
            <div class="empty-state">
                <p style="font-size: 48px; margin-bottom: 20px;">📝</p>
                <p>هنوز مقاله‌ای ثبت نشده است.</p>
            </div>
        <?php else: ?>
            <div class="articles-grid">
                <?php foreach($articles as $article): ?>
                    <div class="article-card reveal">
                        <?php if($article['image'] && file_exists($article['image'])): ?>
                            <img src="<?php echo $article['image']; ?>" class="article-image" alt="<?php echo htmlspecialchars($article['title']); ?>">
                        <?php else: ?>
                            <div class="article-image-placeholder">🧬</div>
                        <?php endif; ?>
                        <div class="article-info">
                            <div class="article-title"><?php echo htmlspecialchars($article['title']); ?></div>
                            <div class="article-content"><?php echo htmlspecialchars(mb_substr($article['content'], 0, 150)) . '...'; ?></div>
                            <div class="article-meta">
                                <span>✍️ <?php echo htmlspecialchars($article['author'] ?? 'نویسنده'); ?></span>
                                <span>📅 <?php echo date('Y-m-d', strtotime($article['created_at'])); ?></span>
                            </div>
                        </div>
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