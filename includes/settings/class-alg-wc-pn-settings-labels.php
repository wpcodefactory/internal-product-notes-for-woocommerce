<?php
/**
 * Product Notes for WooCommerce - Labels and Packing Settings
 *
 * @version 3.3.0
 * @since   3.3.0
 *
 * @author WPFactory
 *
 * @package WPFactory\WC_Product_Notes\Settings
 */

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'Alg_WC_PN_Settings_Labels' ) ) :

	/**
	 * Alg_WC_PN_Settings_Labels class.
	 *
	 * @version 3.3.0
	 * @since   3.3.0
	 */
	class Alg_WC_PN_Settings_Labels {

		/**
		 * ID.
		 *
		 * @version 3.3.0
		 * @since   3.3.0
		 *
		 * @var string
		 */
		public $id = 'labels';

		/**
		 * Constructor.
		 *
		 * @version 3.3.0
		 * @since   3.3.0
		 */
		public function __construct() {
			add_filter( 'woocommerce_get_sections_alg_wc_product_notes', array( $this, 'settings_section' ) );
			add_filter( 'woocommerce_get_settings_alg_wc_product_notes_' . $this->id, array( $this, 'get_settings' ), PHP_INT_MAX );
		}

		/**
		 * Settings section.
		 *
		 * @version 3.3.0
		 * @since   3.3.0
		 *
		 * @param array $sections Sections.
		 *
		 * @return array
		 */
		public function settings_section( $sections ) {
			$sections[ $this->id ] = __( 'Labels and packing', 'product-notes-for-woocommerce' );
			return $sections;
		}

		/**
		 * Get settings.
		 *
		 * @version 3.3.0
		 * @since   3.3.0
		 *
		 * @return array
		 */
		public function get_settings() {
			return Alg_WC_PN_Settings::mark_pro_fields(
				array(
					array(
						'title' => __( 'Labels', 'product-notes-for-woocommerce' ),
						'desc'  => __( 'Give a private note a label, so staff see what it is about. Staff see the label in products, orders, emails and PDF documents.', 'product-notes-for-woocommerce' ),
						'type'  => 'title',
						'id'    => 'alg_wc_pn_labels_options',
					),
					array(
						'title'   => __( 'Labels for private notes', 'product-notes-for-woocommerce' ),
						'desc'    => __( 'Enable', 'product-notes-for-woocommerce' ),
						'id'      => 'alg_wc_pn_labels_enabled',
						'default' => get_option( 'alg_wc_pn_new_install', 'no' ),
						'type'    => 'checkbox',
					),
					array(
						'title' => __( 'Your labels', 'product-notes-for-woocommerce' ),
						'desc'  => __( 'If you remove a label, its notes stay, without a label.', 'product-notes-for-woocommerce' ),
						'id'    => 'alg_wc_pn_labels',
						'type'  => 'alg_wc_pn_labels',
					),
					array(
						'type' => 'sectionend',
						'id'   => 'alg_wc_pn_labels_options',
					),
					array(
						'title' => __( 'Packing check', 'product-notes-for-woocommerce' ),
						'desc'  => __( 'Staff tick the private notes on the order page before they can change the order status.', 'product-notes-for-woocommerce' ) . ' ' .
							__( 'This is for changes in the WordPress admin. Payments, other plugins and mobile apps can still change the status.', 'product-notes-for-woocommerce' ),
						'type'  => 'title',
						'id'    => 'alg_wc_pn_packing_check_options',
					),
					array(
						'title'   => __( 'Packing check', 'product-notes-for-woocommerce' ),
						'desc'    => __( 'Enable', 'product-notes-for-woocommerce' ),
						'id'      => 'alg_wc_pn_packing_check',
						'default' => 'no',
						'type'    => 'checkbox',
					),
					array(
						'title'   => __( 'Order statuses', 'product-notes-for-woocommerce' ),
						'desc'    => __( 'Notes must be ticked before an order gets one of these statuses.', 'product-notes-for-woocommerce' ),
						'id'      => 'alg_wc_pn_packing_check_statuses',
						'default' => array( 'wc-completed' ),
						'type'    => 'multiselect',
						'class'   => 'chosen_select',
						'options' => wc_get_order_statuses(),
					),
					array(
						'title'             => __( 'Which notes', 'product-notes-for-woocommerce' ),
						'desc'              => __( 'Only notes with these labels must be ticked. Leave empty for all private notes.', 'product-notes-for-woocommerce' ),
						'id'                => 'alg_wc_pn_packing_check_labels',
						'default'           => array(),
						'type'              => 'multiselect',
						'class'             => 'chosen_select',
						'options'           => wp_list_pluck( apply_filters( 'alg_wc_pn_labels', alg_wc_pn_get_default_labels() ), 'name' ),
						'custom_attributes' => array( 'data-placeholder' => __( 'All private notes', 'product-notes-for-woocommerce' ) ),
					),
					array(
						'type' => 'sectionend',
						'id'   => 'alg_wc_pn_packing_check_options',
					),
				)
			);
		}
	}

endif;

return new Alg_WC_PN_Settings_Labels();
