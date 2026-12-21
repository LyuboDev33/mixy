<x-backend>

    <div class="profile-page">

        {{-- Page Header --}}
        <div class="mb-4">

            <h3 class="mb-2">
                Моят профил
            </h3>

            <p class="text-muted mb-0">
                Управлявайте личните си данни, фирмената информация
                и сигурността на Вашия акаунт.
            </p>

        </div>

        {{-- Success Message --}}
        @if (session('success'))
            <div class="alert alert-success mb-4">
                <i class="fa-solid fa-circle-check me-2"></i>
                {{ session('success') }}
            </div>
        @endif

        @if (session('status') === 'password-updated')
            <div class="alert alert-success mb-4">
                <i class="fa-solid fa-circle-check me-2"></i>
                Вашата парола беше променена успешно.
            </div>
        @endif

        <div class="row g-4">

            {{-- Personal Information --}}
            <div class="col-xl-6 col-lg-12">

                <div class="category-card h-100">

                    <div class="category-card__header">

                        <div class="d-flex align-items-center gap-3">

                            <div class="category-tree-icon">
                                <i class="fa-solid fa-user"></i>
                            </div>

                            <div>
                                <h4 class="mb-1">
                                    Лични данни
                                </h4>

                                <p class="text-muted small mb-0">
                                    Основна информация за Вашия профил.
                                </p>
                            </div>

                        </div>

                    </div>

                    <div class="category-card__body">

                        <form action="{{ route('profile.update') }}"
                            method="POST">

                            @csrf
                            @method('PATCH')

                            {{-- Name --}}
                            <div class="mb-3">

                                <label for="profileName" class="form-label">
                                    Име и фамилия
                                </label>

                                <input type="text"
                                    name="name"
                                    id="profileName"
                                    class="form-control @error('name') is-invalid @enderror"
                                    value="{{ old('name', $user->name) }}"
                                    autocomplete="name"
                                    required>

                                @error('name')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>

                            {{-- Email --}}
                            <div class="mb-3">

                                <label for="profileEmail" class="form-label">
                                    Имейл адрес
                                </label>

                                <input type="email"
                                    name="email"
                                    id="profileEmail"
                                    class="form-control @error('email') is-invalid @enderror"
                                    value="{{ old('email', $user->email) }}"
                                    autocomplete="email"
                                    required>

                                @error('email')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>

                            {{-- Registration Date --}}
                            <div class="mb-4">

                                <label class="form-label">
                                    Дата на регистрация
                                </label>

                                <input type="text"
                                    class="form-control bg-light"
                                    value="{{ $user->created_at->format('d.m.Y') }}"
                                    readonly>

                            </div>

                            <button type="submit"
                                class="btn btn-primary px-4 py-2">

                                <i class="fa-solid fa-floppy-disk me-2"></i>
                                Запази промените

                            </button>

                        </form>

                    </div>

                </div>

            </div>

            {{-- Company Information --}}
            @if ($user->company)

                <div class="col-xl-6 col-lg-12">

                    <div class="category-card h-100">

                        <div class="category-card__header">

                            <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">

                                <div class="d-flex align-items-center gap-3">

                                    <div class="category-tree-icon">
                                        <i class="fa-solid fa-building"></i>
                                    </div>

                                    <div>

                                        <h4 class="mb-1">
                                            Фирмени данни
                                        </h4>

                                        <p class="text-muted small mb-0">
                                            Информация за Вашата фирма.
                                        </p>

                                    </div>

                                </div>

                                {{-- Company Status --}}
                                @if ($user->company->isApproved())

                                    <span class="badge bg-success rounded-pill px-3 py-2">
                                        <i class="fa-solid fa-check me-1"></i>
                                        Одобрена
                                    </span>

                                @elseif ($user->company->isPending())

                                    <span class="badge bg-warning text-dark rounded-pill px-3 py-2">
                                        <i class="fa-solid fa-clock me-1"></i>
                                        Очаква одобрение
                                    </span>

                                @elseif ($user->company->isRejected())

                                    <span class="badge bg-danger rounded-pill px-3 py-2">
                                        <i class="fa-solid fa-xmark me-1"></i>
                                        Отхвърлена
                                    </span>

                                @endif

                            </div>

                        </div>

                        <div class="category-card__body">

                            <div class="row g-3">

                                {{-- Company Name --}}
                                <div class="col-12">

                                    <label class="form-label">
                                        Име на фирмата
                                    </label>

                                    <input type="text"
                                        class="form-control bg-light"
                                        value="{{ $user->company->company_name }}"
                                        readonly>

                                </div>

                                {{-- Bulstat --}}
                                <div class="col-md-6">

                                    <label class="form-label">
                                        ЕИК / Булстат
                                    </label>

                                    <input type="text"
                                        class="form-control bg-light"
                                        value="{{ $user->company->bulstat }}"
                                        readonly>

                                </div>

                                {{-- VAT --}}
                                <div class="col-md-6">

                                    <label class="form-label">
                                        Регистрация по ДДС
                                    </label>

                                    <input type="text"
                                        class="form-control bg-light"
                                        value="{{ $user->company->is_vat_registered ? 'Да' : 'Не' }}"
                                        readonly>

                                </div>

                                {{-- MOL --}}
                                <div class="col-12">

                                    <label class="form-label">
                                        МОЛ
                                    </label>

                                    <input type="text"
                                        class="form-control bg-light"
                                        value="{{ $user->company->mol }}"
                                        readonly>

                                </div>

                                {{-- Approval Date --}}
                                @if ($user->company->approved_at)

                                    <div class="col-12">

                                        <label class="form-label">
                                            Дата на одобрение
                                        </label>

                                        <input type="text"
                                            class="form-control bg-light"
                                            value="{{ $user->company->approved_at->format('d.m.Y') }}"
                                            readonly>

                                    </div>

                                @endif

                            </div>

                            {{-- Pending Status --}}
                            @if ($user->company->isPending())

                                <div class="alert alert-warning mt-4 mb-0">

                                    <div class="d-flex align-items-start gap-2">

                                        <i class="fa-solid fa-clock mt-1"></i>

                                        <div>

                                            <strong>
                                                Вашата фирма очаква одобрение.
                                            </strong>

                                            <p class="small mb-0 mt-1">
                                                Нашият екип ще прегледа предоставените
                                                фирмени данни. След одобрение ще получите
                                                достъп до специалните условия и цени
                                                за бизнес клиенти.
                                            </p>

                                        </div>

                                    </div>

                                </div>

                            @elseif ($user->company->isApproved())

                                <div class="alert alert-success mt-4 mb-0">

                                    <div class="d-flex align-items-start gap-2">

                                        <i class="fa-solid fa-circle-check mt-1"></i>

                                        <div>

                                            <strong>
                                                Вашата фирма е одобрена.
                                            </strong>

                                            <p class="small mb-0 mt-1">
                                                Имате достъп до специалните условия
                                                и цени за бизнес клиенти.
                                            </p>

                                        </div>

                                    </div>

                                </div>

                            @elseif ($user->company->isRejected())

                                <div class="alert alert-danger mt-4 mb-0">

                                    <div class="d-flex align-items-start gap-2">

                                        <i class="fa-solid fa-circle-exclamation mt-1"></i>

                                        <div>

                                            <strong>
                                                Фирмената регистрация е отхвърлена.
                                            </strong>

                                            <p class="small mb-0 mt-1">
                                                Моля, свържете се с нашия екип
                                                за допълнителна информация.
                                            </p>

                                        </div>

                                    </div>

                                </div>

                            @endif

                            <p class="text-muted small mt-3 mb-0">

                                <i class="fa-solid fa-lock me-1"></i>

                                За промяна на фирмените данни,
                                моля, свържете се с администратор.

                            </p>

                        </div>

                    </div>

                </div>

            @endif

            {{-- Change Password --}}
            <div class="col-xl-6 col-lg-12">

                <div class="category-card h-100">

                    <div class="category-card__header">

                        <div class="d-flex align-items-center gap-3">

                            <div class="category-tree-icon">
                                <i class="fa-solid fa-shield-halved"></i>
                            </div>

                            <div>

                                <h4 class="mb-1">
                                    Сигурност
                                </h4>

                                <p class="text-muted small mb-0">
                                    Променете паролата на Вашия акаунт.
                                </p>

                            </div>

                        </div>

                    </div>

                    <div class="category-card__body">

                        <form action="{{ route('password.update') }}"
                            method="POST">

                            @csrf
                            @method('PUT')

                            {{-- Current Password --}}
                            <div class="mb-3">

                                <label for="currentPassword" class="form-label">
                                    Текуща парола
                                </label>

                                <input type="password"
                                    name="current_password"
                                    id="currentPassword"
                                    class="form-control @error('current_password', 'updatePassword') is-invalid @enderror"
                                    placeholder="Въведете текущата парола"
                                    autocomplete="current-password"
                                    required>

                                @error('current_password', 'updatePassword')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>

                            {{-- New Password --}}
                            <div class="mb-3">

                                <label for="newPassword" class="form-label">
                                    Нова парола
                                </label>

                                <input type="password"
                                    name="password"
                                    id="newPassword"
                                    class="form-control @error('password', 'updatePassword') is-invalid @enderror"
                                    placeholder="Въведете нова парола"
                                    autocomplete="new-password"
                                    required>

                                @error('password', 'updatePassword')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>

                            {{-- Confirm Password --}}
                            <div class="mb-4">

                                <label for="confirmPassword" class="form-label">
                                    Потвърдете новата парола
                                </label>

                                <input type="password"
                                    name="password_confirmation"
                                    id="confirmPassword"
                                    class="form-control"
                                    placeholder="Повторете новата парола"
                                    autocomplete="new-password"
                                    required>

                            </div>

                            <button type="submit"
                                class="btn btn-primary px-4 py-2">

                                <i class="fa-solid fa-key me-2"></i>
                                Промени паролата

                            </button>

                        </form>

                    </div>

                </div>

            </div>

            {{-- Delete Account --}}
            <div class="col-xl-6 col-lg-12">

                <div class="category-card h-100">

                    <div class="category-card__header">

                        <div class="d-flex align-items-center gap-3">

                            <div class="category-tree-icon bg-danger bg-opacity-10 text-danger">
                                <i class="fa-solid fa-trash-can"></i>
                            </div>

                            <div>

                                <h4 class="mb-1">
                                    Изтриване на профила
                                </h4>

                                <p class="text-muted small mb-0">
                                    Управление на Вашия акаунт.
                                </p>

                            </div>

                        </div>

                    </div>

                    <div class="category-card__body">

                        <div class="alert alert-danger mb-4">

                            <strong class="d-block mb-2">

                                <i class="fa-solid fa-triangle-exclamation me-1"></i>
                                Внимание!

                            </strong>

                            <p class="mb-0">
                                Изтриването на Вашия профил е необратимо.
                                Ще загубите достъпа до акаунта си и
                                свързаната с него фирмена регистрация.
                            </p>

                        </div>

                        <form action="{{ route('profile.destroy') }}"
                            method="POST">

                            @csrf
                            @method('DELETE')

                            <div class="mb-3">

                                <label for="deletePassword" class="form-label">
                                    Потвърдете с Вашата парола
                                </label>

                                <input type="password"
                                    name="password"
                                    id="deletePassword"
                                    class="form-control @error('password', 'userDeletion') is-invalid @enderror"
                                    placeholder="Въведете Вашата парола"
                                    autocomplete="current-password"
                                    required>

                                @error('password', 'userDeletion')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>

                            <div class="form-check mb-4">

                                <input type="checkbox"
                                    class="form-check-input"
                                    id="confirmAccountDeletion"
                                    required>

                                <label class="form-check-label small"
                                    for="confirmAccountDeletion">

                                    Разбирам, че изтриването на профила
                                    е необратимо.

                                </label>

                            </div>

                            <button type="submit"
                                class="btn btn-outline-danger px-4 py-2">

                                <i class="fa-solid fa-trash-can me-2"></i>
                                Изтрий профила

                            </button>

                        </form>

                    </div>

                </div>

            </div>

        </div>

    </div>

</x-backend>
