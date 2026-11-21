<!DOCTYPE html>
<html class="no-js" lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">

    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta property="og:image" content="/assets_frontend/images/logo-mixy.webp?v<?= time() ?>">

    @yield('SEO')


    <!-- Favicon -->
    <link rel="icon" sizes="180x180" href="{{ asset('/assets_frontend/images/x-favicon.png') }}?v={{ time() }}">
    <!-- Fancybox CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui@6.1/dist/fancybox/fancybox.css">
    <!-- Choices.js CSS -->
    {{-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/choices.js/public/assets/styles/choices.min.css"> --}}
    <!-- Bootstrap CSS -->
    {{-- <link rel="stylesheet"
        href="{{ asset('assets/css/bootstrap.min.css') }}?v={{ filemtime(public_path('assets/css/bootstrap.min.css')) }}">
    <!-- Jarallax CSS -->
    <link rel="stylesheet"
        href="{{ asset('assets/css/jarallax.min.css') }}?v={{ filemtime(public_path('assets/css/jarallax.min.css')) }}">
    <!-- Nice Select CSS -->
    <link rel="stylesheet"
        href="{{ asset('assets/css/nice-select.css') }}?v={{ filemtime(public_path('assets/css/nice-select.css')) }}">
    <!-- Splide CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@splidejs/splide@4.1.4/dist/css/splide.min.css"> --}}
    <!-- Main Template CSS -->
    {{-- <link rel="stylesheet"
        href="{{ asset('assets/css/style.css') }}?v={{ filemtime(public_path('assets/css/style.css')) }}">
    <!-- Main Shop CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/shop.css') }}?v={{ time() }}">
    <!-- Main Template CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/custom.css') }}?v={{ time() }}">
    <!-- Main Template CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/catalog.css') }}?v={{ time() }}">

    <link rel="stylesheet" href="{{ asset('assets/css/machines.css') }}?v={{ time() }}">

    <link rel="stylesheet" href="{{ asset('assets/css/checkout.css') }}?v={{ time() }}"> --}}

    <link rel="stylesheet" href="https://unpkg.com/slim-select@4.6.2/dist/slimselect.css">

    <script src="https://unpkg.com/slim-select@4.6.2/dist/slimselect.js"></script>


    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css">

    <!-- Fancybox JS -->
    <script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui@6.1/dist/fancybox/fancybox.umd.js" defer></script>

    <script src="https://cdn.jsdelivr.net/npm/@splidejs/splide@4.1.4/dist/js/splide.min.js" defer></script>
    <link href="https://cdn.jsdelivr.net/npm/@splidejs/splide@4.1.4/dist/css/splide.min.css" rel="stylesheet">


    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Outfit:wght@400;500;600&display=swap"
        rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('assets_frontend/css/ars-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('assets_frontend/css/arshan-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('assets_frontend/css/elements.css') }}">
    <link rel="stylesheet" href="{{ asset('assets_frontend/css/pages.css') }}">
    <link rel="stylesheet" href="{{ asset('assets_frontend/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets_frontend/css/shop.css') }}">
    <link rel="stylesheet" href="{{ asset('/assets_frontend/css/electronics-shop.css') }}">
    <link rel="stylesheet" href="{{ asset('assets_frontend/css/motion.css') }}">
        <link rel="stylesheet" href="{{ asset('assets_frontend/css/ulitilies.css') }}">



    <!-- jQuery -->
    {{-- <script src="{{ asset('assets/js/jquery-3.7.1.min.js') }}?v={{ time() }}"></script> --}}

</head>

<body class="ars-es-page ars-es-home" data-ar-section="home">

    <!-- component: electronics/topbar -->
    <div class="ars-es-topbar">
      <div class="ars-container ars-es-topbar__inner">
        <ul class="ars-es-topbar__msgs" data-ar-rotator>
          <li>
            <span class="ars-es-ico ars-es-ico--shipping" aria-hidden="true"></span>
            Free shipping on orders over $99
          </li>
          <li>
            <span class="ars-es-ico ars-es-ico--return" aria-hidden="true"></span>
            30-day easy returns
          </li>
          <li>
            <span class="ars-es-ico ars-es-ico--shield" aria-hidden="true"></span>
            2-year Arshan warranty
          </li>
        </ul>
        <ul class="ars-es-topbar__links">
          <li><a href="my-account.html#ars-panel-orders">Track Order</a></li>
          <li><a href="contact.html#ars-faq">Help Center</a></li>
          <li><a href="contact.html#ars-location">Store Locator</a></li>
          <li><span class="ars-es-topbar__cur">USD $</span></li>
        </ul>
      </div>
    </div>

    @include('layouts.partials.frontend.header')

    <main class="ars-main">
        {{ $slot }}
    </main>

    @include('layouts.partials.frontend.footer')

    <!-- Cookies Modal -->
    {{-- <div class="cookies__modal shadow">

        <img class="cookies" src="{{ asset('assets/images/cookie.webp') }}" alt="Бисквитки">

        <div>
            <p>
                <strong>ЮКОН ООД</strong> използва бисквитки за по-добро и
                персонализирано потребителско изживяване.
            </p>

            <div class="d-flex gap-4 justify-content-center mt-30">
                <button id="acceptBtn" type="button">
                    Добре, разбрах
                </button>
            </div>
        </div>

    </div> --}}



    {{-- <!-- Bootstrap Datepicker -->
    <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}?v={{ time() }}"></script>


    <!-- Choices.js -->
    <script src="https://cdn.jsdelivr.net/npm/choices.js/public/assets/scripts/choices.min.js"></script>

    <!-- Splide JS -->
    <script src="https://cdn.jsdelivr.net/npm/@splidejs/splide@4.1.4/dist/js/splide.min.js"></script> --}}

    <!-- Form JS -->
    {{-- <script src="{{ asset('assets/js/custom-codes.js') }}?v={{ time() }}"></script> --}}

    <script src="/assets_frontend/js/electronics-shop.js"></script>
    <script src="/assets_frontend/js/shop.js"></script>
        <script src="/assets_frontend/js/main.js"></script>


    <!-- ======================================= -->
    <!-- CUSTOM INITIALIZATION -->
    <!-- ======================================= -->

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            initializeFancybox();
            // initializeChoicesJS();

            new SlimSelect({
                select: '#city'
            });
            new SlimSelect({
                select: '#ekont_office_list'
            });
            new SlimSelect({
                select: '#speedy_office_list'
            });

            new SlimSelect({
                select: '#pigeon_office_list'
            });
        });

        function initializeFancybox() {
            if (typeof Fancybox === 'undefined') {
                return;
            }

            Fancybox.bind('[data-fancybox]', {});
        }
    </script>



</body>

</html>
