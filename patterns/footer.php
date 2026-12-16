<?php
/**
 * Title: Store footer
 * Slug: dukaan/footer
 * Categories: footer
 * Block Types: core/template-part/footer
 * Viewport width: 1400
 * Description: Footer with store info, shop and help links, contact details, accepted payment methods and the theme credit.
 *
 * @package Dukaan
 * @since 1.0.0
 */

?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Footer', 'Name of the footer group', 'dukaan' ); ?>"},"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|40"},"margin":{"top":"0"}},"border":{"top":{"color":"var:preset|color|border","width":"1px","style":"solid"}}},"backgroundColor":"base-2","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-base-2-background-color has-background" style="border-top-color:var(--wp--preset--color--border);border-top-style:solid;border-top-width:1px;margin-top:0;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--40)"><!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|50","left":"var:preset|spacing|50"}}}} -->
<div class="wp-block-columns alignwide"><!-- wp:column {"width":"34%"} -->
<div class="wp-block-column" style="flex-basis:34%"><!-- wp:site-title {"level":0} /-->

<!-- wp:paragraph {"textColor":"contrast-2","fontSize":"small"} -->
<p class="has-contrast-2-color has-text-color has-small-font-size"><?php echo esc_html__( 'Everyday essentials, made well and delivered to your door anywhere in Pakistan. Pay online or in cash when your order arrives.', 'dukaan' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:social-links {"className":"is-style-logos-only","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|20"}}}} -->
<ul class="wp-block-social-links is-style-logos-only"><!-- wp:social-link {"url":"#","service":"facebook"} /-->

<!-- wp:social-link {"url":"#","service":"instagram"} /-->

<!-- wp:social-link {"url":"#","service":"tiktok"} /-->

<!-- wp:social-link {"url":"#","service":"whatsapp"} /--></ul>
<!-- /wp:social-links --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":2,"className":"is-style-dukaan-eyebrow","fontSize":"x-small"} -->
<h2 class="wp-block-heading is-style-dukaan-eyebrow has-x-small-font-size"><?php echo esc_html__( 'Shop', 'dukaan' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:list {"className":"dukaan-link-list","fontSize":"small","style":{"typography":{"lineHeight":"2"}}} -->
<ul style="line-height:2" class="wp-block-list dukaan-link-list has-small-font-size"><!-- wp:list-item -->
<li><a href="<?php echo esc_url( home_url( '/shop/' ) ); ?>"><?php echo esc_html__( 'All products', 'dukaan' ); ?></a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="<?php echo esc_url( home_url( '/shop/?orderby=date' ) ); ?>"><?php echo esc_html__( 'New arrivals', 'dukaan' ); ?></a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="<?php echo esc_url( home_url( '/shop/?orderby=popularity' ) ); ?>"><?php echo esc_html__( 'Best sellers', 'dukaan' ); ?></a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="<?php echo esc_url( home_url( '/shop/?on_sale=1' ) ); ?>"><?php echo esc_html__( 'Sale', 'dukaan' ); ?></a></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":2,"className":"is-style-dukaan-eyebrow","fontSize":"x-small"} -->
<h2 class="wp-block-heading is-style-dukaan-eyebrow has-x-small-font-size"><?php echo esc_html__( 'Help', 'dukaan' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:list {"className":"dukaan-link-list","fontSize":"small","style":{"typography":{"lineHeight":"2"}}} -->
<ul style="line-height:2" class="wp-block-list dukaan-link-list has-small-font-size"><!-- wp:list-item -->
<li><a href="<?php echo esc_url( home_url( '/my-account/' ) ); ?>"><?php echo esc_html__( 'Track your order', 'dukaan' ); ?></a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="<?php echo esc_url( home_url( '/shipping/' ) ); ?>"><?php echo esc_html__( 'Shipping and delivery', 'dukaan' ); ?></a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="<?php echo esc_url( home_url( '/returns/' ) ); ?>"><?php echo esc_html__( 'Returns and exchanges', 'dukaan' ); ?></a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="<?php echo esc_url( home_url( '/privacy-policy/' ) ); ?>"><?php echo esc_html__( 'Privacy policy', 'dukaan' ); ?></a></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":2,"className":"is-style-dukaan-eyebrow","fontSize":"x-small"} -->
<h2 class="wp-block-heading is-style-dukaan-eyebrow has-x-small-font-size"><?php echo esc_html__( 'Contact', 'dukaan' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"fontSize":"small"} -->
<p class="has-small-font-size"><?php echo esc_html__( 'Shop 12, Main Boulevard, Karachi', 'dukaan' ); ?><br><a href="tel:+923000000000">0300 0000000</a><br><a href="mailto:hello@example.com">hello@example.com</a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"textColor":"contrast-2","fontSize":"x-small"} -->
<p class="has-contrast-2-color has-text-color has-x-small-font-size"><?php echo esc_html__( 'Mon to Sat, 10 am to 7 pm', 'dukaan' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:separator {"align":"wide","className":"is-style-wide","style":{"spacing":{"margin":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|30"}}}} -->
<hr class="wp-block-separator has-alpha-channel-opacity alignwide is-style-wide" style="margin-top:var(--wp--preset--spacing--50);margin-bottom:var(--wp--preset--spacing--30)"/>
<!-- /wp:separator -->

<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide"><!-- wp:paragraph {"textColor":"contrast-2","fontSize":"x-small"} -->
<p class="has-contrast-2-color has-text-color has-x-small-font-size"><?php echo esc_html__( 'We accept: Cash on delivery · Bank transfer · JazzCash · Easypaisa · Visa and Mastercard', 'dukaan' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"textColor":"contrast-2","fontSize":"x-small"} -->
<p class="has-contrast-2-color has-text-color has-x-small-font-size"><?php
printf(
	/* translators: %s: Link to the theme author. */
	esc_html__( 'Dukaan theme by %s', 'dukaan' ),
	'<a href="' . esc_url( 'https://www.asimsaleem.dev' ) . '" rel="nofollow">Asim Saleem</a>'
);
?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
