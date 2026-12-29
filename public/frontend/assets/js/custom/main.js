$ = jQuery;

window.onload = () => {
	//start loading page
	setTimeout(() => {
		$("body").removeClass("loader-start");
	}, 4000);

	// Sélectionnez toutes les div et span de la page
	const elements = document.querySelectorAll(
		".content-editor div, .content-editor span ,.content-editor p"
	);
	// Parcourez chaque élément
	elements.forEach((element) => {
		// Supprimez les balises <br> et &nbsp; du contenu de l'élément
		var modifiedString = element.innerHTML.replace(
			/(\s*<br\s*\/?>\s*|&nbsp;|\s*)/g,
			""
		);
		// Vérifiez si le contenu nettoyé est vide ou composé uniquement d'espaces
		const isEmpty = /^\s*$/.test(modifiedString);
		// Si l'élément est vide, supprimez-le
		if (isEmpty) {
			element.remove();
		}
	});
};
$(document).ready(function () {
	// toggleSubMenuPage5();
	siteMapShowContent();
	showElementContactForm();
	// addFixedClassOnScroll();
	showHelpOnScollUp();
});

// $(window).scroll(function () {
//   var scroll = $(window).scrollTop();
//   if (scroll > 50) {
//     $("#help").addClass("active");
//   } else {
//     $("#help").removeClass("active");
//   }
// });

function showHelpOnScollUp() {
	let lastScrollTop = 0;

	$(window).scroll(function () {
		var scrollTop = $(this).scrollTop();

		if (scrollTop < lastScrollTop) {
			// Scroll vers le haut
			$("#help").addClass("active");
		} else {
			// Scroll vers le bas
			$("#help").removeClass("active");
		}

		lastScrollTop = scrollTop;
	});
}

function showElementContactForm() {
	$("#contact_type").on("click", function () {
		var selectElement = document.getElementById("contact_type");
		var divElements = document.querySelectorAll(
			".show-element, .hidden-element"
		);
		let contact_email = document.getElementById("contact_email");
		let contact_centerName = document.getElementById("contact_centerName");

		const form = document.getElementById("form-contact");

		selectElement.addEventListener("change", function () {
			var selectedOption = selectElement.options[selectElement.selectedIndex];
			var selectedOptionText = selectedOption.innerText;
			/**
			 * add required and remove required
			 */

			if (selectedOptionText.toLowerCase() === "grand public") {
				divElements.forEach(function (divElement) {
					divElement.classList.remove("active");
					addRequiredWhenChoice(selectedOptionText.toLowerCase());
					resetSpecificFields();
				});
			} else {
				divElements.forEach(function (divElement) {
					divElement.classList.add("active");
					addRequiredWhenChoice(selectedOptionText.toLowerCase());
					resetSpecificFields();
				});
			}
		});
	});
}

function siteMapShowContent() {
	$(".site-map .list-menu-page .item-menu-page.show-content").on(
		"click",
		function () {
			var dataId = $(this).data("id");
			$(".site-map").find(".list-content-menu").hide();
			$(".item-menu-page").removeClass("active");
			$(".site-map")
				.find('.list-content-menu[data-id="' + dataId + '"]')
				.show();
			$(this).addClass("active");
		}
	);
}

$(window).scroll(function () {
	var scroll = $(window).scrollTop();
	var scrollTo = scroll > 183;
	var scrollToMobile = scroll > 129;
	if ($(window).width() > 1024) {
		if (scrollTo) {
			$(".breadcrumb").addClass("fixed");
			$(".body-single").addClass("active");
		} else {
			$(".breadcrumb").removeClass("fixed");
			$(".body-single").removeClass("active");
		}
	}
	if ($(window).width() < 1024) {
		if (scrollToMobile) {
			$(".breadcrumb").addClass("fixed");
			$(".body-single").addClass("active");
		} else {
			$(".breadcrumb").removeClass("fixed");
			$(".body-single").removeClass("active");
		}
	}
});

function addRequiredWhenChoice(value) {
	let classInputError = "input-error";
	let emailInput = document.getElementById("contact_email");
	let messageTextarea = document.getElementById("contact_message");
	let questionTextarea = document.getElementById("contact_questions");
	let localisationSelect = document.getElementById("contact_Localisation");
	let contact_centerName = document.getElementById("contact_centerName");

	$(".alert-message").removeClass("active");
	$("span.message-text").removeClass("message-error").text("");

	if (value == "grand public") {
		//remove required for input question and location
		questionTextarea.removeAttribute("required");
		contact_centerName.removeAttribute("required");
		localisationSelect.removeAttribute("required");
		emailInput.classList.remove(classInputError);
		questionTextarea.classList.remove(classInputError);
		contact_centerName.classList.remove(classInputError);
		localisationSelect.classList.remove(classInputError);

		//add require for input message
		messageTextarea.setAttribute("required", "true");
	} else {
		//add required for input question and location
		questionTextarea.setAttribute("required", "true");
		localisationSelect.setAttribute("required", "true");
		contact_centerName.setAttribute("required", "true");

		//remove require for input message
		emailInput.classList.remove(classInputError);
		messageTextarea.classList.remove(classInputError);
		messageTextarea.removeAttribute("required");
	}
}

function resetSpecificFields() {
	var form = document.getElementById("form-contact");
	var contactTypeSelect = document.getElementById("contact_type");
	var currentContactType = contactTypeSelect.value;
	form.reset();
	contactTypeSelect.value = currentContactType;
}

// Show/hide summary button on scroll
// $(document).ready(function () {
// 	var lastScrollTop = 0;
// 	$(window).on("scroll", function () {
// 		var st = $(this).scrollTop();
// 		if (st > lastScrollTop) {
// 			$(".summary-button-container").removeClass("active");
// 		} else {
// 			$(".summary-button-container").addClass("active");
// 		}
// 		lastScrollTop = st;
// 	});
// });

// function toggleSubMenuPage5() {
//   $(".link-item-sub-menu-page").on("click", function (evn) {
//     evn.preventDefault();
//     var Sub_menu_page = $(this)
//       .closest(".item-sub-menu-page")
//       .find(".sub-menu-page-5");
//     Sub_menu_page.slideToggle();
//   });
// }
