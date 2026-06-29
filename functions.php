<?php
/**
 * Clickt Studio Child theme functions.
 *
 * @package ClicktStudioChild
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Let wp_head() output the document <title> for our standalone templates.
 */
add_action(
	'after_setup_theme',
	function () {
		add_theme_support( 'title-tag' );
	}
);

/**
 * Enqueue parent (Bricks) and child stylesheets.
 */
add_action(
	'wp_enqueue_scripts',
	function () {
		wp_enqueue_style(
			'clickt-child-style',
			get_stylesheet_uri(),
			array(),
			wp_get_theme()->get( 'Version' )
		);
	},
	20
);

/**
 * Conditionally enqueue page assets (fonts, CSS, GSAP, page JS) only on the
 * Clickt templates so the rest of the site stays untouched.
 */
add_action(
	'wp_enqueue_scripts',
	function () {
		$is_home    = is_page_template( 'tmpl-clickt-home.php' );
		$is_pricing = is_page_template( 'tmpl-clickt-pricing.php' );

		if ( ! $is_home && ! $is_pricing ) {
			return;
		}

		$theme   = wp_get_theme();
		$ver     = $theme->get( 'Version' );
		$uri     = get_stylesheet_directory_uri();

		// Google Fonts (DM Serif Display, Fredoka, Hanken Grotesk).
		wp_enqueue_style( 'clickt-preconnect-gstatic', 'https://fonts.gstatic.com', array(), null );
		wp_enqueue_style(
			'clickt-google-fonts',
			'https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=Fredoka:wght@500;600;700&family=Hanken+Grotesk:wght@400;500;600;700;800&display=swap',
			array(),
			null
		);

		// GSAP core + plugins (self-hosted, GSAP Standard License). Loaded in footer.
		wp_enqueue_script( 'gsap', $uri . '/assets/js/gsap/gsap.min.js', array(), '3.15.0', true );
		wp_enqueue_script( 'gsap-scrolltrigger', $uri . '/assets/js/gsap/ScrollTrigger.min.js', array( 'gsap' ), '3.15.0', true );
		wp_enqueue_script( 'gsap-splittext', $uri . '/assets/js/gsap/SplitText.min.js', array( 'gsap' ), '3.15.0', true );

		$gsap_deps = array( 'gsap', 'gsap-scrolltrigger', 'gsap-splittext' );

		if ( $is_home ) {
			wp_enqueue_style( 'clickt-home', $uri . '/assets/css/home.css', array(), $ver );
			wp_enqueue_script( 'clickt-home', $uri . '/assets/js/home.js', $gsap_deps, $ver, true );
		}

		if ( $is_pricing ) {
			wp_enqueue_style( 'clickt-pricing', $uri . '/assets/css/pricing.css', array(), $ver );
			wp_enqueue_script( 'clickt-pricing', $uri . '/assets/js/pricing.js', $gsap_deps, $ver, true );
		}
	}
);
