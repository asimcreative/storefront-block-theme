<?php
/**
 * Title: Customer reviews
 * Slug: dukaan/testimonials
 * Categories: dukaan, testimonials
 * Keywords: reviews, testimonials, customers, ratings, quotes
 * Viewport width: 1400
 * Description: Three customer review cards with star ratings, the review text, the customer's initials, name and city.
 *
 * @package Dukaan
 * @since 1.0.0
 */

$dukaan_reviews = array(
	array(
		'quote'    => __( 'Ordered two kurtas on Monday and they reached Lahore on Wednesday. Stitching is neat and the fabric feels better than the photos. Paid cash at the door, very easy.', 'dukaan' ),
		'initials' => 'AK',
		'name'     => __( 'Ayesha K.', 'dukaan' ),
		'city'     => __( 'Lahore', 'dukaan' ),
	),
	array(
		'quote'    => __( 'The size was wrong, so I sent a WhatsApp message and they arranged an exchange the same week. Rare to see this kind of service online.', 'dukaan' ),
		'initials' => 'UR',
		'name'     => __( 'Usman R.', 'dukaan' ),
		'city'     => __( 'Karachi', 'dukaan' ),
	),
	array(
		'quote'    => __( 'Gift set was packed beautifully and the order confirmation call came within an hour. Will definitely order again for Eid.', 'dukaan' ),
		'initials' => 'SM',
		'name'     => __( 'Sana M.', 'dukaan' ),
		'city'     => __( 'Islamabad', 'dukaan' ),
	),
);
?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Customer reviews', 'Name of a pattern section', 'dukaan' ); ?>"},"tagName":"section","align":"full","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"backgroundColor":"base-2","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull has-base-2-background-color has-background" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|10","margin":{"bottom":"var:preset|spacing|40"}}},"layout":{"type":"constrained","contentSize":"640px"}} -->
<div class="wp-block-group alignwide" style="margin-bottom:var(--wp--preset--spacing--40)"><!-- wp:paragraph {"align":"center","className":"is-style-dukaan-eyebrow"} -->
<p class="has-text-align-center is-style-dukaan-eyebrow"><?php echo esc_html__( 'Reviews', 'dukaan' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"textAlign":"center"} -->
<h2 class="wp-block-heading has-text-align-center"><?php echo esc_html__( 'Loved by shoppers across Pakistan', 'dukaan' ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"grid","columnCount":3,"minimumColumnWidth":"17rem"}} -->
<div class="wp-block-group alignwide"><?php foreach ( $dukaan_reviews as $dukaan_review ) : ?><!-- wp:group {"className":"is-style-dukaan-card","style":{"spacing":{"padding":{"top":"var:preset|spacing|40","right":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var:preset|spacing|40"},"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group is-style-dukaan-card" style="padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40)"><!-- wp:paragraph {"className":"is-style-dukaan-stars"} -->
<p class="is-style-dukaan-stars"><span aria-hidden="true">★★★★★</span><span class="screen-reader-text"><?php echo esc_html__( 'Rated 5 out of 5', 'dukaan' ); ?></span></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php echo esc_html( $dukaan_review['quote'] ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"is-style-dukaan-icon","fontSize":"small"} -->
<p class="is-style-dukaan-icon has-small-font-size"><span aria-hidden="true"><?php echo esc_html( $dukaan_review['initials'] ); ?></span></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size"><strong><?php echo esc_html( $dukaan_review['name'] ); ?></strong><br><?php echo esc_html( $dukaan_review['city'] ); ?> · <?php echo esc_html__( 'Verified buyer', 'dukaan' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<?php endforeach; ?></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
