<?php
/**
 * Product Notes for WooCommerce - Functions
 *
 * @version 3.2.0
 * @since   1.1.3
 *
 * @author WPFactory
 *
 * @package WPFactory\WC_Product_Notes
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'alg_wc_pn_get_enabled_sections' ) ) {
	/**
	 * Get enabled sections.
	 *
	 * @version 2.0.0
	 * @since   2.0.0
	 */
	function alg_wc_pn_get_enabled_sections() {
		$sections = array();
		foreach ( array( 'private', 'public' ) as $private_or_public ) {
			if ( 'yes' === get_option( "alg_wc_pn_{$private_or_public}_enabled", 'yes' ) ) {
				$sections[] = $private_or_public;
			}
		}
		return $sections;
	}
}

if ( ! function_exists( 'alg_wc_pn_is_any_section_enabled' ) ) {
	/**
	 * Check if any section is enabled.
	 *
	 * @version 2.0.0
	 * @since   2.0.0
	 */
	function alg_wc_pn_is_any_section_enabled() {
		$sections = alg_wc_pn_get_enabled_sections();
		return ( ! empty( $sections ) );
	}
}

if ( ! function_exists( 'alg_wc_pn_has_product_notes' ) ) {
	/**
	 * Check if a product has notes.
	 *
	 * @version 3.2.0
	 * @since   2.2.0
	 *
	 * @param string $private_or_public Private or public.
	 * @param int    $product_id Product ID.
	 *
	 * @todo (dev) use it everywhere
	 * @todo (dev) do we really need `function_exists( 'alg_wc_pn' )`?
	 */
	function alg_wc_pn_has_product_notes( $private_or_public, $product_id = 0 ) {
		return (
			function_exists( 'alg_wc_pn' ) &&
			array() !== alg_wc_pn()->core->get_product_note_values(
				$private_or_public,
				$product_id
			)
		);
	}
}

if ( ! function_exists( 'alg_wc_pn_get_product_notes' ) ) {
	/**
	 * Get product notes.
	 *
	 * @version 3.3.0
	 * @since   1.1.3
	 *
	 * @param string $private_or_public Private or public.
	 * @param int    $product_id        Product ID.
	 * @param array  $args              Arguments for formatting the notes.
	 * @param string $context           Context: `display`, `cart` or `own`.
	 *
	 * @todo (dev) all notes for the **order**
	 */
	function alg_wc_pn_get_product_notes( $private_or_public, $product_id = 0, $args = array(), $context = 'display' ) {
		$notes = '';
		if ( function_exists( 'alg_wc_pn' ) ) {
			$notes = alg_wc_pn()->core->formatter->format_notes(
				alg_wc_pn()->core->get_product_note_values(
					$private_or_public,
					$product_id,
					$context
				),
				$args
			);
		}
		return $notes;
	}
}

if ( ! function_exists( 'alg_wc_pn_get_default_labels' ) ) {
	/**
	 * Get default note labels.
	 *
	 * @version 3.3.0
	 * @since   3.3.0
	 *
	 * @return array
	 */
	function alg_wc_pn_get_default_labels() {
		return array(
			'supplier' => array(
				'name'  => __( 'Supplier', 'product-notes-for-woocommerce' ),
				'color' => '#1d6fa5',
			),
			'shelf'    => array(
				'name'  => __( 'Shelf', 'product-notes-for-woocommerce' ),
				'color' => '#1f7a4d',
			),
			'packing'  => array(
				'name'  => __( 'Packing', 'product-notes-for-woocommerce' ),
				'color' => '#a85400',
			),
			'fragile'  => array(
				'name'  => __( 'Fragile', 'product-notes-for-woocommerce' ),
				'color' => '#b32d2e',
			),
		);
	}
}

if ( ! function_exists( 'alg_wc_pn_get_default_pdf_types' ) ) {
	/**
	 * Get default document types for notes: private notes are for the packing slip, never for the customer's invoice.
	 *
	 * @version 3.3.0
	 * @since   3.3.0
	 *
	 * @param string $private_or_public Private or public.
	 *
	 * @return array
	 */
	function alg_wc_pn_get_default_pdf_types( $private_or_public ) {
		return ( 'private' === $private_or_public ? array( 'packing_slip' ) : array( 'packing_slip', 'invoice' ) );
	}
}

if ( ! function_exists( 'alg_wc_pn_can_read_private_notes' ) ) {
	/**
	 * Check if the current user can read private notes, i.e., is an admin or a shop manager.
	 *
	 * @version 3.3.0
	 * @since   3.3.0
	 *
	 * @return bool
	 */
	function alg_wc_pn_can_read_private_notes() {
		return (bool) apply_filters(
			'alg_wc_pn_do_display',
			current_user_can( 'manage_woocommerce' ), // phpcs:ignore WordPress.WP.Capabilities.Unknown
			'private'
		);
	}
}

if ( ! function_exists( 'alg_wc_pn_can_read_public_notes' ) ) {
	/**
	 * Can the current user read public notes in the store: all visitors, or logged-in users only.
	 *
	 * @version 3.3.1
	 * @since   3.3.1
	 *
	 * @return bool
	 */
	function alg_wc_pn_can_read_public_notes() {
		if ( 'no' === get_option( 'alg_wc_pn_public_logged_in_user_only', 'no' ) ) {
			return true;
		}
		return (bool) apply_filters( 'alg_wc_pn_do_display', is_user_logged_in(), 'public' );
	}
}

if ( ! function_exists( 'alg_wc_product_notes_shortcode' ) ) {
	/**
	 * Product notes shortcode.
	 *
	 * Private notes are for admins and shop managers only. Public notes follow the "Logged users only" option.
	 *
	 * @version 3.3.1
	 * @since   1.1.3
	 *
	 * @param array $atts Shortcode attributes.
	 *
	 * @todo (dev) use `$content`
	 */
	function alg_wc_product_notes_shortcode( $atts ) {
		$atts = shortcode_atts(
			array(
				'private_or_public' => 'public',
				'product_id'        => 0,
				'glue'              => '<br>',
				'content'           => '%product_notes%',
				'do_shortcode'      => false,
				'do_esc_html'       => true,
				'do_wpautop'        => true,
				'make_clickable'    => true,
			),
			$atts,
			'alg_wc_product_notes_shortcode'
		);

		if ( ! ( 'private' === $atts['private_or_public'] ? alg_wc_pn_can_read_private_notes() : alg_wc_pn_can_read_public_notes() ) ) {
			return '';
		}

		return wp_kses_post(
			alg_wc_pn_get_product_notes(
				$atts['private_or_public'],
				$atts['product_id'],
				array(
					'glue'           => $atts['glue'],
					'content'        => $atts['content'],
					'do_shortcode'   => filter_var( $atts['do_shortcode'], FILTER_VALIDATE_BOOLEAN ),
					'do_esc_html'    => filter_var( $atts['do_esc_html'], FILTER_VALIDATE_BOOLEAN ),
					'do_wpautop'     => filter_var( $atts['do_wpautop'], FILTER_VALIDATE_BOOLEAN ),
					'make_clickable' => filter_var( $atts['make_clickable'], FILTER_VALIDATE_BOOLEAN ),
					'notes_type'     => $atts['private_or_public'],
				)
			)
		);
	}
	add_shortcode( 'alg_wc_product_notes', 'alg_wc_product_notes_shortcode' );
}
