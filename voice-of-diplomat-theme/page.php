<?php
/**
 * The template for displaying all pages
 *
 * This is the template that displays all pages by default.
 * If the page has Elementor content, Elementor overrides this template.
 *
 * @package voice-of-diplomat
 */

get_header();
?>

<div class="site-content">
    <div class="site-container">
        <main id="primary" class="site-main">

            <?php
            // If page is constructed using Elementor, render without container margins for complete canvas building
            $is_elementor = false;
            if ( function_exists( 'elementor_theme_do_location' ) || ( class_exists( 'Elementor\Plugin' ) && Elementor\Plugin::$instance->db->is_built_with_elementor( get_the_ID() ) ) ) {
                $is_elementor = true;
            }

            if ( $is_elementor ) :
                // Render pure content for Elementor Canvas or Full Width layout
                while ( have_posts() ) :
                    the_post();
                    the_content();
                endwhile;
            else :
                ?>
                <div class="main-layout">
                    <div class="content-area">
                        <?php
                        while ( have_posts() ) :
                            the_post();
                            ?>
                            <article id="post-<?php the_ID(); ?>" <?php post_class(); ?> style="background-color: #ffffff; padding: 40px; border-radius: 6px; border: 1px solid #e2e8f0;">
                                <header class="entry-header" style="margin-bottom: 25px; border-bottom: 1px solid #edf2f7; padding-bottom: 15px;">
                                    <h1 class="entry-title" style="font-size: 36px; color: #1a365d; margin: 0;"><?php the_title(); ?></h1>
                                </header>

                                <?php if ( has_post_thumbnail() ) : ?>
                                    <div class="entry-thumbnail" style="margin-bottom: 30px;">
                                        <?php the_post_thumbnail( 'voice-of-diplomat-magazine-large', array( 'style' => 'border-radius: 6px; width: 100%; height: auto;' ) ); ?>
                                    </div>
                                <?php endif; ?>

                                <div class="entry-content" style="font-size: 16px; line-height: 1.8; color: #2d3748;">
                                    <?php
                                    the_content();

                                    wp_link_pages( array(
                                        'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'voice-of-diplomat' ),
                                        'after'  => '</div>',
                                    ) );
                                    ?>
                                </div>
                            </article>
                            <?php
                        endwhile;
                        ?>
                    </div>

                    <aside class="sidebar-area">
                        <?php get_sidebar(); ?>
                    </aside>
                </div>
            <?php endif; ?>

        </main>
    </div>
</div>

<?php
get_footer();
