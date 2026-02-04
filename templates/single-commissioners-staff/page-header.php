<?php

    $commissioners = get_field('commissioners_staff', 'options');
    $featured_image = $commissioners['photo'];
    $title = get_the_title();

    $email = get_field('email');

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
        $phone = $staff['phone'];
    }

    $committees = get_the_terms(get_the_ID(), 'committee');

?>

<div class="page-header">
    <?php if(has_post_thumbnail()): ?>
        <figure class="person-photo">
            <?php the_post_thumbnail('medium'); ?>
            <?php $caption = get_the_post_thumbnail_caption(); ?>
            <?php if($caption): ?>
                <figcaption class="person-photo__caption"><?php echo $caption; ?></figcaption>
            <?php endif; ?>
        </figure>
    <?php endif; ?>

    <h1 class="page-title">
        <span class="page-title__type"><?php echo $type['label']; ?></span>
        <?php echo $title; ?>
    </h1>
    
    <h2 class="person-subtitle"><?php echo $subtitle; ?></h2>

    <?php if($committees): ?>
        <div class="person-committees">
            <span class="person-committees__label">Member of:</span>
            <?php foreach($committees as $committee): ?>
                <span class="person-committees__item"><?php echo $committee->name; ?></span>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <?php if($email): ?>
        <div class="person-email">
            <a class="person-email__link" href="mailto:<?php echo $email; ?>"><?php echo $email; ?></a>
        </div>
    <?php endif; ?>

    <?php if($type['value'] === 'staff' && $phone): ?>
        <div class="person-phone">
            <a class="person-phone__link" href="tel:<?php echo $phone; ?>"><?php echo $phone; ?></a>
        </div>
    <?php endif; ?>
</div>