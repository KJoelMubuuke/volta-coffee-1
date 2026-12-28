<?php
/**
 * The cafe menu's rules, free of WordPress so they can be tested alone.
 *
 * @package Volta_Coffee
 */

/**
 * Prices and grouping for the menu page.
 */
final class Volta_Menu {

	/**
	 * The price to show. A linked shop product always wins, so the menu and
	 * the shop can never disagree.
	 *
	 * @param mixed $shop_price   Price of the linked product, or '' if there is none.
	 * @param mixed $manual_price Price typed on the menu item, or ''.
	 */
	public static function display_price( $shop_price, $manual_price ): string {
		foreach ( array( $shop_price, $manual_price ) as $price ) {
			if ( is_numeric( $price ) && $price > 0 ) {
				return 'UGX ' . number_format( (float) $price );
			}
		}
		return '';
	}

	/**
	 * Puts items under their categories, in category order, without empty ones.
	 *
	 * @param array<string,string> $categories Category names by slug.
	 * @param array[]              $items      Items, each with a list of 'categories' slugs.
	 */
	public static function group( array $categories, array $items ): array {
		$groups = array();
		foreach ( $categories as $slug => $name ) {
			$in_category = array_filter(
				$items,
				function ( $item ) use ( $slug ) {
					return in_array( (string) $slug, $item['categories'], true );
				}
			);
			if ( $in_category ) {
				$groups[] = array(
					'slug'  => (string) $slug,
					'name'  => $name,
					'items' => array_values( $in_category ),
				);
			}
		}
		return $groups;
	}
}
