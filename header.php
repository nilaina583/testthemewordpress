<!doctype html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
    <div id="page" class="site d-flex flex-column min-vh-100">
        <header id="masthead" class="site-header sticky-top bg-white border-bottom py-2">
            <nav class="navbar navbar-expand-lg navbar-light">
                <div class="container">
                    <!-- LOGO -->
                    <div class="site-branding me-4">
                        <?php
                        if (has_custom_logo()):
                            the_custom_logo();
                        else:
                            ?>
                            <a class="navbar-brand fw-bold fs-3 text-primary d-flex align-items-center"
                                href="<?php echo esc_url(home_url('/')); ?>">
                                <i class="bi bi-rocket-takeoff-fill me-2"></i>
                                <?php bloginfo('name'); ?>
                            </a>
                        <?php endif; ?>
                    </div>

                    <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse"
                        data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false"
                        aria-label="Toggle navigation">
                        <span class="navbar-toggler-icon"></span>
                    </button>

                    <div class="collapse navbar-collapse" id="navbarNav">
                        <!-- MENU WORDPRESS -->
                        <?php
                        wp_nav_menu(array(
                            'theme_location' => 'primary',
                            'container' => false,
                            'menu_class' => 'navbar-nav ms-auto mb-2 mb-lg-0 align-items-center',
                            'fallback_cb' => '__return_false',
                            'items_wrap' => '<ul id="%1$s" class="%2$s">%3$s</ul>',
                            'depth' => 2,
                        ));
                        ?>

                        <!-- CALL TO ACTION (CTA) -->
                        <div class="ms-lg-4 mt-3 mt-lg-0 d-flex justify-content-center">
                            <a href="#" class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm">
                                <i class="bi bi-lightning-charge-fill me-1"></i> Contactez-nous
                            </a>
                        </div>
                    </div>
                </div>
            </nav>
        </header>

        <div id="content" class="site-content ">