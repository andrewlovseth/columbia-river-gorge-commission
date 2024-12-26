<li class="search-container admin-nav__list-item | header-nav__list-item">
    <a href="#" class="search-toggle js-search-toggle">
        <?php get_template_part('svg/icon-search'); ?>
        Search
    </a>

    <div class="search-modal">
        <div class="search-close js-search-close">
            <?php get_template_part('svg/icon-close'); ?>
        </div>
    
        <?php get_search_form(); ?>
    </div>
</li>