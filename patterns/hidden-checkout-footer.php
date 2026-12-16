<?php
/**
 * Title: Checkout footer
 * Slug: dukaan/hidden-checkout-footer
 * Categories: dukaan
 * Inserter: no
 * Description: Slim footer for the checkout page with help contacts and policy links, so shoppers are not pulled away from finishing their order.
 *
 * @package Dukaan
 * @since 1.0.0
 */

?>
<!-- wp:group {"tagName":"footer","align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|30","bottom":"var:preset|spacing|30"},"margin":{"top":"0"}},"border":{"top":{"color":"var:preset|color|border","width":"1px","style":"solid"}}},"backgroundColor":"base-2","textColor":"contrast-2","fontSize":"x-small","layout":{"type":"constrained"}} -->
<footer class="wp-block-group alignfull has-contrast-2-color has-base-2-background-color has-text-color has-background has-x-small-font-size" style="border-top-color:var(--wp--preset--color--border);border-top-style:solid;border-top-width:1px;margin-top:0;padding-top:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--30)"><!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide"><!-- wp:paragraph -->
<p><?php echo esc_html__( 'Questions about your order? Call or WhatsApp', 'dukaan' ); ?> <a href="https://wa.me/923000000000">0300 0000000</a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><a href="<?php echo esc_url( home_url( '/shipping/' ) ); ?>"><?php echo esc_html__( 'Shipping', 'dukaan' ); ?></a> · <a href="<?php echo esc_url( home_url( '/returns/' ) ); ?>"><?php echo esc_html__( 'Returns', 'dukaan' ); ?></a> · <a href="<?php echo esc_url( home_url( '/privacy-policy/' ) ); ?>"><?php echo esc_html__( 'Privacy', 'dukaan' ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></footer>
<!-- /wp:group -->
