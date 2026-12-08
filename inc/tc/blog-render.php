<?php
/**
 * DEV-1801: Blogartikel serverseitig rendern (eigene Seiten /blog/<slug>).
 *
 * Hängt bewusst nicht von layout.php ab, damit die Datei vor dem Layout geladen werden kann.
 * Das HTML des Artikeltexts entspricht dem, was media/tc/blog.js (renderBody/inline/table) im Browser baut.
 */

require_once __DIR__ . '/content-store.php';

const TC_BLOG_MONTHS = ['', 'Januar', 'Februar', 'März', 'April', 'Mai', 'Juni', 'Juli', 'August', 'September', 'Oktober', 'November', 'Dezember'];

function tc_blog_e($s): string
{
    return htmlspecialchars((string) $s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Live-Artikel, neueste zuerst. */
function tc_blog_posts(): array
{
    $posts = array_map('cs_enrich', cs_load('blog'));
    $posts = array_values(array_filter($posts, fn($p) => !empty($p['live'])));
    usort($posts, fn($a, $b) => strcmp($b['datum'] ?? '', $a['datum'] ?? ''));
    return $posts;
}

function tc_blog_find(string $slug): ?array
{
    foreach (tc_blog_posts() as $p) {
        if (($p['slug'] ?? '') === $slug) {
            return $p;
        }
    }
    return null;
}

/** Alte Hash-Ziele (/blog#blog/<slug>, #blog/<slug>) auf /blog/<slug> umstellen, alles andere bleibt. */
function tc_blog_href(string $href): string
{
    if (preg_match('~^(?:/blog)?#blog/(.+)$~', $href, $m)) {
        return '/blog/' . $m[1];
    }
    return $href;
}

function tc_blog_date(string $d): string
{
    $t = strtotime($d);
    return $t ? (int) date('j', $t) . '. ' . TC_BLOG_MONTHS[(int) date('n', $t)] . ' ' . date('Y', $t) : '';
}

/** Änderungsdatum (Y-m-d): Feld "updated" (JS-Millisekunden), sonst datum. */
function tc_blog_modified(array $p): string
{
    $u = $p['updated'] ?? null;
    if (is_numeric($u) && $u > 0) {
        return gmdate('Y-m-d', (int) ($u / 1000));
    }
    return (string) ($p['datum'] ?? '');
}

/** Lesezeit in Minuten wie readMin in blog.js. */
function tc_blog_readmin(string $text): int
{
    $words = count(preg_split('/\s+/u', $text) ?: ['']);
    return max(1, (int) round($words / 200));
}

/** Inline-Auszeichnung: **fett** und [Text](href). Links nur mit Ziel / oder #, sonst reiner Text. */
function tc_blog_inline(string $text): string
{
    $out = '';
    foreach (preg_split('/(\*\*[^*]+\*\*|\[[^\]]+\]\([^)\s]+\))/', $text, -1, PREG_SPLIT_DELIM_CAPTURE) as $part) {
        if ($part === '') {
            continue;
        }
        if (preg_match('/^\*\*[^*]+\*\*$/D', $part)) {
            $out .= '<strong>' . tc_blog_e(substr($part, 2, -2)) . '</strong>';
        } elseif (preg_match('/^\[([^\]]+)\]\(([^)\s]+)\)$/D', $part, $m)) {
            if (preg_match('~^(?:/(?![/\\\\])|#)~', $m[2])) { // nur interne Ziele, kein //host und kein /\\host
                $out .= '<a href="' . tc_blog_e(tc_blog_href($m[2])) . '">' . tc_blog_e($m[1]) . '</a>';
            } else {
                $out .= tc_blog_e($m[1]);
            }
        } else {
            $out .= tc_blog_e($part);
        }
    }
    return $out;
}

function tc_blog_table(array $lines): string
{
    $rows = [];
    foreach ($lines as $l) {
        if (preg_match('/^\s*\|?\s*:?-{2,}/', $l)) {
            continue;
        }
        $l = preg_replace('/^\||\|$/', '', trim($l));
        $rows[] = array_map('trim', explode('|', $l));
    }
    $html = '<div class="b-table"><table>';
    foreach ($rows as $i => $r) {
        $tag = $i === 0 ? 'th' : 'td';
        $tr = '<tr>';
        foreach ($r as $j => $c) {
            $label = ($i > 0 && !empty($rows[0][$j])) ? ' data-label="' . tc_blog_e($rows[0][$j]) . '"' : '';
            $tr .= '<' . $tag . $label . '>' . tc_blog_inline($c) . '</' . $tag . '>';
        }
        $tr .= '</tr>';
        if ($i === 0) {
            $html .= '<thead>' . $tr . '</thead><tbody>';
        } else {
            $html .= $tr;
        }
    }
    if ($rows) {
        $html .= '</tbody>';
    }
    return $html . '</table></div>';
}

/** Artikeltext (Blöcke per Leerzeile) als HTML, gleiche Regeln wie renderBody in blog.js. */
function tc_blog_body_html(string $text): string
{
    $out = [];
    foreach (preg_split('/\n\s*\n/', $text) as $block) {
        $b = trim($block);
        if ($b === '') {
            continue;
        }
        if (str_starts_with($b, '## ')) {
            $out[] = '<h2>' . tc_blog_e(trim(substr($b, 3))) . '</h2>';
            continue;
        }
        if (str_starts_with($b, '### ')) {
            $out[] = '<h3>' . tc_blog_e(trim(substr($b, 4))) . '</h3>';
            continue;
        }
        $lines = explode("\n", $b);
        $all = function (string $re) use ($lines): bool {
            foreach ($lines as $l) {
                if (!preg_match($re, $l)) {
                    return false;
                }
            }
            return true;
        };
        if (count($lines) > 1 && $all('/^\s*\|/u')) {
            $out[] = tc_blog_table($lines);
        } elseif ($all('/^\s*[-•]\s+/u')) {
            $out[] = '<ul>' . implode('', array_map(fn($l) => '<li>' . tc_blog_inline(preg_replace('/^\s*[-•]\s+/u', '', $l)) . '</li>', $lines)) . '</ul>';
        } elseif ($all('/^\s*\d+[.)]\s+/')) {
            $out[] = '<ol>' . implode('', array_map(fn($l) => '<li>' . tc_blog_inline(preg_replace('/^\s*\d+[.)]\s+/', '', $l)) . '</li>', $lines)) . '</ol>';
        } else {
            $out[] = '<p>' . implode('<br>', array_map('tc_blog_inline', $lines)) . '</p>';
        }
    }
    return implode("\n", $out);
}

/** Klartext vom Artikelanfang (ohne Überschriften, Tabellen, Markdown-Zeichen), höchstens $max Zeichen Rohmaterial. */
function tc_blog_plain_start(string $text, int $max = 400): string
{
    $plain = '';
    foreach (preg_split('/\n\s*\n/', $text) as $block) {
        $b = trim($block);
        if ($b === '' || str_starts_with($b, '#') || preg_match('/^\s*\|/', $b)) {
            continue;
        }
        $b = preg_replace('/\[([^\]]+)\]\([^)\s]+\)/', '$1', $b);
        $b = str_replace('**', '', $b);
        $b = preg_replace('/^\s*(?:[-•]|\d+[.)])\s+/m', '', $b);
        $plain .= ($plain === '' ? '' : ' ') . trim(preg_replace('/\s+/u', ' ', $b));
        if (mb_strlen($plain) >= $max) {
            break;
        }
    }
    return $plain;
}

/** Meta-Description: Teaser, bei weniger als 110 Zeichen mit dem Artikelanfang auf höchstens 155 Zeichen ergänzt. */
function tc_blog_description(array $p): string
{
    $teaser = trim((string) ($p['teaser'] ?? ''));
    if (mb_strlen($teaser) >= 110) {
        return $teaser;
    }
    $plain = tc_blog_plain_start((string) ($p['text'] ?? ''));
    if ($plain === '') {
        return $teaser;
    }
    if ($teaser !== '' && !preg_match('/[.!?:]$/u', $teaser)) {
        $teaser .= '.';
    }
    $full = trim($teaser . ' ' . $plain);
    $limit = 155;
    if (mb_strlen($full) <= $limit) {
        return $full;
    }
    $cut = mb_substr($full, 0, $limit + 1);
    // Satzende bevorzugen (mindestens 110 Zeichen), sonst an der Wortgrenze mit "…"
    if (preg_match('/^(.{110,' . $limit . '}[.!?])\s/us', $cut . ' ', $m) && mb_strlen($m[1]) <= $limit) {
        return $m[1];
    }
    $cut = mb_substr($full, 0, $limit - 1);
    $pos = mb_strrpos($cut, ' ');
    if ($pos !== false) {
        $cut = mb_substr($cut, 0, $pos);
    }
    return rtrim($cut, " ,;:.-") . '…';
}
