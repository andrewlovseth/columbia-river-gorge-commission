<?php
    $biography = get_field('biography');
?>

<section class="person-info">
    <div class="copy copy-2 flow default-content">
        <?php echo $biography; ?>
    </div>

    <div class="back-link">
        <a href="<?php echo home_url('/about/commissioners-and-staff'); ?>" class="button">&larr; Back to Commissioners & Staff</a>
    </div>
</section>