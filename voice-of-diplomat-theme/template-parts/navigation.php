<?php
/**
 * Navigation templates and tags for Voice of Diplomat theme.
 *
 * @package voice-of-diplomat
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

if ( ! function_exists( 'voice_of_diplomat_primary_navigation' ) ) :
    /**
     * Renders primary navigation menu.
     */
    function voice_of_diplomat_primary_navigation() {
        wp_nav_menu( array(
            'theme_location' => 'primary-menu',
            'menu_id'        => 'primary-menu-list',
            'container'      => false,
            'fallback_cb'    => 'voice_of_diplomat_default_primary_menu',
            'depth'          => 3,
        ) );
    }
endif;

if ( ! function_exists( 'voice_of_diplomat_default_primary_menu' ) ) :
    /**
     * Fallback menu when primary menu is not assigned.
     */
    function voice_of_diplomat_default_primary_menu() {
        echo '<ul id="primary-menu-list" class="menu">';
        echo '<li class="menu-item current-menu-item"><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Home', 'voice-of-diplomat' ) . '</a></li>';

        $categories = get_categories( array( 'number' => 5 ) );
        foreach ( $categories as $category ) {
            echo '<li class="menu-item"><a href="' . esc_url( get_category_link( $category->term_id ) ) . '">' . esc_html( $category->name ) . '</a></li>';
        }

        echo '<li class="menu-item"><a href="' . esc_url( home_url( '/videos' ) ) . '">' . esc_html__( 'Videos', 'voice-of-diplomat' ) . '</a></li>';
        echo '</ul>';
    }
endif;
