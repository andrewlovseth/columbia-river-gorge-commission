<?php

    $commissioners = get_field('commissioners_staff', 'options');
    $featured_image = $commissioners['photo'];
    $title = get_the_title();

    $type = get_field('type');
    if($type['value'] === 'commissioner') {
        $commissioner = get_field('commissioner');

        $term = $commissioner['term'];
        $appointment = $commissioner['appointment'];
        $position = $commissioner['position'];

        if($position) {
            $appointment = $position . ' | ' . $appointment;
        }

        if($term) {
            $subtitle = $appointment . ' | Term: ' . $term;
        } else {
            $subtitle = $appointment;
        }
    }

    if($type['value'] === 'staff') {
        $staff = get_field('staff');    
        $subtitle = $staff['title'];
    }

?>

<div class="page-header">
    <?php if(has_post_thumbnail()): ?>
        <div class="person-photo">
            <?php the_post_thumbnail('medium'); ?>
        </div>
    <?php endif; ?>

    

    <h1 class="page-title">
        <span class="page-title__type"><?php echo $type['label']; ?></span>
        <?php echo $title; ?>
    </h1>
    <h2 class="person-subtitle"><?php echo $subtitle; ?></h2>
</div>