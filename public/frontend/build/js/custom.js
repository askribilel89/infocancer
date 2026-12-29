"use strict";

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
    var Sub_menu_page = $(this).closest(".item-menu-page").find(".sub-menu-page");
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
    if (!menu_popup.is(event.target) && menu_popup.has(event.target).length === 0) {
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
  var itemNav = $("#header .nav-bar .content-nav .list-nav .item-nav ");
  $(itemNav).on("keydown", function (e) {
    if (e.key === "Enter" || e.keyCode === 13) {
      e.stopPropagation();
      var isActive = $(this).hasClass("active-focus");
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
  $("#header .nav-bar .content-nav .list-nav .item-nav .link-focus").on("focus", function () {
    $(this).closest(".item-menu").addClass("focus-visible-outline");
  });
  $("#header .nav-bar .content-nav .list-nav .item-nav .link-focus").on("focusout", function () {
    $(this).closest(".item-menu").removeClass("focus-visible-outline");
  });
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
"use strict";

$ = jQuery;
window.onload = function () {
  //start loading page
  setTimeout(function () {
    $("body").removeClass("loader-start");
  }, 4000);

  // Sélectionnez toutes les div et span de la page
  var elements = document.querySelectorAll(".content-editor div, .content-editor span ,.content-editor p");
  // Parcourez chaque élément
  elements.forEach(function (element) {
    // Supprimez les balises <br> et &nbsp; du contenu de l'élément
    var modifiedString = element.innerHTML.replace(/(\s*<br\s*\/?>\s*|&nbsp;|\s*)/g, "");
    // Vérifiez si le contenu nettoyé est vide ou composé uniquement d'espaces
    var isEmpty = /^\s*$/.test(modifiedString);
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
  var lastScrollTop = 0;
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
    var divElements = document.querySelectorAll(".show-element, .hidden-element");
    var contact_email = document.getElementById("contact_email");
    var contact_centerName = document.getElementById("contact_centerName");
    var form = document.getElementById("form-contact");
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
  $(".site-map .list-menu-page .item-menu-page.show-content").on("click", function () {
    var dataId = $(this).data("id");
    $(".site-map").find(".list-content-menu").hide();
    $(".item-menu-page").removeClass("active");
    $(".site-map").find('.list-content-menu[data-id="' + dataId + '"]').show();
    $(this).addClass("active");
  });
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
  var classInputError = "input-error";
  var emailInput = document.getElementById("contact_email");
  var messageTextarea = document.getElementById("contact_message");
  var questionTextarea = document.getElementById("contact_questions");
  var localisationSelect = document.getElementById("contact_Localisation");
  var contact_centerName = document.getElementById("contact_centerName");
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
"use strict";

$(document).ready(function () {
  var images = document.getElementsByClassName("imagePopup");
  $(".imagePopup").on('click', function () {
    var modal = document.getElementById("modalImagePopup");
    var modalImg = document.getElementById("img01");
    var captionText = document.getElementById("caption");
    modal.style.display = "block";
    modalImg.src = $(this).attr('data-src-popup');
    captionText.innerHTML = this.alt;
    var span = document.getElementsByClassName("close")[0];
    span.addEventListener('click', function () {
      modal.style.display = "none";
    });
    modalImg.addEventListener('click', function () {
      modal.style.display = "none";
    });
  });
});
"use strict";

function _typeof(o) { "@babel/helpers - typeof"; return _typeof = "function" == typeof Symbol && "symbol" == typeof Symbol.iterator ? function (o) { return typeof o; } : function (o) { return o && "function" == typeof Symbol && o.constructor === Symbol && o !== Symbol.prototype ? "symbol" : typeof o; }, _typeof(o); }
function _regeneratorRuntime() { "use strict"; /*! regenerator-runtime -- Copyright (c) 2014-present, Facebook, Inc. -- license (MIT): https://github.com/facebook/regenerator/blob/main/LICENSE */ _regeneratorRuntime = function _regeneratorRuntime() { return e; }; var t, e = {}, r = Object.prototype, n = r.hasOwnProperty, o = Object.defineProperty || function (t, e, r) { t[e] = r.value; }, i = "function" == typeof Symbol ? Symbol : {}, a = i.iterator || "@@iterator", c = i.asyncIterator || "@@asyncIterator", u = i.toStringTag || "@@toStringTag"; function define(t, e, r) { return Object.defineProperty(t, e, { value: r, enumerable: !0, configurable: !0, writable: !0 }), t[e]; } try { define({}, ""); } catch (t) { define = function define(t, e, r) { return t[e] = r; }; } function wrap(t, e, r, n) { var i = e && e.prototype instanceof Generator ? e : Generator, a = Object.create(i.prototype), c = new Context(n || []); return o(a, "_invoke", { value: makeInvokeMethod(t, r, c) }), a; } function tryCatch(t, e, r) { try { return { type: "normal", arg: t.call(e, r) }; } catch (t) { return { type: "throw", arg: t }; } } e.wrap = wrap; var h = "suspendedStart", l = "suspendedYield", f = "executing", s = "completed", y = {}; function Generator() {} function GeneratorFunction() {} function GeneratorFunctionPrototype() {} var p = {}; define(p, a, function () { return this; }); var d = Object.getPrototypeOf, v = d && d(d(values([]))); v && v !== r && n.call(v, a) && (p = v); var g = GeneratorFunctionPrototype.prototype = Generator.prototype = Object.create(p); function defineIteratorMethods(t) { ["next", "throw", "return"].forEach(function (e) { define(t, e, function (t) { return this._invoke(e, t); }); }); } function AsyncIterator(t, e) { function invoke(r, o, i, a) { var c = tryCatch(t[r], t, o); if ("throw" !== c.type) { var u = c.arg, h = u.value; return h && "object" == _typeof(h) && n.call(h, "__await") ? e.resolve(h.__await).then(function (t) { invoke("next", t, i, a); }, function (t) { invoke("throw", t, i, a); }) : e.resolve(h).then(function (t) { u.value = t, i(u); }, function (t) { return invoke("throw", t, i, a); }); } a(c.arg); } var r; o(this, "_invoke", { value: function value(t, n) { function callInvokeWithMethodAndArg() { return new e(function (e, r) { invoke(t, n, e, r); }); } return r = r ? r.then(callInvokeWithMethodAndArg, callInvokeWithMethodAndArg) : callInvokeWithMethodAndArg(); } }); } function makeInvokeMethod(e, r, n) { var o = h; return function (i, a) { if (o === f) throw Error("Generator is already running"); if (o === s) { if ("throw" === i) throw a; return { value: t, done: !0 }; } for (n.method = i, n.arg = a;;) { var c = n.delegate; if (c) { var u = maybeInvokeDelegate(c, n); if (u) { if (u === y) continue; return u; } } if ("next" === n.method) n.sent = n._sent = n.arg;else if ("throw" === n.method) { if (o === h) throw o = s, n.arg; n.dispatchException(n.arg); } else "return" === n.method && n.abrupt("return", n.arg); o = f; var p = tryCatch(e, r, n); if ("normal" === p.type) { if (o = n.done ? s : l, p.arg === y) continue; return { value: p.arg, done: n.done }; } "throw" === p.type && (o = s, n.method = "throw", n.arg = p.arg); } }; } function maybeInvokeDelegate(e, r) { var n = r.method, o = e.iterator[n]; if (o === t) return r.delegate = null, "throw" === n && e.iterator.return && (r.method = "return", r.arg = t, maybeInvokeDelegate(e, r), "throw" === r.method) || "return" !== n && (r.method = "throw", r.arg = new TypeError("The iterator does not provide a '" + n + "' method")), y; var i = tryCatch(o, e.iterator, r.arg); if ("throw" === i.type) return r.method = "throw", r.arg = i.arg, r.delegate = null, y; var a = i.arg; return a ? a.done ? (r[e.resultName] = a.value, r.next = e.nextLoc, "return" !== r.method && (r.method = "next", r.arg = t), r.delegate = null, y) : a : (r.method = "throw", r.arg = new TypeError("iterator result is not an object"), r.delegate = null, y); } function pushTryEntry(t) { var e = { tryLoc: t[0] }; 1 in t && (e.catchLoc = t[1]), 2 in t && (e.finallyLoc = t[2], e.afterLoc = t[3]), this.tryEntries.push(e); } function resetTryEntry(t) { var e = t.completion || {}; e.type = "normal", delete e.arg, t.completion = e; } function Context(t) { this.tryEntries = [{ tryLoc: "root" }], t.forEach(pushTryEntry, this), this.reset(!0); } function values(e) { if (e || "" === e) { var r = e[a]; if (r) return r.call(e); if ("function" == typeof e.next) return e; if (!isNaN(e.length)) { var o = -1, i = function next() { for (; ++o < e.length;) if (n.call(e, o)) return next.value = e[o], next.done = !1, next; return next.value = t, next.done = !0, next; }; return i.next = i; } } throw new TypeError(_typeof(e) + " is not iterable"); } return GeneratorFunction.prototype = GeneratorFunctionPrototype, o(g, "constructor", { value: GeneratorFunctionPrototype, configurable: !0 }), o(GeneratorFunctionPrototype, "constructor", { value: GeneratorFunction, configurable: !0 }), GeneratorFunction.displayName = define(GeneratorFunctionPrototype, u, "GeneratorFunction"), e.isGeneratorFunction = function (t) { var e = "function" == typeof t && t.constructor; return !!e && (e === GeneratorFunction || "GeneratorFunction" === (e.displayName || e.name)); }, e.mark = function (t) { return Object.setPrototypeOf ? Object.setPrototypeOf(t, GeneratorFunctionPrototype) : (t.__proto__ = GeneratorFunctionPrototype, define(t, u, "GeneratorFunction")), t.prototype = Object.create(g), t; }, e.awrap = function (t) { return { __await: t }; }, defineIteratorMethods(AsyncIterator.prototype), define(AsyncIterator.prototype, c, function () { return this; }), e.AsyncIterator = AsyncIterator, e.async = function (t, r, n, o, i) { void 0 === i && (i = Promise); var a = new AsyncIterator(wrap(t, r, n, o), i); return e.isGeneratorFunction(r) ? a : a.next().then(function (t) { return t.done ? t.value : a.next(); }); }, defineIteratorMethods(g), define(g, u, "Generator"), define(g, a, function () { return this; }), define(g, "toString", function () { return "[object Generator]"; }), e.keys = function (t) { var e = Object(t), r = []; for (var n in e) r.push(n); return r.reverse(), function next() { for (; r.length;) { var t = r.pop(); if (t in e) return next.value = t, next.done = !1, next; } return next.done = !0, next; }; }, e.values = values, Context.prototype = { constructor: Context, reset: function reset(e) { if (this.prev = 0, this.next = 0, this.sent = this._sent = t, this.done = !1, this.delegate = null, this.method = "next", this.arg = t, this.tryEntries.forEach(resetTryEntry), !e) for (var r in this) "t" === r.charAt(0) && n.call(this, r) && !isNaN(+r.slice(1)) && (this[r] = t); }, stop: function stop() { this.done = !0; var t = this.tryEntries[0].completion; if ("throw" === t.type) throw t.arg; return this.rval; }, dispatchException: function dispatchException(e) { if (this.done) throw e; var r = this; function handle(n, o) { return a.type = "throw", a.arg = e, r.next = n, o && (r.method = "next", r.arg = t), !!o; } for (var o = this.tryEntries.length - 1; o >= 0; --o) { var i = this.tryEntries[o], a = i.completion; if ("root" === i.tryLoc) return handle("end"); if (i.tryLoc <= this.prev) { var c = n.call(i, "catchLoc"), u = n.call(i, "finallyLoc"); if (c && u) { if (this.prev < i.catchLoc) return handle(i.catchLoc, !0); if (this.prev < i.finallyLoc) return handle(i.finallyLoc); } else if (c) { if (this.prev < i.catchLoc) return handle(i.catchLoc, !0); } else { if (!u) throw Error("try statement without catch or finally"); if (this.prev < i.finallyLoc) return handle(i.finallyLoc); } } } }, abrupt: function abrupt(t, e) { for (var r = this.tryEntries.length - 1; r >= 0; --r) { var o = this.tryEntries[r]; if (o.tryLoc <= this.prev && n.call(o, "finallyLoc") && this.prev < o.finallyLoc) { var i = o; break; } } i && ("break" === t || "continue" === t) && i.tryLoc <= e && e <= i.finallyLoc && (i = null); var a = i ? i.completion : {}; return a.type = t, a.arg = e, i ? (this.method = "next", this.next = i.finallyLoc, y) : this.complete(a); }, complete: function complete(t, e) { if ("throw" === t.type) throw t.arg; return "break" === t.type || "continue" === t.type ? this.next = t.arg : "return" === t.type ? (this.rval = this.arg = t.arg, this.method = "return", this.next = "end") : "normal" === t.type && e && (this.next = e), y; }, finish: function finish(t) { for (var e = this.tryEntries.length - 1; e >= 0; --e) { var r = this.tryEntries[e]; if (r.finallyLoc === t) return this.complete(r.completion, r.afterLoc), resetTryEntry(r), y; } }, catch: function _catch(t) { for (var e = this.tryEntries.length - 1; e >= 0; --e) { var r = this.tryEntries[e]; if (r.tryLoc === t) { var n = r.completion; if ("throw" === n.type) { var o = n.arg; resetTryEntry(r); } return o; } } throw Error("illegal catch attempt"); }, delegateYield: function delegateYield(e, r, n) { return this.delegate = { iterator: values(e), resultName: r, nextLoc: n }, "next" === this.method && (this.arg = t), y; } }, e; }
function asyncGeneratorStep(n, t, e, r, o, a, c) { try { var i = n[a](c), u = i.value; } catch (n) { return void e(n); } i.done ? t(u) : Promise.resolve(u).then(r, o); }
function _asyncToGenerator(n) { return function () { var t = this, e = arguments; return new Promise(function (r, o) { var a = n.apply(t, e); function _next(n) { asyncGeneratorStep(a, r, o, _next, _throw, "next", n); } function _throw(n) { asyncGeneratorStep(a, r, o, _next, _throw, "throw", n); } _next(void 0); }); }; }
$(document).ready(function () {
  keyUpInput();
  $(".send-contact").on("click", /*#__PURE__*/_asyncToGenerator( /*#__PURE__*/_regeneratorRuntime().mark(function _callee() {
    var path, isValid, formData;
    return _regeneratorRuntime().wrap(function _callee$(_context) {
      while (1) switch (_context.prev = _context.next) {
        case 0:
          if (!$("#personal-id").is(":checked")) {
            _context.next = 4;
            break;
          }
          $("span.message-text").addClass("message-error").text("Une erreur s’est produite, veuillez réessayer plus tard");
          _context.next = 13;
          break;
        case 4:
          path = $("#form-contact").attr("action");
          _context.next = 7;
          return validateForm();
        case 7:
          isValid = _context.sent;
          if (isValid) {
            _context.next = 10;
            break;
          }
          return _context.abrupt("return", false);
        case 10:
          formData = $("#form-contact").serializeArray();
          _context.next = 13;
          return apiSendMessage(formData, path);
        case 13:
        case "end":
          return _context.stop();
      }
    }, _callee);
  })));
});
function validateForm() {
  return _validateForm.apply(this, arguments);
}
function _validateForm() {
  _validateForm = _asyncToGenerator( /*#__PURE__*/_regeneratorRuntime().mark(function _callee2() {
    var isValid, formContact, requiredInputs, requiredTextarea, requiredSelects;
    return _regeneratorRuntime().wrap(function _callee2$(_context2) {
      while (1) switch (_context2.prev = _context2.next) {
        case 0:
          /* validate emails and message required where Sujet is grand public */
          isValid = true;
          formContact = document.getElementById("form-contact");
          requiredInputs = formContact.querySelectorAll("input[required]");
          requiredTextarea = formContact.querySelectorAll("textarea[required]");
          requiredSelects = form.querySelectorAll("select[required]");
          requiredInputs.forEach(function (input) {
            if (input.value == "" || input.value == " ") {
              input.classList.add("input-error");
              isValid = false;
            }
          });
          requiredTextarea.forEach(function (textarea) {
            if (textarea.value == "" || textarea.value == " ") {
              textarea.classList.add("input-error");
              isValid = false;
            }
          });
          requiredSelects.forEach(function (select) {
            if (select.value == "" || select.value == " ") {
              select.classList.add("input-error");
              isValid = false;
            }
          });
          if (!isValid) {
            $(".alert-message").addClass("active");
            $("span.message-text").addClass("message-error").text("Veuillez vérifier les champs obligatoires");
          }
          return _context2.abrupt("return", isValid);
        case 10:
        case "end":
          return _context2.stop();
      }
    }, _callee2);
  }));
  return _validateForm.apply(this, arguments);
}
function validateEmail(elemnt) {
  var email = $(elemnt).val();
  var emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
  if (emailPattern.test(email)) {
    $(elemnt).removeClass("input-error");
    $(".alert-message").removeClass("active");
    $("span.message-text").removeClass("message-error").text("");
  } else {
    $(elemnt).addClass("input-error");
    $(".alert-message").addClass("active");
    //add msg require
    $("span.message-text").addClass("message-error").text("Format d'email invalide!");
    return false;
  }
}
function validateInputOnlyNumber(element, message) {
  $(element).on("keypress", function (event) {
    if ($(element).val() !== "") {
      var charCode = event.which ? event.which : event.keyCode;
      var charTyped = String.fromCharCode(charCode);
      var validInput = /^[0-9\b]+$/.test(charTyped);
      if (!validInput) {
        $(this).addClass("input-error");
        //  add msg require
        event.preventDefault();
      } else {
        $(this).removeClass("input-error");
      }
    }
  });
}
function validatePhone(element) {
  var phoneNumber = $(element).val();
  var phoneNumberPattern = /^[0-9]{10}$/;
  if (phoneNumberPattern.test(phoneNumber)) {
    alert("Valid phone number!");
  } else {
    alert("Invalid phone number! Please enter a 10-digit number without spaces or special characters.");
  }
}
function keyUpInput() {
  var emailInput = document.getElementById("contact_email");
  var messageTextarea = document.getElementById("contact_message");
  var questionTextarea = document.getElementById("contact_questions");
  var localisationSelect = document.getElementById("contact_Localisation");
  var contact_codePostal = document.getElementById("contact_codePostal");
  var contact_telephone = document.getElementById("contact_telephone");
  var contact_centerName = document.getElementById("contact_centerName");
  var elements = [messageTextarea, questionTextarea, emailInput, contact_centerName];
  var isValid = true;
  var typingTimer;
  var doneTypingInterval = 8000;
  $(emailInput).on("mouseleave", function () {
    if ($(emailInput).val() !== "") {
      validateEmail(emailInput);
    }
  });
  validateInputOnlyNumber(contact_codePostal, "");
  validateInputOnlyNumber(contact_telephone, "");
  for (var i = 0; i < elements.length; i++) {
    $(elements[i]).on("keyup", function () {
      if ($(this).val() == "" || $(this).val() == " ") {
        $(this).addClass("input-error");
        $(".alert-message").addClass("active");
        $("span.message-text").addClass("message-error").text("Veuillez vérifier les champs obligatoires");
        isValid = false;
        return false;
      }
      $(this).removeClass("input-error");
      $(".alert-message").removeClass("active");
      $("span.message-text").removeClass("message-error").text("");
    });
  }
  $(localisationSelect).on("change", function () {
    if ($(this).val() == "") {
      $(".alert-message").addClass("active");
      $("span.message-text").addClass("message-error").text("Veuillez vérifier les champs obligatoires");
      $(this).addClass("input-error");
      isValid = false;
      return false;
    }
    $(this).removeClass("input-error");
    $(".alert-message").removeClass("active");
    $("span.message-text").removeClass("message-error").text("");
  });
}
function apiSendMessage(_x, _x2) {
  return _apiSendMessage.apply(this, arguments);
}
function _apiSendMessage() {
  _apiSendMessage = _asyncToGenerator( /*#__PURE__*/_regeneratorRuntime().mark(function _callee3(dataToSend, path_send_api) {
    return _regeneratorRuntime().wrap(function _callee3$(_context3) {
      while (1) switch (_context3.prev = _context3.next) {
        case 0:
          $(".send-contact").hide();
          $.ajax({
            type: "POST",
            url: path_send_api,
            data: JSON.stringify(dataToSend, null, 2),
            contentType: "application/json",
            success: function success(response) {
              if (response.success == true) {
                $(".alert-message").addClass("active");
                $("span.message-text").addClass("message-success").text(response.message);
                setTimeout(function () {
                  $(".alert-message").removeClass("active");
                  $("span.message-text").removeClass("message-success").text("");
                  $(".send-contact").show();
                }, 2000);
              } else {
                $(".alert-message").addClass("active");
                $("span.message-text").addClass("message-error").text(response.message);
                setTimeout(function () {
                  $(".alert-message").removeClass("active");
                  $("span.message-text").removeClass("message-error").text("");
                  $(".send-contact").show();
                }, 3000);
              }
              resetSpecificFields();
            },
            error: function error(xhr, status, _error) {
              console.error("Error making POST request:", _error);
            }
          });
        case 2:
        case "end":
          return _context3.stop();
      }
    }, _callee3);
  }));
  return _apiSendMessage.apply(this, arguments);
}
function resetSpecificFields() {
  //    Get the form element
  var form = document.getElementById("form-contact");
  var contactTypeSelect = document.getElementById("contact_type");
  var currentContactType = contactTypeSelect.value;
  form.reset();
  contactTypeSelect.value = currentContactType;
}
/* $(document).ready(function () {
    var elements = document.querySelectorAll(".item-menu-page");
    elements.forEach(function (element) {
        $(element).on('click', function () {
            let id = $(element).data("id");
             $(".content-single-right").empty();
            var show_children_menu = Routing.generate("show-children-menu");
               $.ajax({
                 type: "POST",
                 url: show_children_menu,
                 data: JSON.stringify({ id: id }), // Convert data to JSON string
                 contentType: "application/json",
                   success: function success(response) {
                        $(".content-single-right").append(response.content);
                 },
                 error: function error(xhr, status, _error) {
                   console.error("Error making POST request:", _error);
                 },
               });
        })
    });
})

 */
"use strict";
"use strict";

$('.items-slider-single').slick({
  slidesToShow: 1,
  slidesToScroll: 1,
  arrows: false,
  fade: true,
  lazyLoad: 'ondemand',
  asNavFor: '.items-slider-single-2'
});
$('.items-slider-single-2').slick({
  slidesToShow: 3,
  slidesToScroll: 1,
  asNavFor: '.items-slider-single',
  dots: true,
  centerMode: true,
  focusOnSelect: true
});
"use strict";

$(".show-summary-button").on("click", function (e) {
  e.preventDefault();
  var url = $(this).data("summary-url");
  var $buttonContainer = $(".summary-button-container");
  var $summaryContainer = $(".summary-content-container");
  var $summaryContent = $(".summary-content-container .content");
  $buttonContainer.removeClass("active");
  $summaryContainer.addClass("active");
  if ($summaryContent.html().trim() !== "") {
    return;
  }
  $summaryContent.html('<div class="loader"><p class="text">Chargement<span class="dots"></span></p></div>');
  $.ajax({
    url: url,
    type: "POST",
    dataType: "json",
    success: function success(response) {
      if (response.success) {
        $summaryContent.html(response.summary);
      } else {
        $buttonContainer.addClass("active");
        $summaryContainer.removeClass("active");
        console.log("Error fetching summary");
      }
    },
    error: function error() {
      $buttonContainer.addClass("active");
      $summaryContainer.removeClass("active");
      console.log("ajax error");
    }
  });
});
"use strict";

$(document).ready(function () {
  var isTabbing = false;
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
"use strict";

// $ = jQuery;
$(document).on("ready", function () {
  // var table = $('.myTable').DataTable();
  // if ($(window).width() < 768) {
  //     $('.myTable').on('click', 'tr', function () {
  //         var row = table.row($(this));
  //         if (row.child.isShown()) {
  //             row.child.hide();
  //             $(this).removeClass('shown');
  //         } else {
  //             row.child('<td>Contenu de l\'accordéon</td>').show();
  //             $(this).addClass('shown');
  //         }
  //     });
  // }
});

/**
 * New code 
 * add id for each table , add le 08/08/2023 by ibrahim
 */

$('table').add('id', 'table_demo');
$('#table_demo').DataTable({
  responsive: true
});

/**
 * Old Code 
 */
/* $('table').DataTable({
    responsive: true
}); */