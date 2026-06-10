<!doctype html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?><?php if (current_user_can('manage_options')) echo ' data-editor="true"'; ?>>
<?php
wp_body_open();

$hero_cards = ruzhena_get_hero_cards();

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
    <div class="card <?php echo esc_attr($slot); ?>" data-slot="<?php echo esc_attr($slot); ?>"<?php echo $hidden; ?>>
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
    <div class="bg" data-slot="bg" style="background-image:url('<?php echo esc_url($bg_url); ?>')"></div>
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
    <div class="over" data-key="hero_overline"><?php echo wp_kses_post(ruzhena_get_section_text('hero_overline', 'Porträt · Editorial · Lifestyle')); ?></div>
    <h1 class="title" data-key="hero_title"><?php echo wp_kses_post(ruzhena_get_section_text('hero_title', 'Stille Momente, ehrlich festgehalten.')); ?></h1>
    <div class="kicker" data-key="hero_kicker"><?php echo wp_kses_post(ruzhena_get_section_text('hero_kicker', '— Hamburg · Seit 2015 —')); ?></div>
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
    <div class="eyebrow" style="color: var(--brand-gold)" data-key="work_eyebrow"><?php echo wp_kses_post(ruzhena_get_section_text('work_eyebrow', 'Neueste Arbeiten')); ?></div>
    <h2 class="display section-title" data-key="work_heading"><?php echo wp_kses_post(ruzhena_get_section_text('work_heading', 'Aus dem<br><em>Studio</em> &amp; den Feldern')); ?></h2>
    <p class="section-lead">
      Eine Auswahl aus den letzten Monaten — Hochzeiten in der Lüneburger
      Heide, ruhige Porträts im Atelier, ein Editorial für SCHÖN! Magazin.
    </p>
  </div>

  <div class="gallery">
    <figure class="g g--tall reveal" data-delay="0">
      <img src="<?php echo ruzhena_get_section_image('work_img_1', 'https://images.unsplash.com/photo-1502323777036-f29e3972d82f?w=900&q=85'); ?>" alt="Hochzeit in Lüneburg" loading="lazy" data-image-key="work_img_1">
      <figcaption><span class="num">01</span><span>Hochzeit · Lüneburg</span></figcaption>
    </figure>
    <figure class="g g--wide reveal" data-delay="80">
      <img src="<?php echo ruzhena_get_section_image('work_img_2', 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=1100&q=85'); ?>" alt="Porträt im Studio Altona" loading="lazy" data-image-key="work_img_2">
      <figcaption><span class="num">02</span><span>Porträt · Studio Altona</span></figcaption>
    </figure>
    <figure class="g g--sq reveal" data-delay="160">
      <img src="<?php echo ruzhena_get_section_image('work_img_3', 'https://images.unsplash.com/photo-1515462277126-2dd0c162007a?w=800&q=85'); ?>" alt="Editorial für SCHÖN! Magazin" loading="lazy" data-image-key="work_img_3">
      <figcaption><span class="num">03</span><span>Editorial · SCHÖN!</span></figcaption>
    </figure>
    <figure class="g g--sq reveal" data-delay="0">
      <img src="<?php echo ruzhena_get_section_image('work_img_4', 'https://images.unsplash.com/photo-1519225421980-715cb0215aed?w=800&q=85'); ?>" alt="Familienfoto am Elbufer" loading="lazy" data-image-key="work_img_4">
      <figcaption><span class="num">04</span><span>Familie · Elbufer</span></figcaption>
    </figure>
    <figure class="g g--wide reveal" data-delay="80">
      <img src="<?php echo ruzhena_get_section_image('work_img_5', 'https://images.unsplash.com/photo-1500917293891-ef795e70e1f6?w=1100&q=85'); ?>" alt="Brautpaar in der Lüneburger Heide" loading="lazy" data-image-key="work_img_5">
      <figcaption><span class="num">05</span><span>Brautpaar · Heide</span></figcaption>
    </figure>
    <figure class="g g--tall reveal" data-delay="160">
      <img src="<?php echo ruzhena_get_section_image('work_img_6', 'https://images.unsplash.com/photo-1529626455594-4ff0802cfb7e?w=900&q=85'); ?>" alt="Neugeborenes Zuhause" loading="lazy" data-image-key="work_img_6">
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
        <img src="<?php echo ruzhena_get_section_image('about_photo', 'https://images.unsplash.com/photo-1554151228-14d9def656e4?w=900&q=85'); ?>" alt="Ruzhena, Porträt" loading="lazy" data-image-key="about_photo">
      </div>
    </div>

    <div class="about__text reveal">
      <div class="eyebrow" style="color: var(--brand-gold-deep)">Über mich</div>
      <h2 class="display section-title" data-key="about_heading"><?php echo wp_kses_post(ruzhena_get_section_text('about_heading', 'Hallo, ich bin<br><em>Ruzhena.</em>')); ?></h2>

      <p data-key="about_bio_1"><?php echo wp_kses_post(ruzhena_get_section_text('about_bio_1', 'Ich fotografiere seit über zehn Jahren — angefangen mit einer alten Pentax meiner Großmutter in Sofia, heute mit einem kleinen Studio in Hamburg-Altona. Was geblieben ist: die Liebe zum natürlichen Licht und zu Menschen, die sich vor der Kamera trauen, ein bisschen sie selbst zu sein.')); ?></p>
      <p data-key="about_bio_2"><?php echo wp_kses_post(ruzhena_get_section_text('about_bio_2', 'Meine Bilder sind ruhig. Sie suchen nicht das große Pathos, sondern den Moment dazwischen — das Lachen, bevor die Pose sitzt; den Atemzug, bevor das „Ja" fällt. Wenn dir das gefällt, lass uns reden.')); ?></p>

      <div class="about__meta">
        <div>
          <div class="meta-label" data-key="about_meta_label_location"><?php echo wp_kses_post(ruzhena_get_section_text('about_meta_label_location', 'Basiert in')); ?></div>
          <div class="meta-value" data-key="about_meta_location"><?php echo wp_kses_post(ruzhena_get_section_text('about_meta_location', 'Hamburg-Altona')); ?></div>
        </div>
        <div>
          <div class="meta-label" data-key="about_meta_label_travel"><?php echo wp_kses_post(ruzhena_get_section_text('about_meta_label_travel', 'Reisen für')); ?></div>
          <div class="meta-value" data-key="about_meta_travel"><?php echo wp_kses_post(ruzhena_get_section_text('about_meta_travel', 'Europa &amp; weiter')); ?></div>
        </div>
        <div>
          <div class="meta-label" data-key="about_meta_label_published"><?php echo wp_kses_post(ruzhena_get_section_text('about_meta_label_published', 'Veröffentlicht in')); ?></div>
          <div class="meta-value" data-key="about_meta_published"><?php echo wp_kses_post(ruzhena_get_section_text('about_meta_published', 'SCHÖN!, Vogue.it')); ?></div>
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
    <div class="eyebrow" style="color: var(--brand-gold)" data-key="pricing_eyebrow"><?php echo wp_kses_post(ruzhena_get_section_text('pricing_eyebrow', 'Preisliste')); ?></div>
    <h2 class="display section-title" data-key="pricing_heading"><?php echo wp_kses_post(ruzhena_get_section_text('pricing_heading', 'Klare <em>Preise,</em><br>persönliche Momente.')); ?></h2>
    <p class="section-lead" data-key="pricing_lead"><?php echo wp_kses_post(ruzhena_get_section_text('pricing_lead', 'Jedes Paket beinhaltet ein Vorgespräch, das Shooting bei dir Zuhause oder Outdoor, sowie eine Online-Galerie zum Auswählen deiner Lieblingsbilder.')); ?></p>
  </div>

  <div class="pricing">
    <article class="price reveal" data-delay="0">
      <header>
        <div class="price__tag">— I —</div>
        <div class="price__name" data-key="pricing_1_name"><?php echo wp_kses_post(ruzhena_get_section_text('pricing_1_name', 'Familie')); ?></div>
        <div class="price__sub" data-key="pricing_1_sub"><?php echo wp_kses_post(ruzhena_get_section_text('pricing_1_sub', 'Unvergessliche Momente')); ?></div>
      </header>
      <div class="price__amount">
        <span class="num" data-key="pricing_1_price"><?php echo wp_kses_post(ruzhena_get_section_text('pricing_1_price', '149&thinsp;€')); ?></span>
      </div>
      <div class="price__hero" data-key="pricing_1_hero"><?php echo wp_kses_post(ruzhena_get_section_text('pricing_1_hero', '5 Bilder als Dateien')); ?></div>
      <ul class="price__list">
        <li data-key="pricing_1_li_1"><?php echo wp_kses_post(ruzhena_get_section_text('pricing_1_li_1', 'Persönliches Vorgespräch')); ?></li>
        <li data-key="pricing_1_li_2"><?php echo wp_kses_post(ruzhena_get_section_text('pricing_1_li_2', '30–40&nbsp;Min. Fotoshooting')); ?></li>
        <li data-key="pricing_1_li_3"><?php echo wp_kses_post(ruzhena_get_section_text('pricing_1_li_3', 'Bei dir Zuhause oder Outdoor')); ?></li>
        <li data-key="pricing_1_li_4"><?php echo wp_kses_post(ruzhena_get_section_text('pricing_1_li_4', 'Online-Galerie zum Auswählen')); ?></li>
      </ul>
      <a href="#booking" class="btn-ghost" style="color:#fff">Termin Buchen</a>
    </article>

    <article class="price reveal" data-delay="80">
      <header>
        <div class="price__tag">— II —</div>
        <div class="price__name" data-key="pricing_2_name"><?php echo wp_kses_post(ruzhena_get_section_text('pricing_2_name', 'Baby-Bauch')); ?></div>
        <div class="price__sub" data-key="pricing_2_sub"><?php echo wp_kses_post(ruzhena_get_section_text('pricing_2_sub', 'Die Zeit davor')); ?></div>
      </header>
      <div class="price__amount">
        <span class="num" data-key="pricing_2_price"><?php echo wp_kses_post(ruzhena_get_section_text('pricing_2_price', '129&thinsp;€')); ?></span>
      </div>
      <div class="price__hero" data-key="pricing_2_hero"><?php echo wp_kses_post(ruzhena_get_section_text('pricing_2_hero', '3 Bilder als Dateien')); ?></div>
      <ul class="price__list">
        <li data-key="pricing_2_li_1"><?php echo wp_kses_post(ruzhena_get_section_text('pricing_2_li_1', 'Persönliches Vorgespräch')); ?></li>
        <li data-key="pricing_2_li_2"><?php echo wp_kses_post(ruzhena_get_section_text('pricing_2_li_2', '30–40&nbsp;Min. Fotoshooting')); ?></li>
        <li data-key="pricing_2_li_3"><?php echo wp_kses_post(ruzhena_get_section_text('pricing_2_li_3', 'Bei dir Zuhause oder Outdoor')); ?></li>
        <li data-key="pricing_2_li_4"><?php echo wp_kses_post(ruzhena_get_section_text('pricing_2_li_4', 'Online-Galerie zum Auswählen')); ?></li>
      </ul>
      <a href="#booking" class="btn-ghost" style="color:#fff">Termin Buchen</a>
    </article>

    <article class="price reveal" data-delay="160">
      <header>
        <div class="price__tag">— III —</div>
        <div class="price__name" data-key="pricing_3_name"><?php echo wp_kses_post(ruzhena_get_section_text('pricing_3_name', 'Neugeborene')); ?></div>
        <div class="price__sub" data-key="pricing_3_sub"><?php echo wp_kses_post(ruzhena_get_section_text('pricing_3_sub', 'Die ersten Tage')); ?></div>
      </header>
      <div class="price__amount">
        <span class="num" data-key="pricing_3_price"><?php echo wp_kses_post(ruzhena_get_section_text('pricing_3_price', '159&thinsp;€')); ?></span>
      </div>
      <div class="price__hero" data-key="pricing_3_hero"><?php echo wp_kses_post(ruzhena_get_section_text('pricing_3_hero', '5 Bilder als Dateien')); ?></div>
      <ul class="price__list">
        <li data-key="pricing_3_li_1"><?php echo wp_kses_post(ruzhena_get_section_text('pricing_3_li_1', 'Persönliches Vorgespräch')); ?></li>
        <li data-key="pricing_3_li_2"><?php echo wp_kses_post(ruzhena_get_section_text('pricing_3_li_2', '30–40&nbsp;Min. Fotoshooting')); ?></li>
        <li data-key="pricing_3_li_3"><?php echo wp_kses_post(ruzhena_get_section_text('pricing_3_li_3', 'Bei dir Zuhause oder Outdoor')); ?></li>
        <li data-key="pricing_3_li_4"><?php echo wp_kses_post(ruzhena_get_section_text('pricing_3_li_4', 'Online-Galerie zum Auswählen')); ?></li>
      </ul>
      <a href="#booking" class="btn-ghost" style="color:#fff">Termin Buchen</a>
    </article>

    <article class="price reveal" data-delay="240">
      <header>
        <div class="price__tag">— IV —</div>
        <div class="price__name" data-key="pricing_4_name"><?php echo wp_kses_post(ruzhena_get_section_text('pricing_4_name', 'Reportage')); ?></div>
        <div class="price__sub" data-key="pricing_4_sub"><?php echo wp_kses_post(ruzhena_get_section_text('pricing_4_sub', 'Taufe · Kommunion · Standesamt')); ?></div>
      </header>
      <div class="price__amount">
        <span class="num" data-key="pricing_4_price"><?php echo wp_kses_post(ruzhena_get_section_text('pricing_4_price', '249&thinsp;€')); ?></span>
        <span class="per" data-key="pricing_4_per"><?php echo wp_kses_post(ruzhena_get_section_text('pricing_4_per', '/ Stunde')); ?></span>
      </div>
      <div class="price__hero" data-key="pricing_4_hero"><?php echo wp_kses_post(ruzhena_get_section_text('pricing_4_hero', 'ca. 40 Bilder pro Stunde')); ?></div>
      <ul class="price__list">
        <li data-key="pricing_4_li_1"><?php echo wp_kses_post(ruzhena_get_section_text('pricing_4_li_1', 'Persönliches Vorgespräch')); ?></li>
        <li data-key="pricing_4_li_2"><?php echo wp_kses_post(ruzhena_get_section_text('pricing_4_li_2', 'Begleitung deiner Feier')); ?></li>
        <li data-key="pricing_4_li_3"><?php echo wp_kses_post(ruzhena_get_section_text('pricing_4_li_3', 'Flexibel buchbar')); ?></li>
        <li data-key="pricing_4_li_4"><?php echo wp_kses_post(ruzhena_get_section_text('pricing_4_li_4', 'Online-Galerie zum Auswählen')); ?></li>
      </ul>
      <a href="#booking" class="btn-ghost" style="color:#fff">Termin Buchen</a>
    </article>
  </div>

  <!-- Extras + KiTa -->
  <div class="addons reveal">
    <article class="addon">
      <div class="addon__head">
        <div class="eyebrow" style="color: var(--brand-gold)">Individuelle Extras</div>
        <h3 class="addon__title" data-key="extras_title"><?php echo wp_kses_post(ruzhena_get_section_text('extras_title', 'Mehr <em>Bilder,</em><br>wenn du magst.')); ?></h3>
        <p class="addon__copy" data-key="extras_copy"><?php echo wp_kses_post(ruzhena_get_section_text('extras_copy', 'Wenn dir in der Galerie mehr Bilder gefallen, kannst du jederzeit nachbuchen — einzeln oder als Paket.')); ?></p>
      </div>
      <ul class="addon__list">
        <li><span data-key="extras_li_1_label"><?php echo wp_kses_post(ruzhena_get_section_text('extras_li_1_label', 'Einzelbild')); ?></span><span class="dotline"></span><span class="amt" data-key="extras_li_1_amt"><?php echo wp_kses_post(ruzhena_get_section_text('extras_li_1_amt', '19,90&thinsp;€')); ?></span></li>
        <li><span data-key="extras_li_2_label"><?php echo wp_kses_post(ruzhena_get_section_text('extras_li_2_label', '10 Bilder')); ?></span><span class="dotline"></span><span class="amt" data-key="extras_li_2_amt"><?php echo wp_kses_post(ruzhena_get_section_text('extras_li_2_amt', '179,00&thinsp;€')); ?></span></li>
        <li><span data-key="extras_li_3_label"><?php echo wp_kses_post(ruzhena_get_section_text('extras_li_3_label', '20 Bilder')); ?></span><span class="dotline"></span><span class="amt" data-key="extras_li_3_amt"><?php echo wp_kses_post(ruzhena_get_section_text('extras_li_3_amt', '239,00&thinsp;€')); ?></span></li>
        <li><span data-key="extras_li_4_label"><?php echo wp_kses_post(ruzhena_get_section_text('extras_li_4_label', '30 Bilder')); ?></span><span class="dotline"></span><span class="amt" data-key="extras_li_4_amt"><?php echo wp_kses_post(ruzhena_get_section_text('extras_li_4_amt', '299,00&thinsp;€')); ?></span></li>
        <li class="row--accent"><span data-key="extras_li_5_label"><?php echo wp_kses_post(ruzhena_get_section_text('extras_li_5_label', 'Alle guten Bilder')); ?></span><span class="dotline"></span><span class="amt" data-key="extras_li_5_amt"><?php echo wp_kses_post(ruzhena_get_section_text('extras_li_5_amt', '499,00&thinsp;€')); ?></span></li>
      </ul>
    </article>

    <article class="addon">
      <div class="addon__head">
        <div class="eyebrow" style="color: var(--brand-gold)">KiTa Fotografie</div>
        <h3 class="addon__title" data-key="kita_title"><?php echo wp_kses_post(ruzhena_get_section_text('kita_title', '<em>Kindergarten-</em><br>Shootings.')); ?></h3>
        <p class="addon__copy" data-key="kita_copy"><?php echo wp_kses_post(ruzhena_get_section_text('kita_copy', 'Persönliche Bilder für jede Familie — mit Online-Galerie zum Auswählen, gedruckten Abzügen und digitalen Dateien.')); ?></p>
      </div>

      <div class="kita-set">
        <div class="kita-set__head">
          <div class="kita-set__name" data-key="kita_set_name"><?php echo wp_kses_post(ruzhena_get_section_text('kita_set_name', 'Set Gedruckt')); ?></div>
          <div class="kita-set__price" data-key="kita_set_price"><?php echo wp_kses_post(ruzhena_get_section_text('kita_set_price', '23&thinsp;€')); ?></div>
        </div>
        <div class="kita-set__body" data-key="kita_set_body"><?php echo wp_kses_post(ruzhena_get_section_text('kita_set_body', '2 Portraits (13&times;18 + digital)<br>1 Gruppenfoto (13&times;18) · 16 Stickers (3&times;4)')); ?></div>
      </div>

      <div class="kita-grid">
        <div class="kita-col">
          <div class="kita-col__label" data-key="kita_col1_label"><?php echo wp_kses_post(ruzhena_get_section_text('kita_col1_label', 'Einzeln Gedruckt')); ?></div>
          <ul class="addon__list addon__list--mini">
            <li><span data-key="kita_col1_li_1_label"><?php echo wp_kses_post(ruzhena_get_section_text('kita_col1_li_1_label', 'Gruppenfoto 13&times;18')); ?></span><span class="amt" data-key="kita_col1_li_1_amt"><?php echo wp_kses_post(ruzhena_get_section_text('kita_col1_li_1_amt', '7&thinsp;€')); ?></span></li>
            <li><span data-key="kita_col1_li_2_label"><?php echo wp_kses_post(ruzhena_get_section_text('kita_col1_li_2_label', 'Stickers (3&times;4)')); ?></span><span class="amt" data-key="kita_col1_li_2_amt"><?php echo wp_kses_post(ruzhena_get_section_text('kita_col1_li_2_amt', '10&thinsp;€')); ?></span></li>
            <li><span data-key="kita_col1_li_3_label"><?php echo wp_kses_post(ruzhena_get_section_text('kita_col1_li_3_label', 'Fachabzug 13&times;18')); ?></span><span class="amt" data-key="kita_col1_li_3_amt"><?php echo wp_kses_post(ruzhena_get_section_text('kita_col1_li_3_amt', '5&thinsp;€')); ?></span></li>
            <li><span data-key="kita_col1_li_4_label"><?php echo wp_kses_post(ruzhena_get_section_text('kita_col1_li_4_label', 'Fachabzug 15&times;21')); ?></span><span class="amt" data-key="kita_col1_li_4_amt"><?php echo wp_kses_post(ruzhena_get_section_text('kita_col1_li_4_amt', '7&thinsp;€')); ?></span></li>
            <li><span data-key="kita_col1_li_5_label"><?php echo wp_kses_post(ruzhena_get_section_text('kita_col1_li_5_label', 'Fachabzug 20&times;30')); ?></span><span class="amt" data-key="kita_col1_li_5_amt"><?php echo wp_kses_post(ruzhena_get_section_text('kita_col1_li_5_amt', '10&thinsp;€')); ?></span></li>
          </ul>
        </div>
        <div class="kita-col">
          <div class="kita-col__label" data-key="kita_col2_label"><?php echo wp_kses_post(ruzhena_get_section_text('kita_col2_label', 'Als Datei')); ?></div>
          <ul class="addon__list addon__list--mini">
            <li><span data-key="kita_col2_li_1_label"><?php echo wp_kses_post(ruzhena_get_section_text('kita_col2_li_1_label', 'Einzelbild')); ?></span><span class="amt" data-key="kita_col2_li_1_amt"><?php echo wp_kses_post(ruzhena_get_section_text('kita_col2_li_1_amt', '9&thinsp;€')); ?></span></li>
            <li><span data-key="kita_col2_li_2_label"><?php echo wp_kses_post(ruzhena_get_section_text('kita_col2_li_2_label', 'Ab 5 Bilder')); ?></span><span class="amt" data-key="kita_col2_li_2_amt"><?php echo wp_kses_post(ruzhena_get_section_text('kita_col2_li_2_amt', '7&thinsp;€')); ?></span></li>
            <li><span data-key="kita_col2_li_3_label"><?php echo wp_kses_post(ruzhena_get_section_text('kita_col2_li_3_label', 'Ab 10 Bilder')); ?></span><span class="amt" data-key="kita_col2_li_3_amt"><?php echo wp_kses_post(ruzhena_get_section_text('kita_col2_li_3_amt', '5&thinsp;€')); ?></span></li>
            <li><span data-key="kita_col2_li_4_label"><?php echo wp_kses_post(ruzhena_get_section_text('kita_col2_li_4_label', 'Alle Bilder')); ?></span><span class="amt" data-key="kita_col2_li_4_amt"><?php echo wp_kses_post(ruzhena_get_section_text('kita_col2_li_4_amt', '65&thinsp;€')); ?></span></li>
            <li><span data-key="kita_col2_li_5_label"><?php echo wp_kses_post(ruzhena_get_section_text('kita_col2_li_5_label', 'Geschwister-Aufnahme')); ?></span><span class="amt" data-key="kita_col2_li_5_amt"><?php echo wp_kses_post(ruzhena_get_section_text('kita_col2_li_5_amt', '+10&thinsp;€')); ?></span></li>
          </ul>
        </div>
      </div>
    </article>
  </div>

  <p class="price-foot reveal" data-key="pricing_note"><?php echo wp_kses_post(ruzhena_get_section_text('pricing_note', 'Alle Preise inkl. gesetzl. USt. — Anzahlung sichert deinen Termin.')); ?></p>
</section>


<!-- ============================================================ -->
<!-- PROCESS — 6 Steps                                             -->
<!-- ============================================================ -->
<section class="section section--cream" id="process">
  <div class="section-head reveal">
    <div class="eyebrow" style="color: var(--brand-gold-deep)" data-key="process_eyebrow"><?php echo wp_kses_post(ruzhena_get_section_text('process_eyebrow', "So funktioniert's")); ?></div>
    <h2 class="display section-title" data-key="process_heading"><?php echo wp_kses_post(ruzhena_get_section_text('process_heading', 'Vom ersten <em>Hallo</em><br>bis zum letzten Abzug.')); ?></h2>
    <p class="section-lead" data-key="process_lead"><?php echo wp_kses_post(ruzhena_get_section_text('process_lead', 'Ein klarer Ablauf — damit du dich aufs Wesentliche konzentrieren kannst: vor der Kamera zu sein.')); ?></p>
  </div>

  <ol class="steps">
    <li class="step reveal" data-delay="0">
      <div class="step__num">01</div>
      <div class="step__body">
        <h3 data-key="process_1_h"><?php echo wp_kses_post(ruzhena_get_section_text('process_1_h', 'Kennenlernen')); ?></h3>
        <p data-key="process_1_p"><?php echo wp_kses_post(ruzhena_get_section_text('process_1_p', 'Eine kurze Nachricht, ein Telefonat oder ein Kaffee bei mir im Studio. Wir schauen, ob die Chemie stimmt — kostenlos und unverbindlich.')); ?></p>
      </div>
    </li>
    <li class="step reveal" data-delay="80">
      <div class="step__num">02</div>
      <div class="step__body">
        <h3 data-key="process_2_h"><?php echo wp_kses_post(ruzhena_get_section_text('process_2_h', 'Konzept &amp; Moodboard')); ?></h3>
        <p data-key="process_2_p"><?php echo wp_kses_post(ruzhena_get_section_text('process_2_p', 'Du bekommst ein persönliches Moodboard mit Stimmungen, Locations und Stylinghinweisen. Alles abgestimmt auf dich, nichts von der Stange.')); ?></p>
      </div>
    </li>
    <li class="step reveal" data-delay="160">
      <div class="step__num">03</div>
      <div class="step__body">
        <h3 data-key="process_3_h"><?php echo wp_kses_post(ruzhena_get_section_text('process_3_h', 'Termin &amp; Vorbereitung')); ?></h3>
        <p data-key="process_3_p"><?php echo wp_kses_post(ruzhena_get_section_text('process_3_p', 'Wir fixieren Datum, Location und Ablauf. Eine Checkliste mit Outfits und Timing schickt\'s per Mail — damit am Shoot-Tag alles sitzt.')); ?></p>
      </div>
    </li>
    <li class="step reveal" data-delay="0">
      <div class="step__num">04</div>
      <div class="step__body">
        <h3 data-key="process_4_h"><?php echo wp_kses_post(ruzhena_get_section_text('process_4_h', 'Der Shooting-Tag')); ?></h3>
        <p data-key="process_4_p"><?php echo wp_kses_post(ruzhena_get_section_text('process_4_p', 'Wir nehmen uns Zeit. Erste Bilder zum Ankommen, dann tiefer. Keine Posen-Drills — ich führe behutsam, du bist du.')); ?></p>
      </div>
    </li>
    <li class="step reveal" data-delay="80">
      <div class="step__num">05</div>
      <div class="step__body">
        <h3 data-key="process_5_h"><?php echo wp_kses_post(ruzhena_get_section_text('process_5_h', 'Auswahl &amp; Bearbeitung')); ?></h3>
        <p data-key="process_5_p"><?php echo wp_kses_post(ruzhena_get_section_text('process_5_p', 'Innerhalb von zwei Wochen siehst du eine erste Vorauswahl in deiner privaten Galerie. Die finalen Bilder werden farblich von Hand abgestimmt.')); ?></p>
      </div>
    </li>
    <li class="step reveal" data-delay="160">
      <div class="step__num">06</div>
      <div class="step__body">
        <h3 data-key="process_6_h"><?php echo wp_kses_post(ruzhena_get_section_text('process_6_h', 'Lieferung &amp; Drucke')); ?></h3>
        <p data-key="process_6_p"><?php echo wp_kses_post(ruzhena_get_section_text('process_6_p', 'Hochauflösende Downloads, optionale Fine-Art-Prints auf Hahnemühle-Papier und — wenn du magst — ein gebundenes Erinnerungsalbum.')); ?></p>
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
      <div class="eyebrow" style="color: var(--brand-gold)" data-key="faq_eyebrow"><?php echo wp_kses_post(ruzhena_get_section_text('faq_eyebrow', 'Häufige Fragen')); ?></div>
      <h2 class="display section-title" data-key="faq_heading"><?php echo wp_kses_post(ruzhena_get_section_text('faq_heading', 'Was du <em>vielleicht</em><br>noch wissen willst.')); ?></h2>
      <p class="section-lead" data-key="faq_lead"><?php echo wp_kses_post(ruzhena_get_section_text('faq_lead', 'Wenn deine Frage hier nicht dabei ist — schreib mir einfach. Antwort meist innerhalb von 24&nbsp;Stunden.')); ?></p>
      <a href="#booking" class="btn-gold" style="margin-top: 28px; display: inline-block;">Frage stellen</a>
    </div>

    <div class="faq__list reveal">
      <details>
        <summary>
          <span data-key="faq_1_q"><?php echo wp_kses_post(ruzhena_get_section_text('faq_1_q', 'Wie weit im Voraus sollte ich buchen?')); ?></span>
          <span class="plus" aria-hidden="true"></span>
        </summary>
        <div class="answer" data-key="faq_1_a"><?php echo wp_kses_post(ruzhena_get_section_text('faq_1_a', 'Für Hochzeiten gerne 9–12&nbsp;Monate vorher — die Saison von Mai bis September ist schnell ausgebucht. Porträts und Editorials lassen sich meist innerhalb von 2–4&nbsp;Wochen realisieren.')); ?></div>
      </details>
      <details>
        <summary>
          <span data-key="faq_2_q"><?php echo wp_kses_post(ruzhena_get_section_text('faq_2_q', 'Reist du auch außerhalb Hamburgs?')); ?></span>
          <span class="plus" aria-hidden="true"></span>
        </summary>
        <div class="answer" data-key="faq_2_a"><?php echo wp_kses_post(ruzhena_get_section_text('faq_2_a', 'Sehr gerne. Innerhalb Norddeutschlands sind Reisen inklusive, für Termine in Europa fällt eine kleine Reisepauschale an. Destination Weddings habe ich u.&nbsp;a. in Toskana, Mallorca und Sofia begleitet.')); ?></div>
      </details>
      <details>
        <summary>
          <span data-key="faq_3_q"><?php echo wp_kses_post(ruzhena_get_section_text('faq_3_q', 'Wann erhalte ich die fertigen Bilder?')); ?></span>
          <span class="plus" aria-hidden="true"></span>
        </summary>
        <div class="answer" data-key="faq_3_a"><?php echo wp_kses_post(ruzhena_get_section_text('faq_3_a', 'Eine Vorschau (10–15&nbsp;Bilder) bekommst du innerhalb einer Woche. Die vollständige Galerie ist bei Porträts nach 2&nbsp;Wochen, bei Hochzeiten nach 6–8&nbsp;Wochen fertig.')); ?></div>
      </details>
      <details>
        <summary>
          <span data-key="faq_4_q"><?php echo wp_kses_post(ruzhena_get_section_text('faq_4_q', 'Bearbeitest du jedes Bild von Hand?')); ?></span>
          <span class="plus" aria-hidden="true"></span>
        </summary>
        <div class="answer" data-key="faq_4_a"><?php echo wp_kses_post(ruzhena_get_section_text('faq_4_a', 'Ja. Farbgebung, Licht und Stimmung stimme ich Bild für Bild ab — kein KI-Preset, keine Massenbearbeitung. Aufwendige Retusche (z.&nbsp;B. für Magazine) erfolgt im Studio.')); ?></div>
      </details>
      <details>
        <summary>
          <span data-key="faq_5_q"><?php echo wp_kses_post(ruzhena_get_section_text('faq_5_q', 'Was passiert bei schlechtem Wetter?')); ?></span>
          <span class="plus" aria-hidden="true"></span>
        </summary>
        <div class="answer" data-key="faq_5_a"><?php echo wp_kses_post(ruzhena_get_section_text('faq_5_a', 'Wir verschieben kostenfrei oder ziehen ins Studio. Manche der schönsten Bilder entstehen ohnehin bei diffusem Himmel — leichter Regen ist also kein Showstopper.')); ?></div>
      </details>
      <details>
        <summary>
          <span data-key="faq_6_q"><?php echo wp_kses_post(ruzhena_get_section_text('faq_6_q', 'Wem gehören die Bilder?')); ?></span>
          <span class="plus" aria-hidden="true"></span>
        </summary>
        <div class="answer" data-key="faq_6_a"><?php echo wp_kses_post(ruzhena_get_section_text('faq_6_a', 'Das Urheberrecht bleibt bei mir, du erhältst aber ein umfassendes privates Nutzungsrecht. Für gewerbliche Nutzung klären wir Lizenzen individuell — fair und transparent.')); ?></div>
      </details>
      <details>
        <summary>
          <span data-key="faq_7_q"><?php echo wp_kses_post(ruzhena_get_section_text('faq_7_q', 'Wie läuft die Bezahlung ab?')); ?></span>
          <span class="plus" aria-hidden="true"></span>
        </summary>
        <div class="answer" data-key="faq_7_a"><?php echo wp_kses_post(ruzhena_get_section_text('faq_7_a', '30&nbsp;% Anzahlung sichert deinen Termin, der Rest ist nach der Lieferung fällig. Ratenzahlung über 2–3&nbsp;Monate biete ich auf Anfrage gerne an.')); ?></div>
      </details>
    </div>
  </div>
</section>


<!-- ============================================================ -->
<!-- REVIEWS                                                       -->
<!-- ============================================================ -->
<section class="section section--cream" id="reviews">
  <div class="section-head section-head--center reveal">
    <div class="eyebrow" style="color: var(--brand-gold-deep)" data-key="reviews_eyebrow"><?php echo wp_kses_post(ruzhena_get_section_text('reviews_eyebrow', 'Was Kund:innen sagen')); ?></div>
    <h2 class="display section-title" data-key="reviews_heading"><?php echo wp_kses_post(ruzhena_get_section_text('reviews_heading', 'Echte <em>Worte,</em><br>echte Menschen.')); ?></h2>
    <div class="stars">
      <span>&#9733;</span><span>&#9733;</span><span>&#9733;</span><span>&#9733;</span><span>&#9733;</span>
      <span class="stars__num" data-key="reviews_stars"><?php echo wp_kses_post(ruzhena_get_section_text('reviews_stars', '4.97 / 5 · 142 Bewertungen')); ?></span>
    </div>
  </div>

  <div class="reviews">
    <figure class="review reveal" data-delay="0">
      <blockquote data-key="review_1_quote"><?php echo wp_kses_post(ruzhena_get_section_text('review_1_quote', 'Ruzhena hat unsere Hochzeit so eingefangen, wie sie sich angefühlt hat — nicht wie sie aussah. Jedes Bild ein eigener kleiner Film.')); ?></blockquote>
      <figcaption>
        <img src="<?php echo ruzhena_get_section_image('review_avatar_1', 'https://images.unsplash.com/photo-1438761681033-6461ffad8d80?w=200&q=80'); ?>" alt="Marie und Jonas" width="48" height="48" loading="lazy" data-image-key="review_avatar_1">
        <div>
          <div class="who" data-key="review_1_who"><?php echo wp_kses_post(ruzhena_get_section_text('review_1_who', 'Marie &amp; Jonas')); ?></div>
          <div class="what" data-key="review_1_what"><?php echo wp_kses_post(ruzhena_get_section_text('review_1_what', 'Hochzeit · Lüneburger Heide')); ?></div>
        </div>
      </figcaption>
    </figure>

    <figure class="review reveal" data-delay="100">
      <blockquote data-key="review_2_quote"><?php echo wp_kses_post(ruzhena_get_section_text('review_2_quote', 'Selten so entspannt vor einer Kamera gewesen. Das Editorial für unsere Kampagne war pünktlich, präzise und genau die Stimmung, die wir wollten.')); ?></blockquote>
      <figcaption>
        <img src="<?php echo ruzhena_get_section_image('review_avatar_2', 'https://images.unsplash.com/photo-1544005313-94ddf0286df2?w=200&q=80'); ?>" alt="Lina Voss" width="48" height="48" loading="lazy" data-image-key="review_avatar_2">
        <div>
          <div class="who" data-key="review_2_who"><?php echo wp_kses_post(ruzhena_get_section_text('review_2_who', 'Lina Voss')); ?></div>
          <div class="what" data-key="review_2_what"><?php echo wp_kses_post(ruzhena_get_section_text('review_2_what', 'Creative Director · Acne&nbsp;DE')); ?></div>
        </div>
      </figcaption>
    </figure>

    <figure class="review reveal" data-delay="200">
      <blockquote data-key="review_3_quote"><?php echo wp_kses_post(ruzhena_get_section_text('review_3_quote', 'Wir wollten Familienbilder, die nicht peinlich an der Wand hängen. Bekommen haben wir Erinnerungen, die wir den Kindern mal weitergeben.')); ?></blockquote>
      <figcaption>
        <img src="<?php echo ruzhena_get_section_image('review_avatar_3', 'https://images.unsplash.com/photo-1487412720507-e7ab37603c6f?w=200&q=80'); ?>" alt="Familie Hartmann" width="48" height="48" loading="lazy" data-image-key="review_avatar_3">
        <div>
          <div class="who" data-key="review_3_who"><?php echo wp_kses_post(ruzhena_get_section_text('review_3_who', 'Familie Hartmann')); ?></div>
          <div class="what" data-key="review_3_what"><?php echo wp_kses_post(ruzhena_get_section_text('review_3_what', 'Porträt · Elbufer')); ?></div>
        </div>
      </figcaption>
    </figure>

    <figure class="review reveal" data-delay="0">
      <blockquote data-key="review_4_quote"><?php echo wp_kses_post(ruzhena_get_section_text('review_4_quote', 'Vom ersten Mail bis zur Übergabe der USB-Box: einfach professionell. Und die Bilder? Mein Mann weint immer noch. (Im guten Sinne.)')); ?></blockquote>
      <figcaption>
        <img src="<?php echo ruzhena_get_section_image('review_avatar_4', 'https://images.unsplash.com/photo-1531123897727-8f129e1688ce?w=200&q=80'); ?>" alt="Sophie K." width="48" height="48" loading="lazy" data-image-key="review_avatar_4">
        <div>
          <div class="who" data-key="review_4_who"><?php echo wp_kses_post(ruzhena_get_section_text('review_4_who', 'Sophie K.')); ?></div>
          <div class="what" data-key="review_4_what"><?php echo wp_kses_post(ruzhena_get_section_text('review_4_what', 'Hochzeit · Mallorca')); ?></div>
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
    <a href="mailto:hallo@ruzhena.de" class="footer__mail" data-key="footer_cta_email"><?php echo wp_kses_post(ruzhena_get_section_text('footer_cta_email', 'hallo@ruzhena.de')); ?></a>
    <a href="#" class="btn-gold" style="margin-top: 32px; display: inline-block;">Termin Buchen</a>
  </div>

  <div class="footer__cols">
    <div class="fcol">
      <div class="fcol__brand">
        <div class="word">Ruzhena</div>
        <div class="sub">Photography</div>
      </div>
      <p class="fcol__copy" data-key="footer_brand_copy"><?php echo wp_kses_post(ruzhena_get_section_text('footer_brand_copy', 'Porträt-, Hochzeits- und Editorial-Fotografie aus Hamburg. Persönlich, ruhig, ehrlich.')); ?></p>
    </div>
    <div class="fcol">
      <div class="fcol__label">Studio</div>
      <p>
        <span data-key="footer_address_1"><?php echo wp_kses_post(ruzhena_get_section_text('footer_address_1', 'Große Brunnenstraße 63')); ?></span><br>
        <span data-key="footer_address_2"><?php echo wp_kses_post(ruzhena_get_section_text('footer_address_2', '22763 Hamburg-Altona')); ?></span><br>
        <span data-key="footer_address_3"><?php echo wp_kses_post(ruzhena_get_section_text('footer_address_3', 'Nach Vereinbarung')); ?></span>
      </p>
    </div>
    <div class="fcol">
      <div class="fcol__label">Kontakt</div>
      <p>
        <a href="mailto:hallo@ruzhena.de" data-key="footer_email"><?php echo wp_kses_post(ruzhena_get_section_text('footer_email', 'hallo@ruzhena.de')); ?></a><br>
        <a href="tel:+4940000000" data-key="footer_phone"><?php echo wp_kses_post(ruzhena_get_section_text('footer_phone', '+49 40 000 000')); ?></a><br>
        <span data-key="footer_hours"><?php echo wp_kses_post(ruzhena_get_section_text('footer_hours', 'Mo–Fr · 10–18 Uhr')); ?></span>
      </p>
    </div>
    <div class="fcol">
      <div class="fcol__label">Folgen</div>
      <p>
        <a href="#" data-key="footer_social_1"><?php echo wp_kses_post(ruzhena_get_section_text('footer_social_1', 'Instagram')); ?></a><br>
        <a href="#" data-key="footer_social_2"><?php echo wp_kses_post(ruzhena_get_section_text('footer_social_2', 'Behance')); ?></a><br>
        <a href="#" data-key="footer_social_3"><?php echo wp_kses_post(ruzhena_get_section_text('footer_social_3', 'Pinterest')); ?></a>
      </p>
    </div>
  </div>

  <div class="footer__base">
    <span data-key="footer_copyright"><?php echo wp_kses_post(ruzhena_get_section_text('footer_copyright', '&#169; 2026 Ruzhena Mihaylova')); ?></span>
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
