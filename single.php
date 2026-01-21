<?php
get_header();
?>

<main id="primary" class="site-main py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <?php
                while (have_posts()):
                    the_post();
                    ?>
                    <article id="post-<?php the_ID(); ?>" <?php post_class('bg-white p-4 p-md-5 shadow-sm rounded-3 mb-5 border-0'); ?>>
                        <header class="entry-header mb-4">
                            <?php the_title('<h1 class="entry-title display-4 fw-bold text-dark">', '</h1>'); ?>

                            <div class="entry-meta text-muted d-flex gap-3 border-bottom pb-4 mt-3">
                                <span><i class="bi bi-calendar3 me-1 text-primary"></i>
                                    <?php echo get_the_date(); ?>
                                </span>
                                <span><i class="bi bi-person me-1 text-primary"></i>
                                    <?php the_author(); ?>
                                </span>
                                <span><i class="bi bi-folder me-1 text-primary"></i>
                                    <?php the_category(', '); ?>
                                </span>
                            </div>
                        </header>

                        <?php if (has_post_thumbnail()): ?>
                            <div class="post-thumbnail mb-5 shadow-sm overflow-hidden rounded-3">
                                <?php the_post_thumbnail('full', array('class' => 'img-fluid w-100')); ?>
                            </div>
                        <?php endif; ?>

                        <div class="entry-content fs-5 lh-lg text-secondary">
                            <?php the_content(); ?>
                        </div>

                        <footer class="entry-footer mt-5 pt-4 border-top">
                            <div class="tags-list">
                                <?php the_tags('<span class="me-2"><i class="bi bi-tags me-1 text-primary"></i> Étiquettes: </span><span class="badge bg-light text-primary border me-1">', '</span> <span class="badge bg-light text-primary border me-1">', '</span>'); ?>
                            </div>
                        </footer>
                    </article>

                    <nav class="post-navigation mb-5">
                        <?php
                        the_post_navigation(array(
                            'prev_text' => '<div class="card shadow-sm border-0 h-100"><div class="card-body"><small class="text-muted text-uppercase fw-bold"><i class="bi bi-arrow-left me-1"></i> Précédent</small><div class="h6 mb-0 mt-2">%title</div></div></div>',
                            'next_text' => '<div class="card shadow-sm border-0 h-100"><div class="card-body text-end"><small class="text-muted text-uppercase fw-bold">Suivant <i class="bi bi-arrow-right ms-1"></i></small><div class="h6 mb-0 mt-2">%title</div></div></div>',
                            'class' => 'row g-3'
                        ));
                        ?>
                    </nav>

                    <?php if (comments_open() || get_comments_number()): ?>
                        <section class="comments-section bg-white p-4 p-md-5 shadow-sm rounded-3 mb-5 border-0">
                            <?php comments_template(); ?>
                        </section>
                    <?php endif; ?>

                <?php endwhile; ?>
            </div>
        </div>
    </div>
</main>

<?php
get_footer();