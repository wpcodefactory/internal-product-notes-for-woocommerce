<?php
/**
 * Product Notes for WooCommerce - Advanced Settings
 *
 * @version 3.2.0
 * @since   2.6.0
 *
 * @author WPFactory
 *
 * @package WPFactory\WC_Product_Notes\Settings
 */

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'Alg_WC_PN_Settings_Advanced' ) ) :

	/**
	 * Alg_WC_PN_Settings_Advanced class.
	 *
	 * @version 3.2.0
	 * @since   2.6.0
	 */
	class Alg_WC_PN_Settings_Advanced {

		/**
		 * ID.
		 *
		 * @version 2.9.5
		 * @since   2.9.5
		 *
		 * @var string
		 */
		public $id;

		/**
		 * Description.
		 *
		 * @version 2.9.5
		 * @since   2.9.5
		 *
		 * @var string
		 */
		public $desc;

		/**
		 * Constructor.
		 *
		 * @version 2.6.0
		 * @since   2.6.0
		 */
		public function __construct() {
			$this->id   = 'advanced';
			$this->desc = __( 'Advanced', 'product-notes-for-woocommerce' );

			add_filter(
				'woocommerce_get_sections_alg_wc_product_notes',
				array( $this, 'settings_section' )
			);
			add_filter(
				'woocommerce_get_settings_alg_wc_product_notes_' . $this->id,
				array( $this, 'get_settings' ),
				PHP_INT_MAX
			);
		}

		/**
		 * Settings section.
		 *
		 * @version 2.6.0
		 * @since   2.6.0
		 *
		 * @param array $sections Sections.
		 */
		public function settings_section( $sections ) {
			$sections[ $this->id ] = $this->desc;
			return $sections;
		}

		/**
		 * Get settings.
		 *
		 * @version 3.2.0
		 * @since   2.6.0
		 *
		 * @todo (dev) Formatting Options: `admin_search_json` (will have to check `admin_search` as well)
		 * @todo (desc) Formatting Options: better desc?
		 */
		public function get_settings() {

			$settings = array(
				array(
					'title' => __( 'Advanced Options', 'product-notes-for-woocommerce' ),
					'type'  => 'title',
					'id'    => 'alg_wc_pn_advanced_options',
				),
				array(
					'title'    => __( 'Improved display', 'product-notes-for-woocommerce' ),
					'desc'     => __( 'Enable', 'product-notes-for-woocommerce' ),
					'desc_tip' => (
						__( 'Shows notes in the cart and checkout blocks, adds the note of the variable product to the note of the variation in the cart and at checkout, and shows notes from the visual editor with their formatting.', 'product-notes-for-woocommerce' ) . '<br>' .
						__( 'Customers can see the difference, so look at your store after you turn it on.', 'product-notes-for-woocommerce' )
					),
					'id'       => 'alg_wc_pn_improved_display',
					'type'     => 'checkbox',
					'default'  => get_option( 'alg_wc_pn_new_install', 'no' ),
				),
				array(
					'title'   => __( 'WPML', 'product-notes-for-woocommerce' ),
					'desc'    => __( 'Use the notes of the product in the default language for all translations', 'product-notes-for-woocommerce' ),
					'id'      => 'alg_wc_pn_wpml_use_default_language_product_id',
					'type'    => 'checkbox',
					'default' => 'no',
				),
				array(
					'type' => 'sectionend',
					'id'   => 'alg_wc_pn_advanced_options',
				),
			);

			$formatting_settings = array();
			$options             = array(
				'do_shortcode'   => __( 'Process shortcodes', 'product-notes-for-woocommerce' ),
				'do_esc_html'    => __( 'Show HTML tags as text', 'product-notes-for-woocommerce' ),
				'do_wpautop'     => __( 'Replace line breaks', 'product-notes-for-woocommerce' ),
				'make_clickable' => __( 'Turn web addresses into links', 'product-notes-for-woocommerce' ),
				'glue'           => __( 'Between notes', 'product-notes-for-woocommerce' ),
				'content'        => __( 'Content', 'product-notes-for-woocommerce' ),
			);
			$types               = array(
				'product_tab'           => __( 'Product tab', 'product-notes-for-woocommerce' ),
				'product_meta'          => __( 'Product meta', 'product-notes-for-woocommerce' ),
				'single'                => __( 'Single product page', 'product-notes-for-woocommerce' ),
				'loop'                  => __( 'Shop pages', 'product-notes-for-woocommerce' ),
				'variation_description' => __( 'Variation description', 'product-notes-for-woocommerce' ),
				'cart'                  => __( 'Cart', 'product-notes-for-woocommerce' ),
				'checkout'              => __( 'Checkout', 'product-notes-for-woocommerce' ),
				'products_column'       => __( 'Admin products list column', 'product-notes-for-woocommerce' ),
				'admin_orders'          => __( 'Admin orders', 'product-notes-for-woocommerce' ),
				'admin_emails'          => __( 'Admin emails', 'product-notes-for-woocommerce' ),
				'customer_emails'       => __( 'Customer emails', 'product-notes-for-woocommerce' ),
				'export'                => __( 'Export', 'product-notes-for-woocommerce' ),
				'wpf_pdf'               => __( 'PDF Invoices by WPFactory', 'product-notes-for-woocommerce' ),
				'wpo_wcpdf'             => __( 'WooCommerce PDF Invoices & Packing Slips', 'product-notes-for-woocommerce' ),
			);
			foreach ( $options as $option => $option_title ) {
				$i     = 0;
				$group = array();
				foreach ( $types as $type => $type_title ) {
					$default = alg_wc_pn()->core->formatter->get_default_args( $type );
					foreach ( array( 'private', 'public' ) as $private_or_public ) {
						$opt_suffix  = ( in_array( $type, array( 'single', 'loop' ), true ) ? '_frontend_enabled' : '' );
						$opt_default = ( 'product_tab' === $type ? 'yes' : 'no' );
						if (
							'no' === get_option( "alg_wc_pn_{$private_or_public}_enabled", 'yes' ) ||
							'no' === get_option( "alg_wc_pn_{$private_or_public}_{$type}{$opt_suffix}", $opt_default )
						) {
							continue;
						}
						if (
							in_array( $type, array( 'single', 'loop' ), true ) &&
							'content' === $option
						) {
							continue;
						}
						++$i;
						$id        = (
							'product_tab' === $type ?
							"alg_wc_pn_{$private_or_public}_product_tab_options" :
							"alg_wc_pn_{$private_or_public}_{$type}_formatting_options"
						);
						$_settings = array(
							'title'   => ( 1 === $i ? $option_title : '' ),
							'desc'    => $type_title . ': <em>' . alg_wc_pn()->core->get_title( $private_or_public, 'plural' ) . '</em>',
							'id'      => "{$id}[{$option}]",
							'default' => $default[ $option ],
							'type'    => ( 'glue' === $option ? 'text' : ( 'content' === $option ? 'textarea' : 'checkbox' ) ),
							'css'     => ( 'content' === $option ? 'width:100%;' : '' ),
						);
						if ( 'glue' === $option ) {
							$_settings['alg_wc_pn_sanitize'] = 'wp_kses_post';
						} elseif ( 'content' === $option ) {
							$_settings['desc_tip'] = sprintf(
								/* translators: %s: placeholder */
								__( 'Placeholder: %s', 'product-notes-for-woocommerce' ),
								'<em>%product_notes%</em>'
							);
						} else {
							$_settings['checkboxgroup'] = ( 1 === $i ? 'start' : '' );
						}
						$group[] = $_settings;
					}
				}
				if ( 'checkbox' === ( $group[0]['type'] ?? '' ) ) {
					if ( 1 === count( $group ) ) {
						unset( $group[0]['checkboxgroup'] );
					} else {
						$group[ count( $group ) - 1 ]['checkboxgroup'] = 'end';
					}
				}
				$formatting_settings = array_merge( $formatting_settings, $group );
			}
			if ( ! empty( $formatting_settings ) ) {
				$settings = array_merge(
					$settings,
					array(
						array(
							'title' => __( 'Formatting Options', 'product-notes-for-woocommerce' ),
							'type'  => 'title',
							'id'    => 'alg_wc_pn_formatting_options',
						),
					),
					$formatting_settings,
					array(
						array(
							'type' => 'sectionend',
							'id'   => 'alg_wc_pn_formatting_options',
						),
					)
				);
			}

			return $settings;
		}
	}

endif;

return new Alg_WC_PN_Settings_Advanced();
