<?php
/**
 * Title: Newsletter and WhatsApp updates
 * Slug: dukaan/newsletter
 * Categories: dukaan, call-to-action
 * Keywords: newsletter, subscribe, email, whatsapp, discount, signup
 * Viewport width: 1400
 * Description: Signup call to action with a first-order discount, an email subscribe button and a WhatsApp updates button. Swap the buttons for your newsletter plugin's form block if you use one.
 *
 * @package Dukaan
 * @since 1.0.0
 */

?>
<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Newsletter', 'Name of a pattern section', 'dukaan' ); ?>"},"tagName":"section","align":"full","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:group {"align":"wide","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","right":"var:preset|spacing|40","bottom":"var:preset|spacing|60","left":"var:preset|spacing|40"},"blockGap":"var:preset|spacing|30"},"border":{"radius":"24px"},"elements":{"link":{"color":{"text":"var:preset|color|on-accent"}}}},"backgroundColor":"accent","textColor":"on-accent","layout":{"type":"constrained","contentSize":"620px"}} -->
<div class="wp-block-group alignwide has-on-accent-color has-accent-background-color has-text-color has-background has-link-color" style="border-radius:24px;padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--40)"><!-- wp:heading {"textAlign":"center","textColor":"on-accent"} -->
<h2 class="wp-block-heading has-text-align-center has-on-accent-color has-text-color"><?php echo esc_html__( 'Get 10% off your first order', 'dukaan' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center","fontSize":"large"} -->
<p class="has-text-align-center has-large-font-size"><?php echo esc_html__( 'Join our list for new arrivals, restocks and sale alerts. One or two messages a week, never spam.', 'dukaan' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"},"style":{"spacing":{"blockGap":"var:preset|spacing|20","margin":{"top":"var:preset|spacing|20"}}}} -->
<div class="wp-block-buttons" style="margin-top:var(--wp--preset--spacing--20)"><!-- wp:button {"backgroundColor":"base","textColor":"contrast"} -->
<div class="wp-block-button"><a class="wp-block-button__link has-contrast-color has-base-background-color has-text-color has-background wp-element-button" href="mailto:hello@example.com?subject=Subscribe"><?php echo esc_html__( 'Subscribe by email', 'dukaan' ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-outline","textColor":"on-accent"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link has-on-accent-color has-text-color wp-element-button" href="https://wa.me/923000000000?text=Subscribe"><?php echo esc_html__( 'Get updates on WhatsApp', 'dukaan' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->

<!-- wp:paragraph {"align":"center","fontSize":"x-small"} -->
<p class="has-text-align-center has-x-small-font-size"><?php echo esc_html__( 'Unsubscribe any time. We never share your number or email.', 'dukaan' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
