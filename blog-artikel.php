<?php
// DEV-1801: Einzelner Blogartikel unter /blog/<slug> (Rewrite in .htaccess), Inhalte aus inc/tc/blog-data.json.
// layout.php wird erst nach der Artikelsuche geladen, weil 404.php es selbst lädt.
require_once __DIR__ . '/inc/tc/content-store.php';
require_once __DIR__ . '/inc/tc/blog-render.php';

$slug = (string) ($_GET['slug'] ?? '');
$post = preg_match('/^[a-z0-9-]+$/', $slug) ? tc_blog_find($slug) : null;
if ($post === null) {
    require __DIR__ . '/404.php';
    exit;
}
$reqPath = (string) parse_url((string) ($_SERVER['REQUEST_URI'] ?? ''), PHP_URL_PATH);
if (str_starts_with($reqPath, '/blog-artikel.php')) {
    header('Location: https://' . ($_SERVER['HTTP_HOST'] ?? 'padelbee.de') . '/blog/' . $slug, true, 301);
    exit;
}

require __DIR__ . '/inc/tc/layout.php';

// Vor der ersten Ausgabe prüfen: cs_is_admin() startet bei vorhandenem Cookie eine Sitzung (Header).
$isAdmin = cs_is_admin();

$path = '/blog/' . $post['slug'];
$title = (string) $post['titel'];
$pageTitle = mb_strlen($title . ' · Padelbee') > 60 ? $title : $title . ' · Padelbee';
$desc = tc_blog_description($post);
$cover = !empty($post['cover']['url']) ? (string) $post['cover']['url'] : null;
$coverSize = '';
if ($cover !== null && $cover[0] === '/' && !str_contains($cover, '?') && is_file(__DIR__ . $cover)) {
    $dim = @getimagesize(__DIR__ . $cover);
    if ($dim) {
        $coverSize = ' width="' . (int) $dim[0] . '" height="' . (int) $dim[1] . '"';
    }
}

// Weiterlesen: bevorzugt gleiche Kategorie, dann neueste
$others = array_values(array_filter(tc_blog_posts(), fn($p) => $p['slug'] !== $post['slug']));
usort($others, fn($a, $b) => (($b['kategorie'] ?? '') === ($post['kategorie'] ?? '')) <=> (($a['kategorie'] ?? '') === ($post['kategorie'] ?? '')));
$more = array_slice($others, 0, 3);

tc_page_start([
    'path' => $path,
    'view' => 'blog',
    'nav' => 'blog',
    'title' => $pageTitle,
    'description' => $desc,
    'og_image' => $cover,
    'breadcrumb' => ['Blog' => '/blog', $title => $path],
    'schema' => [tc_schema_article([
        'path' => $path,
        'headline' => $title,
        'description' => $desc,
        'image' => $cover,
        'datePublished' => $post['datum'] ?? null,
        'dateModified' => tc_blog_modified($post),
        'author' => $post['autor'] ?? null,
    ])],
    'extra_scripts' => '<script src="/media/tc/kontakt-form.js?v=' . TC_ASSET_VERSION . '"></script>' . "\n" . '<script src="https://challenges.cloudflare.com/turnstile/v0/api.js?render=explicit&onload=onTurnstileLoad" async defer></script>',
]);
?>
<article class="band b-article">
  <div class="inner b-inner">
    <p class="crumb crumb-l"><a href="/">Start</a> &nbsp;/&nbsp; <a href="/blog">Blog</a> &nbsp;/&nbsp; <?= tc_h($title) ?></p>
    <p class="pk"><?= tc_h(implode(' · ', array_filter([$post['kategorie'] ?? '', tc_blog_date((string) ($post['datum'] ?? '')), $post['autor'] ?? '', tc_blog_readmin((string) ($post['text'] ?? '')) . ' Min. Lesezeit']))) ?></p>
    <h1><?= tc_h($title) ?></h1>
<?php if (!empty($post['teaser'])): ?>
    <p class="b-teaser"><?= tc_h($post['teaser']) ?></p>
<?php endif; ?>
<?php if ($cover !== null): ?>
    <figure class="b-cover"><img src="<?= tc_h($cover) ?>" alt="<?= tc_h($title) ?>"<?= $coverSize ?>></figure>
<?php endif; ?>
    <div class="b-body">
<?= tc_blog_body_html((string) ($post['text'] ?? '')) ?>

    </div>
    <div class="b-foot"><a class="btn" href="#kontakt">Projekt besprechen</a><a class="btn ghost-l" href="/blog">Alle Artikel</a><?php if ($isAdmin): ?><a class="btn ghost-l" href="/blog#blog/<?= tc_h($post['slug']) ?>">Bearbeiten</a><?php endif; ?></div>
  </div>
</article>

<?php if ($more): ?>
<section class="band" id="b-weiter">
  <div class="inner">
    <div class="r-top"><div><p class="label">Weiterlesen</p><h2 class="reveal">Weitere <span class="hl">Artikel.</span></h2></div></div>
    <div class="posts">
<?php foreach ($more as $p): ?>
      <a class="post" href="/blog/<?= tc_h($p['slug']) ?>">
        <figure><?php if (!empty($p['cover']['url'])): ?><img src="<?= tc_h($p['cover']['url']) ?>" alt="<?= tc_h($p['titel']) ?>" loading="lazy"><?php endif; ?></figure>
        <div class="rb"><div class="pk"><?= tc_h(implode(' · ', array_filter([$p['kategorie'] ?? '', tc_blog_date((string) ($p['datum'] ?? ''))]))) ?></div><h3><?= tc_h($p['titel']) ?></h3><p><?= tc_h($p['teaser'] ?? '') ?></p><span class="more">Weiterlesen →</span></div>
      </a>
<?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<section class="band dark grid-bg end" id="kontakt">
  <div class="inner">
    <h2>Fragen zu deinem <span class="kw">Projekt?</span></h2>
    <p class="lead" style="margin:18px auto 0">Sprich mit uns im kostenlosen Erstgespräch über deinen Standort, dein Budget und dein Nutzungskonzept.</p>
    <div class="people" style="grid-template-columns:repeat(2,minmax(0,1fr))">
      <div class="person"><div class="k">Projektanfrage</div><b>Martin Gaffal</b><div class="mail"><a href="mailto:martin.gaffal@padelbee.de">martin.gaffal@padelbee.de</a></div></div>
      <div class="person"><div class="k">Projektmanagement</div><b>Stefan Möbius</b><div class="mail"><a href="mailto:stefan.moebius@padelbee.de">stefan.moebius@padelbee.de</a></div></div>
    </div>
<?php $tcFormButton = 'Kostenloses Erstgespräch'; include __DIR__ . '/inc/tc/kontakt-form-toggle.php'; ?>
  </div>
</section>
<?php tc_page_end();
