<?php
/**
 * Title: Trust bar
 * Slug: dukaan/trust-bar
 * Categories: dukaan, featured
 * Keywords: trust, delivery, returns, cod, guarantee, features
 * Viewport width: 1400
 * Description: Four store promises in a row: nationwide delivery, cash on delivery, easy returns and customer support.
 *
 * @package Dukaan
 * @since 1.0.0
 */

$dukaan_trust_items = array(
	array(
		'icon'  => '→',
		'title' => __( 'Nationwide delivery', 'dukaan' ),
		'text'  => __( '2 to 4 working days to 300+ cities. Free over Rs 5,000.', 'dukaan' ),
	),
	array(
		'icon'  => 'Rs',
		'title' => __( 'Cash on delivery', 'dukaan' ),
		'text'  => __( 'Pay in cash when your parcel arrives. No card needed.', 'dukaan' ),
	),
	array(
		'icon'  => '↺',
		'title' => __( '7-day easy returns', 'dukaan' ),
		'text'  => __( 'Wrong size or not happy? Exchange or refund, no fuss.', 'dukaan' ),
	),
	array(
		'icon'  => '✓',
		'title' => __( 'Real support', 'dukaan' ),
		'text'  => __( 'Talk to a person on WhatsApp, Mon to Sat, 10 am to 7 pm.', 'dukaan' ),
	),
);
?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Trust bar', 'Name of a pattern section', 'dukaan' ); ?>"},"tagName":"section","align":"full","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40"}},"border":{"top":{"color":"var:preset|color|border","width":"1px","style":"solid"},"bottom":{"color":"var:preset|color|border","width":"1px","style":"solid"}}},"backgroundColor":"base","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull has-base-background-color has-background" style="border-top-color:var(--wp--preset--color--border);border-top-style:solid;border-top-width:1px;border-bottom-color:var(--wp--preset--color--border);border-bottom-style:solid;border-bottom-width:1px;margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40)"><!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"grid","columnCount":4,"minimumColumnWidth":"14rem"}} -->
<div class="wp-block-group alignwide"><?php foreach ( $dukaan_trust_items as $dukaan_item ) : ?><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"top"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"is-style-dukaan-icon"} -->
<p class="is-style-dukaan-icon"><span aria-hidden="true"><?php echo esc_html( $dukaan_item['icon'] ); ?></span></p>
<!-- /wp:paragraph -->

<!-- wp:group {"style":{"spacing":{"blockGap":"0.25rem"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:heading {"level":3,"fontSize":"medium"} -->
<h3 class="wp-block-heading has-medium-font-size"><?php echo esc_html( $dukaan_item['title'] ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"contrast-2","fontSize":"small"} -->
<p class="has-contrast-2-color has-text-color has-small-font-size"><?php echo esc_html( $dukaan_item['text'] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<?php endforeach; ?></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
