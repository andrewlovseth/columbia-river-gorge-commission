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
                    $date = get_field('date');
                    $time = get_field('time');
                    $location = get_field('location');  
                ?>

                <div class="meeting__meta">
                    <?php if($date) : ?>
                        <p class="meeting__date">
                            <?php get_template_part('svg/icon-calendar'); ?>
                        <?php echo $date; ?>
                        </p>    
                    <?php endif; ?>

                    <?php if($time) : ?>
                        <p class="meeting__time">
                            <?php get_template_part('svg/icon-clock'); ?>
                            <?php echo $time; ?>
                        </p>
                    <?php endif; ?>

                    <?php if($location) : ?>
                        <p class="meeting__location">
                            <?php get_template_part('svg/icon-location'); ?>
                            <?php echo $location; ?>
                        </p>
                    <?php endif; ?>
                </div>

                <?php if(have_posts()) : while(have_posts()) : the_post(); ?>
                    <div class="copy copy-2 flow default-content">
                        <?php the_content(); ?>
                    </div>
                <?php endwhile; endif; ?>
    
                <div class="meeting__agenda">
                    <h3 class="meeting__agenda-header">Agenda</h3>

                    <?php
                        $agenda = get_field('agenda');
                        if($agenda) :
                    ?>
                    
                        <a href="<?php echo $agenda['url']; ?>" class="meeting__agenda-file" target="_blank">
                            <?php get_template_part('svg/icon-agenda'); ?>
                            <span class="meeting__agenda-title"><?php echo $agenda['title']; ?></span>
                        </a>

                    <?php else: ?>

                        <p class="no-agenda">Agenda will be uploaded when final.</p>
                        
                    <?php endif; ?>
                </div>

                <?php if(have_rows('files')): ?>

                    <div class="meeting__files">
                        <h3 class="meeting__files-header">Meeting Resources</h3>
                        <?php while(have_rows('files')): the_row(); ?>

                            <?php
                                $file = get_sub_field('file');
                            ?>

                            <a href="<?php echo $file['url']; ?>" class="meeting__file" target="_blank">
                                <?php get_template_part('svg/icon-file'); ?>
                                <span class="meeting__file-title"><?php echo $file['title']; ?></span>
                            </a>

                        <?php endwhile; ?>  
                    </div>
                
                <?php endif; ?>
            </div>

        </div>
    </section>

<?php get_footer(); ?>