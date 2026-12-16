<?php
/**
 * Title: Blog header
 * Slug: dukaan/hidden-blog-header
 * Categories: dukaan
 * Inserter: no
 * Description: Title and introduction for the blog posts page.
 *
 * @package Dukaan
 * @since 1.0.0
 */

?>
<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|20","margin":{"bottom":"var:preset|spacing|50"}}},"layout":{"type":"constrained","contentSize":"680px","justifyContent":"left"}} -->
<div class="wp-block-group alignwide" style="margin-bottom:var(--wp--preset--spacing--50)"><!-- wp:paragraph {"className":"is-style-dukaan-eyebrow"} -->
<p class="is-style-dukaan-eyebrow"><?php echo esc_html__( 'Journal', 'dukaan' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading"><?php echo esc_html__( 'Style notes, guides and store news', 'dukaan' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"contrast-2","fontSize":"large"} -->
<p class="has-contrast-2-color has-text-color has-large-font-size"><?php echo esc_html__( 'Buying guides, care tips and the stories behind our products.', 'dukaan' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
