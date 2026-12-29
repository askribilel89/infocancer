$(document).ready(function() {
    if ($('.actionPage').val() != 'edit') {
        $('div[data-form-type-name-placeholder="__gy__"]  .field-collection-add-button').html('<i class="fa fa-plus pr-1"></i>  Ajouter un nouveau paragraphe '); //add this text
    }

    /**
     * start first click ajouter new Pragraphe
     */
    var i = 0;
    var k = 0;
    $('div[data-form-type-name-placeholder="__gy__"]  .field-collection-add-button').on('click', function() {
            i++;
            $('div[data-form-type-name-placeholder="__gy__"] .accordion .form-widget-compound  div:first').attr('id', 'items-paragraphes');
            var el = document.getElementById('items-paragraphes');
            if (!el) { return false; }
            customSortable(el);
            addPostion('.postion-paragraphe');
            addTileTabsParagraphe();
            /**
             * start rename ajout elemnt to ajout un nouvel media 
             */
            $('div[data-form-type-name-placeholder="__child_prot__"]  .field-collection-add-button').html('<i class="fa fa-plus pr-1"></i> Ajouter un nouveau média ');

            /**
             * start rename ajout elemnt to ajout un nouvel media 
             */

            /**
             * start add media 
             */
            $('div[data-form-type-name-placeholder="__child_prot__"]  .field-collection-add-button').on('click', function() {
                let parentElement = $(this).parent('.form-widget').find('div[data-empty-collection]');
                parentElement.attr('id', 'items-medias' + i);
                var el = document.getElementById('items-medias' + i);
                customSortableMedia(el, parentElement);
                addPostionImage(parentElement, '.postion-Media');
                $('.field-button .gallery-images').on('click', function() {
                    let parentButton = $(this).parents('.images-box');
                    let childrenLabelImage = parentButton.find('.labelImageMedia');
                    let childrenInputImage = parentButton.find('.pathImageMedia');
                    let IdInputImage = childrenInputImage.attr('id');
                    document.querySelector('.modal-popup').classList.add('active');
                    loadingElefinderTabsContent(IdInputImage);
                });
                /**
                 * start Remove item media 
                 */
                $('div[data-form-type-name-placeholder="__child_prot__"] .field-collection-delete-button').on('click', function() {
                        addPostionImage(parentElement, '.postion-Media');
                    })
                    /**
                     * end Remove item media 
                     */
            });
            /**
             * end add media 
             */

            /**
             * start Remove item paragraphe 
             */
            $('div[data-form-type-name-placeholder="__gy__"] .field-collection-delete-button').on('click', function() {
                    addPostion('.postion-paragraphe');
                    if (typeof parentElement !== 'undefined') {
                        addPostionImage(parentElement, '.postion-Media');
                        k + 1;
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

function customSortableMedia(el, parentElement) {
    Sortable.create(el, {
        ghostClass: 'ghost', //css 
        animation: 150,
        onEnd: function(evt) {
            addPostionImage(parentElement, '.postion-Media');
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

/**
 * add postion media (set input order)
 * @param {*} className 
 */
function addPostionImage(parent, className) {

    /**
     * on cas , add new Media
     */
    if (parent.find(className).length > 0) {
        parent.find(className).each(function(index) {
                $(this).val(index);
            })
            //add image1 ...image n
        parent.find('.accordion-button i').each(function(index) {
            if ($(this).next()) {
                $(this).next().remove();
            }
            $(this).after(`<span> Image ${index+1} </span>`);
            //   parent.find('.placeHolder-image-Media').val(`Image ${index+1}`);


        });


    } else {

        $('#items-paragraphes').find(className).each(function(index) {
            $(this).val(index);
        })


    }
}