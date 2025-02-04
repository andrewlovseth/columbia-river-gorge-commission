<div class="connect__mailing-list connect__group | group">
    <h3 class="connect__title | group__title no-underline has-icon">
        <?php get_template_part('svg/icon-email'); ?>
        Sign up for our mailing list
    </h3>
    <div class="connect__mailing-list-copy">
        <p>Subscribe to our mailing list to get important news and email updates.</p>
    </div>

    <form 
        hx-post="<?php echo esc_url(home_url('api/mailing-list')); ?>"
        hx-target="#mailing-list-messages"
        hx-swap="innerHTML"
        class="connect__mailing-list-form">

        <input 
            type="text" 
            name="website" 
            style="position: absolute !important; width: 1px !important; height: 1px !important; padding: 0 !important; margin: -1px !important; overflow: hidden !important; clip: rect(0,0,0,0) !important; white-space: nowrap !important; border: 0 !important;"
            tabindex="-1"
            autocomplete="off"
        >
                
        <input 
            class="connect__mailing-list-email" 
            type="email" 
            name="email" 
            placeholder="Email Address" 
            required
        >
        <input class="connect__mailing-list-submit" type="submit" value="Subscribe">
    </form>

    <div id="mailing-list-messages"></div>
</div>