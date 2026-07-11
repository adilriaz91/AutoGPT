<?php
/**
 * Voice of Diplomat Theme Functions and Definitions
 *
 * @package voice-of-diplomat
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

/**
 * Set the content width based on the theme's design and stylesheet.
 */
if ( ! isset( $content_width ) ) {
    $content_width = 800; /* pixels */
}

if ( ! function_exists( 'voice_of_diplomat_setup' ) ) :
    /**
     * Sets up theme defaults and registers support for various WordPress features.
     */
    function voice_of_diplomat_setup() {
        // Make theme available for translation.
        load_theme_textdomain( 'voice-of-diplomat', get_template_directory() . '/languages' );

        // Add default posts and comments RSS feed links to head.
        add_theme_support( 'automatic-feed-links' );

        // Let WordPress manage the document title.
        add_theme_support( 'title-tag' );

        // Enable support for Post Thumbnails on posts and pages.
        add_theme_support( 'post-thumbnails' );
        set_post_thumbnail_size( 800, 500, true );
        add_image_size( 'voice-of-diplomat-magazine-large', 800, 480, true );
        add_image_size( 'voice-of-diplomat-magazine-medium', 400, 250, true );
        add_image_size( 'voice-of-diplomat-video-thumb', 640, 360, true );

        // Register navigation menus.
        register_nav_menus( array(
            'primary-menu'   => esc_html__( 'Primary Menu', 'voice-of-diplomat' ),
            'top-bar-menu'   => esc_html__( 'Top Bar Menu', 'voice-of-diplomat' ),
            'footer-menu'    => esc_html__( 'Footer Menu', 'voice-of-diplomat' ),
        ) );

        // Switch default core markup for search form, comment form, and comments to output valid HTML5.
        add_theme_support( 'html5', array(
            'search-form',
            'comment-form',
            'comment-list',
            'gallery',
            'caption',
            'style',
            'script',
        ) );

        // Enable support for Post Formats.
        add_theme_support( 'post-formats', array(
            'video',
            'gallery',
            'audio',
            'quote',
            'link',
        ) );

        // Add theme support for selective refresh for widgets.
        add_theme_support( 'customize-selective-refresh-widgets' );

        // Support for Elementor page builder full width layouts.
        add_theme_support( 'elementor-full-width' );
    }
endif;
add_action( 'after_setup_theme', 'voice_of_diplomat_setup' );

/**
 * Register widget area.
 */
function voice_of_diplomat_widgets_init() {
    register_sidebar( array(
        'name'          => esc_html__( 'Main Sidebar', 'voice-of-diplomat' ),
        'id'            => 'main-sidebar',
        'description'   => esc_html__( 'Appears on standard pages and post pages.', 'voice-of-diplomat' ),
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ) );

    register_sidebar( array(
        'name'          => esc_html__( 'Video Sidebar', 'voice-of-diplomat' ),
        'id'            => 'video-sidebar',
        'description'   => esc_html__( 'Appears specifically on video post templates.', 'voice-of-diplomat' ),
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ) );

    register_sidebar( array(
        'name'          => esc_html__( 'Footer Column 1', 'voice-of-diplomat' ),
        'id'            => 'footer-1',
        'description'   => esc_html__( 'Footer Column 1 widget area.', 'voice-of-diplomat' ),
        'before_widget' => '<div id="%1$s" class="footer-widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ) );

    register_sidebar( array(
        'name'          => esc_html__( 'Footer Column 2', 'voice-of-diplomat' ),
        'id'            => 'footer-2',
        'description'   => esc_html__( 'Footer Column 2 widget area.', 'voice-of-diplomat' ),
        'before_widget' => '<div id="%1$s" class="footer-widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ) );

    register_sidebar( array(
        'name'          => esc_html__( 'Footer Column 3', 'voice-of-diplomat' ),
        'id'            => 'footer-3',
        'description'   => esc_html__( 'Footer Column 3 widget area.', 'voice-of-diplomat' ),
        'before_widget' => '<div id="%1$s" class="footer-widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ) );
}
add_action( 'widgets_init', 'voice_of_diplomat_widgets_init' );

/**
 * Enqueue scripts and styles.
 */
function voice_of_diplomat_scripts() {
    // Theme stylesheet.
    wp_enqueue_style( 'voice-of-diplomat-style', get_stylesheet_uri(), array(), '1.0.0' );

    // Bootstrap Icons for styling.
    wp_enqueue_style( 'bootstrap-icons', 'https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css', array(), '1.11.3' );

    // Enqueue FontAwesome for comprehensive icon options.
    wp_enqueue_style( 'font-awesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css', array(), '6.5.1' );

    // Responsive navigation helper.
    wp_enqueue_script( 'voice-of-diplomat-navigation', get_template_directory_uri() . '/js/navigation.js', array(), '1.0.0', true );

    if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
        wp_enqueue_script( 'comment-reply' );
    }
}
add_action( 'wp_enqueue_scripts', 'voice_of_diplomat_scripts' );

/**
 * Helper function to extract Video URLs (YouTube, Vimeo, etc.) from content or custom fields.
 */
function voice_of_diplomat_get_video_url( $post_id = null ) {
    if ( ! $post_id ) {
        $post_id = get_the_ID();
    }

    // Check for a custom field first (e.g. 'video_url' or 'embed_url').
    $custom_video_url = get_post_meta( $post_id, 'video_url', true );
    if ( ! empty( $custom_video_url ) ) {
        return esc_url( $custom_video_url );
    }

    // Alternatively, scan the content for embed blocks or iframe tags.
    $post = get_post( $post_id );
    if ( $post ) {
        // Try parsing video URL from content.
        if ( preg_match( '/(?:https?:\/\/)?(?:www\.)?(?:youtube\.com\/watch\?v=|youtu\.be\/|vimeo\.com\/)(\w+)/i', $post->post_content, $matches ) ) {
            return esc_url( $matches[0] );
        }
    }

    return '';
}

/**
 * Render Video Embed HTML from URL.
 */
function voice_of_diplomat_render_video_embed( $video_url ) {
    if ( empty( $video_url ) ) {
        return '';
    }

    // YouTube Parser.
    if ( preg_match( '/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/ ]{11})/i', $video_url, $matches ) ) {
        $youtube_id = $matches[1];
        return '<iframe src="https://www.youtube.com/embed/' . esc_attr( $youtube_id ) . '" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>';
    }

    // Vimeo Parser.
    if ( preg_match( '/vimeo\.com\/(?:channels\/(?:\w+\/)?|groups\/([^\/]*)\/videos\/|album\/(\d+)\/video\/|)(\d+)(?:$|\/|\?)/i', $video_url, $matches ) ) {
        $vimeo_id = $matches[3];
        return '<iframe src="https://player.vimeo.com/video/' . esc_attr( $vimeo_id ) . '" frameborder="0" allow="autoplay; fullscreen; picture-in-picture" allowfullscreen></iframe>';
    }

    // Fallback: Use standard WordPress embed.
    return wp_oembed_get( $video_url );
}

/**
 * Filter the excerpt length to match high-standard news publications.
 */
function voice_of_diplomat_excerpt_length( $length ) {
    return is_front_page() ? 20 : 35;
}
add_filter( 'excerpt_length', 'voice_of_diplomat_excerpt_length', 999 );

/**
 * Custom template tags for this theme.
 */
require get_template_directory() . '/template-parts/navigation.php';
