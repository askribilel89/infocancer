$(document).ready(function() {
    if ($('.actionPage').val() != 'edit') {
        $('div[data-form-type-name-placeholder="__faq__"]  .field-collection-add-button').html('<i class="fa fa-plus pr-1"></i>  Ajouter un nouveau element '); //add this text
    }

    /**
     * start first click ajouter new FAQ
     */
    var i = 0;
    var k = 0;
    $('div[data-form-type-name-placeholder="__faq__"]  .field-collection-add-button').on('click', function() {
            i++;
            $('div[data-form-type-name-placeholder="__faq__"] .accordion .form-widget-compound  div:first').attr('id', 'Page_elementsBlocFaqs');
            var el = document.getElementById('Page_elementsBlocFaqs');
            if (!el) { return false; }
            customSortable(el);
            addPostion('.postion-faq');
            addTileTabsParagraphe();
            /**
             * start rename ajout elemnt to ajout un nouvel media 
             */
            $('div[data-form-type-name-placeholder="__child_prot__"]  .field-collection-add-button').html('<i class="fa fa-plus pr-1"></i> Ajouter un nouveau média ');

            /**
             * start rename ajout elemnt to ajout un nouvel media 
             */



        })
        /**
         * end first click ajouter new FAQ
         */
});

function customSortable(el) {
    Sortable.create(el, {
        ghostClass: 'ghost', //css 
        animation: 150,
        onEnd: function(evt) {
            addPostion('.postion-faq');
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
    $('.titleQuestion').on('keyup', function() {
        $('.accordion-button').each(function() {
            var firstNotEmpty = $(this).closest('.accordion-item').find('input[type=text]').filter(function() {
                return this.value.trim() ? this.value.trim() : ' ';
            }).eq(0).val();
            $(this).html('<i class="fas fw fa-chevron-right form-collection-item-collapse-marker"></i>' + firstNotEmpty)
        });
    })
}


