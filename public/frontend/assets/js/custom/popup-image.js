$(document).ready(function() {
    var images = document.getElementsByClassName("imagePopup");
    $(".imagePopup").on('click', function() {
        var modal = document.getElementById("modalImagePopup");
        var modalImg = document.getElementById("img01");
        var captionText = document.getElementById("caption");
        modal.style.display = "block";
        modalImg.src = $(this).attr('data-src-popup');
        captionText.innerHTML = this.alt;
        var span = document.getElementsByClassName("close")[0];
        span.addEventListener('click', function() {
            modal.style.display = "none";
        });
        modalImg.addEventListener('click', function() {
            modal.style.display = "none";
        });
    });
});