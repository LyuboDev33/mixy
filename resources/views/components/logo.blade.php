@props([
    'width' => 120,
    'mobileWidth' => 90,
])

<a href="/">
    <img
        class="d-none d-md-block "
        width="{{ $width }}"
        src="{{ asset('/assets_frontend/images/logo-mixy.webp') }}?v={{ time() }}"
        alt="Logo"
    >

    <img
        class="d-block d-md-none "
        width="{{ $mobileWidth }}"
        src="{{ asset('/assets_frontend/images/logo-mixy.webp') }}?v={{ time() }}"
        alt="Logo"
    >
</a>
