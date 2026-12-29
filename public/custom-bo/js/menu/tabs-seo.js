$(document).ready(function () {
    let btnDisplayElefinderForImageSeo = '.choice-image-seo';
    let buttonToDeleteImageForImageSeo = '.btn-delete-image-seo';
    let idElementInputImageSeo = 'Page_metas_urlImg';
    let objectElements = {
        labelImageSeo: [],
    };

    let ImageSeo = $('#' + idElementInputImageSeo).val();
    if (ImageSeo) {
        let elementImagePreviewImageSeo = `<div class="form-group preview-image-image-seo" id="preview-image-image-seo">
        <img class="width-image-elfinder" src="${ImageSeo}">
        <div class="form-group">
        <a  class="btn-delete btn-delete-image-seo">Supprimer</a>
        </div>
        </div>`;
        objectElements.labelImageSeo.push(elementImagePreviewImageSeo);
    }


    let elementImagePreviewImageSeoWhenUpdate = `<div class="form-group preview-image-image-seo" id="preview-image-image-seo">
    <img class="width-image-elfinder" src="srcImage">
    <div class="form-group">
    <a  class="btn-delete btn-delete-image-seo">Supprimer</a>
    </div>
    </div>`;

    HideInputs([idElementInputImageSeo]);
    addHtmlAfterElements(objectElements);
    displayElefinder(btnDisplayElefinderForImageSeo, '.preview-image-image-seo', '.labelImageSeo', elementImagePreviewImageSeoWhenUpdate, buttonToDeleteImageForImageSeo);
    RemoveImage(buttonToDeleteImageForImageSeo, idElementInputImageSeo, '.preview-image-image-seo');


})