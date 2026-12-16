<?php
/**
 * Title: No products found
 * Slug: dukaan/hidden-no-products
 * Categories: dukaan
 * Inserter: no
 * Description: Message, product search and a shop link shown when a product archive or search has no results.
 *
 * @package Dukaan
 * @since 1.0.0
 */

?>
<!-- wp:group {"className":"is-style-dukaan-panel","style":{"spacing":{"padding":{"top":"var:preset|spacing|50","right":"var:preset|spacing|40","bottom":"var:preset|spacing|50","left":"var:preset|spacing|40"},"blockGap":"var:preset|spacing|30"}},"layout":{"type":"constrained","contentSize":"560px"}} -->
<div class="wp-block-group is-style-dukaan-panel" style="padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--40)"><!-- wp:heading {"textAlign":"center","fontSize":"large"} -->
<h2 class="wp-block-heading has-text-align-center has-large-font-size"><?php echo esc_html__( 'No products found', 'dukaan' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center","textColor":"contrast-2"} -->
<p class="has-text-align-center has-contrast-2-color has-text-color"><?php echo esc_html__( 'Try a shorter search term, check the spelling or browse all products.', 'dukaan' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:search {"label":"<?php echo esc_attr__( 'Search products', 'dukaan' ); ?>","showLabel":false,"placeholder":"<?php echo esc_attr__( 'Search products…', 'dukaan' ); ?>","buttonText":"<?php echo esc_attr__( 'Search', 'dukaan' ); ?>","query":{"post_type":"product"},"namespace":"woocommerce/product-search"} /-->

<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/shop/' ) ); ?>"><?php echo esc_html__( 'Browse all products', 'dukaan' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->
