<?php
/**
 * Title: Second Nav
 * Slug: childtheme/second-nav
 * Categories: footer
 */
?>

<div class="second-nav-container md:ml-2">
    <ul class="second-nav-list [&_li]:mr-3 [&_li]:last:mr-0 md:flex md:flex-row lg:[&_li]:mr-6">
        <?php
        wp_nav_menu(
            array(
                'container' => '',
                'items_wrap' => '%3$s',
                'theme_location' => 'second-nav',
                'link_before' => '',
                'link_after' => '',
            )
        );
        ?>
    </ul>
</div>