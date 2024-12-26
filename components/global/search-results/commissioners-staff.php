<?php

    $type = get_field('type');
    $biography = get_field('biography');


?>

<article class="search-result search-result__staff">
    <div class="search-result__image">
        <?php if(has_post_thumbnail()): ?>
            <?php the_post_thumbnail('medium'); ?>
        <?php else: ?>
            <div class="search-result__image-placeholder">
            </div>
        <?php endif; ?>
    </div>

    <div class="search_result__info">
        <h4 class="search-result__sub-header"><?php echo $type['label']; ?></h4>
        <h3 class="search-result__title">
            <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
        </h3>

        <div class="search-result__excerpt | copy copy-4">
            <?php echo wp_trim_words($biography, 25, '...'); ?>
        </div>

        <div class="search-result__link">
            <a href="<?php the_permalink(); ?>" class="button"><?php the_permalink(); ?></a>
        </div>
    </div>
</article>