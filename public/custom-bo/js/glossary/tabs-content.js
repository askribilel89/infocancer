$(document).ready(function() {
    $('div[data-form-type-name-placeholder="__gy__"]  .field-collection-add-button').html('<i class="fa fa-plus pr-1"></i>  Ajouter un nouveau paragraphe '); //add this text

    /**
     * start first click ajouter new Pragraphe
     */
    $('div[data-form-type-name-placeholder="__gy__"]  .field-collection-add-button').on('click', function() {
            $('div[data-form-type-name-placeholder="__gy__"] .accordion .form-widget-compound  div:first').attr('id', 'items-paragraphes');
            var el = document.getElementById('items-paragraphes');
            if (!el) { return false; }
            customSortable(el);
            addPostion('.postion-paragraphe');
            addTileTabsParagraphe();


            /**
             * start Remove item paragraphe 
             */
            $('div[data-form-type-name-placeholder="__gy__"] .field-collection-delete-button').on('click', function() {
                    addPostion('.postion-paragraphe');
                    if (typeof parentElement !== 'undefined') {
                        addPostionImage(parentElement, '.postion-Media');
                    }
                })
                /**
                 * end Remove item paragraphe 
                 */

        })
        /**
         * end first click ajouter new Pragraphe
         */
});

function customSortable(el) {
    Sortable.create(el, {
        ghostClass: 'ghost', //css 
        animation: 150,
        onEnd: function(evt) {
            addPostion('.postion-paragraphe');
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

function addPostion(className) {
    $(className).each(function(index) {
        $(this).val(index);
    })

}

function addTileTabsParagraphe() {
    $('.titlePragraphe').on('keyup', function() {
        $('.accordion-button').each(function() {
            var firstNotEmpty = $(this).closest('.accordion-item').find('input[type=text]').filter(function() {
                return this.value.trim() ? this.value.trim() : ' ';
            }).eq(0).val();
            $(this).html('<i class="fas fw fa-chevron-right form-collection-item-collapse-marker"></i>' + firstNotEmpty)
        });
    })
}