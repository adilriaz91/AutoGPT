<?php
/**
 * Sidebar fallback template containing the main widget area
 *
 * @package voice-of-diplomat
 */

if ( ! is_active_sidebar( 'main-sidebar' ) ) {
    ?>
    <div class="sidebar-wrapper">
        <!-- Default Editorial Board Column Widget -->
        <section class="widget widget-editorial-board">
            <h3 class="widget-title">Editorial Board</h3>
            <p style="font-size: 14px; color: #4a5568;">Exclusive, rigorous perspectives and strategic insights curated for policy-makers, intelligence professionals, diplomats, and international business leaders.</p>
        </section>

        <!-- Default Popular Categories Widget -->
        <section class="widget widget-categories">
            <h3 class="widget-title">Strategic Verticals</h3>
            <ul>
                <?php
                $categories = get_categories( array(
                    'orderby' => 'count',
                    'order'   => 'DESC',
                    'number'  => 6,
                ) );

                if ( ! empty( $categories ) ) :
                    foreach ( $categories as $category ) {
                        echo '<li><a href="' . esc_url( get_category_link( $category->term_id ) ) . '">' . esc_html( $category->name ) . ' <span style="float: right; color: #a0aec0; font-size: 12px;">(' . $category->count . ')</span></a></li>';
                    }
                else :
                    echo '<li><a href="#">Geopolitics</a></li>';
                    echo '<li><a href="#">Diplomatic Relations</a></li>';
                    echo '<li><a href="#">Global Trade & Economics</a></li>';
                    echo '<li><a href="#">Defense & Security</a></li>';
                    echo '<li><a href="#">Foreign Policy</a></li>';
                endif;
                ?>
            </ul>
        </section>

        <!-- Dynamic Diplomatic Videos Preview Widget -->
        <section class="widget widget-videos-preview" style="background-color: #0f1d3a; padding: 20px; border-radius: 4px; color: #ffffff; border: none;">
            <h3 class="widget-title" style="color: #ffffff; border-bottom-color: #2d3748;">Strategic Videos</h3>
            <?php
            $video_query = new WP_Query( array(
                'posts_per_page' => 2,
                'post_status'    => 'publish',
                'tax_query'      => array(
                    array(
                        'taxonomy' => 'post_format',
                        'field'    => 'slug',
                        'terms'    => array( 'post-format-video' ),
                    )
                )
            ) );

            if ( $video_query->have_posts() ) :
                while ( $video_query->have_posts() ) : $video_query->the_post();
                    ?>
                    <div style="margin-bottom: 15px;">
                        <a href="<?php the_permalink(); ?>" style="color: #ffffff; font-weight: 600; font-size: 13px;">
                            <div style="position: relative; margin-bottom: 5px;">
                                <?php if ( has_post_thumbnail() ) : ?>
                                    <?php the_post_thumbnail( 'voice-of-diplomat-video-thumb', array( 'style' => 'width: 100%; height: auto; border-radius: 3px; border: 1px solid #2d3748;' ) ); ?>
                                <?php else : ?>
                                    <div style="width: 100%; height: 90px; background-color: #1a365d; display: flex; align-items: center; justify-content: center; border-radius: 3px;"><i class="fa-solid fa-play" style="font-size: 20px; color: #c53030;"></i></div>
                                <?php endif; ?>
                                <span style="position: absolute; bottom: 5px; right: 5px; background: rgba(0,0,0,0.8); color: #fff; padding: 2px 5px; font-size: 10px; border-radius: 2px;"><i class="fa-solid fa-video"></i></span>
                            </div>
                            <?php the_title(); ?>
                        </a>
                    </div>
                    <?php
                endwhile;
                wp_reset_postdata();
            else :
                ?>
                <p style="font-size: 13px; color: #cbd5e0;">No videos currently featured. Set standard posts format to 'Video' and add a URL to display them here.</p>
                <?php
            endif;
            ?>
        </section>
    </div>
    <?php
    return;
}

// Render actual active sidebar
?>
<div class="sidebar-wrapper">
    <?php dynamic_sidebar( 'main-sidebar' ); ?>
</div>
