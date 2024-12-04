<?php
    $args = array(
        'post_type' => 'appeal',
        'posts_per_page' => -1,
        'orderby' => 'date',
        'order' => 'DESC'
    );

    $appeals_query = new WP_Query($args);
    $latest_appeal = $appeals_query->posts[0];

    if($appeals_query->have_posts()) : ?>
        <section class="appeals__list">
            <h2 class="appeals__list-title | section-title">Gorge Commission Appeal Decisions (As of <?php echo date('F j, Y', strtotime($latest_appeal->post_date)); ?>)</h2>
            <?php while($appeals_query->have_posts()) : $appeals_query->the_post();
                $file = get_field('file');
                if($file) : ?>
                    <div class="appeal">
                        <a href="<?php echo esc_url($file['url']); ?>" target="_blank">
                            <?php echo $file['title']; ?>
                        </a>
                    </div>
                <?php endif;
            endwhile; ?>
        </section>
    <?php endif;
    
    wp_reset_postdata();
?>
