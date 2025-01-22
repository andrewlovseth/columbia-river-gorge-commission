<?php 

    $phone = get_field('phone');
    $fax = get_field('fax');
    $email = get_field('email');
    $address = get_field('address');

?>

<div class="contact__info | copy copy-3">
    <?php if($phone): ?>
        <div class="contact__item">
            <h4 class="contact__header">Phone</h4>
            <a class="contact__link" href="tel:<?php echo $phone; ?>"><?php echo $phone; ?></a>
        </div>
    <?php endif; ?> 

    <?php if($fax): ?>
        <div class="contact__item">
            <h4 class="contact__header">Fax</h4>
            <a class="contact__link" href="tel:<?php echo $fax; ?>"><?php echo $fax; ?></a>
        </div>
    <?php endif; ?> 



    <?php if($email): ?>
        <div class="contact__item">
            <h4 class="contact__header">Email</h4>
            <a class="contact__link" href="mailto:<?php echo $email; ?>"><?php echo $email; ?></a>
        </div>
    <?php endif; ?>          

    <?php if($address): ?>
        <div class="contact__item">
            <h4 class="contact__header">Address</h4>
            <p class="contact__address"><?php echo $address; ?></p>
        </div>
    <?php endif; ?>

</div>