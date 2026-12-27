<?php
/**
 * Product Notes for WooCommerce - Settings
 *
 * @version 3.2.0
 * @since   1.0.0
 *
 * @author WPFactory
 *
 * @package WPFactory\WC_Product_Notes\Settings
 */

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'Alg_WC_PN_Settings' ) ) :

	/**
	 * Alg_WC_PN_Settings class.
	 *
	 * @version 3.2.0
	 * @since   1.0.0
	 */
	class Alg_WC_PN_Settings extends WC_Settings_Page {

		/**
		 * URL of the Pro version.
		 *
		 * @version 3.3.0
		 * @since   3.3.0
		 */
		const PRO_URL = 'https://wpfactory.com/item/product-notes-for-woocommerce/';

		/**
		 * Constructor.
		 *
		 * @version 3.3.0
		 * @since   1.0.0
		 */
		public function __construct() {
			$this->id    = 'alg_wc_product_notes';
			$this->label = __( 'Product Notes', 'product-notes-for-woocommerce' );

			parent::__construct();

			add_filter( 'woocommerce_admin_settings_sanitize_option', array( $this, 'sanitize_custom' ), PHP_INT_MAX, 3 );

			// Sections.
			require_once plugin_dir_path( __FILE__ ) . 'class-alg-wc-pn-settings-section.php';
			$sections = array(
				'private' => new Alg_WC_PN_Settings_Section(
					'',
					__( 'Private notes', 'product-notes-for-woocommerce' ),
					'private'
				),
				'public'  => new Alg_WC_PN_Settings_Section(
					'public_notes',
					__( 'Public notes', 'product-notes-for-woocommerce' ),
					'public'
				),
			);

			// Labels and packing section.
			$sections['labels'] = require_once plugin_dir_path( __FILE__ ) . 'class-alg-wc-pn-settings-labels.php';

			// Advanced section.
			$sections['advanced'] = require_once plugin_dir_path( __FILE__ ) . 'class-alg-wc-pn-settings-advanced.php';

			// Page.
			add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_admin_scripts' ) );
			add_action( 'all_admin_notices', array( $this, 'output_header' ), 0 );
			add_action( 'woocommerce_admin_field_alg_wc_pn_card_start', array( $this, 'output_card_start' ) );
			add_action( 'woocommerce_admin_field_alg_wc_pn_card_end', array( $this, 'output_card_end' ) );
			add_action( 'woocommerce_admin_field_alg_wc_pn_labels', array( $this, 'output_labels' ) );
		}

		/**
		 * Is it the plugin's settings tab?
		 *
		 * @version 3.3.0
		 * @since   3.3.0
		 *
		 * @return bool
		 */
		public function is_plugin_tab() {
			// phpcs:disable WordPress.Security.NonceVerification.Recommended
			return (
				isset( $_GET['page'], $_GET['tab'] ) &&
				'wc-settings' === sanitize_text_field( wp_unslash( $_GET['page'] ) ) &&
				$this->id === sanitize_text_field( wp_unslash( $_GET['tab'] ) )
			);
			// phpcs:enable WordPress.Security.NonceVerification.Recommended
		}

		/**
		 * Enqueue admin scripts.
		 *
		 * @version 3.3.0
		 * @since   3.3.0
		 */
		public function enqueue_admin_scripts() {
			if ( ! $this->is_plugin_tab() ) {
				return;
			}

			// Caches must not serve an older file.
			$dir = plugin_dir_path( ALG_WC_PRODUCT_NOTES_FILE ) . 'assets/';
			wp_enqueue_style(
				'alg-wc-pn-admin-settings',
				alg_wc_pn()->plugin_url() . '/assets/css/alg-wc-pn-admin.css',
				array(),
				alg_wc_pn()->version . '.' . filemtime( $dir . 'css/alg-wc-pn-admin.css' )
			);
			wp_enqueue_script(
				'alg-wc-pn-admin-settings',
				alg_wc_pn()->plugin_url() . '/assets/js/alg-wc-pn-settings.js',
				array( 'jquery' ),
				alg_wc_pn()->version . '.' . filemtime( $dir . 'js/alg-wc-pn-settings.js' ),
				true
			);
			wp_localize_script(
				'alg-wc-pn-admin-settings',
				'alg_wc_pn_settings',
				array(
					'confirm_delete' => __( 'This deletes notes for good. There is no undo. Delete them now?', 'product-notes-for-woocommerce' ),
				)
			);
		}

		/**
		 * Output the bar at the top of the settings: logo, name, version, links and sections.
		 *
		 * @version 3.3.0
		 * @since   3.3.0
		 */
		public function output_header() {
			if ( ! $this->is_plugin_tab() ) {
				return;
			}
			global $current_section;

			$this->remove_library_title();
			?>
			<?php // The second class is for the scroll script of the WPFactory admin menu library. ?>
			<div class="alg-wc-pn-header wpfam-woocommerce-layout__header has-tabs">
				<div class="alg-wc-pn-header__top">
					<img src="<?php echo esc_url( alg_wc_pn()->plugin_url() . '/assets/images/icon.svg' ); ?>" alt="" width="40" height="40">
					<div class="alg-wc-pn-header__name">
						<h1><?php esc_html_e( 'Product Notes for WooCommerce', 'product-notes-for-woocommerce' ); ?></h1>
						<span>
							<?php
							/* Translators: %s: Version number. */
							echo esc_html( sprintf( __( 'Version %s', 'product-notes-for-woocommerce' ), alg_wc_pn()->version ) );
							?>
						</span>
					</div>
					<div class="alg-wc-pn-header__links">
						<a href="https://wpfactory.com/docs/product-notes-tab/" target="_blank"><?php esc_html_e( 'Documentation', 'product-notes-for-woocommerce' ); ?></a>
						<a href="https://wpfactory.com/contact-us/" target="_blank"><?php esc_html_e( 'Support', 'product-notes-for-woocommerce' ); ?></a>
					</div>
				</div>
				<nav class="alg-wc-pn-header__tabs" aria-label="<?php esc_attr_e( 'Settings sections', 'product-notes-for-woocommerce' ); ?>">
					<?php foreach ( $this->get_sections() as $id => $label ) : ?>
						<a href="<?php echo esc_url( $this->get_section_url( $id ) ); ?>"<?php echo ( (string) $id === (string) $current_section ? ' class="current" aria-current="page"' : '' ); ?>><?php echo esc_html( $label ); ?></a>
					<?php endforeach; ?>
				</nav>
			</div>
			<?php
		}

		/**
		 * Get URL of a settings section.
		 *
		 * @version 3.3.0
		 * @since   3.3.0
		 *
		 * @param string $id Section ID.
		 *
		 * @return string
		 */
		public function get_section_url( $id ) {
			return admin_url( 'admin.php?page=wc-settings&tab=' . $this->id . '&section=' . sanitize_title( $id ) );
		}

		/**
		 * Remove the logo and title that the WPFactory admin menu library prints. For the plugin's settings tab only.
		 *
		 * @version 3.3.0
		 * @since   3.3.0
		 */
		public function remove_library_title() {
			global $wp_filter;
			if ( empty( $wp_filter['all_admin_notices'] ) ) {
				return;
			}
			foreach ( $wp_filter['all_admin_notices']->callbacks as $priority => $callbacks ) {
				foreach ( $callbacks as $callback ) {
					$function = $callback['function'];
					if (
						is_array( $function ) &&
						is_a( $function[0], 'WPFactory\\WPFactory_Admin_Menu\\WC_Settings_Menu_Item_Swapper' ) &&
						'add_page_title' === $function[1]
					) {
						remove_action( 'all_admin_notices', $function, $priority );
					}
				}
			}
		}

		/**
		 * Output sections.
		 *
		 * The sections are tabs in the header.
		 *
		 * @version 3.3.0
		 * @since   3.3.0
		 *
		 * @see Alg_WC_PN_Settings::output_header()
		 */
		public function output_sections() {}

		/**
		 * Output.
		 *
		 * Each settings section is printed as a card. The settings themselves are not changed.
		 *
		 * @version 3.3.0
		 * @since   3.3.0
		 */
		public function output() {
			$fields = array();
			foreach ( $this->get_settings() as $field ) {
				if ( 'title' === $field['type'] ) {
					$fields[] = array( 'type' => 'alg_wc_pn_card_start' );
				}
				$fields[] = $field;
				if ( 'sectionend' === $field['type'] ) {
					$fields[] = array( 'type' => 'alg_wc_pn_card_end' );
				}
			}

			$pro_box = apply_filters( 'alg_wc_pn_settings', $this->get_pro_box_html() );

			echo '<div class="alg-wc-pn' . ( '' !== $pro_box ? ' has-pro-box' : '' ) . '">';
			echo wp_kses_post( $pro_box );
			echo '<div class="alg-wc-pn-main">';
			WC_Admin_Settings::output_fields( $fields );
			echo '</div></div>';
		}

		/**
		 * Output card start.
		 *
		 * @version 3.3.0
		 * @since   3.3.0
		 */
		public function output_card_start() {
			echo '<div class="alg-wc-pn-card">';
		}

		/**
		 * Output card end.
		 *
		 * @version 3.3.0
		 * @since   3.3.0
		 */
		public function output_card_end() {
			echo '</div>';
		}

		/**
		 * Get "Do more with Pro" box HTML.
		 *
		 * @version 3.3.0
		 * @since   3.3.0
		 *
		 * @return string
		 */
		public function get_pro_box_html() {
			$features = array(
				__( 'Notes in orders and order emails', 'product-notes-for-woocommerce' ),
				__( 'Notes on packing slips and invoices', 'product-notes-for-woocommerce' ),
				__( 'Labels with a color, e.g., Supplier or Fragile', 'product-notes-for-woocommerce' ),
				__( 'One note for a whole category or tag', 'product-notes-for-woocommerce' ),
				__( 'Packing check: staff read the notes before an order is completed', 'product-notes-for-woocommerce' ),
				__( 'Import, export, quick edit and bulk edit', 'product-notes-for-woocommerce' ),
				__( 'Find products by the text of their notes', 'product-notes-for-woocommerce' ),
			);
			return '<div class="alg-wc-pn-card alg-wc-pn-pro-box">' .
				'<h2>' . esc_html__( 'Do more with Pro', 'product-notes-for-woocommerce' ) . '</h2>' .
				'<ul><li>' . implode( '</li><li>', array_map( 'esc_html', $features ) ) . '</li></ul>' .
				'<a class="button button-primary" target="_blank" href="' . esc_url( self::PRO_URL ) . '">' . esc_html__( 'Get the Pro version', 'product-notes-for-woocommerce' ) . '</a>' .
			'</div>';
		}

		/**
		 * Mark fields that work in the Pro version only: without Pro they are disabled, get a badge, and are never saved.
		 *
		 * @version 3.3.0
		 * @since   3.3.0
		 *
		 * @param array $fields Fields.
		 *
		 * @return array
		 */
		public static function mark_pro_fields( $fields ) {
			$disabled = apply_filters( 'alg_wc_pn_settings', array( 'disabled' => 'disabled' ), 'array' );
			if ( empty( $disabled ) ) {
				return $fields;
			}
			foreach ( $fields as &$field ) {
				if ( in_array( $field['type'], array( 'title', 'sectionend' ), true ) ) {
					continue;
				}
				$field['custom_attributes'] = array_merge( ( $field['custom_attributes'] ?? array() ), $disabled );
				$field['is_option']         = false;
				if ( 'checkbox' === $field['type'] ) {
					$field['default'] = 'no'; // A locked option is never on.
				}
				$field['desc']              = ( $field['desc'] ?? '' ) .
					' <a class="alg-wc-pn-pro-badge" target="_blank" href="' . esc_url( self::PRO_URL ) . '">' . esc_html__( 'Pro', 'product-notes-for-woocommerce' ) . '</a>';
			}
			unset( $field );
			return $fields;
		}

		/**
		 * Output the labels table.
		 *
		 * @version 3.3.0
		 * @since   3.3.0
		 *
		 * @param array $field Field.
		 */
		public function output_labels( $field ) {
			$labels      = apply_filters( 'alg_wc_pn_labels', alg_wc_pn_get_default_labels() );
			$is_disabled = ! empty( $field['custom_attributes']['disabled'] );
			$name        = $field['id'];
			$row         = function ( $i, $id, $label ) use ( $name, $is_disabled ) {
				?>
				<tr>
					<td>
						<input type="hidden" name="<?php echo esc_attr( "{$name}[{$i}][id]" ); ?>" value="<?php echo esc_attr( $id ); ?>"<?php disabled( $is_disabled ); ?>>
						<input type="color" name="<?php echo esc_attr( "{$name}[{$i}][color]" ); ?>" value="<?php echo esc_attr( $label['color'] ); ?>" aria-label="<?php esc_attr_e( 'Color', 'product-notes-for-woocommerce' ); ?>"<?php disabled( $is_disabled ); ?>>
					</td>
					<td><input type="text" name="<?php echo esc_attr( "{$name}[{$i}][name]" ); ?>" value="<?php echo esc_attr( $label['name'] ); ?>" placeholder="<?php esc_attr_e( 'Label name', 'product-notes-for-woocommerce' ); ?>" aria-label="<?php esc_attr_e( 'Label name', 'product-notes-for-woocommerce' ); ?>"<?php disabled( $is_disabled ); ?>></td>
					<td><button type="button" class="button-link alg-wc-pn-label-remove"<?php disabled( $is_disabled ); ?>><?php esc_html_e( 'Remove', 'product-notes-for-woocommerce' ); ?></button></td>
				</tr>
				<?php
			};
			$new         = array(
				'name'  => '',
				'color' => '#50575e',
			);
			?>
			<tr>
				<th scope="row" class="titledesc"><?php echo esc_html( $field['title'] ); ?></th>
				<td class="forminp">
					<input type="hidden" name="<?php echo esc_attr( $name ); ?>[none][name]" value=""<?php disabled( $is_disabled ); ?>>
					<table class="alg-wc-pn-labels"><tbody>
						<?php
						$i = 0;
						foreach ( $labels as $id => $label ) {
							$row( $i, $id, $label );
							++$i;
						}
						?>
					</tbody></table>
					<template id="alg-wc-pn-label-row"><?php $row( 'new_%num%', '', $new ); ?></template>
					<p><button type="button" class="button" id="alg-wc-pn-label-add"<?php disabled( $is_disabled ); ?>><?php esc_html_e( 'Add label', 'product-notes-for-woocommerce' ); ?></button></p>
					<p class="description"><?php echo wp_kses_post( $field['desc'] ); ?></p>
				</td>
			</tr>
			<?php
		}

		/**
		 * Sanitize custom.
		 *
		 * @version 2.3.1
		 * @since   2.2.0
		 *
		 * @param mixed $value     The sanitized value.
		 * @param array $option    The option array.
		 * @param mixed $raw_value The raw value.
		 */
		public function sanitize_custom( $value, $option, $raw_value ) {
			if ( ! empty( $option['alg_wc_pn_sanitize'] ) ) {
				switch ( $option['alg_wc_pn_sanitize'] ) {
					case 'textarea':
						$value = wp_kses_post( trim( $raw_value ) );
						break;
					default:
						$func  = $option['alg_wc_pn_sanitize'];
						$value = ( function_exists( $func ) ? $func( $raw_value ) : $value );
						break;
				}
			}
			return $value;
		}

		/**
		 * Get settings.
		 *
		 * @version 2.0.0
		 * @since   1.0.0
		 */
		public function get_settings() {
			global $current_section;
			return array_merge(
				apply_filters( 'woocommerce_get_settings_' . $this->id . '_' . $current_section, array() ), // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound
				array(
					array(
						'title' => __( 'Reset Settings', 'product-notes-for-woocommerce' ),
						'type'  => 'title',
						'id'    => $this->id . '_' . $current_section . '_reset_options',
					),
					array(
						'title'    => __( 'Reset section settings', 'product-notes-for-woocommerce' ),
						'desc'     => '<strong>' . __( 'Reset', 'product-notes-for-woocommerce' ) . '</strong>',
						'desc_tip' => __( 'Check the box and save changes to reset.', 'product-notes-for-woocommerce' ),
						'id'       => $this->id . '_' . $current_section . '_reset',
						'default'  => 'no',
						'type'     => 'checkbox',
					),
					array(
						'type' => 'sectionend',
						'id'   => $this->id . '_' . $current_section . '_reset_options',
					),
				)
			);
		}

		/**
		 * Maybe reset settings.
		 *
		 * @version 1.0.0
		 * @since   1.0.0
		 */
		public function maybe_reset_settings() {
			global $current_section;
			if ( 'yes' === get_option( $this->id . '_' . $current_section . '_reset', 'no' ) ) {
				foreach ( $this->get_settings() as $value ) {
					if ( isset( $value['id'] ) ) {
						$id = explode( '[', $value['id'] );
						delete_option( $id[0] );
					}
				}
				add_action( 'admin_notices', array( $this, 'admin_notices_settings_reset_success' ), PHP_INT_MAX );
			}
		}

		/**
		 * Admin notices settings reset success.
		 *
		 * @version 3.2.0
		 * @since   1.0.0
		 */
		public function admin_notices_settings_reset_success() {
			echo '<div class="notice notice-warning is-dismissible"><p><strong>' .
				esc_html__( 'Your settings have been reset.', 'product-notes-for-woocommerce' ) .
			'</strong></p></div>';
		}

		/**
		 * Save.
		 *
		 * @version 1.1.2
		 * @since   1.0.0
		 */
		public function save() {
			parent::save();
			$this->maybe_reset_settings();
			do_action( 'alg_wc_product_note_settings_after_save' );
		}
	}

endif;

return new Alg_WC_PN_Settings();
