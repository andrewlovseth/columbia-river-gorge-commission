<?php

/*

    Template Name: Applications

*/

get_header(); ?>


    <section class="page | content-grid">
        <?php
            $navigation = get_field('sidebar');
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

            <?php
                $status = get_field('status');
                $template_path = 'templates/applications/' . $status['value'];
                get_template_part($template_path);
            ?>

        </div>
    </section>


<?php get_footer(); ?>