<?php
/**
 * Title: Primary Nav
 * Slug: childtheme/primary-nav
 * Categories: footer
 */
?>

<ul
    class="main-nav fixed top-0 right-0 z-50 h-full w-full bg-white text-black duration-500 transition-transform translate-x-full px-6 py-8 [&_li]:mr-3 lg:flex flex-row lg:[&_li]:mr-6 [&_li]:last:mr-0 lg:relative lg:top-auto lg:right-auto lg:translate-x-0 lg:w-auto lg:h-auto lg:bg-transparent lg:text-black lg:p-0">
    <?php
    wp_nav_menu(
        array(
            'container' => '',
            'items_wrap' => '%3$s',
            'theme_location' => 'primary-nav',
            'link_before' => '',
            'link_after' => '',
        )
    );
    ?>
</ul>