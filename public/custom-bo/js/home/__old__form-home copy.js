$(document).ready(function() {

    $('#Home_bannerPhoto').addClass('hidden');
    $('#Home_imageSeo').addClass('hidden');


    var buttonDisplayElfinderSeo = $(`
    <div class="form-group">
    <button type="button" class="btn btn-primary btn-open-elefinderSeo" data-type="Home_imageSeo">Choisir une Image</button>
    </div>
    `);
    var buttonDisplayElfinderInfo = $(`
    <div class="form-group">
    <button type="button" class="btn btn-primary btn-open-elefinderInfo" data-type="Home_bannerPhoto">Choisir une Image</button>
    </div>
    `);
    /**
     * Add button bellow to the element image
     */
    $('.ImageSeo').after(buttonDisplayElfinderSeo);
    /**
     * displayImage Seo
     */
    let srcImageSeo = $('#Home_imageSeo').val();
    if (srcImageSeo) {
        $('.ImageSeo').after($(`<div class="form-group preview-image-seo" id="preview-image-seo">
        <img class="width-image-elfinder" src="${srcImageSeo}">
        </div>`));
        $('.btn-open-elefinderSeo').after($(`<button type="button" class="btn btn-danger  btn-delete-image-seo" data-type="Home_imageSeo">Supprimer</button>
        `))

    }
    /**
     * Add button bellow to the element Image de bannière
     */
    $('.bannerPhoto').after(buttonDisplayElfinderInfo);
    /**
     * displayImage Seo
     */
    let srcImageBanner = $('#Home_bannerPhoto').val();
    if (srcImageBanner) {
        $('.bannerPhoto').after($(`<div class="form-group preview-image-info" id="preview-image-info">
            <img class="width-image-elfinder" src="${srcImageBanner}">
            </div>`));
        $('.btn-open-elefinderInfo').after($(`<button type="button" class="btn btn-danger  btn-delete-image-info" data-type="Home_bannerPhoto">Supprimer</button>
            `));

    }
    diplayElefinder();
    closeElfinder();
    RemoveImageSeo();
    RemoveImageInfo();
})

function diplayElefinder() {
    $('.btn-open-elefinderSeo').on('click', () => {
        var type = $('.btn-open-elefinderSeo').data("type");
        /**
         * Loading elefinder
         */
        loadingElefinder(type);
        // $('.modal-popup').addClass('active');
    })
    $('.btn-open-elefinderInfo').on('click', () => {
        var type = $('.btn-open-elefinderInfo').data("type");
        /**
         * Loading elefinder
         */
        loadingElefinder(type);
        // $('.modal-popup').addClass('active');
    })
}

function closeElfinder() {
    $('.close').on('click', () => {

        $('.modal-popup').removeClass('active');
    })

}


function loadingElefinder(type) {
    var elfinderUrl = '/efconnect'
    $('#elfinder').elfinder({
        url: elfinderUrl,
        lang: 'fr',
        commandsOptions: {
            getfile: {
                oncomplete: 'destroy' // Close the ElFinder dialog after selecting a file
            }
        },
        getFileCallback: function(file) {
            $(`#${type}`).val(file.url);
            if (type === "Home_imageSeo") {
                $('.preview-image-seo').remove();
                $('.ImageSeo').after($(`<div class="form-group preview-image-seo" id="preview-image-seo">
                <img class="width-image-elfinder" src="${file.url}">
                </div>`));
                $('.btn-open-elefinderSeo').after($(`<button type="button" class="btn btn-danger btn-delete-image-seo" data-type="Home_imageSeo">Supprimer</button>
                `))
            } else {
                $('.preview-image-info').remove();
                $('.bannerPhoto').after($(`<div class="form-group preview-image-info" id="preview-image-info">
                <img class="width-image-elfinder" src="${file.url}">
                </div>`));
                $('.btn-open-elefinderInfo').after($(`<button type="button" class="btn btn-danger btn-delete-image-info " data-type="Home_bannerPhoto">Supprimer</button>
                `))
            }

        }
    });
}

function RemoveImageSeo() {
    $('.btn-delete-image-seo').click(function() {
        $('#Home_imageSeo').val('');
        $('.preview-image-seo').remove()
        $(this).remove();
    })
}

function RemoveImageInfo() {
    $('.btn-delete-image-info').click(function() {
        $('#Home_bannerPhoto').val('');
        $('.preview-image-info').remove()
        $(this).remove();
    })
}