<?php
/**
 * Main index file (Fallback Homepage/Post Listing Template)
 *
 * @package voice-of-diplomat
 */

get_header();
?>

<div class="site-content">
    <div class="site-container">

        <!-- Elementor Dynamic / Native Landing Container -->
        <main id="primary" class="site-main">

            <div class="main-layout">
                <!-- Content Area -->
                <div class="content-area">
                    <div class="section-title" style="margin-bottom: 25px; border-bottom: 3px solid #1a365d; padding-bottom: 8px;">
                        <h2 style="margin: 0; font-size: 24px; text-transform: uppercase; letter-spacing: -0.5px;"><i class="fa-solid fa-newspaper"></i> Latest Publications</h2>
                    </div>

                    <?php if ( have_posts() ) : ?>
                        <?php
                        /* Start the Loop */
                        while ( have_posts() ) :
                            the_post();

                            /* Check if post is a video post to render special cards */
                            if ( has_post_format( 'video' ) ) :
                                get_template_part( 'template-parts/content', 'video' );
                            else :
                                ?>
                                <article id="post-<?php the_ID(); ?>" <?php post_class( 'post-card' ); ?>>
                                    <?php if ( has_post_thumbnail() ) : ?>
                                        <div class="post-thumbnail">
                                            <a href="<?php the_permalink(); ?>">
                                                <?php the_post_thumbnail( 'voice-of-diplomat-magazine-large' ); ?>
                                            </a>
                                        </div>
                                    <?php endif; ?>

                                    <div class="post-body">
                                        <span class="post-category">
                                            <?php the_category( ', ' ); ?>
                                        </span>
                                        <h2 class="post-title">
                                            <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                        </h2>
                                        <div class="post-meta">
                                            <span><i class="fa-regular fa-user"></i> <?php the_author(); ?></span>
                                            <span><i class="fa-regular fa-clock"></i> <?php the_time( get_option( 'date_format' ) ); ?></span>
                                            <span><i class="fa-regular fa-comment"></i> <?php comments_number( '0', '1', '%' ); ?></span>
                                        </div>
                                        <div class="post-excerpt">
                                            <?php the_excerpt(); ?>
                                        </div>
                                        <a href="<?php the_permalink(); ?>" class="read-more-btn">
                                            Read Full Article <i class="fa-solid fa-angle-right"></i>
                                        </a>
                                    </div>
                                </article>
                                <?php
                            endif;

                        endwhile;

                        the_posts_navigation( array(
                            'prev_text' => '<i class="fa-solid fa-chevron-left"></i> ' . esc_html__( 'Older posts', 'voice-of-diplomat' ),
                            'next_text' => esc_html__( 'Newer posts', 'voice-of-diplomat' ) . ' <i class="fa-solid fa-chevron-right"></i>',
                        ) );

                    else :
                        ?>
                        <p><?php esc_html_e( 'No publications found in this section.', 'voice-of-diplomat' ); ?></p>
                        <?php
                    endif;
                    ?>
                </div>

                <!-- Sidebar Area -->
                <aside class="sidebar-area">
                    <?php get_sidebar(); ?>
                </aside>
            </div><!-- .main-layout -->

        </main>
    </div>
</div>

<?php
get_footer();
