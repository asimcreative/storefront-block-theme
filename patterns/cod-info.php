<?php
/**
 * Title: Cash on delivery info
 * Slug: dukaan/cod-info
 * Categories: dukaan, featured
 * Keywords: cod, cash on delivery, payment, delivery, pakistan, how it works
 * Viewport width: 1400
 * Description: Explains how cash on delivery works in three steps, with a notice box for COD charges, limits and the open-parcel policy.
 *
 * @package Dukaan
 * @since 1.0.0
 */

?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Cash on delivery', 'Name of a pattern section', 'dukaan' ); ?>"},"tagName":"section","align":"full","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:group {"align":"wide","className":"is-style-dukaan-panel","style":{"spacing":{"padding":{"top":"var:preset|spacing|50","right":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|50"}}},"layout":{"type":"constrained","contentSize":"1100px"}} -->
<div class="wp-block-group alignwide is-style-dukaan-panel" style="padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--50)"><!-- wp:columns {"verticalAlignment":"center","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|40","left":"var:preset|spacing|50"}}}} -->
<div class="wp-block-columns are-vertically-aligned-center"><!-- wp:column {"verticalAlignment":"center","width":"55%","style":{"spacing":{"blockGap":"var:preset|spacing|30"}}} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:55%"><!-- wp:paragraph {"className":"is-style-dukaan-eyebrow"} -->
<p class="is-style-dukaan-eyebrow"><?php echo esc_html__( 'Pay when it arrives', 'dukaan' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php echo esc_html__( 'Cash on delivery, all over Pakistan', 'dukaan' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"contrast-2"} -->
<p class="has-contrast-2-color has-text-color"><?php echo esc_html__( 'No card? No problem. Choose cash on delivery at checkout and pay the rider in cash when your parcel reaches your door.', 'dukaan' ); ?> <span lang="ur" dir="rtl"><?php echo esc_html__( 'کیش آن ڈیلیوری کی سہولت دستیاب ہے۔', 'dukaan' ); ?></span></p>
<!-- /wp:paragraph -->

<!-- wp:list {"ordered":true,"className":"is-style-dukaan-checklist"} -->
<ol class="wp-block-list is-style-dukaan-checklist"><!-- wp:list-item -->
<li><?php echo wp_kses_post( __( '<strong>Place your order</strong> and choose cash on delivery.', 'dukaan' ) ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php echo wp_kses_post( __( '<strong>We confirm it</strong> by call or WhatsApp within a few hours.', 'dukaan' ) ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php echo wp_kses_post( __( '<strong>Pay the rider</strong> in cash when the parcel arrives, usually in 2 to 4 working days.', 'dukaan' ) ); ?></li>
<!-- /wp:list-item --></ol>
<!-- /wp:list --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","width":"45%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:45%"><!-- wp:group {"className":"is-style-dukaan-notice","style":{"spacing":{"padding":{"top":"var:preset|spacing|40","right":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var:preset|spacing|40"},"blockGap":"var:preset|spacing|20"}},"layout":{"type":"default"}} -->
<div class="wp-block-group is-style-dukaan-notice" style="padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40)"><!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><?php echo esc_html__( 'Good to know', 'dukaan' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:list {"fontSize":"small"} -->
<ul class="wp-block-list has-small-font-size"><!-- wp:list-item -->
<li><?php echo esc_html__( 'COD fee: Rs 150 per order, waived over Rs 5,000.', 'dukaan' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php echo esc_html__( 'Orders above Rs 50,000 need a bank transfer, JazzCash or Easypaisa payment in advance.', 'dukaan' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php echo esc_html__( 'Check your parcel in front of the rider before you pay.', 'dukaan' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php echo esc_html__( 'Please keep the exact amount ready to save time.', 'dukaan' ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
