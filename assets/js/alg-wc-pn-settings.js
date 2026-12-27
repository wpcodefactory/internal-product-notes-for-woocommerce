/**
 * Product Notes for WooCommerce - Settings JS
 *
 * @version 3.3.0
 * @since   3.3.0
 *
 * @author WPFactory
 */

jQuery(function ($) {
	// Phones: scroll the tabs to the open one.
	$(".alg-wc-pn-header nav").each(function () {
		var current = this.querySelector(".current");
		if (current && this.scrollWidth > this.clientWidth) {
			var a = this.getBoundingClientRect();
			var b = current.getBoundingClientRect();
			this.scrollLeft += b.left + b.width / 2 - a.left - a.width / 2;
		}
	});

	// Labels.
	var num = 0;
	$("#alg-wc-pn-label-add").on("click", function () {
		var html = $("#alg-wc-pn-label-row").html().replace(/%num%/g, ++num);
		$(html).appendTo(".alg-wc-pn-labels tbody").find("input[type=text]").trigger("focus");
	});
	$(".alg-wc-pn-labels").on("click", ".alg-wc-pn-label-remove", function () {
		$(this).closest("tr").remove();
		$("#mainform :input[name=save]").prop("disabled", false);
	});

	// Ask before notes are deleted.
	$("#mainform").on("submit", function (event) {
		if (
			$(this).find("input:checked[id*=_tool_delete_all]").length &&
			!window.confirm(alg_wc_pn_settings.confirm_delete)
		) {
			event.preventDefault();
			event.stopImmediatePropagation();
			$(this).find("[name=save]").removeClass("is-busy").prop("disabled", false);
		}
	});
});
