<?php
/**
 * Header template for the "Cour à Scrap" theme.
 * Provides a classic fallback wrapper; block templates will generally render header.html instead.
 *
 * @package CourAScrap
 */
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#content"><?php _e('Passer au contenu principal', 'cour-a-scrap'); ?></a>
<?php
$cas_phone       = cas_get_option('phone', '+1 800 555-0101');
$cas_inventory   = cas_get_option('inventory_url', '#');
$cas_appointment = cas_get_option('appointment_url', '#');
?>
<header class="site-chrome legacy-header">
    <div class="topline">
        <span class="badge"><?php _e('Casse auto · Québec', 'cour-a-scrap'); ?></span>
        <div class="topline-actions">
            <a class="pill pill-ghost" href="tel:<?php echo esc_attr($cas_phone); ?>"><?php echo esc_html($cas_phone); ?></a>
            <a class="pill pill-strong" href="<?php echo esc_url($cas_inventory); ?>"><?php _e('Inventaire', 'cour-a-scrap'); ?></a>
        </div>
    </div>

    <div class="nav-bar">
        <div class="brand-mark">
            <?php if (has_custom_logo()) : ?>
                <?php the_custom_logo(); ?>
            <?php else : ?>
                <a class="brand-name" href="<?php echo esc_url(home_url('/')); ?>"><?php bloginfo('name'); ?></a>
            <?php endif; ?>
            <p class="brand-tagline"><?php bloginfo('description'); ?></p>
        </div>

        <nav class="site-nav" aria-label="<?php esc_attr_e('Navigation principale', 'cour-a-scrap'); ?>">
            <?php
            wp_nav_menu(array(
                'theme_location' => 'primary',
                'menu_class'     => 'primary-menu',
                'container'      => false,
                'fallback_cb'    => function () {
                    echo '<ul class="primary-menu">';
                    wp_list_pages(array('title_li' => ''));
                    echo '</ul>';
                },
            ));
            ?>
        </nav>

        <div class="header-cta">
            <a class="btn ghost" href="<?php echo esc_url($cas_appointment); ?>"><?php _e('Rendez-vous', 'cour-a-scrap'); ?></a>
            <a class="btn" href="<?php echo esc_url($cas_inventory); ?>"><?php _e('Voir l’inventaire', 'cour-a-scrap'); ?></a>
        </div>
    </div>
</header>

<main id="content" class="site-main">
