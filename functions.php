<?php
function testtheme_setup()
{
    // Add default posts and comments RSS feed links to head.
    add_theme_support('automatic-feed-links');

    // Let WordPress manage the document title.
    add_theme_support('title-tag');

    // Enable support for Post Thumbnails on posts and pages.
    add_theme_support('post-thumbnails');

    // Add support for custom logo
    add_theme_support('custom-logo', array(
        'height' => 100,
        'width' => 400,
        'flex-height' => true,
        'flex-width' => true,
    ));

    // Register primary navigation menu
    register_nav_menus(array(
        'primary' => __('Menu Principal', 'testtheme'),
    ));
}
add_action('after_setup_theme', 'testtheme_setup');

function testtheme_scripts()
{
    // Enqueue Bootstrap CSS
    wp_enqueue_style('bootstrap', get_template_directory_uri() . '/assets/bootstrap/css/bootstrap.min.css', array(), '5.3.3');

    // Enqueue Bootstrap Icons CSS
    wp_enqueue_style('bootstrap-icons', get_template_directory_uri() . '/assets/bootstrap-icons/font/bootstrap-icons.min.css', array(), '1.11.3');

    // Enqueue Theme Style
    wp_enqueue_style('testtheme-style', get_stylesheet_uri(), array('bootstrap'));

    // Enqueue Bootstrap JS
    wp_enqueue_script('bootstrap', get_template_directory_uri() . '/assets/bootstrap/js/bootstrap.bundle.min.js', array(), '5.3.3', true);
}
add_action('wp_enqueue_scripts', 'testtheme_scripts');

/**
 * Filter the CSS class for a nav menu item.
 */
function testtheme_nav_menu_css_class($classes, $item, $args)
{
    if (isset($args->theme_location) && $args->theme_location === 'primary') {
        $classes[] = 'nav-item';
    }
    return $classes;
}
add_filter('nav_menu_css_class', 'testtheme_nav_menu_css_class', 10, 3);

/**
 * Filter the HTML attributes of a nav menu link.
 */
function testtheme_nav_menu_link_attributes($atts, $item, $args)
{
    if (isset($args->theme_location) && $args->theme_location === 'primary') {
        $atts['class'] = 'nav-link';
        // Add active class if current item
        if ($item->current) {
            $atts['class'] .= ' active';
        }
    }
    return $atts;
}
add_filter('nav_menu_link_attributes', 'testtheme_nav_menu_link_attributes', 10, 3);
