$(".show-summary-button").on("click", function (e) {
	e.preventDefault();

	var url = $(this).data("summary-url");
	var $buttonContainer = $(".summary-button-container");
	var $summaryContainer = $(".summary-content-container");
	var $summaryContent = $(".summary-content-container .content");
	
	$buttonContainer.removeClass("active");
	$summaryContainer.addClass("active");

	if ($summaryContent.html().trim() !== "") {
        return;
    }

	$summaryContent.html(
		'<div class="loader"><p class="text">Chargement<span class="dots"></span></p></div>'
	);

	$.ajax({
		url: url,
		type: "POST",
		dataType: "json",
		success: function (response) {
			if (response.success) {
				$summaryContent.html(response.summary);
			} else {
				$buttonContainer.addClass("active");
				$summaryContainer.removeClass("active");
				console.log("Error fetching summary");
			}
		},
		error: function () {
			$buttonContainer.addClass("active");
			$summaryContainer.removeClass("active");
			console.log("ajax error");
		},
	});
});
