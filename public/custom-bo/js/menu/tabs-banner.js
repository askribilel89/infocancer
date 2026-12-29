$(document).ready(function() {
    let btnDisplayElefinderForImageBanner = '.choice-image-banner';
    let buttonToDeleteImageForImageBanner = '.btn-delete-image-banner';
    let idElementInputImageBanner = 'Page_coverImage';
    let buttonDisplayElfinderImageBanner = `
    <div class="form-group">
    <button type="button" class="btn btn-primary choice-image-banner display-media" data-type="${idElementInputImageBanner}">Choisir une Image</button>
    </div>
    `;
    let objectElements = {
        labelImageBanner: [buttonDisplayElfinderImageBanner],
    };

    let ImageBanner = $('#' + idElementInputImageBanner).val();
    if (ImageBanner) {
        let elementImagePreviewImageBanner = `<div class="form-group preview-image-image-banner" id="preview-image-image-banner">
            <img class="width-image-elfinder" src="${ImageBanner}">
            <div class="form-group">
            <a  class="btn-delete btn-delete-image-banner">Supprimer</a>
            </div>
            </div>`;
        objectElements.labelImageBanner.push(elementImagePreviewImageBanner);
    }


    let elementImagePreviewImageBannerWhenUpdate = `<div class="form-group preview-image-image-banner" id="preview-image-image-banner">
        <img class="width-image-elfinder" src="srcImage">
        <div class="form-group">
        <a  class="btn-delete btn-delete-image-banner">Supprimer</a>
        </div>
        </div>`;

    HideInputs([idElementInputImageBanner]);
    addHtmlAfterElements(objectElements);
    displayElefinder(btnDisplayElefinderForImageBanner, '.preview-image-image-banner', '.labelImageBanner', elementImagePreviewImageBannerWhenUpdate, buttonToDeleteImageForImageBanner);
    RemoveImage(buttonToDeleteImageForImageBanner, idElementInputImageBanner, '.preview-image-image-banner');
})