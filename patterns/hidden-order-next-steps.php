<?php
/**
 * Title: Order next steps
 * Slug: dukaan/hidden-order-next-steps
 * Categories: dukaan
 * Inserter: no
 * Description: What happens after an order is placed: confirmation call, dispatch and cash on delivery, with a link back to the shop.
 *
 * @package Dukaan
 * @since 1.0.0
 */

?>
<!-- wp:group {"align":"wide","className":"is-style-dukaan-panel","style":{"spacing":{"padding":{"top":"var:preset|spacing|40","right":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var:preset|spacing|40"},"margin":{"top":"var:preset|spacing|50"},"blockGap":"var:preset|spacing|30"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide is-style-dukaan-panel" style="margin-top:var(--wp--preset--spacing--50);padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40)"><!-- wp:heading {"fontSize":"large"} -->
<h2 class="wp-block-heading has-large-font-size"><?php echo esc_html__( 'What happens next', 'dukaan' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:list {"ordered":true,"className":"is-style-dukaan-checklist"} -->
<ol class="wp-block-list is-style-dukaan-checklist"><!-- wp:list-item -->
<li><?php echo esc_html__( 'We call or WhatsApp you to confirm the order and delivery address.', 'dukaan' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php echo esc_html__( 'Your parcel is packed and handed to the courier, usually within one working day. You receive the tracking number by SMS.', 'dukaan' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php echo esc_html__( 'If you chose cash on delivery, keep the order total ready for the rider.', 'dukaan' ); ?></li>
<!-- /wp:list-item --></ol>
<!-- /wp:list -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/shop/' ) ); ?>"><?php echo esc_html__( 'Continue shopping', 'dukaan' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->
