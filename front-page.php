<!doctype html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php
wp_body_open();

$hero_cards = ruzhena_get_hero_cards();
$hero_text  = ruzhena_get_hero_text();

// Background image — falls back to Unsplash placeholder if not set in admin
$bg_url = $hero_cards['bg']['url'] ?? 'https://images.unsplash.com/photo-1519741497674-611481863552?w=2400&q=85';

// Helper: render a card div, hiding it if no image is assigned
function ruzhena_hero_card(array $cards, string $slot, string $fallback_url, string $fallback_cap): void {
    $url     = $cards[$slot]['url']     ?? '';
    $caption = $cards[$slot]['caption'] ?? '';
    $alt     = $cards[$slot]['alt']     ?? '';

    // If a CPT post exists for this slot, use its data; otherwise fall back to placeholders
    $img_src = $url ?: $fallback_url;
    $cap_txt = $url ? $caption : $fallback_cap;

    // Hide the card entirely only when there is neither a CPT image nor a fallback
    $hidden = (! $img_src) ? ' style="display:none"' : '';
    ?>
    <div class="card <?php echo esc_attr($slot); ?>"<?php echo $hidden; ?>>
      <img src="<?php echo esc_url($img_src); ?>" alt="<?php echo esc_attr($alt); ?>" loading="eager">
      <?php if ($cap_txt) : ?>
        <span class="cap">— <?php echo esc_html($cap_txt); ?></span>
      <?php endif; ?>
    </div>
    <?php
}
?>

<section class="hero" id="hero">

  <!-- Background layer — subtle parallax depth 0.4 -->
  <div class="layer" data-depth="0.4">
    <div class="bg" style="background-image:url('<?php echo esc_url($bg_url); ?>')"></div>
  </div>

  <!-- Navigation -->
  <nav class="nav" aria-label="Hauptnavigation">
    <a href="#hero" class="brand" aria-label="Ruzhena Photography — Zur Startseite">
      <span class="word">Ruzhena</span>
      <span class="sub">Photography</span>
    </a>

    <div class="links">
      <?php
      wp_nav_menu([
        'theme_location' => 'primary',
        'container'      => false,
        'items_wrap'     => '%3$s',
        'walker'         => new class extends Walker_Nav_Menu {
          public function start_el(&$output, $data_object, $depth = 0, $args = null, $current_object_id = 0): void {
            $output .= '<a href="' . esc_url($data_object->url) . '">' . esc_html($data_object->title) . '</a>';
          }
        },
        'fallback_cb' => function () {
          echo '<a href="#hero">Home</a>';
          echo '<a href="#work">Portfolio</a>';
          echo '<a href="#pricing">Preise</a>';
          echo '<a href="#about">Über mich</a>';
          echo '<a href="#faq">FAQ</a>';
        },
      ]);
      ?>
    </div>

    <a href="#booking" class="cta">Termin Buchen</a>
  </nav>

  <!-- Far-depth cards (depth 1.2 — small, subtle movement) -->
  <div class="layer" data-depth="1.2">
    <?php ruzhena_hero_card($hero_cards, 'c8', 'https://images.unsplash.com/photo-1517841905240-472988babdf9?w=400&q=80', 'Editorial'); ?>
    <?php ruzhena_hero_card($hero_cards, 'c7', 'https://images.unsplash.com/photo-1531123897727-8f129e1688ce?w=400&q=80', 'Porträt'); ?>
    <?php ruzhena_hero_card($hero_cards, 'c5', 'https://images.unsplash.com/photo-1488716820095-cbe80883c496?w=400&q=80', 'Familie'); ?>
  </div>

  <!-- Title layer (depth 0 — fixed, no parallax) -->
  <div class="layer title-wrap" data-depth="0">
    <div class="over"><?php echo esc_html($hero_text['overline']); ?></div>
    <h1 class="title"><?php echo esc_html($hero_text['title']); ?></h1>
    <div class="kicker"><?php echo esc_html($hero_text['kicker']); ?></div>
  </div>

  <!-- Mid-depth cards (depth 2.2) -->
  <div class="layer" data-depth="2.2">
    <?php ruzhena_hero_card($hero_cards, 'c1', 'https://images.unsplash.com/photo-1529139574466-a303027c1d8b?w=500&q=80', 'Hochzeit'); ?>
    <?php ruzhena_hero_card($hero_cards, 'c6', 'https://images.unsplash.com/photo-1524504388940-b1c1722653e1?w=500&q=80', 'Studio'); ?>
  </div>

  <!-- Foreground cards (depth 3.8 — largest parallax) -->
  <div class="layer" data-depth="3.8">
    <?php ruzhena_hero_card($hero_cards, 'c2', 'https://images.unsplash.com/photo-1496440737103-cd596325d314?w=600&q=85', 'Marie'); ?>
    <?php ruzhena_hero_card($hero_cards, 'c3', 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?w=700&q=85', 'Am Hafen'); ?>
    <?php ruzhena_hero_card($hero_cards, 'c4', 'https://images.unsplash.com/photo-1544717305-2782549b5136?w=600&q=85', 'Newborn'); ?>
  </div>

  <!-- Scroll hint -->
  <div class="scroll">
    <div class="lbl">Scrollen</div>
    <div class="line"></div>
  </div>

</section>


<!-- ============================================================ -->
<!-- RECENT WORK                                                   -->
<!-- ============================================================ -->
<section class="section section--ink" id="work">
  <div class="section-head reveal">
    <div class="eyebrow" style="color: var(--brand-gold)">Neueste Arbeiten</div>
    <h2 class="display section-title">Aus dem<br><em>Studio</em> &amp; den Feldern</h2>
    <p class="section-lead">
      Eine Auswahl aus den letzten Monaten — Hochzeiten in der Lüneburger
      Heide, ruhige Porträts im Atelier, ein Editorial für SCHÖN! Magazin.
    </p>
  </div>

  <div class="gallery">
    <figure class="g g--tall reveal" data-delay="0">
      <img src="https://images.unsplash.com/photo-1502323777036-f29e3972d82f?w=900&q=85" alt="Hochzeit in Lüneburg" loading="lazy">
      <figcaption><span class="num">01</span><span>Hochzeit · Lüneburg</span></figcaption>
    </figure>
    <figure class="g g--wide reveal" data-delay="80">
      <img src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=1100&q=85" alt="Porträt im Studio Altona" loading="lazy">
      <figcaption><span class="num">02</span><span>Porträt · Studio Altona</span></figcaption>
    </figure>
    <figure class="g g--sq reveal" data-delay="160">
      <img src="https://images.unsplash.com/photo-1515462277126-2dd0c162007a?w=800&q=85" alt="Editorial für SCHÖN! Magazin" loading="lazy">
      <figcaption><span class="num">03</span><span>Editorial · SCHÖN!</span></figcaption>
    </figure>
    <figure class="g g--sq reveal" data-delay="0">
      <img src="https://images.unsplash.com/photo-1519225421980-715cb0215aed?w=800&q=85" alt="Familienfoto am Elbufer" loading="lazy">
      <figcaption><span class="num">04</span><span>Familie · Elbufer</span></figcaption>
    </figure>
    <figure class="g g--wide reveal" data-delay="80">
      <img src="https://images.unsplash.com/photo-1500917293891-ef795e70e1f6?w=1100&q=85" alt="Brautpaar in der Lüneburger Heide" loading="lazy">
      <figcaption><span class="num">05</span><span>Brautpaar · Heide</span></figcaption>
    </figure>
    <figure class="g g--tall reveal" data-delay="160">
      <img src="https://images.unsplash.com/photo-1529626455594-4ff0802cfb7e?w=900&q=85" alt="Neugeborenes Zuhause" loading="lazy">
      <figcaption><span class="num">06</span><span>Newborn · Zuhause</span></figcaption>
    </figure>
  </div>

  <div class="section-foot reveal">
    <a href="#" class="btn-ghost" style="color:#fff">Gesamtes Portfolio</a>
  </div>
</section>


<!-- ============================================================ -->
<!-- ABOUT                                                         -->
<!-- ============================================================ -->
<section class="section section--cream" id="about">
  <div class="about">
    <div class="about__media reveal">
      <div class="about__frame">
        <img src="https://images.unsplash.com/photo-1554151228-14d9def656e4?w=900&q=85" alt="Ruzhena, Porträt" loading="lazy">
      </div>
      <div class="about__badge">
        <div class="badge-line">— Est. 2015 —</div>
        <div class="badge-num">10<sup>+</sup></div>
        <div class="badge-line">Jahre hinter der Kamera</div>
      </div>
    </div>

    <div class="about__text reveal">
      <div class="eyebrow" style="color: var(--brand-gold-deep)">Über mich</div>
      <h2 class="display section-title">Hallo, ich bin<br><em>Ruzhena.</em></h2>

      <p>
        Ich fotografiere seit über zehn Jahren — angefangen mit einer alten
        Pentax meiner Großmutter in Sofia, heute mit einem kleinen Studio
        in Hamburg-Altona. Was geblieben ist: die Liebe zum natürlichen
        Licht und zu Menschen, die sich vor der Kamera trauen, ein bisschen
        sie selbst zu sein.
      </p>
      <p>
        Meine Bilder sind ruhig. Sie suchen nicht das große Pathos, sondern
        den Moment dazwischen — das Lachen, bevor die Pose sitzt; den
        Atemzug, bevor das „Ja" fällt. Wenn dir das gefällt, lass uns reden.
      </p>

      <div class="about__meta">
        <div>
          <div class="meta-label">Basiert in</div>
          <div class="meta-value">Hamburg-Altona</div>
        </div>
        <div>
          <div class="meta-label">Reisen für</div>
          <div class="meta-value">Europa &amp; weiter</div>
        </div>
        <div>
          <div class="meta-label">Veröffentlicht in</div>
          <div class="meta-value">SCHÖN!, Vogue.it</div>
        </div>
      </div>

      <div class="about__sign">
        <span class="sig">Ruzhena</span>
        <span class="sig-sub">Inhaberin &amp; Fotografin</span>
      </div>
    </div>
  </div>
</section>


<!-- ============================================================ -->
<!-- PRICING                                                       -->
<!-- ============================================================ -->
<section class="section section--ink" id="pricing">
  <div class="section-head section-head--center reveal">
    <div class="eyebrow" style="color: var(--brand-gold)">Preisliste</div>
    <h2 class="display section-title">Klare <em>Preise,</em><br>persönliche Momente.</h2>
    <p class="section-lead">
      Jedes Paket beinhaltet ein Vorgespräch, das Shooting bei dir
      Zuhause oder Outdoor, sowie eine Online-Galerie zum Auswählen
      deiner Lieblingsbilder.
    </p>
  </div>

  <div class="pricing">
    <article class="price reveal" data-delay="0">
      <header>
        <div class="price__tag">— I —</div>
        <div class="price__name">Familie</div>
        <div class="price__sub">Unvergessliche Momente</div>
      </header>
      <div class="price__amount">
        <span class="num">149&thinsp;€</span>
      </div>
      <div class="price__hero">5 Bilder als Dateien</div>
      <ul class="price__list">
        <li>Persönliches Vorgespräch</li>
        <li>30–40&nbsp;Min. Fotoshooting</li>
        <li>Bei dir Zuhause oder Outdoor</li>
        <li>Online-Galerie zum Auswählen</li>
      </ul>
      <a href="#booking" class="btn-ghost" style="color:#fff">Termin Buchen</a>
    </article>

    <article class="price reveal" data-delay="80">
      <header>
        <div class="price__tag">— II —</div>
        <div class="price__name">Baby-Bauch</div>
        <div class="price__sub">Die Zeit davor</div>
      </header>
      <div class="price__amount">
        <span class="num">129&thinsp;€</span>
      </div>
      <div class="price__hero">3 Bilder als Dateien</div>
      <ul class="price__list">
        <li>Persönliches Vorgespräch</li>
        <li>30–40&nbsp;Min. Fotoshooting</li>
        <li>Bei dir Zuhause oder Outdoor</li>
        <li>Online-Galerie zum Auswählen</li>
      </ul>
      <a href="#booking" class="btn-ghost" style="color:#fff">Termin Buchen</a>
    </article>

    <article class="price reveal" data-delay="160">
      <header>
        <div class="price__tag">— III —</div>
        <div class="price__name">Neugeborene</div>
        <div class="price__sub">Die ersten Tage</div>
      </header>
      <div class="price__amount">
        <span class="num">159&thinsp;€</span>
      </div>
      <div class="price__hero">5 Bilder als Dateien</div>
      <ul class="price__list">
        <li>Persönliches Vorgespräch</li>
        <li>30–40&nbsp;Min. Fotoshooting</li>
        <li>Bei dir Zuhause oder Outdoor</li>
        <li>Online-Galerie zum Auswählen</li>
      </ul>
      <a href="#booking" class="btn-ghost" style="color:#fff">Termin Buchen</a>
    </article>

    <article class="price reveal" data-delay="240">
      <header>
        <div class="price__tag">— IV —</div>
        <div class="price__name">Reportage</div>
        <div class="price__sub">Taufe · Kommunion · Standesamt</div>
      </header>
      <div class="price__amount">
        <span class="num">249&thinsp;€</span>
        <span class="per">/ Stunde</span>
      </div>
      <div class="price__hero">ca. 40 Bilder pro Stunde</div>
      <ul class="price__list">
        <li>Persönliches Vorgespräch</li>
        <li>Begleitung deiner Feier</li>
        <li>Flexibel buchbar</li>
        <li>Online-Galerie zum Auswählen</li>
      </ul>
      <a href="#booking" class="btn-ghost" style="color:#fff">Termin Buchen</a>
    </article>
  </div>

  <!-- Extras + KiTa -->
  <div class="addons reveal">
    <article class="addon">
      <div class="addon__head">
        <div class="eyebrow" style="color: var(--brand-gold)">Individuelle Extras</div>
        <h3 class="addon__title">Mehr <em>Bilder,</em><br>wenn du magst.</h3>
        <p class="addon__copy">
          Wenn dir in der Galerie mehr Bilder gefallen, kannst du
          jederzeit nachbuchen — einzeln oder als Paket.
        </p>
      </div>
      <ul class="addon__list">
        <li><span>Einzelbild</span><span class="dotline"></span><span class="amt">19,90&thinsp;€</span></li>
        <li><span>10 Bilder</span><span class="dotline"></span><span class="amt">179,00&thinsp;€</span></li>
        <li><span>20 Bilder</span><span class="dotline"></span><span class="amt">239,00&thinsp;€</span></li>
        <li><span>30 Bilder</span><span class="dotline"></span><span class="amt">299,00&thinsp;€</span></li>
        <li class="row--accent"><span>Alle guten Bilder</span><span class="dotline"></span><span class="amt">499,00&thinsp;€</span></li>
      </ul>
    </article>

    <article class="addon">
      <div class="addon__head">
        <div class="eyebrow" style="color: var(--brand-gold)">KiTa Fotografie</div>
        <h3 class="addon__title"><em>Kindergarten-</em><br>Shootings.</h3>
        <p class="addon__copy">
          Persönliche Bilder für jede Familie — mit Online-Galerie
          zum Auswählen, gedruckten Abzügen und digitalen Dateien.
        </p>
      </div>

      <div class="kita-set">
        <div class="kita-set__head">
          <div class="kita-set__name">Set Gedruckt</div>
          <div class="kita-set__price">23&thinsp;€</div>
        </div>
        <div class="kita-set__body">
          2 Portraits (13&times;18 + digital)<br>
          1 Gruppenfoto (13&times;18) · 16 Stickers (3&times;4)
        </div>
      </div>

      <div class="kita-grid">
        <div class="kita-col">
          <div class="kita-col__label">Einzeln Gedruckt</div>
          <ul class="addon__list addon__list--mini">
            <li><span>Gruppenfoto 13&times;18</span><span class="amt">7&thinsp;€</span></li>
            <li><span>Stickers (3&times;4)</span><span class="amt">10&thinsp;€</span></li>
            <li><span>Fachabzug 13&times;18</span><span class="amt">5&thinsp;€</span></li>
            <li><span>Fachabzug 15&times;21</span><span class="amt">7&thinsp;€</span></li>
            <li><span>Fachabzug 20&times;30</span><span class="amt">10&thinsp;€</span></li>
          </ul>
        </div>
        <div class="kita-col">
          <div class="kita-col__label">Als Datei</div>
          <ul class="addon__list addon__list--mini">
            <li><span>Einzelbild</span><span class="amt">9&thinsp;€</span></li>
            <li><span>Ab 5 Bilder</span><span class="amt">7&thinsp;€</span></li>
            <li><span>Ab 10 Bilder</span><span class="amt">5&thinsp;€</span></li>
            <li><span>Alle Bilder</span><span class="amt">65&thinsp;€</span></li>
            <li><span>Geschwister-Aufnahme</span><span class="amt">+10&thinsp;€</span></li>
          </ul>
        </div>
      </div>
    </article>
  </div>

  <p class="price-foot reveal">
    Alle Preise inkl. gesetzl. USt. — Anzahlung sichert deinen Termin.
  </p>
</section>


<!-- ============================================================ -->
<!-- PROCESS — 6 Steps                                             -->
<!-- ============================================================ -->
<section class="section section--cream" id="process">
  <div class="section-head reveal">
    <div class="eyebrow" style="color: var(--brand-gold-deep)">So funktioniert's</div>
    <h2 class="display section-title">Vom ersten <em>Hallo</em><br>bis zum letzten Abzug.</h2>
    <p class="section-lead">
      Ein klarer Ablauf — damit du dich aufs Wesentliche konzentrieren
      kannst: vor der Kamera zu sein.
    </p>
  </div>

  <ol class="steps">
    <li class="step reveal" data-delay="0">
      <div class="step__num">01</div>
      <div class="step__body">
        <h3>Kennenlernen</h3>
        <p>Eine kurze Nachricht, ein Telefonat oder ein Kaffee bei mir
          im Studio. Wir schauen, ob die Chemie stimmt — kostenlos und
          unverbindlich.</p>
      </div>
    </li>
    <li class="step reveal" data-delay="80">
      <div class="step__num">02</div>
      <div class="step__body">
        <h3>Konzept &amp; Moodboard</h3>
        <p>Du bekommst ein persönliches Moodboard mit Stimmungen,
          Locations und Stylinghinweisen. Alles abgestimmt auf dich,
          nichts von der Stange.</p>
      </div>
    </li>
    <li class="step reveal" data-delay="160">
      <div class="step__num">03</div>
      <div class="step__body">
        <h3>Termin &amp; Vorbereitung</h3>
        <p>Wir fixieren Datum, Location und Ablauf. Eine Checkliste
          mit Outfits und Timing schickt's per Mail — damit am
          Shoot-Tag alles sitzt.</p>
      </div>
    </li>
    <li class="step reveal" data-delay="0">
      <div class="step__num">04</div>
      <div class="step__body">
        <h3>Der Shooting-Tag</h3>
        <p>Wir nehmen uns Zeit. Erste Bilder zum Ankommen, dann tiefer.
          Keine Posen-Drills — ich führe behutsam, du bist du.</p>
      </div>
    </li>
    <li class="step reveal" data-delay="80">
      <div class="step__num">05</div>
      <div class="step__body">
        <h3>Auswahl &amp; Bearbeitung</h3>
        <p>Innerhalb von zwei Wochen siehst du eine erste Vorauswahl
          in deiner privaten Galerie. Die finalen Bilder werden
          farblich von Hand abgestimmt.</p>
      </div>
    </li>
    <li class="step reveal" data-delay="160">
      <div class="step__num">06</div>
      <div class="step__body">
        <h3>Lieferung &amp; Drucke</h3>
        <p>Hochauflösende Downloads, optionale Fine-Art-Prints auf
          Hahnemühle-Papier und — wenn du magst — ein gebundenes
          Erinnerungsalbum.</p>
      </div>
    </li>
  </ol>

  <div class="section-foot reveal">
    <a href="#booking" class="btn-gold">Termin Buchen</a>
  </div>
</section>


<!-- ============================================================ -->
<!-- FAQ                                                           -->
<!-- ============================================================ -->
<section class="section section--ink" id="faq">
  <div class="faq">
    <div class="faq__head reveal">
      <div class="eyebrow" style="color: var(--brand-gold)">Häufige Fragen</div>
      <h2 class="display section-title">Was du <em>vielleicht</em><br>noch wissen willst.</h2>
      <p class="section-lead">
        Wenn deine Frage hier nicht dabei ist — schreib mir einfach.
        Antwort meist innerhalb von 24&nbsp;Stunden.
      </p>
      <a href="#booking" class="btn-gold" style="margin-top: 28px; display: inline-block;">Frage stellen</a>
    </div>

    <div class="faq__list reveal">
      <details>
        <summary>
          <span>Wie weit im Voraus sollte ich buchen?</span>
          <span class="plus" aria-hidden="true"></span>
        </summary>
        <div class="answer">
          Für Hochzeiten gerne 9–12&nbsp;Monate vorher — die Saison von
          Mai bis September ist schnell ausgebucht. Porträts und
          Editorials lassen sich meist innerhalb von 2–4&nbsp;Wochen
          realisieren.
        </div>
      </details>
      <details>
        <summary>
          <span>Reist du auch außerhalb Hamburgs?</span>
          <span class="plus" aria-hidden="true"></span>
        </summary>
        <div class="answer">
          Sehr gerne. Innerhalb Norddeutschlands sind Reisen inklusive,
          für Termine in Europa fällt eine kleine Reisepauschale an.
          Destination Weddings habe ich u.&nbsp;a. in Toskana, Mallorca
          und Sofia begleitet.
        </div>
      </details>
      <details>
        <summary>
          <span>Wann erhalte ich die fertigen Bilder?</span>
          <span class="plus" aria-hidden="true"></span>
        </summary>
        <div class="answer">
          Eine Vorschau (10–15&nbsp;Bilder) bekommst du innerhalb einer
          Woche. Die vollständige Galerie ist bei Porträts nach
          2&nbsp;Wochen, bei Hochzeiten nach 6–8&nbsp;Wochen fertig.
        </div>
      </details>
      <details>
        <summary>
          <span>Bearbeitest du jedes Bild von Hand?</span>
          <span class="plus" aria-hidden="true"></span>
        </summary>
        <div class="answer">
          Ja. Farbgebung, Licht und Stimmung stimme ich Bild für Bild
          ab — kein KI-Preset, keine Massenbearbeitung. Aufwendige
          Retusche (z.&nbsp;B. für Magazine) erfolgt im Studio.
        </div>
      </details>
      <details>
        <summary>
          <span>Was passiert bei schlechtem Wetter?</span>
          <span class="plus" aria-hidden="true"></span>
        </summary>
        <div class="answer">
          Wir verschieben kostenfrei oder ziehen ins Studio. Manche
          der schönsten Bilder entstehen ohnehin bei diffusem
          Himmel — leichter Regen ist also kein Showstopper.
        </div>
      </details>
      <details>
        <summary>
          <span>Wem gehören die Bilder?</span>
          <span class="plus" aria-hidden="true"></span>
        </summary>
        <div class="answer">
          Das Urheberrecht bleibt bei mir, du erhältst aber ein
          umfassendes privates Nutzungsrecht. Für gewerbliche Nutzung
          klären wir Lizenzen individuell — fair und transparent.
        </div>
      </details>
      <details>
        <summary>
          <span>Wie läuft die Bezahlung ab?</span>
          <span class="plus" aria-hidden="true"></span>
        </summary>
        <div class="answer">
          30&nbsp;% Anzahlung sichert deinen Termin, der Rest ist nach
          der Lieferung fällig. Ratenzahlung über 2–3&nbsp;Monate
          biete ich auf Anfrage gerne an.
        </div>
      </details>
    </div>
  </div>
</section>


<!-- ============================================================ -->
<!-- REVIEWS                                                       -->
<!-- ============================================================ -->
<section class="section section--cream" id="reviews">
  <div class="section-head section-head--center reveal">
    <div class="eyebrow" style="color: var(--brand-gold-deep)">Was Kund:innen sagen</div>
    <h2 class="display section-title">Echte <em>Worte,</em><br>echte Menschen.</h2>
    <div class="stars">
      <span>&#9733;</span><span>&#9733;</span><span>&#9733;</span><span>&#9733;</span><span>&#9733;</span>
      <span class="stars__num">4.97 / 5 · 142 Bewertungen</span>
    </div>
  </div>

  <div class="reviews">
    <figure class="review reveal" data-delay="0">
      <blockquote>
        Ruzhena hat unsere Hochzeit so eingefangen, wie sie sich
        angefühlt hat — nicht wie sie aussah. Jedes Bild ein
        eigener kleiner Film.
      </blockquote>
      <figcaption>
        <img src="https://images.unsplash.com/photo-1438761681033-6461ffad8d80?w=200&q=80" alt="Marie und Jonas" width="48" height="48" loading="lazy">
        <div>
          <div class="who">Marie &amp; Jonas</div>
          <div class="what">Hochzeit · Lüneburger Heide</div>
        </div>
      </figcaption>
    </figure>

    <figure class="review reveal" data-delay="100">
      <blockquote>
        Selten so entspannt vor einer Kamera gewesen. Das Editorial
        für unsere Kampagne war pünktlich, präzise und genau die
        Stimmung, die wir wollten.
      </blockquote>
      <figcaption>
        <img src="https://images.unsplash.com/photo-1544005313-94ddf0286df2?w=200&q=80" alt="Lina Voss" width="48" height="48" loading="lazy">
        <div>
          <div class="who">Lina Voss</div>
          <div class="what">Creative Director · Acne&nbsp;DE</div>
        </div>
      </figcaption>
    </figure>

    <figure class="review reveal" data-delay="200">
      <blockquote>
        Wir wollten Familienbilder, die nicht peinlich an der Wand
        hängen. Bekommen haben wir Erinnerungen, die wir den Kindern
        mal weitergeben.
      </blockquote>
      <figcaption>
        <img src="https://images.unsplash.com/photo-1487412720507-e7ab37603c6f?w=200&q=80" alt="Familie Hartmann" width="48" height="48" loading="lazy">
        <div>
          <div class="who">Familie Hartmann</div>
          <div class="what">Porträt · Elbufer</div>
        </div>
      </figcaption>
    </figure>

    <figure class="review reveal" data-delay="0">
      <blockquote>
        Vom ersten Mail bis zur Übergabe der USB-Box: einfach
        professionell. Und die Bilder? Mein Mann weint immer noch.
        (Im guten Sinne.)
      </blockquote>
      <figcaption>
        <img src="https://images.unsplash.com/photo-1531123897727-8f129e1688ce?w=200&q=80" alt="Sophie K." width="48" height="48" loading="lazy">
        <div>
          <div class="who">Sophie K.</div>
          <div class="what">Hochzeit · Mallorca</div>
        </div>
      </figcaption>
    </figure>
  </div>
</section>


<!-- ============================================================ -->
<!-- FOOTER / BOOKING                                              -->
<!-- ============================================================ -->
<footer class="footer" id="booking">
  <div class="footer__cta reveal">
    <div class="eyebrow" style="color: var(--brand-gold)">Lass uns reden</div>
    <h2 class="display footer__title">
      Vielleicht ist heute<br>der <em>Anfang</em> von etwas.
    </h2>
    <a href="mailto:hallo@ruzhena.de" class="footer__mail">hallo@ruzhena.de</a>
    <a href="#" class="btn-gold" style="margin-top: 32px; display: inline-block;">Termin Buchen</a>
  </div>

  <div class="footer__cols">
    <div class="fcol">
      <div class="fcol__brand">
        <div class="word">Ruzhena</div>
        <div class="sub">Photography</div>
      </div>
      <p class="fcol__copy">
        Porträt-, Hochzeits- und Editorial-Fotografie aus Hamburg.
        Persönlich, ruhig, ehrlich.
      </p>
    </div>
    <div class="fcol">
      <div class="fcol__label">Studio</div>
      <p>
        Große Brunnenstraße 63<br>
        22763 Hamburg-Altona<br>
        Nach Vereinbarung
      </p>
    </div>
    <div class="fcol">
      <div class="fcol__label">Kontakt</div>
      <p>
        <a href="mailto:hallo@ruzhena.de">hallo@ruzhena.de</a><br>
        <a href="tel:+4940000000">+49 40 000 000</a><br>
        Mo–Fr · 10–18 Uhr
      </p>
    </div>
    <div class="fcol">
      <div class="fcol__label">Folgen</div>
      <p>
        <a href="#">Instagram</a><br>
        <a href="#">Behance</a><br>
        <a href="#">Pinterest</a>
      </p>
    </div>
  </div>

  <div class="footer__base">
    <span>&#169; 2026 Ruzhena Mihaylova</span>
    <span class="dot-sep">·</span>
    <a href="#">Impressum</a>
    <span class="dot-sep">·</span>
    <a href="#">Datenschutz</a>
    <span class="dot-sep">·</span>
    <a href="#">AGB</a>
  </div>
</footer>


<!-- Custom cursor (full-page) -->
<div class="dot" id="dot"></div>

<?php wp_footer(); ?>
</body>
</html>
