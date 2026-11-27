<?php
/**
 * The Template for displaying product archives, including the main shop page which is a post type archive
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/archive-product.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 8.6.0
 */

defined( 'ABSPATH' ) || exit;

get_header( 'shop' );

$is_pulp_category  = is_product_category( 'fruit-pulp' );
$is_dried_category = is_product_category( 'dried-fruits' );
$pulp_category     = get_term_by( 'slug', 'fruit-pulp', 'product_cat' );
$dried_category    = get_term_by( 'slug', 'dried-fruits', 'product_cat' );
?>
<div class="flex flex-col h-screen">
<div class="max-w-screen-xxl m-auto py-16 flex-grow text-white">
<h1
	style="font-family: abril-fatface"
	class="text-center text-white text-5xl font-semibold"
>
<?php
if ( $is_pulp_category ) {
	echo 'FRUIT PULP';
} elseif ( $is_dried_category ) {
	echo 'DRIED FRUITS';
} elseif ( is_product_category() ) {
	echo esc_html( single_term_title( '', false ) );
} else {
	echo 'OUR PRODUCTS';
}
?>
</h1>
<nav class="flex flex-col lg:flex-row justify-center gap-4 mt-6" aria-label="Catégories de produits">
	<?php if ( $pulp_category ) : ?>
		<a class="text-[#EFC897] hover:underline" href="<?php echo esc_url( get_term_link( $pulp_category ) ); ?>"><?php echo esc_html( $pulp_category->name ); ?></a>
	<?php endif; ?>
	<?php if ( $dried_category ) : ?>
		<a class="text-[#EFC897] hover:underline" href="<?php echo esc_url( get_term_link( $dried_category ) ); ?>"><?php echo esc_html( $dried_category->name ); ?></a>
	<?php endif; ?>
</nav>
<div
	style="font-family: nexa"
	class="text-white p-6 lg:mx-20 mx-2 mt-12 bg-[#131313]/50"
>
	<?php if ( $is_pulp_category ) : ?>
		<h2 class="text-[#EFC897] font-extrabold text-3xl">FRUIT PULP</h2>
		<p class="pt-8 text-xl" style="font-family: nexa-light">
			Frozen fruit pulp is an unfermented, undiluted product, neither concentrated nor diluted, 
			obtained from the edible inner part that, in most cases, covers the seeds of the fruit. Our fruits are 
			selected according to the highest quality standards to guarantee a 100% fresh, natural, and healthy product. 
			Click on the images to learn more about our products.
		</p>
	<?php elseif ( $is_dried_category ) : ?>
		<h2 class="text-[#EFC897] font-extrabold text-3xl">DRIED FRUITS</h2>
		<p class="pt-8 text-xl" style="font-family: nexa-light">Discover our selection of dried fruits. Click on a product to learn more.</p>
	<?php endif; ?>
	<br/>
	<?php if ( $is_pulp_category ) : ?>
		<p class="text-[#EFC897] font-extrabold">The minimum order for the Lyon region is 3 products. For the rest of Europe, it is 6 products.</p>
		<p class="text-[#EFC897] font-extrabold">The maximum order is 25 products.</p>
	<?php elseif ( $is_dried_category ) : ?>
		<p class="mt-6 text-xl" style="font-family: nexa-light">
			Free delivery in Lyon and surrounding areas for orders over €20. For the rest of France, 
			free delivery for orders over €75. Business customers? Shipping to other countries? 
			Don't hesitate to contact us
			<a href="https://aumaru.com.co/contact/"  class="text-[#EFC897] underline" target="_blank" rel="noopener noreferrer">here</a>.
		</p>
	<?php endif; ?>
	<?php if ( $is_pulp_category ) : ?>
		<p class="mt-6 text-xl" style="font-family: nexa-light">
			To view the nutritional information for each product, please click on the corresponding product.
		</p>
	<?php endif; ?>
</div>
<?php

/**
 * Hook: woocommerce_before_main_content.
 *
 * @hooked woocommerce_output_content_wrapper - 10 (outputs opening divs for the content)
 * @hooked woocommerce_breadcrumb - 20
 * @hooked WC_Structured_Data::generate_website_data() - 30
 */
do_action( 'woocommerce_before_main_content' );
?>

<?php
/**
 * Hook: woocommerce_shop_loop_header.
 *
 * @since 8.6.0
 *
 * @hooked woocommerce_product_taxonomy_archive_header - 10
 */
do_action( 'woocommerce_shop_loop_header' );

if ( woocommerce_product_loop() ) {

	/**
	 * Hook: woocommerce_before_shop_loop.
	 *
	 * @hooked woocommerce_output_all_notices - 10
	 * @hooked woocommerce_result_count - 20
	 * @hooked woocommerce_catalog_ordering - 30
	 */
	do_action( 'woocommerce_before_shop_loop' );

	woocommerce_product_loop_start();

	if ( wc_get_loop_prop( 'total' ) ) {
		while ( have_posts() ) {
			the_post();

			/**
			 * Hook: woocommerce_shop_loop.
			 */
			do_action( 'woocommerce_shop_loop' );

			wc_get_template_part( 'content', 'product' );
		}
	}

	woocommerce_product_loop_end();

	/**
	 * Hook: woocommerce_after_shop_loop.
	 *
	 * @hooked woocommerce_pagination - 10
	 */
	do_action( 'woocommerce_after_shop_loop' );
} else {
	/**
	 * Hook: woocommerce_no_products_found.
	 *
	 * @hooked wc_no_products_found - 10
	 */
	do_action( 'woocommerce_no_products_found' );
}

/**
 * Hook: woocommerce_after_main_content.
 *
 * @hooked woocommerce_output_content_wrapper_end - 10 (outputs closing divs for the content)
 */
do_action( 'woocommerce_after_main_content' );

/**
 * Hook: woocommerce_sidebar.
 *
 * @hooked woocommerce_get_sidebar - 10
 */
do_action( 'woocommerce_sidebar' );


?>
</div>
<?php get_footer( 'shop' ); ?>
</div>
<?php
