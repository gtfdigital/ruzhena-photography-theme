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
  <nav class="nav">
    <div class="brand">
      <span class="word">Ruzhena</span>
      <span class="sub">Photography</span>
    </div>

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
          echo '<a href="#">Home</a>';
          echo '<a href="#">Portfolio</a>';
          echo '<a href="#">Preise</a>';
          echo '<a href="#">Über mich</a>';
        },
      ]);
      ?>
    </div>

    <button class="cta">Termin Buchen</button>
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

  <!-- Custom cursor -->
  <div class="dot" id="dot"></div>

</section>

<?php wp_footer(); ?>
</body>
</html>
