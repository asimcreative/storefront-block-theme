<?php
/**
 * Title: 404 content
 * Slug: dukaan/hidden-404
 * Categories: dukaan
 * Inserter: no
 * Description: Content for the 404 template: a short message, product search and links back to the shop and homepage.
 *
 * @package Dukaan
 * @since 1.0.0
 */

?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Not found', 'Name of the 404 content group', 'dukaan' ); ?>"},"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"constrained","contentSize":"620px"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"is-style-dukaan-eyebrow"} -->
<p class="is-style-dukaan-eyebrow"><?php echo esc_html__( 'Error 404', 'dukaan' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"fontSize":"display"} -->
<h1 class="wp-block-heading has-display-font-size"><?php echo esc_html__( 'This page is out of stock.', 'dukaan' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"contrast-2","fontSize":"large"} -->
<p class="has-contrast-2-color has-text-color has-large-font-size"><?php echo esc_html__( 'The page you are looking for has moved or no longer exists. Search our products, or keep browsing the shop.', 'dukaan' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:search {"label":"<?php echo esc_attr__( 'Search products', 'dukaan' ); ?>","showLabel":false,"placeholder":"<?php echo esc_attr__( 'Search products…', 'dukaan' ); ?>","buttonText":"<?php echo esc_attr__( 'Search', 'dukaan' ); ?>","query":{"post_type":"product"},"namespace":"woocommerce/product-search","style":{"spacing":{"margin":{"top":"var:preset|spacing|30"}}}} /-->

<!-- wp:buttons {"style":{"spacing":{"margin":{"top":"var:preset|spacing|30"}}}} -->
<div class="wp-block-buttons" style="margin-top:var(--wp--preset--spacing--30)"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/shop/' ) ); ?>"><?php echo esc_html__( 'Continue shopping', 'dukaan' ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo esc_html__( 'Go to the homepage', 'dukaan' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->
