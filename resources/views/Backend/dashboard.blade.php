<x-backend>

    <h3>Здравейте, {{ Auth::user()->name }} 👋</h3>

    <p class="text-muted mb-4">
        Добре дошли във Вашия потребителски панел.
        Оттук можете да управлявате своя профил, поръчки
        и информацията, свързана с Вашия акаунт.
    </p>

    <hr>

    <div class="row g-4 mt-2">

        <!-- Administrator account -->
        @if ($isAdmin)

            <div class="col-12">

                <div class="alert alert-primary mb-0">

                    <h5 class="mb-2">

                        <i class="fa-solid fa-user-shield me-2"></i>

                        Администраторски профил

                    </h5>

                    <p class="mb-0">
                        Вие сте регистрирани в сайта като администратор.
                        Разполагате с достъп до административния панел,
                        откъдето можете да управлявате продуктите,
                        категориите, поръчките и регистрираните фирми.
                    </p>

                </div>

            </div>

        @endif

        <!-- Business account -->
        @if (Auth::user()->company)

            <div class="col-12">

                @switch(Auth::user()->company->status)

                    @case(\App\Models\Company::STATUS_APPROVED)

                        @if ($isB2BClient)

                            <div class="alert alert-success mb-0">

                                <h5 class="mb-2">

                                    <i class="fa-solid fa-circle-check me-2"></i>

                                    Одобрен бизнес профил

                                </h5>

                                <p class="mb-2">
                                    Вие сте регистрирани в сайта като бизнес клиент
                                    с фирма
                                    <strong>{{ Auth::user()->company->company_name }}</strong>.
                                </p>

                                <p class="mb-0">
                                    Вашата фирмена регистрация е успешно одобрена.
                                    Вече имате достъп до специалните цени,
                                    предложения и условия за бизнес клиенти.
                                </p>

                            </div>

                        @else

                            <div class="alert alert-warning mb-0">

                                <h5 class="mb-2">

                                    <i class="fa-solid fa-circle-info me-2"></i>

                                    Одобрена фирмена регистрация

                                </h5>

                                <p class="mb-0">
                                    Вашата фирма е одобрена, но потребителският
                                    Ви профил все още няма активиран B2B достъп.
                                    Моля, свържете се с нашия екип.
                                </p>

                            </div>

                        @endif

                        @break

                    @case(\App\Models\Company::STATUS_PENDING)

                        <div class="alert alert-warning mb-0">

                            <h5 class="mb-2">

                                <i class="fa-solid fa-clock me-2"></i>

                                Фирмената регистрация очаква одобрение

                            </h5>

                            <p class="mb-2">
                                Вие сте подали заявка за регистрация като
                                бизнес клиент с фирма
                                <strong>{{ Auth::user()->company->company_name }}</strong>.
                            </p>

                            <p class="mb-0">
                                В момента предоставените от Вас фирмени данни
                                са в процес на преглед от нашия екип.
                                След одобрение ще получите достъп до специалните
                                цени и условия за бизнес клиенти.
                            </p>

                        </div>

                        @break

                    @case(\App\Models\Company::STATUS_REJECTED)

                        <div class="alert alert-danger mb-0">

                            <h5 class="mb-2">

                                <i class="fa-solid fa-circle-xmark me-2"></i>

                                Фирмената регистрация е отхвърлена

                            </h5>

                            <p class="mb-2">
                                Регистрацията на фирма
                                <strong>{{ Auth::user()->company->company_name }}</strong>
                                не е одобрена от нашия екип.
                            </p>

                            <p class="mb-0">
                                За повече информация относно причината за
                                отказа или възможността за повторно разглеждане,
                                моля, свържете се с нас.
                            </p>

                        </div>

                        @break

                    @default

                        <div class="alert alert-secondary mb-0">

                            Статусът на Вашата фирмена регистрация е неизвестен.
                            Моля, свържете се с нашия екип.

                        </div>

                @endswitch

            </div>

        @else

            <!-- Regular customer account -->
            <div class="col-12">

                <div class="alert alert-info mb-0">

                    <h5 class="mb-2">

                        <i class="fa-solid fa-user me-2"></i>

                        Потребителски профил

                    </h5>

                    <p class="mb-0">
                        Вие сте регистрирани в сайта като потребител.
                        Можете да разглеждате нашите продукти, да правите
                        поръчки, да проследявате техния статус и да
                        управлявате личните си данни.
                    </p>

                </div>

            </div>

        @endif

        <!-- My orders -->
        <div class="col-md-6">

            <div class="category-card h-100">

                <div class="category-card__header">

                    <div class="d-flex align-items-center gap-3">

                        <div class="category-tree-icon">
                            <i class="fa-solid fa-bag-shopping"></i>
                        </div>

                        <h4 class="mb-0">Моите поръчки</h4>

                    </div>

                </div>

                <div class="category-card__body">

                    <p class="text-muted">
                        Прегледайте историята на Вашите поръчки
                        и проследете техния актуален статус.
                    </p>

                    <a href="{{ route('dashboard.orders.index') }}"
                        class="btn btn-primary rounded-pill">

                        Вижте поръчките

                        <i class="fa-solid fa-arrow-right ms-2"></i>

                    </a>

                </div>

            </div>

        </div>

        <!-- My profile -->
        <div class="col-md-6">

            <div class="category-card h-100">

                <div class="category-card__header">

                    <div class="d-flex align-items-center gap-3">

                        <div class="category-tree-icon">
                            <i class="fa-solid fa-user-gear"></i>
                        </div>

                        <h4 class="mb-0">Моят профил</h4>

                    </div>

                </div>

                <div class="category-card__body">

                    <p class="text-muted">
                        Управлявайте личните си данни, имейл адреса
                        и паролата на Вашия потребителски профил.
                    </p>

                    <a href="{{ route('profile.edit') }}"
                        class="btn btn-primary rounded-pill">

                        Настройки на профила

                        <i class="fa-solid fa-arrow-right ms-2"></i>

                    </a>

                </div>

            </div>

        </div>

    </div>

</x-backend>
