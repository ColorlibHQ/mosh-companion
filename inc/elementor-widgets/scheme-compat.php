<?php
/**
 * Elementor 3.26 removed these two classes, which every widget of this plugin
 * uses for its default colours and fonts. Elementor still understands the values.
 *
 * @package Mosh Companion
 */

namespace Elementor;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( '\Elementor\Scheme_Color' ) ) {
	class Scheme_Color {
		const COLOR_1 = '1';
		const COLOR_2 = '2';
		const COLOR_3 = '3';
		const COLOR_4 = '4';

		public static function get_type() {
			return 'color';
		}
	}
}

if ( ! class_exists( '\Elementor\Scheme_Typography' ) ) {
	class Scheme_Typography {
		const TYPOGRAPHY_1 = '1';
		const TYPOGRAPHY_2 = '2';
		const TYPOGRAPHY_3 = '3';
		const TYPOGRAPHY_4 = '4';

		public static function get_type() {
			return 'typography';
		}
	}
}
