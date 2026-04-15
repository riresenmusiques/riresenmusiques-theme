<?php
add_action('wp_enqueue_scripts', function() {
    wp_enqueue_style(
        'tt4-child-style',
        get_stylesheet_uri(),
        [],
        wp_get_theme()->get('Version')
    );
});



//logo
add_action('after_setup_theme', function () {
    add_theme_support('custom-logo', [
        'height'      => 120,
        'width'       => 400,
        'flex-height' => true,
        'flex-width'  => true,
    ]);
});