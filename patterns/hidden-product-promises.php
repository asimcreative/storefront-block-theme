<?php
/**
 * Title: Product page promises
 * Slug: dukaan/hidden-product-promises
 * Categories: dukaan
 * Inserter: no
 * Description: Short delivery, cash on delivery and returns notes shown under the add to cart button on product pages.
 *
 * @package Dukaan
 * @since 1.0.0
 */

?>
<!-- wp:group {"className":"is-style-dukaan-notice","style":{"spacing":{"padding":{"top":"var:preset|spacing|20","right":"var:preset|spacing|30","bottom":"var:preset|spacing|20","left":"var:preset|spacing|30"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group is-style-dukaan-notice" style="padding-top:var(--wp--preset--spacing--20);padding-right:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--20);padding-left:var(--wp--preset--spacing--30)"><!-- wp:list {"className":"is-style-dukaan-checklist","fontSize":"small"} -->
<ul class="wp-block-list is-style-dukaan-checklist has-small-font-size"><!-- wp:list-item -->
<li><?php echo esc_html__( 'Cash on delivery available across Pakistan', 'dukaan' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php echo esc_html__( 'Delivered in 2 to 4 working days, free over Rs 5,000', 'dukaan' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php echo esc_html__( '7-day easy exchange and returns', 'dukaan' ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:group -->
