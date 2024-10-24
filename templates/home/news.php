<div class="connect__news connect__group | group">
    <h3 class="connect__title | group__title">News</h3>

    <?php
        $latest_posts = new WP_Query([
            'posts_per_page' => 5,
            'post_status' => 'publish'
        ]);

        if ($latest_posts->have_posts()) : ?>
            <div class="connect__news-posts">
                <?php while ($latest_posts->have_posts()) : $latest_posts->the_post(); ?>
                    <article class="connect__news-post">
                        <a class="connect__news-link" href="<?php the_permalink(); ?>">
                            <div class="connect__news-date">
                                <?php echo get_the_date('M j, Y'); ?>
                                <?php if ($latest_posts->current_post == 0 && strtotime(get_the_date('Y-m-d')) >= strtotime('-7 days')) : ?>
                                    <div class="new">New</div>
                                <?php endif; ?>
                            </div>

                            <h4 class="connect__news-title"><?php the_title(); ?></h4>
                        </a>
                    </article>
                <?php endwhile; ?>
            </div>
            <?php wp_reset_postdata(); ?>
        <?php else : ?>
            <div class="no-results">
                <p>No recent news available.</p>
            </div>
        <?php endif; ?>

    <div class="connect__footer | group__footer">
        <a href="<?php echo home_url('/news/'); ?>" class="has-icon">
            <?php get_template_part('svg/icon-news'); ?>
            Read all news
        </a>
    </div>
</div>