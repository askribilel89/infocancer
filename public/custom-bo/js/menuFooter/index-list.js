$(document).ready(function () {


    let el = document.getElementById('list-parents');

    sortPagesParent(el, '.page-position');

})


function sortPagesParent(el, classPosition) {
    Sortable.create(el, {
        ghostClass: "ghost", //css
        animation: 150,
        onEnd: async function (evt) {
            await updatePosition200(classPosition);
            const url_ordre_pages =  $('tbody').data('path');

            await updateOrdre('tbody', ".page-position").then(async (data) => {
                //cal api save menu and order
                try {
                    const res = callApi(url_ordre_pages, "POST", data);
                    return res;
                } catch (error) {
                    throw error;
                }
            });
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


async function updatePosition200(className) {
    $(className).each(function (index) {
        $(this).attr('data-postion', index);
    });
}

async function updateOrdre(parent, className) {
    const data = [];
    const elementsWithClass = document.querySelectorAll(className);
    elementsWithClass.forEach((element, index) => {
        let id = parseInt(element.getAttribute("data-id"));
        let position = parseInt(element.getAttribute("data-postion"));
        const itemData = {
            id: id,
            position: position
        };
        data.push(itemData);
    });

    return data;
}


