<?php
get_header();
?>

<main id="primary" class="site-main py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <h1 class="mb-5 border-bottom pb-3"><i class="bi bi-journal-text me-2 text-primary"></i> Derniers
                    Articles
                </h1>

                <?php
                if (have_posts()):
                    /* Start the Loop */
                    while (have_posts()):
                        the_post();
                        ?>
                        <article id="post-<?php the_ID(); ?>" <?php post_class('card mb-4 shadow-sm border-0'); ?>>
                            <?php if (has_post_thumbnail()): ?>
                                <div class="post-thumbnail">
                                    <?php the_post_thumbnail('large', array('class' => 'card-img-top')); ?>
                                </div>
                            <?php endif; ?>

                            <div class="card-body p-4">
                                <header class="entry-header mb-3">
                                    <?php
                                    the_title('<h2 class="card-title h3"><a href="' . esc_url(get_permalink()) . '" class="text-decoration-none text-dark fw-bold">', '</a></h2>');
                                    ?>
                                    <div class="entry-meta text-muted small">
                                        <span class="me-3"><i class="bi bi-calendar3 me-1"></i>
                                            <?php echo get_the_date(); ?>
                                        </span>
                                        <span><i class="bi bi-person me-1"></i>
                                            <?php the_author(); ?>
                                        </span>
                                    </div>
                                </header><!-- .entry-header -->

                                <div class="entry-content mb-4 text-secondary">
                                    <?php the_excerpt(); ?>
                                </div><!-- .entry-content -->

                                <a href="<?php echo esc_url(get_permalink()); ?>"
                                    class="btn btn-outline-primary btn-sm rounded-pill px-4">
                                    Lire la suite <i class="bi bi-arrow-right ms-1"></i>
                                </a>
                            </div>
                        </article><!-- #post-<?php the_ID(); ?> -->
                        <?php
                    endwhile;

                    ?>
                    <nav class="pagination-container my-5">
                        <?php
                        the_posts_pagination(array(
                            'prev_text' => '<i class="bi bi-chevron-left"></i> Précédent',
                            'next_text' => 'Suivant <i class="bi bi-chevron-right"></i>',
                            'class' => 'pagination justify-content-center'
                        ));
                        ?>
                    </nav>
                    <?php

                else:
                    ?>
                    <div class="alert alert-info shadow-sm" role="alert">
                        <i class="bi bi-info-circle-fill me-2"></i> Aucun article trouvé.
                    </div>
                    <?php
                endif;
                ?>
            </div>
        </div>
    </div>
</main>

<?php
get_footer();