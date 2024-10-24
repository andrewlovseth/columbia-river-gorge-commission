<?php

    $work = get_field('current_work');
    if( $work ): 

?>

    <section class="current-work | content-grid">
        <?php
            $args = [
                'theme' => 'blue',
                'text' => 'Current Work',
                'icon' => get_template_directory_uri() . '/svg/icon-current-work.svg',
            ];
        
            get_template_part('components/global/section-header', null, $args);
        ?>

        <div class="current-work__wrapper | container">
            <?php foreach( $work as $w ): ?>

                <div class="current-work__item">
                    <a class="current-work__link | pile" href="<?php echo get_permalink( $w->ID ); ?>">
                        <div class="current-work__image">
                            <?php echo get_the_post_thumbnail( $w->ID, 'thumbnail'); ?>
                        </div>
                        
                        <span class="current-work__title"><?php echo get_the_title( $w->ID ); ?></span>
                    </a>
                </div>

            <?php endforeach; ?>
        </div>

    </section>

<?php endif; ?>