<!-- Main plugin script — handles site-wide UI interactions -->
<script type="text/javascript" src="/assets/js/plugin.js"></script>

<!-- Minified JS bundle removed to avoid conflicts with custom.js -->

<!-- Utility helpers — shared JS utility functions -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/utils.js"></script>

<!-- intl-tel-input library — phone flag + country code selector -->
<script src="/assets/js/intlTelInput.js"></script>

<!-- Custom JS — site-specific interactions -->
<script src="/assets/js/custom.js"></script>

<!-- ⚠️ NOTE: Local swiper.js is kept here alongside CDN swiper-bundle below.
     Consider removing one to avoid loading Swiper twice. -->
<script src="/assets/js/swiper.js"></script>



<!-- AOS (Animate On Scroll) JS — triggers animations on scroll -->
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        AOS.init({
            duration: 800,
            once: true
        });
    });
</script>

<!-- Swiper JS (v12) from CDN — powers carousels and sliders -->
<script src="https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.js"></script>

<!-- Font Awesome Kit — loads icon library via personal kit ID -->
<script src="https://kit.fontawesome.com/1881249e5f.js" crossorigin="anonymous"></script>

<!-- Bootstrap 5.3.3 bundle JS — includes Popper.js for dropdowns/tooltips -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-YvpcrYf0tY3lHB60NNkmxc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
    crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
    integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r"
    crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js"
    integrity="sha384-G/EV+4j2dNv+tEPo3++6LCgdCROaejBqfUeNjuKAiuXbjrxilcCdDz6ZAVfHWe1Y"
    crossorigin="anonymous"></script>

<!-- bootstrap.min.js removed — bootstrap.bundle.min.js above already includes Popper -->



<script>
    // Initialize phone field: #phone
    var input = document.querySelector("#phone");

    if (input) {
        var iti = window.intlTelInput(input, {
            utilsScript: "/assets/js/util.js",    // Utility script for formatting
            initialCountry: "auto",                // Auto-detect country via IP
            geoIpLookup: function (success, failure) {
                $.get("https://ipinfo.io/", function () { }, "jsonp").always(function (resp) {
                    var countryCode = (resp && resp.country) ? resp.country : "us"; // Default: US
                    success(countryCode);
                });
            },
        });
    }

    // Initialize phone field: #phone2
    var input2 = document.querySelector("#phone2");

    if (input2) {
        var iti2 = window.intlTelInput(input2, {
            utilsScript: "/assets/js/util.js",
            initialCountry: "auto",
            geoIpLookup: function (success, failure) {
                $.get("https://ipinfo.io/", function () { }, "jsonp").always(function (resp) {
                    var countryCode = (resp && resp.country) ? resp.country : "us";
                    success(countryCode);
                });
            },
        });
    }

    // Initialize phone field: #phoneone
    var input3 = document.querySelector("#phoneone");

    if (input3) {
        var iti3 = window.intlTelInput(input3, {
            utilsScript: "/assets/js/util.js",
            initialCountry: "auto",
            geoIpLookup: function (success, failure) {
                $.get("https://ipinfo.io/", function () { }, "jsonp").always(function (resp) {
                    var countryCode = (resp && resp.country) ? resp.country : "us";
                    success(countryCode);
                });
            },
        });
    }
</script>


<script>
    $('.chat, .chatt').click(function () {
        if (window.$zopim && window.$zopim.livechat && window.$zopim.livechat.window) {
            window.$zopim.livechat.window.toggle();
        } else if (window.zE) {
            zE('messenger', 'open');
        } else {
            console.log("Chat not loaded yet.");
        }
    });
</script>


<!-- Forms validation library — validates input fields before submission -->
<script src="/assets/js/form_validator.min.js"></script>

<!-- Main Requests Helper — handles AJAX form submissions -->
<script src="/assets/js/core/ajaxHelper.js"></script>

<!-- General Functions — reusable site-wide utility functions -->
<script src="/assets/js/core/generalHelper.js"></script>

<!-- Sweet Alert — styled popup alerts and confirmation dialogs -->
<link rel="stylesheet" type="text/css" href="/assets/js/alert/sweetalert.css">
<script src="/assets/js/alert/sweetalert.min.js"></script>



<!-- Initializing Script — runs form validation and other init tasks -->
<script>
    // Activate jQuery form validation globally
    $.validate({});

    // Captcha Key Initializing (disabled — reCaptcha not active)
    // var captchaKey = "CAPTCHA_KEY"
</script>

<!-- Lead Management Of Form — handles lead capture and routing -->
<script src="/assets/js/core/leadManagement.js"></script>



<!-- Moment.js — date/time parsing and formatting library -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment.min.js"
    integrity="sha512-qTXRIMyZIFb8iQcfjXWCO8+M5Tbc38Qi5WzdPOYZHIlZpzBHG3L3by84BBBOiRGiEb7KKtAOAs5qYdUiZiQNNQ=="
    crossorigin="anonymous" referrerpolicy="no-referrer"></script>

<!-- jQuery Validate plugin — additional form validation rules -->
<script src="/assets/js/jquery.validate.js"></script>

<!-- Form submit handler — processes and submits form data via AJAX -->
<script src="/assets/js/form-submit.js"></script>



<!-- Redundant chat handler removed -->


<script>
    setTimeout(function () {
        var script = document.createElement('script');
        script.id = "ze-snippet";
        script.src = "https://static.zdassets.com/ekr/snippet.js?key=2152a1f9-69c1-47f7-8bd1-ead0e3c665d9"; /* Zendesk Widget Key */

        // Ensure the rest of the code runs only after the script has loaded
        script.onload = function () {

            // Lazy load images: swap data-src to src
            var imgs = $('.lazy');
            imgs.each(function (k, v) {
                $(v).attr('src', $(v).attr('data-src'));
            });

            // Resolve deferred href attributes
            $('[d-href]').each(function () {
                $(this).attr('href', $(this).attr('d-href'));
            });

            // Resolve deferred script src attributes
            $('script[r-src]').each(function (k, v) {
                $(v).attr('src', $(this).attr('r-src'));
            });

            // After 1 second, show chat window if there are unread messages
            setTimeout(function () {
                zE(function () {
                    $zopim(function () {
                        $zopim.livechat.setOnUnreadMsgs(unread);

                        function unread(number) {
                            if (number >= 1) {
                                $zopim.livechat.window.show();
                            }
                        }
                    });
                });
            }, 1000);
        };

        document.getElementsByTagName('head')[0].appendChild(script);
    }, 6000); /* Delay: 6 seconds after page load */
</script>



<!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-M3SDXKVC" height="0" width="0"
        style="display:none;visibility:hidden"></iframe></noscript>