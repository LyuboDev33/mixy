<!DOCTYPE html>
<html lang="bg">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Табло за управление | ReluxTopShopping</title>

    <meta name="robots" content="noindex,nofollow">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- FAVICON --}}
    <link rel="icon" sizes="180x180"
        href="{{ asset('assets_frontend/images/x-favicon.png') }}?v={{ filemtime(public_path('assets_frontend/images/x-favicon.png')) }}">

    {{-- CORE CSS --}}
    <link rel="stylesheet"
        href="{{ asset('assets/css/bootstrap.min.css') }}?v={{ filemtime(public_path('assets/css/bootstrap.min.css')) }}">

    <link rel="stylesheet"
        href="{{ asset('assets/css/dashboard.css') }}?v={{ filemtime(public_path('assets/css/dashboard.css')) }}">

    <link rel="stylesheet"
        href="{{ asset('assets/css/shop.css') }}?v={{ filemtime(public_path('assets/css/shop.css')) }}">

    {{-- LENIS --}}
    {{-- <link rel="stylesheet" href="https://unpkg.com/lenis@1.3.23/dist/lenis.css">

    <script src="https://unpkg.com/lenis@1.3.23/dist/lenis.min.js" defer></script> --}}

    {{-- FONT AWESOME --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"
        integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw=="
        crossorigin="anonymous" referrerpolicy="no-referrer">

    {{-- SLIMSELECT --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slim-select/2.9.2/slimselect.css">

    {{-- TINYMCE --}}
    <script src="https://cdn.tiny.cloud/1/v2rtxhtgnbmw7x4hswnvpvejzuaankjl6lfde5n3swkjawjo/tinymce/8/tinymce.min.js"
        referrerpolicy="origin" crossorigin="anonymous"></script>

    {{-- JQUERY --}}
    <script
        src="{{ asset('assets/js/jquery-3.7.1.min.js') }}?v={{ filemtime(public_path('assets/js/jquery-3.7.1.min.js')) }}">
    </script>

    {{-- SLIMSELECT JS --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/slim-select/2.9.2/slimselect.min.js"></script>

</head>

<body class="dashboard-body">

    <div class="dashboard-shell">

        @include('layouts.partials.backend.sidebar')

        <div class="dashboard-main">

            @include('layouts.partials.backend.header')

            <main id="content" class="dashboard-content shadow">
                {{ $slot }}
            </main>

        </div>

    </div>

    {{-- FANCYBOX --}}
    <script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui@6.1/dist/fancybox/fancybox.umd.js"></script>

    {{-- DROPZONE --}}
    <script src="https://unpkg.com/dropzone@5/dist/min/dropzone.min.js"></script>

    <script>
        $(document).ready(function() {
            initDashboardDropdown();
            initSidebarToggle();
            initTinyMce();
            initializeSlimSelect();
        });

        /**
         * Initialize dashboard dropdowns.
         */
        function initDashboardDropdown() {
            document.addEventListener('click', function(e) {

                const trigger = e.target.closest('[data-dropdown-toggle]');
                const openDropdown = document.querySelector('.dashboard-dropdown.is-open');

                if (trigger) {

                    const dropdown = trigger.closest('.dashboard-dropdown');

                    if (openDropdown && openDropdown !== dropdown) {
                        openDropdown.classList.remove('is-open');
                    }

                    dropdown.classList.toggle('is-open');

                    e.stopPropagation();

                    return;
                }

                if (openDropdown && !e.target.closest('.dashboard-dropdown')) {
                    openDropdown.classList.remove('is-open');
                }
            });
        }

        /**
         * Initialize the dashboard sidebar.
         */
        function initSidebarToggle() {
            document.addEventListener('click', function(e) {

                if (e.target.closest('[data-sidebar-toggle]')) {
                    document.body.classList.toggle('sidebar-open');
                }

                if (
                    e.target.closest('[data-sidebar-close]') ||
                    (
                        document.body.classList.contains('sidebar-open') &&
                        !e.target.closest('.dashboard-sidebar') &&
                        !e.target.closest('[data-sidebar-toggle]')
                    )
                ) {
                    document.body.classList.remove('sidebar-open');
                }
            });
        }

        /**
         * Initialize TinyMCE only when a textarea exists.
         */
        function initTinyMce() {

            if (!document.querySelector('textarea')) {
                return;
            }

            tinymce.init({
                selector: 'textarea',

                plugins: [
                    'anchor', 'autolink', 'charmap', 'codesample', 'emoticons',
                    'link', 'lists', 'media', 'searchreplace', 'table',
                    'visualblocks', 'wordcount',
                ],

                toolbar: 'undo redo | tinymceai-chat tinymceai-quickactions tinymceai-review | blocks fontfamily fontsize | bold italic underline strikethrough | link media table mergetags | addcomment showcomments | spellcheckdialog a11ycheck typography uploadcare | align lineheight | checklist numlist bullist indent outdent | emoticons charmap | removeformat',

                tinycomments_mode: 'embedded',

                tinycomments_author: 'Author name',

                mergetags_list: [{
                        value: 'First.Name',
                        title: 'First Name'
                    },
                    {
                        value: 'Email',
                        title: 'Email'
                    },
                ],
            });
        }

        /**
         * Initialize SlimSelect on all attribute-choice selects.
         */
      
function initializeSlimSelect() {

    const attributeSelects = document.querySelectorAll('.attribute-choice, #city, [data-office-select]');

    attributeSelects.forEach(function(select) {

        const modal = select.closest('.modal');

        new SlimSelect({
            select: select,

            settings: {
                showSearch: true,
                searchPlaceholder: 'Търси стойност...',
                searchText: 'Няма намерени резултати',
                searchingText: 'Търсене...',
                placeholderText: 'Изберете стойност',
                allowDeselect: true,
                closeOnSelect: true,
                hideSelected: false,

                // Support searching inside Bootstrap modals.
                contentLocation: modal || document.body,
                contentPosition: modal ? 'fixed' : 'absolute',
            },

            events: {
                searchFilter: function(option, search) {

                    const text = option.text.toLocaleLowerCase('bg-BG');

                    const words = search.toLocaleLowerCase('bg-BG').trim().split(/\s+/);

                    return words.every(word => text.includes(word));
                }
            }
        });
    });
}
    </script>

</body>

</html>
