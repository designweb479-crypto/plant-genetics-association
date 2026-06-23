<!DOCTYPE html>
<?php
require_once 'security.php';
header('Cache-Control: no-store, no-cache, must-revalidate, post-check=0, pre-check=0');
header('Expires: Sat, 26 Jul 1997 05:00:00 GMT');
header('Pragma: no-cache');
?>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    
    <!-- ============================================================ -->
    <!--                  متا تگ‌های سئو (SEO)                          -->
    <!-- ============================================================ -->
    
    <title>تماس با انجمن تولید و ژنتیک گیاهی | ارتباط با ما</title>
    
    <meta name="description" content="راه‌های ارتباطی با انجمن تولید و ژنتیک گیاهی شامل ایمیل، تلفن، تلگرام، اینستاگرام و آدرس. ما پاسخگوی سوالات و درخواست‌های شما هستیم.">
    
    <meta name="keywords" content="تماس با ما, ارتباط با انجمن, پشتیبانی, ایمیل, تلفن, تلگرام, اینستاگرام, انجمن تولید و ژنتیک گیاهی, contact us">
    
    <meta name="robots" content="index, follow">
    
    <link rel="canonical" href="https://plantgenoteamgau.ir/contact-us.php">
    
    <!-- ============================================================ -->
    <!--             متا تگ‌های Open Graph (شبکه‌های اجتماعی)          -->
    <!-- ============================================================ -->
    
    <meta property="og:title" content="تماس با انجمن تولید و ژنتیک گیاهی | ارتباط با ما">
    <meta property="og:description" content="راه‌های ارتباطی با انجمن تولید و ژنتیک گیاهی شامل ایمیل، تلفن، تلگرام، اینستاگرام و آدرس. ما پاسخگوی سوالات و درخواست‌های شما هستیم.">
    <meta property="og:image" content="https://plantgenoteamgau.ir/images/logo_of_anjoman.png">
    <meta property="og:url" content="https://plantgenoteamgau.ir/contact-us.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="انجمن تولید و ژنتیک گیاهی">
    <meta property="og:locale" content="fa_IR">
    
    <!-- ============================================================ -->
    <!--                  متا تگ‌های Twitter Card                      -->
    <!-- ============================================================ -->
    
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="تماس با انجمن تولید و ژنتیک گیاهی | ارتباط با ما">
    <meta name="twitter:description" content="راه‌های ارتباطی با انجمن تولید و ژنتیک گیاهی">
    <meta name="twitter:image" content="https://plantgenoteamgau.ir/images/logo_of_anjoman.png">
    
    <!-- ============================================================ -->
    <!--                  JSON-LD (داده‌های ساختاریافته)               -->
    <!-- ============================================================ -->
    
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "ContactPage",
        "name": "تماس با انجمن تولید و ژنتیک گیاهی",
        "description": "راه‌های ارتباطی با انجمن تولید و ژنتیک گیاهی",
        "url": "https://plantgenoteamgau.ir/contact-us.php",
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
        .contact-page {
            max-width: 1000px;
            margin: 0 auto;
            padding: 140px 20px 60px;
        }
        .contact-header {
            text-align: center;
            margin-bottom: 50px;
        }
        .contact-header h1 {
            font-size: 36px;
            background: linear-gradient(135deg, #2ecc71, #3498db);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            margin-bottom: 10px;
        }
        .contact-header p {
            opacity: 0.7;
            font-size: 16px;
        }
        .contact-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
        }
        .contact-info {
            background: rgba(2,10,5,0.7);
            backdrop-filter: blur(10px);
            border-radius: 24px;
            padding: 35px;
            border: 1px solid rgba(46,204,113,0.2);
        }
        .contact-info h2 {
            color: #2ecc71;
            margin-bottom: 25px;
            font-size: 22px;
        }
        .contact-item {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 12px 0;
            border-bottom: 1px solid rgba(46,204,113,0.05);
        }
        .contact-item:last-child {
            border-bottom: none;
        }
        .contact-icon {
            width: 45px;
            height: 45px;
            background: rgba(46,204,113,0.15);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            flex-shrink: 0;
        }
        .contact-item-text strong {
            display: block;
            font-size: 14px;
            color: #3498db;
        }
        .contact-item-text span {
            font-size: 14px;
            opacity: 0.8;
        }
        .contact-item-text a {
            color: #2ecc71;
            text-decoration: none;
        }
        .contact-item-text a:hover {
            text-decoration: underline;
        }
        .contact-form {
            background: rgba(2,10,5,0.7);
            backdrop-filter: blur(10px);
            border-radius: 24px;
            padding: 35px;
            border: 1px solid rgba(46,204,113,0.2);
        }
        .contact-form h2 {
            color: #2ecc71;
            margin-bottom: 25px;
            font-size: 22px;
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
            min-height: 120px;
            resize: vertical;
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
        @media (max-width: 768px) {
            .contact-grid {
                grid-template-columns: 1fr;
            }
            .contact-page {
                padding: 120px 15px 40px;
            }
            .contact-header h1 {
                font-size: 28px;
            }
            .contact-info, .contact-form {
                padding: 25px;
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
    
    <main class="contact-page">
        <div class="contact-header reveal">
            <h1>📞 تماس با ما</h1>
            <p>راه‌های ارتباطی با انجمن تولید و ژنتیک گیاهی</p>
        </div>
        
        <div class="contact-grid">
            <div class="contact-info reveal">
                <h2>اطلاعات تماس</h2>
                
                <div class="contact-item">
                    <div class="contact-icon">📍</div>
                    <div class="contact-item-text">
                        <strong>آدرس</strong>
                        <span>استان گلستان، شهرستان گرگان، میدان بسیج</span>
                    </div>
                </div>
                
                <div class="contact-item">
                    <div class="contact-icon">📧</div>
                    <div class="contact-item-text">
                        <strong>ایمیل</strong>
                        <a href="mailto:replay@plantgenoteamgau.ir">replay@plantgenoteamgau.ir</a>
                    </div>
                </div>
                
                <div class="contact-item">
                    <div class="contact-icon">📱</div>
                    <div class="contact-item-text">
                        <strong>تلفن</strong>
                        <a href="tel:+989365404882">09365404882</a>
                    </div>
                </div>
                
                <div class="contact-item">
                    <div class="contact-icon">📱</div>
                    <div class="contact-item-text">
                        <strong>تلگرام</strong>
                        <a href="https://t.me/Agronomy_breeding">@Agronomy_breeding</a>
                    </div>
                </div>
                
                <div class="contact-item">
                    <div class="contact-icon">📷</div>
                    <div class="contact-item-text">
                        <strong>اینستاگرام</strong>
                        <a href="https://instagram.com/plant_genetics">@plant_genetics</a>
                    </div>
                </div>
            </div>
            
            <div class="contact-form reveal">
                <h2>ارسال پیام</h2>
                <form>
                    <div class="form-group">
                        <label>نام و نام خانوادگی</label>
                        <input type="text" placeholder="نام خود را وارد کنید" required>
                    </div>
                    <div class="form-group">
                        <label>ایمیل</label>
                        <input type="email" placeholder="example@email.com" required>
                    </div>
                    <div class="form-group">
                        <label>موضوع</label>
                        <input type="text" placeholder="موضوع پیام" required>
                    </div>
                    <div class="form-group">
                        <label>پیام</label>
                        <textarea placeholder="پیام خود را بنویسید..." required></textarea>
                    </div>
                    <button type="submit" class="btn-submit">ارسال پیام</button>
                </form>
            </div>
        </div>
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