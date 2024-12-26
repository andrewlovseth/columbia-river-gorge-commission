<?php
    $date = get_field('date');
    $time = get_field('time');
    $location = get_field('location');  
    $agenda = get_field('agenda');
?>

<article class="search-result search-result__meeting">
    <div class="search-result__image">
        <?php if(has_post_thumbnail()): ?>
            <?php the_post_thumbnail('medium'); ?>
        <?php else: ?>
            <div class="search-result__image-placeholder">
            </div>
        <?php endif; ?>
    </div>

    <div class="search_result__info">
        <h4 class="search-result__sub-header">Meeting</h4>
        <h3 class="search-result__title">
            <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
        </h3>

        <div class="meeting__meta">
            <?php if($date) : ?>
                <p class="meeting__date">
                    <?php get_template_part('svg/icon-calendar'); ?>
                <?php echo $date; ?>
                </p>    
            <?php endif; ?>

            <?php if($time) : ?>
                <p class="meeting__time">
                    <?php get_template_part('svg/icon-clock'); ?>
                    <?php echo $time; ?>
                </p>
            <?php endif; ?>

            <?php if($location) : ?>
                <p class="meeting__location">
                    <?php get_template_part('svg/icon-location'); ?>
                    <?php echo $location; ?>
                </p>
            <?php endif; ?>
        </div>

        <?php if($agenda) : ?>

            <div class="meeting__agenda">
                <a href="<?php echo $agenda['url']; ?>" class="meeting__agenda-file" target="_blank">
                    <?php get_template_part('svg/icon-agenda'); ?>
                    <span class="meeting__agenda-title"><?php echo $agenda['title']; ?></span>
                </a>
            </div>

        <?php endif; ?>

        <div class="search-result__link">
            <a href="<?php the_permalink(); ?>" class="button"><?php the_permalink(); ?></a>
        </div>
    </div>
</article>