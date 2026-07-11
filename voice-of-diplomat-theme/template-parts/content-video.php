<?php
/**
 * Video post-format content card for loop pages and grids.
 *
 * @package voice-of-diplomat
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$video_url = voice_of_diplomat_get_video_url();
?>

<article id="post-<?php the_ID(); ?>" <?php post_class( 'post-card video-card' ); ?> style="background-color: #0f1d3a; border-color: #2d3748; color: #ffffff;">
    <div class="video-thumbnail-wrapper">
        <?php if ( ! empty( $video_url ) ) : ?>
            <div class="video-container" style="margin-bottom: 0; border-radius: 6px 6px 0 0;">
                <?php echo voice_of_diplomat_render_video_embed( $video_url ); ?>
            </div>
        <?php else : ?>
            <?php if ( has_post_thumbnail() ) : ?>
                <div style="position: relative;">
                    <?php the_post_thumbnail( 'voice-of-diplomat-magazine-large', array( 'style' => 'width: 100%; height: auto; display: block;' ) ); ?>
                    <div class="video-play-overlay">
                        <i class="fa-solid fa-play"></i>
                    </div>
                </div>
            <?php else : ?>
                <div style="width: 100%; height: 240px; background-color: #1a365d; display: flex; align-items: center; justify-content: center;">
                    <div class="video-play-overlay">
                        <i class="fa-solid fa-play"></i>
                    </div>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>

    <div class="post-body" style="padding: 20px;">
        <span class="post-category" style="color: #ff3333; font-weight: 700; font-size: 11px; text-transform: uppercase; letter-spacing: 1px;">
            <i class="fa-solid fa-circle-play"></i> Diplomatic Broadcast / Video Feature
        </span>

        <h2 class="post-title" style="margin-top: 10px; margin-bottom: 12px; font-size: 22px;">
            <a href="<?php the_permalink(); ?>" style="color: #ffffff;"><?php the_title(); ?></a>
        </h2>

        <div class="post-meta" style="color: #a0aec0; font-size: 12px; margin-bottom: 15px;">
            <span><i class="fa-regular fa-clock"></i> <?php the_time( get_option( 'date_format' ) ); ?></span>
            <span><i class="fa-regular fa-user"></i> <?php the_author(); ?></span>
        </div>

        <div class="post-excerpt" style="color: #cbd5e0; font-size: 14px; margin-bottom: 20px;">
            <?php the_excerpt(); ?>
        </div>

        <a href="<?php the_permalink(); ?>" class="read-more-btn" style="background-color: #c53030;">
            Watch & Analyze <i class="fa-solid fa-play-circle" style="margin-left: 5px;"></i>
        </a>
    </div>
</article>
