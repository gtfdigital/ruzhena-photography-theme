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
// Editor role — capability helper
// ============================================================
function ruzhena_can_edit_content(): bool {
    return current_user_can('edit_others_posts');
}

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

        if (ruzhena_can_edit_content()) {
            wp_enqueue_media();
            wp_enqueue_style('ruzhena-editor',  $uri . '/assets/css/editor.css',  ['ruzhena-sections'], $v);
            wp_enqueue_script('ruzhena-editor', $uri . '/assets/js/editor.js', ['ruzhena-homepage'], $v, true);
        }
    }
});

// ============================================================
// Inline editor — Nonce injection (admin front page only)
// ============================================================
add_action('wp_head', function (): void {
    if (! is_front_page() || ! ruzhena_can_edit_content()) {
        return;
    }

    // Build slot→post_id map so JS knows which CPT post to update per hero slot
    $hero_post_ids = [];
    $hero_q = new WP_Query([
        'post_type'      => 'hero_image',
        'post_status'    => 'publish',
        'posts_per_page' => 20,
        'no_found_rows'  => true,
        'fields'         => 'ids',
    ]);
    foreach ($hero_q->posts as $pid) {
        $slot = get_post_meta($pid, '_hero_slot', true);
        if ($slot) {
            $hero_post_ids[$slot] = (int) $pid;
        }
    }

    echo '<script>window.RUZHENA_EDITOR = ' . wp_json_encode([
        'nonce'        => wp_create_nonce('wp_rest'),
        'endpoint'     => rest_url('ruzhena/v1/content'),
        'heroEndpoint' => rest_url('ruzhena/v1/hero-image'),
        'heroPostIds'  => $hero_post_ids,
    ]) . ';</script>' . "\n";
});

// ============================================================
// Inline editor — REST endpoint  POST /wp-json/ruzhena/v1/content
// ============================================================
add_action('rest_api_init', function (): void {
    register_rest_route('ruzhena/v1', '/content', [
        'methods'             => 'POST',
        'callback'            => 'ruzhena_rest_save_content',
        'permission_callback' => function (): bool {
            return ruzhena_can_edit_content();
        },
        'args' => [
            'key' => [
                'required'          => true,
                'sanitize_callback' => 'sanitize_key',
            ],
            'value' => [
                'required'          => true,
                'sanitize_callback' => 'wp_kses_post',
            ],
        ],
    ]);

    register_rest_route('ruzhena/v1', '/hero-image', [
        'methods'             => 'POST',
        'callback'            => 'ruzhena_rest_save_hero_image',
        'permission_callback' => function (): bool {
            return ruzhena_can_edit_content();
        },
        'args' => [
            'post_id' => [
                'required'          => true,
                'sanitize_callback' => 'absint',
            ],
            'attachment_id' => [
                'required'          => true,
                'sanitize_callback' => 'absint',
            ],
        ],
    ]);
});

function ruzhena_rest_save_content(WP_REST_Request $request): WP_REST_Response {
    $key   = $request->get_param('key');
    $value = $request->get_param('value');

    update_option('ruzhena_content_' . $key, $value, false);

    // Sync FAQ inline edits back to CPT
    if (preg_match('/^faq_(\d+)_(q|a)$/', $key, $m)) {
        ruzhena_sync_inline_to_faq_cpt((int) $m[1], $m[2], $value);
    }

    // Sync Review inline edits back to CPT
    if (preg_match('/^review_(\d+)_(quote|who|what)$/', $key, $m)) {
        ruzhena_sync_inline_to_review_cpt((int) $m[1], $m[2], $value);
    }

    return new WP_REST_Response(['ok' => true], 200);
}

function ruzhena_sync_inline_to_faq_cpt(int $order, string $field, string $value): void {
    $query = new WP_Query([
        'post_type'      => 'ruzhena_faq',
        'post_status'    => 'publish',
        'posts_per_page' => 1,
        'no_found_rows'  => true,
        'fields'         => 'ids',
        'meta_query'     => [['key' => '_faq_order', 'value' => $order, 'type' => 'NUMERIC']],
    ]);

    if (empty($query->posts)) {
        return;
    }

    $post_id = (int) $query->posts[0];

    if ($field === 'q') {
        wp_update_post(['ID' => $post_id, 'post_title' => wp_strip_all_tags($value)]);
    } else {
        update_post_meta($post_id, '_faq_answer', $value);
    }
}

function ruzhena_sync_inline_to_review_cpt(int $order, string $field, string $value): void {
    $query = new WP_Query([
        'post_type'      => 'ruzhena_review',
        'post_status'    => 'publish',
        'posts_per_page' => 1,
        'no_found_rows'  => true,
        'fields'         => 'ids',
        'meta_query'     => [['key' => '_review_order', 'value' => $order, 'type' => 'NUMERIC']],
    ]);

    if (empty($query->posts)) {
        return;
    }

    $post_id = (int) $query->posts[0];

    switch ($field) {
        case 'who':
            wp_update_post(['ID' => $post_id, 'post_title' => wp_strip_all_tags($value)]);
            break;
        case 'quote':
            update_post_meta($post_id, '_review_quote', $value);
            break;
        case 'what':
            update_post_meta($post_id, '_review_what', wp_strip_all_tags($value));
            break;
    }
}

function ruzhena_rest_save_hero_image(WP_REST_Request $request): WP_REST_Response {
    $post_id       = $request->get_param('post_id');
    $attachment_id = $request->get_param('attachment_id');

    if (get_post_type($post_id) !== 'hero_image') {
        return new WP_REST_Response(['ok' => false, 'error' => 'invalid_post'], 400);
    }

    $result = set_post_thumbnail($post_id, $attachment_id);
    if (! $result) {
        return new WP_REST_Response(['ok' => false, 'error' => 'thumbnail_failed'], 500);
    }

    $src = wp_get_attachment_image_src($attachment_id, 'large');
    return new WP_REST_Response(['ok' => true, 'url' => $src ? $src[0] : ''], 200);
}

// ============================================================
// Inline editor — Section text helper
// ============================================================
function ruzhena_get_section_text(string $key, string $fallback): string {
    $stored = get_option('ruzhena_content_' . $key, null);
    return ($stored !== null && $stored !== '') ? $stored : $fallback;
}

// ============================================================
// Inline editor — Section image helper (returns escaped URL)
// ============================================================
function ruzhena_get_section_image(string $key, string $fallback_url): string {
    $stored = get_option('ruzhena_content_' . $key, null);
    return ($stored !== null && $stored !== '') ? esc_url($stored) : esc_url($fallback_url);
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


// ============================================================
// FAQ — Custom Post Type
// ============================================================
add_action('init', function (): void {
    register_post_type('ruzhena_faq', [
        'labels' => [
            'name'               => __('FAQs', 'ruzhena-photography'),
            'singular_name'      => __('FAQ', 'ruzhena-photography'),
            'add_new'            => __('Neu hinzufügen', 'ruzhena-photography'),
            'add_new_item'       => __('FAQ hinzufügen', 'ruzhena-photography'),
            'edit_item'          => __('FAQ bearbeiten', 'ruzhena-photography'),
            'new_item'           => __('Neue FAQ', 'ruzhena-photography'),
            'search_items'       => __('FAQs suchen', 'ruzhena-photography'),
            'not_found'          => __('Keine FAQs gefunden', 'ruzhena-photography'),
            'not_found_in_trash' => __('Keine FAQs im Papierkorb', 'ruzhena-photography'),
            'menu_name'          => __('FAQs', 'ruzhena-photography'),
        ],
        'public'          => false,
        'show_ui'         => true,
        'show_in_menu'    => true,
        'menu_icon'       => 'dashicons-editor-help',
        'menu_position'   => 21,
        'supports'        => ['title'],
        'has_archive'     => false,
        'rewrite'         => false,
        'capability_type' => 'post',
    ]);
});

// ============================================================
// FAQ — Meta box
// ============================================================
add_action('add_meta_boxes', function (): void {
    add_meta_box(
        'ruzhena_faq_settings',
        __('FAQ-Details', 'ruzhena-photography'),
        'ruzhena_faq_meta_box_render',
        'ruzhena_faq',
        'normal',
        'high'
    );
});

function ruzhena_faq_meta_box_render(WP_Post $post): void {
    $answer = get_post_meta($post->ID, '_faq_answer', true);
    $order  = get_post_meta($post->ID, '_faq_order',  true);
    wp_nonce_field('ruzhena_faq_save', 'ruzhena_faq_nonce');
    ?>
    <p style="color:#757575;font-size:12px;margin-top:0">
        <?php esc_html_e('Frage = Titel des Beitrags (Feld oben)', 'ruzhena-photography'); ?>
    </p>
    <p>
        <label for="faq_answer" style="display:block;font-weight:600;margin-bottom:4px;">
            <?php esc_html_e('Antwort', 'ruzhena-photography'); ?>
        </label>
        <textarea
            id="faq_answer"
            name="faq_answer"
            rows="6"
            style="width:100%;resize:vertical;"
        ><?php echo esc_textarea($answer); ?></textarea>
    </p>
    <p>
        <label for="faq_order" style="display:block;font-weight:600;margin-bottom:4px;">
            <?php esc_html_e('Reihenfolge', 'ruzhena-photography'); ?>
        </label>
        <input
            type="number"
            id="faq_order"
            name="faq_order"
            value="<?php echo esc_attr($order ?: 1); ?>"
            min="1"
            step="1"
            style="width:80px;"
        >
        <span style="display:block;color:#757575;font-size:11px;margin-top:4px;">
            <?php esc_html_e('Niedrigere Zahl = weiter oben auf der Seite', 'ruzhena-photography'); ?>
        </span>
    </p>
    <?php
}

add_action('save_post_ruzhena_faq', function (int $post_id): void {
    if (
        ! isset($_POST['ruzhena_faq_nonce']) ||
        ! wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['ruzhena_faq_nonce'])), 'ruzhena_faq_save')
    ) {
        return;
    }
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    if (! current_user_can('edit_post', $post_id)) {
        return;
    }

    $answer = isset($_POST['faq_answer']) ? wp_kses_post(wp_unslash($_POST['faq_answer'])) : '';
    $order  = isset($_POST['faq_order'])  ? max(1, absint($_POST['faq_order']))             : 1;

    update_post_meta($post_id, '_faq_answer', $answer);
    update_post_meta($post_id, '_faq_order',  $order);

    ruzhena_sync_faq_to_options($post_id, $order);
});

function ruzhena_sync_faq_to_options(int $post_id, int $order): void {
    $question = get_the_title($post_id);
    $answer   = get_post_meta($post_id, '_faq_answer', true);
    update_option("ruzhena_content_faq_{$order}_q", $question, false);
    update_option("ruzhena_content_faq_{$order}_a", $answer,   false);
}

// ============================================================
// FAQ — Admin list columns
// ============================================================
add_filter('manage_ruzhena_faq_posts_columns', function (array $cols): array {
    $new = [];
    foreach ($cols as $key => $label) {
        $new[$key] = $label;
        if ($key === 'title') {
            $new['faq_order_col']  = __('Nr.', 'ruzhena-photography');
            $new['faq_answer_col'] = __('Antwort', 'ruzhena-photography');
        }
    }
    return $new;
});

add_action('manage_ruzhena_faq_posts_custom_column', function (string $col, int $post_id): void {
    switch ($col) {
        case 'faq_order_col':
            $order = get_post_meta($post_id, '_faq_order', true);
            echo $order ? esc_html($order) : '<span style="color:#999">—</span>';
            break;
        case 'faq_answer_col':
            $answer = get_post_meta($post_id, '_faq_answer', true);
            if ($answer) {
                $plain = wp_strip_all_tags($answer);
                echo esc_html(mb_strlen($plain) > 90 ? mb_substr($plain, 0, 90) . '…' : $plain);
            } else {
                echo '<span style="color:#999">—</span>';
            }
            break;
    }
}, 10, 2);

// ============================================================
// FAQ — Hardcoded defaults (used for seeding and fallback)
// ============================================================
function ruzhena_faq_defaults(): array {
    return [
        [
            'order'    => 1,
            'question' => 'Was passiert, wenn ich den Termin aus irgendeinem Grund nicht wahrnehmen kann?',
            'answer'   => 'Falls du den Termin nicht wahrnehmen kannst, biete ich dir einmalig die Möglichkeit, den Termin zu verschieben, sofern du mindestens 48 Stunden im Voraus absagst. Die Anzahlung wird nicht rückerstattet, wenn diese Frist nicht eingehalten wird.',
        ],
        [
            'order'    => 2,
            'question' => 'Wo findet das Fotoshooting statt?',
            'answer'   => 'Das Fotoshooting kann gerne bei dir zu Hause stattfinden oder an einem Ort deiner Wahl. Der Ort sollte nicht weiter als 50 km von Leverkusen entfernt sein.',
        ],
        [
            'order'    => 3,
            'question' => 'Was passiert, wenn mein Kind an diesem Tag schlecht drauf ist und den ganzen Tag schreit oder weint?',
            'answer'   => 'Bei einem Home-Shooting haben wir Zeit, um das Kind zu beruhigen. Dazu fühlen sich die Kleinen in gewohnter Umgebung viel sicherer und sind viel entspannter.',
        ],
        [
            'order'    => 4,
            'question' => 'Wie lange dauert das Fotoshooting?',
            'answer'   => 'Das Shooting dauert solange bis wir genügend schöne Bilder haben. Meistens sind es aber 40 bis 60 Minuten.',
        ],
        [
            'order'    => 5,
            'question' => 'Was passiert bei schlechtem Wetter?',
            'answer'   => 'Wir verschieben kostenfrei oder ziehen ins Studio. Manche der schönsten Bilder entstehen ohnehin bei diffusem Himmel — leichter Regen ist also kein Showstopper.',
        ],
        [
            'order'    => 6,
            'question' => 'Wem gehören die Bilder?',
            'answer'   => 'Das Urheberrecht bleibt bei mir, du erhältst aber ein umfassendes privates Nutzungsrecht. Für gewerbliche Nutzung klären wir Lizenzen individuell — fair und transparent.',
        ],
        [
            'order'    => 7,
            'question' => 'Wie läuft die Bezahlung ab?',
            'answer'   => '30&nbsp;% Anzahlung sichert deinen Termin, der Rest ist nach der Lieferung fällig. Ratenzahlung über 2–3&nbsp;Monate biete ich auf Anfrage gerne an.',
        ],
    ];
}

// ============================================================
// FAQ — Front-end query helper
// ============================================================
function ruzhena_get_faqs(): array {
    $query = new WP_Query([
        'post_type'      => 'ruzhena_faq',
        'post_status'    => 'publish',
        'posts_per_page' => 50,
        'no_found_rows'  => true,
        'meta_key'       => '_faq_order',
        'orderby'        => 'meta_value_num',
        'order'          => 'ASC',
    ]);

    if (! empty($query->posts)) {
        $faqs = [];
        foreach ($query->posts as $post) {
            $order = (int) get_post_meta($post->ID, '_faq_order', true);
            if ($order < 1) {
                $order = $post->ID;
            }
            $faqs[] = [
                'post_id'  => $post->ID,
                'order'    => $order,
                'question' => $post->post_title,
                'answer'   => get_post_meta($post->ID, '_faq_answer', true),
            ];
        }
        return $faqs;
    }

    // Fallback: build from options (or hardcoded defaults) when CPT is empty
    $faqs = [];
    foreach (ruzhena_faq_defaults() as $item) {
        $n      = $item['order'];
        $faqs[] = [
            'post_id'  => 0,
            'order'    => $n,
            'question' => ruzhena_get_section_text("faq_{$n}_q", $item['question']),
            'answer'   => ruzhena_get_section_text("faq_{$n}_a", $item['answer']),
        ];
    }
    return $faqs;
}

// ============================================================
// FAQ — Seed default data (runs once per site on admin_init)
// ============================================================
add_action('admin_init', function (): void {
    if (get_option('ruzhena_faq_seeded')) {
        return;
    }

    foreach (ruzhena_faq_defaults() as $item) {
        $n        = $item['order'];
        $question = get_option("ruzhena_content_faq_{$n}_q", null) ?? $item['question'];
        $answer   = get_option("ruzhena_content_faq_{$n}_a", null) ?? $item['answer'];

        $post_id = wp_insert_post([
            'post_type'   => 'ruzhena_faq',
            'post_title'  => $question,
            'post_status' => 'publish',
        ]);

        if ($post_id && ! is_wp_error($post_id)) {
            update_post_meta($post_id, '_faq_answer', $answer);
            update_post_meta($post_id, '_faq_order',  $n);
            update_option("ruzhena_content_faq_{$n}_q", $question, false);
            update_option("ruzhena_content_faq_{$n}_a", $answer,   false);
        }
    }

    update_option('ruzhena_faq_seeded', true);
});


// ============================================================
// Reviews — Custom Post Type
// ============================================================
add_action('init', function (): void {
    register_post_type('ruzhena_review', [
        'labels' => [
            'name'               => __('Bewertungen', 'ruzhena-photography'),
            'singular_name'      => __('Bewertung', 'ruzhena-photography'),
            'add_new'            => __('Neu hinzufügen', 'ruzhena-photography'),
            'add_new_item'       => __('Bewertung hinzufügen', 'ruzhena-photography'),
            'edit_item'          => __('Bewertung bearbeiten', 'ruzhena-photography'),
            'new_item'           => __('Neue Bewertung', 'ruzhena-photography'),
            'search_items'       => __('Bewertungen suchen', 'ruzhena-photography'),
            'not_found'          => __('Keine Bewertungen gefunden', 'ruzhena-photography'),
            'not_found_in_trash' => __('Keine Bewertungen im Papierkorb', 'ruzhena-photography'),
            'menu_name'          => __('Bewertungen', 'ruzhena-photography'),
        ],
        'public'          => false,
        'show_ui'         => true,
        'show_in_menu'    => true,
        'menu_icon'       => 'dashicons-star-filled',
        'menu_position'   => 22,
        'supports'        => ['title', 'thumbnail'],
        'has_archive'     => false,
        'rewrite'         => false,
        'capability_type' => 'post',
    ]);
});

// ============================================================
// Reviews — Meta box
// ============================================================
add_action('add_meta_boxes', function (): void {
    add_meta_box(
        'ruzhena_review_settings',
        __('Bewertungs-Details', 'ruzhena-photography'),
        'ruzhena_review_meta_box_render',
        'ruzhena_review',
        'normal',
        'high'
    );
});

function ruzhena_review_meta_box_render(WP_Post $post): void {
    $quote  = get_post_meta($post->ID, '_review_quote',  true);
    $what   = get_post_meta($post->ID, '_review_what',   true);
    $rating = (int) get_post_meta($post->ID, '_review_rating', true) ?: 5;
    $order  = get_post_meta($post->ID, '_review_order',  true);
    wp_nonce_field('ruzhena_review_save', 'ruzhena_review_nonce');
    ?>
    <p style="color:#757575;font-size:12px;margin-top:0">
        <?php esc_html_e('Name der Person = Titel des Beitrags (Feld oben). Profilbild über "Beitragsbild" (rechte Seitenleiste).', 'ruzhena-photography'); ?>
    </p>
    <p>
        <label for="review_quote" style="display:block;font-weight:600;margin-bottom:4px;">
            <?php esc_html_e('Zitat / Bewertungstext', 'ruzhena-photography'); ?>
        </label>
        <textarea
            id="review_quote"
            name="review_quote"
            rows="5"
            style="width:100%;resize:vertical;"
        ><?php echo esc_textarea($quote); ?></textarea>
    </p>
    <p>
        <label for="review_what" style="display:block;font-weight:600;margin-bottom:4px;">
            <?php esc_html_e('Kontext / Rolle', 'ruzhena-photography'); ?>
        </label>
        <input
            type="text"
            id="review_what"
            name="review_what"
            value="<?php echo esc_attr($what); ?>"
            placeholder="z.B. Hochzeit · Lüneburger Heide"
            style="width:100%;"
        >
        <span style="display:block;color:#757575;font-size:11px;margin-top:4px;">
            <?php esc_html_e('Kurze Beschreibung der Person oder des Auftrags', 'ruzhena-photography'); ?>
        </span>
    </p>
    <p>
        <label for="review_rating" style="display:block;font-weight:600;margin-bottom:4px;">
            <?php esc_html_e('Bewertung (Sterne)', 'ruzhena-photography'); ?>
        </label>
        <select id="review_rating" name="review_rating">
            <?php for ($i = 5; $i >= 1; $i--) : ?>
                <option value="<?php echo esc_attr($i); ?>"<?php selected($rating, $i); ?>>
                    <?php echo esc_html($i . ' ' . str_repeat('★', $i)); ?>
                </option>
            <?php endfor; ?>
        </select>
    </p>
    <p>
        <label for="review_order" style="display:block;font-weight:600;margin-bottom:4px;">
            <?php esc_html_e('Reihenfolge', 'ruzhena-photography'); ?>
        </label>
        <input
            type="number"
            id="review_order"
            name="review_order"
            value="<?php echo esc_attr($order ?: 1); ?>"
            min="1"
            step="1"
            style="width:80px;"
        >
        <span style="display:block;color:#757575;font-size:11px;margin-top:4px;">
            <?php esc_html_e('Niedrigere Zahl = weiter links in der Reihe', 'ruzhena-photography'); ?>
        </span>
    </p>
    <?php
}

add_action('save_post_ruzhena_review', function (int $post_id): void {
    if (
        ! isset($_POST['ruzhena_review_nonce']) ||
        ! wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['ruzhena_review_nonce'])), 'ruzhena_review_save')
    ) {
        return;
    }
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    if (! current_user_can('edit_post', $post_id)) {
        return;
    }

    $quote  = isset($_POST['review_quote'])  ? wp_kses_post(wp_unslash($_POST['review_quote']))       : '';
    $what   = isset($_POST['review_what'])   ? sanitize_text_field(wp_unslash($_POST['review_what'])) : '';
    $rating = isset($_POST['review_rating']) ? max(1, min(5, absint($_POST['review_rating'])))         : 5;
    $order  = isset($_POST['review_order'])  ? max(1, absint($_POST['review_order']))                  : 1;

    update_post_meta($post_id, '_review_quote',  $quote);
    update_post_meta($post_id, '_review_what',   $what);
    update_post_meta($post_id, '_review_rating', $rating);
    update_post_meta($post_id, '_review_order',  $order);

    ruzhena_sync_review_to_options($post_id, $order);
});

function ruzhena_sync_review_to_options(int $post_id, int $order): void {
    $who   = get_the_title($post_id);
    $quote = get_post_meta($post_id, '_review_quote', true);
    $what  = get_post_meta($post_id, '_review_what',  true);

    update_option("ruzhena_content_review_{$order}_who",   $who,   false);
    update_option("ruzhena_content_review_{$order}_quote", $quote, false);
    update_option("ruzhena_content_review_{$order}_what",  $what,  false);

    $thumb_id = get_post_thumbnail_id($post_id);
    if ($thumb_id) {
        $src = wp_get_attachment_image_src($thumb_id, [200, 200]);
        if ($src) {
            update_option("ruzhena_content_review_avatar_{$order}", $src[0], false);
        }
    }
}

// ============================================================
// Reviews — Admin list columns
// ============================================================
add_filter('manage_ruzhena_review_posts_columns', function (array $cols): array {
    $new = [];
    foreach ($cols as $key => $label) {
        if ($key === 'title') {
            $new['review_avatar_col'] = __('Foto', 'ruzhena-photography');
        }
        $new[$key] = $label;
        if ($key === 'title') {
            $new['review_order_col']  = __('Nr.', 'ruzhena-photography');
            $new['review_rating_col'] = __('Sterne', 'ruzhena-photography');
            $new['review_what_col']   = __('Kontext', 'ruzhena-photography');
        }
    }
    return $new;
});

add_action('manage_ruzhena_review_posts_custom_column', function (string $col, int $post_id): void {
    switch ($col) {
        case 'review_avatar_col':
            $thumb_id = get_post_thumbnail_id($post_id);
            if ($thumb_id) {
                $src = wp_get_attachment_image_src($thumb_id, [48, 48]);
                if ($src) {
                    echo '<img src="' . esc_url($src[0]) . '" width="48" height="48" style="object-fit:cover;border-radius:50%;">';
                }
            } else {
                echo '<span style="color:#999">—</span>';
            }
            break;
        case 'review_order_col':
            $order = get_post_meta($post_id, '_review_order', true);
            echo $order ? esc_html($order) : '<span style="color:#999">—</span>';
            break;
        case 'review_rating_col':
            $rating = (int) get_post_meta($post_id, '_review_rating', true);
            echo $rating > 0
                ? '<span style="color:#f0b429">' . esc_html(str_repeat('★', $rating)) . '</span>'
                : '<span style="color:#999">—</span>';
            break;
        case 'review_what_col':
            $what = get_post_meta($post_id, '_review_what', true);
            echo $what ? esc_html($what) : '<span style="color:#999">—</span>';
            break;
    }
}, 10, 2);

// ============================================================
// Reviews — Hardcoded defaults (used for seeding and fallback)
// ============================================================
function ruzhena_review_defaults(): array {
    return [
        [
            'order'           => 1,
            'who'             => 'Marie & Jonas',
            'quote'           => 'Ruzhena hat unsere Hochzeit so eingefangen, wie sie sich angefühlt hat — nicht wie sie aussah. Jedes Bild ein eigener kleiner Film.',
            'what'            => 'Hochzeit · Lüneburger Heide',
            'rating'          => 5,
            'avatar_fallback' => 'https://images.unsplash.com/photo-1438761681033-6461ffad8d80?w=200&q=80',
        ],
        [
            'order'           => 2,
            'who'             => 'Lina Voss',
            'quote'           => 'Selten so entspannt vor einer Kamera gewesen. Das Editorial für unsere Kampagne war pünktlich, präzise und genau die Stimmung, die wir wollten.',
            'what'            => 'Creative Director · Acne&nbsp;DE',
            'rating'          => 5,
            'avatar_fallback' => 'https://images.unsplash.com/photo-1544005313-94ddf0286df2?w=200&q=80',
        ],
        [
            'order'           => 3,
            'who'             => 'Familie Hartmann',
            'quote'           => 'Wir wollten Familienbilder, die nicht peinlich an der Wand hängen. Bekommen haben wir Erinnerungen, die wir den Kindern mal weitergeben.',
            'what'            => 'Porträt · Elbufer',
            'rating'          => 5,
            'avatar_fallback' => 'https://images.unsplash.com/photo-1487412720507-e7ab37603c6f?w=200&q=80',
        ],
        [
            'order'           => 4,
            'who'             => 'Sophie K.',
            'quote'           => 'Vom ersten Mail bis zur Übergabe der USB-Box: einfach professionell. Und die Bilder? Mein Mann weint immer noch. (Im guten Sinne.)',
            'what'            => 'Hochzeit · Mallorca',
            'rating'          => 5,
            'avatar_fallback' => 'https://images.unsplash.com/photo-1531123897727-8f129e1688ce?w=200&q=80',
        ],
    ];
}

// ============================================================
// Reviews — Front-end query helper
// ============================================================
function ruzhena_get_reviews(): array {
    $defaults_map = [];
    foreach (ruzhena_review_defaults() as $d) {
        $defaults_map[$d['order']] = $d;
    }

    $query = new WP_Query([
        'post_type'      => 'ruzhena_review',
        'post_status'    => 'publish',
        'posts_per_page' => 50,
        'no_found_rows'  => true,
        'meta_key'       => '_review_order',
        'orderby'        => 'meta_value_num',
        'order'          => 'ASC',
    ]);

    if (! empty($query->posts)) {
        $reviews = [];
        foreach ($query->posts as $post) {
            $order    = (int) get_post_meta($post->ID, '_review_order', true);
            if ($order < 1) {
                $order = $post->ID;
            }

            $thumb_id = get_post_thumbnail_id($post->ID);
            $avatar   = '';
            if ($thumb_id) {
                $src    = wp_get_attachment_image_src($thumb_id, [200, 200]);
                $avatar = $src ? $src[0] : '';
            }
            if (! $avatar) {
                $fallback = $defaults_map[$order]['avatar_fallback'] ?? '';
                $avatar   = get_option("ruzhena_content_review_avatar_{$order}", $fallback);
            }

            $reviews[] = [
                'post_id' => $post->ID,
                'order'   => $order,
                'who'     => $post->post_title,
                'quote'   => get_post_meta($post->ID, '_review_quote',  true),
                'what'    => get_post_meta($post->ID, '_review_what',   true),
                'rating'  => (int) get_post_meta($post->ID, '_review_rating', true) ?: 5,
                'avatar'  => $avatar,
            ];
        }
        return $reviews;
    }

    // Fallback: build from options (or hardcoded defaults) when CPT is empty
    $reviews = [];
    foreach (ruzhena_review_defaults() as $item) {
        $n       = $item['order'];
        $reviews[] = [
            'post_id' => 0,
            'order'   => $n,
            'who'     => ruzhena_get_section_text("review_{$n}_who",   $item['who']),
            'quote'   => ruzhena_get_section_text("review_{$n}_quote", $item['quote']),
            'what'    => ruzhena_get_section_text("review_{$n}_what",  $item['what']),
            'rating'  => $item['rating'],
            'avatar'  => get_option("ruzhena_content_review_avatar_{$n}", $item['avatar_fallback']),
        ];
    }
    return $reviews;
}

// ============================================================
// Editor Role — Restrict admin menu to relevant post types only
// ============================================================
add_action('admin_menu', function (): void {
    if (current_user_can('manage_options') || ! ruzhena_can_edit_content()) {
        return;
    }

    $allowed = [
        'index.php',
        'edit.php',
        'edit.php?post_type=page',
        'edit.php?post_type=hero_image',
        'edit.php?post_type=ruzhena_faq',
        'edit.php?post_type=ruzhena_review',
    ];

    global $menu;
    foreach ($menu as $item) {
        $slug = $item[2] ?? '';
        if ($slug !== '' && ! in_array($slug, $allowed, true)) {
            remove_menu_page($slug);
        }
    }
}, 999);

// ============================================================
// Editor Role — Dashboard quick-access widget
// ============================================================
add_action('wp_dashboard_setup', function (): void {
    if (current_user_can('manage_options') || ! ruzhena_can_edit_content()) {
        return;
    }

    remove_meta_box('dashboard_quick_press',  'dashboard', 'side');
    remove_meta_box('dashboard_primary',      'dashboard', 'side');
    remove_meta_box('dashboard_right_now',    'dashboard', 'normal');
    remove_meta_box('dashboard_activity',     'dashboard', 'normal');
    remove_meta_box('dashboard_site_health',  'dashboard', 'normal');
    remove_meta_box('dashboard_php_nag',      'dashboard', 'normal');

    wp_add_dashboard_widget(
        'ruzhena_editor_quicklinks',
        __('Schnellzugriff', 'ruzhena-photography'),
        'ruzhena_editor_quicklinks_render'
    );
});

function ruzhena_editor_quicklinks_render(): void {
    $links = [
        [
            'label' => __('Beiträge', 'ruzhena-photography'),
            'url'   => admin_url('edit.php'),
            'icon'  => 'dashicons-admin-post',
        ],
        [
            'label' => __('Seiten', 'ruzhena-photography'),
            'url'   => admin_url('edit.php?post_type=page'),
            'icon'  => 'dashicons-admin-page',
        ],
        [
            'label' => __('Hero Images', 'ruzhena-photography'),
            'url'   => admin_url('edit.php?post_type=hero_image'),
            'icon'  => 'dashicons-format-gallery',
        ],
        [
            'label' => __('FAQs', 'ruzhena-photography'),
            'url'   => admin_url('edit.php?post_type=ruzhena_faq'),
            'icon'  => 'dashicons-editor-help',
        ],
        [
            'label' => __('Bewertungen', 'ruzhena-photography'),
            'url'   => admin_url('edit.php?post_type=ruzhena_review'),
            'icon'  => 'dashicons-star-filled',
        ],
    ];
    ?>
    <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(120px,1fr));gap:12px;padding:4px 0 8px;">
        <?php foreach ($links as $link) : ?>
        <a href="<?php echo esc_url($link['url']); ?>"
           style="display:flex;flex-direction:column;align-items:center;gap:8px;padding:18px 8px;background:#f6f7f7;border-radius:4px;text-decoration:none;color:#1d2327;font-size:13px;font-weight:500;text-align:center;border:1px solid #dcdcde;"
           onmouseover="this.style.background='#eaf4fb';this.style.borderColor='#72aee6';"
           onmouseout="this.style.background='#f6f7f7';this.style.borderColor='#dcdcde';">
            <span class="dashicons <?php echo esc_attr($link['icon']); ?>" style="font-size:28px;width:28px;height:28px;color:#2271b1;"></span>
            <?php echo esc_html($link['label']); ?>
        </a>
        <?php endforeach; ?>
    </div>
    <?php
}

// ============================================================
// Reviews — Seed default data (runs once per site on admin_init)
// ============================================================
add_action('admin_init', function (): void {
    if (get_option('ruzhena_review_seeded')) {
        return;
    }

    foreach (ruzhena_review_defaults() as $item) {
        $n     = $item['order'];
        $who   = get_option("ruzhena_content_review_{$n}_who",   null) ?? $item['who'];
        $quote = get_option("ruzhena_content_review_{$n}_quote", null) ?? $item['quote'];
        $what  = get_option("ruzhena_content_review_{$n}_what",  null) ?? $item['what'];

        $post_id = wp_insert_post([
            'post_type'   => 'ruzhena_review',
            'post_title'  => $who,
            'post_status' => 'publish',
        ]);

        if ($post_id && ! is_wp_error($post_id)) {
            update_post_meta($post_id, '_review_quote',  $quote);
            update_post_meta($post_id, '_review_what',   $what);
            update_post_meta($post_id, '_review_rating', $item['rating']);
            update_post_meta($post_id, '_review_order',  $n);

            update_option("ruzhena_content_review_{$n}_who",   $who,                    false);
            update_option("ruzhena_content_review_{$n}_quote", $quote,                  false);
            update_option("ruzhena_content_review_{$n}_what",  $what,                   false);
            update_option("ruzhena_content_review_avatar_{$n}", $item['avatar_fallback'], false);
        }
    }

    update_option('ruzhena_review_seeded', true);
});
