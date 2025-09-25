<?php
/**
 * Header template for Child Theme
 *
 * This file overrides the parent theme's header.php.
 * Place custom logo, navigation, or any HTML markup here.
 */
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo('charset'); ?>" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
    <?php wp_body_open(); ?>

    <!-- CHILD HEADER LOADED -->
    <header class="site-header bg-white py-8 px-6 text-black flex flex-row items-center justify-between shadow-lg">
        <!-- TODO: Getting Logo from CMS -->
        <a href="/" class="site-logo">
            <img src="/wp-content/themes/childtheme/assets/samples/logo.svg" alt="Site Logo" class="h-4">
        </a>
        <a href="#" class="site-hamburger z-[51] lg:hidden">
            <span class="block h-[1px] w-4 bg-amber-300 transition-all duration-300"></span>
            <span class="block h-[1px] mt-[3px] mb-[3px] w-4 bg-amber-300 transition-all duration-300"></span>
            <span class="block h-[1px] w-4 bg-amber-300 transition-all duration-300"></span>
        </a>

        <!-- wp:pattern {"slug":"childtheme/primary-nav"} /-->
        </div>

        <main id="content" class="site-content">