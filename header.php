<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<header>
    <div class="header-start">
        <div class="logo">
            <div class="logo-icon">
                <img src="images/logo_of_anjoman.png" alt="لوگوی انجمن تولید و ژنتیک گیاهی" id="header-logo">
            </div>
            <div class="logo-text">
                <span class="fa">انجمن تولید و ژنتیک گیاهی</span>
                <span class="en">Plant Genetics Association</span>
            </div>
        </div>
        <a href="ai.php" class="header-ai-btn" aria-label="دستیار هوش مصنوعی">
            <span class="header-ai-dot"></span>
            <span>🧬 AI</span>
        </a>
    </div>
    <button class="menu-toggle" id="menuToggle" aria-label="باز کردن منو">
        <span></span>
        <span></span>
        <span></span>
    </button>
    <nav id="mainNav">
        <a href="index.php">خانه</a>
        <a href="members.php">اعضا</a>
        <a href="posters.php">پوسترها</a>
        <a href="articles.php">مقالات</a>
        <a href="professors.php">اساتید</a>
        <a href="about-us.php">درباره ما</a>
        <a href="contact-us.php">تماس با ما</a>
        <div class="nav-auth">
            <?php if(isset($_SESSION['user_id'])): ?>
                <a href="dashboard.php" class="nav-btn nav-btn-ghost">پنل کاربری</a>
                <a href="logout.php" class="nav-btn nav-btn-primary">خروج</a>
            <?php else: ?>
                <a href="sign-in.php" class="nav-btn nav-btn-ghost">ورود</a>
                <a href="sign-up.php" class="nav-btn nav-btn-primary">ثبت نام</a>
            <?php endif; ?>
        </div>
        <button id="installPWA">📲 نصب برنامه</button>
    </nav>
</header>

<style>
/* =============================================
   استایل لوگو هدر
   ============================================= */

.logo-icon {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    flex-shrink: 0;
    background: rgba(2, 10, 5, 0.3);
    border: 2px solid rgba(46, 204, 113, 0.3);
}

#header-logo {
    width: 100%;
    height: 100%;
    object-fit: cover;
    border-radius: 50%;
}

/* =============================================
   حاشیه چرخان دور لوگو
   ============================================= */

.logo-icon::before {
    content: '';
    position: absolute;
    inset: -3px;
    border-radius: 50%;
    padding: 2px;
    background: conic-gradient(from 0deg, #2ecc71, #3498db, #2ecc71, #3498db, #2ecc71);
    -webkit-mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
    mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
    -webkit-mask-composite: xor;
    mask-composite: exclude;
    animation: logoBorderSpin 3s linear infinite;
    opacity: 0.6;
    z-index: -1;
}

.logo-icon {
    position: relative;
}

@keyframes logoBorderSpin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

.logo-icon::after {
    content: '';
    position: absolute;
    inset: -6px;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(46, 204, 113, 0.1), transparent 70%);
    animation: logoPulse 2.5s ease-in-out infinite;
    z-index: -2;
}

@keyframes logoPulse {
    0%, 100% { transform: scale(1); opacity: 0.4; }
    50% { transform: scale(1.15); opacity: 0.7; }
}

/* =============================================
   ریسپانسیو لوگو
   ============================================= */

@media (max-width: 992px) {
    .logo-icon {
        width: 42px;
        height: 42px;
    }
}

@media (max-width: 768px) {
    .logo-icon {
        width: 38px;
        height: 38px;
    }
}

@media (max-width: 480px) {
    .logo-icon {
        width: 32px;
        height: 32px;
    }
}

/* بقیه استایل‌های هدر */
#installPWA {
    background: linear-gradient(135deg, #2ecc71, #3498db);
    color: white;
    border: none;
    border-radius: 50px;
    padding: 12px 24px;
    font-size: 14px;
    font-weight: bold;
    cursor: pointer;
    z-index: 9999;
    box-shadow: 0 4px 15px rgba(0,0,0,0.3);
    display: none;
    align-items: center;
    gap: 10px;
    font-family: inherit;
}
#installPWA:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(46,204,113,0.5);
}
@media (max-width: 768px) {
    #installPWA {
        bottom: 10px;
        right: 10px;
        padding: 10px 18px;
        font-size: 12px;
    }
}

.menu-toggle {
    display: none;
    flex-direction: column;
    justify-content: space-between;
    width: 30px;
    height: 22px;
    background: transparent;
    border: none;
    cursor: pointer;
    padding: 0;
    z-index: 100;
}
.menu-toggle span {
    display: block;
    width: 100%;
    height: 3px;
    background: #2ecc71;
    border-radius: 3px;
    transition: all 0.3s ease;
    transform-origin: center;
}
.menu-toggle.active span:nth-child(1) {
    transform: translateY(9.5px) rotate(45deg);
}
.menu-toggle.active span:nth-child(2) {
    opacity: 0;
    transform: scaleX(0);
}
.menu-toggle.active span:nth-child(3) {
    transform: translateY(-9.5px) rotate(-45deg);
}

header {
    width: 100%;
    padding: 16px 7vw;
    display: flex;
    align-items: center;
    justify-content: space-between;
    position: fixed;
    top: 0;
    right: 0;
    z-index: 20;
    background: linear-gradient(to bottom, rgba(2, 10, 5, 0.95), rgba(2, 10, 5, 0.7), transparent);
    backdrop-filter: blur(12px);
}

.logo {
    display: flex;
    align-items: center;
    gap: 10px;
}

.logo-text {
    display: flex;
    flex-direction: column;
    line-height: 1.1;
}
.logo-text .fa {
    font-weight: 700;
    font-size: 18px;
    color: #2ecc71;
}
.logo-text .en {
    font-size: 10px;
    opacity: 0.8;
    text-transform: uppercase;
    letter-spacing: 2px;
    color: #3498db;
}

.header-start {
    display: flex;
    align-items: center;
    gap: 14px;
}

.header-ai-btn {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 7px 16px;
    border-radius: 999px;
    font-size: 14px;
    font-weight: 700;
    letter-spacing: 0.4px;
    color: #e8ecff;
    border: 1px solid rgba(46, 204, 113, 0.55);
    background: linear-gradient(135deg, rgba(46, 204, 113, 0.18), rgba(52, 152, 219, 0.18));
    box-shadow: 0 0 18px rgba(46, 204, 113, 0.2);
    transition: transform 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
}
.header-ai-btn:hover {
    transform: translateY(-1px);
    box-shadow: 0 0 26px rgba(52, 152, 219, 0.45);
    background: linear-gradient(135deg, rgba(46, 204, 113, 0.3), rgba(52, 152, 219, 0.3));
}
.header-ai-btn.is-active {
    color: #fff;
    border-color: transparent;
    background: linear-gradient(135deg, #2ecc71, #3498db);
    box-shadow: 0 0 24px rgba(46, 204, 113, 0.5);
}

.header-ai-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: #2ecc71;
    box-shadow: 0 0 10px #2ecc71;
    animation: aiDotPulse 2s ease-in-out infinite;
}
.header-ai-btn.is-active .header-ai-dot {
    background: #fff;
    box-shadow: 0 0 10px rgba(255, 255, 255, 0.8);
}
@keyframes aiDotPulse {
    0%, 100% { transform: scale(1); opacity: 1; }
    50% { transform: scale(1.25); opacity: 0.75; }
}

nav {
    display: flex;
    align-items: center;
    gap: 24px;
}
nav a {
    position: relative;
    font-size: 15px;
    opacity: 0.9;
    transition: 0.25s ease;
    padding-bottom: 4px;
    text-decoration: none;
    color: #fff;
}
nav a::after {
    content: "";
    position: absolute;
    right: 0;
    bottom: 0;
    width: 0;
    height: 2px;
    background: linear-gradient(90deg, #2ecc71, #3498db);
    border-radius: 999px;
    transition: width 0.25s ease;
}
nav a:hover {
    opacity: 1;
    transform: translateY(-1px);
}
nav a:hover::after {
    width: 100%;
}

.nav-auth {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-inline-start: 8px;
}
.nav-btn {
    padding: 8px 18px;
    border-radius: 999px;
    font-size: 14px;
    font-weight: 600;
    white-space: nowrap;
    transition: transform 0.2s ease, box-shadow 0.2s ease, opacity 0.2s ease;
    text-decoration: none;
}
nav .nav-btn::after {
    display: none;
}
.nav-btn-ghost {
    border: 1px solid rgba(46, 204, 113, 0.55);
    background: rgba(2, 10, 5, 0.75);
    color: #b8f0d0;
}
.nav-btn-ghost:hover {
    background: rgba(46, 204, 113, 0.15);
    transform: translateY(-1px);
}
.nav-btn-primary {
    border: none;
    color: #fff;
    background: linear-gradient(135deg, #2ecc71, #3498db);
    box-shadow: 0 0 20px rgba(46, 204, 113, 0.35);
}
.nav-btn-primary:hover {
    transform: translateY(-1px);
    box-shadow: 0 0 28px rgba(52, 152, 219, 0.55);
}

@media (max-width: 992px) {
    .menu-toggle { display: flex; }
    nav {
        position: fixed;
        top: 0;
        right: -320px;
        width: 300px;
        height: 100vh;
        background: rgba(2, 10, 5, 0.98);
        backdrop-filter: blur(20px);
        padding: 80px 25px 30px;
        flex-direction: column;
        align-items: stretch;
        gap: 8px;
        transition: right 0.3s ease;
        border-left: 1px solid rgba(46,204,113,0.3);
        overflow-y: auto;
        z-index: 99;
    }
    nav.open { right: 0; }
    nav a {
        padding: 12px 16px;
        border-radius: 12px;
        font-size: 15px;
        width: 100%;
        text-align: right;
        border-bottom: 1px solid rgba(46,204,113,0.05);
    }
    nav a::after { display: none; }
    nav a:hover { background: rgba(46,204,113,0.1); }
    .nav-auth {
        flex-direction: column;
        width: 100%;
        margin-top: 10px;
        border-top: 1px solid rgba(46,204,113,0.2);
        padding-top: 15px;
    }
    .nav-auth .nav-btn {
        width: 100%;
        text-align: center;
        padding: 12px;
    }
    header { padding: 12px 5vw; }
    .logo-text .fa { font-size: 14px; }
    .logo-text .en { font-size: 9px; }
    .header-ai-btn { padding: 5px 12px; font-size: 12px; }
}

@media (max-width: 480px) {
    nav { width: 280px; right: -280px; padding: 70px 18px 20px; }
    .logo-text .fa { font-size: 12px; }
    .logo-text .en { font-size: 8px; }
    .header-ai-btn { padding: 4px 10px; font-size: 11px; }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const toggle = document.getElementById('menuToggle');
    const nav = document.getElementById('mainNav');
    if (toggle && nav) {
        toggle.addEventListener('click', function(e) {
            e.stopPropagation();
            this.classList.toggle('active');
            nav.classList.toggle('open');
        });
        nav.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', function() {
                toggle.classList.remove('active');
                nav.classList.remove('open');
            });
        });
        document.addEventListener('click', function(e) {
            if (!nav.contains(e.target) && !toggle.contains(e.target)) {
                toggle.classList.remove('active');
                nav.classList.remove('open');
            }
        });
    }
});

let deferredPrompt;
let installBtn = document.getElementById('installPWA');
window.addEventListener('beforeinstallprompt', (e) => {
    e.preventDefault();
    deferredPrompt = e;
    if (installBtn) {
        installBtn.style.display = 'flex';
        installBtn.addEventListener('click', async () => {
            installBtn.style.display = 'none';
            deferredPrompt.prompt();
            const { outcome } = await deferredPrompt.userChoice;
            if (outcome === 'accepted') console.log('کاربر برنامه را نصب کرد');
            deferredPrompt = null;
        });
    }
});
window.addEventListener('appinstalled', () => {
    if (installBtn) installBtn.style.display = 'none';
    deferredPrompt = null;
});
if (window.matchMedia('(display-mode: standalone)').matches) {
    if (installBtn) installBtn.style.display = 'none';
}
</script>