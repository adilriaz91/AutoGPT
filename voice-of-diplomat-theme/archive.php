<?php
/**
 * The template for displaying archive pages
 *
 * @package voice-of-diplomat
 */

get_header();
?>

<div class="site-content">
    <div class="site-container">
        <main id="primary" class="site-main">

            <div class="main-layout">
                <div class="content-area">
                    <header class="archive-header" style="background-color: #ffffff; border-left: 5px solid #c53030; padding: 20px 25px; border-radius: 4px; border: 1px solid #e2e8f0; border-left-width: 5px; margin-bottom: 30px;">
                        <?php
                        the_archive_title( '<h1 class="archive-title" style="font-size: 26px; color: #1a365d; margin: 0 0 5px;">', '</h1>' );
                        the_archive_description( '<div class="archive-description" style="font-size: 14px; color: #4a5568;">', '</div>' );
                        ?>
                    </header>

                    <?php if ( have_posts() ) : ?>
                        <div class="archive-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 25px; margin-bottom: 40px;">
                            <?php
                            while ( have_posts() ) :
                                the_post();
                                ?>
                                <article id="post-<?php the_ID(); ?>" <?php post_class( 'post-card' ); ?> style="margin-bottom: 0;">
                                    <?php if ( has_post_thumbnail() ) : ?>
                                        <div class="post-thumbnail" style="position: relative;">
                                            <a href="<?php the_permalink(); ?>">
                                                <?php the_post_thumbnail( 'voice-of-diplomat-magazine-medium' ); ?>
                                            </a>
                                            <?php if ( has_post_format( 'video' ) ) : ?>
                                                <span class="video-badge"><i class="fa-solid fa-circle-play"></i> Video</span>
                                            <?php endif; ?>
                                        </div>
                                    <?php endif; ?>

                                    <div class="post-body" style="padding: 20px;">
                                        <span class="post-category" style="font-size: 10px; color: #c53030;">
                                            <?php the_category( ', ' ); ?>
                                        </span>
                                        <h3 class="post-title" style="font-size: 18px; margin: 10px 0;">
                                            <a href="<?php the_permalink(); ?>" style="color: #1a365d;"><?php the_title(); ?></a>
                                        </h3>
                                        <div class="post-meta" style="font-size: 11px; margin-bottom: 10px;">
                                            <span><i class="fa-regular fa-clock"></i> <?php the_time( get_option( 'date_format' ) ); ?></span>
                                        </div>
                                        <div class="post-excerpt" style="font-size: 13px; line-height: 1.5; color: #4a5568;">
                                            <?php the_excerpt(); ?>
                                        </div>
                                    </div>
                                </article>
                                <?php
                            endwhile;
                            ?>
                        </div>

                        <?php
                        the_posts_navigation( array(
                            'prev_text' => '<i class="fa-solid fa-chevron-left"></i> ' . esc_html__( 'Older editorial posts', 'voice-of-diplomat' ),
                            'next_text' => esc_html__( 'Newer editorial posts', 'voice-of-diplomat' ) . ' <i class="fa-solid fa-chevron-right"></i>',
                        ) );

                    else :
                        ?>
                        <p><?php esc_html_e( 'No analysis or articles found in this archive.', 'voice-of-diplomat' ); ?></p>
                        <?php
                    endif;
                    ?>
                </div>

                <aside class="sidebar-area">
                    <?php get_sidebar(); ?>
                </aside>
            </div>

        </main>
    </div>
</div>

<?php
get_footer();
