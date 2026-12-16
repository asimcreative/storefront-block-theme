<?php
/**
 * Title: Shop by category
 * Slug: dukaan/categories-grid
 * Categories: dukaan, featured
 * Keywords: categories, collections, departments, grid, shop
 * Viewport width: 1400
 * Description: Four linked category tiles with illustrations. Point each link at one of your product categories.
 *
 * @package Dukaan
 * @since 1.0.0
 */

$dukaan_categories = array(
	array(
		'slug'  => 'clothing',
		'image' => 'category-clothing.svg',
		'title' => __( 'Clothing', 'dukaan' ),
		'text'  => __( 'Kurtas, tees and everyday basics', 'dukaan' ),
	),
	array(
		'slug'  => 'footwear',
		'image' => 'category-footwear.svg',
		'title' => __( 'Footwear', 'dukaan' ),
		'text'  => __( 'Chappals, sneakers and khussas', 'dukaan' ),
	),
	array(
		'slug'  => 'home-living',
		'image' => 'category-home.svg',
		'title' => __( 'Home and living', 'dukaan' ),
		'text'  => __( 'Lamps, cushions and kitchen finds', 'dukaan' ),
	),
	array(
		'slug'  => 'beauty',
		'image' => 'category-beauty.svg',
		'title' => __( 'Beauty and care', 'dukaan' ),
		'text'  => __( 'Skincare, fragrance and gift sets', 'dukaan' ),
	),
);
?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Shop by category', 'Name of a pattern section', 'dukaan' ); ?>"},"tagName":"section","align":"full","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|10","margin":{"bottom":"var:preset|spacing|40"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide" style="margin-bottom:var(--wp--preset--spacing--40)"><!-- wp:paragraph {"className":"is-style-dukaan-eyebrow"} -->
<p class="is-style-dukaan-eyebrow"><?php echo esc_html__( 'Browse', 'dukaan' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo esc_html__( 'Shop by category', 'dukaan' ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"grid","columnCount":4,"minimumColumnWidth":"9rem"}} -->
<div class="wp-block-group alignwide"><?php foreach ( $dukaan_categories as $dukaan_category ) : ?><!-- wp:group {"className":"is-style-dukaan-tile","style":{"spacing":{"blockGap":"0","padding":{"top":"0","right":"0","bottom":"0","left":"0"}}},"backgroundColor":"base-2","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-dukaan-tile has-base-2-background-color has-background" style="padding-top:0;padding-right:0;padding-bottom:0;padding-left:0"><!-- wp:image {"aspectRatio":"4/3","scale":"cover","sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/' . $dukaan_category['image'] ) ); ?>" alt="" style="aspect-ratio:4/3;object-fit:cover"/></figure>
<!-- /wp:image -->

<!-- wp:group {"style":{"spacing":{"blockGap":"0.25rem","padding":{"top":"var:preset|spacing|20","right":"var:preset|spacing|30","bottom":"var:preset|spacing|30","left":"var:preset|spacing|30"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group" style="padding-top:var(--wp--preset--spacing--20);padding-right:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--30);padding-left:var(--wp--preset--spacing--30)"><!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><a href="<?php echo esc_url( home_url( '/product-category/' . $dukaan_category['slug'] . '/' ) ); ?>"><?php echo esc_html( $dukaan_category['title'] ); ?></a></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"contrast-2","fontSize":"small"} -->
<p class="has-contrast-2-color has-text-color has-small-font-size"><?php echo esc_html( $dukaan_category['text'] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<?php endforeach; ?></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
