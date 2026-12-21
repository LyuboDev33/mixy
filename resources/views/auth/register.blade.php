<!DOCTYPE html>
<html lang="bg">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Регистрация на фирма | ReLux TopShopping</title>

    <meta name="description"
        content="Регистрирайте своята фирма в ReLux TopShopping и получете достъп до специални условия за бизнес клиенти.">

    <meta name="robots" content="noindex,nofollow">
    <meta name="googlebot" content="noindex,nofollow">

    <meta property="og:locale" content="bg_BG">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ReLux TopShopping">

    <meta property="og:title" content="Регистрация на фирма | ReLux TopShopping">

    <meta property="og:description"
        content="Създайте фирмен профил в ReLux TopShopping и се възползвайте от специални условия за бизнес клиенти.">

    <meta name="twitter:card" content="summary">

    <meta name="twitter:title" content="Регистрация на фирма | ReLux TopShopping">

    <meta name="twitter:description" content="Създайте фирмен профил в ReLux TopShopping.">

    <meta name="author" content="ReLux TopShopping">
    <meta name="application-name" content="ReLux TopShopping">
    <meta name="theme-color" content="#171717">

    {{-- FAVICONS --}}
    <!-- Favicon -->
    <link rel="icon" sizes="180x180"
        href="{{ asset('/assets_frontend/images/x-favicon.png') }}?v={{ time() }}">

    <link rel="icon" type="image/png"
        href="{{ asset('assets/images/favicons/transparent-image.png') }}?v={{ time() }}">

    <link rel="shortcut icon" href="{{ asset('assets/images/favicons/favicon-96x96.png') }}?v={{ time() }}">

    <link rel="apple-touch-icon" sizes="180x180"
        href="{{ asset('assets/images/favicons/apple-touch-icon.png') }}?v={{ time() }}">

    {{-- CSS --}}
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}?v={{ time() }}">

    <link rel="stylesheet" href="{{ asset('assets/css/custom.css') }}?v={{ time() }}">

</head>

<body>

    <div class="auth log-register-form">

        <div class="auth__container">

            {{-- ЛЯВА ЧАСТ: Форма --}}
            <div class="auth__side auth__side--left">

                <div class="auth__form">

                    <div class="text-center">

                        <div class="auth__logo">
                            <x-logo width="250" />
                        </div>

                        <div class="auth__title">
                            Регистрация на фирма
                        </div>

                        <p class="text-muted mb-4">
                            Създайте своя бизнес профил и получете
                            достъп до специални условия за фирмени клиенти.
                        </p>

                    </div>

                    <form action="{{ route('register') }}" method="post">

                        @csrf

                        {{-- Данни за потребителя --}}
                        <div class="mb-3">

                            <h5 class="fw-bold mb-1">
                                Данни за потребителя
                            </h5>

                            <p class="text-muted small mb-0">
                                Въведете данните за Вашия профил.
                            </p>

                        </div>

                        {{-- Име --}}
                        <div class="auth__field">

                            <label for="formName" class="auth__label">
                                Име
                            </label>

                            <div class="auth__input-wrapper">

                                <input type="text" name="name" id="formName" class="auth__input"
                                    placeholder="Вашето име" value="{{ old('name') }}" autocomplete="name" autofocus
                                    required>

                            </div>

                            @error('name')
                                <p class="auth__error">{{ $message }}</p>
                            @enderror

                        </div>

                        {{-- Имейл --}}
                        <div class="auth__field">

                            <label for="formEmail" class="auth__label">
                                Имейл
                            </label>

                            <div class="auth__input-wrapper">

                                <input type="email" name="email" id="formEmail" class="auth__input"
                                    placeholder="Имейл адрес" value="{{ old('email') }}" autocomplete="username"
                                    required>

                            </div>

                            @error('email')
                                <p class="auth__error">{{ $message }}</p>
                            @enderror

                        </div>

                        {{-- Парола --}}
                        <div class="auth__field">

                            <label for="formPassword" class="auth__label">
                                Парола
                            </label>

                            <div class="auth__input-wrapper">

                                <input type="password" name="password" id="formPassword"
                                    class="auth__input auth__input--with-addon" placeholder="Парола"
                                    autocomplete="new-password" required>

                                <button type="button" class="auth__input-addon" data-toggle-password="formPassword"
                                    aria-label="Покажи или скрий паролата">

                                    <i class="fas fa-eye"></i>

                                </button>

                            </div>

                            @error('password')
                                <p class="auth__error">{{ $message }}</p>
                            @enderror

                        </div>

                        {{-- Потвърди парола --}}
                        <div class="auth__field">

                            <label for="formPasswordConfirmation" class="auth__label">

                                Потвърдете паролата

                            </label>

                            <div class="auth__input-wrapper">

                                <input type="password" name="password_confirmation" id="formPasswordConfirmation"
                                    class="auth__input auth__input--with-addon" placeholder="Повторете паролата"
                                    autocomplete="new-password" required>

                                <button type="button" class="auth__input-addon"
                                    data-toggle-password="formPasswordConfirmation"
                                    aria-label="Покажи или скрий паролата">

                                    <i class="fas fa-eye"></i>

                                </button>

                            </div>

                            @error('password_confirmation')
                                <p class="auth__error">{{ $message }}</p>
                            @enderror

                        </div>

                        {{-- Разделител --}}
                        <hr class="my-4">

                        {{-- Данни за фирмата --}}
                        <div class="mb-3">

                            <h5 class="fw-bold mb-1">
                                Данни за фирмата
                            </h5>

                            <p class="text-muted small mb-0">
                                Въведете информацията за Вашата фирма.
                            </p>

                        </div>

                        {{-- Име на фирмата --}}
                        <div class="auth__field">

                            <label for="formCompanyName" class="auth__label">

                                Име на фирмата

                            </label>

                            <div class="auth__input-wrapper">

                                <input type="text" name="company_name" id="formCompanyName" class="auth__input"
                                    placeholder="Наименование на фирмата" value="{{ old('company_name') }}"
                                    autocomplete="organization" required>

                            </div>

                            @error('company_name')
                                <p class="auth__error">{{ $message }}</p>
                            @enderror

                        </div>

                        {{-- ЕИК / Булстат --}}
                        <div class="auth__field">

                            <label for="formBulstat" class="auth__label">

                                ЕИК / Булстат

                            </label>

                            <div class="auth__input-wrapper">

                                <input type="text" name="bulstat" id="formBulstat" class="auth__input"
                                    placeholder="Въведете ЕИК / Булстат" value="{{ old('bulstat') }}"
                                    inputmode="numeric" maxlength="20" required>

                            </div>

                            @error('bulstat')
                                <p class="auth__error">{{ $message }}</p>
                            @enderror

                        </div>

                        {{-- МОЛ --}}
                        <div class="auth__field">

                            <label for="formMol" class="auth__label">

                                МОЛ

                            </label>

                            <div class="auth__input-wrapper">

                                <input type="text" name="mol" id="formMol" class="auth__input"
                                    placeholder="Име на материално отговорното лице" value="{{ old('mol') }}"
                                    required>

                            </div>

                            @error('mol')
                                <p class="auth__error">{{ $message }}</p>
                            @enderror

                        </div>

                        {{-- Регистрация по ДДС --}}
                        <div class="auth__field">

                            <label for="formVatRegistered" class="auth__label">

                                Фирмата регистрирана ли е по ДДС?

                            </label>

                            <div class="auth__input-wrapper">

                                <select name="is_vat_registered" id="formVatRegistered" class="auth__input" required>

                                    <option value="" @selected(old('is_vat_registered') === null)>
                                        Изберете отговор
                                    </option>

                                    <option value="1" @selected(old('is_vat_registered') === '1')>
                                        Да
                                    </option>

                                    <option value="0" @selected(old('is_vat_registered') === '0')>
                                        Не
                                    </option>

                                </select>

                            </div>

                            @error('is_vat_registered')
                                <p class="auth__error">{{ $message }}</p>
                            @enderror

                        </div>

                        {{-- Информация за одобрението --}}
                        <div class="alert alert-info small mt-4 mb-4" role="alert">

                            <strong class="d-block mb-2">
                                Важно за фирмената регистрация
                            </strong>

                            След изпращане на заявката Вашите фирмени
                            данни ще бъдат прегледани от нашия екип.

                            Достъпът до специалните условия за бизнес
                            клиенти ще бъде активиран след одобрение
                            на регистрацията.

                        </div>

                        {{-- Регистрация --}}
                        <div class="auth__submit">

                            <button type="submit" class="auth__button">

                                Регистрирайте фирмата си

                            </button>

                        </div>

                        {{-- Вход --}}
                        <p class="auth__signup">

                            Вече имате акаунт?

                            <a href="{{ route('login') }}" class="auth__link">

                                Влезте оттук

                            </a>

                        </p>

                    </form>

                </div>

            </div>

            {{-- ДЯСНА ЧАСТ --}}
            <div class="auth__side auth__side--right"
                style="
                    background-image: url('{{ asset('assets/images/auth/2147707111.jpg') }}');
                    background-size: cover;
                    background-position: top;
                ">

            </div>

        </div>

    </div>

</body>

</html>
