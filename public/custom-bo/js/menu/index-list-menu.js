$(document).ready(function() {

    const sortColumns = document.querySelectorAll('.sortColumn');

    sortColumns.forEach(column => {
        column.addEventListener('click', function() {
            // Get the data-key attribute value
            const dataKey = this.getAttribute('data-column');
            const hrefValue = $(this).find('a').attr('href');
            const sortValue = getParameterValue(`sort[${dataKey}]`, hrefValue);
            setCookie("defaultSortValue", sortValue, 30);
            setCookie("defaultCritere", dataKey, 30);
        });
    });





    /*   const sortColumn = document.getElementById('sortColumn');

      $(sortColumn).find('a').click(function(event) {
          const hrefValue = $(this).attr('href');
          const sortIdValue = getParameterValue('sort[id]', hrefValue);
          setCookie("defaultSort", sortIdValue, 30);
          console.log('Clicked on link with href:', sortIdValue);
      }); */

    function setCookie(name, value, days) {
        const expirationDate = new Date();
        expirationDate.setTime(expirationDate.getTime() + (days * 24 * 60 * 60 * 1000));
        const expires = "expires=" + expirationDate.toUTCString();
        document.cookie = name + "=" + value + "; " + expires + "; path=/";
    }

    function getParameterValue(parameterName, url) {
        const params = new URLSearchParams(url);
        return params.get(parameterName);
    }

    const url_remove_page_from_edit_form = Routing.generate('remove_page_from_edit_form');

    $('.datagrid').on('click', '#deleteFromEdit', function() {
        let perId = $(this).attr('data-id');
        let path_redirection = $(this).attr('data-path-redirect');
        let level = $(this).attr('data-level');
        Swal.fire({
            title: 'Êtes-vous sûr?',
            text: "Vous ne pourrez pas revenir en arrière !!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            cancelButtonText: 'NON',
            confirmButtonText: 'OUI'
        }).then(async(result) => {
            if (result.isConfirmed) {
                try {
                    const data = await callApi(url_remove_page_from_edit_form, 'POST', { perId, level });
                    //call api relance chnage oder pages
                    if (data.success == true) {
                        Swal.fire(
                            'Supprimé!',
                            'Votre page a été supprimée',
                            'success'
                        )
                        $(`tr[data-id="${perId}"]`).remove(); //add this
                        setTimeout(function() {
                            window.location.href = path_redirection;
                        }, 3000);

                    } else {
                        throw error;
                    }
                    return data;
                } catch (error) {
                    throw error;
                }
            }
        })

    })

});

/* function RemovePageFromEdit() {
    let btnRemoveFromEdit = document.getElementById('deleteFromEdit');
    btnRemoveFromEdit.addEventListener('click', function(e) {
        let perId = btnRemoveFromEdit.getAttribute('data-id');
        let path_redirection = btnRemoveFromEdit.getAttribute('data-path-redirect');
        let level = btnRemoveFromEdit.getAttribute('data-level');
        Swal.fire({
            title: 'Êtes-vous sûr?',
            text: "Vous ne pourrez pas revenir en arrière !!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            cancelButtonText: 'NON',
            confirmButtonText: 'OUI'
        }).then(async(result) => {
            if (result.isConfirmed) {
                try {
                    const data = await callApi(url_remove_page_from_edit_form, 'POST', { perId, level });
                    //call api relance chnage oder pages
                    if (data.success == true) {
                        Swal.fire(
                            'Supprimé!',
                            'Votre page a été supprimée',
                            'succès'
                        )
                        setTimeout(function() {
                            window.location.href = path_redirection;
                        }, 3000);

                    } else {
                        throw error;
                    }
                    return data;
                } catch (error) {
                    throw error;
                }
            }
        })

    })
} */

async function callApi(url, method, data) {
    try {
        const response = await fetch(url, {
            method,
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(data)
        })
        if (!response.ok) {}
        const res = await response.json(); // Parse the response as JSON
        return res;
    } catch (error) {
        throw error;
    }
}