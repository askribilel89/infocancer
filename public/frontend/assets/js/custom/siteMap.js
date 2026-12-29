/* $(document).ready(function () {
    var elements = document.querySelectorAll(".item-menu-page");
    elements.forEach(function (element) {
        $(element).on('click', function () {
            let id = $(element).data("id");
             $(".content-single-right").empty();
            var show_children_menu = Routing.generate("show-children-menu");
               $.ajax({
                 type: "POST",
                 url: show_children_menu,
                 data: JSON.stringify({ id: id }), // Convert data to JSON string
                 contentType: "application/json",
                   success: function success(response) {
                        $(".content-single-right").append(response.content);
                 },
                 error: function error(xhr, status, _error) {
                   console.error("Error making POST request:", _error);
                 },
               });
        })
    });
})

 */