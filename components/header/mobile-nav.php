<div id="mobile-nav" class="mobile-nav">
    
    <?php if(have_rows('header_main_nav', 'options')): ?>

        <?php while(have_rows('header_main_nav', 'options')): the_row(); ?>

            <div class="mobile-nav__group">

                <?php 
                    $dropdown = get_sub_field('dropdown');
                    $label = $dropdown['label'];
                    if(have_rows('dropdown')): while(have_rows('dropdown')): the_row(); ?>

                    <h3 class="mobile-nav__header"><?php echo $label; ?></h3>

                    <?php if(have_rows('menu')): ?>
                        <ul class="mobile-nav__list" role="nav">
                            <?php while(have_rows('menu')) : the_row(); ?>

                                <?php if( get_row_layout() == 'menu_link' ): ?>

                                    <?php 
                                        $link = get_sub_field('link');
                                        if( $link ): 
                                        $link_url = $link['url'];
                                        $link_title = $link['title'];
                                        $link_target = $link['target'] ? $link['target'] : '_self';
                                    ?>

                                        <li class="mobile-nav__list-item">
                                            <a class="mobile-nav__link" href="<?php echo esc_url($link_url); ?>" target="<?php echo esc_attr($link_target); ?>"><?php echo esc_html($link_title); ?></a>
                                        </li>

                                    <?php endif; ?>

                                <?php endif; ?>

                            <?php endwhile; ?>
                        </ul>
                    <?php endif; ?>


                <?php endwhile; endif; ?>

            </div>

        <?php endwhile; ?>

    <?php endif; ?>
    
</div>