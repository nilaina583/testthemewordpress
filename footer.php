</div><!-- #content -->

<footer id="colophon" class="site-footer bg-dark text-white pt-5 pb-4 mt-auto">
    <div class="container text-center text-md-start">
        <div class="row text-center text-md-start">
            <div class="col-md-4 col-lg-4 col-xl-4 mx-auto mt-3">
                <h5 class="text-uppercase mb-4 font-weight-bold text-primary">
                    <?php bloginfo('name'); ?>
                </h5>
                <p>
                    <?php bloginfo('description'); ?>
                </p>
            </div>

            <div class="col-md-4 col-lg-4 col-xl-4 mx-auto mt-3">
                <h5 class="text-uppercase mb-4 font-weight-bold text-primary">Liens Utiles</h5>
                <p><a href="<?php echo esc_url(home_url('/')); ?>" class="text-white text-decoration-none"><i
                            class="bi bi-chevron-right me-1"></i> Accueil</a></p>
            </div>

            <div class="col-md-4 col-lg-4 col-xl-4 mx-auto mt-3 text-center">
                <h5 class="text-uppercase mb-4 font-weight-bold text-primary">Suivez-nous</h5>
                <div class="d-flex justify-content-center gap-3 fs-3">
                    <a href="#" class="text-white"><i class="bi bi-facebook"></i></a>
                    <a href="#" class="text-white"><i class="bi bi-twitter-x"></i></a>
                    <a href="#" class="text-white"><i class="bi bi-instagram"></i></a>
                    <a href="#" class="text-white"><i class="bi bi-github"></i></a>
                </div>
            </div>
        </div>

        <hr class="mb-4 mt-5">

        <div class="row align-items-center">
            <div class="col-md-12 text-center">
                <p class="mb-0">
                    Copyright &copy;
                    <?php echo date('Y'); ?> Tous droits réservés par :
                    <a href="#" class="text-primary text-decoration-none fw-bold">TestTheme</a>
                </p>
                <p class="small text-muted mt-2">Propulsé par <a href="https://wordpress.org/"
                        class="text-muted">WordPress</a> | Thème par Antigravity</p>
            </div>
        </div>
    </div>
</footer><!-- #colophon -->
</div><!-- #page -->

<?php wp_footer(); ?>

</body>

</html>