<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Ally Virtual Assistant | Your Remote Business Partner')</title>
    @php
    $hideSeoRoutes = request()->is(
    'dashboard',
    'admin/*',
    'user/*/edit',
    'user/taskhistory/*',
    'password/reset',
    'password/*'
    );
    @endphp

    @if(!$hideSeoRoutes)


    <meta name="description"
        content="@yield('meta_description', 'Ally VA is your dedicated virtual assistant, streamlining administrative tasks to boost productivity and improve business efficiency.')">

    <meta name="keywords"
        content="@yield('meta_keywords', 'Virtual Assistant services, Executive VA, professional admin support, business productivity, outsource tasks')">


    <link rel="canonical" href="@yield('canonical', url()->current())">

    {{-- Open Graph --}}
    <meta property="og:url" content="@yield('og_url', url()->current())">
    <meta property="og:title" content="@yield('og_title', config('app.name'))">
    <meta property="og:description" content="@yield('og_description', 'Default description')">
    <meta property="og:image" content="@yield('og_image', asset('default-og.png'))">
    <meta property="og:type" content="@yield('og_type', 'website')">

    {{-- Twitter --}}
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('og_title', config('app.name'))">
    <meta name="twitter:description" content="@yield('og_description', 'Default description')">
    <meta name="twitter:image" content="@yield('og_image', asset('default-og.png'))">
    <!-- <title>Ally Virtual Assistant | Your Remote Business Partner</title> -->
    <!-- <link rel="icon" type="image/png" href="images/ally-va-favicon.png" /> -->

    {{-- Schema --}}
    @yield('schema')
    @endif


    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet" />
    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap"
        rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.5.0/fonts/remixicon.css" rel="stylesheet" />

    <!-- Your CSS -->
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
    <!-- <link rel="icon" type="image/png" href="images/ally-va-favicon.png" /> -->
    <link rel="icon" type="image/png" href="{{ asset('images/ally-va-favicon.png') }}">
    <!-- Bootstrap & Swiper (optional) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css" />
    <link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
    @stack('styles')

    <script>
        let inactivityTime = 0;
        const maxInactivityMinutes = 20;

        function resetTimer() {
            inactivityTime = 0;
        }

        // Reset on any user activity
        window.onload = resetTimer;
        document.onmousemove = resetTimer;
        document.onkeypress = resetTimer;
        document.onscroll = resetTimer;
        document.onclick = resetTimer;

        // Count idle time every minute
        setInterval(() => {
            inactivityTime++;
            if (inactivityTime >= maxInactivityMinutes) {
                console.log("Auto logout due to inactivity");
                const logoutForm = document.getElementById('logout-form');
                if (logoutForm) logoutForm.submit();
            }
        }, 60000); // every minute
    </script>


    @if(!$hideSeoRoutes)

    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-JB7QMCDMDR"></script>
    <script>
        window.dataLayer = window.dataLayer || [];

        function gtag() {
            dataLayer.push(arguments);
        }
        gtag("js", new Date());

        gtag("config", "G-JB7QMCDMDR");
    </script>
    <!--End of  Google tag-->

    <!--Start of  Microsoft Clarity-->
    <script type="text/javascript">
        (function(c, l, a, r, i, t, y) {
            c[a] =
                c[a] ||
                function() {
                    (c[a].q = c[a].q || []).push(arguments);
                };
            t = l.createElement(r);
            t.async = 1;
            t.src = "https://www.clarity.ms/tag/" + i;
            y = l.getElementsByTagName(r)[0];
            y.parentNode.insertBefore(t, y);
        })(window, document, "clarity", "script", "ux829rzmaq");
    </script>
    <!--End of  Microsoft Clarity-->

    <!--Start of Tawk.to Script-->
    <script type="text/javascript">
        var Tawk_API = Tawk_API || {},
            Tawk_LoadStart = new Date();
        (function() {
            var s1 = document.createElement("script"),
                s0 = document.getElementsByTagName("script")[0];
            s1.async = true;
            s1.src = "https://embed.tawk.to/695d0bc31b9b1e197b60fefd/1je9nbtr1";
            s1.charset = "UTF-8";
            s1.setAttribute("crossorigin", "*");
            s0.parentNode.insertBefore(s1, s0);
        })();
    </script>
    <!--End of Tawk.to Script-->

    <!--Start of  Agile CRM-->
    <script id="_agile_min_js" async type="text/javascript"
        src="https://callarup.agilecrm.com/stats/min/agile-min.js"> </script>
    <script type="text/javascript">
        var Agile_API = Agile_API || {};
        Agile_API.on_after_load = function() {
            _agile.set_account('q7vjc8ot4legj09a43un6m2fhi', 'callarup', false);
            _agile.track_page_view();
            _agile_execute_web_rules();
        };
    </script>
    <!--End of  Agile CRM-->
    @endif


</head>

<body>
    <div id="top-banner">
        <!-- Include header -->
        @include('layouts.header')

        <main>
            @yield('content')
        </main>
        @php
        use App\Models\Blog;
        @endphp
        @if(
        request()->is('/') ||
        request()->is('about') ||
        request()->is('services') ||
        request()->is('pricing') ||
        request()->is('insights') ||
        request()->is('contact') ||
        request()->is('website-development') ||
        request()->is('administrative-support') ||
        request()->is('operations-oversight') ||
        request()->is('ecommerce-services') ||
        request()->is('crm-bookkeeping') ||
        request()->is('social-media-management') ||
        request()->is('essential-seo') ||
        request()->is('graphic-design') ||
        request()->is('it-solutions') ||
        request()->is('privacy') ||
        request()->is('login') ||
        request()->is('register') ||
        request()->is('inquerySave') ||
        request()->is('blogs/*') ||
        request()->is('password/reset') ||
        request()->is('password/reset/*') ||
        (
        request()->segment(1) &&
        Blog::where('slug', request()->segment(1))->exists()
        )
        )
        @include('layouts.footer')
        @endif

    </div>

    <a href="https://wa.me/+919163329207?text=Hello%20Arup!%20I%20am%20interested%20in%20your%20services"
        class="whatsapp-float" target="_blank" aria-label="Chat on WhatsApp">
        <i class="ri-whatsapp-line"></i>
    </a>
    @stack('script')
    <!-- Bootstrap & Swiper JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/swiper/swiper-bundle.min.js"></script>
    <!-- Your JS -->
    <script src="{{ asset('js/main.js') }}?v={{ time() }}" defer></script>
    <script src="{{ asset('js/script.js') }}?v={{ time() }}" defer></script>
    {{--
    <script src="https://www.google.com/recaptcha/api.js" async defer></script> --}}
    <!-- <script>
        document.addEventListener("DOMContentLoaded", function () {
            @if ($errors->any())
                var authModal = new bootstrap.Modal(document.getElementById('authModal'));
                authModal.show();
            @endif
        });
    </script> -->

    <!-- <script>
        document.addEventListener("DOMContentLoaded", function () {
             @if ($errors->any() && !Request::is('dashboard') && !Request::is('admin/users/*/dashboard'))
                var authModal = new bootstrap.Modal(document.getElementById('authModal'));
                authModal.show();
            @endif
        });
    </script> -->
    <!-- <script>
        document.addEventListener("DOMContentLoaded", function () {
            @if (
                    $errors->any()
                    && !Request::is('dashboard')
                    && !Request::is('admin/users/*/dashboard')
                    && !Request::is('password/reset')
                    && !Request::is('password/reset/*')
                )
                     var authModal = new bootstrap.Modal(document.getElementById('authModal'));
                authModal.show();
            @endif
                };
    </script>
 -->
    <script>
        document.addEventListener("DOMContentLoaded", function() {

            @if(
                $errors -> any() &&
                Auth::guest() &&
                !Request::is('password/reset') &&
                !Request::is('password/reset/*') &&
                !Request::is('dashboard') &&
                !Request::is('dashboard/*')
            )
            let authModal = new bootstrap.Modal(document.getElementById('authModal'));
            authModal.show();
            @endif

        });
    </script>


    <!-- <script>
document.addEventListener("DOMContentLoaded", function () {

    @if (
        $errors->any() &&
        !Request::is('dashboard') &&
        !Request::is('dashboard/*') &&
        !Request::is('admin/users/*/dashboard') &&
        !Request::is('user/*') &&
        !Request::is('password/reset') &&
        !Request::is('password/reset/*')
    )
        var authModal = new bootstrap.Modal(document.getElementById('authModal'));
        authModal.show();
    @endif

});
</script> -->

    <script>
        var swiper = new Swiper(".mySwiper", {
            slidesPerView: 1,
            spaceBetween: 30,
            loop: true,
            autoplay: {
                delay: 3000,
                disableOnInteraction: false,
            },
            navigation: {
                nextEl: ".button-next", // <- FIXED
                prevEl: ".button-prev", // <- FIXED
            },
            breakpoints: {
                0: {
                    slidesPerView: 1
                },
                768: {
                    slidesPerView: 2
                },
                992: {
                    slidesPerView: 3
                },
            },
        });
    </script>
    <script>
        // Toggle Password
        function togglePassword(inputId, el) {
            const input = document.getElementById(inputId);
            const icon = el.querySelector("i");
            if (input.type === "password") {
                input.type = "text";
                icon.classList.remove("ri-eye-off-fill");
                icon.classList.add("ri-eye-fill");
            } else {
                input.type = "password";
                icon.classList.remove("ri-eye-fill");
                icon.classList.add("ri-eye-off-fill");
            }
        }

        // Form Validation
        document
            .getElementById("signupForm")
            .addEventListener("submit", function(e) {


                const pass = document.getElementById("signupPassword").value;
                const confirmPass = document.getElementById("password-confirm").value;
                //   const recaptcha = grecaptcha.getResponse();

                if (pass !== confirmPass) {
                    e.preventDefault();
                    return;
                }
                return true;
            });
    </script>
    <script>
        // Fill color update
        const range = document.getElementById("hoursRange");
        const priceEl = document.getElementById("totalPrice");
        const priceInput = document.getElementById("TotalAmount");

        if (range && priceEl && priceInput) { // check all elements exist
            function updateRangeBackground() {
                const value =
                    ((range.value - range.min) / (range.max - range.min)) * 100;
                range.style.setProperty("--value", value + "%");

                @if(isset($userHour))
                @if(isset($userHour -> hour_price))
                const hourPrice = {
                    {
                        $userHour -> hour_price
                    }
                };
                @else
                const hourPrice = 9;
                @endif
                @else
                const hourPrice = 9; // fallback if not available
                @endif
                // Example price calculation (15 USD/hr)
                const total = range.value * hourPrice;
                priceEl.textContent = "$" + total;
                priceInput.value = total;
            }

            range.addEventListener("input", updateRangeBackground);
            updateRangeBackground();
        }
    </script>
    <!-- <script>
    function renderSignupCaptchas() {
        ['signup-recaptcha-box', 'register-recaptcha-box'].forEach(function (id) {
            var el = document.getElementById(id);
            if (el) grecaptcha.render(el, { sitekey: "{{ config('recaptcha.v2_site_key') }}" });
        });
    }
    </script>
    <script src="https://www.google.com/recaptcha/api.js?render={{ config('recaptcha.site_key') }}&onload=renderSignupCaptchas"></script> -->
    <script>
        function renderCaptchas() {
            ['signup-recaptcha-box', 'register-recaptcha-box', 'contact-recaptcha-box'].forEach(function(id) {
                var el = document.getElementById(id);
                if (el) grecaptcha.render(el, {
                    sitekey: "{{ config('recaptcha.v2_site_key') }}"
                });
            });
        }
    </script>
    <script src="https://www.google.com/recaptcha/api.js?onload=renderCaptchas&render=explicit" async defer></script>
    <script src="https://www.google.com/recaptcha/api.js?render={{ config('recaptcha.site_key') }}"></script>
    <!-- Global Loader -->
    <!-- <div id="globalLoader" style="
    display: none;
    position: fixed;
    inset: 0;
    background: rgba(255,255,255,0.8);
    z-index: 9999;
    align-items: center;
    justify-content: center;
">
        <div class="text-center">
            <img src="{{ asset('images/ally-loader.gif') }}" width="150">
        </div>
    </div>
    <script>
        function showLoader() {
            document.getElementById("globalLoader").style.display = "flex";
        }
    </script> -->


    <!-- YOUR ISSUE:
`beforeunload` + click detection is unreliable because:
1. Buttons trigger on many actions
2. Browser may ignore sendBeacon timing
3. Some Laravel CSRF/session setups reject request
4. `auth()->check()` may not render where expected

========================================================
BEST WORKING VERSION FOR LARAVEL:
Use sessionStorage to detect TAB close vs refresh
======================================================== -->


    @if(auth()->check())
    <script>
        window.addEventListener("pagehide", function() {

            fetch("{{ route('auto.logout') }}", {
                method: "POST",
                headers: {
                    "X-CSRF-TOKEN": document
                        .querySelector('meta[name="csrf-token"]')
                        .getAttribute("content"),
                    "Content-Type": "application/json"
                },
                keepalive: true
            });

        });
    </script>
    @endif
</body>

</html>

{{-- <nav class="navbar navbar-expand-md navbar-light bg-white shadow-sm">
    <div class="container">
        <a class="navbar-brand" href="{{ url('/') }}">
{{ config('app.name', 'Laravel') }}
</a>
<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent"
    aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="{{ __('Toggle navigation') }}">
    <span class="navbar-toggler-icon"></span>
</button>

<div class="collapse navbar-collapse" id="navbarSupportedContent">
    <!-- Left Side Of Navbar -->
    <ul class="navbar-nav me-auto">

    </ul>

    <!-- Right Side Of Navbar -->
    <ul class="navbar-nav ms-auto">
        <!-- Authentication Links -->
        @guest
        @if (Route::has('login'))
        <li class="nav-item">
            <a class="nav-link" href="{{ route('login') }}">{{ __('Login') }}</a>
        </li>
        @endif

        @if (Route::has('register'))
        <li class="nav-item">
            <a class="nav-link" href="{{ route('register') }}">{{ __('Register') }}</a>
        </li>
        @endif
        @else
        <li class="nav-item dropdown">
            <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button"
                data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                {{ Auth::user()->name }}
            </a>

            <div class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                <a class="dropdown-item" href="{{ route('logout') }}" onclick="event.preventDefault();
                                                     document.getElementById('logout-form').submit();">
                    {{ __('Logout') }}
                </a>

                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                    @csrf
                </form>
            </div>
        </li>
        @endguest
    </ul>
</div>
</div>
</nav> --}}