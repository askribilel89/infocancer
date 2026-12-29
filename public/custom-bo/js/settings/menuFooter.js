$(document).ready(function () {

    $('.firstSlug').parent().parent().css('display', 'none');
    $('.secondSlug').parent().parent().css('display', 'none');
    $('.js-example-basic-single').select2({
        width: '100%'
    });

    getTitlePanel();
    sortPagesBydefault();
    deleteAnyItem();
    onchangeDefault();


    /**
     * update text add new element 
     */
    $(
        'div[data-form-type-name-placeholder="__gy__"]  .field-collection-add-button:last'
    ).empty().append(`<button type="button" class="btn btn-link field-collection-add-button">
    <i class="fa fa-plus pr-1"></i>
    Ajouter une page parent
</button>`);

    $(
        'div[data-form-type-name-placeholder="__child_prot__"]  .field-collection-add-button'
    ).empty().append(`<button type="button" class="btn btn-link field-collection-add-button">
<i class="fa fa-plus pr-1"></i>
<span>Ajouter une sous page </span> 
</button>`);

    handleAction(); // if aucun menu exist
})


/**
 * if any page exist
 */
let i = 0;
let k = 0;
function handleAction() {

    /**
  * start first click ajouter une page parent
  */

    $('div[data-form-type-name-placeholder="__gy__"]  .field-collection-add-button').on('click', function () {
        $('.js-example-basic-single').select2({
            width: '100%'
        });
        $('.firstSlug').parent().parent().css('display', 'none');
        $('.secondSlug').parent().parent().css('display', 'none');
        addTitleTabs('.namePages');
        updatePosition('.postion-pages');
        updatePosition('.postion-sub-pages');
        $(
            'div[data-form-type-name-placeholder="__gy__"] .accordion .form-widget-compound  div:first'
        ).attr("id", "items-pages");
        var el = document.getElementById("items-pages");
        /*     if (!el) {
                return false;
            } */
        handleSortPages(el, '.postion-pages', '.postion-sub-pages');
        i++;
        $('div[data-form-type-name-placeholder="__child_prot__"]  .field-collection-add-button').html('<i class="fa fa-plus pr-1"></i> Ajouter une sous page ');
        /**
         * start add sub pages 
         */
        $('div[data-form-type-name-placeholder="__child_prot__"]  .field-collection-add-button').on('click', function () {
            $('.firstSlug-subPage').parent().parent().css('display', 'none');
            $('.secondSlug-subPage').parent().parent().css('display', 'none');
            $('.js-example-basic-single').select2({
                width: '100%'
            });
            let parentElement = $(this).parent('.form-widget').find('div[data-empty-collection]');
            parentElement.attr('id', 'items-subPages' + i);
            var el = document.getElementById('items-subPages' + i);
            addTitleTabs('.nameSubPageFooters');
            updatePosition('.postion-sub-pages');
            handleSortPages(el, '.postion-sub-pages', '.postion-pages');
            /**
             * start Remove sub pages
             */
            $('div[data-form-type-name-placeholder="__child_prot__"] .field-collection-delete-button').on('click', function () {
                updatePosition('.postion-sub-pages');
            })

            /**
             * end Remove sub pages
             */
        });
        /**
         * end add sub pages  
         */

        /**
         * start Remove item page parent 
         */
        $('div[data-form-type-name-placeholder="__gy__"] .field-collection-delete-button').on('click', function () {
            updatePosition(".postion-pages");
            if (typeof parentElement !== 'undefined') {
                updatePosition('.postion-sub-pages');
                k + 1;
            }
        })
        /**
         * end Remove item page parent  
         */
    })
    /**
     * end first click add une page parent
     */
}

function addTitleTabs(className) {
    $(className).on
        ('change', function () {
            let idPage = $(this).val();
            if (idPage == '') {
                toastr.error('Ce champ est obligatoire');
                return false;
            } else {
                let parentElementaccordionItem = $(this).parents(".accordion-item")[0];
                if (!checkDuplicateSelect(idPage, this, className)) {
                    $('.action-save').show();
                    let prefixPage = $(this).data('prefix_page');
                    var firstNotEmpty = $(parentElementaccordionItem)
                        .find("select option:selected")
                        .filter(function () {
                            return this.text;
                        })
                        .eq(0)
                        .text();
                    $(parentElementaccordionItem)
                        .find(".accordion-button:first")
                        .html(
                            '<i class="fas fw fa-chevron-right form-collection-item-collapse-marker"></i>' +
                            firstNotEmpty
                        );

                    //get slug or url , and append href consulter
                    var valueFirstSlug = $(parentElementaccordionItem)
                        .find(".firstSlug option[value='" + idPage + "']")
                        .filter(function () {
                            return this.text;
                        })
                        .eq(0)
                        .text();
                    var valueSecondSlug = $(parentElementaccordionItem)
                        .find(".secondSlug option[value='" + idPage + "']")
                        .filter(function () {
                            return this.text;
                        })
                        .eq(0)
                        .text();

                    if (valueSecondSlug == "") {
                        linkConsulterPage = '<a href="' + prefixPage + '/' + valueFirstSlug + '.html/" target="_blank"><i class="fa fa-eye"></i> Consulter</a>'
                    } else {
                        linkConsulterPage = '<a href="' + prefixPage + '/' + valueSecondSlug + '.html/" target="_blank"><i class="fa fa-eye"></i> Consulter</a>'
                    }
                    $(parentElementaccordionItem)
                        .find(".form-help")
                        .html(linkConsulterPage);

                } else {
                    $('.action-save').hide();
                    var select = $(parentElementaccordionItem).find('.select2-selection__rendered');
                    select.attr('title', '');
                    select.text('');
                    $(this).val('');
                    $(parentElementaccordionItem)
                        .find(".accordion-button:first")
                        .html(
                            ''
                        );
                    $(parentElementaccordionItem)
                        .find(".form-help")
                        .html('');
                }
            }


        })

}


function handleSortPages(el, classPosition, classPositionTwo) {
    /*    $(
           'div[data-form-type-name-placeholder="__gy__"] .accordion .form-widget-compound  div:first'
       ).attr("id", "items-pages");
       var el = document.getElementById("items-pages");
       if (!el) {
           return false;
       } */
    sortPages(el, classPosition, classPositionTwo);

}

function sortPages(el, classPosition, classPositionTwo) {
    Sortable.create(el, {
        ghostClass: "ghost", //css
        animation: 150,
        onEnd: function (evt) {
            updatePosition(classPosition);
            updatePosition(classPositionTwo);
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


function updatePosition(className) {
    $(className).each(function (index) {
        $(this).val(index);
    });
}

function checkDuplicateSelect(idPage, currentSelectElement, classSelect) {
    var optionValueExists = false;
    // Utilise .not pour exclure le select courant de la vérification
    $('select' + classSelect).not(currentSelectElement).each(function () {
        if ($(this).find('option:selected').val() === idPage) {
            optionValueExists = true;
            toastr.error('Vous avez déjà sélectionné une page avec l\'id : ' + idPage);
            return false; // Notez que ce return false arrête l'itération .each mais ne sort pas de la fonction checkDuplicateSelect comme vous pourriez l'attendre.
        }
    });
    return optionValueExists;
}

function getTitlePanel() {

    $(".accordion-button").each(function () {
        var firstNotEmpty = $(this)
            .closest(".accordion-item")
            .find("select option:selected")
            .filter(function () {
                return this.text;
            })
            .eq(0)
            .text();
        $(this).html(
            '<i class="fas fw fa-chevron-right form-collection-item-collapse-marker"></i>' +
            firstNotEmpty
        );

        let idPage = $(this)
            .closest(".accordion-item")
            .find("select option:selected")
            .filter(function () {
                return this.value;
            })
            .eq(0)
            .val();
        var valueFirstSlug = $(this)
            .closest(".accordion-item")
            .find("select.firstSlug option[value='" + idPage + "']")
            .filter(function () {
                return this.text;
            })
            .eq(0)
            .text();
        var valueSecondSlug = $(this)
            .closest(".accordion-item")
            .find("select.secondSlug option[value='" + idPage + "']")
            .filter(function () {
                return this.text;
            })
            .eq(0)
            .text();

        let linkConsult;
        if (valueSecondSlug == "") {
            linkConsult = '<a href="' + $('.namePages').data('prefix_page') + '/' + valueFirstSlug + '.html/" target="_blank"><i class="fa fa-eye"></i> Consulter</a>'
        } else {
            linkConsult = '<a href="' + $('.namePages').data('prefix_page') + '/' + valueSecondSlug + '.html/" target="_blank"><i class="fa fa-eye"></i> Consulter</a>'
        }
        var formHelp = $(this).closest('.accordion-header').siblings('.accordion-collapse').find('.form-help');
        if (formHelp.length) {
            formHelp.html(linkConsult);
        }


    });

}

function sortPagesBydefault() {

    $(
        'div[data-form-type-name-placeholder="__gy__"] .accordion .form-widget-compound  div:first'
    ).attr("id", "items-pages");
    var el = document.getElementById("items-pages");
    if (!el) {
        return false;
    }
    handleSortPages(el, '.postion-pages', '.postion-sub-pages');


    let thisElement = $('div[data-form-type-name-placeholder="__child_prot__"]  .field-collection-add-button');
    let parentElement = thisElement.parent('.form-widget').find('div[data-empty-collection]');
    parentElement.attr('id', 'items-subPages' + i);
    var el = document.getElementById('items-subPages' + i);
    handleSortPages(el, '.postion-sub-pages', '.postion-pages');

}

function deleteAnyItem() {

    $('div[data-form-type-name-placeholder="__gy__"] .field-collection-delete-button').on('click', function () {
        let parentElement = $(this);
        updatePosition(".postion-pages");
        if (typeof parentElement !== 'undefined') {
            updatePosition('.postion-sub-pages');
            k + 1;
        }
    })
    $('div[data-form-type-name-placeholder="__child_prot__"] .field-collection-delete-button').on('click', function () {
        updatePosition('.postion-sub-pages');
    })

}

function onchangeDefault() {
    addTitleTabs('.namePages');
    updatePosition('.postion-pages');
    updatePosition('.postion-sub-pages');
    addTitleTabs('.nameSubPageFooters');
    updatePosition('.postion-sub-pages');


} 