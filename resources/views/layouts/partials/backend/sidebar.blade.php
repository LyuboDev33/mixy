<aside class="dashboard-sidebar bg-white">

    <div class="dashboard-sidebar__header">
        <a href="{{ route('dashboard') }}" class="dashboard-sidebar__logo">
            <x-logo width="250" />
        </a>

        <button type="button" class="dashboard-sidebar__close" data-sidebar-close aria-label="Затвори">
            <i class="fa fa-times"></i>
        </button>
    </div>

    <nav class="dashboard-sidebar__nav">
        <ul>

            <li>
                <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'is-active' : '' }}">
                    <i class="fa fa-home"></i>
                    <span>Табло за управление</span>
                </a>
            </li>

            @if ($isAdmin)
                {{-- Admin Section --}}
                <li class="px-3">
                    <hr class="my-3">

                    <h3 class="fs-6 fw-bold text-muted text-uppercase mb-3">
                        Администрация
                    </h3>
                </li>

                <li>
                    <a href="{{ route('admin.companies.index') }}"
                        class="{{ request()->routeIs('admin.companies.*') ? 'is-active' : '' }}">
                        <i class="fa-solid fa-building"></i>
                        <span>Компании</span>
                    </a>
                </li>

                <li>
                    <a href="{{ route('admin.orders.index') }}"
                        class="{{ request()->routeIs('admin.orders.*') ? 'is-active' : '' }}">
                        <i class="fa-solid fa-bag-shopping"></i>
                        <span>Поръчки</span>
                    </a>
                </li>

                <li>
                    <a href="{{ route('admin.category.index') }}"
                        class="{{ request()->routeIs('admin.category.*') ? 'is-active' : '' }}">
                        <i class="fa-solid fa-boxes-stacked"></i>
                        <span>Категории</span>
                    </a>
                </li>

                <li>
                    <a href="{{ route('admin.attributes.index') }}"
                        class="{{ request()->routeIs('admin.attributes.*') ? 'is-active' : '' }}">
                        <i class="fa-solid fa-boxes-packing"></i>
                        <span>Продуктови атрибути</span>
                    </a>
                </li>

                <li>
                    <a href="{{ route('admin.products.index') }}"
                        class="{{ request()->routeIs('admin.products.*') ? 'is-active' : '' }}">
                        <i class="fa-solid fa-dolly"></i>
                        <span>Продукти</span>
                    </a>
                </li>

                <li>
                    <a href="{{ route('admin.promocodes.index') }}"
                        class="{{ request()->routeIs('admin.promocodes.*') ? 'is-active' : '' }}">
                        <i class="fa-solid fa-percent"></i>
                        <span>Промо кодове</span>
                    </a>
                </li>
            @endif

            @if ($isB2BClient)
                {{-- B2B Section --}}
                <li class="px-3">
                    <hr class="my-3">

                    <h3 class="fs-6 fw-bold text-muted text-uppercase mb-3">
                        Бизнес клиенти
                    </h3>
                </li>

                <li>
                    <a href="{{ route('dashboard.orders.index') }}"
                        class="{{ request()->routeIs('dashboard.orders.*') ? 'is-active' : '' }}">
                        <i class="fa-solid fa-cart-shopping"></i>
                        <span>Вашите поръчки</span>
                    </a>
                </li>
            @endif

            {{-- Account Section --}}
            <li class="px-3">
                <hr class="my-3">

                <h3 class="fs-6 fw-bold text-muted text-uppercase mb-3">
                    Моят акаунт
                </h3>
            </li>

            <li>
                <a href="{{ route('profile.edit') }}"
                    class="{{ request()->routeIs('profile.edit') ? 'is-active' : '' }}">
                    <i class="fa-solid fa-user"></i>
                    <span>Профил</span>
                </a>
            </li>

        </ul>
    </nav>

</aside>
