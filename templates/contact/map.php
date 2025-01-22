<?php 

    $map = get_field('map');
    
    if($map):

?>

    <div class="contact__map">
        <?php echo $map; ?>
    </div>

<?php endif; ?>