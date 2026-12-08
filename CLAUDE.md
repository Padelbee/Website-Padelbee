# Padelbee-Website (padelbee.de)

Lies zuerst `ANLEITUNG.md`. Für jede Unterseite gelten außerdem die Design- und Qualitätsregeln in `DESIGN-REGELN.md` (vor dem Bauen lesen, vor dem Zeigen die Prüfliste abarbeiten). Kurzfassung für Claude Code:
- Repo Padelbee/Website-Padelbee (öffentlich!). Arbeite nur auf dem Zweig `staging`, nie auf `main` (Martins Entwurf, GitHub Pages) Online stellen: `git push origin staging:live` (jeder Push auf `live` geht nach wenigen Minuten auf padelbee.de, vorher auf padelbeedev prüfen). Kein Force-Push. Keine Passwörter, Schlüssel oder Zugangsdaten committen.
- Seiten: PHP-Dateien im Hauptordner mit `tc_page_start()` / `tc_page_end()` aus `inc/tc/layout.php`; Vorbild `courts.php`.
- Jede Seite: eigener Title und Meta-Description, genau eine `<h1>`, JSON-LD über `inc/tc/schema.php`, URLs der alten Seite nie ändern.
- Tracking (GA4, CCM19, HubSpot) kommt aus dem Layout und bleibt drin.
- Nach Änderungen an `media/tc/*`: `TC_ASSET_VERSION` in `inc/tc/layout.php` hochzählen.
- Vor jedem Abschluss: nach dem Push auf staging ca. 30 s warten, dann `python3 tests/seo_check.py --base https://padelbeedev.devvibe.io --skip-form` ohne FAIL für die geänderten Seiten.
- Beti arbeitet im Terminal mit den devvibe-Skills (/plan, /implement). Abschluss einer Unteraufgabe = Commit mit Ticketnummer (DEV-11xx), Push auf staging, Prüfung auf padelbeedev, Status in_review mit Kommentar. Kein PR, kein Merge, kein Deploy, keine Kundenmail (Steckbrief-Regel). Erkläre ihr kurz, was du tust.
- Nicht ändern: `m-senden.php`, `.htaccess`, `inc/tc/schema.php`, `Dockerfile`.
- Blogartikel haben eigene Adressen `/blog/<slug>` (Vorlage `blog-artikel.php`, Inhalte aus `inc/tc/blog-data.json`). Intern immer so verlinken, nie mit `#blog/`. Die Sitemap entsteht automatisch (`sitemap.php`), `sitemap.xml` nicht von Hand pflegen.
- Ansprache auf der Website: du.
