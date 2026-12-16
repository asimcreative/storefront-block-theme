<?php
/**
 * Title: Store header
 * Slug: dukaan/header
 * Categories: header
 * Block Types: core/template-part/header
 * Viewport width: 1400
 * Description: Announcement bar with delivery and cash on delivery message, then logo, navigation, product search, account and mini cart.
 *
 * @package Dukaan
 * @since 1.0.0
 */

?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Announcement bar', 'Name of a pattern section', 'dukaan' ); ?>"},"align":"full","className":"dukaan-announcement","style":{"spacing":{"padding":{"top":"0.5rem","bottom":"0.5rem"},"margin":{"top":"0","bottom":"0"}}},"backgroundColor":"contrast","textColor":"base","fontSize":"x-small","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull dukaan-announcement has-base-color has-contrast-background-color has-text-color has-background has-x-small-font-size" style="margin-top:0;margin-bottom:0;padding-top:0.5rem;padding-bottom:0.5rem"><!-- wp:paragraph {"align":"center"} -->
<p class="has-text-align-center"><?php echo esc_html__( 'Free delivery on orders over Rs 5,000 · Cash on delivery all over Pakistan · Easy 7-day returns', 'dukaan' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Header', 'Name of the header group', 'dukaan' ); ?>"},"align":"full","className":"dukaan-header","style":{"spacing":{"padding":{"top":"var:preset|spacing|20","bottom":"var:preset|spacing|20"},"margin":{"top":"0"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull dukaan-header" style="margin-top:0;padding-top:var(--wp--preset--spacing--20);padding-bottom:var(--wp--preset--spacing--20)"><!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|10"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group"><!-- wp:site-logo {"width":40,"shouldSyncIcon":false} /-->

<!-- wp:site-title {"level":0} /--></div>
<!-- /wp:group -->

<!-- wp:navigation {"overlayMenu":"mobile","layout":{"type":"flex","justifyContent":"center"},"style":{"spacing":{"blockGap":"var:preset|spacing|40"}}} -->
<!-- wp:navigation-link {"label":"<?php echo esc_attr__( 'Shop', 'dukaan' ); ?>","url":"<?php echo esc_url( home_url( '/shop/' ) ); ?>","kind":"custom","isTopLevelLink":true} /-->

<!-- wp:navigation-link {"label":"<?php echo esc_attr__( 'New arrivals', 'dukaan' ); ?>","url":"<?php echo esc_url( home_url( '/shop/?orderby=date' ) ); ?>","kind":"custom","isTopLevelLink":true} /-->

<!-- wp:navigation-link {"label":"<?php echo esc_attr__( 'Sale', 'dukaan' ); ?>","url":"<?php echo esc_url( home_url( '/shop/?on_sale=1' ) ); ?>","kind":"custom","isTopLevelLink":true} /-->

<!-- wp:navigation-link {"label":"<?php echo esc_attr__( 'Blog', 'dukaan' ); ?>","url":"<?php echo esc_url( home_url( '/blog/' ) ); ?>","kind":"custom","isTopLevelLink":true} /-->
<!-- /wp:navigation -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"right"}} -->
<div class="wp-block-group"><!-- wp:search {"label":"<?php echo esc_attr__( 'Search products', 'dukaan' ); ?>","showLabel":false,"placeholder":"<?php echo esc_attr__( 'Search products…', 'dukaan' ); ?>","width":220,"widthUnit":"px","buttonText":"<?php echo esc_attr__( 'Search', 'dukaan' ); ?>","buttonPosition":"button-inside","buttonUseIcon":true,"query":{"post_type":"product"},"className":"dukaan-header-search","namespace":"woocommerce/product-search"} /-->

<!-- wp:woocommerce/customer-account {"displayStyle":"icon_only","iconStyle":"line","iconClass":"wc-block-customer-account__account-icon"} /-->

<!-- wp:woocommerce/mini-cart {"hasHiddenPrice":true} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
