<?php
/**
 * Plugin Name: Curved Lens 3D Carousel for Elementor
 * Description: WebGL 3D curved-lens horizontal carousel widget for Elementor. Built for clean side-column or full-width placement without blocking vertical page scroll, with responsive bend, background, and link controls.
 * Version: 1.0.0
 * Author: DrSmoK3y
 * Plugin URI: https://github.com/DrSmoK3y/Curved-Lens-3D-Carousel-for-Elementor
 * Text Domain: lm-curved-lens
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class LM_Curved_Lens_Carousel_Plugin {

	public function __construct() {
		add_action( 'elementor/widgets/register', [ $this, 'register_widgets' ] );
		add_action( 'wp_enqueue_scripts', [ $this, 'register_assets' ] );
	}

	public function register_assets() {
		wp_register_style(
			'lm-curved-lens-css',
			plugins_url( 'assets/curved-lens.css', __FILE__ ),
			[],
			'1.0.1'
		);

		wp_register_script(
			'lm-curved-lens-js',
			plugins_url( 'assets/curved-lens.js', __FILE__ ),
			[],
			'1.0.1',
			true
		);
	}

	public function register_widgets( $widgets_manager ) {
		require_once __DIR__ . '/widget-curved-lens.php';
		$widgets_manager->register( new \LM_Elementor_Curved_Lens_Widget() );
	}
}

new LM_Curved_Lens_Carousel_Plugin();
