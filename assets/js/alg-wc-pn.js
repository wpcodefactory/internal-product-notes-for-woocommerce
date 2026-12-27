/**
 * Product Notes for WooCommerce - Admin JS
 *
 * @version 3.3.0
 * @since   2.0.0
 *
 * @author WPFactory
 */

jQuery(document).ready(function () {
	/**
	 * Add fields.
	 *
	 * @version 3.3.0
	 * @since   2.0.0
	 *
	 * @todo (dev) "delete" with AJAX
	 */
	["private", "public"].forEach(function (type) {
		var id = alg_wc_pn[type + "_id"];
		jQuery("#" + id + "_add").click(function () {
			var num = parseInt(jQuery("#" + id + "_num").val());
			var name = "[" + num + "]";
			var ta =
				'<textarea name="' + id + name + '" id="' + id + "_" + num + '" class="' + id + '"></textarea><br>';
			var fields = alg_wc_pn[type + "_fields"];
			var del =
				'<input type="checkbox" name="' + id + "_del" + name + '" id="' + id + "_del_" + num + '"> ' +
				'<label for="' + id + "_del_" + num + '">' + alg_wc_pn.delete_text + "</label>";
			jQuery("div." + id + "_wrap").prepend(
				"<hr>" + ta + (fields ? fields.replace(/%num%/g, num) + "<br>" : "") + del,
			);
			if (alg_wc_pn[type + "_is_wp_editor"]) {
				wp.editor.initialize(id + "_" + num, alg_wc_pn_get_wp_editor_settings());
			}
			jQuery("#" + id + "_num").val(num + 1);
		});
	});

	/**
	 * Get WP editor settings.
	 *
	 * @version 2.5.1
	 * @since   2.5.1
	 *
	 * @see /wp-includes/class-wp-editor.php
	 * @see https://codex.wordpress.org/Javascript_Reference/wp.editor
	 * @see https://wordpress.stackexchange.com/questions/274592/how-to-create-wp-editor-using-javascript
	 * @see https://make.wordpress.org/core/2017/05/20/editor-api-changes-in-4-8/
	 * @see https://gist.github.com/rheinardkorf/aec4d46d3833d2f7a6a27c4481ba0b44
	 *
	 * @todo (dev) match settings with PHP `wp_editor()`, e.g., `dragDropUpload`, `rows`, etc.
	 */
	function alg_wc_pn_get_wp_editor_settings() {
		return {
			tinymce: {
				wpautop: true,
				plugins:
					"charmap colorpicker compat3x directionality fullscreen hr image lists media paste tabfocus textcolor wordpress wpautoresize wpdialogs wpeditimage wpemoji wpgallery wplink wptextpattern wpview",
				toolbar1:
					"formatselect bold italic bullist numlist blockquote alignleft aligncenter alignright link wp_more fullscreen",
			},
			quicktags: true,
			mediaButtons: true,
		};
	}
});
