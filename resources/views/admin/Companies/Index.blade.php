<x-backend>

    <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">

        <div>
            <h3 class="mb-2">Регистрирани фирми</h3>

            <p class="text-muted mb-0">
                Преглеждайте и управлявайте регистрациите на бизнес клиенти.
            </p>
        </div>

        <span class="badge bg-primary rounded-pill px-3 py-2">
            Общо фирми: {{ $companies->total() }}
        </span>

    </div>

    <hr>

    <section class="mt-4">

        <div class="container-fluid px-0">

            <div class="table-responsive">

                <table class="table cart-table align-middle">

                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Име на фирмата</th>
                            <th>Булстат / ЕИК</th>
                            <th>МОЛ</th>
                            <th>Потребител</th>
                            <th>Рег. по ДДС</th>
                            <th>Статус</th>
                            <th>Дата на регистрация</th>
                            <th class="text-end">Действие</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($companies as $company)

                            <tr>

                                <!-- Company ID -->
                                <td>
                                    {{ $company->id }}
                                </td>

                                <!-- Company name -->
                                <td>
                                    <strong>
                                        {{ $company->company_name }}
                                    </strong>
                                </td>

                                <!-- BULSTAT -->
                                <td>
                                    {{ $company->bulstat }}
                                </td>

                                <!-- Company representative -->
                                <td>
                                    {{ $company->mol }}
                                </td>

                                <!-- Registered user -->
                                <td>

                                    <div class="d-flex flex-column">

                                        <strong>
                                            {{ $company->user?->name ?? 'Няма потребител' }}
                                        </strong>

                                        <small class="text-muted">
                                            {{ $company->user?->email }}
                                        </small>

                                    </div>

                                </td>

                                <!-- VAT registration -->
                                <td>

                                    @if ($company->is_vat_registered)

                                        <span class="badge bg-success">
                                            Да
                                        </span>

                                    @else

                                        <span class="badge bg-secondary">
                                            Не
                                        </span>

                                    @endif

                                </td>

                                <!-- Company approval status -->
                                <td>

                                    @switch($company->status)

                                        @case(\App\Models\Company::STATUS_PENDING)

                                            <span class="badge bg-warning text-dark">
                                                <i class="fa-solid fa-clock me-1"></i>
                                                Очаква одобрение
                                            </span>

                                            @break

                                        @case(\App\Models\Company::STATUS_APPROVED)

                                            <span class="badge bg-success">
                                                <i class="fa-solid fa-circle-check me-1"></i>
                                                Одобрена
                                            </span>

                                            @break

                                        @case(\App\Models\Company::STATUS_REJECTED)

                                            <span class="badge bg-danger">
                                                <i class="fa-solid fa-circle-xmark me-1"></i>
                                                Отхвърлена
                                            </span>

                                            @break

                                        @default

                                            <span class="badge bg-secondary">
                                                Неизвестен статус
                                            </span>

                                    @endswitch

                                </td>

                                <!-- Registration date -->
                                <td>
                                    {{ $company->created_at->format('d.m.Y') }}
                                </td>

                                <!-- Actions -->
                                <td class="text-end">

                                    <a href="{{ route('admin.companies.show', $company->id) }}"
                                        class="btn btn-primary rounded-pill">

                                        <i class="fa-solid fa-eye me-1"></i>

                                        Преглед

                                    </a>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="9" class="text-center py-5">

                                    <div class="d-flex flex-column align-items-center gap-3">

                                        <i class="fa-solid fa-building fa-3x text-muted"></i>

                                        <h4 class="mb-0">
                                            Няма регистрирани фирми
                                        </h4>

                                        <p class="text-muted mb-0">
                                            Когато бизнес клиент регистрира своята фирма,
                                            тя ще се появи в този списък.
                                        </p>

                                    </div>

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            <!-- Pagination -->
            @if ($companies->hasPages())

                <div class="d-flex justify-content-center mt-4">

                    {{ $companies->links() }}

                </div>

            @endif

        </div>

    </section>

</x-backend>
