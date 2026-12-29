async function callApi(url, method, data) {
  try {
    const response = await fetch(url, {
      method,
      headers: {
        "Content-Type": "application/json",
      },
      body: JSON.stringify(data),
    });
    if (!response.ok) {
      toastr.error("Network response was not ok");
      HideSpinner();
    }
    const res = await response.json(); // Parse the response as JSON
    toastr.success(res.message);
    return res;
  } catch (error) {
    HideSpinner();
    throw error;
  }
}
$(document).ready(function () {
  $(".required-faq").attr("required", true);
  $(".field-collection-add-button").on("click", function () {
    $(".required-faq").attr("required", true);
  });
});
