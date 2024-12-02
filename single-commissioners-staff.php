<?php get_header(); ?>

    <section class="page | content-grid">
        <?php
            $navigation = 'about';
            $sidebar = $navigation . '_sidebar';
            $args = [
                'sidebar' => $sidebar,
            ];

            if($navigation) {
                get_template_part('components/global/sidebar', null, $args);
            }
        ?>

        <div class="page-content">  
            <?php get_template_part('templates/single-commissioners-staff/page-header'); ?>

            <?php get_template_part('templates/single-commissioners-staff/info'); ?>
        </div>
    </section>

<?php get_footer(); ?>