<?php

/*

    Template Name: Appeals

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

            <?php get_template_part('templates/appeals/info'); ?>

            <?php get_template_part('templates/appeals/list'); ?>
        </div>
    </section>

<?php get_footer(); ?>