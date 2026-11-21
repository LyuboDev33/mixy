<x-frontend>
    @section('SEO')
        <title>Количка | ЮКОН ООД – Кашони и опаковки от велпапе</title>
        <meta name="description"
            content="Прегледайте избраните кашони и опаковки от велпапе в количката на ЮКОН ООД. Проверете количествата, единичните цени и стойността на поръчката.">
        <meta name="robots" content="noindex,nofollow">
        <meta name="googlebot" content="noindex,nofollow">
        <meta property="og:locale" content="bg_BG">
        <meta property="og:type" content="website">
        <meta property="og:site_name" content="ЮКОН ООД">
        <meta property="og:title" content="Количка | ЮКОН ООД">
        <meta property="og:description" content="Прегледайте продуктите, количествата и цените във вашата количка.">
        <meta name="twitter:card" content="summary">
        <meta name="twitter:title" content="Количка | ЮКОН ООД">
        <meta name="twitter:description" content="Вашата количка с кашони и опаковки от велпапе.">
        <meta name="author" content="ЮКОН ООД">
        <meta name="application-name" content="ЮКОН ООД">
    @endsection

    <!-- component: electronics/page-header -->
    <section class="ars-es-pagehead">
        <div class="ars-container">
            <nav class="ars-breadcrumb ars-es-crumbs" aria-label="Навигация">
                <ol>
                    <li>
                        <a href="{{ url('/') }}">Начало</a>
                    </li>
                    <li>
                        <a href="{{ route('shop.index') }}">Магазин</a>
                    </li>
                    <li aria-current="page">Количка</li>
                </ol>
            </nav>

            <h1>Количка</h1>
        </div>
    </section>

    <!-- Cart -->
    <section class="ars-es-section ars-es-section--top" aria-label="Вашата количка">

        <div class="ars-container">

            <ol class="ars-steps ars-es-steps">
                <li class="is-current">
                    <span>1</span>
                    Количка
                </li>
                <li>
                    <span>2</span>
                    Поръчка
                </li>
                <li>
                    <span>3</span>
                    Завършена поръчка
                </li>
            </ol>

            @if (session('success'))
                <div class="alert alert-success mb-4" role="status">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger mb-4" role="alert">
                    @foreach ($errors->all() as $error)
                        <p class="mb-1">{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <div class="ars-cart ars-es-cartpage">

                <div class="ars-es-cartpage__main">
                    <div class="ars-es-box">

                        <div class="ars-es-box__head">
                            <h2>
                                Вашите продукти
                                <span>
                                    {{ collect($products)->sum('quantity') }} бр.
                                </span>
                            </h2>

                            <a class="ars-es-link" href="{{ route('shop.index') }}">
                                <i class="ars-core-icon ars-icon ars-i-arrow-left" aria-hidden="true"></i>
                                Продължи пазаруването
                            </a>
                        </div>

                        @if (count($products))

                            <table class="ars-cart-table ars-es-cart-table">
                                <thead>
                                    <tr>
                                        <th scope="col">Продукт</th>
                                        <th scope="col">Цена</th>
                                        <th scope="col">Количество</th>
                                        <th scope="col">Общо</th>
                                        <th scope="col">
                                            <span class="ars-visually-hidden">
                                                Премахване
                                            </span>
                                        </th>
                                    </tr>
                                </thead>


                                <tbody>
                                    @foreach ($products as $key => $product)
                                        <tr data-es-line="{{ $key }}">

                                            <!-- Product -->
                                            <td>
                                                <div class="ars-line">

                                                    <a class="ars-line__img ars-es-line__img"
                                                        href="{{ route('shop.show', $product['slug']) }}">

                                                        <img src="{{ asset('assets/images/products/' . $product['image']) }}"
                                                            alt="{{ $product['name'] }}" width="600" height="450"
                                                            loading="lazy">
                                                    </a>

                                                    <div>
                                                        <span class="ars-es-card__cat">
                                                            Продукт
                                                        </span>

                                                        <h3 class="ars-line__title ars-es-line__title">
                                                            <a href="{{ route('shop.show', $product['slug']) }}">
                                                                {{ $product['name'] }}
                                                            </a>
                                                        </h3>

                                                        @if (($product['discount'] ?? 0) > 0)
                                                            <p class="ars-line__meta">
                                                                Отстъпка: {{ $product['discount'] }}%
                                                            </p>
                                                        @endif
                                                    </div>

                                                </div>
                                            </td>

                                            <!-- Price -->
                                            <td data-label="Цена">

                                                {{ number_format((float) $product['final_price'], 2, '.', ' ') }} €

                                                @if (($product['discount'] ?? 0) > 0)
                                                    <del class="ars-es-muted">
                                                        {{ number_format((float) $product['price'], 2, '.', ' ') }} €
                                                    </del>
                                                @endif

                                            </td>

                                            <!-- Quantity -->
                                            <td data-label="Количество">

                                                <!-- Decrease quantity form -->
                                                <form id="cart-minus-{{ $key }}"
                                                    action="{{ route('cart.decrease', $key) }}" method="POST">
                                                    @csrf
                                                </form>

                                                <!-- Increase quantity form -->
                                                <form id="cart-plus-{{ $key }}"
                                                    action="{{ route('product.cart.add', $key) }}" method="POST">

                                                    @csrf

                                                    <input type="hidden" name="quantity" value="1">
                                                </form>

                                                <!-- Original Arshan quantity component -->
                                                <div class="ars-qty ars-qty--sm ars-es-qty">

                                                    <!-- Minus -->
                                                    <button type="submit" form="cart-minus-{{ $key }}"
                                                        aria-label="Намали количеството на {{ $product['name'] }}">

                                                        <i class="ars-core-icon ars-icon ars-i-minus"
                                                            aria-hidden="true"></i>
                                                    </button>

                                                    <!-- Quantity -->
                                                    <input type="number" min="1"
                                                        value="{{ (int) $product['quantity'] }}"
                                                        aria-label="Количество на {{ $product['name'] }}" readonly>

                                                    <!-- Plus -->
                                                    <button type="submit" form="cart-plus-{{ $key }}"
                                                        aria-label="Увеличи количеството на {{ $product['name'] }}">

                                                        <i class="ars-core-icon ars-icon ars-i-plus"
                                                            aria-hidden="true"></i>
                                                    </button>

                                                </div>
                                            </td>

                                            <!-- Total -->
                                            <td data-label="Общо" class="ars-cart__total-cell">

                                                {{ number_format((float) $product['final_price'] * (int) $product['quantity'], 2, '.', ' ') }}
                                                €

                                            </td>

                                            <!-- Remove -->
                                            <td>

                                                <form action="{{ route('cart.remove', $key) }}" method="POST">

                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit" class="ars-es-remove"
                                                        aria-label="Премахни {{ $product['name'] }} от количката">

                                                        <i class="ars-core-icon ars-icon ars-i-close"
                                                            aria-hidden="true"></i>
                                                    </button>

                                                </form>

                                            </td>

                                        </tr>
                                    @endforeach
                                </tbody>

                            </table>

                            <div class="ars-cart__bar ars-es-cart-bar">

                                <!-- Coupon -->
                                <form class="ars-coupon ars-es-coupon">
                                    <label class="ars-visually-hidden" for="ars-es-coupon">
                                        Промокод
                                    </label>

                                    <input class="ars-input" id="ars-es-coupon" name="coupon"
                                        placeholder="Въведете промокод" autocomplete="off" >

                                    <button type="button" class="ars-btn ars-es-btn-primary" >
                                        Приложи
                                    </button>

                                    <p class="ars-coupon-msg" role="status" aria-live="polite"></p>
                                </form>

                                <!-- Clear cart -->

                            </div>
                        @else
                            <div class="ars-es-empty ars-es-empty--cart">
                                <span class="ars-es-empty__ico">
                                    <span class="ars-es-ico ars-es-ico--cart" aria-hidden="true"></span>
                                </span>

                                <strong>Вашата количка е празна</strong>

                                <p>
                                    Все още нямате добавени продукти.
                                    Разгледайте нашите кашони и опаковки
                                    от велпапе и изберете подходящите за Вас.
                                </p>

                                <a class="ars-btn ars-es-btn-primary" href="{{ route('shop.index') }}">
                                    Разгледай продуктите
                                    <i class="ars-core-icon ars-icon--arrow ars-icon ars-i-arrow"
                                        aria-hidden="true"></i>
                                </a>
                            </div>

                        @endif

                    </div>
                </div>

                <!-- Cart totals -->
                <aside class="ars-totals ars-es-totals" aria-labelledby="ars-totals-title">

                    <h2 id="ars-totals-title">Обобщение на поръчката</h2>


                    <dl>
                        <div>
                            <dt>Междинна сума</dt>
                            <dd>
                                {{ number_format((float) $subtotal, 2, '.', ' ') }}
                                €
                            </dd>
                        </div>

                        @if (session('promo_code'))
                            <div class="is-discount">
                                <dt>
                                    Промокод
                                    <small>
                                        {{ session('promo_code.promo_code_name') }}
                                    </small>
                                </dt>
                                <dd>Прилага се при поръчка</dd>
                            </div>
                        @endif

                        <div>
                            <dt>Доставка</dt>
                            <dd>Уточнява се при поръчка</dd>
                        </div>

                        <div class="ars-totals__grand">
                            <dt>Общо за продуктите</dt>
                            <dd>
                                {{ number_format((float) $subtotal, 2, '.', ' ') }}
                                €
                            </dd>
                        </div>
                    </dl>

                    @if (count($products))
                        <a class="ars-btn ars-es-btn-accent" href="{{ route('checkout') }}">
                            Продължи към поръчка
                            <i class="ars-core-icon ars-icon--arrow ars-icon ars-i-arrow" aria-hidden="true"></i>
                        </a>
                    @else
                        <a class="ars-btn ars-es-btn-accent" href="{{ route('shop.index') }}">
                            Разгледай продуктите
                            <i class="ars-core-icon ars-icon--arrow ars-icon ars-i-arrow" aria-hidden="true"></i>
                        </a>
                    @endif

                    <p class="ars-secure">
                        <i class="ars-core-icon ars-icon ars-i-lock" aria-hidden="true"></i>
                        Сигурна и защитена поръчка
                    </p>

                    <div class="ars-pay-row">
                        <span class="ars-pay-logo">VISA</span>
                        <span class="ars-pay-logo">MC</span>
                        <span class="ars-pay-logo">AMEX</span>
                        <span class="ars-pay-logo">PayPal</span>
                    </div>

                </aside>
            </div>
        </div>
    </section>

    <!-- component: electronics/benefits -->
    <section class="ars-es-section ars-es-section--flush ars-es-section--pb" aria-label="Защо да изберете ЮКОН">

        <div class="ars-container">
            <ul class="ars-es-benefits">

                <li class="ars-es-benefit">
                    <span class="ars-es-benefit__ico">
                        <span class="ars-es-ico ars-es-ico--shipping" aria-hidden="true"></span>
                    </span>
                    <span>
                        <strong>Доставка</strong>
                        <small>До адрес или офис на куриер</small>
                    </span>
                </li>

                <li class="ars-es-benefit">
                    <span class="ars-es-benefit__ico">
                        <span class="ars-es-ico ars-es-ico--return" aria-hidden="true"></span>
                    </span>
                    <span>
                        <strong>Качествени продукти</strong>
                        <small>Кашони и опаковки от велпапе</small>
                    </span>
                </li>

                <li class="ars-es-benefit">
                    <span class="ars-es-benefit__ico">
                        <span class="ars-es-ico ars-es-ico--payment" aria-hidden="true"></span>
                    </span>
                    <span>
                        <strong>Сигурна поръчка</strong>
                        <small>Защитена обработка на данните</small>
                    </span>
                </li>

                <li class="ars-es-benefit">
                    <span class="ars-es-benefit__ico">
                        <span class="ars-es-ico ars-es-ico--support" aria-hidden="true"></span>
                    </span>
                    <span>
                        <strong>Съдействие</strong>
                        <small>Помощ при избор на опаковки</small>
                    </span>
                </li>

                <li class="ars-es-benefit">
                    <span class="ars-es-benefit__ico">
                        <span class="ars-es-ico ars-es-ico--gift" aria-hidden="true"></span>
                    </span>
                    <span>
                        <strong>Бизнес клиенти</strong>
                        <small>Решения за фирми и търговци</small>
                    </span>
                </li>

            </ul>
        </div>
    </section>

</x-frontend>
