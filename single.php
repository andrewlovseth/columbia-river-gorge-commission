<?php get_header(); ?>

    <section class="page | content-grid">
        <?php
            $navigation = 'contact';
            $sidebar = $navigation . '_sidebar';
            $args = [
                'sidebar' => $sidebar,
            ];

            if($navigation) {
                get_template_part('components/global/sidebar', null, $args);
            }
        ?>

        <div class="page-content">  
            <?php get_template_part('templates/news/article-page-header'); ?>

            <?php get_template_part('components/global/page-body'); ?>
        </div>
        
    </section>

<?php get_footer(); ?>


