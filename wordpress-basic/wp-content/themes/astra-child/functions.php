<?php
/**
 * Astra child Theme functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 * @package Astra child
 * @since 1.0.0
 */

// Define theme version
define('CHILD_THEME_ASTRA_CHILD_VERSION', '1.0.0');

/**
 * Enqueue styles
 */
function child_enqueue_styles() {
    // Parent + Child theme styles
    wp_enqueue_style('astra-child-theme-css', get_stylesheet_directory_uri() . '/style.css', array('astra-theme-css'), CHILD_THEME_ASTRA_CHILD_VERSION, 'all');

    // Google Fonts: Poppins
    wp_enqueue_style('custom-google-fonts', 'https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap', array(), null);

    // Font Awesome
    wp_enqueue_style('font-awesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css', array(), null);

    // Bootstrap CSS
    wp_enqueue_style('bootstrap-css', 'https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css', array(), '5.0.2');

    // Slick Slider (Optional: if using)
    wp_enqueue_style('slick-css', 'https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css', array(), '1.8.1');
    wp_enqueue_style('slick-theme-css', 'https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick-theme.css', array(), '1.8.1');

    // Owl Carousel CSS (✅ NEW - important for your owlCarousel error)
    wp_enqueue_style('owl-carousel-css', 'https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css', array(), '2.3.4');
    wp_enqueue_style('owl-theme-css', 'https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css', array(), '2.3.4');

    // Swiper CSS
    wp_enqueue_style('swiper-css', 'https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.css', array(), '9');

    // Custom CSS
    wp_enqueue_style('custom-style', get_stylesheet_directory_uri() . '/assets/css/custom.css', array(), '1.0');
    wp_enqueue_style('responsive-style', get_stylesheet_directory_uri() . '/assets/css/responsive.css', array(), '1.0');
}
add_action('wp_enqueue_scripts', 'child_enqueue_styles', 15);

/**
 * Enqueue scripts
 */
function child_enqueue_scripts() {
    // jQuery (from WordPress, don't override with CDN)
    wp_enqueue_script('jquery');

    // Bootstrap JS
    wp_enqueue_script('bootstrap-js', 'https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js', array('jquery'), '5.0.2', true);

    // Slick Slider JS
    wp_enqueue_script('slick-js', 'https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js', array('jquery'), '1.8.1', true);

    // Owl Carousel JS
    wp_enqueue_script('owl-carousel-js', 'https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js', array('jquery'), '2.3.4', true);

    // Swiper JS
    wp_enqueue_script('swiper-js', 'https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.js', array(), '9', true);

    // Custom JS
    wp_enqueue_script('custom-js', get_stylesheet_directory_uri() . '/assets/js/custom.js', array('jquery'), '1.0', true);
    wp_enqueue_script('child-script', get_stylesheet_directory_uri() . '/assets/js/script.js', array('jquery', 'owl-carousel-js', 'swiper-js'), '1.0', true);

    // Pass data to JS
    wp_localize_script('child-script', 'my_ajax_object', array(
        'ajax_url' => admin_url('admin-ajax.php'),
        'home_url' => home_url('/')
    ));
}
add_action('wp_enqueue_scripts', 'child_enqueue_scripts', 20);

/**
 * Disable jQuery Migrate if not needed
 */
function remove_jquery_migrate($scripts) {
    if (!is_admin() && isset($scripts->registered['jquery'])) {
        $script = $scripts->registered['jquery'];
        if ($script->deps) {
            $script->deps = array_diff($script->deps, array('jquery-migrate'));
        }
    }
}
add_action('wp_default_scripts', 'remove_jquery_migrate');

/**
 * AJAX Search Handler
 */
add_action('wp_ajax_search_posts', 'search_posts_callback');
add_action('wp_ajax_nopriv_search_posts', 'search_posts_callback');

function search_posts_callback() {
    if (!isset($_GET['term'])) {
        wp_send_json_error('No term parameter');
    }

    $search_term = sanitize_text_field($_GET['term']);

    if (empty($search_term) || strlen($search_term) < 3) {
        wp_send_json_error('Search term too short');
    }

    $args = [
        'post_type' => 'post',
        's' => $search_term,
        'posts_per_page' => 5,
    ];

    $query = new WP_Query($args);
    $results = [];

    if ($query->have_posts()) {
        while ($query->have_posts()) {
            $query->the_post();
            $results[] = [
                'title' => get_the_title(),
                'url' => get_permalink(),
            ];
        }
    }
    wp_reset_postdata();

    wp_send_json_success($results);
}
