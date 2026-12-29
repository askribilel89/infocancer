$(document).ready(function () {
	let isTabbing = false;

	$(window).on("keydown", function (e) {
		if (e.key === "Tab") {
			isTabbing = true;
		}
	});

	$(window).on("mousedown", function () {
		isTabbing = false;
	});

	$(document).on("focusin", "input, select, textarea", function () {
		if (isTabbing) {
			$(this).addClass("user-is-tabbing");
		}
	});

	$(document).on("focusout", "input, select, textarea", function () {
		$(this).removeClass("user-is-tabbing");
	});
});
