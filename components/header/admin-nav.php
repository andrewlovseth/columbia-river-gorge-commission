<?php if(have_rows('header_admin_nav', 'options')): ?>

    <nav class="admin-nav">
        <ul class="admin-nav__list | header-nav" role="nav">
            <?php while(have_rows('header_admin_nav', 'options')): the_row(); ?>

                <li class="admin-nav__list-item | header-nav__list-item">
                    <?php 
                        $dropdown = get_sub_field('dropdown');
                        $label = $dropdown['label'];
                        if(have_rows('dropdown')): while(have_rows('dropdown')): the_row(); ?>

                        <a href="#">
                            <?php echo $label; ?>

                            <svg width="8" height="5" viewBox="0 0 8 5" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M6.99988 1L3.99988 4L0.999878 1" stroke="#FBF8EF" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </a>

                        <?php if(have_rows('menu')): ?>
                            <ul class="admin-nav__dropdown-menu | header-nav__dropdown-menu" id="<?php echo sanitize_title_with_dashes($label); ?>-dropdown-menu" role="nav">
                                <?php while(have_rows('menu')) : the_row(); ?>

                                    <?php if( get_row_layout() == 'menu_header' ): ?>
                                        <?php
                                            $header = get_sub_field('header');
                                        ?>

                                        <li class="header-nav__menu-item header-nav__menu-header">
                                            <?php echo $header; ?>                                    
                                        </li>
                                    <?php endif; ?>

                                    <?php if( get_row_layout() == 'menu_link' ): ?>

                                        <?php 
                                            $link = get_sub_field('link');
                                            if( $link ): 
                                            $link_url = $link['url'];
                                            $link_title = $link['title'];
                                            $link_target = $link['target'] ? $link['target'] : '_self';
                                        ?>

                                            <li class="header-nav__menu-item header-nav__menu-link">
                                                <a href="<?php echo esc_url($link_url); ?>" target="<?php echo esc_attr($link_target); ?>"><?php echo esc_html($link_title); ?></a>
                                            </li>

                                        <?php endif; ?>

                                    <?php endif; ?>

                                    <?php if( get_row_layout() == 'menu_divider' ): ?>
                                        <li class="header-nav__menu-item header-nav__menu-divider">
                                        </li>
                                    <?php endif; ?>

                                <?php endwhile; ?>
                            </ul>
                        <?php endif; ?>


                    <?php endwhile; endif; ?>
                </li>

            <?php endwhile; ?>

            <?php get_template_part('components/header/search'); ?>

            <?php get_template_part('components/header/translate'); ?>
        </ul>
    </nav>

<?php endif; ?>