<?php

/*

    Template Name: Meetings

*/

get_header(); ?>


    <section class="page | content-grid">
        <?php
            $navigation = 'meetings';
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

            <div class="page-body">
                <?php
                    $copy = get_field('copy');
                ?>      

                <div class="copy copy-2 flow">
                    <?php echo $copy; ?>
                </div>
            </div>
        </div>
    </section>


<?php get_footer(); ?>