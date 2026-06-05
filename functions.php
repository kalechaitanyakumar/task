<?php

/**
 * Lawfice Theme Setup
 */
function lawfice_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo');

    register_nav_menus(array(
        'primary' => __('Primary Menu', 'lawfice')
    ));
}
add_action('after_setup_theme', 'lawfice_setup');


/**
 * Enqueue Assets (CSS & JS)
 */
function lawfice_assets() {
    // Get theme version for cache busting
    $theme_version = wp_get_theme()->get('Version');

    // Stylesheets
    wp_enqueue_style('bootstrap', get_template_directory_uri() . '/assets/css/bootstrap.min.css', array(), $theme_version);
    wp_enqueue_style('animate', get_template_directory_uri() . '/assets/lib/animate/animate.min.css', array(), $theme_version);
    wp_enqueue_style('owl-carousel-css', get_template_directory_uri() . '/assets/lib/owlcarousel/assets/owl.carousel.min.css', array(), $theme_version);
    wp_enqueue_style('lawfice-style', get_template_directory_uri() . '/assets/css/style.css', array(), $theme_version);

    // Scripts
    wp_enqueue_script('jquery'); // Core jQuery

    wp_enqueue_script('wow', get_template_directory_uri() . '/assets/lib/wow/wow.min.js', array('jquery'), $theme_version, true);
    wp_enqueue_script('easing', get_template_directory_uri() . '/assets/lib/easing/easing.min.js', array('jquery'), $theme_version, true);
    wp_enqueue_script('waypoints', get_template_directory_uri() . '/assets/lib/waypoints/waypoints.min.js', array('jquery'), $theme_version, true);
    
    // Changed handle to 'owl-carousel-js' to avoid conflict with the CSS handle
    wp_enqueue_script('owl-carousel-js', get_template_directory_uri() . '/assets/lib/owlcarousel/owl.carousel.min.js', array('jquery'), $theme_version, true);
    wp_enqueue_script('main-js', get_template_directory_uri() . '/assets/js/main.js', array('jquery'), $theme_version, true);
}
add_action('wp_enqueue_scripts', 'lawfice_assets');


/**
 * Customizer Registrations
 */
function lawfice_customize_register($wp_customize) {

    // Create Section (Added translation capability)
    $wp_customize->add_section('lawfice_topbar', array(
        'title'    => __('Top Bar Settings', 'lawfice'),
        'priority' => 30,
    ));

    // Address
    $wp_customize->add_setting('lawfice_address', array(
        'default'           => '',
        'sanitize_callback' => 'sanitize_text_field', // Best practice: sanitize your data!
    ));

    $wp_customize->add_control('lawfice_address', array(
        'label'   => __('Address', 'lawfice'),
        'section' => 'lawfice_topbar',
        'type'    => 'text'
    ));

    // Phone
    $wp_customize->add_setting('lawfice_phone', array(
        'default'           => '',
        'sanitize_callback' => 'sanitize_text_field',
    ));

    $wp_customize->add_control('lawfice_phone', array(
        'label'   => __('Phone Number', 'lawfice'),
        'section' => 'lawfice_topbar',
        'type'    => 'text'
    ));
}
add_action('customize_register', 'lawfice_customize_register');


/**
 * Register Custom Post Type (Practice Area)
 */
function lawfice_practice_area_cpt() {

    $labels = array(
        'name'               => __('Practice Areas', 'lawfice'),
        'singular_name'      => __('Practice Area', 'lawfice'),
        'add_new'            => __('Add New', 'lawfice'),
        'add_new_item'       => __('Add New Practice Area', 'lawfice'),
        'edit_item'          => __('Edit Practice Area', 'lawfice'),
        'all_items'          => __('All Practice Areas', 'lawfice'),
        'search_items'       => __('Search Practice Areas', 'lawfice'),
    );

    register_post_type('practice_area', array(
        'labels'       => $labels,
        'public'       => true,
        'show_in_rest' => true, // Enables Gutenberg for this CPT
        'menu_icon'    => 'dashicons-awards', // Gives it a nice legal/award icon in the sidebar
        'supports'     => array('title', 'editor', 'thumbnail'),
    ));
}
add_action('init', 'lawfice_practice_area_cpt');


/**
 * Register Gutenberg Blocks
 */
function lawfice_register_blocks() {
    // Note: Ensure that block.json exists in each of these folders!
    $blocks = array(
        'practice-area',
        'consultation-form',
        'about-us',
        'hero-slider',
        'blog-grid'
    );

    foreach ($blocks as $block) {
        register_block_type(get_template_directory() . '/blocks/' . $block);
    }
}
add_action('init', 'lawfice_register_blocks');

 