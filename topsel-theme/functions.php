<?php
/* =====================================================
   THEME SETUP
===================================================== */
function toposel_theme_setup() {

    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');

    // WooCommerce Support
    add_theme_support('woocommerce');
    add_theme_support('wc-product-gallery-zoom');
    add_theme_support('wc-product-gallery-lightbox');
    add_theme_support('wc-product-gallery-slider');

}
add_action('after_setup_theme', 'toposel_theme_setup');


/* =====================================================
   ENQUEUE STYLES & SCRIPTS
===================================================== */
function toposel_enqueue_assets() {

    /* Google Font - Poppins */
    wp_enqueue_style(
        'toposel-google-fonts',
        'https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap',
        array(),
        null
    );

    /* Main Theme Styles */
    wp_enqueue_style(
        'toposel-style',
        get_stylesheet_uri(),
        array(),
        '1.0'
    );

    /* WooCommerce Styles (IMPORTANT FOR STAR RATINGS) */
    if ( class_exists( 'WooCommerce' ) ) {
        wp_enqueue_style( 'woocommerce-general' );
        wp_enqueue_style( 'woocommerce-layout' );
        wp_enqueue_style( 'woocommerce-smallscreen' );
    }

}
add_action('wp_enqueue_scripts', 'toposel_enqueue_assets');


/* =====================================================
   CUSTOM POST TYPE - BRANDS
===================================================== */
function create_brand_post_type() {

    register_post_type('brand', array(

        'labels' => array(
            'name'          => __('Brands'),
            'singular_name' => __('Brand'),
            'add_new'       => __('Add New Brand'),
            'add_new_item'  => __('Add New Brand'),
            'edit_item'     => __('Edit Brand'),
            'all_items'     => __('All Brands')
        ),

        'public'        => true,
        'has_archive'   => false,
        'menu_position' => 5,
        'menu_icon'     => 'dashicons-store',
        'supports'      => array('title', 'thumbnail'),
        'show_in_rest'  => true

    ));
}
add_action('init', 'create_brand_post_type');


/* =====================================================
   ENSURE WOO STAR RATING DISPLAYS PROPERLY
===================================================== */
function toposel_star_rating_fix() {
    echo '<style>
        .woocommerce .star-rating {
            font-family: WooCommerce !important;
            font-size: 16px;
            letter-spacing: 2px;
        }
    </style>';
}
add_action('wp_head', 'toposel_star_rating_fix');