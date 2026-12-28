<?php
function propwood_assets() {
  wp_enqueue_style('bootstrap', 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css');
  wp_enqueue_style('swiper', 'https://cdn.jsdelivr.net/npm/swiper@11.1.14/swiper-bundle.min.css', array(), '11.1.14');
  wp_enqueue_style('propwood-fonts', 'https://fonts.googleapis.com/css2?family=Manrope:wght@400;600;700&family=Playfair+Display:wght@400;500&display=swap');
  wp_enqueue_style('propwood-style', get_stylesheet_uri(), array('bootstrap'), '1.1');
  wp_enqueue_script('bootstrap', 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js', array(), '5.3.3', true);
  wp_enqueue_script('swiper', 'https://cdn.jsdelivr.net/npm/swiper@11.1.14/swiper-bundle.min.js', array(), '11.1.14', true);
  wp_enqueue_script('propwood-main', get_template_directory_uri() . '/js/main.js', array('bootstrap', 'swiper'), '1.2', true);
  }
add_action('wp_enqueue_scripts', 'propwood_assets');



// Classic editor (title on top, Publish box on the right) for ALL pages
add_filter('use_block_editor_for_post_type', function ($use_block_editor, $post_type) {
  if ($post_type === 'page') return false;
  return $use_block_editor;          // posts and other types keep the block editor
}, 10, 2);


// function my_page_styles() {
//     if ( is_page( 'homepage-2' ) ) {
//         $file = '/css/new-page.css';

//         wp_enqueue_style(
//             'new-page-style',
//             get_stylesheet_directory_uri() . $file,
//             array(),
//             filemtime( get_stylesheet_directory() . $file )  
//         );
//     }
// }
// add_action( 'wp_enqueue_scripts', 'my_page_styles', 20 );




function my_page_styles() {
    if ( is_page( 'homepage-2' ) ) {

        // Remove the theme's style.css on this page only
        $main_css = get_stylesheet_uri();
        $styles   = wp_styles();

        foreach ( $styles->queue as $handle ) {
            $src = isset( $styles->registered[ $handle ] ) ? $styles->registered[ $handle ]->src : '';

            if ( $src && strtok( $src, '?' ) === $main_css ) {
                wp_dequeue_style( $handle );
            }
        }

        // Load only the new page CSS
        $file = '/css/new-page.css';

        wp_enqueue_style(
            'new-page-style',
            get_stylesheet_directory_uri() . $file,
            array(),
            filemtime( get_stylesheet_directory() . $file )
        );
    }
}
add_action( 'wp_enqueue_scripts', 'my_page_styles', 100 );

 
