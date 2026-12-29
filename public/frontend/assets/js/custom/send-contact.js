$(document).ready(function () {
    keyUpInput();
    $(".send-contact").on("click", async function () {
        if ($("#personal-id").is(":checked")) {
            $("span.message-text")
                .addClass("message-error")
                .text("Une erreur s’est produite, veuillez réessayer plus tard");
        } else {
            let path = $("#form-contact").attr("action");
            let isValid = await validateForm();
            if (!isValid) {
                return false;
            }
            var formData = $("#form-contact").serializeArray();
            await apiSendMessage(formData, path);
        }
    });
});
async function validateForm() {
    /* validate emails and message required where Sujet is grand public */
    let isValid = true;
    const formContact = document.getElementById("form-contact");
    const requiredInputs = formContact.querySelectorAll("input[required]");
    const requiredTextarea = formContact.querySelectorAll("textarea[required]");
    const requiredSelects = form.querySelectorAll("select[required]");
    requiredInputs.forEach((input) => {
        if (input.value == "" || input.value == " ") {
            input.classList.add("input-error");
            isValid = false;
        }
    });
    requiredTextarea.forEach((textarea) => {
        if (textarea.value == "" || textarea.value == " ") {
            textarea.classList.add("input-error");
            isValid = false;
        }
    });
    requiredSelects.forEach((select) => {
        if (select.value == "" || select.value == " ") {
            select.classList.add("input-error");
            isValid = false;
        }
    });
    if (!isValid) {
        $(".alert-message").addClass("active");
        $("span.message-text")
            .addClass("message-error")
            .text("Veuillez vérifier les champs obligatoires");
    }
    return isValid;
}
function validateEmail(elemnt) {
    var email = $(elemnt).val();
    var emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (emailPattern.test(email)) {
        $(elemnt).removeClass("input-error");
        $(".alert-message").removeClass("active");
        $("span.message-text").removeClass("message-error").text("");
    } else {
        $(elemnt).addClass("input-error");
        $(".alert-message").addClass("active");
        //add msg require
        $("span.message-text")
            .addClass("message-error")
            .text("Format d'email invalide!");
        return false;
    }
}
function validateInputOnlyNumber(element, message) {
    $(element).on("keypress", function (event) {
        if ($(element).val() !== "") {
            var charCode = event.which ? event.which : event.keyCode;
            var charTyped = String.fromCharCode(charCode);
            var validInput = /^[0-9\b]+$/.test(charTyped);
            if (!validInput) {
                $(this).addClass("input-error");
                //  add msg require
                event.preventDefault();
            } else {
                $(this).removeClass("input-error");
            }
        }
    });
}
function validatePhone(element) {
    var phoneNumber = $(element).val();
    var phoneNumberPattern = /^[0-9]{10}$/;
    if (phoneNumberPattern.test(phoneNumber)) {
        alert("Valid phone number!");
    } else {
        alert(
            "Invalid phone number! Please enter a 10-digit number without spaces or special characters."
        );
    }
}
function keyUpInput() {
    let emailInput = document.getElementById("contact_email");
    let messageTextarea = document.getElementById("contact_message");
    let questionTextarea = document.getElementById("contact_questions");
    let localisationSelect = document.getElementById("contact_Localisation");
    let contact_codePostal = document.getElementById("contact_codePostal");
    let contact_telephone = document.getElementById("contact_telephone");
    let contact_centerName = document.getElementById("contact_centerName");
    let elements = [
        messageTextarea,
        questionTextarea,
        emailInput,
        contact_centerName,
    ];
    let isValid = true;
    var typingTimer;
    var doneTypingInterval = 8000;
    $(emailInput).on("mouseleave", function () {
        if ($(emailInput).val() !== "") {
            validateEmail(emailInput);
        }

    });
    validateInputOnlyNumber(contact_codePostal, "");
    validateInputOnlyNumber(contact_telephone, "");
    for (let i = 0; i < elements.length; i++) {
        $(elements[i]).on("keyup", function () {
            if ($(this).val() == "" || $(this).val() == " ") {
                $(this).addClass("input-error");
                $(".alert-message").addClass("active");
                $("span.message-text")
                    .addClass("message-error")
                    .text("Veuillez vérifier les champs obligatoires");
                isValid = false;
                return false;
            }
            $(this).removeClass("input-error");
            $(".alert-message").removeClass("active");
            $("span.message-text").removeClass("message-error").text("");
        });
    }
    $(localisationSelect).on("change", function () {
        if ($(this).val() == "") {
            $(".alert-message").addClass("active");
            $("span.message-text")
                .addClass("message-error")
                .text("Veuillez vérifier les champs obligatoires");
            $(this).addClass("input-error");
            isValid = false;
            return false;
        }
        $(this).removeClass("input-error");
        $(".alert-message").removeClass("active");
        $("span.message-text").removeClass("message-error").text("");
    });
}
async function apiSendMessage(dataToSend, path_send_api) {
    $(".send-contact").hide();
    $.ajax({
        type: "POST",
        url: path_send_api,
        data: JSON.stringify(dataToSend, null, 2),
        contentType: "application/json",
        success: function (response) {
            if (response.success == true) {
                $(".alert-message").addClass("active");
                $("span.message-text")
                    .addClass("message-success")
                    .text(response.message);
                setTimeout(function () {
                    $(".alert-message").removeClass("active");
                    $("span.message-text").removeClass("message-success").text("");
                    $(".send-contact").show();
                }, 2000);
            } else {
                $(".alert-message").addClass("active");
                $("span.message-text")
                    .addClass("message-error")
                    .text(response.message);
                setTimeout(function () {
                    $(".alert-message").removeClass("active");
                    $("span.message-text").removeClass("message-error").text("");
                    $(".send-contact").show();
                }, 3000);
            }
            resetSpecificFields();
        },
        error: function (xhr, status, error) {
            console.error("Error making POST request:", error);
        },
    });
}
function resetSpecificFields() {
    //    Get the form element
    var form = document.getElementById("form-contact");
    var contactTypeSelect = document.getElementById("contact_type");
    var currentContactType = contactTypeSelect.value;
    form.reset();
    contactTypeSelect.value = currentContactType;

}

