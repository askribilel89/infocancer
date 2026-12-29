$(document).ready(function () {
    let btnDisplayElefinderForLogoOne = '.btn-open-elefinderLogoOne';
    let btnDisplayElefinderForLogoTwo = '.btn-open-elefinderLogoTwo';
    let buttonToDeleteImageForLogoOne = '.btn-delete-logoOne';
    let buttonToDeleteImageForLogoTwo = '.btn-delete-logoTwo';
    let idElementSettingsLogoOne = 'Settings_logoOne';
    let idElementSettingsLogoTwo = 'Settings_logoTwo';
    let buttonDisplayElfinderLogoOne = `
    <div class="form-group">
    <button type="button" class="btn btn-primary btn-open-elefinderLogoOne display-media" data-type="${idElementSettingsLogoOne}">Choisir une Image</button>
    </div>
    `;
    let buttonDisplayElfinderLogoTwo = `
    <div class="form-group">
    <button type="button" class="btn btn-primary btn-open-elefinderLogoTwo display-media" data-type="${idElementSettingsLogoTwo}">Choisir une Image</button>
    </div>
    `;
    let objectElements = {
        LogoOne: [buttonDisplayElfinderLogoOne],
        LogoTwo: [buttonDisplayElfinderLogoTwo]
    };

    let ImageLogoOne = $('#' + idElementSettingsLogoOne).val();
    let ImageLogoTwo = $('#' + idElementSettingsLogoTwo).val();
    if (ImageLogoOne) {
        let elementImagePreviewLogoOne = `<div class="form-group preview-image-logoOne" id="preview-image-logoOne">
        <img class="width-image-elfinder" src="${ImageLogoOne}">
        <div class="form-group">
        <a  class="btn-delete btn-delete-logoOne">Supprimer</a>
        </div>
        </div>`;
        objectElements.LogoOne.push(elementImagePreviewLogoOne);
    }
    if (ImageLogoTwo) {
        let elementImagePreviewLogoTwo = `<div class="form-group preview-image-logoTwo" id="preview-image-logoTwo">
        <img class="width-image-elfinder" src="${ImageLogoTwo}">
        <div class="form-group">
        <a  class="btn-delete btn-delete-logoTwo">Supprimer</a>
        </div>
        </div>
        `;
        objectElements.LogoTwo.push(elementImagePreviewLogoTwo);
    }

    var elementImagePreviewLogoOneWhenUpdate = `<div class="form-group preview-image-logoOne" id="preview-image-logoOne">
    <img class="width-image-elfinder" src="srcImage">
    <div class="form-group">
    <a  class="btn-delete btn-delete-logoOne">Supprimer</a>
    </div>
        </div>`;
    var elementImagePreviewLogoTwoWhenUpdate = `<div class="form-group preview-image-logoTwo" id="preview-image-logoTwo">
    <img class="width-image-elfinder" src="srcImage">
    <div class="form-group">
    <a  class="btn-delete btn-delete-logoTwo">Supprimer</a>
    </div>    </div>
    `;


    HideInputs([idElementSettingsLogoOne, idElementSettingsLogoTwo]);
    addHtmlAfterElements(objectElements);
    displayElefinder(btnDisplayElefinderForLogoOne, '.preview-image-logoOne', '.LogoOne', elementImagePreviewLogoOneWhenUpdate, buttonToDeleteImageForLogoOne);
    displayElefinder(btnDisplayElefinderForLogoTwo, '.preview-image-logoTwo', '.LogoTwo', elementImagePreviewLogoTwoWhenUpdate, buttonToDeleteImageForLogoTwo);
    RemoveImage(buttonToDeleteImageForLogoOne, idElementSettingsLogoOne, '.preview-image-logoOne');
    RemoveImage(buttonToDeleteImageForLogoTwo, idElementSettingsLogoTwo, '.preview-image-logoTwo');




})