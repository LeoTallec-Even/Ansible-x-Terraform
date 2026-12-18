<?php
add_action('after_setup_theme', function () {
    add_theme_support('title-tag');
});

add_action('wp_enqueue_scripts', function () {
    wp_enqueue_style('nohaic', get_stylesheet_uri(), [], wp_get_theme()->get('Version'));
    wp_enqueue_script('nohaic', get_template_directory_uri() . '/gloire.js', [], wp_get_theme()->get('Version'), true);
});
