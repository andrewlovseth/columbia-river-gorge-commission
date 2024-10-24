<?php

    $land_use = get_field('land_use_applications');
    $headline = $land_use['headline'];
    $map = $land_use['map'];
    $map_link = $land_use['map_link'];

    if(have_rows('land_use_applications')): while(have_rows('land_use_applications')): the_row();

?>

    <section class="land-use-applications | content-grid">

        <h1 class="land-use-applications__headline"><?php echo $headline; ?></h1>

        <?php
            $args = [
                'theme' => 'green',
                'text' => 'File a Land Use Application',
                'icon' => get_template_directory_uri() . '/svg/icon-land-use.svg',
            ];
        
            get_template_part('components/global/section-header', null, $args);
        ?>

        <?php if(have_rows('links')): ?>
            <div class="land-use-applications__links | container">
                <?php while(have_rows('links')): the_row(); ?>

                    <?php
                        $county = get_sub_field('county');
                        $link = get_sub_field('link');
                        $is_klickitat = get_sub_field('is_klickitat');
                        $klickitat_note = get_sub_field('klickitat_note');

                        if( $link ): 
                        $link_url = $link['url'];
                        $link_title = $link['title'];
                        $link_target = $link['target'] ? $link['target'] : '_self';
                    ?>

                        <a class="land-use-applications__link<?php if($is_klickitat): ?> is-klickitat<?php endif; ?>" href="<?php echo esc_url($link_url); ?>" target="<?php echo esc_attr($link_target); ?>">
                            <div class="county"><?php echo $county; ?></div>
                            <?php if($is_klickitat): ?>
                                <div class="note"><?php echo $klickitat_note; ?></div>
                            <?php endif; ?>
                            <div class="external-link">
                                <?php echo esc_html($link_title); ?>
                                <?php if(!$is_klickitat): ?>
                                    <?php get_template_part('svg/icon-external-link'); ?>
                                <?php endif; ?>
                            </div>
                        </a>

                    <?php endif; ?>

                <?php endwhile; ?>
            </div>
        <?php endif; ?>

        <?php if(have_rows('additional_links')): ?>
            <div class="land-use-applications__additional-links">

                <p>
                    <strong>Additional Links:</strong>

                    <?php while(have_rows('additional_links')): the_row(); ?>

                        <?php
                            $link = get_sub_field('link');
                                if( $link ): 
                            $link_url = $link['url'];
                            $link_title = $link['title'];
                            $link_target = $link['target'] ? $link['target'] : '_self';
                        ?>

                            <a href="<?php echo esc_url($link_url); ?>" target="<?php echo esc_attr($link_target); ?>"><?php echo esc_html($link_title); ?></a>

                        <?php endif; ?>

                    <?php endwhile; ?>                
                </p>

            </div>
        <?php endif; ?>

        <div class="land-use-applications__map">
            <a href="<?php echo $map_link; ?>">
                <?php echo wp_get_attachment_image($map['ID'], 'full'); ?>
            </a>
        </div>

    </section>

<?php endwhile; endif; ?>