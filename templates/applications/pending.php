
<?php

$args = array(
    'post_type' => 'application',
    'posts_per_page' => -1,
    'meta_query' => array(
        array(
            'key' => 'status',
            'value' => 'pending',
            'compare' => '='
        )
    )
);

$pending_applications = new WP_Query($args);

if($pending_applications->have_posts()) : ?>

    <section class="applications__list">
        <?php while($pending_applications->have_posts()) : $pending_applications->the_post(); ?>

            <article class="application application__pending">
                <?php
                    $applicant = get_field('applicant');
                    $file_number = get_field('file_number');
                    $location = get_field('location');
                    $parcel = get_field('parcel');
                    $status = get_field('status');
                    $description = get_field('description');
                    $files = get_field('files');

                ?>

                <div class="application__header">
                    <div class="application__header-wrapper">
                        <?php if($file_number) : ?>
                            <h3 class="application__number"><?php echo $file_number; ?></h3>
                        <?php endif; ?>

                        <?php if($status) : ?>  
                            <p class="application__status"><?php echo $status['label']; ?></p>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="application__body">
                    <?php if($applicant) : ?>   
                        <p class="application__applicant"><strong>Applicant:</strong> <?php echo $applicant; ?></p>
                    <?php endif; ?>

                    <?php if($location) : ?>
                        <p class="application__location"><strong>Location:</strong> <?php echo $location; ?></p>
                    <?php endif; ?>

                    <?php if($parcel) : ?>
                        <p class="application__parcel"><strong>Parcel:</strong> <?php echo $parcel; ?></p>
                    <?php endif; ?>

                    <?php if($description) : ?>
                        <div class="application__description">
                            <?php echo $description; ?>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="application__footer">
                    <div class="application__files">
                        <?php if(have_rows('files')): while(have_rows('files')): the_row(); ?>
                            <?php $file = get_sub_field('file'); if($file) : ?>
                                <a href="<?php echo $file['url']; ?>" class="application__file" target="_blank">
                                    <?php get_template_part('svg/icon-file'); ?>
                                    <span class="application__file-title"><?php echo $file['title']; ?></span>
                                </a>
                            <?php endif; ?>
                    <?php endwhile; endif; ?>
                </div>
            </article>

        <?php endwhile; wp_reset_postdata(); else : ?>

            <div class="copy copy-2">
                <p>No pending applications found.</p>
            </div>
        
    </section>

<?php endif; ?>