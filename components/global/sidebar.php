<?php

    $args = wp_parse_args($args);

    if(!empty($args)) {
        $sidebar = $args['sidebar'];
    }
    
    $sidebar_header = get_field($sidebar . '_header', 'options');

    if($sidebar):

?>

<aside class="sidebar">

    <h4 class="sidebar__title">
        <?php echo $sidebar_header; ?>
    </h4>

    <?php if(have_rows($sidebar, 'options')): ?>
        <ul class="sidebar__menu" role="nav">
            <?php while(have_rows($sidebar, 'options')) : the_row(); ?>
                <?php if( get_row_layout() == 'menu_header' ): ?>
                    <?php
                        $header = get_sub_field('header');
                    ?>

                    <li class="sidebar__header">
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

                        <li class="sidebar__item">
                            <a class="sidebar__link" href="<?php echo esc_url($link_url); ?>" target="<?php echo esc_attr($link_target); ?>"><?php echo esc_html($link_title); ?></a>
                        </li>

                    <?php endif; ?>

                <?php endif; ?>

                <?php if( get_row_layout() == 'menu_divider' ): ?>
                    <li class="sidebar__divider">
                    </li>
                <?php endif; ?>

            <?php endwhile; ?>
        </ul>
    <?php endif; ?>

</aside>

<?php endif; ?>





