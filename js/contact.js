"use strict";
// Sends the contact form without leaving the page.
jQuery(function ($) {
	$("#contact_form").on("submit", function (event) {
		event.preventDefault();
		var form = $(this);
		var button = form.find("button[type=submit]").prop("disabled", true);
		var result = form.find(".mb-form-result").removeClass("is-error").text("");

		$.ajax({ url: form.attr("action"), method: "POST", data: form.serialize(), dataType: "json" })
			.done(function (response) {
				var ok = response && response.type === "message";
				result.toggleClass("is-error", !ok).text(response && response.text ? response.text : "Sorry, your message could not be sent.");
				if (ok) { form[0].reset(); }
			})
			.fail(function () {
				result.addClass("is-error").text("Sorry, your message could not be sent. Please try again later.");
			})
			.always(function () { button.prop("disabled", false); });
	});
});
