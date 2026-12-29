
function getBaseUrl(url) {
    var regex = /^(https?:\/\/[^/]+)/;
    var matches = url.match(regex);
    if (matches && matches.length > 1) {
        return matches[1];
    }
    return null;
}

function HideInputs(elementsIds) {
    elementsIds.forEach(elementId => {
        document.getElementById(elementId).classList.add('hidden');
    });
}

/**
 * add html after element , but parms function is object
 * add Btn ajouter une image and image preview
 */
function addHtmlAfterElements(myObject) {
    for (let key in myObject) {
        if (myObject.hasOwnProperty(key)) {
            for (value in myObject[key]) {
                document.querySelector('.' + key).insertAdjacentHTML('afterend', myObject[key][value]);
            }
        }
    }
}

function removeElement(elemnt) {
    document.querySelector(elemnt).remove();
}

/**
 * diplay image after select another image
 */
function previewImage(elemnt, contentHtml) {
    document.querySelector(elemnt).insertAdjacentHTML('afterend', contentHtml);

}

function previewImageMedia(elemnt, contentHtml) {
    document.getElementById(elemnt).insertAdjacentHTML('afterend', contentHtml);

}

function displayElefinder(buttonElement, elementToRemove, elementToAppend, contentImagePreview, buttonClickRemove) {
    document.querySelector(buttonElement).addEventListener('click', function () {
        //show modale
        document.querySelector('.modal-popup').classList.add('active');
        let type = document.querySelector(buttonElement).getAttribute('data-type');
        loadingElefinder(type, elementToRemove, elementToAppend, contentImagePreview, buttonClickRemove);
    });
}


function getElfinderStartPath() {
    const path = String($('body').data('pathimageelfinder') || '').trim();
    if (!path) {
        return '/';
    }
    // Le connecteur pointe déjà sur public/uploads/images : on ouvre la racine du volume.
    const normalized = path.replace(/^https?:\/\/[^/]+/i, '').replace(/^\/+/, '');
    if (normalized === 'uploads/images' || normalized.endsWith('/uploads/images')) {
        return '/';
    }
    return normalized.startsWith('/') ? normalized : '/' + normalized;
}

function loadingElefinder(type, elementToRemove, elementToAppend, contentImagePreview, buttonClickRemove) {
    var elfinderInstance;
    const url_elfinderUrl = Routing.generate('elfinder_connector');

    let elfinderUrl = '/efconnect';
    var width = 800;
    var height = 600;

    $('#elfinder').elfinder({
        url: url_elfinderUrl,
        lang: 'fr',
        height,
        path: getElfinderStartPath(),
        handlers: {
            init: function (event, elfinder) {
                // Store a reference to the elFinder instance
                elfinderInstance = elfinder;
            }
        },
        commandsOptions: {
            getfile: {
                oncomplete: 'destroy' // Close the ElFinder dialog after selecting a file
            }
        },
        getFileCallback: function (file) {
            try {
                $(`#${type}`).val($('body').data('prefiximage') + file.path.replace(/\\/g, "/"));                //check if dom has class elementTo remove or no
                let exist = checkIfClassExiste(elementToRemove);
                if (exist) {
                    removeElement(elementToRemove);
                }
                previewImage(elementToAppend, contentImagePreview.replace('srcImage', file.url));
                RemoveImage(buttonClickRemove, type, elementToRemove);
                document.querySelector('.modal-popup').classList.remove('active');

            } catch (e) {
                alert('Error: ' + e.message)
            }

        },
    });

    //close modal
    document.querySelector('.close').addEventListener('click', function () {
        if (elfinderInstance) {
            elfinderInstance.destroy(); // Destroy the elFinder instance
        }
        document.querySelector('.modal-popup').classList.remove('active');
    })


}

function loadingElefinderTabsContent(IdInputImage) {
    var elfinderInstance;
    const url_elfinderUrl = Routing.generate('elfinder_connector');

    let elfinderUrl = '/efconnect';
    var width = 800;
    var height = 600;

    $('#elfinder').elfinder({
        url: url_elfinderUrl,
        lang: 'fr',
        height,
        path: getElfinderStartPath(),

        handlers: {
            init: function (event, elfinder) {
                // Store a reference to the elFinder instance
                elfinderInstance = elfinder;
            }
        },
        commandsOptions: {
            getfile: {
                oncomplete: 'destroy' // Close the ElFinder dialog after selecting a file
            }
        },
        getFileCallback: function (file) {
            try {
                document.getElementById(IdInputImage).value = $('body').data('prefiximage') + file.path.replace(/\\/g, "/");
                //check if dom has class elementTo remove or no
                let exist = checkIfClassExiste(`.preview-image-${IdInputImage}`);
                if (exist) {
                    removeElement(`.preview-image-${IdInputImage}`);
                }
                previewImageMedia(IdInputImage, `<div class="form-group preview-image-media preview-image-${IdInputImage}" id="preview-image-${IdInputImage}">
                <img class="width-image-elfinder" src="${file.url}">
                <a  class="btn-delete btn-delete-image-media btn-delete-image-media-${IdInputImage}" data-id="preview-image-${IdInputImage}">Supprimer</a>
                </div>`);
                RemoveImageMedia(`.btn-delete-image-media-${IdInputImage}`, IdInputImage);
                document.querySelector('.modal-popup').classList.remove('active');

            } catch (e) {
                alert('Error: ' + e.message)
            }

        },
    });

    //close modal
    document.querySelector('.close').addEventListener('click', function () {
        if (elfinderInstance) {
            elfinderInstance.destroy(); // Destroy the elFinder instance
        }
        document.querySelector('.modal-popup').classList.remove('active');
    })

}

function RemoveImage(buttonElement, elementInputImage, elementDivPreviewImage) {
    if (document.querySelector(buttonElement)) {
        document.querySelector(buttonElement).addEventListener('click', function () {
            document.getElementById(elementInputImage).value = "";
            removeElement(elementDivPreviewImage);
            $(this).remove();
        });
    }

}

function RemoveImageMedia(buttonToDelete, idInputImage) {
    if (document.querySelector(buttonToDelete)) {
        document.querySelector(buttonToDelete).addEventListener('click', function () {
            document.getElementById(idInputImage).value = "";
            this.parentElement.remove();
        });
    }

}

function checkIfClassExiste(element) {
    const classCheck = document.querySelector(element);
    let exist = false;
    if (classCheck) {
        exist = true;
    }
    return exist;
}

function closeModal() {
    document.querySelector('.close').addEventListener('click', function () {

        document.querySelector('.modal-popup').classList.remove('active');
        document.getElementById('elfinder').innerHTML = '';

    })
}