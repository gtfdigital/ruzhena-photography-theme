<?php
declare(strict_types=1);

// ============================================================
// Theme setup
// ============================================================
add_action('after_setup_theme', function (): void {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', ['search-form', 'comment-form', 'comment-list', 'gallery', 'caption']);

    register_nav_menus([
        'primary' => __('Primary Navigation', 'ruzhena-photography'),
    ]);
});

// ============================================================
// Enqueue assets
// ============================================================
add_action('wp_enqueue_scripts', function (): void {
    $v   = wp_get_theme()->get('Version');
    $uri = get_template_directory_uri();

    wp_enqueue_style('ruzhena-foundations', $uri . '/assets/css/foundations.css', [], $v);

    if (is_front_page()) {
        wp_enqueue_style('ruzhena-hero',     $uri . '/assets/css/hero.css',     ['ruzhena-foundations'], $v);
        wp_enqueue_style('ruzhena-sections', $uri . '/assets/css/sections.css', ['ruzhena-hero'],        $v);
        wp_enqueue_script('ruzhena-homepage', $uri . '/assets/js/homepage.js', [], $v, true);
    }
});

// ============================================================
// Hero Text — Custom Post Type (singleton: overline, title, kicker)
// ============================================================
add_action('init', function (): void {
    register_post_type('hero_text', [
        'labels' => [
            'name'               => __('Hero Text', 'ruzhena-photography'),
            'singular_name'      => __('Hero Text', 'ruzhena-photography'),
            'add_new'            => __('Neu hinzufügen', 'ruzhena-photography'),
            'add_new_item'       => __('Hero-Text hinzufügen', 'ruzhena-photography'),
            'edit_item'          => __('Hero-Text bearbeiten', 'ruzhena-photography'),
            'new_item'           => __('Neuer Hero-Text', 'ruzhena-photography'),
            'not_found'          => __('Kein Hero-Text gefunden', 'ruzhena-photography'),
            'not_found_in_trash' => __('Kein Hero-Text im Papierkorb', 'ruzhena-photography'),
            'menu_name'          => __('Hero Text', 'ruzhena-photography'),
        ],
        'public'          => false,
        'show_ui'         => true,
        'show_in_menu'    => true,
        'show_in_nav_menus' => false,
        'menu_icon'       => 'dashicons-editor-quote',
        'menu_position'   => 21,
        'supports'        => ['title'],
        'has_archive'     => false,
        'rewrite'         => false,
        'capability_type' => 'post',
    ]);
});

// ============================================================
// Hero Text — Meta box (Tag1 · Tag2 · Tag3 · Titel · Standort · Seit)
// ============================================================
add_action('add_meta_boxes', function (): void {
    add_meta_box(
        'hero_text_content',
        __('Hero-Text Felder', 'ruzhena-photography'),
        'ruzhena_hero_text_meta_box_render',
        'hero_text',
        'normal',
        'high'
    );
});

function ruzhena_hero_text_meta_box_render(WP_Post $post): void {
    $tag1     = get_post_meta($post->ID, '_hero_tag1',     true);
    $tag2     = get_post_meta($post->ID, '_hero_tag2',     true);
    $tag3     = get_post_meta($post->ID, '_hero_tag3',     true);
    $title    = get_post_meta($post->ID, '_hero_title',    true);
    $standort = get_post_meta($post->ID, '_hero_standort', true);
    $seit     = get_post_meta($post->ID, '_hero_seit',     true);
    wp_nonce_field('ruzhena_hero_text_save', 'ruzhena_hero_text_nonce');

    $row = static function (string $id, string $name, string $label, string $value, string $placeholder, string $desc): void { ?>
        <tr>
            <th style="width:160px;padding-top:16px;">
                <label for="<?php echo esc_attr($id); ?>" style="font-weight:600;">
                    <?php echo esc_html($label); ?>
                </label>
            </th>
            <td style="padding-top:16px;">
                <input
                    type="text"
                    id="<?php echo esc_attr($id); ?>"
                    name="<?php echo esc_attr($name); ?>"
                    value="<?php echo esc_attr($value); ?>"
                    placeholder="<?php echo esc_attr($placeholder); ?>"
                    class="regular-text"
                >
                <p class="description"><?php echo esc_html($desc); ?></p>
            </td>
        </tr>
    <?php };
    ?>
    <table class="form-table" style="margin-top:0">
        <tr><td colspan="2" style="padding:12px 0 4px;font-weight:600;color:#1d2327;border-bottom:1px solid #ddd;">
            <?php esc_html_e('Overline — Tags', 'ruzhena-photography'); ?>
        </td></tr>
        <?php $row('hero_tag1', 'hero_tag1', __('Tag 1', 'ruzhena-photography'), $tag1, 'z.B. Porträt',   __('Erstes Schlagwort',  'ruzhena-photography')); ?>
        <?php $row('hero_tag2', 'hero_tag2', __('Tag 2', 'ruzhena-photography'), $tag2, 'z.B. Editorial', __('Zweites Schlagwort', 'ruzhena-photography')); ?>
        <?php $row('hero_tag3', 'hero_tag3', __('Tag 3', 'ruzhena-photography'), $tag3, 'z.B. Lifestyle', __('Drittes Schlagwort',  'ruzhena-photography')); ?>

        <tr><td colspan="2" style="padding:16px 0 4px;font-weight:600;color:#1d2327;border-bottom:1px solid #ddd;">
            <?php esc_html_e('Haupttitel', 'ruzhena-photography'); ?>
        </td></tr>
        <?php $row('hero_title', 'hero_title', __('Titel', 'ruzhena-photography'), $title, 'z.B. Stille Momente, ehrlich festgehalten.', __('Der große Satz in der Mitte des Hero-Bereichs.', 'ruzhena-photography')); ?>

        <tr><td colspan="2" style="padding:16px 0 4px;font-weight:600;color:#1d2327;border-bottom:1px solid #ddd;">
            <?php esc_html_e('Kicker — Standort & Jahr', 'ruzhena-photography'); ?>
        </td></tr>
        <?php $row('hero_standort', 'hero_standort', __('Standort', 'ruzhena-photography'), $standort, 'z.B. Hamburg', __('Stadt oder Region.',          'ruzhena-photography')); ?>
        <?php $row('hero_seit',     'hero_seit',     __('Seit',     'ruzhena-photography'), $seit,     'z.B. 2015',   __('Gründungsjahr (nur Zahl).', 'ruzhena-photography')); ?>
    </table>
    <?php
}

add_action('save_post_hero_text', function (int $post_id): void {
    if (
        ! isset($_POST['ruzhena_hero_text_nonce']) ||
        ! wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['ruzhena_hero_text_nonce'])), 'ruzhena_hero_text_save')
    ) {
        return;
    }
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    if (! current_user_can('edit_post', $post_id)) {
        return;
    }

    $fields = [
        'hero_tag1'     => '_hero_tag1',
        'hero_tag2'     => '_hero_tag2',
        'hero_tag3'     => '_hero_tag3',
        'hero_title'    => '_hero_title',
        'hero_standort' => '_hero_standort',
        'hero_seit'     => '_hero_seit',
    ];
    foreach ($fields as $post_key => $meta_key) {
        $value = isset($_POST[$post_key]) ? sanitize_text_field(wp_unslash($_POST[$post_key])) : '';
        update_post_meta($post_id, $meta_key, $value);
    }
});

// ============================================================
// Hero Text — Front-end helper
// ============================================================
function ruzhena_get_hero_text(): array {
    $query = new WP_Query([
        'post_type'      => 'hero_text',
        'post_status'    => 'publish',
        'posts_per_page' => 1,
        'no_found_rows'  => true,
        'fields'         => 'ids',
        'orderby'        => 'date',
        'order'          => 'DESC',
    ]);

    $defaults = [
        'overline' => 'Porträt · Editorial · Lifestyle',
        'title'    => 'Stille Momente, ehrlich festgehalten.',
        'kicker'   => '— Hamburg · Seit 2015 —',
    ];

    if (empty($query->posts)) {
        return $defaults;
    }

    $id       = $query->posts[0];
    $tag1     = get_post_meta($id, '_hero_tag1',     true);
    $tag2     = get_post_meta($id, '_hero_tag2',     true);
    $tag3     = get_post_meta($id, '_hero_tag3',     true);
    $title    = get_post_meta($id, '_hero_title',    true);
    $standort = get_post_meta($id, '_hero_standort', true);
    $seit     = get_post_meta($id, '_hero_seit',     true);

    $tags = array_filter([$tag1, $tag2, $tag3]);
    $overline = $tags ? implode(' · ', $tags) : $defaults['overline'];

    if ($standort || $seit) {
        $parts  = array_filter([$standort, $seit ? 'Seit ' . $seit : '']);
        $kicker = '— ' . implode(' · ', $parts) . ' —';
    } else {
        $kicker = $defaults['kicker'];
    }

    return [
        'overline' => $overline,
        'title'    => $title    ?: $defaults['title'],
        'kicker'   => $kicker,
    ];
}

// ============================================================
// Hero Images — Custom Post Type
// ============================================================
add_action('init', function (): void {
    register_post_type('hero_image', [
        'labels' => [
            'name'               => __('Hero Images', 'ruzhena-photography'),
            'singular_name'      => __('Hero Image', 'ruzhena-photography'),
            'add_new'            => __('Neu hinzufügen', 'ruzhena-photography'),
            'add_new_item'       => __('Hero-Bild hinzufügen', 'ruzhena-photography'),
            'edit_item'          => __('Hero-Bild bearbeiten', 'ruzhena-photography'),
            'new_item'           => __('Neues Hero-Bild', 'ruzhena-photography'),
            'view_item'          => __('Hero-Bild ansehen', 'ruzhena-photography'),
            'search_items'       => __('Hero-Bilder suchen', 'ruzhena-photography'),
            'not_found'          => __('Keine Hero-Bilder gefunden', 'ruzhena-photography'),
            'not_found_in_trash' => __('Keine Hero-Bilder im Papierkorb', 'ruzhena-photography'),
            'menu_name'          => __('Hero Images', 'ruzhena-photography'),
        ],
        'public'              => false,
        'show_ui'             => true,
        'show_in_menu'        => true,
        'show_in_nav_menus'   => false,
        'menu_icon'           => 'dashicons-format-gallery',
        'menu_position'       => 20,
        'supports'            => ['title', 'thumbnail'],
        'has_archive'         => false,
        'rewrite'             => false,
        'capability_type'     => 'post',
    ]);
});

// ============================================================
// Hero Images — Slot definitions (shared between meta box + helper)
// ============================================================
function ruzhena_hero_slots(): array {
    return [
        'bg' => 'Hintergrund — Hauptbild (Vollbild)',
        'c1' => 'Slot 1 — Oben links, groß',
        'c2' => 'Slot 2 — Oben rechts',
        'c3' => 'Slot 3 — Unten links, quer',
        'c4' => 'Slot 4 — Unten rechts',
        'c5' => 'Slot 5 — Mitte links, klein',
        'c6' => 'Slot 6 — Mitte rechts',
        'c7' => 'Slot 7 — Rand links unten',
        'c8' => 'Slot 8 — Mitte unten, klein',
    ];
}

// ============================================================
// Hero Images — Meta box (Caption + Slot)
// ============================================================
add_action('add_meta_boxes', function (): void {
    add_meta_box(
        'hero_image_settings',
        __('Hero-Einstellungen', 'ruzhena-photography'),
        'ruzhena_hero_meta_box_render',
        'hero_image',
        'side',
        'high'
    );
});

function ruzhena_hero_meta_box_render(WP_Post $post): void {
    $slot    = get_post_meta($post->ID, '_hero_slot', true);
    $caption = get_post_meta($post->ID, '_hero_caption', true);
    wp_nonce_field('ruzhena_hero_save', 'ruzhena_hero_nonce');
    ?>
    <p>
        <label for="hero_slot" style="display:block;font-weight:600;margin-bottom:4px;">
            <?php esc_html_e('Position', 'ruzhena-photography'); ?>
        </label>
        <select id="hero_slot" name="hero_slot" style="width:100%;">
            <option value="">— wählen —</option>
            <?php foreach (ruzhena_hero_slots() as $value => $label) : ?>
                <option value="<?php echo esc_attr($value); ?>"<?php selected($slot, $value); ?>>
                    <?php echo esc_html($label); ?>
                </option>
            <?php endforeach; ?>
        </select>
    </p>
    <p id="hero_caption_wrap"<?php echo $slot === 'bg' ? ' style="display:none"' : ''; ?>>
        <label for="hero_caption" style="display:block;font-weight:600;margin-bottom:4px;">
            <?php esc_html_e('Bildunterschrift', 'ruzhena-photography'); ?>
        </label>
        <input
            type="text"
            id="hero_caption"
            name="hero_caption"
            value="<?php echo esc_attr($caption); ?>"
            placeholder="z.B. Porträt, Editorial …"
            style="width:100%;"
        >
        <span style="display:block;color:#757575;font-size:11px;margin-top:4px;">
            <?php esc_html_e('Kurzer Text unter dem Bild', 'ruzhena-photography'); ?>
        </span>
    </p>
    <script>
    (function () {
        var sel = document.getElementById('hero_slot');
        var wrap = document.getElementById('hero_caption_wrap');
        function toggle() { wrap.style.display = sel.value === 'bg' ? 'none' : ''; }
        sel.addEventListener('change', toggle);
    })();
    </script>
    <?php
}

add_action('save_post_hero_image', function (int $post_id): void {
    if (
        ! isset($_POST['ruzhena_hero_nonce']) ||
        ! wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['ruzhena_hero_nonce'])), 'ruzhena_hero_save')
    ) {
        return;
    }
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    if (! current_user_can('edit_post', $post_id)) {
        return;
    }

    $slot    = isset($_POST['hero_slot'])    ? sanitize_key($_POST['hero_slot'])           : '';
    $caption = isset($_POST['hero_caption']) ? sanitize_text_field($_POST['hero_caption']) : '';

    if (array_key_exists($slot, ruzhena_hero_slots())) {
        update_post_meta($post_id, '_hero_slot', $slot);
    }
    update_post_meta($post_id, '_hero_caption', $caption);
});

// ============================================================
// Hero Images — Admin list columns
// ============================================================
add_filter('manage_hero_image_posts_columns', function (array $cols): array {
    $new = [];
    foreach ($cols as $key => $label) {
        if ($key === 'title') {
            $new['hero_thumb']   = __('Foto', 'ruzhena-photography');
        }
        $new[$key] = $label;
        if ($key === 'title') {
            $new['hero_slot_col']    = __('Position', 'ruzhena-photography');
            $new['hero_caption_col'] = __('Bildunterschrift', 'ruzhena-photography');
        }
    }
    return $new;
});

add_action('manage_hero_image_posts_custom_column', function (string $col, int $post_id): void {
    $slots = ruzhena_hero_slots();
    switch ($col) {
        case 'hero_thumb':
            $thumb_id = get_post_thumbnail_id($post_id);
            if ($thumb_id) {
                $src = wp_get_attachment_image_src($thumb_id, [60, 60]);
                if ($src) {
                    echo '<img src="' . esc_url($src[0]) . '" width="60" height="60" style="object-fit:cover;border-radius:2px;">';
                }
            } else {
                echo '<span style="color:#999">—</span>';
            }
            break;
        case 'hero_slot_col':
            $slot = get_post_meta($post_id, '_hero_slot', true);
            echo esc_html($slots[$slot] ?? '—');
            break;
        case 'hero_caption_col':
            $cap = get_post_meta($post_id, '_hero_caption', true);
            echo $cap ? esc_html($cap) : '<span style="color:#999">—</span>';
            break;
    }
}, 10, 2);

// ============================================================
// Hero Images — Front-end query helper
// ============================================================
function ruzhena_get_hero_cards(): array {
    $query = new WP_Query([
        'post_type'      => 'hero_image',
        'post_status'    => 'publish',
        'posts_per_page' => 20,
        'no_found_rows'  => true,
        'fields'         => 'ids',
    ]);

    $cards = [];
    foreach ($query->posts as $post_id) {
        $slot = get_post_meta($post_id, '_hero_slot', true);
        if (! $slot || ! array_key_exists($slot, ruzhena_hero_slots())) {
            continue;
        }

        $thumb_id = get_post_thumbnail_id($post_id);
        $src      = $thumb_id ? wp_get_attachment_image_src($thumb_id, 'large') : false;

        $cards[$slot] = [
            'url'     => $src ? $src[0] : '',
            'caption' => get_post_meta($post_id, '_hero_caption', true),
            'alt'     => $thumb_id ? get_post_meta($thumb_id, '_wp_attachment_image_alt', true) : '',
        ];
    }

    return $cards;
}
