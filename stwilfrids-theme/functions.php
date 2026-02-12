<?php
if (!defined('ABSPATH')) { exit; }

function stwilfrids_theme_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', ['search-form', 'gallery', 'caption']);
    register_nav_menus([
        'primary' => __('Primary Menu', 'stwilfrids-theme'),
        'footer'  => __('Footer Menu', 'stwilfrids-theme'),
    ]);
}
add_action('after_setup_theme', 'stwilfrids_theme_setup');

function stwilfrids_enqueue_assets() {
    wp_enqueue_style('stwilfrids-style', get_stylesheet_uri(), [], '1.0.0');
}
add_action('wp_enqueue_scripts', 'stwilfrids_enqueue_assets');

function stwilfrids_get_option($key, $default = '') {
    $settings = get_option('stwilfrids_settings', []);
    return $settings[$key] ?? $default;
}

function stwilfrids_breadcrumbs() {
    echo '<nav class="breadcrumbs" aria-label="Breadcrumb"><a href="' . esc_url(home_url('/')) . '">Home</a>';
    if (!is_front_page()) {
        echo ' / <span>' . esc_html(get_the_title()) . '</span>';
    }
    echo '</nav>';
}

function stwilfrids_main_navigation_fallback() {
    $items = [
        'Home' => home_url('/'),
        'Plan a Visit' => home_url('/plan-a-visit/'),
        'About' => home_url('/about/'),
        'Sermons' => get_post_type_archive_link('sermon') ?: home_url('/sermons/'),
        'Events' => get_post_type_archive_link('event') ?: home_url('/events/'),
        'Ministries' => get_post_type_archive_link('ministry') ?: home_url('/ministries/'),
        'Notices' => home_url('/category/notices/'),
        'Live' => home_url('/live/'),
        'Giving' => home_url('/giving/'),
        'Contact' => home_url('/contact/'),
    ];
    echo '<ul>';
    foreach ($items as $label => $url) {
        echo '<li><a href="' . esc_url($url) . '">' . esc_html($label) . '</a></li>';
    }
    echo '</ul>';
}
