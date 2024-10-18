<?php

    $hero = get_field('hero');
    $photos = $hero['photos'];
    $copy = $hero['copy'];

?>

<section class="hero">

    <div class="hero-swiper swiper">
        <div class="swiper-wrapper">
            <?php if( $photos ): ?>
                <?php foreach( $photos as $photo ): ?>

                    <div class="swiper-slide"  data-thumbnail="<?php echo wp_get_attachment_image_url($photo['ID'], 'thumbnail'); ?>">
                        <div class="hero__image">
                            <?php echo wp_get_attachment_image($photo['ID'], 'full'); ?>
                        </div>
                    </div>

                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <div class="swiper-pagination"></div>
    </div>

    <div class="hero__copy">
        <div class="hero__copy-wrapper | copy copy-2">
            <?php echo $copy; ?>
        </div>
        
    </div>

</section>