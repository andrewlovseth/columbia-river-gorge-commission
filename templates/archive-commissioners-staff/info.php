<?php
    $commissioners = get_field('commissioners_staff', 'options');
    $copy = $commissioners['copy'];
?>

<section class="commissioners-info">
    <div class="copy copy-2 flow default-content">
        <?php echo $copy; ?>
    </div>
</section>