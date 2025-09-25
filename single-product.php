<?php wp_head(); ?>
<?php block_template_part('header'); ?>

<main class="single-product max-w-[1280px] mx-auto bg-white rounded-[12px] my-8 p-8 lg:py-16 lg:px-10">
    <?php
    $product_id = get_query_var('single_product_id');
    $api_url = "https://dummyjson.com/products/$product_id";

    $response = wp_remote_get($api_url);
    $product = null;

    if (!is_wp_error($response)):
        $product = json_decode(wp_remote_retrieve_body($response));
    endif;
    ?>

    <?php if ($product): ?>
        <article id="product-<?php echo esc_attr($product->id); ?>">
            <div class="font-bold capitalize mb-5">Category: <?php echo esc_html($product->category); ?>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <!-- Product Gallery -->

                <div class="product-gallery">
                    <!-- Main Swiper -->
                    <div class="swiper main-swiper !h-auto w-full">
                        <div class="swiper-wrapper !h-auto w-full">
                            <?php foreach ($product->images as $img): ?>
                                <div class="swiper-slide !h-auto w-full rounded">
                                    <img src="<?php echo esc_url($img); ?>" class="object-cover w-full rounded" alt="">
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Thumbnails -->
                    <div thumbsSlider="" class="swiper mySwiper thumbs-swiper mt-4 !h-auto w-full">
                        <div class="swiper-wrapper !h-auto w-full">
                            <?php foreach ($product->images as $img): ?>
                                <div class="swiper-slide opacity-60 !w-[80px] !h-[80px] cursor-pointer">
                                    <img src="<?php echo esc_url($img); ?>"
                                        class="w-[80px] h-[80px] object-cover border rounded" alt="">
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>


                <!-- Product Details -->
                <div class="product-details">
                    <h1 class="heading-lv-1 font-bold"><?php echo esc_html($product->title); ?></h1>
                    <p class="mb-4">
                        <span
                            class="heading-lv-1 text-secondary mb-4 mr-4">$<?php echo esc_html(($product->price)); ?></span>
                        <span class="text-red-500 font-bold"><?php echo esc_html(round($product->discountPercentage)); ?>%
                            Off</span>
                    </p>
                    <p class="font-medium"><?php echo esc_html($product->description); ?></p>
                </div>
            </div>
        </article>

        <?php
        // Related products
        $related_api = "https://dummyjson.com/products/category/" . urlencode($product->category) . "?limit=3";
        $related_res = wp_remote_get($related_api);
        if (!is_wp_error($related_res)):
            $related = json_decode(wp_remote_retrieve_body($related_res));
        endif;
        ?>

        <?php if (!empty($related->products)): ?>
            <div class="w-full h-[2px] bg-gray-100 mt-10 mb-8"></div>
            <div class=" related-products">
                <h2 class="heading-lv-1 font-semibold mb-4 text-center lg:mb-8">Related Products</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    <?php foreach ($related->products as $rp): ?>
                        <?php if ($rp->id == $product->id)
                            continue; ?>

                        <div
                            class="elementor-product-gallery-item bg-custom-foreground p-4 rounded-[12px] md:p-6 shadow-xl mb-4 md:mb-0">
                            <img src="<?php echo esc_url($rp->thumbnail); ?>" alt="<?php echo esc_html($rp->title); ?>"
                                loading="lazy" class="mb-3" />
                            <h3 class="heading-lv-4 font-bold mb-3"><?php echo esc_html($rp->title); ?></h3>
                            <p class="line-clamp-3 mb-3"><?php echo esc_html($rp->description); ?></p>
                            <div class="flex flex-row justify-between items-center mb-3">
                                <p class="heading-lv-2 text-secondary">$<?php echo esc_html($rp->price); ?></p>
                                <p class="text-red-500 font-bold"><?php echo esc_html(round($rp->discountPercentage)); ?>% Off
                                </p>
                            </div>

                            <a href="/product/<?php echo esc_html(text: $rp->id) ?>"
                                class="elementor-product-gallery-item-view block bg-custom-secondary !text-white text-center border-custom-secondary border-[2px] py-2 px-4 rounded-[8px] font-medium transition-all duration-500 ease-in-out hover:bg-transparent hover:!text-custom-secondary ">View
                                Product</a>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

    <?php else: ?>
        <p>Product not found.</p>
    <?php endif; ?>
</main>

<?php block_template_part('footer'); ?>
<?php wp_footer(); ?>
</body>

</html>