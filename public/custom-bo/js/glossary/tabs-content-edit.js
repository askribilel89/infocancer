$(document).ready(function() {

    /**
     * 
     * start display title paragraphes
     */
    $('.accordion-button').each(function() {
        var firstNotEmpty = $(this).closest('.accordion-item').find('input[type=text]').filter(function() {
            return this.value.trim() ? this.value.trim() : '   ';
        }).eq(0).val();
        $(this).html('<i class="fas fw fa-chevron-right form-collection-item-collapse-marker"></i>' + firstNotEmpty)
    });
    /**
     * end display title paragraphes
     */
    sortableParagraphesOnEdit(); // sortable paragraphes on edit

    /**
     * Start display title media when click on item paragraphes, sortable media items 
     */
    $('div[data-form-type-name-placeholder="__gy__"] .accordion-button').click(function() {
        //keyUp title paragraphe 
        $('.titlePragraphe').on('keyup', function() {
            let parentElementaccordionItem = $(this).parents('.accordion-item')[0];
            var firstNotEmpty = $(parentElementaccordionItem).find('input[type=text]').filter(function() {
                return this.value.trim() ? this.value.trim() : '';
            }).eq(0).val();
            $(parentElementaccordionItem).find('.accordion-button:first').html('<i class="fas fw fa-chevron-right form-collection-item-collapse-marker"></i>' + firstNotEmpty);
        })
    });


    /**
     * Start preview Image Media 
     */
    $('.pathImageMedia').each(function() {
        let IdInputImage = $(this).attr('id');
        let srcImage = $(this).val();
        previewImageMedia(IdInputImage, `<div class="form-group preview-image-media preview-image-${IdInputImage}" id="preview-image-${IdInputImage}">
        <img class="width-image-elfinder" src="${srcImage}">
        <a  class="btn-delete btn-delete-image-media btn-delete-image-media-${IdInputImage}" data-id="preview-image-${IdInputImage}">Supprimer</a>
        </div>`);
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
    $('.field-button .gallery-images').on('click', function() {
        let parentButton = $(this).parents('.images-box');
        let childrenInputImage = parentButton.find('.pathImageMedia');
        let IdInputImage = childrenInputImage.attr('id');
        document.querySelector('.modal-popup').classList.add('active');
        loadingElefinderTabsContent(IdInputImage);
    });
    /**
     * end  click on btn choice image "choisir"
     */


});


function sortableParagraphesOnEdit() {
    $('div[data-form-type-name-placeholder="__gy__"] .accordion .form-widget-compound  div:first').attr('id', 'items-paragraphes');
    var el = document.getElementById('items-paragraphes');
    if (!el) { return false; }
    customSortableParag(el);

    $('div[data-form-type-name-placeholder="__gy__"] .field-collection-delete-button').on('click', function() {
        addPostionParagraphes('.postion-paragraphe');
    })
}

function customSortableParag(el) {
    Sortable.create(el, {
        ghostClass: 'ghost', //css 
        animation: 150,
        onEnd: function(evt) {
            addPostionParagraphes('.postion-paragraphe');
            var itemEl = evt.item; // dragged HTMLElement
            evt.to; // target list
            evt.from; // previous list
            evt.oldIndex; // element's old index within old parent
            evt.newIndex; // element's new index within new parent
            evt.oldDraggableIndex; // element's old index within old parent, only counting draggable elements
            evt.newDraggableIndex; // element's new index within new parent, only counting draggable elements
            evt.clone // the clone element
            evt.pullMode; // when item is in another sortable: `"clone"` if cloning, `true` if moving

        }
    });
}

function addPostionParagraphes(className) {
    $(className).each(function(index) {
        $(this).val(index);
    })

}