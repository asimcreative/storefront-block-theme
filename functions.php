<?php
/**
 * Dukaan functions and definitions.
 *
 * Dukaan is a block theme: templates, colors and typography live in
 * theme.json, /templates, /parts and /patterns. This file only wires up
 * the few things theme.json cannot do on its own.
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package Dukaan
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'dukaan_setup' ) ) :
	/**
	 * Declares WooCommerce support and loads the theme stylesheet in the editor.
	 *
	 * @since 1.0.0
	 *
	 * @return void
	 */
	function dukaan_setup() {
		add_theme_support( 'woocommerce' );
		add_theme_support( 'wc-product-gallery-zoom' );
		add_theme_support( 'wc-product-gallery-lightbox' );
		add_theme_support( 'wc-product-gallery-slider' );
		add_editor_style( 'assets/css/theme.css' );
	}
endif;
add_action( 'after_setup_theme', 'dukaan_setup' );

if ( ! function_exists( 'dukaan_enqueue_styles' ) ) :
	/**
	 * Enqueues the theme stylesheet on the front end.
	 *
	 * The file is small, so WordPress is allowed to inline it instead of
	 * making a separate, render-blocking request.
	 *
	 * @since 1.0.0
	 *
	 * @return void
	 */
	function dukaan_enqueue_styles() {
		wp_register_style(
			'dukaan-theme',
			get_theme_file_uri( 'assets/css/theme.css' ),
			array(),
			wp_get_theme( get_template() )->get( 'Version' )
		);
		wp_style_add_data( 'dukaan-theme', 'path', get_theme_file_path( 'assets/css/theme.css' ) );
		wp_enqueue_style( 'dukaan-theme' );
	}
endif;
add_action( 'wp_enqueue_scripts', 'dukaan_enqueue_styles' );

if ( ! function_exists( 'dukaan_register_pattern_categories' ) ) :
	/**
	 * Registers the pattern categories used by the files in /patterns.
	 *
	 * @since 1.0.0
	 *
	 * @return void
	 */
	function dukaan_register_pattern_categories() {
		register_block_pattern_category(
			'dukaan',
			array(
				'label'       => _x( 'Dukaan store', 'Block pattern category', 'dukaan' ),
				'description' => __( 'Sections for online stores: hero, products, categories, trust and delivery info.', 'dukaan' ),
			)
		);

		register_block_pattern_category(
			'dukaan-pages',
			array(
				'label'       => _x( 'Dukaan pages', 'Block pattern category', 'dukaan' ),
				'description' => __( 'Complete page layouts built from Dukaan sections.', 'dukaan' ),
			)
		);
	}
endif;
add_action( 'init', 'dukaan_register_pattern_categories' );

if ( ! function_exists( 'dukaan_register_block_styles' ) ) :
	/**
	 * Registers block style variations. Their CSS lives in assets/css/theme.css.
	 *
	 * @since 1.0.0
	 *
	 * @return void
	 */
	function dukaan_register_block_styles() {
		$block_styles = array(
			'core/group'     => array(
				'dukaan-card'   => _x( 'Card', 'Block style label', 'dukaan' ),
				'dukaan-panel'  => _x( 'Panel', 'Block style label', 'dukaan' ),
				'dukaan-notice' => _x( 'Dashed notice', 'Block style label', 'dukaan' ),
				'dukaan-tile'   => _x( 'Linked tile', 'Block style label', 'dukaan' ),
			),
			'core/cover'     => array(
				'dukaan-tile' => _x( 'Linked tile', 'Block style label', 'dukaan' ),
			),
			'core/paragraph' => array(
				'dukaan-eyebrow' => _x( 'Eyebrow', 'Block style label', 'dukaan' ),
				'dukaan-badge'   => _x( 'Badge', 'Block style label', 'dukaan' ),
				'dukaan-icon'    => _x( 'Icon circle', 'Block style label', 'dukaan' ),
				'dukaan-stars'   => _x( 'Star rating', 'Block style label', 'dukaan' ),
			),
			'core/list'      => array(
				'dukaan-checklist' => _x( 'Checklist', 'Block style label', 'dukaan' ),
			),
		);

		foreach ( $block_styles as $block_name => $styles ) {
			foreach ( $styles as $style_name => $style_label ) {
				register_block_style(
					$block_name,
					array(
						'name'  => $style_name,
						'label' => $style_label,
					)
				);
			}
		}
	}
endif;
add_action( 'init', 'dukaan_register_block_styles' );
