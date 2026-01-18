<article id="post-<?php the_ID(); ?>" <?php post_class('page-layout'); ?>>
    <div class="page-container colorful-page">
        <header class="entry-header page-header-gradient">
            <div class="page-title-wrapper">
                <?php the_title( '<h1 class="entry-title colorful-title">', '</h1>' ); ?>
                <div class="title-decoration"></div>
            </div>
        </header><!-- .entry-header -->

        <div class="entry-content colorful-content">
            <?php
            the_content();

            wp_link_pages(
                array(
                    'before' => '<div class="page-links colorful-pagination">' . esc_html__( 'Pages:', 'sagargrup' ),
                    'after'  => '</div>',
                )
            );
            ?>
        </div><!-- .entry-content -->

        <?php if ( get_edit_post_link() ) : ?>
            <footer class="entry-footer colorful-footer">
                <?php
                edit_post_link(
                    sprintf(
                        /* translators: %s: Name of current post */
                        esc_html__( 'Edit %s', 'sagargrup' ),
                        the_title( '<span class="screen-reader-text">"', '"</span>', false )
                    ),
                    '<span class="edit-link colorful-edit-link">',
                    '</span>'
                );
                ?>
            </footer><!-- .entry-footer -->
        <?php endif; ?>
    </div>
</article><!-- #post-<?php the_ID(); ?> -->
