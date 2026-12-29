$(document).ready(function () {
  //Hide pages from level 2 to level six
  initializeAllLevlWithoutOne();

  const listCookie = checkCookieExists("structureMenuPrincipale");

  if (listCookie) {
    const cookieList = JSON.parse(
      decodeURIComponent(document.cookie)
        .split("; ")
        .find((cookie) => cookie.startsWith("structureMenuPrincipale="))
        .split("=")[1]
    );

    if (Array.isArray(cookieList) && cookieList.length > 0) {
      for (let i = 0; i < cookieList.length; i++) {
        switch (i) {
          case 0:
            if (cookieList[i] != 0) {
              addInactiveClass(cookieList[i], 1);
              addPagesHiddenClass(cookieList[i], 2);
              showBtnAdd(2);
            }
            break;
          case 1:
            if (cookieList[i] != 0) {
              addInactiveClass(cookieList[i], 2);
              addPagesHiddenClass(cookieList[i], 3);
              showBtnAdd(3);
            }
            break;
          case 2:
            if (cookieList[i] != 0) {
              addInactiveClass(cookieList[i], 3);
              addPagesHiddenClass(cookieList[i], 4);
              showBtnAdd(4);
            }
            break;
          case 3:
            if (cookieList[i] != 0) {
              addInactiveClass(cookieList[i], 4);
              addPagesHiddenClass(cookieList[i], 5);
              showBtnAdd(5);
            }
            break;
          case 4:
            if (cookieList[i] != 0) {
              addInactiveClass(cookieList[i], 5);
              addPagesHiddenClass(cookieList[i], 6);
              showBtnAdd(6);
            }
            break;
          case 5:
            if (cookieList[i] != 0) {
              addInactiveClass(cookieList[i], 6);
              addPagesHiddenClass(cookieList[i], 6);
            }

            break;
        }
      }
    }
  } else {
    const list = [0, 0, 0, 0, 0, 0];
    const expirationDate = new Date();
    expirationDate.setDate(expirationDate.getDate() + 1); // Sets expiration to one day from now

    document.cookie = `structureMenuPrincipale=${JSON.stringify(
      list
    )}; expires=${expirationDate.toUTCString()}; path=/`;
  }

  /**
   * *Start duplicate
   */
  duplicateMenu();
  /**
   * *end duplicate
   */
  /**
   * *start sort menu (pages) , set order , and save in database
   */
  sortMenus();
  /**
   * *start sort menu (pages) , set order , and save in database
   */
  /***
   * *Start get children , inclut hide children
   */
  getChildrens();
  /***
   * *End get children
   */

  /*Save page or menu */
  clickToOpenModal();
  savePageOrMenu();

  changeStatusOffline();

  removePage();
});

function addInactiveClass(value, level) {
  const elements = document.querySelectorAll(
    '.box-page[data-level="' + level + '"]:not([data-id="' + value + '"])'
  );

  elements.forEach((element) => {
    element.classList.add("inactive");
  });
}

function addPagesHiddenClass(value, level) {
  const elements = document.querySelectorAll(
    '.box-page[data-level="' + level + '"][data-parentid="' + value + '"]'
  );

  elements.forEach((element) => {
    element.classList.remove("pages-hidden");
  });
}

function checkCookieExists(cookieName) {
  const cookies = document.cookie.split("; ");

  for (let i = 0; i < cookies.length; i++) {
    const cookie = cookies[i].split("=");
    if (cookie[0] === cookieName) {
      return true;
    }
  }

  return false;
}

function showBtnAdd(level) {
  const element = document.querySelector(
    '.link-btn-add[data-level="' + level + '"]'
  );
  if (element) {
    const parent = element.parentElement;
    if (parent) {
      parent.classList.remove("pages-hidden");
    }
  }
}
