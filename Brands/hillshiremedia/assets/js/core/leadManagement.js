// function onLoadCaptcha() {

//     $('.g-recaptcha').each(function (index, el) {
//         var widgetId = grecaptcha.render(el, {
//             'sitekey': jQuery(el).attr('data-sitekey')
//             , 'theme': jQuery(el).attr('data-theme')
//             , 'size': jQuery(el).attr('data-size')
//             , 'tabindex': jQuery(el).attr('data-tabindex')
//             , 'callback': jQuery(el).attr('data-callback')
//             , 'expired-callback': jQuery(el).attr('data-expired-callback')
//             , 'error-callback': jQuery(el).attr('data-error-callback')
//         });
//         $(this).attr('captcha-index', widgetId);
//     });
// }


// var input = document.querySelector(".phone");

// var iti = window.intlTelInput(input, {
//    utilsScript: "js/utils.js",
// });


function createTrustPilotInvite(recipientEmail, recipientName, referenceId, source) {
    try {
        const trustpilot_invitation = {
            recipientEmail: recipientEmail,
            recipientName: recipientName,
            referenceId: `gbw-${referenceId}`,
            source: source,
        };

        console.log(trustpilot_invitation)
        tp('createInvitation', trustpilot_invitation);
    } catch (e) {
        console.log(e.errors())
    }
}

$(function () {

        $(document).on("submit", ".leadForm", function (event) {
                event.preventDefault();
                // var intlNumber = iti.getNumber();

                // console.log(intlNumber.replace('+', ''))
                // $(this).find('input[name="phone"]').val(intlNumber.replace('+', ''));


                $(this).find('#formResult').removeClass("alert alert-success alert-danger").html('');
                $(this).find('#signupBtn').hide();
                $(this).find('#formResult').html('<img src="/order/img/loader.gif" alt="Loading, Please Wait..." />');
                var formType = $(this).parents('[data-form-type]').attr('data-form-type');
                $(this).find("#formType").val(formType);
                $(this).find("#referer").val(document.URL);
                var formData = new FormData(this);

                // formData.append('captcha', captchaResponse);
                var currentForm = $(this);
                _ajax.postFormData("../crm_inc/core/leadManagement", formData, async function (response) {


                    var param = location.search.substring(1);
                    if (param == 'zain=khan') {
                        var output = {...JSON.parse(response.data)}
                        var name = $('input[name="name"]').val()
                        var email = $('input[name="email"]').val()

                        console.log(output, output.data.leadId)

                        var orderId = output.data.leadId
                        createTrustPilotInvite(email, name, orderId, 'InvitationScript')
                        return false;
                    }





                    currentForm.find('#signupBtn').show();
                    if (response.status) {
                        currentForm.find('#formResult').addClass('alert alert-success').html("Congratulations! You've Signed up, redirecting please wait.....");
                        currentForm.find('input:not([type="hidden"]),textarea,select').val('');
                        generalHelper.redirectToNextPage(formType, currentForm.find("#package_sku").val());
                    } else {
                        currentForm.find('#formResult').hide();
                        generalHelper.errorHandler(response.messages);
                    }
                });

            }
        );

        $(document).on("submit", ".leadForm01", function (event) {
                event.preventDefault();
                var intlNumber = iti.getNumber();

                // console.log(intlNumber.replace('+', ''))
                $(this).find('input[name="phone"]').val(intlNumber.replace('+', ''));


                $(this).find('#formResult').removeClass("alert alert-success alert-danger").html('');
                $(this).find('#signupBtn').hide();
                $(this).find('#formResult').html('<img src="/order/img/loader.gif" alt="Loading, Please Wait..." />');
                var formType = $(this).parents('[data-form-type]').attr('data-form-type');
                $(this).find("#formType").val(formType);
                $(this).find("#referer").val(document.URL);
                var formData = new FormData(this);

                // formData.append('captcha', captchaResponse);
                var currentForm = $(this);
                _ajax.postFormData("../crm_inc/core/leadManagement", formData, function (response) {
                    currentForm.find('#signupBtn').show();
                    if (response.status) {
                        currentForm.find('#formResult').addClass('alert alert-success').html("Congratulations! You've Signed up, redirecting please wait.....");
                        currentForm.find('input:not([type="hidden"]),textarea,select').val('');
                        generalHelper.redirectToNextPage(formType, currentForm.find("#package_sku").val());
                    } else {
                        currentForm.find('#formResult').hide();
                        generalHelper.errorHandler(response.messages);
                    }
                });

            }
        );
        $(document).on("submit", ".leadForm02", function (event) {
                event.preventDefault();
                var intlNumber2 = iti2.getNumber();

                $('#phone2').val(intlNumber2.replace('+', ''));


                $(this).find('#formResult').removeClass("alert alert-success alert-danger").html('');
                $(this).find('#signupBtn').hide();
                $(this).find('#formResult').html('<img src="/order/img/loader.gif" alt="Loading, Please Wait..." />');
                var formType = $(this).parents('[data-form-type]').attr('data-form-type');
                $(this).find("#formType").val(formType);
                $(this).find("#referer").val(document.URL);
                var formData = new FormData(this);

                // formData.append('captcha', captchaResponse);
                var currentForm = $(this);
                _ajax.postFormData("../crm_inc/core/leadManagement", formData, function (response) {
                    currentForm.find('#signupBtn').show();
                    if (response.status) {
                        currentForm.find('#formResult').addClass('alert alert-success').html("Congratulations! You've Signed up, redirecting please wait.....");
                        currentForm.find('input:not([type="hidden"]),textarea,select').val('');
                        generalHelper.redirectToNextPage(formType, currentForm.find("#package_sku").val());
                    } else {
                        currentForm.find('#formResult').hide();
                        generalHelper.errorHandler(response.messages);
                    }
                });

            }
        );
        $(document).on("submit", ".leadForm03", function (event) {
                event.preventDefault();
                var intlNumber3 = iti3.getNumber();

                $('#phone3').val(intlNumber3.replace('+', ''));


                $(this).find('#formResult').removeClass("alert alert-success alert-danger").html('');
                $(this).find('#signupBtn').hide();
                $(this).find('#formResult').html('<img src="/order/img/loader.gif" alt="Loading, Please Wait..." />');
                var formType = $(this).parents('[data-form-type]').attr('data-form-type');
                $(this).find("#formType").val(formType);
                $(this).find("#referer").val(document.URL);
                var formData = new FormData(this);

                // formData.append('captcha', captchaResponse);
                var currentForm = $(this);
                _ajax.postFormData("../crm_inc/core/leadManagement", formData, function (response) {
                    currentForm.find('#signupBtn').show();
                    if (response.status) {
                        currentForm.find('#formResult').addClass('alert alert-success').html("Congratulations! You've Signed up, redirecting please wait.....");
                        currentForm.find('input:not([type="hidden"]),textarea,select').val('');
                        generalHelper.redirectToNextPage(formType, currentForm.find("#package_sku").val());
                    } else {
                        currentForm.find('#formResult').hide();
                        generalHelper.errorHandler(response.messages);
                    }
                });

            }
        );

    }
);