<?php
// DEV-1801: Sitemap aus fester Seitenliste und allen Live-Blogartikeln.
// /sitemap.xml und /sitemap.txt (?format=txt) werden in .htaccess hierher geleitet.
// Neue Seiten bitte in $pages ergänzen, Blogartikel kommen automatisch aus inc/tc/blog-data.json.
require_once __DIR__ . '/inc/tc/schema.php';
require_once __DIR__ . '/inc/tc/blog-render.php';

// [Pfad, lastmod, priority]
$pages = [
    ['/', '2026-10-29', '1.0'],
    ['/courts', '2026-10-29', '0.8'],
    ['/automatenloesungen', '2026-10-29', '0.8'],
    ['/referenzen', '2026-10-29', '0.8'],
    ['/blog', '2026-10-29', '0.8'],
    ['/impressum', '2026-10-29', '0.3'],
    ['/datenschutz', '2026-10-29', '0.3'],
    ['/standortanalyse', '2026-10-29', '0.7'],
    ['/padel-court-bauen', '2026-10-29', '0.7'],
    ['/betreiberkonzept', '2026-10-29', '0.7'],
    ['/motions-racket-club/', '2026-11-26', '0.7'],
    ['/events/', '2026-11-26', '0.7'],
    ['/powerplay', '2026-10-29', '0.7'],
    ['/angebotsvergleich', '2026-10-29', '0.7'],
    ['/sportplatzbau', '2026-10-29', '0.7'],
    ['/halle', '2026-10-29', '0.7'],
    ['/standard-court', '2026-10-29', '0.7'],
    ['/panorama-court', '2026-10-29', '0.7'],
    ['/premier-court', '2026-10-29', '0.7'],
    ['/team', '2026-10-29', '0.7'],
    ['/jobs', '2026-10-29', '0.7'],
    ['/partner', '2026-10-29', '0.7'],
    ['/news', '2026-10-29', '0.7'],
    ['/faq', '2026-10-29', '0.7'],
];
foreach (tc_blog_posts() as $p) {
    $pages[] = ['/blog/' . $p['slug'], tc_blog_modified($p), '0.6'];
}

if (($_GET['format'] ?? '') === 'txt') {
    header('Content-Type: text/plain; charset=utf-8');
    foreach ($pages as [$path]) {
        echo tc_url($path), "\n";
    }
    exit;
}

header('Content-Type: application/xml; charset=utf-8');
echo '<?xml version="1.0" encoding="UTF-8"?>', "\n", '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">', "\n";
foreach ($pages as [$path, $lastmod, $prio]) {
    echo '  <url><loc>', htmlspecialchars(tc_url($path), ENT_XML1 | ENT_QUOTES, 'UTF-8'), '</loc>',
        $lastmod !== '' ? '<lastmod>' . $lastmod . '</lastmod>' : '', '<priority>', $prio, '</priority></url>', "\n";
}
echo '</urlset>', "\n";
