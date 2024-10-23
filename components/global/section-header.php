<?php

    $args = wp_parse_args($args);

    if(!empty($args)) {
        $theme = $args['theme'];
        $text = $args['text'];
        $icon = $args['icon'];  
    }
?>

<div class="section-header section-header__<?php echo $theme; ?>">
    <h2 class="section-title">
        <?php if($icon) : ?>
            <span class="section-title__icon">
                <?php echo print_svg($icon); ?>
            </span>
        <?php endif; ?>

        <?php if($text) : ?>
            <span class="section-title__text">
                <?php echo $text; ?></span>
        <?php endif; ?>    
    </h2>    
</div>