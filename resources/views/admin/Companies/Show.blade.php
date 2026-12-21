<x-backend>

    <!-- Page heading -->
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">

        <div>

            <h3 class="mb-2">
                {{ $company->company_name }}
            </h3>

            <p class="text-muted mb-0">
                Преглед и управление на фирмената регистрация.
            </p>

        </div>

        <a href="{{ route('admin.companies.index') }}" class="btn btn-outline-secondary rounded-pill">

            <i class="fa-solid fa-arrow-left me-2"></i>

            Всички фирми

        </a>

    </div>

    <hr>

    <!-- Success message -->
    @if (session('success'))
        <div class="alert alert-success mb-4" role="alert">

            <i class="fa-solid fa-circle-check me-2"></i>

            {{ session('success') }}

        </div>
    @endif

    <!-- Company status notification -->
    @switch($company->status)
        @case(\App\Models\Company::STATUS_PENDING)
            <div class="alert alert-warning mb-4">

                <strong>
                    <i class="fa-solid fa-clock me-2"></i>
                    Фирмата очаква одобрение
                </strong>

                <p class="mb-0 mt-2">
                    Прегледайте предоставените фирмени данни, преди да
                    активирате достъпа на потребителя до B2B функционалностите
                    и специалните цени за бизнес клиенти.
                </p>

            </div>
        @break

        @case(\App\Models\Company::STATUS_APPROVED)
            <div class="alert alert-success mb-4">

                <strong>
                    <i class="fa-solid fa-circle-check me-2"></i>
                    Фирмата е одобрена
                </strong>

                <p class="mb-0 mt-2">
                    Фирмената регистрация е активна. Потребителят има
                    достъп до специалните условия за бизнес клиенти,
                    ако притежава B2B роля.
                </p>

            </div>
        @break

        @case(\App\Models\Company::STATUS_REJECTED)
            <div class="alert alert-danger mb-4">

                <strong>
                    <i class="fa-solid fa-circle-xmark me-2"></i>
                    Фирмената регистрация е отхвърлена
                </strong>

                <p class="mb-0 mt-2">
                    Потребителят няма достъп до B2B функционалностите
                    и специалните цени за бизнес клиенти.
                </p>

            </div>
        @break
    @endswitch

    <div class="row g-4">

            <!-- Company status management -->
        <div class="col-xl-6 col-lg-12">

            <div class="category-card">

                <div class="category-card__header">

                    <div class="d-flex align-items-center gap-3">

                        <div class="category-tree-icon">
                            <i class="fa-solid fa-shield-halved"></i>
                        </div>

                        <div>

                            <h4 class="mb-1">Управление на статуса</h4>

                            <small class="text-muted">
                                Одобрете или отхвърлете фирмената регистрация
                            </small>

                        </div>

                    </div>

                </div>

                <div class="category-card__body">

                    <div class="d-flex align-items-center flex-wrap gap-3 mb-4">

                        <strong>Текущ статус:</strong>

                        @switch($company->status)
                            @case(\App\Models\Company::STATUS_PENDING)
                                <span class="badge bg-warning text-dark px-3 py-2">

                                    <i class="fa-solid fa-clock me-1"></i>

                                    Очаква одобрение

                                </span>
                            @break

                            @case(\App\Models\Company::STATUS_APPROVED)
                                <span class="badge bg-success px-3 py-2">

                                    <i class="fa-solid fa-circle-check me-1"></i>

                                    Одобрена

                                </span>
                            @break

                            @case(\App\Models\Company::STATUS_REJECTED)
                                <span class="badge bg-danger px-3 py-2">

                                    <i class="fa-solid fa-circle-xmark me-1"></i>

                                    Отхвърлена

                                </span>
                            @break

                            @default
                                <span class="badge bg-secondary px-3 py-2">

                                    Неизвестен статус

                                </span>
                        @endswitch

                    </div>

                    <hr>

                       <form action="{{ route('admin.companies.update', $company->id) }}" method="POST">

                        @csrf

                        <div class="mb-3">

                            <label for="status" class="form-label">
                                Статус на фирмата
                            </label>

                            <select name="status" id="status" class="form-select" required>

                                @foreach ($statuses as $status)
                                    <option value="{{ $status }}" @selected(old('status', $company->status) === $status)>

                                        @switch($status)
                                            @case(\App\Models\Company::STATUS_APPROVED)
                                                Одобрена
                                            @break

                                            @case(\App\Models\Company::STATUS_PENDING)
                                                Очаква одобрение
                                            @break

                                            @case(\App\Models\Company::STATUS_REJECTED)
                                                Отхвърлена
                                            @break
                                        @endswitch

                                    </option>
                                @endforeach

                            </select>

                            @error('status')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror

                        </div>

                        <button type="submit" class="btn btn-primary">
                            Запази промените
                        </button>

                    </form>

                </div>

            </div>

        </div>

        <!-- Company information -->
        <div class="col-xl-6 col-lg-12">

            <div class="category-card h-100">

                <div class="category-card__header">

                    <div class="d-flex align-items-center gap-3">

                        <div class="category-tree-icon">
                            <i class="fa-solid fa-building"></i>
                        </div>

                        <div>

                            <h4 class="mb-1">Фирмени данни</h4>

                            <small class="text-muted">
                                Информация за регистрираната фирма
                            </small>

                        </div>

                    </div>

                </div>

                <div class="category-card__body">

                    <div class="row g-3">

                        <div class="col-12">

                            <label class="form-label">
                                Име на фирмата
                            </label>

                            <input type="text" class="form-control" value="{{ $company->company_name }}" readonly>

                        </div>

                        <div class="col-md-6">

                            <label class="form-label">
                                Булстат / ЕИК
                            </label>

                            <input type="text" class="form-control" value="{{ $company->bulstat }}" readonly>

                        </div>

                        <div class="col-md-6">

                            <label class="form-label">
                                Регистрация по ДДС
                            </label>

                            <input type="text" class="form-control"
                                value="{{ $company->is_vat_registered ? 'Да' : 'Не' }}" readonly>

                        </div>

                        <div class="col-12">

                            <label class="form-label">
                                Материално отговорно лице (МОЛ)
                            </label>

                            <input type="text" class="form-control" value="{{ $company->mol }}" readonly>

                        </div>

                        <div class="col-md-6">

                            <label class="form-label">
                                Дата на регистрация
                            </label>

                            <input type="text" class="form-control"
                                value="{{ $company->created_at->format('d.m.Y H:i') }}" readonly>

                        </div>

                        <div class="col-md-6">

                            <label class="form-label">
                                Дата на одобрение
                            </label>

                            <input type="text" class="form-control"
                                value="{{ $company->approved_at?->format('d.m.Y H:i') ?? 'Няма одобрение' }}" readonly>

                        </div>

                    </div>

                </div>

            </div>

        </div>

        <!-- User information -->
        <div class="col-xl-6 col-lg-12">

            <div class="category-card h-100">

                <div class="category-card__header">

                    <div class="d-flex align-items-center gap-3">

                        <div class="category-tree-icon">
                            <i class="fa-solid fa-user"></i>
                        </div>

                        <div>

                            <h4 class="mb-1">Данни за потребителя</h4>

                            <small class="text-muted">
                                Потребителски профил, свързан с фирмата
                            </small>

                        </div>

                    </div>

                </div>

                <div class="category-card__body">

                    @if ($company->user)
                        <div class="row g-3">

                            <div class="col-md-6">

                                <label class="form-label">
                                    ID на потребителя
                                </label>

                                <input type="text" class="form-control" value="{{ $company->user->id }}" readonly>

                            </div>

                            <div class="col-md-6">

                                <label class="form-label">
                                    Име на потребителя
                                </label>

                                <input type="text" class="form-control" value="{{ $company->user->name }}" readonly>

                            </div>

                            <div class="col-12">

                                <label class="form-label">
                                    Имейл адрес
                                </label>

                                <input type="email" class="form-control" value="{{ $company->user->email }}"
                                    readonly>

                            </div>

                            <div class="col-12">

                                <label class="form-label">
                                    Дата на регистрация
                                </label>

                                <input type="text" class="form-control"
                                    value="{{ $company->user->created_at->format('d.m.Y H:i') }}" readonly>

                            </div>



                        </div>
                    @else
                        <div class="alert alert-warning mb-0">

                            Към тази фирма няма свързан потребителски профил.

                        </div>
                    @endif

                </div>

            </div>

        </div>


    </div>

</x-backend>
