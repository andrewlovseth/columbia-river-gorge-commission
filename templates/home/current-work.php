<section class="current-work | content-grid">
    <?php
        $args = [
            'theme' => 'blue',
            'text' => 'Current Work',
            'icon' => get_template_directory_uri() . '/svg/icon-current-work.svg',
        ];
    
        get_template_part('components/global/section-header', null, $args);
    ?>
</section>