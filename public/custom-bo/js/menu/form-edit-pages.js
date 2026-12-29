$(document).ready(function () {
  //initialise data

  const entityId = getUrlParameter("entityId");

  let oldIdParent = $("#Page_parentId-ts-control .item").attr("data-value");
  let oldSlug = $("#Page_url").val();
  let idParent, slug;

  $("#Page_parentId").on("change", function () {
    idParent = $(this).val();
    slug = $("#Page_url").val();
    if (idParent !== oldIdParent || slug !== oldSlug) {
      checkUrlExist(idParent, slug);
    }
  });

  $("#Page_libelle").on("input", function () {
    let newPerId;
    idParent = $("#Page_parentId-ts-control .item").attr("data-value");
    if (typeof idParent === "undefined") {
      newPerId = "0";
    } else {
      newPerId = idParent;
    }
    slug = $("#Page_url").val();
    if (newPerId !== oldIdParent || slug !== oldSlug) {
      checkUrlExist(newPerId, slug);
    }
  });

  $("#Page_url").on(" input", function () {
    $("button.action-saveAndContinue.btn.btn-secondary.action-save").show();
    $("button.action-saveAndReturn.btn.btn-primary.action-save").show();
    let newPerId;
    idParent = $("#Page_parentId-ts-control .item").attr("data-value");
    if (typeof idParent === "undefined") {
      newPerId = "0";
    } else {
      newPerId = idParent;
    }
    let slug = $(this).val();
    if (newPerId !== oldIdParent || slug !== oldSlug) {
      checkUrlExist(newPerId, slug);
    }
    if (slug == oldSlug) {
      $("button.action-saveAndContinue.btn.btn-secondary.action-save").show();
      $("button.action-saveAndReturn.btn.btn-primary.action-save").show();
    }
  });

  $("#Page_url")
    .siblings("button")
    .on("click", function () {
      $("button.action-saveAndContinue.btn.btn-secondary.action-save").show();
      $("button.action-saveAndReturn.btn.btn-primary.action-save").show();
    });

  function getUrlParameter(name) {
    const urlParams = new URLSearchParams(window.location.search);
    return urlParams.get(name);
  }

  async function checkUrlExist(idParent, slug) {
    //callapi
    let data = { idParent, slug, entityId };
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
      $("button.action-saveAndContinue.btn.btn-secondary.action-save").hide();
      $("button.action-saveAndReturn.btn.btn-primary.action-save").hide();
    } else {
      $("button.action-saveAndContinue.btn.btn-secondary.action-save").show();
      $("button.action-saveAndReturn.btn.btn-primary.action-save").show();
    }
  }
});
