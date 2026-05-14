
<!--Bootstrap core JavaScript-->
<script src="{{ $web_source }}/vendor/jquery/jquery.min.js"></script>
<script src="{{ $web_source }}/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<!--Core plugin JavaScript-->
<script src="{{ $web_source }}/vendor/jquery-easing/jquery.easing.min.js"></script>
<!--Assect scripts for this page-->
<script src="{{ $web_source }}/vendor/OwlCarousel/owl.carousel.js"></script>
{{-- <script src="{{ $web_source }}/js/owlslider.js"></script> --}}
    <script src="{{ $web_source }}/js/custom.js"></script>
	<script src="{{ $web_source }}/js/thumbnail.slider.js"></script>
	<script src="{{ $web_source }}/js/bootstrap-datepicker.js"></script>
	<script src="{{ $web_source }}/js/bootstrap-select.js"></script>
    <script src="{{ $web_source }}/js/ajax.js"></script>


    <script type="text/javascript">
        function myFunction2() {
            var y = document.getElementById("new-password");
            if (y.type === "password") {
                y.type = "text";
            } else {
                y.type = "password";
            }
        }
    </script>

    <script type="text/javascript">
        function myFunction3() {
            var y = document.getElementById("new-password-confirm");
            if (y.type === "password") {
                y.type = "text";
            } else {
                y.type = "password";
            }
        }
    </script>
    <script type="text/javascript">
        function myFunction4() {
            var y = document.getElementById("current-password");
            if (y.type === "password") {
                y.type = "text";
            } else {
                y.type = "password";
            }
        }
    </script>

    <!-- Tost-->
    <script src="{{asset('plugins/toast')}}/jquery.toast.min.js"></script>

<!-- toastr init js-->
{{-- <script src="{{url('admin')}}/assets/js/pages/toastr.init.js"></script> --}}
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


        (function (){
            // Create a Stripe client.
            var stripe = Stripe('pk_test_51HgCjYGxjJAhKGdg372HkEts4qCKCTaDlE04Y9oBJTUy5i116n5FXa2NKdZu4a9unJ7cm1Oj2MMcDyt5nzc8fKWh00wMrgHljz');

            // Create an instance of Elements.
            var elements = stripe.elements();

            // Custom styling can be passed to options when creating an Element.
            // (Note that this demo uses a wider set of styles than the guide below.)
            var style = {
            base: {
                color: '#32325d',
                fontFamily: '"Roboto", Helvetica Neue", Helvetica, sans-serif',
                fontSmoothing: 'antialiased',
                fontSize: '15px',
                '::placeholder': {
                color: '#aab7c4'
                }
            },
            invalid: {
                color: '#fa755a',
                iconColor: '#fa755a'
            }
            };

            // Create an instance of the card Element.
            var card = elements.create('card', {
                style: style,
                hidePostalCode: true
            });

            // Add an instance of the card Element into the `card-element` <div>.
            card.mount('#stripe_card-element');
            // Handle real-time validation errors from the card Element.
            card.on('change', function(event) {
            var displayError = document.getElementById('stripe_card-errors');
            if (event.error) {
                displayError.textContent = event.error.message;
            } else {
                displayError.textContent = '';
            }
            });

            // Handle form submission.
            var form = document.getElementById('stripe_payment-form');
            form.addEventListener('submit', function(event) {
            event.preventDefault();

                stripe.createToken(card).then(function(result) {
                    if (result.error) {
                    // Inform the user if there was an error.
                    var errorElement = document.getElementById('stripe_card-errors');
                    errorElement.textContent = result.error.message;
                    } else {
                        // Send the token to your server.
                        stripeTokenHandler(result.token);
                    }
                });
            });

            // Submit the form with the token ID.
            function stripeTokenHandler(token) {
            // Insert the token ID into the form so it gets submitted to the server
                var form = document.getElementById('stripe_payment-form');
                var hiddenInput = document.createElement('input');
                hiddenInput.setAttribute('type', 'hidden');
                hiddenInput.setAttribute('name', 'stripeToken');
                hiddenInput.setAttribute('value', token.id);
                form.appendChild(hiddenInput);

                // Submit the form
                form.submit();
            }
        })();



    </script>

@yield('script')


