<div class="page-body default-content | copy copy-2 flow">
    <?php if(have_posts()): while(have_posts()): the_post(); ?>
        <?php the_content(); ?>
    <?php endwhile; endif; ?>
</div>