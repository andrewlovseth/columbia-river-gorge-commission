<?php
    if(is_page() || is_single()) {
        $title = get_the_title();
    } else if(get_post_type() === 'post') {
        $title = 'News & Announcements';
    } else if(is_archive()) {
        $title = post_type_archive_title('', false);
    }
?>

<div class="page-header">
    <?php if(has_post_thumbnail()): ?>
        <div class="page__featured-image">
            <?php the_post_thumbnail(); ?>
        </div>
    <?php else: ?>
        <div class="page__featured-image empty">
            <p>Add a featured image to this page</p>
        </div>
    <?php endif; ?>

    <h1 class="page-title"><?php echo $title; ?></h1>
</div>