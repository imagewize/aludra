<?php
/**
 * Tests for the aludra/svg theme-file path check.
 *
 * The sanitiser itself needs wp_kses and is checked against a real site; the
 * path check is pure PHP and is what keeps the `file` attribute inside a theme.
 *
 * @package Aludra
 */

use PHPUnit\Framework\TestCase;

/**
 * Covers aludra_svg_valid_file_name().
 */
class SvgTest extends TestCase {

	/**
	 * Theme-relative paths to an .svg file are accepted.
	 */
	public function test_accepts_theme_relative_svg_paths() {
		foreach ( array( 'hero.svg', 'assets/svg/hero.svg', 'assets/img/shop_front-2.svg', 'a.b/c.svg' ) as $file ) {
			$this->assertTrue( aludra_svg_valid_file_name( $file ), $file );
		}
	}

	/**
	 * Anything that could leave the theme, or is not an .svg file, is refused.
	 */
	public function test_refuses_paths_that_could_leave_the_theme() {
		$refused = array(
			'',
			'../hero.svg',
			'assets/../../wp-config.svg',
			'/etc/hero.svg',
			'./hero.svg',
			'assets/svg/hero.svg.php',
			'assets/svg/hero.SVG.php',
			'hero.php',
			'C:\\hero.svg',
			'assets\\hero.svg',
			'https://example.com/hero.svg',
			"assets/hero.svg\0.php",
			'assets/my hero.svg',
		);
		foreach ( $refused as $file ) {
			$this->assertFalse( aludra_svg_valid_file_name( $file ), $file );
		}
	}
}
