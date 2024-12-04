<?php
    $args = array(
        'post_type' => 'commissioners-staff',
        'meta_key' => 'last_name',
        'posts_per_page' => -1,
        'orderby' => 'meta_value',
        'order' => 'ASC',
        'meta_query' => array(
            array(
                'key' => 'type',
                'value' => 'staff',
                'compare' => '='
            )
        )
    );
    
    $staff_query = new WP_Query($args); if($staff_query->have_posts()): ?>

    <section class="staff person__grid">

        <h2 class="person__header | section-title">Staff</h2>

        <?php while($staff_query->have_posts()): $staff_query->the_post(); ?>

            <?php
                $staff = get_field('staff');
                $title = $staff['title'];
            ?>

            <div class="person staff__member">
                <div class="person__photo">
                    <a href="<?php the_permalink(); ?>">
                        <?php the_post_thumbnail('medium'); ?>
                    </a>
                </div>

                <div class="person__meta">
                    <h3 class="person__name">   
                        <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                    </h3>

                    <?php if($title): ?>
                        <p class="person__title"><?php echo $title; ?></p>
                    <?php endif; ?>
                </div>
            </div>
        <?php endwhile; ?>

    </section>

<?php wp_reset_postdata(); endif; ?>