<?php
/**
 * The template for displaying the footer
 *
 * @package voice-of-diplomat
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>

    <footer id="colophon" class="site-footer">
        <div class="site-container">
            <!-- Three Column Footer Area -->
            <div class="footer-widgets">
                <?php if ( is_active_sidebar( 'footer-1' ) ) : ?>
                    <?php dynamic_sidebar( 'footer-1' ); ?>
                <?php else : ?>
                    <div class="footer-widget">
                        <h3 class="widget-title">About Voice of Diplomat</h3>
                        <p>Voice of Diplomat is a premier global affairs magazine delivering cutting-edge insights, policy analysis, and expert perspectives on world politics, diplomatic statecraft, and international trade.</p>
                        <div class="footer-social-links" style="display: flex; gap: 15px; margin-top: 15px; font-size: 18px;">
                            <a href="#" style="color: #cbd5e0;"><i class="fa-brands fa-facebook-f"></i></a>
                            <a href="#" style="color: #cbd5e0;"><i class="fa-brands fa-x-twitter"></i></a>
                            <a href="#" style="color: #cbd5e0;"><i class="fa-brands fa-linkedin-in"></i></a>
                            <a href="#" style="color: #cbd5e0;"><i class="fa-brands fa-youtube"></i></a>
                        </div>
                    </div>
                <?php endif; ?>

                <?php if ( is_active_sidebar( 'footer-2' ) ) : ?>
                    <?php dynamic_sidebar( 'footer-2' ); ?>
                <?php else : ?>
                    <div class="footer-widget">
                        <h3 class="widget-title">Recent Features</h3>
                        <ul>
                            <?php
                            $recent_posts = new WP_Query( array(
                                'posts_per_page' => 4,
                                'post_status'    => 'publish',
                            ) );
                            if ( $recent_posts->have_posts() ) :
                                while ( $recent_posts->have_posts() ) : $recent_posts->the_post();
                                    ?>
                                    <li><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></li>
                                    <?php
                                endwhile;
                                wp_reset_postdata();
                            endif;
                            ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <?php if ( is_active_sidebar( 'footer-3' ) ) : ?>
                    <?php dynamic_sidebar( 'footer-3' ); ?>
                <?php else : ?>
                    <div class="footer-widget">
                        <h3 class="widget-title">Diplomatic Video Hub</h3>
                        <p>Watch standard and high-production video reports on modern statecraft and strategic international summits.</p>
                        <a href="<?php echo esc_url( home_url('/videos') ); ?>" class="read-more-btn" style="padding: 8px 16px; font-size: 12px; background-color: #c53030; color: #ffffff;"><i class="fa-solid fa-play-circle"></i> Browse Videos</a>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Bottom Footer bar -->
            <div class="bottom-footer">
                <div class="footer-copyright">
                    &copy; <?php echo date('Y'); ?> <a href="<?php echo esc_url( home_url('/') ); ?>" style="color: #ffffff; font-weight: 700;">Voice of Diplomat</a>. All Rights Reserved.
                </div>
                <div class="footer-menu-links">
                    <?php
                    wp_nav_menu( array(
                        'theme_location' => 'footer-menu',
                        'container'      => false,
                        'depth'          => 1,
                        'fallback_cb'    => false,
                        'menu_class'     => 'footer-links-list',
                    ) );
                    ?>
                    <style>
                        .footer-links-list {
                            list-style: none;
                            margin: 0;
                            padding: 0;
                            display: flex;
                            gap: 15px;
                        }
                        .footer-links-list a {
                            color: #cbd5e0;
                        }
                        .footer-links-list a:hover {
                            color: #ffffff;
                        }
                    </style>
                </div>
            </div>
        </div>
    </footer>
</div><!-- #page -->

<?php wp_footer(); ?>
</body>
</html>
