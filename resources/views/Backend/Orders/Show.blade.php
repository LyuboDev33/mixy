<x-backend>

    <section class="content-main">

        <!-- Page heading -->
        <div class="content-header mb-4">

            <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">

                <div>

                    <h2 class="content-title card-title">
                        Детайли на поръчка
                    </h2>

                    <p class="text-muted mb-0">
                        Информация за поръчка №: {{ $order->order_number }}
                    </p>

                </div>

                <a href="{{ route('dashboard.orders.index') }}"
                    class="btn btn-outline-secondary rounded-pill">

                    <i class="fa-solid fa-arrow-left me-2"></i>

                    Моите поръчки

                </a>

            </div>

        </div>

        <hr>

        <!-- Order status -->
        <div class="mb-4">

            <div class="card-body">

                <h5 class="mb-3">
                    Статус на поръчката
                </h5>

                @switch($order->status)

                    @case(\App\Models\Order::STATUS_PENDING)

                        <div class="alert alert-warning mb-0">

                            <h6 class="mb-2">
                                <i class="fa-solid fa-clock me-2"></i>
                                Поръчката очаква обработка
                            </h6>

                            <p class="mb-0">
                                Вашата поръчка е получена успешно и предстои
                                да бъде обработена от нашия екип.
                            </p>

                        </div>

                        @break

                    @case(\App\Models\Order::STATUS_PROCESSING)

                        <div class="alert alert-info mb-0">

                            <h6 class="mb-2">
                                <i class="fa-solid fa-box me-2"></i>
                                Поръчката е в обработка
                            </h6>

                            <p class="mb-0">
                                Нашият екип обработва Вашата поръчка
                                и я подготвя за доставка.
                            </p>

                        </div>

                        @break

                    @case(\App\Models\Order::STATUS_DELIVERED)

                        <div class="alert alert-success mb-0">

                            <h6 class="mb-2">
                                <i class="fa-solid fa-circle-check me-2"></i>
                                Поръчката е доставена
                            </h6>

                            <p class="mb-0">
                                Вашата поръчка е успешно доставена.
                                Благодарим Ви, че избрахте нас!
                            </p>

                        </div>

                        @break

                    @case(\App\Models\Order::STATUS_CANCELLED)

                        <div class="alert alert-danger mb-0">

                            <h6 class="mb-2">
                                <i class="fa-solid fa-circle-xmark me-2"></i>
                                Поръчката е отказана
                            </h6>

                            <p class="mb-0">
                                Вашата поръчка е отказана.
                                За повече информация можете да се
                                свържете с нашия екип.
                            </p>

                        </div>

                        @break

                    @default

                        <div class="alert alert-secondary mb-0">

                            Статус на поръчката:
                            {{ $orderStatuses[$order->status] ?? $order->status }}

                        </div>

                @endswitch

            </div>

        </div>

        <hr>

        <div class="bg-white">

            <!-- Order header -->
            <header class="card-header">

                <div class="row align-items-center">

                    <div class="col-lg-6 col-md-6 mb-lg-0 mb-3">

                        <span>

                            <i class="fa fa-calendar me-1"></i>

                            <strong>
                                {{ $order->created_at->format('d.m.Y H:i') }}
                            </strong>

                        </span>

                        <br>

                        <small class="text-muted">
                            № Поръчка: {{ $order->order_number }}
                        </small>

                    </div>

                    <div class="col-lg-6 col-md-6 text-md-end">

                        @switch($order->status)

                            @case(\App\Models\Order::STATUS_PENDING)

                                <span class="badge bg-warning text-dark p-2">
                                    Чакаща
                                </span>

                                @break

                            @case(\App\Models\Order::STATUS_PROCESSING)

                                <span class="badge bg-info text-dark p-2">
                                    В обработка
                                </span>

                                @break

                            @case(\App\Models\Order::STATUS_DELIVERED)

                                <span class="badge bg-success p-2">
                                    Доставена
                                </span>

                                @break

                            @case(\App\Models\Order::STATUS_CANCELLED)

                                <span class="badge bg-danger p-2">
                                    Отказана
                                </span>

                                @break

                            @default

                                <span class="badge bg-secondary p-2">
                                    {{ $order->status }}
                                </span>

                        @endswitch

                    </div>

                </div>

            </header>

            <div class="card-body">

                <!-- Order information -->
                <div class="row g-4 mt-3 order-info-wrap">

                    <!-- Customer information -->
                    <div class="col-md-4">

                        <article class="d-flex align-items-start gap-3">

                            <span class="rounded-circle bg-primary d-flex align-items-center justify-content-center flex-shrink-0"
                                style="width: 42px; height: 42px;">

                                <i class="fa fa-user text-white"></i>

                            </span>

                            <div>

                                <h6 class="mb-1">
                                    Данни за получателя
                                </h6>

                                <p class="mb-1">

                                    {{ $order->first_name }} {{ $order->last_name }}

                                    <br>

                                    {{ $order->email }}

                                    <br>

                                    {{ $order->phone }}

                                </p>

                            </div>

                        </article>

                    </div>

                    <!-- Delivery and payment information -->
                    <div class="col-md-4">

                        <article class="d-flex align-items-start gap-3">

                            <span class="rounded-circle bg-primary d-flex align-items-center justify-content-center flex-shrink-0"
                                style="width: 42px; height: 42px;">

                                <i class="fa fa-truck text-white"></i>

                            </span>

                            <div>

                                <h6 class="mb-1">
                                    Информация за поръчката
                                </h6>

                                <p class="mb-1">

                                    Доставка:

                                    @switch($order->delivery_method)

                                        @case('personal')
                                            До личен адрес
                                            @break

                                        @case('office')
                                            До офис на куриер Еконт
                                            @break

                                        @case('speedy')
                                            До офис на куриер Спиди
                                            @break

                                        @default
                                            {{ $order->delivery_method }}

                                    @endswitch

                                    <br>

                                    Плащане:

                                    @if ($order->payment_option === 'cash_on_delivery')

                                        При получаване

                                    @else

                                        {{ $order->payment_option }}

                                    @endif

                                    <br>

                                    Статус:

                                    {{ $orderStatuses[$order->status] ?? $order->status }}

                                </p>

                            </div>

                        </article>

                    </div>

                    <!-- Delivery address -->
                    <div class="col-md-4">

                        <article class="d-flex align-items-start gap-3">

                            <span class="rounded-circle bg-primary d-flex align-items-center justify-content-center flex-shrink-0"
                                style="width: 42px; height: 42px;">

                                <i class="fa fa-location-dot text-white"></i>

                            </span>

                            <div>

                                <h6 class="mb-1">
                                    Адрес за доставка
                                </h6>

                                <p class="mb-1">

                                    @if ($order->city)

                                        Град: {{ $order->city }}

                                        <br>

                                    @endif

                                    @if ($order->office_list)

                                        Офис: {{ $order->office_list }}

                                    @elseif ($order->personal_address)

                                        Адрес: {{ $order->personal_address }}

                                    @else

                                        —

                                    @endif

                                </p>

                            </div>

                        </article>

                    </div>

                </div>

                <hr>

                <div class="row g-4">

                    <!-- Ordered products -->
                    <div class="col-lg-8">

                        <h5 class="mb-3">
                            Поръчани продукти
                        </h5>

                        <div class="table-responsive">

                            <table class="table cart-table align-middle">

                                <thead>

                                    <tr>
                                        <th>Продукт</th>
                                        <th>Ед. цена</th>
                                        <th>Отстъпка</th>
                                        <th>Брой</th>
                                        <th class="text-end">Общо</th>
                                    </tr>

                                </thead>

                                <tbody>

                                    @forelse ($order->products as $product)

                                        <tr>

                                            <td>

                                                <div class="d-flex align-items-center gap-3">

                                                    @if ($product->product_image)

                                                        <div class="img-box">

                                                            <img src="{{ asset('/assets/images/products/' . $product->product_image) }}"
                                                                alt="{{ $product->product_name }}"
                                                                style="width: 55px; height: 55px; object-fit: cover; border-radius: 8px;">

                                                        </div>

                                                    @endif

                                                    <div>

                                                        <a target="_blank"
                                                            rel="noopener noreferrer"
                                                            href="{{ route('shop.show', $product->product_slug) }}">

                                                            <strong>
                                                                {{ $product->product_name }}
                                                            </strong>

                                                        </a>

                                                    </div>

                                                </div>

                                            </td>

                                            <!-- Original unit price -->
                                            <td>

                                                {{ number_format($product->price, 2) }} EUR

                                            </td>

                                            <!-- Product discount -->
                                            <td>

                                                @if ($product->discount)

                                                    <span class="text-success">
                                                        -{{ $product->discount }}%
                                                    </span>

                                                @else

                                                    <span class="text-muted">
                                                        Няма
                                                    </span>

                                                @endif

                                            </td>

                                            <!-- Quantity -->
                                            <td>

                                                {{ $product->quantity }}

                                            </td>

                                            <!-- Final product price -->
                                            <td class="text-end">

                                                <strong>

                                                    {{ number_format($product->final_price * $product->quantity, 2) }} EUR

                                                </strong>

                                            </td>

                                        </tr>

                                    @empty

                                        <tr>

                                            <td colspan="5" class="text-center py-4 text-muted">

                                                Няма налична информация за продуктите.

                                            </td>

                                        </tr>

                                    @endforelse

                                </tbody>

                            </table>

                        </div>

                        <a href="{{ route('dashboard.orders.index') }}"
                            class="btn btn-primary rounded-pill mt-3">

                            <i class="fa-solid fa-arrow-left me-2"></i>

                            Назад към поръчките

                        </a>

                    </div>

                    <!-- Payment summary -->
                    <div class="col-lg-4">

                        <div class="box shadow-sm bg-light p-4 rounded">

                            <h6 class="mb-3">

                                <i class="fa-solid fa-receipt me-2"></i>

                                Информация за плащане

                            </h6>

                            <!-- Subtotal -->
                            <div class="d-flex justify-content-between gap-2 mb-2">

                                <span>
                                    Сума на продуктите:
                                </span>

                                <strong>

                                    {{ number_format($order->subtotal, 2) }} EUR

                                </strong>

                            </div>

                            <!-- Delivery price -->
                            <div class="d-flex justify-content-between gap-2 mb-2">

                                <span>
                                    Доставка:
                                </span>

                                <strong>

                                    @if ($order->delivery_price !== null)

                                        {{ number_format($order->delivery_price, 2) }} EUR

                                    @else

                                        Не е определена

                                    @endif

                                </strong>

                            </div>

                            <!-- Promotional code -->
                            @if ($order->promo_code)

                                <div class="d-flex justify-content-between gap-2 mb-2">

                                    <span>
                                        Промо код:
                                    </span>

                                    <strong class="text-success">

                                        {{ $order->promo_code }}

                                    </strong>

                                </div>

                            @endif

                            <hr>

                            <!-- Final order total -->
                            <div class="d-flex justify-content-between align-items-center gap-2">

                                <strong>
                                    Обща сума:
                                </strong>

                                <strong class="h5 mb-0 text-success">

                                    {{ number_format($order->total, 2) }} EUR

                                </strong>

                            </div>

                            <hr>

                            <!-- Invoice information -->
                            <h6 class="mb-3">

                                <i class="fa-solid fa-file-invoice me-2"></i>

                                Фирмени данни

                            </h6>

                            @if ($order->request_invoice)

                                <div class="mb-2">

                                    <span class="text-muted">
                                        Име на фирмата:
                                    </span>

                                    <br>

                                    <strong>
                                        {{ $order->company_name }}
                                    </strong>

                                </div>

                                <div class="mb-2">

                                    <span class="text-muted">
                                        МОЛ:
                                    </span>

                                    <br>

                                    <strong>
                                        {{ $order->company_mol }}
                                    </strong>

                                </div>

                                <div class="mb-2">

                                    <span class="text-muted">
                                        Булстат / ЕИК:
                                    </span>

                                    <br>

                                    <strong>
                                        {{ $order->company_bulstat }}
                                    </strong>

                                </div>

                                <div class="mb-0">

                                    <span class="text-muted">
                                        Адрес на фирмата:
                                    </span>

                                    <br>

                                    <strong>
                                        {{ $order->company_address }}
                                    </strong>

                                </div>

                            @else

                                <p class="text-muted mb-0">
                                    Не е заявено издаване на фактура.
                                </p>

                            @endif

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>

</x-backend>
