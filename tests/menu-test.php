<?php
/**
 * Menu rules.
 *
 * @package Volta_Coffee
 */

// phpcs:disable

use PHPUnit\Framework\TestCase;

require_once dirname( __DIR__ ) . '/src/class-volta-menu.php';

final class Menu_Test extends TestCase {

	/**
	 * @testWith ["7500", "6000", "UGX 7,500"]
	 *           ["", "6000", "UGX 6,000"]
	 *           ["", "", ""]
	 *           ["", "0", ""]
	 */
	public function test_the_shop_price_wins_over_the_manual_price( $shop, $manual, $shown ): void {
		$this->assertSame( $shown, Volta_Menu::display_price( $shop, $manual ) );
	}

	public function test_items_are_grouped_in_category_order_without_empty_categories(): void {
		$latte = array( 'title' => 'Latte', 'categories' => array( 'hot', 'popular' ) );
		$cake  = array( 'title' => 'Cake', 'categories' => array( 'food' ) );
		$other = array( 'title' => 'Uncategorised', 'categories' => array() );

		$groups = Volta_Menu::group(
			array( 'food' => 'Food', 'cold' => 'Cold', 'hot' => 'Hot', 'popular' => 'Popular' ),
			array( $latte, $cake, $other )
		);

		$this->assertSame( array( 'Food', 'Hot', 'Popular' ), array_column( $groups, 'name' ) );
		$this->assertSame( array( $latte ), $groups[1]['items'] );
	}
}
