<article class="search-result search-result__post">
    <div class="search-result__image">
        <?php if(has_post_thumbnail()): ?>
            <?php the_post_thumbnail('medium'); ?>
        <?php else: ?>
            <div class="search-result__image-placeholder">
            </div>
        <?php endif; ?>
    </div>

    <div class="search_result__info">
        <h4 class="search-result__sub-header">News</h4>
        <h3 class="search-result__title">
            <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
        </h3>

        <div class="search-result__excerpt | copy copy-4">
            <p><strong><?php echo get_the_date(); ?>:</strong> <?php echo wp_trim_words(get_the_excerpt(), 25, '...'); ?></p>
        </div>

        <div class="search-result__link">
            <a href="<?php the_permalink(); ?>" class="button"><?php the_permalink(); ?></a>
        </div>
    </div>
</article>