<?php
    $args = array(
        'post_type' => 'commissioners-staff',
        'posts_per_page' => -1,
        'meta_key' => 'last_name',
        'orderby' => 'meta_value',
        'order' => 'ASC',
        'meta_query' => array(
            array(
                'key' => 'type',
                'value' => 'commissioner',
                'compare' => '='
            )
        )
    );
    
    $commissioners_query = new WP_Query($args); if($commissioners_query->have_posts()): ?>

    <section class="commissioners person__grid">

        <h2 class="person__header | section-title">Commissioners</h2>

        <?php while($commissioners_query->have_posts()): $commissioners_query->the_post(); ?>

            <?php
                $commissioner = get_field('commissioner');
                $position = $commissioner['position'];
                $term = $commissioner['term'];
                $appointment = $commissioner['appointment'];
            ?>




            <div class="person commissioner">
                <div class="person__photo">
                    <a href="<?php the_permalink(); ?>">
                        <?php the_post_thumbnail('medium'); ?>
                    </a>
                </div>

                <div class="person__meta">
                    <h3 class="person__name">   
                        <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                    </h3>

                    <?php if($position): ?>
                        <p class="person__position"><?php echo $position; ?></p>
                    <?php endif; ?>

                    <?php if($appointment): ?>
                        <p class="person__appointment"><?php echo $appointment; ?></p>
                    <?php endif; ?>

                    <?php if($term): ?>

                        <p class="person__term"><strong>Term:</strong> <?php echo $term; ?></p>
                    <?php endif; ?>
                </div>
            </div>
        <?php endwhile; ?>

    </section>

<?php wp_reset_postdata(); endif; ?>