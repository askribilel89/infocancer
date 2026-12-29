$(document).ready(function() {



    onkeyUpPwd();

    $('body').on('click', '#mdp_oublie', function() {
        var email = $('#reset_password_request_form_email').val();
        let formRequestPassword = document.getElementsByClassName('form-request-password');

        if (isEmail(email)) {
            formRequestPassword.submit();
            /*      var url = $(this).attr('rel');

                 $.ajax({
                     type: 'POST',
                     url: url,
                     data: { email: email },
                     success: function(data) {
                         $(".rep").html('<div class="alert alert-success"><b>Un e-mail a été envoyé à l\'adresse ' + email + '. Il contient un lien sur lequel il vous faudra cliquer afin de réinitialiser votre mot de passe.</b></div>');
                         $(".content_email, .modal-footer").css("display", "none");
                     },
                     error: function(data) {
                         $(".rep").html('<div class="alert alert-danger"><b>Erreur.</b></div>');
                     },
                 }) */
            ;
        } else
            $(".rep").html('<div class="alert alert-danger"><b>Email invalide.</b></div>');

    });

});

function isEmail(email) {
    var regex = /^([a-zA-Z0-9_.+-])+\@(([a-zA-Z0-9-])+\.)+([a-zA-Z0-9]{2,4})+$/;
    return regex.test(email);
}

/*
Validate reset password
*/

function onkeyUpPwd() {
    $('.inputPwd').on('keyup', function() {
        let pwd = $('.inputPwd').val();
        let pwdRepeat = $('.inputPwdRepeat').val();

        if (pwd.length < 6) {
            $('.errorpwd').html(getMessageCheckPasswordLength());
            $('.btn-restPwd').attr('disabled', 'true');
            return false;
        } else {
            $('.errorpwd').html('');
            $('.btn-restPwd').removeAttr('disabled', 'false');
        }


        if (pwdRepeat != "" && pwdRepeat != "") {
            if (pwd !== pwdRepeat) {
                $('.errorpwd').html(getMessageCheckPassword());
                $('.btn-restPwd').attr('disabled', 'true');
                return false;
            } else {
                $('.errorpwd').html('');
                $('.btn-restPwd').removeAttr('disabled', 'false');
            }
        }
    })

    $('.inputPwdRepeat').on('keyup', function() {
        let pwd = $('.inputPwd').val();
        let pwdRepeat = $('.inputPwdRepeat').val();

        if (pwd.length < 6) {
            $('.errorpwd').html(getMessageCheckPasswordLength());
            $('.btn-restPwd').attr('disabled', 'true');
            return false;
        } else {
            $('.errorpwd').html('');
            $('.btn-restPwd').removeAttr('disabled', 'false');
        }

        if (pwd != "" && pwdRepeat != "") {
            if (pwd !== pwdRepeat) {
                $('.errorpwd').html(getMessageCheckPassword());
                $('.btn-restPwd').attr('disabled', 'true');
                return false;
            } else {
                $('.errorpwd').html('');
                $('.btn-restPwd').removeAttr('disabled', 'false');

            }
        }
    })
}

function getMessageCheckPassword() {

    let message = "Les mots de passe ne correspondent pas";
    let resHtml = '<div class="alert alert-danger error-check">' + message + '</div>';

    return resHtml;
}

function getMessageCheckPasswordLength() {

    let message = "Votre mot de passe doit être de 6 caractères au minimum";
    let resHtml = '<div class="alert alert-danger error-check">' + message + '</div>';

    return resHtml;
}