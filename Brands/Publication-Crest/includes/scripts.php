<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.umd.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="/assets/js/jquery.validate.min.js"></script>
<script src="/assets/js/form-submit.js"></script>
<script src="/assets/js/custom.js?v=21"></script>

<script>
    Fancybox.bind('[data-fancybox="gallery"]', { });
</script>

<!-- Disabled LiveChat Code -->
<!--
<script>
    window.__lc = window.__lc || {};
    window.__lc.license = 19154686;
    window.__lc.integration_name = "manual_onboarding";
    window.__lc.product_name = "livechat";

    (function(n, t, c) {
        function i(n) {
            return e._h ? e._h.apply(null, n) : e._q.push(n)
        }
        var e = {
            _q: [],
            _h: null,
            _v: "2.0",
            on: function() { i(["on", c.call(arguments)]) },
            once: function() { i(["once", c.call(arguments)]) },
            off: function() { i(["off", c.call(arguments)]) },
            get: function() {
                if (!e._h) throw new Error("[LiveChatWidget] You can't use getters before load.");
                return i(["get", c.call(arguments)])
            },
            call: function() { i(["call", c.call(arguments)]) },
            init: function() {
                var n = t.createElement("script");
                n.async = !0;
                n.type = "text/javascript";
                n.src = "https://cdn.livechatinc.com/tracking.js";
                t.head.appendChild(n);
            }
        };
        !n.__lc.asyncInit && e.init();
        n.LiveChatWidget = n.LiveChatWidget || e;
    }(window, document, [].slice));
</script>
-->
