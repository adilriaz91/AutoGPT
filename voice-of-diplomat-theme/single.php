<?php
/**
 * Template for displaying all single posts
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
                    <?php
                    while ( have_posts() ) :
                        the_post();
                        ?>
                        <article id="post-<?php the_ID(); ?>" <?php post_class(); ?> style="background-color: #ffffff; padding: 30px; border-radius: 6px; border: 1px solid #e2e8f0; margin-bottom: 30px;">
                            <header class="entry-header" style="margin-bottom: 25px;">
                                <div class="entry-categories" style="margin-bottom: 10px;">
                                    <?php the_category( ' ' ); ?>
                                </div>
                                <h1 class="entry-title" style="font-size: 32px; line-height: 1.2; margin-bottom: 15px; color: #1a365d;">
                                    <?php the_title(); ?>
                                </h1>
                                <div class="entry-meta" style="font-size: 13px; color: #718096; display: flex; gap: 15px; border-bottom: 1px solid #edf2f7; padding-bottom: 15px;">
                                    <span><i class="fa-regular fa-user"></i> By <?php the_author_posts_link(); ?></span>
                                    <span><i class="fa-regular fa-calendar-days"></i> <?php the_date(); ?></span>
                                    <span><i class="fa-regular fa-comment"></i> <?php comments_number(); ?></span>
                                </div>
                            </header>

                            <!-- Check if this is a Video format post -->
                            <?php if ( has_post_format( 'video' ) ) : ?>
                                <div class="entry-video" style="margin-bottom: 30px;">
                                    <?php
                                    $video_url = voice_of_diplomat_get_video_url();
                                    if ( ! empty( $video_url ) ) {
                                        echo '<div class="video-container">';
                                        echo voice_of_diplomat_render_video_embed( $video_url );
                                        echo '</div>';
                                    } elseif ( has_post_thumbnail() ) {
                                        echo '<div class="entry-thumbnail" style="margin-bottom: 20px; position: relative;">';
                                        the_post_thumbnail( 'voice-of-diplomat-magazine-large', array( 'style' => 'border-radius:6px; width:100%; height:auto;' ) );
                                        echo '</div>';
                                    }
                                    ?>
                                </div>
                            <?php else : ?>
                                <?php if ( has_post_thumbnail() ) : ?>
                                    <div class="entry-thumbnail" style="margin-bottom: 30px;">
                                        <?php the_post_thumbnail( 'voice-of-diplomat-magazine-large', array( 'style' => 'border-radius:6px; width:100%; height:auto;' ) ); ?>
                                    </div>
                                <?php endif; ?>
                            <?php endif; ?>

                            <div class="entry-content" style="font-size: 17px; line-height: 1.8; color: #2d3748;">
                                <?php
                                the_content();

                                wp_link_pages( array(
                                    'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'voice-of-diplomat' ),
                                    'after'  => '</div>',
                                ) );
                                ?>
                            </div>

                            <footer class="entry-footer" style="margin-top: 40px; padding-top: 20px; border-top: 1px solid #edf2f7; font-size: 14px; color: #718096;">
                                <div class="entry-tags" style="margin-bottom: 15px;">
                                    <?php the_tags( '<span class="tags-label"><i class="fa-solid fa-tags"></i> Tags:</span> ', ', ', '' ); ?>
                                </div>
                                <div class="share-post-box" style="background-color: #f7fafc; padding: 15px; border-radius: 4px; display: flex; justify-content: space-between; align-items: center;">
                                    <span style="font-weight: 700; color: #1a365d;">Share this analysis:</span>
                                    <div class="social-share-buttons" style="display: flex; gap: 10px;">
                                        <a href="https://www.facebook.com/sharer/sharer.php?u=<?php the_permalink(); ?>" target="_blank" style="background-color: #3b5998; color: #ffffff; padding: 6px 12px; border-radius: 3px; font-size: 12px;"><i class="fa-brands fa-facebook"></i> Facebook</a>
                                        <a href="https://twitter.com/intent/tweet?url=<?php the_permalink(); ?>&text=<?php the_title(); ?>" target="_blank" style="background-color: #1da1f2; color: #ffffff; padding: 6px 12px; border-radius: 3px; font-size: 12px;"><i class="fa-brands fa-x-twitter"></i> Twitter</a>
                                        <a href="https://www.linkedin.com/shareArticle?mini=true&url=<?php the_permalink(); ?>" target="_blank" style="background-color: #0077b5; color: #ffffff; padding: 6px 12px; border-radius: 3px; font-size: 12px;"><i class="fa-brands fa-linkedin-in"></i> LinkedIn</a>
                                    </div>
                                </div>
                            </footer>
                        </article>

                        <!-- Author Biography Section -->
                        <div class="author-bio-section" style="background-color: #ffffff; border: 1px solid #e2e8f0; padding: 25px; border-radius: 6px; display: flex; gap: 20px; margin-bottom: 40px; align-items: center;">
                            <div class="author-avatar">
                                <?php echo get_avatar( get_the_author_meta( 'ID' ), 80, '', '', array( 'style' => 'border-radius: 50%;' ) ); ?>
                            </div>
                            <div class="author-details">
                                <h4 style="margin: 0 0 5px; font-size: 18px; color: #1a365d;">Written by <?php the_author(); ?></h4>
                                <p style="margin: 0; font-size: 14px; color: #4a5568; line-height: 1.5;"><?php the_author_meta( 'description' ); ?></p>
                            </div>
                        </div>

                        <?php
                        // Navigation between post pages.
                        the_post_navigation( array(
                            'prev_text' => '<span class="nav-subtitle">' . esc_html__( 'Previous Editorial:', 'voice-of-diplomat' ) . '</span> <span class="nav-title">%title</span>',
                            'next_text' => '<span class="nav-subtitle">' . esc_html__( 'Next Analysis:', 'voice-of-diplomat' ) . '</span> <span class="nav-title">%title</span>',
                        ) );

                        // If comments are open or we have at least one comment, load up the comment template.
                        if ( comments_open() || get_comments_number() ) :
                            comments_template();
                        endif;

                    endwhile; // End of the loop.
                    ?>
                </div>

                <aside class="sidebar-area">
                    <?php
                    if ( has_post_format( 'video' ) && is_active_sidebar( 'video-sidebar' ) ) {
                        dynamic_sidebar( 'video-sidebar' );
                    } else {
                        get_sidebar();
                    }
                    ?>
                </aside>
            </div>

        </main>
    </div>
</div>

<?php
get_footer();
