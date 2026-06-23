<?php
header('Content-Type: application/xml; charset=utf-8');
require_once 'config.php';

$site_url = 'https://plantgenoteamgau.ir';

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

// =============================================
// صفحات ثابت
// =============================================

$pages = [
    ['loc' => '/', 'priority' => '1.0', 'changefreq' => 'daily'],
    ['loc' => '/index.php', 'priority' => '1.0', 'changefreq' => 'daily'],
    ['loc' => '/members.php', 'priority' => '0.9', 'changefreq' => 'weekly'],
    ['loc' => '/posters.php', 'priority' => '0.9', 'changefreq' => 'weekly'],
    ['loc' => '/articles.php', 'priority' => '0.9', 'changefreq' => 'weekly'],
    ['loc' => '/professors.php', 'priority' => '0.8', 'changefreq' => 'weekly'],
    ['loc' => '/about-us.php', 'priority' => '0.8', 'changefreq' => 'monthly'],
    ['loc' => '/contact-us.php', 'priority' => '0.8', 'changefreq' => 'monthly'],
    ['loc' => '/ai.php', 'priority' => '0.9', 'changefreq' => 'weekly'],
    ['loc' => '/sign-in.php', 'priority' => '0.5', 'changefreq' => 'yearly'],
    ['loc' => '/sign-up.php', 'priority' => '0.5', 'changefreq' => 'yearly'],
    ['loc' => '/dashboard.php', 'priority' => '0.5', 'changefreq' => 'monthly'],
    ['loc' => '/edit-profile.php', 'priority' => '0.4', 'changefreq' => 'monthly'],
    ['loc' => '/forgot-password.php', 'priority' => '0.4', 'changefreq' => 'yearly'],
];

foreach ($pages as $page) {
    echo '    <url>' . "\n";
    echo '        <loc>' . $site_url . $page['loc'] . '</loc>' . "\n";
    echo '        <priority>' . $page['priority'] . '</priority>' . "\n";
    echo '        <changefreq>' . $page['changefreq'] . '</changefreq>' . "\n";
    echo '    </url>' . "\n";
}

// =============================================
// صفحات داینامیک از دیتابیس
// =============================================

try {
    $stmt = $pdo->query("SELECT id, created_at FROM posters ORDER BY created_at DESC");
    while ($row = $stmt->fetch()) {
        echo '    <url>' . "\n";
        echo '        <loc>' . $site_url . '/posters.php?id=' . $row['id'] . '</loc>' . "\n";
        echo '        <priority>0.7</priority>' . "\n";
        echo '        <changefreq>weekly</changefreq>' . "\n";
        echo '        <lastmod>' . date('Y-m-d', strtotime($row['created_at'])) . '</lastmod>' . "\n";
        echo '    </url>' . "\n";
    }
} catch (Exception $e) {
    // خطا را نادیده بگیر
}

try {
    $stmt = $pdo->query("SELECT id, created_at FROM articles ORDER BY created_at DESC");
    while ($row = $stmt->fetch()) {
        echo '    <url>' . "\n";
        echo '        <loc>' . $site_url . '/articles.php?id=' . $row['id'] . '</loc>' . "\n";
        echo '        <priority>0.7</priority>' . "\n";
        echo '        <changefreq>weekly</changefreq>' . "\n";
        echo '        <lastmod>' . date('Y-m-d', strtotime($row['created_at'])) . '</lastmod>' . "\n";
        echo '    </url>' . "\n";
    }
} catch (Exception $e) {
    // خطا را نادیده بگیر
}

echo '</urlset>';