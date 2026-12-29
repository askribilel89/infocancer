$(document).ready(function () {
  $(
    'div[data-form-type-name-placeholder="__faq__"]  .field-collection-add-button:last'
  ).empty().append(`<button type="button" class="btn btn-link field-collection-add-button">
    <i class="fa fa-plus pr-1"></i>
    Ajouter un nouveau element
</button>`); //remove text after elemnt i
  /**
   *
   * start display title paragraphes
   */
  $(".accordion-button").each(function () {
    var firstNotEmpty = $(this)
      .closest(".accordion-item")
      .find("input[type=text]")
      .filter(function () {
        return this.value.trim() ? this.value.trim() : "   ";
      })
      .eq(0)
      .val();
    $(this).html(
      '<i class="fas fw fa-chevron-right form-collection-item-collapse-marker"></i>' +
        firstNotEmpty
    );
  });
  /**
   * end display title paragraphes
   */
  sortableFaqOnEdit(); // sortable paragraphes on edit

  /**
   * Start display title media when click on item paragraphes, sortable media items
   */
  $('div[data-form-type-name-placeholder="__faq__"] .accordion-button').click(
    function () {
     
      $(".titleQuestion").on("keyup", function () {
        let parentElementaccordionItem = $(this).parents(".accordion-item")[0];
        var firstNotEmpty = $(parentElementaccordionItem)
          .find("input[type=text]")
          .filter(function () {
            return this.value.trim() ? this.value.trim() : "";
          })
          .eq(0)
          .val();
        $(parentElementaccordionItem)
          .find(".accordion-button:first")
          .html(
            '<i class="fas fw fa-chevron-right form-collection-item-collapse-marker"></i>' +
              firstNotEmpty
          );
      });

    }
  );
  
  RemovePageFromEdit();
  initGeneratePageFaq();
});

function initGeneratePageFaq() {
  var $anchor = $("#Page_showBlocFaq").closest(".form-group, .field-boolean, .mb-4");
  if (!$anchor.length || $("#btn-generate-page-faq").length) {
    return;
  }

  var $btn = $(
    '<button type="button" id="btn-generate-page-faq" class="btn btn-secondary btn-generate-faq"><i class="fa fa-robot pr-1"></i> Générer FAQ</button>'
  );
  $anchor.before($btn);
  $btn.on("click", function () {
    generatePageFaq();
  });
}

function getPageEntityIdFromUrl() {
  var fromHidden = $("#page-entity-id").val();
  if (fromHidden) {
    return fromHidden;
  }

  var fromDelete = $("#deleteFromEdit").attr("data-id");
  if (fromDelete) {
    return fromDelete;
  }

  var params = new URLSearchParams(window.location.search);
  var fromQuery = params.get("entityId");
  if (fromQuery) {
    return fromQuery;
  }

  var bodyId = document.body && document.body.id ? document.body.id : "";
  var fromBody = bodyId.match(/^ea-edit-.+-(\d+)$/);
  if (fromBody) {
    return fromBody[1];
  }

  var fromPath = window.location.pathname.match(/\/(\d+)\/edit\/?$/);
  if (fromPath) {
    return fromPath[1];
  }

  return null;
}

function getFaqCollectionRoot() {
  return $('div[data-form-type-name-placeholder="__faq__"]');
}

function setShowBlocFaqOffline() {
  var $cb = $("#Page_showBlocFaq");
  if ($cb.length) {
    $cb.prop("checked", false).trigger("change");
  }
}

function destroyFaqEditors($root) {
  $root.find("textarea").each(function () {
    if (window.CKEDITOR && this.id && CKEDITOR.instances[this.id]) {
      CKEDITOR.instances[this.id].destroy(true);
    }
  });
}

function clearFaqCollection($root) {
  destroyFaqEditors($root);
  $root.find(".field-collection-delete-button").each(function () {
    this.click();
  });
}

function waitForCkEditor(textareaId, timeoutMs) {
  return new Promise(function (resolve) {
    if (!textareaId) {
      resolve(false);
      return;
    }
    var started = Date.now();
    var timer = setInterval(function () {
      if (window.CKEDITOR && CKEDITOR.instances[textareaId]) {
        clearInterval(timer);
        resolve(true);
        return;
      }
      if (Date.now() - started > timeoutMs) {
        clearInterval(timer);
        resolve(false);
      }
    }, 80);
  });
}

async function addFaqCollectionItem($root, faq, index) {
  var beforeCount = $root.find(".accordion-item").length;
  var addBtn = $root.find(".field-collection-add-button").last().get(0);
  if (!addBtn) {
    throw new Error("Bouton d’ajout FAQ introuvable");
  }
  addBtn.click();
  await new Promise(function (r) {
    setTimeout(r, 250);
  });

  var $item = $root.find(".accordion-item").eq(beforeCount);
  if (!$item.length) {
    $item = $root.find(".accordion-item").last();
  }

  $item.find(".titleQuestion").val(faq.question).trigger("keyup");
  $item.find(".postion-faq").val(String(index));
  $item
    .find(".accordion-button:first")
    .html(
      '<i class="fas fw fa-chevron-right form-collection-item-collapse-marker"></i>' +
        faq.question
    );

  var $textarea = $item.find("textarea").first();
  var editorId = $textarea.attr("id");
  var ready = await waitForCkEditor(editorId, 6000);
  if (ready) {
    CKEDITOR.instances[editorId].setData(faq.answer);
  } else {
    $textarea.val(faq.answer);
  }
}

async function generatePageFaq() {
  var entityId = getPageEntityIdFromUrl();
  if (!entityId) {
    toastr.error("Impossible d’identifier la page.");
    return;
  }

  var url;
  try {
    url = Routing.generate("page_generate_faq", { id: entityId });
  } catch (e) {
    url = "/admin_5AIC/api/page/" + encodeURIComponent(entityId) + "/generate-faq";
  }

  var $btn = $("#btn-generate-page-faq");
  var originalHtml = $btn.html();
  $btn.prop("disabled", true).html('<i class="fa fa-spinner fa-spin pr-1"></i> Génération…');

  try {
    var response = await fetch(url, {
      method: "POST",
      headers: {
        Accept: "application/json",
        "X-Requested-With": "XMLHttpRequest",
      },
    });
    var data = await response.json();
    if (!response.ok || !data.success) {
      toastr.error(data.error || "La génération de la FAQ a échoué.");
      return;
    }

    var $root = getFaqCollectionRoot();
    clearFaqCollection($root);
    await new Promise(function (r) {
      setTimeout(r, 200);
    });

    $("#Page_titleBlocFaq").val(data.titleBlocFaq || "");
    setShowBlocFaqOffline();

    var items = Array.isArray(data.items) ? data.items : [];
    for (var i = 0; i < items.length; i++) {
      await addFaqCollectionItem($root, items[i], i);
    }

    if (typeof sortableFaqOnEdit === "function") {
      sortableFaqOnEdit();
    }
    if (typeof addPostionFaq === "function") {
      addPostionFaq(".postion-faq");
    }

    toastr.success(
      "FAQ générée. Elle reste hors ligne : relisez-la puis activez « Afficher le bloc FAQ ? »."
    );
  } catch (err) {
    toastr.error("Erreur réseau lors de la génération de la FAQ.");
  } finally {
    $btn.prop("disabled", false).html(originalHtml);
  }
}

function sortableFaqOnEdit() {
  $(
    'div[data-form-type-name-placeholder="__faq__"] .accordion .form-widget-compound  div:first'
  ).attr("id", "Page_elementsBlocFaqs");
  var el = document.getElementById("Page_elementsBlocFaqs");
  if (!el) {
    return false;
  }
  customSortableFaq(el);

  $(
    'div[data-form-type-name-placeholder="__faq__"] .field-collection-delete-button'
  ).on("click", function () {
    addPostionFaq(".postion-faq");
  });
}

function customSortableFaq(el) {
    console.log('sortable faq');
  Sortable.create(el, {
    ghostClass: "ghost", //css
    animation: 150,
    onEnd: function (evt) {
      addPostionFaq(".postion-faq");
      var itemEl = evt.item; // dragged HTMLElement
      evt.to; // target list
      evt.from; // previous list
      evt.oldIndex; // element's old index within old parent
      evt.newIndex; // element's new index within new parent
      evt.oldDraggableIndex; // element's old index within old parent, only counting draggable elements
      evt.newDraggableIndex; // element's new index within new parent, only counting draggable elements
      evt.clone; // the clone element
      evt.pullMode; // when item is in another sortable: `"clone"` if cloning, `true` if moving
    },
  });
}

function addPostionFaq(className) {
  console.log("Inputs trouvés :", $(className).length);

  $(className).each(function (index) {
    console.log("Set pos: ", index);
    $(this).val(index);
  });
}
