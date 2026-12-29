$(document).ready(function() {
    let btnDisplayElefinderForSeo = '.btn-open-elefinderSeo';
    let btnDisplayElefinderForBanner = '.btn-open-elefinderInfo';
    let buttonToDeleteImageForSeo = '.btn-delete-seo';
    let buttonToDeleteImageForBanner = '.btn-delete-banner';
    let idElementImageSeo = 'Home_imageSeo';
    let idElementBannerPhoto = 'Home_bannerPhoto';
    let buttonDisplayElfinderSeo = `
    <div class="form-group">
    <button type="button" class="btn btn-primary btn-open-elefinderSeo display-media" data-type="${idElementImageSeo}">Choisir une Image</button>
    </div>
    `;
    let buttonDisplayElfinderInfo = `
    <div class="form-group">
    <button type="button" class="btn btn-primary btn-open-elefinderInfo display-media" data-type="${idElementBannerPhoto}">Choisir une Image</button>
    </div>
    `;
    let objectElements = {
        ImageSeo: [buttonDisplayElfinderSeo],
        bannerPhoto: [buttonDisplayElfinderInfo]
    };

    let srcImageSeo = $('#' + idElementImageSeo).val();
    let srcImageBanner = $('#' + idElementBannerPhoto).val();
    if (srcImageSeo) {
        let elementImagePreviewSeo = `<div class="form-group preview-image-seo" id="preview-image-seo">
        <img class="width-image-elfinder" src="${srcImageSeo}">
        <div class="form-group">
        <a  class="btn-delete btn-delete-seo">Supprimer</a>
        </div>
        </div>`;
        objectElements.ImageSeo.push(elementImagePreviewSeo);
    }
    if (srcImageBanner) {
        let elementImagePreviewBanner = `<div class="form-group preview-image-info" id="preview-image-info">
        <img class="width-image-elfinder" src="${srcImageBanner}">
        <div class="form-group">
        <a  class="btn-delete btn-delete-banner">Supprimer</a>
        </div>
        </div>
        `;
        objectElements.bannerPhoto.push(elementImagePreviewBanner);

    }
    var elementImagePreviewSeoWhenUpdate = `<div class="form-group preview-image-seo" id="preview-image-seo">
    <img class="width-image-elfinder" src="srcImage">
    <div class="form-group">
    <a  class="btn-delete btn-delete-seo">Supprimer</a>
    </div>
        </div>`;
    var elementImagePreviewBannerWhenUpdate = `<div class="form-group preview-image-info" id="preview-image-info">
    <img class="width-image-elfinder" src="srcImage">
    <div class="form-group">
    <a  class="btn-delete btn-delete-banner">Supprimer</a>
    </div>    </div>
    `;

    HideInputs([idElementImageSeo, idElementBannerPhoto]);
    addHtmlAfterElements(objectElements);
    displayElefinder(btnDisplayElefinderForSeo, '.preview-image-seo', '.ImageSeo', elementImagePreviewSeoWhenUpdate, buttonToDeleteImageForSeo);
    displayElefinder(btnDisplayElefinderForBanner, '.preview-image-info', '.bannerPhoto', elementImagePreviewBannerWhenUpdate, buttonToDeleteImageForBanner);
    RemoveImage(buttonToDeleteImageForSeo, idElementImageSeo, '.preview-image-seo');
    RemoveImage(buttonToDeleteImageForBanner, idElementBannerPhoto, '.preview-image-info');

})