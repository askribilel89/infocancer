$(document).ready(function () {
  var currentTabValue = getCookie("currentTab");
  if (currentTabValue == null || currentTabValue == "") {
    setCookie("currentTab", "Informations Générales");
  } else {
    activeCurrentTab(currentTabValue);
  }

  //if click on Save only

  $(".action-saveAndReturn").on("click", function () {
    if (getCookie("currentTab")) {
      setCookie("currentTab", "");
    }
  });

  $(".action-saveAndContinue").on("click", function () {
    if (getCookie("currentTab") != "") {
      setCookie("currentTab", getCookie("currentTab"));
    } else {
      //if cookies currentTab not found ,
      setCookie("currentTab", "Informations Générales");
    }
  });

  $(".nav-link").on("click", function () {
    tabActive = $(this).text();
    setCookie("currentTab", tabActive);
    $("#Page_currentActiveTab").val(tabActive);
  });

  function getCookie(name) {
    var cookieValue = null;
    if (document.cookie && document.cookie !== "") {
      var cookies = document.cookie.split(";");
      for (var i = 0; i < cookies.length; i++) {
        var cookie = cookies[i].trim();
        // Check if this cookie has the specified name
        if (cookie.substring(0, name.length + 1) === name + "=") {
          cookieValue = decodeURIComponent(cookie.substring(name.length + 1));
          break;
        }
      }
    }
    return cookieValue;
  }

  function setCookie(name, value) {
    document.cookie = name + "=" + value;
  }

  $(
    'div[data-form-type-name-placeholder="__gy__"]  .field-collection-add-button:last'
  ).empty().append(`<button type="button" class="btn btn-link field-collection-add-button">
    <i class="fa fa-plus pr-1"></i>
    Ajouter un nouveau paragraphe
</button>`); //remove text after elemnt i

  $(
    'div[data-form-type-name-placeholder="__child_prot__"]  .field-collection-add-button'
  ).empty().append(`<button type="button" class="btn btn-link field-collection-add-button">
<i class="fa fa-plus pr-1"></i>
<span>Ajouter un nouvel média </span> 
</button>`);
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
  sortableParagraphesOnEdit(); // sortable paragraphes on edit

  /**
   * Start display title media when click on item paragraphes, sortable media items
   */
  $('div[data-form-type-name-placeholder="__gy__"] .accordion-button').click(
    function () {
      //verif parents __child_prot__
      var specificParent = $(
        'div[data-form-type-name-placeholder="__child_prot__"]'
      );
      /**
       * start display titleImage
       */
      if (!$(this).parents().is(specificParent)) {
        $(this)
          .closest(".accordion-item")
          .find(
            'div[data-form-type-name-placeholder="__child_prot__"] input[type=number]'
          )
          .each(function (index, element) {
            let valueLabelImage = $(element)
              .filter(function () {
                return this.value.trim() ? this.value.trim() : "   ";
              })
              .eq(0)
              .val();
            let el = $(this).parents(".accordion-item")[0];
            if ($(el).find(".accordion-button i").next()) {
              $(el).find(".accordion-button i").next().remove();
            }
            $(el)
              .find(".accordion-button i")
              .after(`<span> Image ${parseInt(valueLabelImage) + 1} </span>`);

            /**
             * start Remove item media
             */
            $(
              'div[data-form-type-name-placeholder="__child_prot__"] .field-collection-delete-button'
            ).on("click", function () {
              addPostionImageOnEdit(parentElement, ".postion-Media");
            });
            /**
             * end Remove item media
             */
          });
        let idParentElementParg = $(this)
          .closest(".accordion-item")
          .find(".box-paragraph")
          .attr("id");
        let parentElement = $(this)
          .closest(".accordion-item")
          .find("div[data-empty-collection]");
        parentElement.attr("id", `items-medias-def-${idParentElementParg}`);
        var selector = document.getElementById(
          `items-medias-def-${idParentElementParg}`
        );
        customSortableMediaOnEdit(selector, parentElement); // custom sortable media items
      }

      //keyUp title paragraphe
      $(".titlePragraphe").on("keyup", function () {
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

      /*start add new item Media */
      let t = 0;
      $(
        'div[data-form-type-name-placeholder="__child_prot__"]  .field-collection-add-button'
      ).on("click", function () {
        t++;
        let parentElement = $(this)
          .parents('div[data-form-type-name-placeholder="__child_prot__"]')
          .find("div[data-empty-collection]");
        let ParentElementParg = $(this)
          .parents('div[data-form-type-name-placeholder="__gy__"]')
          .find(".box-paragraph");
        let idParentElementParg = $(this)
          .parents('div[data-form-type-name-placeholder="__gy__"]')
          .find(".box-paragraph")
          .attr("id");
        parentElement.attr("id", `items-medias-init-${idParentElementParg}`);
        var el = document.getElementById(
          `items-medias-init-${idParentElementParg}`
        );
        customSortableMediaOnEdit(el, parentElement);
        addPostionImageOnEdit(parentElement, ".postion-Media");
        $(".field-button .gallery-images").on("click", function () {
          let parentButton = $(this).parents(".images-box");
          let childrenLabelImage = parentButton.find(".labelImageMedia");
          let childrenInputImage = parentButton.find(".pathImageMedia");
          let IdInputImage = childrenInputImage.attr("id");
          document.querySelector(".modal-popup").classList.add("active");
          loadingElefinderTabsContent(IdInputImage);
        });
        /**
         * start Remove item media
         */
        $(
          'div[data-form-type-name-placeholder="__child_prot__"] .field-collection-delete-button'
        ).on("click", function () {
          addPostionImageOnEdit(parentElement, ".postion-Media");
        });
        /**
         * end Remove item media
         */
      });

      /*end add new item media */
    }
  );
  /**
   * end display title media when click on item paragraphes, sortable media items
   */

  /**
   * Start preview Image Media
   */
  $(".pathImageMedia").each(function () {
    let IdInputImage = $(this).attr("id");
    let srcImage = $(this).val();
    previewImageMedia(
      IdInputImage,
      `<div class="form-group preview-image-media preview-image-${IdInputImage}" id="preview-image-${IdInputImage}">
        <img class="width-image-elfinder" src="${srcImage}">
        <a  class="btn-delete btn-delete-image-media btn-delete-image-media-${IdInputImage}" data-id="preview-image-${IdInputImage}">Supprimer</a>
        </div>`
    );
    /**start Remove image is Exist */
    RemoveImageMedia(`.btn-delete-image-media-${IdInputImage}`, IdInputImage);
    /**end Remove image is Exist */
  });
  /**
   * End preview Image Media
   */

  /**
   * start click on btn choice image "choisir"
   */
  $(".field-button .gallery-images").on("click", function () {
    let parentButton = $(this).parents(".images-box");
    let childrenInputImage = parentButton.find(".pathImageMedia");
    let IdInputImage = childrenInputImage.attr("id");
    document.querySelector(".modal-popup").classList.add("active");
    loadingElefinderTabsContent(IdInputImage);
    /*      document.querySelector('.modal-popup').classList.add('active');
             loadingElefinderTabsContent(IdInputImage); */
  });
  /**
   * end  click on btn choice image "choisir"
   */
  RemovePageFromEdit();
});

function sortableParagraphesOnEdit() {
  $(
    'div[data-form-type-name-placeholder="__gy__"] .accordion .form-widget-compound  div:first'
  ).attr("id", "items-paragraphes");
  var el = document.getElementById("items-paragraphes");
  if (!el) {
    return false;
  }
  customSortableParag(el);

  $(
    'div[data-form-type-name-placeholder="__gy__"] .field-collection-delete-button'
  ).on("click", function () {
    addPostionParagraphes(".postion-paragraphe");
  });
}

function customSortableParag(el) {
  Sortable.create(el, {
    ghostClass: "ghost", //css
    animation: 150,
    onEnd: function (evt) {
      addPostionParagraphes(".postion-paragraphe");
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

function addPostionParagraphes(className) {
  $(className).each(function (index) {
    $(this).val(index);
  });
}

function customSortableMediaOnEdit(el, parentElement) {
  if (!el) {
    return false;
  }

  Sortable.create(el, {
    ghostClass: "ghost", //css
    animation: 150,
    onEnd: function (evt) {
      addPostionImageOnEdit(parentElement, ".postion-Media");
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

function addPostionImageOnEdit(parent, className) {
  /**
   * on cas , add new Media
   */
  if (parent.find(className).length > 0) {
    parent.find(className).each(function (index) {
      $(this).val(index);
    });
    //add image1 ...image n
    parent.find(".accordion-button i").each(function (index) {
      if ($(this).next()) {
        $(this).next().remove();
      }
      $(this).after(`<span> Image ${index + 1} </span>`);
      //   parent.find('.placeHolder-image-Media').val(`Image ${index+1}`);
    });
  }
}

const url_remove_page_from_edit_form = Routing.generate(
  "remove_page_from_edit_form"
);

function RemovePageFromEdit() {
  let btnRemoveFromEdit = document.getElementById("deleteFromEdit");
  btnRemoveFromEdit.addEventListener("click", function (e) {
    let perId = btnRemoveFromEdit.getAttribute("data-id");
    let path_redirection = btnRemoveFromEdit.getAttribute("data-path-redirect");
    let level = btnRemoveFromEdit.getAttribute("data-level");
    Swal.fire({
      title: "Êtes-vous sûr?",
      text: "Vous ne pourrez pas revenir en arrière !!",
      icon: "warning",
      showCancelButton: true,
      confirmButtonColor: "#3085d6",
      cancelButtonColor: "#d33",
      cancelButtonText: "NON",
      confirmButtonText: "OUI",
    }).then(async (result) => {
      if (result.isConfirmed) {
        try {
          const data = await callApi(url_remove_page_from_edit_form, "POST", {
            perId,
            level,
          });
          //call api relance chnage oder pages
          if (data.success == true) {
            Swal.fire("Supprimé!", "Votre page a été supprimée", "succès");
            setTimeout(function () {
              window.location.href = path_redirection;
            }, 3000);
          } else {
            throw error;
          }
          return data;
        } catch (error) {
          throw error;
        }
      }
    });
  });
}

async function callApi(url, method, data) {
  try {
    const response = await fetch(url, {
      method,
      headers: {
        "Content-Type": "application/json",
      },
      body: JSON.stringify(data),
    });
    if (!response.ok) {
    }
    const res = await response.json(); // Parse the response as JSON
    return res;
  } catch (error) {
    throw error;
  }
}

function activeCurrentTab(value) {
  //remove all class active navlink
  $(".nav-link").removeClass("active");
  $(".tab-pane").removeClass("active show");
  var seoNavLink = $('.nav-link:contains("' + value + '")');
  var hrefWithoutHash = seoNavLink.attr("href").replace("#", "");
  seoNavLink.addClass("active");
  $("#" + hrefWithoutHash).addClass("active show");
}
