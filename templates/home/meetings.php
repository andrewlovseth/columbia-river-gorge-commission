<div class="connect__meetings connect__group | group">
    <h3 class="connect__title | group__title">Meeting Calendar</h3>

    <?php
        $latest_meetings = new WP_Query([
            'posts_per_page' => 3,
            'post_status' => 'publish',
            'post_type' => 'meeting',
            'meta_key' => 'date',
            'orderby' => 'meta_value',
            'order' => 'ASC',
            'meta_query' => [
                [
                    'key' => 'date',
                    'value' => date('Ymd'),
                    'compare' => '>=',
                    'type' => 'DATE'
                ]
            ]
        ]);

        if ($latest_meetings->have_posts()) : ?>
            <div class="connect__meetings-posts">
                <?php while ($latest_meetings->have_posts()) : $latest_meetings->the_post(); ?>
                    <article class="connect__meetings-post">
                        
                        <?php
                            $date = get_field('date');
                            $time = get_field('time');
                        ?>
                        <div class="connect__meetings-date">
                            <div class="connect__meetings-month"><?php echo date('M', strtotime($date)); ?></div>
                            <div class="connect__meetings-day"><?php echo date('j', strtotime($date)); ?></div>
                        </div>

                        <div class="connect__meetings-info">
                            <h4 class="connect__meetings-title"><a class="connect__meetings-link" href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h4>
                            <div class="connect__meetings-time">
                                <p><?php echo $time; ?></p>
                            </div>
                            <?php
                                $agenda = get_field('agenda');
                                if($agenda) :
                            ?>

                                <div class="connect__meetings-agenda">
                                    <a href="<?php echo $agenda['url']; ?>" class="connect__meetings-agenda-file" target="_blank">
                                        <?php get_template_part('svg/icon-agenda'); ?>
                                        <span class="connect__meetings-agenda-title"><?php echo $agenda['title']; ?></span>
                                    </a>
                                </div>
                            <?php else: ?>
                                <p class="no-agenda">Agenda will be uploaded when finalized.</p>
                            <?php endif; ?>

                        </div>
                    </article>
                <?php endwhile; ?>
            </div>
            <?php wp_reset_postdata(); ?>
        <?php else : ?>
            <div class="no-results">
                <p>No recent meetings available.</p>
            </div>
        <?php endif; ?>

    <div class="connect__footer | group__footer">
        <a href="<?php echo home_url('/meetings/'); ?>" class="has-icon">
            <?php get_template_part('svg/icon-calendar'); ?>
            View Full Calendar
        </a>

        <a href="<?php echo home_url('/meetings/past/'); ?>" class="has-icon">
            <?php get_template_part('svg/icon-calendar'); ?>
            Past Meetings
        </a>
    </div>

</div>