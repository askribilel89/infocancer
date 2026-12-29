// $ = jQuery;
$(document).on("ready", function () {
    // var table = $('.myTable').DataTable();
    // if ($(window).width() < 768) {
    //     $('.myTable').on('click', 'tr', function () {
    //         var row = table.row($(this));
    //         if (row.child.isShown()) {
    //             row.child.hide();
    //             $(this).removeClass('shown');
    //         } else {
    //             row.child('<td>Contenu de l\'accordéon</td>').show();
    //             $(this).addClass('shown');
    //         }
    //     });
    // }


});


/**
 * New code 
 * add id for each table , add le 08/08/2023 by ibrahim
 */


$('table').add('id', 'table_demo');
$('#table_demo').DataTable({
    responsive: true
});


/**
 * Old Code 
 */
/* $('table').DataTable({
    responsive: true
}); */