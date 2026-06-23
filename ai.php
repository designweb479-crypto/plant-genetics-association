<!DOCTYPE html>
<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'security.php';
require_once 'config.php';

header('Cache-Control: no-store, no-cache, must-revalidate, post-check=0, pre-check=0');
header('Expires: Sat, 26 Jul 1997 05:00:00 GMT');
header('Pragma: no-cache');

if (!isset($_SESSION['user_id'])) {
    header('Location: sign-in.php');
    exit;
}

$user_id = $_SESSION['user_id'];
?>
<html lang="fa" dir="rtl">

<head>
    <meta charset="UTF-8">
    
    <!-- ============================================================ -->
    <!--                  متا تگ‌های سئو (SEO)                          -->
    <!-- ============================================================ -->
    
    <title>دستیار هوش مصنوعی تخصصی | انجمن تولید و ژنتیک گیاهی</title>
    
    <meta name="description" content="دستیار هوش مصنوعی تخصصی در حوزه تولید و ژنتیک گیاهی. پاسخ به سوالات علمی در زمینه ژنتیک مولکولی، اصلاح نباتات، بیوتکنولوژی گیاهی، مهندسی ژنتیک و تولید محصولات کشاورزی.">
    
    <meta name="keywords" content="هوش مصنوعی, دستیار هوشمند, ژنتیک گیاهی, تولید گیاهی, اصلاح نباتات, بیوتکنولوژی گیاهی, مهندسی ژنتیک, چت آنلاین, plant genetics AI">
    
    <meta name="robots" content="index, follow">
    
    <link rel="canonical" href="https://plantgenoteamgau.ir/ai.php">
    
    <!-- ============================================================ -->
    <!--             متا تگ‌های Open Graph (شبکه‌های اجتماعی)          -->
    <!-- ============================================================ -->
    
    <meta property="og:title" content="دستیار هوش مصنوعی تخصصی | انجمن تولید و ژنتیک گیاهی">
    <meta property="og:description" content="دستیار هوش مصنوعی تخصصی در حوزه تولید و ژنتیک گیاهی. پاسخ به سوالات علمی در زمینه ژنتیک مولکولی، اصلاح نباتات، بیوتکنولوژی گیاهی، مهندسی ژنتیک و تولید محصولات کشاورزی.">
    <meta property="og:image" content="https://plantgenoteamgau.ir/images/logo_of_anjoman.png">
    <meta property="og:url" content="https://plantgenoteamgau.ir/ai.php">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="انجمن تولید و ژنتیک گیاهی">
    <meta property="og:locale" content="fa_IR">
    
    <!-- ============================================================ -->
    <!--                  متا تگ‌های Twitter Card                      -->
    <!-- ============================================================ -->
    
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="دستیار هوش مصنوعی تخصصی | انجمن تولید و ژنتیک گیاهی">
    <meta name="twitter:description" content="دستیار هوش مصنوعی تخصصی در حوزه تولید و ژنتیک گیاهی">
    <meta name="twitter:image" content="https://plantgenoteamgau.ir/images/logo_of_anjoman.png">
    
    <!-- ============================================================ -->
    <!--                  JSON-LD (داده‌های ساختاریافته)               -->
    <!-- ============================================================ -->
    
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "WebApplication",
        "name": "دستیار هوش مصنوعی تخصصی",
        "description": "دستیار هوش مصنوعی تخصصی در حوزه تولید و ژنتیک گیاهی",
        "url": "https://plantgenoteamgau.ir/ai.php",
        "applicationCategory": "Educational Application",
        "operatingSystem": "All",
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
/* ===========================
   Reset
=========================== */
*,
*::before,
*::after{
    box-sizing:border-box;
    margin:0;
    padding:0;
}
html{
    width:100%;
    height:100%;
}
body{
    width:100%;
    min-height:100%;
    overflow-x:hidden;
    font-family:'Vazirmatn',sans-serif;
    background:
        radial-gradient(circle at top, rgba(46,204,113,.12), transparent 40%),
        radial-gradient(circle at bottom right, rgba(52,152,219,.08), transparent 45%),
        #02030a;
    color:#fff;
}
img{
    max-width:100%;
    display:block;
}
button,
textarea,
select{
    font-family:'Vazirmatn',sans-serif;
}

/* ===========================
   Scrollbar
=========================== */
::-webkit-scrollbar{
    width:8px;
}
::-webkit-scrollbar-track{
    background:transparent;
}
::-webkit-scrollbar-thumb{
    border-radius:999px;
    background:linear-gradient(180deg, #2ecc71, #3498db);
}

/* ===========================
   Main Layout
=========================== */
.page-ai{
    min-height:100dvh;
    overflow-x:hidden;
}
.ai-app{
    display:flex;
    min-height:calc(100dvh - 72px);
    margin-top:72px;
    overflow:hidden;
}

/* ===========================
   Sidebar
=========================== */
.ai-sidebar{
    width:310px;
    flex-shrink:0;
    display:flex;
    flex-direction:column;
    gap:18px;
    padding:20px;
    background:rgba(8,12,28,.82);
    backdrop-filter:blur(25px);
    border-left:1px solid rgba(46,204,113,.16);
    box-shadow:0 0 45px rgba(0,0,0,.35);
    overflow-y:auto;
}
.ai-new-chat{
    border:none;
    border-radius:20px;
    padding:16px;
    display:flex;
    align-items:center;
    justify-content:center;
    gap:10px;
    background:linear-gradient(135deg, rgba(46,204,113,.20), rgba(52,152,219,.18));
    border:1px solid rgba(46,204,113,.30);
    color:#fff;
    font-size:14px;
    font-weight:700;
    cursor:pointer;
    transition:.25s;
}
.ai-new-chat:hover{
    transform:translateY(-3px);
    box-shadow:0 12px 30px rgba(46,204,113,.20);
}
.ai-history-label{
    opacity:.7;
    font-size:13px;
    padding-right:6px;
}
.ai-history{
    flex:1;
    display:flex;
    flex-direction:column;
    gap:8px;
    overflow-y:auto;
}
.ai-history-item{
    border:none;
    border-radius:16px;
    padding:12px;
    text-align:right;
    background:rgba(255,255,255,.04);
    color:#fff;
    cursor:pointer;
    transition:.25s;
    overflow:hidden;
    white-space:nowrap;
    text-overflow:ellipsis;
}
.ai-history-item:hover{
    background:rgba(46,204,113,.15);
}
.ai-sidebar-brand{
    display:flex;
    align-items:center;
    gap:12px;
    padding:14px;
    border-radius:18px;
    background:rgba(255,255,255,.05);
    border:1px solid rgba(46,204,113,.15);
}
.ai-brand-orb{
    width:45px;
    height:45px;
    border-radius:50%;
    overflow:hidden;
    box-shadow:0 0 25px rgba(46,204,113,.45);
    flex-shrink:0;
}
.ai-sidebar-brand strong{
    display:block;
    font-size:14px;
}
.ai-sidebar-brand span{
    font-size:11px;
    opacity:.75;
}
.ai-overlay{
    display:none;
}

/* ===========================
   Chat Area
=========================== */
.ai-chat{
    flex:1;
    min-width:0;
    min-height:0;
    display:flex;
    flex-direction:column;
    overflow:hidden;
}
.ai-topbar{
    height:72px;
    display:flex;
    align-items:center;
    gap:14px;
    padding:0 25px;
    background:rgba(5,10,30,.45);
    backdrop-filter:blur(25px);
    border-bottom:1px solid rgba(46,204,113,.12);
    flex-shrink:0;
}
.ai-sidebar-toggle{
    display:none;
    border:none;
    background:transparent;
    color:#fff;
    font-size:28px;
    cursor:pointer;
}
.ai-title{
    display:flex;
    flex-direction:column;
    gap:5px;
}
.ai-title h1{
    font-size:22px;
    font-weight:800;
    background:linear-gradient(90deg, #2ecc71, #3498db);
    -webkit-background-clip:text;
    background-clip:text;
    color:transparent;
}
.ai-status{
    display:flex;
    align-items:center;
    gap:7px;
    font-size:12px;
    opacity:.85;
}
.ai-status-dot{
    width:8px;
    height:8px;
    border-radius:50%;
    background:#5dffb1;
    box-shadow:0 0 15px #5dffb1;
    animation:pulse 2s infinite;
}
@keyframes pulse{
    0%,100%{ transform:scale(1); }
    50%{ transform:scale(1.4); }
}

/* ===========================
   Messages
=========================== */
.ai-messages{
    flex:1;
    min-height:0;
    overflow-y:auto;
    overflow-x:hidden;
    display:flex;
    flex-direction:column;
    gap:22px;
    padding:clamp(20px,3vw,40px) clamp(18px,8vw,120px);
    scroll-behavior:smooth;
}
.ai-welcome{
    position:relative;
    max-width:850px;
    width:100%;
    margin:auto;
    text-align:center;
    padding:70px 20px;
}
.ai-welcome-glow{
    position:absolute;
    width:260px;
    height:260px;
    left:50%;
    top:50%;
    transform:translate(-50%,-50%);
    border-radius:50%;
    background:radial-gradient(circle, rgba(46,204,113,.25), transparent 70%);
    filter:blur(25px);
}
.ai-welcome-avatar{
    width:120px;
    height:120px;
    margin:auto;
    border-radius:50%;
    overflow:hidden;
    position:relative;
    z-index:2;
    box-shadow:0 0 45px rgba(46,204,113,.45);
}
.ai-welcome-avatar img{
    width:100%;
    height:100%;
    object-fit:cover;
}
.ai-welcome h2{
    margin-top:25px;
    font-size:34px;
    color:#2ecc71;
    position:relative;
    z-index:2;
}
.ai-welcome p{
    max-width:700px;
    margin:20px auto 35px;
    line-height:2;
    opacity:.9;
    position:relative;
    z-index:2;
}
.ai-suggestions{
    display:flex;
    flex-wrap:wrap;
    justify-content:center;
    gap:12px;
    position:relative;
    z-index:2;
}
.ai-suggestion{
    border:none;
    border-radius:999px;
    padding:12px 18px;
    background:rgba(255,255,255,.06);
    border:1px solid rgba(46,204,113,.25);
    color:#fff;
    cursor:pointer;
    transition:.25s;
}
.ai-suggestion:hover{
    transform:translateY(-4px);
    background:rgba(46,204,113,.15);
    box-shadow:0 10px 25px rgba(46,204,113,.18);
}

/* ===========================
   Messages Bubble
=========================== */
.ai-message{
    display:flex;
    gap:14px;
    width:100%;
    max-width:900px;
    animation:messageIn .35s ease;
}
@keyframes messageIn{
    from{ opacity:0; transform:translateY(20px); }
    to{ opacity:1; transform:translateY(0); }
}
.ai-message-user{
    margin-right:auto;
    flex-direction:row-reverse;
}
.ai-message-assistant{
    margin-left:auto;
}
.ai-msg-avatar{
    width:40px;
    height:40px;
    border-radius:50%;
    overflow:hidden;
    flex-shrink:0;
}
.ai-msg-avatar img{
    width:100%;
    height:100%;
    object-fit:cover;
}
.ai-msg-avatar-user{
    display:flex;
    justify-content:center;
    align-items:center;
    background:linear-gradient(135deg, #2ecc71, #3498db);
    font-size:11px;
    font-weight:700;
}
.ai-msg-body{
    min-width:0;
}
.ai-msg-content{
    width:fit-content;
    max-width:min(100%,760px);
    padding:16px 18px;
    border-radius:22px;
    line-height:2;
    overflow-wrap:anywhere;
}
.ai-message-user .ai-msg-content{
    background:linear-gradient(135deg, rgba(46,204,113,.25), rgba(52,152,219,.20));
    border:1px solid rgba(46,204,113,.30);
    border-top-left-radius:8px;
}
.ai-message-assistant .ai-msg-content{
    background:rgba(8,14,35,.85);
    backdrop-filter:blur(20px);
    border:1px solid rgba(46,204,113,.15);
    border-top-right-radius:8px;
}

/* ===========================
   Composer
=========================== */
.ai-composer-wrap{
    padding:16px;
    padding-bottom:max(16px, env(safe-area-inset-bottom));
    background:linear-gradient(to top, rgba(2,3,10,.98), rgba(2,3,10,.70), transparent);
}
.ai-model-selector{
    max-width:1200px;
    margin:auto auto 12px;
    display:flex;
    gap:12px;
    flex-wrap:wrap;
    align-items:center;
    padding:14px 18px;
    border-radius:20px;
    background:rgba(255,255,255,.05);
    backdrop-filter:blur(25px);
}
.ai-model-selector span{
    font-size:13px;
    opacity:.8;
}
.ai-model-selector select{
    padding:8px 12px;
    border-radius:10px;
    border:1px solid rgba(46,204,113,.30);
    background:rgba(8,14,35,.90);
    color:#fff;
    font-size:13px;
}
.ai-composer{
    width:100%;
}
.ai-composer-box{
    max-width:1200px;
    margin:auto;
    display:flex;
    flex-direction:column;
    gap:12px;
    padding:18px;
    border-radius:30px;
    background:rgba(10,15,35,.90);
    backdrop-filter:blur(30px);
    border:1px solid rgba(46,204,113,.22);
    box-shadow:0 20px 45px rgba(0,0,0,.35);
}
.ai-composer textarea{
    width:100%;
    min-height:30px;
    max-height:180px;
    resize:none;
    border:none;
    outline:none;
    background:transparent;
    color:#fff;
    font-size:15px;
    line-height:1.8;
    overflow-y:auto;
}
.ai-composer textarea::placeholder{
    color:rgba(255,255,255,.45);
}
.ai-composer-actions{
    display:flex;
}
.ai-send-btn{
    margin-right:auto;
    width:52px;
    height:52px;
    border:none;
    border-radius:18px;
    cursor:pointer;
    color:#fff;
    font-size:20px;
    background:linear-gradient(135deg, #2ecc71, #3498db);
    box-shadow:0 10px 25px rgba(46,204,113,.25);
    transition:.25s;
}
.ai-send-btn:hover{
    transform:translateY(-3px);
    box-shadow:0 15px 35px rgba(46,204,113,.35);
}
.ai-disclaimer{
    text-align:center;
    font-size:11px;
    opacity:.6;
    margin-top:12px;
}

/* ===========================
   Responsive
=========================== */
@media(max-width:992px){
    .ai-sidebar{
        position:fixed;
        top:60px;
        right:0;
        bottom:0;
        width:280px;
        z-index:100;
        transform:translateX(100%);
        transition:.30s;
    }
    .ai-sidebar.open{
        transform:translateX(0);
    }
    .ai-overlay{
        display:block;
        position:fixed;
        inset:0;
        background:rgba(0,0,0,.55);
        opacity:0;
        visibility:hidden;
        transition:.30s;
    }
    .ai-overlay.show{
        opacity:1;
        visibility:visible;
    }
    .ai-sidebar-toggle{
        display:block;
    }
    .ai-messages{
        padding:18px;
    }
    .ai-msg-content{
        max-width:88%;
    }
    .ai-model-selector{
        flex-direction:column;
        align-items:stretch;
    }
}
@media(max-width:768px){
    .ai-topbar{
        height:60px;
        padding:0 16px;
    }
    .ai-title h1{
        font-size:18px;
    }
    .ai-sidebar{
        top:60px;
        width:260px;
    }
    .ai-messages{
        padding:14px;
        gap:16px;
    }
}
@media(max-width:480px){
    .ai-sidebar{
        width:240px;
    }
    .ai-title h1{
        font-size:16px;
    }
    .ai-welcome{
        padding:35px 10px;
    }
    .ai-welcome-avatar{
        width:85px;
        height:85px;
    }
    .ai-welcome h2{
        font-size:22px;
    }
    .ai-welcome p{
        font-size:14px;
    }
    .ai-msg-content{
        max-width:92%;
        font-size:13px;
        padding:12px;
    }
    .ai-send-btn{
        width:44px;
        height:44px;
        font-size:16px;
    }
    .ai-composer-box{
        border-radius:22px;
        padding:14px;
    }
    .ai-composer textarea{
        font-size:14px;
    }
    .ai-suggestion{
        padding:8px 14px;
        font-size:12px;
    }
}
</style>
</head>

<body class="page-ai">

<?php include 'header.php'; ?>

<div class="ai-app">

    <aside class="ai-sidebar" id="ai-sidebar">

        <button type="button" class="ai-new-chat" id="ai-new-chat">
            ➕ گفتگوی جدید
        </button>

        <div class="ai-history-label">گفتگوهای اخیر</div>

        <div class="ai-history" id="ai-history-list">
            <div style="text-align:center; padding:25px; opacity:.6;">در حال بارگذاری...</div>
        </div>

        <div class="ai-sidebar-brand">
            <div class="ai-brand-orb">
                <img src="images/logo_of_anjoman.png" alt="">
            </div>
            <div>
                <strong>🧬 AI انجمن</strong>
                <span>دستیار تخصصی ژنتیک گیاهی</span>
            </div>
        </div>

    </aside>

    <div class="ai-overlay" id="ai-overlay"></div>

    <main class="ai-chat">

        <header class="ai-topbar">

            <button class="ai-sidebar-toggle" id="ai-sidebar-toggle">☰</button>

            <div class="ai-title">
                <h1>🧬 دستیار تخصصی ژنتیک گیاهی</h1>
                <div class="ai-status">
                    <span class="ai-status-dot"></span>
                    <span>آنلاین - آماده پاسخگویی</span>
                </div>
            </div>

        </header>

        <div class="ai-messages" id="ai-messages">

            <div class="ai-welcome" id="ai-welcome">

                <div class="ai-welcome-glow"></div>

                <div class="ai-welcome-avatar">
                    <img src="images/logo_of_anjoman.png" alt="AI">
                </div>

                <h2>🧬 به دستیار تخصصی خوش آمدید</h2>

                <p>
                    من دستیار هوش مصنوعی تخصصی در حوزه
                    <strong>تولید و ژنتیک گیاهی</strong>
                    هستم.
                    <br><br>
                    می‌توانید سوالات خود را درباره
                    ژنتیک مولکولی،
                    اصلاح نباتات،
                    بیوتکنولوژی گیاهی،
                    مهندسی ژنتیک
                    و مباحث مرتبط بپرسید.
                </p>

                <div class="ai-suggestions">

                    <button type="button" class="ai-suggestion" data-prompt="ژنتیک مولکولی گیاهی چیست؟ توضیح کامل بده">
                        🧬 ژنتیک مولکولی
                    </button>

                    <button type="button" class="ai-suggestion" data-prompt="روش های اصلاح نباتات را توضیح بده">
                        🌱 اصلاح نباتات
                    </button>

                    <button type="button" class="ai-suggestion" data-prompt="بیوتکنولوژی گیاهی چه کاربردهایی دارد؟">
                        🧪 بیوتکنولوژی
                    </button>

                    <button type="button" class="ai-suggestion" data-prompt="مهندسی ژنتیک در گیاهان چگونه انجام می‌شود؟">
                        🧬 مهندسی ژنتیک
                    </button>

                    <button type="button" class="ai-suggestion" data-prompt="تولید گیاهان تراریخته چیست؟">
                        🌾 گیاهان تراریخته
                    </button>

                </div>

            </div>

        </div>

        <div class="ai-composer-wrap">

            <div class="ai-model-selector">

                <span>🤖 مدل:</span>

                <select id="model-select">
                    <option value="openai/gpt-oss-120b:free" selected>
                        🚀 GPT-OSS 120B (رایگان)
                    </option>
                    <option value="google/gemma-4-31b-it:free">
                        🧬 Gemma 4 31B (رایگان)
                    </option>
                    <option value="poolside/laguna-xs.2:free">
                        ⚡ Laguna XS.2 (رایگان)
                    </option>
                    <option value="nvidia/nemotron-3-ultra-550b-a55b:free">
                        🔬 Nemotron 550B (رایگان)
                    </option>
                    <option value="mistralai/mistral-7b-instruct:free">
                        🧠 Mistral 7B (رایگان)
                    </option>
                </select>

                <span>🌍 زبان:</span>

                <select id="language-select">
                    <option value="فارسی" selected>فارسی</option>
                    <option value="English">English</option>
                </select>

            </div>

            <form class="ai-composer" id="ai-composer">

                <div class="ai-composer-box">

                    <textarea id="ai-input" rows="1" placeholder="سوال خود را درباره ژنتیک و تولید گیاهی بپرسید..."></textarea>

                    <div class="ai-composer-actions">

                        <button type="submit" class="ai-send-btn" id="ai-send-btn">
                            ➤
                        </button>

                    </div>

                </div>

                <p class="ai-disclaimer">
                    پاسخ‌های هوش مصنوعی ممکن است خطا داشته باشند.
                    برای پژوهش‌های علمی از منابع معتبر استفاده کنید.
                </p>

            </form>

        </div>

    </main>

</div>

<div id="stars-container"></div>

<script>
/* ===========================
   عناصر
=========================== */
const messagesEl = document.getElementById('ai-messages');
const welcomeEl = document.getElementById('ai-welcome');
const composer = document.getElementById('ai-composer');
const input = document.getElementById('ai-input');

const sidebar = document.getElementById('ai-sidebar');
const sidebarToggle = document.getElementById('ai-sidebar-toggle');
const overlay = document.getElementById('ai-overlay');

const historyBox = document.getElementById('ai-history-list');
const newChatBtn = document.getElementById('ai-new-chat');

/* ===========================
   API (OpenRouter - رایگان)
=========================== */
const API_KEY = '';
const API_URL = 'https://openrouter.ai/api/v1/chat/completions';

/* ===========================
   System Prompt تخصصی رشته
=========================== */
function getSystemPrompt(lang) {
    if (lang === 'English') {
        return `You are a specialized AI assistant in Plant Production and Genetics.
You are an expert in: Molecular Genetics, Plant Breeding, Biotechnology, Genetic Engineering, Crop Production, Plant Physiology, Agricultural Sciences.
Answer scientifically and accurately. Provide detailed, educational responses. If you don't know something, say so honestly.`;
    }
    return `شما یک دستیار هوش مصنوعی تخصصی در حوزه تولید و ژنتیک گیاهی هستید.
تخصص شما در زمینه‌های: ژنتیک مولکولی، اصلاح نباتات، بیوتکنولوژی گیاهی، مهندسی ژنتیک، فیزیولوژی گیاهی، تولید محصولات کشاورزی، علوم کشاورزی.
پاسخ‌ها باید دقیق، علمی و آموزشی باشند. اگر چیزی را نمی‌دانید، صادقانه بگویید. پاسخ‌ها باید مناسب برای دانشجویان و پژوهشگران باشد.`;
}

/* ===========================
   Helpers
=========================== */
function escapeHtml(text) {
    return text.replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
}
function scrollBottom() {
    messagesEl.scrollTop = messagesEl.scrollHeight;
}
function resizeInput() {
    if(!input) return;
    input.style.height = 'auto';
    input.style.height = Math.min(input.scrollHeight, 180) + 'px';
}
if(input){
    input.addEventListener('input', resizeInput);
    input.addEventListener('keydown', e => {
        if(e.key === 'Enter' && !e.shiftKey){
            e.preventDefault();
            composer.requestSubmit();
        }
    });
}

/* ===========================
   Welcome
=========================== */
function hideWelcome() {
    const w = document.getElementById('ai-welcome');
    if(w) w.remove();
}

/* ===========================
   Create Message
=========================== */
function createMessage(role, text) {
    hideWelcome();
    const msg = document.createElement('div');
    msg.className = `ai-message ai-message-${role}`;
    if(role === 'assistant'){
        msg.innerHTML = `
        <div class="ai-msg-avatar"><img src="images/logo_of_anjoman.png" alt=""></div>
        <div class="ai-msg-body"><div class="ai-msg-content">${text.replace(/\n/g,'<br>')}</div></div>
        `;
    } else {
        msg.innerHTML = `
        <div class="ai-msg-avatar ai-msg-avatar-user">شما</div>
        <div class="ai-msg-body"><div class="ai-msg-content">${escapeHtml(text).replace(/\n/g,'<br>')}</div></div>
        `;
    }
    messagesEl.appendChild(msg);
    scrollBottom();
    return msg;
}

/* ===========================
   Typing
=========================== */
function showTyping() {
    const box = document.createElement('div');
    box.id = 'typing';
    box.className = 'ai-message ai-message-assistant';
    box.innerHTML = `
    <div class="ai-msg-avatar"><img src="images/logo_of_anjoman.png" alt=""></div>
    <div class="ai-msg-body"><div class="ai-msg-content">⏳ در حال فکر کردن...</div></div>
    `;
    messagesEl.appendChild(box);
    scrollBottom();
}
function removeTyping() {
    document.getElementById('typing')?.remove();
}

/* ===========================
   Sidebar
=========================== */
if(sidebarToggle){
    sidebarToggle.onclick = () => {
        sidebar.classList.toggle('open');
        overlay.classList.toggle('show');
    };
}
if(overlay){
    overlay.onclick = () => {
        sidebar.classList.remove('open');
        overlay.classList.remove('show');
    };
}

/* ===========================
   Load History
=========================== */
async function loadHistory() {
    if(!historyBox) return;
    try {
        const res = await fetch('get-history.php');
        const data = await res.json();
        if(!data.history || data.history.length === 0){
            historyBox.innerHTML = `<div style="text-align:center;opacity:.6;padding:20px">📭 هیچ گفتگویی وجود ندارد</div>`;
            return;
        }
        historyBox.innerHTML = '';
        data.history.forEach(item => {
            const btn = document.createElement('button');
            btn.className = 'ai-history-item';
            btn.textContent = item.user_message.slice(0, 40) + (item.user_message.length > 40 ? '...' : '');
            btn.onclick = () => {
                input.value = item.user_message;
                composer.requestSubmit();
            };
            historyBox.appendChild(btn);
        });
    } catch(e) {
        console.error('خطا در بارگذاری تاریخچه:', e);
        historyBox.innerHTML = `<div style="text-align:center;opacity:.6;padding:20px">⚠️ خطا در بارگذاری تاریخچه</div>`;
    }
}

/* ===========================
   API Call (OpenRouter)
=========================== */
async function getRealReply(text) {
    const model = document.getElementById('model-select')?.value || 'openai/gpt-oss-120b:free';
    const lang = document.getElementById('language-select')?.value || 'فارسی';

    try {
        console.log('🚀 ارسال به OpenRouter...', model);

        const res = await fetch(API_URL, {
            method: 'POST',
            headers: {
                'Authorization': `Bearer ${API_KEY}`,
                'HTTP-Referer': 'https://plantgenoteamgau.ir',
                'X-Title': encodeURIComponent('انجمن تولید و ژنتیک گیاهی'),
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                model: model,
                messages: [
                    { role: 'system', content: getSystemPrompt(lang) },
                    { role: 'user', content: text }
                ],
                temperature: 0.6,
                max_tokens: 1500
            })
        });

        const data = await res.json();
        console.log('📥 پاسخ OpenRouter:', data);

        if(res.ok && data.choices && data.choices[0]){
            const reply = data.choices[0].message.content;
            try {
                await fetch('save-chat.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        user_message: text,
                        ai_response: reply,
                        model_used: model
                    })
                });
                loadHistory();
            } catch(saveErr) {
                console.error('❌ خطا در ذخیره تاریخچه:', saveErr);
            }
            return reply;
        }

        if(data.error){
            console.error('❌ خطای OpenRouter:', data.error);
            return `❌ خطا: ${data.error.message || JSON.stringify(data.error)}`;
        }

        return '❌ پاسخی دریافت نشد. دوباره تلاش کن.';

    } catch(err) {
        console.error('❌ خطای کامل:', err);
        return '⚠️ خطا در ارتباط با سرور: ' + err.message;
    }
}

/* ===========================
   Send Message
=========================== */
if(composer){
    composer.addEventListener('submit', async e => {
        e.preventDefault();
        const text = input.value.trim();
        if(!text) return;
        createMessage('user', text);
        input.value = '';
        resizeInput();
        showTyping();
        const reply = await getRealReply(text);
        removeTyping();
        createMessage('assistant', reply);
    });
}

/* ===========================
   Suggestions
=========================== */
document.querySelectorAll('.ai-suggestion').forEach(btn => {
    btn.addEventListener('click', () => {
        input.value = btn.dataset.prompt;
        composer.requestSubmit();
    });
});

/* ===========================
   New Chat
=========================== */
if(newChatBtn){
    newChatBtn.onclick = () => {
        messagesEl.innerHTML = `
        <div class="ai-welcome" id="ai-welcome">
            <div class="ai-welcome-glow"></div>
            <div class="ai-welcome-avatar"><img src="images/logo_of_anjoman.png"></div>
            <h2>🧬 گفتگوی جدید</h2>
            <p>آماده پاسخ به سوالات شما در حوزه تولید و ژنتیک گیاهی هستم</p>
        </div>
        `;
        loadHistory();
        sidebar.classList.remove('open');
        overlay.classList.remove('show');
    };
}

/* ===========================
   Stars
=========================== */
const container = document.getElementById('stars-container');
const isMobile = /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent);
if (!isMobile && container) {
    function createStar() {
        const star = document.createElement('div');
        star.classList.add('star');
        const size = Math.random() * 2 + 1;
        star.style.width = size + 'px';
        star.style.height = size + 'px';
        star.style.left = Math.random() * 100 + 'vw';
        star.style.top = '100vh';
        const duration = Math.random() * 6 + 4;
        star.style.animationDuration = duration + 's';
        container.appendChild(star);
        setTimeout(() => star.remove(), duration * 1000);
    }
    function createSpark() {
        const spark = document.createElement('div');
        spark.classList.add('spark');
        spark.style.left = Math.random() * 100 + 'vw';
        spark.style.top = Math.random() * 100 + 'vh';
        container.appendChild(spark);
        setTimeout(() => spark.remove(), 1200);
    }
    setInterval(createStar, 120);
    setInterval(createSpark, 600);
} else {
    if(container) container.style.display = 'none';
}

/* ===========================
   Init
=========================== */
loadHistory();
</script>

</body>
</html>