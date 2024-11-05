<?php

/*

    Template Name: Meetings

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

            <div class="page-body meetings">
                <?php
                    $copy = get_field('copy');
                    $list_type = get_field('list_type');

                ?>

                <div class="meetings__copy | copy copy-2 flow">
                    <?php echo $copy; ?>
                </div>


                <?php get_template_part('templates/meetings/' . $list_type); ?>

                


            </div>
        </div>
    </section>


<?php get_footer(); ?>