<?php

/*
	Enqueue Styles & Scripts
*/


// Enqueue custom styles and scripts
function bearsmith_enqueue_styles_and_scripts() {
    wp_enqueue_style( 'main-css', get_stylesheet_directory_uri() . '/style.css');
    wp_enqueue_script( 'htmx', 'https://unpkg.com/htmx.org@2.0.3', array(), '2.0.3', true );
    wp_enqueue_script( 'main-js', get_stylesheet_directory_uri() . '/js/main.js');
}
add_action('wp_enqueue_scripts', 'bearsmith_enqueue_styles_and_scripts');

// Add SRI hash to HTMX script
add_filter('script_loader_tag', 'add_sri_to_htmx', 10, 3);
function add_sri_to_htmx($tag, $handle, $src) {
    if ('htmx' === $handle) {
        $tag = '<script src="' . esc_url($src) . '" integrity="sha384-0895/pl2MU10Hqc6jd4RvrthNlDiE9U1tWmX7WRESftEDRosgxNsQG/Ze9YMRzHq" crossorigin="anonymous"></script>';
    }
    return $tag;
}

// Add module type to main JS
add_filter('script_loader_tag', 'add_module_to_my_script', 10, 3);
function add_module_to_my_script($tag, $handle, $src) {
    if ('main-js' === $handle) {
        $tag = '<script type="module" src="' . esc_url($src) . '"></script>';
    }

    return $tag;
}