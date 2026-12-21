<x-backend>

    <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">

        <div>
            <h3 class="mb-2">Моите поръчки</h3>

            <p class="text-muted mb-0">
                Прегледайте историята на Вашите поръчки и проследете
                техния актуален статус.
            </p>
        </div>

        <span class="badge bg-primary rounded-pill px-3 py-2">
            Общо поръчки: {{ $orders->total() }}
        </span>

    </div>

    <hr>

    <section class="mt-4">

        <div class="container-fluid px-0">

            <div class="table-responsive">

                <table class="table cart-table align-middle">

                    <thead>
                        <tr>
                            <th>Номер на поръчка</th>
                            <th>Получател</th>
                            <th>Статус</th>
                            <th>Обща сума</th>
                            <th>Дата</th>
                            <th class="text-end">Действие</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($orders as $order)

                            <tr>

                                <!-- Order number -->
                                <td>
                                    <strong>
                                        {{ $order->order_number }}
                                    </strong>
                                </td>

                                <!-- Customer -->
                                <td>
                                    {{ $order->first_name }}
                                    {{ $order->last_name }}
                                </td>

                                <!-- Order status -->
                                <td>

                                    @switch($order->status)

                                        @case(\App\Models\Order::STATUS_PENDING)

                                            <span class="badge bg-warning text-dark">
                                                Чакаща
                                            </span>

                                            @break

                                        @case(\App\Models\Order::STATUS_PROCESSING)

                                            <span class="badge bg-info text-dark">
                                                Обработва се
                                            </span>

                                            @break

                                        @case(\App\Models\Order::STATUS_DELIVERED)

                                            <span class="badge bg-success">
                                                Доставена
                                            </span>

                                            @break

                                        @case(\App\Models\Order::STATUS_CANCELLED)

                                            <span class="badge bg-danger">
                                                Отказана
                                            </span>

                                            @break

                                        @default

                                            <span class="badge bg-secondary">
                                                {{ $order->status }}
                                            </span>

                                    @endswitch

                                </td>

                                <!-- Order total -->
                                <td>
                                    <strong>
                                        {{ number_format($order->total, 2, ',', ' ') }} €
                                    </strong>
                                </td>

                                <!-- Order date -->
                                <td>
                                    {{ $order->created_at->format('d.m.Y') }}
                                </td>

                                <!-- Actions -->
                                <td class="text-end">

                                    <a href="{{ route('dashboard.orders.show', $order->order_number) }}"
                                        class="btn btn-primary rounded-pill">

                                        <i class="fa-solid fa-eye me-1"></i>

                                        Преглед

                                    </a>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="6" class="text-center py-5">

                                    <div class="d-flex flex-column align-items-center gap-3">

                                        <i class="fa-solid fa-bag-shopping fa-3x text-muted"></i>

                                        <h4 class="mb-0">
                                            Все още нямате поръчки
                                        </h4>

                                        <p class="text-muted mb-0">
                                            След като направите своята първа поръчка,
                                            тя ще се появи тук.
                                        </p>

                                        <a href="{{ url('/') }}"
                                            class="btn btn-primary rounded-pill mt-2">

                                            <i class="fa-solid fa-cart-shopping me-1"></i>

                                            Към магазина

                                        </a>

                                    </div>

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            <!-- Pagination -->
            @if ($orders->hasPages())

                <div class="d-flex justify-content-center mt-4">

                    {{ $orders->links() }}

                </div>

            @endif

        </div>

    </section>

</x-backend>
