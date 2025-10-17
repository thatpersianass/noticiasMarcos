<?php

if ( ! function_exists( 'noticias_setup' ) ) {
    function noticias_setup() {
        add_theme_support( 'title-tag' );

        add_theme_support( 'post-thumbnails' );

        add_theme_support( 'custom-logo', array(
            'height'      => 60,
            'width'       => 200,
            'flex-height' => true,
            'flex-width'  => true,
        ) );

        register_nav_menus( array(
            'primary'      => __( 'Menú Principal', 'noticiasMarcos' ),
            'footer_pages' => __( 'Footer - Páginas', 'noticiasMarcos' )
        ) );
    }
}
add_action( 'after_setup_theme', 'noticias_setup' );

function noticias_enqueue_styles() {
    wp_enqueue_style( 'noticias-style', get_stylesheet_uri(), array(), wp_get_theme()->get( 'Version' ) );
}
add_action( 'wp_enqueue_scripts', 'noticias_enqueue_styles' );

?>