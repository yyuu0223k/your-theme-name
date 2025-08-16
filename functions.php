<?php 

add_theme_support('post-thumbnails');

function enqueue_custom_scripts() {
    wp_enqueue_style('swiper-css', 'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css');
    wp_enqueue_script('swiper-js', 'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js', array(), null, true);
  }
  add_action('wp_enqueue_scripts', 'enqueue_custom_scripts');
  
  function theme_enqueue_styles() {
    wp_enqueue_style('main-style', get_template_directory_uri() . '/style.css');
    wp_enqueue_style('company-style', get_template_directory_uri() . '/company.css');
  }
  add_action('wp_enqueue_scripts', 'theme_enqueue_styles');
  
 ?>
