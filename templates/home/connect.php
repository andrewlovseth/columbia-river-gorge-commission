<section class="connect | content-grid">
    <?php
        $args = [
            'theme' => 'orange',
            'text' => 'Connect with Us',
            'icon' => get_template_directory_uri() . '/svg/icon-connect.svg',
        ];
    
        get_template_part('components/global/section-header', null, $args);
    ?>

    <div class="connect__wrapper">
        <?php get_template_part('templates/home/news'); ?>

        <?php get_template_part('templates/home/meetings'); ?>

        <?php get_template_part('templates/home/mailing-list'); ?>
    </div>
</section>
