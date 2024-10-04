<?php

    $logo = get_field('header_logo', 'options');

?>

<div class="site-logo">
    <a class="site-logo__link" href="<?php echo site_url('/'); ?>">
        <?php echo wp_get_attachment_image($logo['ID'], 'full'); ?>
    </a>
</div>