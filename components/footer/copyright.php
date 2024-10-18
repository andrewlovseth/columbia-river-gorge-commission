<?php

    $footer = get_field('footer', 'options');
    $copyright = $footer['copyright'];

?>

<div class="copyright">
    <p><?php echo $copyright; ?></p>

    <?php if(have_rows('footer_links', 'options')): ?>
        <div class="links">

            <?php while(have_rows('footer_links', 'options')): the_row(); ?>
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

        </div>
    <?php endif; ?>
</div>