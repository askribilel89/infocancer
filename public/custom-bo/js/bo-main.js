$(document).ready(function() {

    $('.ea-sidebar a').on('click', function(){
   if (getCookie("currentTab")) {
      setCookie("currentTab", "");
    }
    })

})
 function getCookie(name) {
    var cookieValue = null;
    if (document.cookie && document.cookie !== "") {
      var cookies = document.cookie.split(";");
      for (var i = 0; i < cookies.length; i++) {
        var cookie = cookies[i].trim();
        // Check if this cookie has the specified name
        if (cookie.substring(0, name.length + 1) === name + "=") {
          cookieValue = decodeURIComponent(cookie.substring(name.length + 1));
          break;
        }
      }
    }
    return cookieValue;
  }
    function setCookie(name, value) {
    document.cookie = name + "=" + value;
  }