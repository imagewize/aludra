<?php
/**
 * Tests for the store features that are not blocks.
 *
 * @package Aludra
 */

use PHPUnit\Framework\TestCase;

use function Aludra\aludra_merge_store_block_hooks;
use function Aludra\aludra_store_block_hooks;
use function Aludra\aludra_store_features;

/**
 * The features share the option and the settings tab of the hooked blocks.
 */
class StoreFeaturesTest extends TestCase {

	/**
	 * A feature named like a hooked block would share its switch.
	 */
	public function test_names_do_not_clash_with_hooked_blocks() {
		$this->assertSame( array(), array_intersect_key( aludra_store_features(), aludra_store_block_hooks() ) );
	}

	/**
	 * Each feature has the files its slug points to, a label and an icon.
	 */
	public function test_every_feature_is_complete() {
		$fallback = aludra_get_block_glyph( 'no-such-block' );

		foreach ( aludra_store_features() as $name => $feature ) {
			$slug = substr( $name, strlen( 'aludra/' ) );

			$this->assertFileExists( ALUDRA_TESTS_ROOT . "/includes/$slug.php" );
			$this->assertFileExists( ALUDRA_TESTS_ROOT . "/assets/js/$slug.js" );
			$this->assertFileExists( ALUDRA_TESTS_ROOT . "/assets/css/$slug.css" );
			$this->assertNotSame( '', $feature['label'] );
			$this->assertNotSame( '', $feature['description'] );
			$this->assertNotSame( $fallback, aludra_get_block_glyph( $slug ), "$slug has no icon." );
		}
	}

	/**
	 * Switching a feature off is stored, and survives the second sanitize pass.
	 */
	public function test_a_submission_switches_features() {
		$names  = array_merge( array_keys( aludra_store_block_hooks() ), array_keys( aludra_store_features() ) );
		$input  = array(
			'form'   => '1',
			'blocks' => array( 'aludra/quick-view' => '1' ),
		);
		$merged = aludra_merge_store_block_hooks( array(), $input, 'winespring', $names );

		$this->assertTrue( $merged['winespring']['aludra/quick-view'] );
		$this->assertFalse( $merged['winespring']['aludra/live-search'] );
		$this->assertSame( $merged, aludra_merge_store_block_hooks( array(), $merged, 'winespring', $names ) );
	}
}
