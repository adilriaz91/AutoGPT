<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="profile" href="https://gmpg.org/xfn/11">
    <?php wp_head(); ?>
    <style>
        /* Embedded styling elements for essential custom components */
        .mobile-menu-toggle {
            display: none;
            background: none;
            border: none;
            font-size: 24px;
            color: #2d3748;
            cursor: pointer;
            padding: 10px;
        }

        .main-navigation ul.toggled-on {
            display: block !important;
        }

        .sub-menu.show {
            display: block !important;
        }

        @media (max-width: 768px) {
            .mobile-menu-toggle {
                display: block;
            }
            .main-navigation ul {
                display: none;
                flex-direction: column;
                width: 100%;
                background-color: #ffffff;
            }
            .main-navigation li {
                width: 100%;
            }
            .main-navigation ul ul {
                position: relative;
                box-shadow: none;
                padding-left: 20px;
            }
        }

        /* Video badge indicator */
        .video-badge {
            position: absolute;
            top: 15px;
            left: 15px;
            background-color: #c53030;
            color: #ffffff;
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            padding: 4px 8px;
            border-radius: 3px;
            letter-spacing: 1px;
            display: flex;
            align-items: center;
            gap: 5px;
            z-index: 10;
        }
    </style>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<div id="page" class="site">
    <!-- Header -->
    <header id="masthead" class="site-header">
        <!-- Top Bar -->
        <div class="top-bar">
            <div class="site-container">
                <div class="top-bar-date">
                    <i class="fa-regular fa-calendar-days"></i> <?php echo date_i18n( get_option( 'date_format' ) ); ?>
                </div>
                <div class="top-bar-menu">
                    <?php
                    wp_nav_menu( array(
                        'theme_location' => 'top-bar-menu',
                        'container'      => false,
                        'depth'          => 1,
                        'fallback_cb'    => false,
                    ) );
                    ?>
                </div>
            </div>
        </div>

        <!-- Main Banner Header -->
        <div class="main-header">
            <div class="site-container">
                <div class="site-branding">
                    <?php if ( has_custom_logo() ) : ?>
                        <div class="site-logo"><?php the_custom_logo(); ?></div>
                    <?php else : ?>
                        <h1 class="site-title">
                            <a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
                                VOICE OF <span>DIPLOMAT</span>
                            </a>
                        </h1>
                        <p class="site-description"><?php bloginfo( 'description' ); ?></p>
                    <?php endif; ?>
                </div>

                <!-- Modern Magazine Header Ad Space -->
                <div class="header-ads" style="max-width: 728px; width: 100%; height: 90px; background-color: rgba(255,255,255,0.05); border: 1px dashed rgba(255,255,255,0.2); display: flex; align-items: center; justify-content: center; font-size: 12px; color: rgba(255,255,255,0.4); border-radius: 4px;">
                    <span><i class="fa-solid fa-rectangle-ad"></i> Advertisement Space - 728x90 Banner</span>
                </div>
            </div>
        </div>

        <!-- Main Navigation Bar -->
        <div class="nav-container">
            <div class="site-container">
                <nav id="site-navigation" class="main-navigation">
                    <button class="mobile-menu-toggle" aria-controls="primary-menu" aria-expanded="false">
                        <i class="fa-solid fa-bars"></i>
                    </button>
                    <?php voice_of_diplomat_primary_navigation(); ?>

                    <div class="header-search-btn" style="padding: 15px; cursor: pointer; color: #2d3748;">
                        <i class="fa-solid fa-magnifying-glass"></i>
                    </div>
                </nav>
            </div>
        </div>
    </header>

    <!-- News Ticker for Breaking News / Videos -->
    <div class="news-ticker-bar">
        <div class="site-container">
            <span class="ticker-label"><i class="fa-solid fa-bolt"></i> Breaking</span>
            <div class="ticker-content">
                <?php
                $ticker_query = new WP_Query( array(
                    'posts_per_page' => 5,
                    'post_status'    => 'publish',
                ) );

                if ( $ticker_query->have_posts() ) :
                    while ( $ticker_query->have_posts() ) : $ticker_query->the_post();
                        ?>
                        <a href="<?php the_permalink(); ?>" style="margin-right: 40px; color: #4a5568; font-weight: 500;">
                            <span style="color: #c53030; font-weight: 700; margin-right: 5px;">•</span> <?php the_title(); ?>
                        </a>
                        <?php
                    endwhile;
                    wp_reset_postdata();
                else :
                    echo '<span style="color: #4a5568;">Voice of Diplomat: Elevating conversations on global foreign policy, statecraft, and international affairs.</span>';
                endif;
                ?>
            </div>
        </div>
    </div>
