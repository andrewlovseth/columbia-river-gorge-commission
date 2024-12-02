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
            <?php get_template_part('components/global/page-header'); ?>

            <?php get_template_part('templates/archive-commissioners-staff/info'); ?>

            <?php get_template_part('templates/archive-commissioners-staff/commissioners'); ?>

            <?php get_template_part('templates/archive-commissioners-staff/staff'); ?>
        </div>
    </section>

<?php get_footer(); ?>