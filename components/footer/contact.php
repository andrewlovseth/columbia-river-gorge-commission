<?php

    $footer = get_field('footer', 'options');
    $address = $footer['address'];
    $phone = $footer['phone'];
    $fax = $footer['fax'];
    $email = $footer['email'];

?>

<div class="site-footer__contact">
    <h3 class="footer-nav__header">Contact Info</h3>

    <p><?php echo $address; ?></p>

    <p>Phone:<br/><?php echo $phone; ?></p>

    <p>Fax:<br/><?php echo $fax; ?></p>

    <p><a class="email" href="mailto:<?php echo $email; ?>">Email</a></p>
</div>