<?php if(have_rows('notices', 'options')): ?>
    <section class="notices | content-grid">    
        <?php while(have_rows('notices', 'options')) : the_row(); ?>

            <?php if( get_row_layout() == 'basic' ): ?>

                <?php 
                    $date = get_sub_field('date');
                    $copy = get_sub_field('copy');     
                ?>
                <div class="notice notice__basic">
                    <?php if($date): ?>
                        <span class="notice__date"><?php echo $date; ?></span>
                    <?php endif; ?>

                    <?php if($copy): ?> 
                        <div class="notice__copy | copy copy-3">
                            <?php echo $copy; ?>
                        </div>
                    <?php endif; ?>
                </div>

            <?php endif; ?>

        <?php endwhile; ?>
    </section>
<?php endif; ?>