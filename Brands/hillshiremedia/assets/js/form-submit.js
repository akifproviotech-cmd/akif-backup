$(document).ready(function () {
    jQuery.validator.addMethod("lettersonly", function (e, t) {
        return this.optional(t) || /^[a-zA-Z\s]+$/i.test(e)
    }, "Invalid Value")
});

$(document).ready(function () {

    $(".leadform").each(
        function () {
            $(this).validate({
                rules: {
                    // menuscript: {
                    //     required: !0,
                    // },
                    name: {
                        required: !0,
                        lettersonly: !0
                    },
                    lastname: {
                        required: !0,
                        lettersonly: !0
                    },
                    email: {
                        email: !0,
                        required: !0
                    },
                    job: {
                        required: !0,
                    },
                    phone: {
                        required: !0
                    },
                    street: {
                        required: !0
                    }
                },
                submitHandler: function (e) {
                    var t = {},
                        n = $(e).find("[data-name]");
                    if (0 != n.length) {
                        for (var i = 0; i < n.length; i++) {
                            t[$(n[i]).attr("data-name")] = $(n[i]).val();
                        }
                    }
                    console.log(e);
                    $(e).find(".loader").show();
                    var a = $(e).find('[name="name"]').val(),
                        msc = $(e).find('[name="menuscript"]').val(),
                        ln = $(e).find('[name="lastname"]').val(),
                        o = $(e).find('[name="email"]').val(),
                        jo = $(e).find('[name="job"]').val(),
                        l = $(e).find('[name="phone"]').val(),
                        r = $(e).find('[name="street"]').val(),
                        s = $(e).find('[name="url"]').val(),
                        c = $(e).find('[name="domain"]').val(),
                        u = $(e).find('[name="subject"]').val();
                    so = $(e).find('[name="source"]').val();
                    console.log(t);
                     window.location = "/thank-you/";
                    $.ajax({
                        type: "POST",
                        url: "/lead.php",
                        dataType: "json",
                        data: {
                            // menuscript: msc,
                            name: a,
                            lastname: ln,
                            email: o,
                            job: jo,
                            phone: l,
                            street: r,
                            url: s,
                            domain: c,
                            subject: u,
                            source: so,
                            optional: t
                        },
                        success: function (t) {
                            console.log(t),
                                t.response ? ($(e).trigger("reset"),
                                    $(e).find([type = "submit"]).hide(),
                                    $(e).find(".success").html("<p>Thank you for filling out your information!</p>"),
                                    $(e).find(".success").show()) : $(e).find(".error").html("Error Occurred"),
                                $(e).find(".loader").hide();
                            window.location = "/thank-you/";
                        },
                        error: function (t, n, i) {
                            console.log(t),
                                $(e).find(".error").html("Error Occurred " + i),
                                $(e).find(".loader").hide()
                        }
                    })
                }
            })
        });
})