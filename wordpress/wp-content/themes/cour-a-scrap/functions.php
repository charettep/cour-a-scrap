<?php
// Theme bootstrap for Cour à Scrap (block theme for casse auto)

function cour_a_scrap_setup() {
    load_theme_textdomain('cour-a-scrap', get_template_directory() . '/languages');
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo', array(
        'height'      => 120,
        'width'       => 120,
        'flex-width'  => true,
        'flex-height' => true,
    ));
    add_theme_support('html5', array('search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script'));
    add_theme_support('wp-block-styles');
    add_theme_support('editor-styles');
    add_theme_support('align-wide');
    add_theme_support('automatic-feed-links');
    add_theme_support('block-patterns');
    add_editor_style(array('style.css', 'assets/css/editor.css'));
    register_nav_menus(array(
        'primary' => __('Menu principal', 'cour-a-scrap'),
        'footer'  => __('Menu pied de page', 'cour-a-scrap'),
    ));
}
add_action('after_setup_theme', 'cour_a_scrap_setup');

add_action('init', function () {
    register_block_pattern_category('cour-a-scrap', array(
        'label' => __('Cour à Scrap', 'cour-a-scrap'),
    ));
});

function cour_a_scrap_enqueue_assets() {
    wp_enqueue_style('cour-a-scrap-style', get_stylesheet_uri(), array(), wp_get_theme()->get('Version'));
}
add_action('wp_enqueue_scripts', 'cour_a_scrap_enqueue_assets');

function cour_a_scrap_widgets_init() {
    register_sidebar(array(
        'name'          => __('Sidebar', 'cour-a-scrap'),
        'id'            => 'sidebar-1',
        'description'   => __('Zone de widgets principale', 'cour-a-scrap'),
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ));
}
add_action('widgets_init', 'cour_a_scrap_widgets_init');

// Options page for global CTAs
function cas_register_settings() {
    register_setting('cas_options', 'cas_options');

    add_settings_section('cas_section_main', __('Paramètres généraux', 'cour-a-scrap'), '__return_false', 'cas_options');

    add_settings_field('cas_phone', __('Téléphone principal', 'cour-a-scrap'), 'cas_field_phone', 'cas_options', 'cas_section_main');
    add_settings_field('cas_inventory_url', __('URL inventaire en ligne', 'cour-a-scrap'), 'cas_field_inventory', 'cas_options', 'cas_section_main');
    add_settings_field('cas_appointment_url', __('URL rendez-vous/recyclage', 'cour-a-scrap'), 'cas_field_appointment', 'cas_options', 'cas_section_main');
}
add_action('admin_init', 'cas_register_settings');

function cas_get_option($key, $default = '') {
    $opts = get_option('cas_options', array());
    return isset($opts[$key]) && $opts[$key] !== '' ? $opts[$key] : $default;
}

function cas_field_phone() {
    $val = esc_attr(cas_get_option('phone', '+1 800 555-0101'));
    echo '<input type="text" name="cas_options[phone]" value="' . $val . '" class="regular-text" />';
}

function cas_field_inventory() {
    $val = esc_url(cas_get_option('inventory_url', 'https://roxton.drphil.tech/inventaire'));
    echo '<input type="url" name="cas_options[inventory_url]" value="' . $val . '" class="regular-text code" />';
}

function cas_field_appointment() {
    $val = esc_url(cas_get_option('appointment_url', 'https://roxton.drphil.tech/contact'));
    echo '<input type="url" name="cas_options[appointment_url]" value="' . $val . '" class="regular-text code" />';
}

function cas_options_page() {
    add_options_page(__('Cour à Scrap', 'cour-a-scrap'), __('Cour à Scrap', 'cour-a-scrap'), 'manage_options', 'cas-options', 'cas_options_render');
}
add_action('admin_menu', 'cas_options_page');

function cas_options_render() {
    echo '<div class="wrap"><h1>Cour à Scrap</h1><form method="post" action="options.php">';
    settings_fields('cas_options');
    do_settings_sections('cas_options');
    submit_button();
    echo '</form></div>';
}

// Custom post types for yards and promos
function cas_register_post_types() {
    register_post_type('yard', array(
        'label'        => __('Cours', 'cour-a-scrap'),
        'labels'       => array('name' => __('Cours', 'cour-a-scrap'), 'singular_name' => __('Cour', 'cour-a-scrap')),
        'public'       => true,
        'show_in_rest' => true,
        'menu_icon'    => 'dashicons-location-alt',
        'supports'     => array('title', 'editor', 'excerpt', 'thumbnail'),
        'has_archive'  => true,
        'rewrite'      => array('slug' => 'cours'),
    ));

    register_post_type('promo', array(
        'label'        => __('Promotions', 'cour-a-scrap'),
        'labels'       => array('name' => __('Promotions', 'cour-a-scrap'), 'singular_name' => __('Promotion', 'cour-a-scrap')),
        'public'       => true,
        'show_in_rest' => true,
        'menu_icon'    => 'dashicons-megaphone',
        'supports'     => array('title', 'editor', 'excerpt', 'thumbnail'),
        'has_archive'  => true,
        'rewrite'      => array('slug' => 'promotions'),
    ));
}
add_action('init', 'cas_register_post_types');

function cas_register_meta() {
    $yard_meta = array(
        'address'       => __('Adresse', 'cour-a-scrap'),
        'city'          => __('Ville', 'cour-a-scrap'),
        'phone'         => __('Téléphone', 'cour-a-scrap'),
        'hours'         => __('Horaires', 'cour-a-scrap'),
        'map_url'       => __('Lien Google Maps', 'cour-a-scrap'),
        'directions_url'=> __('Itinéraire', 'cour-a-scrap'),
    );
    foreach ($yard_meta as $key => $label) {
        register_post_meta('yard', 'cas_' . $key, array(
            'type'         => 'string',
            'single'       => true,
            'show_in_rest' => true,
            'sanitize_callback' => 'sanitize_text_field',
            'auth_callback' => '__return_true',
        ));
    }

    $promo_meta = array(
        'tagline'    => __('Accroche', 'cour-a-scrap'),
        'start_date' => __('Date de début', 'cour-a-scrap'),
        'end_date'   => __('Date de fin', 'cour-a-scrap'),
    );
    foreach ($promo_meta as $key => $label) {
        register_post_meta('promo', 'cas_' . $key, array(
            'type'         => 'string',
            'single'       => true,
            'show_in_rest' => true,
            'sanitize_callback' => 'sanitize_text_field',
            'auth_callback' => '__return_true',
        ));
    }
}
add_action('init', 'cas_register_meta');

// Shortcodes
function cas_shortcode_yards() {
    $q = new WP_Query(array(
        'post_type'      => 'yard',
        'posts_per_page' => 6,
        'orderby'        => 'title',
        'order'          => 'ASC',
    ));

    if (! $q->have_posts()) {
        return '<p>' . __('Aucune cour publiée pour le moment.', 'cour-a-scrap') . '</p>';
    }

    ob_start();
    echo '<div class="grid">';
    while ($q->have_posts()) {
        $q->the_post();
        $addr = get_post_meta(get_the_ID(), 'cas_address', true);
        $city = get_post_meta(get_the_ID(), 'cas_city', true);
        $phone = get_post_meta(get_the_ID(), 'cas_phone', true);
        $hours = get_post_meta(get_the_ID(), 'cas_hours', true);
        $map   = get_post_meta(get_the_ID(), 'cas_map_url', true);
        $dir   = get_post_meta(get_the_ID(), 'cas_directions_url', true);
        echo '<article class="card yard-card">';
        echo '<h3>' . esc_html(get_the_title()) . '</h3>';
        if ($city) {
            echo '<p class="muted">' . esc_html($city) . '</p>';
        }
        if ($addr) {
            echo '<p>' . esc_html($addr) . '</p>';
        }
        if ($hours) {
            echo '<p class="muted">' . esc_html($hours) . '</p>';
        }
        if ($phone) {
            echo '<p class="muted">' . esc_html($phone) . '</p>';
        }
        echo '<div class="pill-row">';
        if ($map) {
            echo '<a class="pill" href="' . esc_url($map) . '" target="_blank" rel="noopener">Map</a>';
        }
        if ($dir) {
            echo '<a class="pill" href="' . esc_url($dir) . '" target="_blank" rel="noopener">Itinéraire</a>';
        }
        echo '</div>';
        echo '</article>';
    }
    echo '</div>';
    wp_reset_postdata();
    return ob_get_clean();
}
add_shortcode('cas_yards', 'cas_shortcode_yards');

function cas_shortcode_promos() {
    $q = new WP_Query(array(
        'post_type'      => 'promo',
        'posts_per_page' => 4,
        'orderby'        => 'date',
        'order'          => 'DESC',
    ));

    if (! $q->have_posts()) {
        return '<p>' . __('Pas de promotions actives.', 'cour-a-scrap') . '</p>';
    }

    ob_start();
    echo '<div class="grid promos">';
    while ($q->have_posts()) {
        $q->the_post();
        $tagline = get_post_meta(get_the_ID(), 'cas_tagline', true);
        $start   = get_post_meta(get_the_ID(), 'cas_start_date', true);
        $end     = get_post_meta(get_the_ID(), 'cas_end_date', true);
        echo '<article class="card promo-card">';
        echo '<h3>' . esc_html(get_the_title()) . '</h3>';
        if ($tagline) {
            echo '<p class="lede">' . esc_html($tagline) . '</p>';
        }
        echo '<div class="entry-content">' . wp_kses_post(get_the_excerpt()) . '</div>';
        if ($start || $end) {
            echo '<p class="muted">';
            if ($start) {
                echo esc_html($start);
            }
            if ($end) {
                echo ' → ' . esc_html($end);
            }
            echo '</p>';
        }
        echo '</article>';
    }
    echo '</div>';
    wp_reset_postdata();
    return ob_get_clean();
}
add_shortcode('cas_promos', 'cas_shortcode_promos');

function cas_shortcode_yard_meta($atts = array()) {
    if (!is_singular('yard')) {
        return '';
    }
    $id    = get_the_ID();
    $addr  = get_post_meta($id, 'cas_address', true);
    $city  = get_post_meta($id, 'cas_city', true);
    $phone = get_post_meta($id, 'cas_phone', true);
    $hours = get_post_meta($id, 'cas_hours', true);
    $map   = get_post_meta($id, 'cas_map_url', true);
    $dir   = get_post_meta($id, 'cas_directions_url', true);

    ob_start();
    echo '<div class="yard-meta card">';
    if ($city) {
        echo '<p class="muted">' . esc_html($city) . '</p>';
    }
    if ($addr) {
        echo '<p>' . esc_html($addr) . '</p>';
    }
    if ($hours) {
        echo '<p class="muted">' . esc_html($hours) . '</p>';
    }
    if ($phone) {
        echo '<p class="muted">' . esc_html($phone) . '</p>';
    }
    echo '<div class="pill-row">';
    if ($map) {
        echo '<a class="pill" href="' . esc_url($map) . '" target="_blank" rel="noopener">Map</a>';
    }
    if ($dir) {
        echo '<a class="pill" href="' . esc_url($dir) . '" target="_blank" rel="noopener">Itinéraire</a>';
    }
    echo '</div>';
    echo '</div>';
    return ob_get_clean();
}
add_shortcode('cas_yard_meta', 'cas_shortcode_yard_meta');

function cas_shortcode_promo_meta($atts = array()) {
    if (!is_singular('promo')) {
        return '';
    }
    $id      = get_the_ID();
    $tagline = get_post_meta($id, 'cas_tagline', true);
    $start   = get_post_meta($id, 'cas_start_date', true);
    $end     = get_post_meta($id, 'cas_end_date', true);

    ob_start();
    echo '<div class="promo-meta card">';
    if ($tagline) {
        echo '<p class="lede">' . esc_html($tagline) . '</p>';
    }
    echo '<div class="entry-content">' . wp_kses_post(get_the_excerpt()) . '</div>';
    if ($start || $end) {
        echo '<p class="muted">';
        if ($start) {
            echo esc_html($start);
        }
        if ($end) {
            echo ' → ' . esc_html($end);
        }
        echo '</p>';
    }
    echo '</div>';
    return ob_get_clean();
}
add_shortcode('cas_promo_meta', 'cas_shortcode_promo_meta');

function cas_shortcode_steps() {
    $steps = array(
        __('Repérez la pièce dans l’inventaire en ligne.', 'cour-a-scrap'),
        __('Visitez la cour, apportez vos outils, retirez la pièce.', 'cour-a-scrap'),
        __('Payez sur place, garantie échange selon les règles locales.', 'cour-a-scrap'),
    );
    $out = '<ol class="steps">';
    foreach ($steps as $s) {
        $out .= '<li>' . esc_html($s) . '</li>';
    }
    $out .= '</ol>';
    return $out;
}
add_shortcode('cas_steps', 'cas_shortcode_steps');

function cas_shortcode_cta_buttons() {
    $inventory = cas_get_option('inventory_url', '#');
    $appointment = cas_get_option('appointment_url', '#');
    $phone = cas_get_option('phone', '+1 800 555-0101');
    $out  = '<div class="cta-row">';
    $out .= '<a class="btn" href="' . esc_url($inventory) . '">' . __('Voir l’inventaire', 'cour-a-scrap') . '</a>';
    $out .= '<a class="btn ghost" href="' . esc_url($appointment) . '">' . __('Prendre un rendez-vous', 'cour-a-scrap') . '</a>';
    $out .= '<a class="pill" href="tel:' . esc_attr($phone) . '">' . esc_html($phone) . '</a>';
    $out .= '</div>';
    return $out;
}
add_shortcode('cas_cta_buttons', 'cas_shortcode_cta_buttons');
?>