<?php
function propwood_assets() {
  wp_enqueue_style('bootstrap', 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css');
  wp_enqueue_style('swiper', 'https://cdn.jsdelivr.net/npm/swiper@11.1.14/swiper-bundle.min.css', array(), '11.1.14');
  wp_enqueue_style('propwood-fonts', 'https://fonts.googleapis.com/css2?family=Manrope:wght@400;600;700&family=Playfair+Display:wght@400;500&display=swap');
  wp_enqueue_style('propwood-style', get_stylesheet_uri(), array('bootstrap'), '1.1');
//   wp_enqueue_script('propwood-main', get_template_directory_uri() . '/js/main.js', array('bootstrap'), '1.1', true);

    

  wp_enqueue_script('bootstrap', 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js', array(), '5.3.3', true);
  wp_enqueue_script('propwood-main', get_template_directory_uri() . '/js/main.js', array('bootstrap'), '1.0', true);
  wp_enqueue_script('propwood-main', get_template_directory_uri() . '/js/main.js', array('bootstrap', 'swiper'), '1.2', true);
  }
add_action('wp_enqueue_scripts', 'propwood_assets');
