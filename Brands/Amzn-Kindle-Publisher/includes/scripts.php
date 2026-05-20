<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/js/bootstrap.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.umd.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="/assets/js/jquery.validate.min.js"></script>
<script src="/assets/js/form-submit.js"></script>
<script src="/assets/js/custom.js"></script>
<script src="https://unpkg.com/aos@next/dist/aos.js"></script>
<script>
    AOS.init();
    document.body.removeAttribute('data-aos-easing');
    document.body.removeAttribute('data-aos-duration');
    document.body.removeAttribute('data-aos-delay');
</script>
<script>
    Fancybox.bind('[data-fancybox="gallery"]', {
        //
    });
</script>
<script>
    $('.chat, .chatt').click(function () {
        $zopim.livechat.window.show();
    });
</script>

<script>
    setTimeout(function () {
        var script = document.createElement('script');
        script.id = "ze-snippet";
        script.src = "https://static.zdassets.com/ekr/snippet.js?key=2152a1f9-69c1-47f7-8bd1-ead0e3c665d9";

        // Ensure the rest of the code runs only after the script has loaded
        script.onload = function () {
            var imgs = $('.lazy');
            imgs.each(function (k, v) {
                $(v).attr('src', $(v).attr('data-src'));
            });

            $('[d-href]').each(function () {
                $(this).attr('href', $(this).attr('d-href'));
            });

            $('script[r-src]').each(function (k, v) {
                $(v).attr('src', $(this).attr('r-src'));
            });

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
    }, 6000);
</script>