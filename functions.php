<?php

if (!class_exists('initChildTheme')) {

    class initChildTheme
    {
        // Instance
        private static $instance = null;

        // Version of theme
        private $version;

        // Slug for prefixing assets, hooks
        private $slug = 'init-child-theme';

        // Get instance
        public static function get_instance()
        {
            if (null === self::$instance) {
                self::$instance = new self();
            }
            return self::$instance;
        }

        // Constructor
        private function __construct()
        {
            $this->version = wp_get_theme()->get('Version');
            $this->setup_hooks();
        }

        // Setup hooks
        private function setup_hooks()
        {
            add_action('wp_enqueue_scripts', [$this, 'enqueue_scripts']);
            add_action('after_setup_theme', [$this, 'theme_support']);
            add_action('after_setup_theme', [$this, 'register_menus']);
            // add_action('after_setup_theme', [$this, 'use_classic_templates']);
            add_action('elementor/widgets/register', [$this, 'register_oembed_widget']);
            add_action('init', [$this, 'custom_rewrite_product']);
            add_filter('query_vars', [$this, 'custom_query_vars']);
            add_filter('template_include', [$this, 'load_single_product_template']);
        }

        // Enqueue scripts and styles
        public function enqueue_scripts()
        {
            wp_enqueue_style(
                $this->slug . '-style',
                get_stylesheet_directory_uri() . '/style.css',
                [],
                $this->version
            );

            wp_enqueue_style(
                $this->slug . '-custom',
                get_stylesheet_directory_uri() . '/dist/css/custom.css',
                [],
                $this->version
            );

            // Swiper CSS
            wp_enqueue_style('swiper-css', 'https://unpkg.com/swiper/swiper-bundle.min.css', [], null);
            // Swiper JS
            wp_enqueue_script('swiper-js', 'https://unpkg.com/swiper/swiper-bundle.min.js', [], null, true);

            wp_enqueue_script(
                $this->slug . '-script',
                get_stylesheet_directory_uri() . '/dist/js/bundle.js',
                [],
                $this->version,
                true
            );

        }

        // Add theme support
        public function theme_support()
        {
            // add_theme_support('post-thumbnails');
        }

        public function register_menus()
        {
            register_nav_menus([
                'primary-nav' => __('Primary Menu', domain: 'init-child-theme'),
                'second-nav' => __('Secondary Menu', domain: 'init-child-theme'),
            ]);
        }

        // Register Elementor Widgets
        function register_oembed_widget($widgets_manager)
        {
            if (defined('ELEMENTOR_PATH') && class_exists('Elementor\Widget_Base')) {
                require_once(__DIR__ . '/elementor/widgets/header-banner-widget.php');
                $widgets_manager->register(new \Elementor_Header_Banner_Widget());
            }
        }

        // Product Detail
        function custom_rewrite_product()
        {
            add_rewrite_rule(
                '^product/([0-9]+)/?',
                'index.php?single_product_id=$matches[1]',
                'top'
            );
        }

        function custom_query_vars($vars)
        {
            $vars[] = 'single_product_id';
            return $vars;
        }

        function load_single_product_template($template)
        {
            if (get_query_var('single_product_id')) {
                return locate_template('single-product.php');
            }
            return $template;
        }

    }

    // initialize the child theme
    initChildTheme::get_instance();
}