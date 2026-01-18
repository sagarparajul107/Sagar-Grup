<article id="post-<?php the_ID(); ?>" <?php post_class('post-layout'); ?>>
    <div class="post-container colorful-post">
        <header class="entry-header post-header-gradient">
            <div class="post-title-wrapper">
                <?php
                if ( is_singular() ) :
                    the_title( '<h1 class="entry-title colorful-title">', '</h1>' );
                else :
                    the_title( '<h2 class="entry-title colorful-title"><a href="' . esc_url( get_permalink() ) . '" rel="bookmark">', '</a></h2>' );
                endif;
                ?>
            </div>

                            </header><!-- .entry-header -->

        <div class="entry-content colorful-content">
            <?php
            the_content(
                sprintf(
                    wp_kses(
                        /* translators: %s: Name of current post. Only visible to screen readers */
                        __( 'Continue reading<span class="screen-reader-text"> "%s"</span>', 'sagargrup' ),
                        array(
                            'span' => array(
                                'class' => array(),
                            ),
                        )
                    ),
                    get_the_title()
                )
            );

            wp_link_pages(
                array(
                    'before' => '<div class="page-links colorful-pagination">' . esc_html__( 'Pages:', 'sagargrup' ),
                    'after'  => '</div>',
                )
            );
            ?>
        </div><!-- .entry-content -->

        <footer class="entry-footer colorful-footer">
            <?php sagargrup_entry_footer(); ?>
        </footer><!-- .entry-footer -->
    </div>
</article><!-- #post-<?php the_ID(); ?> -->
