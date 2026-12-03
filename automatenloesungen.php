<?php
require __DIR__ . '/inc/tc/layout.php';
$automaten = [
    ['Padel Premium 12 Fach', 'Sportogo', '4490', '/media/automaten/sportogo-x1.webp', 'padel-premium-12'],
    ['Padel Premium 24 Fach', 'Sportogo', '6490', '/media/automaten/sportogo-x2.webp', 'padel-premium-24'],
    ['Padel Premium 36 Fach', 'Sportogo', '8490', '/media/automaten/sportogo-x3.webp', 'padel-premium-36'],
    ['RentalBOX S', 'Pure Vending', '5190', '/media/automaten/rentalbox.webp', 'rentalbox'],
    ['Racx IQ + Payx 8', 'Zuply', '8483', '/media/automaten/zuply_racx.jpg', 'racx-iq'],
    ['Padel Ball Premium', 'Sportogo', '3500', null, 'padel-ball-premium'],
    ['SportsBOX', 'Pure Vending', '5490', '/media/automaten/sportsbox.webp', 'sportsbox'],
    ['Snack Touch Business', 'Sportogo', '7140', '/media/automaten/touch_business.webp', 'snack-touch-business'],
    ['Snack Touch Premium Plus', 'Sportogo', '9680', '/media/automaten/touch_premium.webp', 'snack-touch-premium-plus'],
    ['DualBOX Lift', 'Pure Vending', '5990', '/media/automaten/dualbox.webp', 'dualbox-lift'],
    ['Linx IQ + Payx 8', 'Zuply', '19180', '/media/automaten/zuply_combo.jpg', 'linx-iq'],
];
$automatenFaq = [
    ['frage' => 'Wie funktioniert ein Schläger-Verleihautomat?', 'antwort' => 'Ein Verleihautomat gibt Schläger ohne Personal aus, in vier Schritten. Deine Spieler wählen am Touchscreen oder per App, bezahlen bargeldlos mit Karte, Apple Pay, Google Pay oder PayPal und hinterlegen eine Kaution. Dann öffnet sich das richtige Fach automatisch. Nach dem Spiel kommt der Schläger zurück ins Fach und die Kaution wird freigegeben. Details in <a href="/blog">Schläger leihen ohne Personal</a>.'],
    ['frage' => 'Was kostet ein Padel-Automat?', 'antwort' => 'Unsere elf Automaten kosten zwischen 3.500 € und 19.180 € netto. Der Ballautomat Padel Ball Premium startet bei 3.500 €, der Verleihautomat Padel Premium 12 bei 4.490 € plus 49 € Grundgebühr im Monat. Die RentalBOX gibt es ab 5.190 €. Bei einigen Modellen kommt eine monatliche Grundgebühr dazu. Alle Preise sind netto, Stand 12/2026.'],
    ['frage' => 'Welcher Verleihautomat passt zu wie vielen Courts?', 'antwort' => 'Für drei bis vier Courts reicht als Faustregel eine RentalBOX in Größe M mit 23 Fächern für 5.490 € netto. Die RentalBOX gibt es in den Größen S bis XXL und sie wächst mit deiner Anlage. Mit dem Regler im RentalBOX-Konfigurator oben auf dieser Seite siehst du, welche Größe zu deiner Court-Anzahl passt. Kombinierbar ist sie mit der DualBOX Lift für Getränke, Snacks und Bälle.'],
    ['frage' => 'Kann ich einen Automaten finanzieren?', 'antwort' => 'Ja, du kannst kaufen, leasen oder im Mietkauf finanzieren. Leasing startet bei 109 € im Monat, der Leasinggeber bleibt Eigentümer. Im Mietkauf ab 104 € im Monat bist du ab dem ersten Tag wirtschaftlicher Eigentümer. Beispiel: 48 Monate Laufzeit, 20 % Schlussrate, Bonität vorausgesetzt. Steuerliche und bilanzielle Fragen klärst du bitte immer mit deinem Steuerberater.'],
    ['frage' => 'Was ist in der monatlichen Grundgebühr enthalten?', 'antwort' => 'Die Grundgebühr deckt Telemetrie, Fernwartung und Software-Updates ab. Damit verwaltest du deinen Automaten per App oder Display, auch aus der Ferne, und bekommst Updates automatisch. Wie hoch die Gebühr ist, hängt vom Modell ab. Bei unseren Automaten liegt sie zwischen 29 € und 59 € im Monat, manche Modelle haben keine.'],
    ['frage' => 'Was kostet Smart Access & Light Control?', 'antwort' => 'Smart Access &amp; Light Control kostet 2.000 € einmalig plus eine monatliche Gebühr nach Court-Anzahl, und zwar 49 € für 1 bis 4 Courts, 89 € für 5 bis 8 und 129 € für 9 bis 12 Courts. Ab 13 Courts gibt es ein individuelles Angebot. Relais und elektrische Schlösser sind nicht enthalten und werden von deinem Elektriker installiert. Alle Preise netto.'],
    ['frage' => 'Für wen ist das Angebot gedacht?', 'antwort' => 'Unser Automaten-Angebot richtet sich ausschließlich an Unternehmen, Vereine und die öffentliche Hand. Typische Betreiber sind Padelhallen, Tennisvereine mit Padel-Courts, Hotels und Freizeitanlagen, die Schläger, Bälle, Snacks und Getränke rund um die Uhr anbieten wollen. Automaten von uns stehen unter anderem in Memmingen, Straubing und Mainburg; mehr in unseren <a href="/referenzen">Referenzen</a>.'],
];
$automatenProducts = array_map(
    fn($a) => tc_schema_product($a[0], 'Verleih- und Verkaufsautomat für Padel- und Tennisanlagen von ' . $a[1], [
        'brand' => $a[1], 'category' => 'Verkaufsautomat', 'price' => $a[2], 'image' => $a[3], 'path' => '/automatenloesungen#' . $a[4],
    ]),
    // DEV-1573: Product nur mit Bild (Padel Ball Premium hat noch kein Foto, steht aber sichtbar auf der Seite)
    array_values(array_filter($automaten, fn($a) => !empty($a[3])))
);
tc_page_start([
    'path' => '/automatenloesungen',
    'title' => 'Padel-Automaten · Schläger-Verleih & Verkaufsautomaten · THE COURT',
    'description' => 'Padel-Automaten von Padelbee: Schlägerverleih, Bälle, Snacks und Getränke 24/7 ohne Personal. Alle Preise, RentalBOX-Konfigurator, Leasing und Mietkauf.',
    'breadcrumb' => ['Automaten' => '/automatenloesungen'],
    'schema' => [
        tc_schema_service('Verleih- und Verkaufsautomaten', 'Schlägerverleih, Bälle, Snacks und Getränke rund um die Uhr, ohne Personal: Verleih- und Verkaufsautomaten für Padel- und Tennisanlagen inklusive Leasing und Mietkauf.', '/automatenloesungen'),
        tc_schema_item_list('Verleih- und Verkaufsautomaten für Padel', $automatenProducts),
        tc_schema_faq(array_map(fn($f) => ['frage' => $f['frage'], 'antwort' => strip_tags($f['antwort'])], $automatenFaq), '/automatenloesungen'),
    ],
    'extra_scripts' => '<script src="/media/tc/automaten.js?v=' . TC_ASSET_VERSION . '"></script>' . "\n" . '<script src="/media/tc/kontakt-form.js?v=' . TC_ASSET_VERSION . '"></script>' . "\n" . '<script src="https://challenges.cloudflare.com/turnstile/v0/api.js?render=explicit&onload=onTurnstileLoad" async defer></script>',
]);
?>
<section class="band dark grid-bg a-hero">
  <div class="inner">
    <div>
      <p class="crumb"><a href="/">Start</a> &nbsp;/&nbsp; Automaten</p>
      <h1><span class="label h1-kicker" style="color:var(--white)" data-type>Padel-Automaten · Verleih · Verkauf</span>Mehr Service.<br>Mehr <span class="kw">Umsatz.</span></h1>
      <p class="lead">Mit den Verleih- und Verkaufsautomaten von Padelbee gibt es Schlägerverleih, Bälle, Snacks und Getränke direkt am <a href="/courts">Court</a>, vollautomatisch, rund um die Uhr und ohne Personal. Du gewinnst Zusatzerlöse und mehr Zeit für deine <a href="/betreiberkonzept">Community</a>.</p>
      <div class="ctas" style="display:flex;gap:14px;flex-wrap:wrap;margin-top:32px"><a class="btn" href="#kontakt">Automaten anfragen</a><a class="btn ghost" href="#a-produkte">Produkte ansehen</a></div>
    </div>
    <figure class="a-herofig"><img src="/media/automaten/sg12b.jpg" alt="Beleuchteter Schläger-Verleihautomat mit 12 Fächern neben einem Padel-Court" loading="lazy"><figcaption>Verleihautomat · 12 Fächer</figcaption></figure>
  </div>
  <div class="inner" style="padding-block:0 40px">
    <div class="c-stats">
      <div><b>24/7</b><span>Verfügbar</span></div>
      <div><b data-count="100">100</b><span>% automatisiert</span></div>
      <div><b data-count="11">11</b><span>Automaten im Portfolio</span></div>
      <div><b>104 €</b><span>ab, pro Monat im Mietkauf</span></div>
    </div>
  </div>
</section>

<section class="band grid-bg" id="a-ablauf">
  <div class="inner">
    <p class="label" data-type>So funktioniert's</p>
    <h2 class="reveal">Buchen. Öffnen. <span class="hl">Spielen.</span></h2>
    <p class="lead">Deine Spieler leihen und kaufen selbstständig, bargeldlos und ohne Wartezeit. Du verwaltest alles per App oder Display, auch aus der Ferne.</p>
    <ol class="flow" id="flow">
      <li><i aria-hidden="true"><svg viewBox="0 0 32 32"><rect x="9" y="3" width="14" height="26" rx="1"/><path d="M14 25h4"/></svg></i><h4>Auswählen</h4><p>Schläger, Bälle oder Drinks am Touchscreen oder per App wählen.</p></li>
      <li><i aria-hidden="true"><svg viewBox="0 0 32 32"><rect x="4" y="8" width="24" height="16" rx="1"/><path d="M4 13h24M8 19h6"/></svg></i><h4>Bezahlen</h4><p>Karte, Apple &amp; Google Pay, PayPal. Kaution beim Verleih.</p></li>
      <li><i aria-hidden="true"><svg viewBox="0 0 32 32"><rect x="5" y="4" width="22" height="24"/><path d="M5 12h22M5 20h22M20 8h3"/></svg></i><h4>Fach öffnet</h4><p>Das richtige Fach entriegelt automatisch.</p></li>
      <li><i aria-hidden="true"><svg viewBox="0 0 32 32"><path d="M6 16a10 10 0 1 0 3-7"/><path d="M6 4v6h6"/></svg></i><h4>Zurückgeben</h4><p>Schläger zurück ins Fach, Kaution wird freigegeben.</p></li>
    </ol>
    <div class="cards c3">
      <article class="card reveal"><div class="k">Digitalisierung</div><h3 data-type>100 % automatisiert</h3><p>Vollautomatischer Verleih und Verkauf, rund um die Uhr, ohne Personal. Remote-Verwaltung per App oder Display, Telemetrie und Software-Updates inklusive.</p></article>
      <article class="card reveal"><div class="k">Zusatzeinnahmen</div><h3 data-type>Mehr Umsatz</h3><p>Schlägerverleih, Bälle, Griffbänder, Snacks und Getränke bringen dir direkte Zusatzerlöse auf deiner Anlage, auch dann, wenn niemand vor Ort ist.</p></article>
      <article class="card reveal"><div class="k">Community</div><h3 data-type>Mehr Zeit</h3><p>Kein Schlüsseldienst, kein Kassieren, kein Nachfragen an der Theke. Dein Team kümmert sich um die Spieler statt um die Logistik.</p></article>
    </div>
  </div>
</section>

<section class="band" id="a-produkte">
  <div class="inner">
    <p class="label" data-type>Produkte</p>
    <h2 class="reveal">Der richtige Automat für deine <span class="hl">Anlage.</span></h2>
    <p class="lead">Elf Padel-Automaten von drei Partnern, vom Schläger-Verleihautomaten bis zum gekühlten Snackautomaten. Filtere nach dem, was du anbieten willst.</p>
    <div class="filters" role="group" aria-label="Produkte filtern">
      <button type="button" class="fbtn" data-f="all" aria-pressed="true">Alle</button>
      <button type="button" class="fbtn" data-f="verleih" aria-pressed="false">Schlägerverleih</button>
      <button type="button" class="fbtn" data-f="baelle" aria-pressed="false">Bälle &amp; Zubehör</button>
      <button type="button" class="fbtn" data-f="snacks" aria-pressed="false">Snacks &amp; Getränke</button>
    </div>
    <div class="prods" id="prods">
      <article class="prod" id="padel-premium-12" data-cat="verleih">
        <figure class="ph cut"><img src="/media/automaten/sportogo-x1.webp" alt="Sportogo Verleihautomat Padel Premium mit 12 beleuchteten Fächern und Touchscreen" width="441" height="640" loading="lazy"></figure>
        <div class="pb"><div class="pk">Sportogo · Verleihautomat</div><h3 data-type>Padel Premium 12 Fach</h3>
        <ul><li>45 × 54 × 194 cm, 75 kg, 230 V / LAN</li><li>7" Touchscreen, Plexiglasfront, LED</li><li>Bargeldlos, Remote-Verwaltung</li><li>In Blau und Schwarz</li></ul><details class="pmore"><summary>Mehr Details</summary><ul><li>Fachgröße innen 135 × 385 × 535 mm</li><li>12 Monate Garantie</li></ul></details>
        <div class="price"><b>4.490 €</b><span>+ 49 €/Monat Grundgebühr</span></div></div>
      </article>
      <article class="prod" id="padel-premium-24" data-cat="verleih">
        <figure class="ph cut"><img src="/media/automaten/sportogo-x2.webp" alt="Sportogo Verleihautomat Padel Premium mit 24 beleuchteten Fächern in zwei Reihen" width="341" height="640" loading="lazy"></figure>
        <div class="pb"><div class="pk">Sportogo · Verleihautomat</div><h3 data-type>Padel Premium 24 Fach</h3>
        <ul><li>90 × 54 × 194 cm, 150 kg, 230 V / LAN</li><li>7" Touchscreen, Plexiglasfront, LED</li><li>Bargeldlos, Remote-Verwaltung</li><li>In Blau und Schwarz</li></ul><details class="pmore"><summary>Mehr Details</summary><ul><li>Fachgröße innen 135 × 385 × 535 mm</li><li>12 Monate Garantie</li></ul></details>
        <div class="price"><b>6.490 €</b><span>+ 49 €/Monat Grundgebühr</span></div></div>
      </article>
      <article class="prod" id="padel-premium-36" data-cat="verleih">
        <figure class="ph cut"><img src="/media/automaten/sportogo-x3.webp" alt="Sportogo Verleihautomat Padel Premium mit 36 beleuchteten Fächern in drei Reihen" width="577" height="640" loading="lazy"></figure>
        <div class="pb"><div class="pk">Sportogo · Verleihautomat</div><h3 data-type>Padel Premium 36 Fach</h3>
        <ul><li>135 × 54 × 194 cm, rund 225 kg, 230 V / LAN</li><li>Bis zu 108 Schläger</li><li>7" Touchscreen, Plexiglasfront, LED</li><li>Bargeldlos, Remote-Verwaltung</li></ul><details class="pmore"><summary>Mehr Details</summary><ul><li>Fachgröße innen 135 × 385 × 535 mm</li><li>Modular erweiterbar, auch über 36 Fächer hinaus</li><li>12 Monate Garantie</li></ul></details>
        <div class="price"><b>8.490 €</b><span>+ 49 €/Monat Grundgebühr</span></div></div>
      </article>
      <article class="prod" id="racx-iq" data-cat="verleih">
        <figure class="ph photo"><img src="/media/automaten/zuply_racx.jpg" alt="Zuply Racx IQ Verleihautomat mit Gewichtssensoren" loading="lazy"></figure>
        <div class="pb"><div class="pk">Zuply · Premium · Indoor</div><h3 data-type>Racx IQ + Payx 8</h3>
        <ul><li>Bis zu 50 Produkte, 10 pro Fach, bis 35 kg pro Fach</li><li>Gewichtssensoren für maximale Sicherheit</li><li>8" Touchscreen, QR-Code-Reader</li><li>Verleih plus Bälle und Zubehör</li></ul><details class="pmore"><summary>Mehr Details</summary><ul><li>Optional mit 4G-Router (680 €)</li><li>12 Monate Garantie</li></ul></details>
        <div class="price"><b>8.483 €</b><span>+ 59 €/Monat Grundgebühr</span></div></div>
      </article>
      <article class="prod" id="padel-ball-premium" data-cat="baelle">
        <figure class="ph art" aria-hidden="true"><svg viewBox="0 0 200 240" class="cans"><g class="can"><rect x="34" y="40" width="40" height="150" rx="6"/><circle cx="54" cy="70" r="13"/><circle cx="54" cy="110" r="13"/><circle cx="54" cy="150" r="13"/></g><g class="can" style="animation-delay:.25s"><rect x="80" y="40" width="40" height="150" rx="6"/><circle cx="100" cy="70" r="13"/><circle cx="100" cy="110" r="13"/><circle cx="100" cy="150" r="13"/></g><g class="can" style="animation-delay:.5s"><rect x="126" y="40" width="40" height="150" rx="6"/><circle cx="146" cy="70" r="13"/><circle cx="146" cy="110" r="13"/><circle cx="146" cy="150" r="13"/></g><text x="100" y="222" text-anchor="middle">BIS ZU 100 DOSEN</text></svg></figure>
        <div class="pb"><div class="pk">Sportogo · Ballautomat</div><h3 data-type>Padel Ball Premium</h3>
        <ul><li>Bis zu 100 Balldosen, 3er und 4er</li><li>45 × 54 × 194 cm, 75 kg</li><li>Plexiglasfront, LED, bargeldlos</li><li>Modular kombinierbar mit Premium 12/24/36</li></ul><details class="pmore"><summary>Mehr Details</summary><ul><li>12 Monate Garantie</li></ul></details>
        <div class="price"><b>3.500 €</b><span>netto</span></div></div>
      </article>
      <article class="prod" id="rentalbox" data-cat="verleih">
        <figure class="ph cut"><img src="/media/automaten/rentalbox.webp" alt="RentalBOX Schläger-Verleihautomat" loading="lazy"></figure>
        <div class="pb"><div class="pk">Pure Vending · Verleihautomat</div><h3 data-type>RentalBOX</h3>
        <ul><li>Verleih mit Sicherheitskaution</li><li>Mietdauer und Preise frei einstellbar</li><li>Padel- und Pickleballschläger</li><li>Indoor oder Outdoor (+ 500 €, überdacht)</li></ul><details class="pmore"><summary>Mehr Details</summary><ul><li>Optional Verkauf von Bällen und Griffbändern</li><li>10,1" Touchscreen (S), 21,5" ab Größe M, Ethernet / WLAN</li><li>Zzgl. Nayax-Terminal 400 €, Payment-Gebühr 12 €/Monat</li></ul></details>
        <div class="price"><b>ab 5.190 €</b><span>Mietkauf ab 104 €/Monat</span></div></div>
      </article>
      <div class="prod cfgrow" data-cat="verleih" id="a-konfigurator">
        <div class="cfg-head"><div class="pk">RentalBOX-Konfigurator</div><h3 data-type>Wie viele <span class="kw">Courts</span> hast du?</h3><p>Die RentalBOX wächst mit deiner Anlage. Schieb den Regler auf deine Court-Anzahl und sieh, welche Größe passt.</p></div>
        <div class="cfg">
          <div class="cfg-in">
            <label for="courtsRange" class="cfg-lab">Courts auf deiner Anlage: <b id="courtsOut">3</b></label>
            <input type="range" id="courtsRange" min="1" max="12" value="3" step="1">
            <div class="cfg-scale" aria-hidden="true"><span>1</span><span>4</span><span>8</span><span>12</span></div>
            <div class="sizes" id="sizes" aria-hidden="true"><span data-s="S">S</span><span data-s="M">M</span><span data-s="L">L</span><span data-s="XL">XL</span><span data-s="XXL">XXL</span></div>
          </div>
          <div class="cfg-out" aria-live="polite">
            <div class="k">Empfohlene Größe</div>
            <div class="cfg-size" id="cfgSize">M</div>
            <div class="lockers" id="lockers" aria-hidden="true"></div>
            <dl><div><dt>Fächer</dt><dd id="cfgFach">23</dd></div><div><dt>Preis netto</dt><dd id="cfgPreis">5.490 €</dd></div><div><dt>Ausgelegt für</dt><dd id="cfgFor">3–4 Courts</dd></div></dl>
          </div>
        </div>
        <p class="fine" style="margin-top:16px">Varianten VS / VM / VL mit 15, 33 oder 51 Fächern für Tennis und Minigolf ab 5.690 €. Kombinierbar mit der DualBOX Lift für Getränke, Snacks und Bälle.</p>
      </div>
      <article class="prod" id="sportsbox" data-cat="baelle">
        <figure class="ph cut"><img src="/media/automaten/sportsbox.webp" alt="SportsBOX Verkaufsautomat für Bälle und Zubehör" loading="lazy"></figure>
        <div class="pb"><div class="pk">Pure Vending · Sportautomat</div><h3 data-type>SportsBOX</h3>
        <ul><li>Bis zu 144 Balldosen, 88 Griffbänder, Dämpfer und Zubehör</li><li>21,5" Touchscreen, digitaler Warenkorb</li><li>Outdoor-Version (überdacht)</li><li>Zzgl. Nayax-Terminal 400 €</li></ul><details class="pmore"><summary>Mehr Details</summary><ul><li>126 × 77 × 194 cm, 240 kg</li><li>Ungekühlt, Ethernet / WLAN, 230 V</li><li>Payment-Gebühr 12 €/Monat</li></ul></details>
        <div class="price"><b>5.490 €</b><span>Mietkauf ab 110 €/Monat</span></div></div>
      </article>
      <article class="prod" id="snack-touch-business" data-cat="snacks baelle">
        <figure class="ph cut"><img src="/media/automaten/touch_business.webp" alt="Snack Touch Business Verkaufsautomat" loading="lazy"></figure>
        <div class="pb"><div class="pk">Sportogo · Verkaufsautomat</div><h3 data-type>Snack Touch Business</h3>
        <ul><li>Bis zu 229 Produkte, 50 Balldosen</li><li>Gekühlt +3 °C, zwei Temperaturzonen</li><li>7" Touchscreen, Wi-Fi und Bluetooth</li><li>Ohne Ball-Option: 6.640 €</li></ul><details class="pmore"><summary>Mehr Details</summary><ul><li>75 × 79 × 183 cm, 236 kg</li><li>12 Monate Garantie</li></ul></details>
        <div class="price"><b>7.140 €</b><span>+ 29 €/Monat Grundgebühr</span></div></div>
      </article>
      <article class="prod" id="snack-touch-premium-plus" data-cat="snacks baelle">
        <figure class="ph cut dark"><img src="/media/automaten/touch_premium.webp" alt="Snack Touch Premium Plus Verkaufsautomat" loading="lazy"></figure>
        <div class="pb"><div class="pk">Sportogo · Verkaufsautomat</div><h3 data-type>Snack Touch Premium Plus</h3>
        <ul><li>Bis zu 444 Produkte, 100 Balldosen</li><li>10" Touch-Tablet, LED-Preisleisten</li><li>Gekühlt, Einbruchsschutz</li><li>106 × 79 × 183 cm, 348 kg</li></ul><details class="pmore"><summary>Mehr Details</summary><ul><li>12 Monate Garantie</li></ul></details>
        <div class="price"><b>9.680 €</b><span>+ 29 €/Monat Grundgebühr</span></div></div>
      </article>
      <article class="prod" id="dualbox-lift" data-cat="snacks baelle">
        <figure class="ph cut"><img src="/media/automaten/dualbox.webp" alt="DualBOX Lift Automat für Getränke, Snacks und Bälle" loading="lazy"></figure>
        <div class="pb"><div class="pk">Pure Vending · Kombiautomat</div><h3 data-type>DualBOX Lift</h3>
        <ul><li>Gekühlt: 208 Flaschen/Dosen und 112 Snacks</li><li>Ungekühlt: 48 Balldosen, 33 Griffbänder</li><li>Produktlift, bruchsicher auch für Glas</li><li>Optional Altersprüfung (595 €)</li></ul><details class="pmore"><summary>Mehr Details</summary><ul><li>145 × 85 × 197 cm, 370 kg</li><li>Outdoor-Version: 6.690 €</li><li>Zzgl. Nayax-Terminal 400 €, Payment-Gebühr 12 €/Monat</li></ul></details>
        <div class="price"><b>5.990 €</b><span>Mietkauf ab 120 €/Monat</span></div></div>
      </article>
      <article class="prod" id="linx-iq" data-cat="snacks verleih">
        <figure class="ph photo"><img src="/media/automaten/zuply_combo.jpg" alt="Zuply Linx und Racx im Padelbee-Branding" loading="lazy"></figure>
        <div class="pb"><div class="pk">Zuply · Premium · Indoor</div><h3 data-type>Linx IQ + Payx 8</h3>
        <ul><li>Gekühlt 0–4 °C, Drinks und Snacks</li><li>50 Produkte, 10 pro Fach, 35 kg pro Fach, Gewichtssensoren</li><li>8" Touch-Tablet, QR-Code-Reader</li><li>Im Bild kombiniert mit Racx IQ, in deinem Branding</li></ul><details class="pmore"><summary>Mehr Details</summary><ul><li>20 Fachtrenner</li><li>Optional mit 4G-Router (680 €)</li><li>12 Monate Garantie</li></ul></details>
        <div class="price"><b>19.180 €</b><span>+ 58 €/Monat Grundgebühr</span></div></div>
      </article>
    </div>
    <p class="a-trust reveal">Automaten von uns stehen unter anderem in Memmingen, Straubing und Mainburg; mehr in unseren <a href="/referenzen">Referenzen</a>.</p>
    <p class="fine" style="color:var(--muted)">Alle Preise netto. Pure Vending ab Lager Rietberg, zzgl. Fracht. Mietkauf-Beispiel: 48 Monate, 20 % Schlussrate, Bonität vorausgesetzt. Grundgebühren beinhalten Telemetrie, Fernwartung und Software-Updates. Stand 12/2026.</p>
  </div>
</section>

<section class="band grid-bg" style="background-color:var(--grey-050)" id="a-smart">
  <div class="inner">
    <p class="label" data-type>Smart Solutions</p>
    <h2 class="reveal">Mehr Kontrolle. Mehr <span class="hl">Effizienz.</span></h2>
    <p class="lead">Licht und Zugang laufen automatisch mit deinen Buchungen. Kein Licht brennt umsonst, niemand braucht einen Schlüssel.</p>
    <div class="smartwrap">
      <article class="smartcard reveal">
        <figure class="ph art" aria-hidden="true"><svg viewBox="0 0 200 240" class="smartsvg"><circle class="bulb" cx="70" cy="80" r="30"/><path d="M58 112h24M60 122h20" class="ln"/><rect x="120" y="60" width="44" height="80" class="lock"/><circle cx="150" cy="100" r="5" class="dot"/><path d="M40 170h120" class="ln"/><circle cx="100" cy="170" r="6" class="pulse"/><text x="100" y="222" text-anchor="middle">LICHT · ZUGANG · BUCHUNG</text></svg></figure>
        <div class="pb"><div class="pk">Sportogo · Smart Solutions</div><h3 data-type>Smart Access &amp; Light Control</h3>
        <ul><li>Licht schaltet automatisch mit der Buchung</li><li>Zugangskontrolle mit der Buchungs-App verknüpft</li><li>Relais und elektrische Schlösser nicht inkl.</li><li>Installationsanleitung für den Elektriker</li></ul>
        <div class="price"><b>2.000 €</b><span>einmalig, netto</span></div></div>
      </article>
      <div>
        <p class="k tiers-k">Monatliche Gebühr nach Court-Anzahl</p>
        <div class="tiers">
          <div><span>1–4 Courts</span><b>49 €</b><small>pro Monat</small></div>
          <div><span>5–8 Courts</span><b>89 €</b><small>pro Monat</small></div>
          <div><span>9–12 Courts</span><b>129 €</b><small>pro Monat</small></div>
          <div><span>13+ Courts</span><b>Anfrage</b><small>individuell</small></div>
        </div>
        <p class="fine" style="color:var(--muted)">Für Licht- und Zutrittssteuerung sind Relais und elektrische Schlösser zu installieren, diese sind nicht im Angebot enthalten. Alle Preise netto.</p>
      </div>
    </div>
  </div>
</section>

<section class="band" id="a-finanzierung">
  <div class="inner">
    <p class="label" data-type>Finanzierung</p>
    <h2 class="reveal">Flexibel <span class="hl">finanziert.</span></h2>
    <p class="lead">Ob kaufen, leasen oder Mietkauf, über den Finanzierungspartner von Pure Vending findest du die Variante, die zu dir passt. Konditionen bekommst du über uns.</p>
    <div class="vs">
      <article class="card reveal"><h3><span data-type>Leasing</span> <small>ab 109 €/Monat</small></h3><ul class="ticks"><li>Leasinggeber bleibt Eigentümer</li><li>Keine Kaufpflicht, Option auf Übernahme zum Restwert</li></ul></article>
      <article class="card reveal"><h3><span data-type>Mietkauf</span> <small>ab 104 €/Monat</small></h3><ul class="ticks"><li>Wirtschaftliches Eigentum ab Tag 1</li><li>Rechtliches Eigentum nach der letzten Rate</li></ul></article>
    </div>
    <div class="ideal"><span class="k">Ideal für</span><span>Tennisvereine</span><span>Padel-Clubs</span><span>Sporthallen</span><span>Sporthotels</span><span>Eventveranstalter</span></div>
    <p class="fine" style="color:var(--muted)">Monatliche Rate „ab“, abhängig von Laufzeit, Schlussrate und Konfiguration. Beispiel: 48 Monate, 20 % Schlussrate, Bonität vorausgesetzt. Steuerliche und bilanzielle Fragen klärst du bitte immer mit deinem Steuerberater.</p>
    <p style="margin-top:28px"><a class="btn" href="#kontakt">Angebot anfragen</a></p>
  </div>
</section>

<section class="band dark grid-bg" id="a-partner">
  <div class="inner">
    <p class="label" data-type>Unsere Automaten-Partner</p>
    <h2 class="reveal">Drei Partner. Ein <span class="kw">Ansprechpartner.</span></h2>
    <div class="cards c3">
      <article class="card reveal"><div class="k">Österreich</div><h3 data-type>Sportogo</h3><p>Dein Partner für digitale Verleih- und Verkaufsautomaten speziell für Padel. Plexiglasfächer mit LED, Smart Access und Lichtsteuerung, verknüpft mit deiner Buchungs-App.</p></article>
      <article class="card reveal"><div class="k">Gütersloh · 9 Länder</div><h3 data-type>Pure Vending</h3><p>Sport Vending. Next Level. Automatenlösungen für Padel- und Tennisanlagen mit RentalBOX und Kautionssystem, SportsBOX, DualBOX Lift und flexibler Finanzierung. Dazu Online-Verwaltung, Mobile App und 21,5" Touchscreens mit digitalem Warenkorb und Werbe-Display.</p></article>
      <article class="card reveal"><div class="k">Niederlande · Produktion Italien</div><h3 data-type>Zuply</h3><p>Premium Vending für Indoor-Clubs. Mehr Umsatz bei weniger Arbeit dank großem Fassungsvermögen, dazu Gewichtssensoren für maximale Sicherheit. Auf Wunsch komplett in deinem Branding.</p></article>
    </div>
  </div>
</section>

<section class="band grid-bg" id="a-faq" style="background-color:var(--grey-050)">
  <div class="inner">
    <p class="label" data-type>FAQ</p>
    <h2 class="reveal">Fragen zu <span class="hl">Padel-Automaten.</span></h2>
    <div class="faq-list">
<?php foreach ($automatenFaq as $f): ?>
      <details class="faq"><summary><h3><?= tc_h($f['frage']) ?></h3></summary><p><?= $f['antwort'] ?></p></details>
<?php endforeach; ?>
    </div>
  </div>
</section>

<?php $tcPreselect = ['Automatenlösungen']; $tcFormButton = 'Angebot anfragen'; $tcKontaktLead = 'Wir sind für dich da. Laura, Philipp, Christian und Martin aus unserem Sales Team beraten dich zu deinem Padel-Automaten. Schreib an <a href="mailto:info@padelbee.de" style="color:var(--yellow)">info@padelbee.de</a> oder nutze das Formular.'; include __DIR__ . '/inc/tc/kontakt-section.php'; ?>
<?php tc_page_end();
