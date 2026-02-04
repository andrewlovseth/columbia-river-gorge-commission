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
    <?php if(get_post_type() === 'commissioners-staff'): ?>
        <?php
            $commissioners = get_field('commissioners_staff', 'options');
            $featured_image = $commissioners['photo'];
        ?>
        <figure class="page__featured-image">
            <?php echo wp_get_attachment_image($featured_image['ID'], 'full'); ?>
            <?php if($featured_image['caption']): ?>
                <figcaption class="page__featured-image-caption"><?php echo $featured_image['caption']; ?></figcaption>
            <?php endif; ?>
        </figure>
    <?php elseif(is_home() || (is_archive() && get_post_type() === 'post')): ?>
        <?php $news_image = get_field('news_featured_image', 'news-options'); ?>
        <?php if($news_image): ?>
            <figure class="page__featured-image">
                <?php echo wp_get_attachment_image($news_image['ID'], 'full'); ?>
                <?php if($news_image['caption']): ?>
                    <figcaption class="page__featured-image-caption"><?php echo $news_image['caption']; ?></figcaption>
                <?php endif; ?>
            </figure>
        <?php else: ?>
            <div class="page__featured-image empty">
                <p>Add a featured image in Posts &rarr; News Options</p>
            </div>
        <?php endif; ?>
    <?php elseif(has_post_thumbnail()): ?>
        <figure class="page__featured-image">
            <?php the_post_thumbnail(); ?>
            <?php $caption = get_the_post_thumbnail_caption(); ?>
            <?php if($caption): ?>
                <figcaption class="page__featured-image-caption"><?php echo $caption; ?></figcaption>
            <?php endif; ?>
        </figure>
    <?php else: ?>
        <div class="page__featured-image empty">
            <p>Add a featured image to this page</p>
        </div>
    <?php endif; ?>

    <h1 class="page-title"><?php echo $title; ?></h1>
</div>