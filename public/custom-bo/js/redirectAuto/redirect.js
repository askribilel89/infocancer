$(document).ready(function () {
    let nameActionPage = $('#name-page-action').val();
    if (nameActionPage == "edit") {
        //in edit Page
        $('#RedirectionAuto_oldUrl').val($('#prefix-project').val() + '/' + $('#RedirectionAuto_oldUrl').val() + '.html/');
        $('#RedirectionAuto_newUrl').val($('#prefix-project').val() + '/' + $('#RedirectionAuto_newUrl').val() + '.html/');
    } else {
        var inputUrl = $('#current-url').val();
        if (inputUrl && inputUrl != "") {
            $('#RedirectionAuto_oldUrl').val(inputUrl);
            //on crud redirect
            $('#Redirection_sourceUrl').val(inputUrl);
        }
    }
})