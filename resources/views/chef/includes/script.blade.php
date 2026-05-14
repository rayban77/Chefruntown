
    <script src="{{ $chef_source }}/assets/sass/vendours/boostrap/js/bootstrap.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/chart.js@2.9.3/dist/Chart.min.js"></script>

    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>

    <!--Bootstrap core JavaScript-->
    <script src="{{ $web_source }}/vendor/jquery/jquery.min.js"></script>
    <script src="{{ $web_source }}/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <script src="{{ $chef_source }}/assets/js/ripple.js"></script>

    <script src="{{ $chef_source }}/assets/js/script.js"></script>

    <script src="{{ $chef_source }}/assets/js/custom.js"></script>

    {{-- Autocomplete --}}
    <script src="{{my_asset('plugins/autocomplete')}}/jquery.toast.min.js"></script>


    <!-- Tost-->
    <script src="{{my_asset('plugins/toast')}}/jquery.toast.min.js"></script>

    <script>
        ClassicEditor
            .create( document.querySelector( '#editor' ) )
            .catch( error => {
                console.error( error );
        } );
    </script>
    <script>
        ! function(p) {
            "use strict";
            var notifier;

            function t() {}
            t.prototype.send = function(t, i, o, e, n, a, s, r) {
                    var c = {
                        heading: t,
                        text: i,
                        position: o,
                        loaderBg: e,
                        icon: n,
                        hideAfter: a = a || 3e3,
                        stack: s = s || 1
                    };
                    r && (c.showHideTransition = r),
                        // console.log(c),
                        p.toast().reset("all"),
                        p.toast(c)
                },
                p.NotificationApp = new t,
                p.NotificationApp.Constructor = t
        }(window.jQuery),
        function(i) {
            notifier = i;
            "use strict";
        }(window.jQuery);

        function successMsg(title, msg) {
            notifier.NotificationApp.send(title, msg, "top-right", "#5ba035", "success")
        }

        function errorMsg(title, msg) {
            notifier.NotificationApp.send(title, msg, "top-right", "#bf441d", "error")
        }
    </script>
    <script>
        function OpenPageTab(url){
            window.location.href = url;
        }
    </script>
