$(document).ready(function () {
  let idParent = null,
    slug = null;
  $("#Page_parentId").on("change", function () {
    idParent = $(this).val();
    slug = $("#Page_url").val();
    if (!idParent || !slug) {
      return false;
    }
    checkUrlExist(idParent, slug);
  });
  $("#Page_libelle").on("input", function () {
    setTimeout(function () {
      let newPerId;
      let idParent = $("#Page_parentId-ts-control .item").attr("data-value");
      if (typeof idParent === "undefined") {
        newPerId = "0";
      } else {
        newPerId = idParent;
      }

      let slug = $("#Page_url").val();
      if (!slug) {
        return false;
      }

      checkUrlExist(newPerId, slug);
    }, 300); 
  });

  $("#Page_url").on("change", function () {
    let newPerId;
    idParent = $("#Page_parentId-ts-control .item").attr("data-value");
    if (typeof idParent === "undefined") {
      newPerId = "0";
    } else {
      newPerId = idParent;
    }
    let slug = $(this).val();
    if (!slug) {
      return false;
    }
    checkUrlExist(newPerId, slug);
  });

  async function checkUrlExist(idParent, slug) {
    //callapi
    let data = { idParent, slug };
    const url_check_url_page_exist = Routing.generate(
      "url_check_url_page_exist"
    );

    const response = await fetch(url_check_url_page_exist, {
      method: "POST", // or 'PUT'
      headers: {
        "Content-Type": "application/json",
      },
      body: JSON.stringify(data),
    });
    if (!response.ok) {
      toastr.error("Network response was not ok");
    }
    const res = await response.json();
    if (res.success == false) {
      toastr.error(res.message);
      $("button.action-saveAndAddAnother.btn.btn-secondary.action-save").hide();
      $("button.action-saveAndReturn.btn.btn-primary.action-save").hide();
    } else {
      $("button.action-saveAndAddAnother.btn.btn-secondary.action-save").show();
      $("button.action-saveAndReturn.btn.btn-primary.action-save").show();
    }
  }
});
