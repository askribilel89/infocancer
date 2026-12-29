$(document).ready(function () {

    $('.firstSlug').parent().parent().css('display', 'none');
    $('.secondSlug').parent().parent().css('display', 'none');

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

    /**
     * Update label pannel initiale
     */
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
        console.log(formHelp);
        if (formHelp.length) {
            formHelp.html(linkConsult);
        }


    });

    /**
    * Update label pannel initiale on change
    */
    updateLabelPanel();

    /**
     * update position pages
     */
    handleSortPages();
    updatePositionWhenDeletePage();

    $('.field-collection-add-button').on("click", function () {
        updateLabelPanel();
        updatePosition(".postion-pages");
        handleSortPages();
        updatePositionWhenDeletePage();
    });



})

let linkConsulterPage;
function updateLabelPanel() {
    $('.namePages').on
        ('change', function () {
            let idPage = $(this).val();
            let parentElementaccordionItem = $(this).parents(".accordion-item")[0];
            if (!checkDuplicateSelect(idPage, this)) {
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
        })
}

function handleSortPages() {
    $(
        'div[data-form-type-name-placeholder="__gy__"] .accordion .form-widget-compound  div:first'
    ).attr("id", "items-pages");
    var el = document.getElementById("items-pages");
    if (!el) {
        return false;
    }
    sortPages(el);

    //when click delete pages
}

function sortPages(el) {
    Sortable.create(el, {
        ghostClass: "ghost", //css
        animation: 150,
        onEnd: function (evt) {
            updatePosition(".postion-pages");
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

function updatePositionWhenDeletePage() {
    $('.field-collection-delete-button').on('click', function () {
        updatePosition(".postion-pages");

    })
}

function checkDuplicateSelect(idPage, currentSelectElement) {
    var optionValueExists = false;
    // Utilise .not pour exclure le select courant de la vérification
    $('select.namePages').not(currentSelectElement).each(function () {
        if ($(this).find('option:selected').val() === idPage) {
            optionValueExists = true;
            toastr.error('Vous avez déjà sélectionné une page avec l\'id : ' + idPage);
            return false; // Notez que ce return false arrête l'itération .each mais ne sort pas de la fonction checkDuplicateSelect comme vous pourriez l'attendre.
        }
    });
    return optionValueExists;
}