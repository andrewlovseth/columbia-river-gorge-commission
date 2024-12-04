<div class="news__list">

    <?php if(have_posts()) : ?>

        <div class="news__posts">
            <?php while(have_posts()) : the_post(); ?>

                <article class="news__post">                    
                    <div class="news__date"><?php echo get_the_date('M j, Y'); ?></div>
                    
                    <h3 class="news__title">
                        <?php if (strtotime(get_the_date('Y-m-d')) >= strtotime('-7 days')) : ?>
                            <span class="new">New</span>
                        <?php endif; ?>
                        <a href="<?php the_permalink(); ?>" class="news__link">
                            <?php the_title();  ?>
                        </a>
                    </h3>

                    <div class="news__excerpt | copy copy-3">
                        <?php 
                            $excerpt = wp_trim_words(get_the_excerpt(), 25, '...');
                            echo $excerpt;
                        ?>
                    </div>
                
                </article>
            <?php endwhile; ?>
        </div>

        <?php if($wp_query->max_num_pages > 1) : ?>
            <div class="pagination">
                <?php
                    echo paginate_links(array(
                    'prev_text' => '&laquo; Previous',
                    'next_text' => 'Next &raquo;'
                    ));
                ?>
            </div>
        <?php endif; ?>

    <?php else : ?>
        <div class="no-results">
            <p>No posts found.</p>
        </div>
    <?php endif; ?>
</div>
