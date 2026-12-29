const max_level = 6;
const url_set_ordre = Routing.generate("set_ordre_menu");
const url_duplicate = Routing.generate("duplicate_menu");
const url_save_page = Routing.generate("save_new_page");
const url_change_status_page = Routing.generate("change_status_page");
const url_remove_page = Routing.generate("remove_page");

async function updateListCookies(newValue, level) {
  const cookieList = JSON.parse(
    decodeURIComponent(document.cookie)
      .split("; ")
      .find((cookie) => cookie.startsWith("structureMenuPrincipale="))
      .split("=")[1]
  );

  if (Array.isArray(cookieList) && cookieList.length > 0) {
    // Loop through the list and check for the value difference
    let index = level - 1;
    if (cookieList[index] !== newValue) {
      cookieList[index] = newValue;
      for (let i = index + 1; i < 6; i++) {
        cookieList[i] = 0;
      }
    }

    document.cookie = `structureMenuPrincipale=${JSON.stringify(
      cookieList
    )}; expires=Thu, 01 Jan 2099 00:00:00 UTC; path=/`;
  }
}

function checkCookie() {
  const cookie = decodeURIComponent(document.cookie);
  return cookie
    .split("; ")
    .find((cookie) => cookie.startsWith("structureMenuPrincipale="));
}

//Ajouter l'ID parent au bouton "Ajouter un élément"
function addParentIdToBtnAdd() {
  const btnsAddElement = document.querySelectorAll(
    ".btn-add-new-pages:not(.pages-hidden)"
  );

  const cookieList = JSON.parse(
    decodeURIComponent(document.cookie)
      .split("; ")
      .find((cookie) => cookie.startsWith("structureMenuPrincipale="))
      .split("=")[1]
  );
  btnsAddElement.forEach((button, index) => {
    if (index > 0) {
      return button.setAttribute("data-input-parentId", cookieList[index - 1]);
    }
  });
}

async function getChildrens() {
  const btnsGetChildren = document.querySelectorAll(".get-children");
  btnsGetChildren.forEach((button) => {
    button.addEventListener("click", async function (event) {
      event.stopImmediatePropagation();
      const parentElement = button.parentNode;
      const grandparentElement = parentElement.parentNode.parentNode.parentNode;
      let perIdOfClickBox = button.getAttribute("data-parentid");
      let perId = parseInt(grandparentElement.getAttribute("data-id"));
      let level = parseInt(grandparentElement.getAttribute("data-level"));
      await inactiveElements(grandparentElement, perId);
      await hideChildrens(level).then(() => {
        showChildrenByPerId(perIdOfClickBox, perId, level + 1);
        window.scrollTo({
          top: 0,
          behavior: "smooth",
        });
      });
      removePage();
      await updateListCookies(perId, level);
    });
  });
  addParentIdToBtnAdd();
}

/**
 * Hide already existing children
 */
async function hideChildrens(level) {
  for (let index = level; index < max_level; index++) {
    let parentElement = document.querySelector(`.level-${index + 1}`);
    const children = parentElement.children;
    for (let i = 0; i < children.length; i++) {
      if (children[i].classList.contains("btn-add-new-pages")) {
        children[i].classList.add("pages-hidden");
      } else {
        if (children[i].children.length > 0) {
          for (let j = 0; j < children[i].children.length; j++) {
            children[i].children[j].classList.add("pages-hidden");
            if (children[i].children[j].classList.contains("inactive")) {
              children[i].children[j].classList.remove("inactive");
            }
          }
        }
      }
    }
  }
}

function showChildrenByPerId(perIdOfClickBox, perId, nextLvl) {
  let parentElement = document.querySelector(`.level-${nextLvl}`);
  const children = parentElement.children;
  for (let i = 0; i < children.length; i++) {
    if (children[i].classList.contains("btn-add-new-pages")) {
      children[i].classList.remove("pages-hidden");
      children[i].setAttribute("data-input-parentId", perId);
    } else {
      if (children[i].children.length > 0) {
        for (let j = 0; j < children[i].children.length; j++) {
          if (children[i].children[j].getAttribute("data-parentid") == perId) {
            children[i].children[j].classList.remove("pages-hidden");
          }
        }
      }
    }
  }
}

async function initializeAllLevlWithoutOne() {
  await hideChildrens(1);
}

async function inactiveElements(grandparentElement, perId) {
  let childrenLevel = grandparentElement.parentNode.children;
  for (let i = 0; i < childrenLevel.length; i++) {
    if (childrenLevel[i].getAttribute("data-id") != perId) {
      childrenLevel[i].classList.add("inactive");
    } else {
      childrenLevel[i].classList.remove("inactive");
    }
  }
}

async function sortMenus() {
  for (let i = 1; i <= max_level; i++) {
    let IdElementBoxPage;
    let parentElementLevel = document.querySelector(`.level-${i}`);
    let childrenParents = parentElementLevel.children;
    for (let j = 0; j < childrenParents.length; j++) {
      if (!childrenParents[j].classList.contains("btn-add-new-pages")) {
        IdElementBoxPage = childrenParents[j].getAttribute("id");
      }
    }
    sortItems(parentElementLevel, IdElementBoxPage);
  }
}

function sortItems(parentElementLevel, IdElementBoxPage) {
  Sortable.create(document.getElementById(IdElementBoxPage), {
    ghostClass: "ghost", //css
    animation: 150,
    onEnd: async function (evt) {
      await setOrdre(parentElementLevel, ".order-menu").then(async (data) => {
        //cal api save menu and order
        try {
          const res = await callApi(url_set_ordre, "POST", data);
          return res;
        } catch (error) {
          throw error;
        }
      });
      var itemEl = evt.item; // dragged HTMLElement
      evt.to; // target list
      evt.from; // previous list
      evt.oldIndex; // element's old index within old parent
      evt.newIndex; // element's new index within new parent
      evt.oldDraggableIndex; // element's old index within old parent, only counting draggable elements
      evt.newDraggableIndex; // element's new index within new parent, only counting draggable elements
      evt.clone; // the clone element
      evt.pullMode; // when item is in another sortable: `"clone"` if cloning, `true` if moving
    },
  });
}

async function setOrdre(parent, className) {
  let data = {};
  let valueLvl;
  const elementsWithClass = parent.querySelectorAll(className);
  elementsWithClass.forEach((element, index) => {
    let valueId = element.getAttribute("data-id");
    valueLvl = element.parentNode.getAttribute("data-level");
    element.value = index;
    data.pages = {
      ...data.pages,
      [valueId]: index,
    };
  });
  data.level = valueLvl;
  return data;
}

function duplicateMenu() {
  const btnDuplicate = document.querySelectorAll(".duplicate-item");
  btnDuplicate.forEach((button) => {
    button.addEventListener("click", async function (event) {
      event.stopImmediatePropagation();
      const parentElement = button.parentNode;
      const grandparentElement = parentElement.parentNode.parentNode.parentNode;
      let perId = parseInt(grandparentElement.getAttribute("data-id"));
      let level = parseInt(grandparentElement.getAttribute("data-level"));
      try {
        const data = await callApi(url_duplicate, "POST", { perId, level });
        appendBoxPage(data.contentBoxPage, level);
        duplicateMenu();
        getChildrens();
        changeStatusOffline();
        removePage();
        return data;
      } catch (error) {
        throw error;
      }
    });
  });
}

function appendBoxPage(content, level) {
  let parentLevelMenu = document.querySelector(`.level-${level}`);
  let FirstChildren = parentLevelMenu.firstElementChild;
  FirstChildren.innerHTML += content;
}

let perIdValue;
let levelValue;
async function clickToOpenModal() {
  const btnOpenModal = document.querySelectorAll(".link-btn-add");
  btnOpenModal.forEach((button) => {
    button.addEventListener("click", async function (event) {
      event.stopImmediatePropagation();
      openModal();
      perIdValue = button.parentNode.getAttribute("data-input-parentId");
      levelValue = button.getAttribute("data-level");
      let buttonSavePageOrMenu = document.getElementById("save-new-page");
      buttonSavePageOrMenu.setAttribute("data-parentid", perIdValue);
      buttonSavePageOrMenu.setAttribute("data-level", levelValue);
      await onKeyUpTitle();

      return { perIdValue, levelValue };
    });
  });
}

async function savePageOrMenu() {
  let buttonSavePageOrMenu = document.getElementById("save-new-page");
  /* let parentId = buttonSavePageOrMenu.parentNode.getAttribute('data-parentid');
    let level = buttonSavePageOrMenu.getAttribute('data-level'); */
  let modalAddPage = document.getElementById("modal-new-menu");
  buttonSavePageOrMenu.addEventListener("click", async function (event) {
    event.stopImmediatePropagation();
    //validate form
    let { libelleInput, urlInput, onlineInput } = await validateForm();
    let data = {
      perIdValue,
      levelValue,
      libelleInput,
      urlInput,
      onlineInput,
    };

    if (!libelleInput || !urlInput) {
      return false;
    }
    showSpinner();
    try {
      const res = await callApi(url_save_page, "POST", data);
      await resetForm();
      closeModal();
      if (res.contentBoxPage != null) {
        appendBoxPage(res.contentBoxPage, levelValue);
      }
      HideSpinner();
      duplicateMenu();
      getChildrens();
      changeStatusOffline();
      removePage();
      return res;
    } catch (error) {
      throw error;
    }
  });
}

async function validateForm() {
  let isValid = true;
  let form = document.getElementById("form-add-pages");
  const libelleInput = document.getElementById("menu_libelle").value;
  const urlInput = document.getElementById("menu_url").value;
  const onlineInput = document.getElementById("menu_online").checked ? 1 : 0;

  if (libelleInput == "") {
    toastr.error("Tous les champs sont obligatoires");
    isValid = false;
    return;
  }
  if (urlInput == "") {
    toastr.error("Tous les champs sont obligatoires");
    isValid = false;
    return;
  }
  return { isValid, libelleInput, urlInput, onlineInput };
}

async function resetForm() {
  document.getElementById("menu_libelle").value = "";
  document.getElementById("menu_url").value = "";
}

function openModal() {
  var modal = document.getElementById("myModal");
  modal.style.display = "block";
}

// Function to close the modal
function closeModal() {
  var modal = document.getElementById("myModal");
  modal.style.display = "none";
}

function showSpinner() {
  let main = document.querySelector(".content");
  main.classList.add("pages-hidden");
  addSpinnerHtml();
}

function HideSpinner() {
  let main = document.querySelector(".content");
  let spinner = document.getElementById("spinner");
  spinner.remove();
  main.classList.remove("pages-hidden");
}

function addSpinnerHtml() {
  var targetElement = document.querySelector(".content");
  var htmlContent = `
    <div class="spinner" id="spinner">
    <div class="square" id="s1"></div>
    <div class="square" id="s2"></div>
    <div class="square" id="s3"></div>
    <div class="square" id="s4"></div>
  </div>`;
  targetElement.insertAdjacentHTML("afterend", htmlContent);
}

async function onKeyUpTitle() {
  let titlePage = document.getElementById("menu_libelle");
  let urlPage = document.getElementById("menu_url");
  titlePage.addEventListener("keyup", function (event) {
    const inputValue = event.target.value;
    const slug = createSlug(inputValue);
    urlPage.value = slug;
  });
}

function createSlug(text) {
  return text
    .trim() // Remove leading and trailing spaces
    .toLowerCase() // Convert to lowercase
    .replace(/\s+/g, "-") // Replace spaces with hyphens
    .replace(/[^a-z0-9-]/g, ""); // Remove non-alphanumeric characters and hyphens
}

function changeStatusOffline() {
  const btnChangeStatus = document.querySelectorAll(".changeStatus");
  btnChangeStatus.forEach((button) => {
    button.addEventListener("click", async function (event) {
      event.stopImmediatePropagation();
      const parentElement = button.parentNode;
      const grandparentElement = parentElement.parentNode.parentNode.parentNode;
      let perId = parseInt(grandparentElement.getAttribute("data-id"));
      let level = parseInt(grandparentElement.getAttribute("data-level"));
      try {
        const data = await callApi(url_change_status_page, "POST", {
          perId,
          level,
        });
        if (data.statusPage == true) {
          grandparentElement.classList.remove("page-offline");
        } else if (data.statusPage == false) {
          grandparentElement.classList.add("page-offline");
        }
        return data;
      } catch (error) {
        throw error;
      }
    });
  });
}

function removePage() {
  const btnRemovePage = document.querySelectorAll(".remove-page");
  btnRemovePage.forEach((button) => {
    button.addEventListener("click", async function (event) {
      event.stopImmediatePropagation();
      const parentElement = button.parentNode;
      const grandparentElement = parentElement.parentNode.parentNode.parentNode;
      let perId = parseInt(grandparentElement.getAttribute("data-id"));
      let level = parseInt(grandparentElement.getAttribute("data-level"));

      Swal.fire({
        title: "Êtes-vous sûr?",
        text: "Vous ne pourrez pas revenir en arrière !!",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        cancelButtonText: "NON",
        confirmButtonText: "OUI",
      }).then(async (result) => {
        if (result.isConfirmed) {
          try {
            const data = await callApi(url_remove_page, "POST", {
              perId,
              level,
            });
            //call api relance chnage oder pages
            if (data.success == true) {
              grandparentElement.remove();
              if (data.idChildrens.length > 0) {
                RemoveBoxPagesWithdataIdsInIds(data.idChildrens);
                RemovebtnAddElement(level);
              }
              /*       Swal.fire(
                                      'Supprimé!',
                                      'Votre page a été supprimée',
                                      'succès'
                                  ) */
            } else {
              //  toastr.error(data.message);
            }

            return data;
          } catch (error) {
            throw error;
          }
        }
      });
    });
  });
}

function RemoveBoxPagesWithdataIdsInIds(valuesArray) {
  const elements = document.querySelectorAll(".box-page");
  elements.forEach((element) => {
    const dataIdValue = parseInt(element.getAttribute("data-id"));
    if (dataIdValue && valuesArray.includes(dataIdValue)) {
      element.remove();
    }
  });
}

function RemovebtnAddElement(level) {
  let maxLevel = 7;
  for (let i = level; i < 7; i++) {
    let nextLevel = i + 1;
    const element = document.querySelectorAll(
      '.link-btn-add[data-level="' + nextLevel + '"]'
    );

    if (element.length > 0) {
      const parentElement = element[0].parentNode;
      parentElement.classList.add("pages-hidden");
    }
  }
}
