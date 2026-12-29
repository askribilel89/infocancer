$(document).ready(function () {
	toggleSearch();
	if ($(window).width() < 1024) {
		toggleMenuMobile();
		toggleBurger();
		OpenPopupMobile();
		ClosePopupSubMenu();
		OpenSecondPopupSubMenu();
		CloseSecondPopupSubMenu();
		if (!$(".menu-mobile-open").hasClass("active")) {
			$(".item-nav:first").addClass("active");
			$(".menu-mobile-open:first").addClass("active");
		}

		openPopupMenuLocation();
		closePopupMenuLocation();
		closePopupMenuLocationOutside();
	}
	toggleSubMenu();
	toggleSubMenuPage();
	toggleSubMenuSingle();
	toggleSubMenuSingleOrder2();

	toogleSubMenuWithEnter();

	toogleHeaderMenu();

	skipLinks();
});

function toggleSearch() {
	$("#header .loop-search").click(function () {
		$(".search").toggleClass("active");
	});

	$("#header .loop-search").on("keydown", function (e) {
		if (e.key === "Enter" || e.keyCode === 13) {
			e.preventDefault();
			$(".search").toggleClass("active");
		}
	});
}
function toggleSubMenu() {
	$(".link-item-menu").on("click", function () {
		var Sub_menu = $(this).parent(".item-menu");
		$(".link-item-menu").removeClass("active");
		if (Sub_menu.hasClass("active")) {
			$(".link-item-menu").removeClass("active");
			closeSubMenuMobile(Sub_menu);
			closeAllSubMenus();
		} else {
			$(this).find(".link-item-menu").addClass("active");
			openSubMenuMobile(Sub_menu);
			$(this).addClass("active");
		}
	});

	$(".item-menu.sub-menu-open").on("keydown", function (e) {
		if (e.key === "Enter" || e.keyCode === 13) {
			e.stopPropagation();
			if ($(this).hasClass("active")) {
				$(this).find(".link-item-menu").removeClass("active");
				closeSubMenuMobile($(this));
				closeAllSubMenus();
			} else {
				$(this).find(".link-item-menu").addClass("active");
				openSubMenuMobile($(this));
				$(this).addClass("active");
			}
		}
	});

	function openSubMenuMobile(Sub_menu) {
		Sub_menu.addClass("active");
	}

	function closeSubMenuMobile(Sub_menu) {
		Sub_menu.removeClass("active");
	}

	function closeAllSubMenus() {
		$(".item-menu").removeClass("active");
		$(".link-item-menu").removeClass("active");
	}
}
function toggleMenuMobile() {
	$(".item-nav").on("click", function () {
		var menu = $(this).find(".menu");
		if (menu.hasClass("active")) {
			closeMenuMobile();
			// $(this).removeClass('active');
		} else {
			closeAllMenus();
			$(this).addClass("active");
			openMenuMobile(menu);
		}
	});

	function openMenuMobile(menu) {
		menu.addClass("active");
	}

	function closeMenuMobile() {
		$(this).removeClass("active");
	}

	function closeAllMenus() {
		$(".item-nav").find(".menu").removeClass("active");
		$(".item-nav").removeClass("active");
	}
}
function toggleBurger() {
	$("#header .burger").on("click", function () {
		$(this).toggleClass("active");
		$(".nav-bar").toggleClass("active");
		$("#header").toggleClass("active");
	});
}
function toggleSubMenuPage() {
	$(".open-sub-menu").on("click", function () {
		var Sub_menu_page = $(this).parent().find(".sub-menu-page");
		Sub_menu_page.slideToggle();
	});
}

function toggleSubMenuSingle() {
	$(".link-item-menu-page").on("click", function () {
		var Sub_menu_page = $(this)
			.closest(".item-menu-page")
			.find(".sub-menu-page");
		Sub_menu_page.slideToggle();
	});
}
function toggleSubMenuSingleOrder2() {
	$(".link-item-sub-menu-page").on("click", function () {
		var Sub_menu_page = $(this).parent().find(".sub-menu-page-5");
		Sub_menu_page.slideToggle();
	});
}
function OpenPopupMobile() {
	$(".open-popup-mobile").on("click", function (even) {
		even.preventDefault();
		$(this).parent().find(".popup-sub-menu").addClass("active");
	});
}
function ClosePopupSubMenu() {
	$(".close-popup").on("click", function () {
		$(".popup-sub-menu").removeClass("active");
	});
}
function OpenSecondPopupSubMenu() {
	$(".open-second-popup").on("click", function (opensecondpopup) {
		opensecondpopup.preventDefault();
		$(this).parent().find(".second-popup-sub-menu").addClass("active");
	});
}
function CloseSecondPopupSubMenu() {
	$(".close-popup-5").on("click", function () {
		$(".second-popup-sub-menu").removeClass("active"); // Corrected selector
	});
}
function closePopupMenuLocation() {
	setTimeout(function () {
		$(".popup-menu-location").removeClass("active");
	}, 2000);
	$(".popup-menu-location .close-popup").on("click", function () {
		$(".popup-menu-location").removeClass("active"); // Corrected selector
	});
}
function openPopupMenuLocation() {
	$(".open-menu-location").on("click", function (ev) {
		ev.stopPropagation(); // Prevent the click event from propagating to the document
		$(".popup-menu-location").addClass("active"); // Corrected selector
	});
}
function closePopupMenuLocationOutside() {
	var menu_popup = $(".popup-menu-location");
	$(document).on("click", function (event) {
		if (
			!menu_popup.is(event.target) &&
			menu_popup.has(event.target).length === 0
		) {
			$(".popup-menu-location").removeClass("active");
		}
	});
}
function toogleSubMenuWithEnter() {
	$(".item-menu-page,.item-menu").on("keydown", function (e) {
		if (e.key === "Enter" || e.keyCode === 13) {
			var Sub_menu_page = $(this).find(".sub-menu-page");
			Sub_menu_page.slideToggle();
		}
	});
}
function toogleHeaderMenu() {
	const itemNav = $("#header .nav-bar .content-nav .list-nav .item-nav ");

	$(itemNav).on("keydown", function (e) {
		if (e.key === "Enter" || e.keyCode === 13) {
			e.stopPropagation();
			const isActive = $(this).hasClass("active-focus");
			$(itemNav).removeClass("active-focus");
			if (!isActive) {
				$(this).addClass("active-focus");
			}
			$(this).find(".menu").toggleClass("active");
		}
	});

	$(itemNav).on("mouseenter", function () {
		$(itemNav).removeClass("active-focus");
	});

	$("#header .nav-bar .content-nav .list-nav .item-nav .link-focus").on(
		"focus",
		function () {
			$(this).closest(".item-menu").addClass("focus-visible-outline");
		}
	);

	$("#header .nav-bar .content-nav .list-nav .item-nav .link-focus").on(
		"focusout",
		function () {
			$(this).closest(".item-menu").removeClass("focus-visible-outline");
		}
	);
}
function skipLinks() {
	$(".nav-skiplinks").on("focusin", function () {
		$(".nav-skiplinks").addClass("active");
		$('#header').addClass('skiplinks-active');
	});

	$(".nav-skiplinks").on("focusout", function () {
		$(".nav-skiplinks").removeClass("active");
		$('#header').removeClass('skiplinks-active');
	});
}
