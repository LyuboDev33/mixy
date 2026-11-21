<x-frontend>
    @section('SEO')
        <title>Онлайн магазин | Mixy</title>
        <meta name="description" content="Разгледайте продуктите, кашоните и опаковките в онлайн магазина на Mixy.">
        <meta name="robots" content="index,follow,max-image-preview:large">
        <link rel="canonical" href="{{ url()->current() }}">
        <meta property="og:locale" content="bg_BG">
        <meta property="og:type" content="website">
        <meta property="og:site_name" content="Mixy">
        <meta property="og:title" content="Онлайн магазин | Mixy">
        <meta property="og:description" content="Кашони и опаковки от велпапе.">
        <meta property="og:url" content="{{ url()->current() }}">
        <meta name="twitter:card" content="summary_large_image">
        <link href="/assets/css/tom-select.css" rel="stylesheet">
    @endsection

    <!-- component: electronics/page-header -->
    <section class="ars-es-pagehead">
        <div class="ars-container">
            <nav class="ars-breadcrumb ars-es-crumbs" aria-label="Breadcrumb">
                <ol>
                    <li><a href="index.html">Home</a></li>
                    <li aria-current="page">Shop</li>
                </ol>
            </nav>
            <h1>Shop All Products</h1>
            <p>Headphones, wearables, laptops, cameras and more – genuine products with a 2-year Arshan warranty.</p>
        </div>
    </section>

    <!-- Catalog -->
    <section class="ars-es-section ars-es-section--top " aria-label="Products">
        <div class="ars-container">
            <div class="ars-shop ars-es-shop" data-es-catalog data-per-page="9">
                {{-- Mixy sidebar: keep the original drawer hooks and styling. --}}
                <aside class="ars-filters ars-es-filters mixy-filters" id="ars-shop-filters"
                    aria-label="Категории и филтри">
                    <div class="ars-filters__head">
                        <strong>Категории и филтри</strong>
                        <button type="button" class="ars-icon-btn" data-ar-drawer-close aria-label="Затвори филтрите">
                            <i class="ars-core-icon ars-icon ars-i-close" aria-hidden="true"></i>
                        </button>
                    </div>

                    {{-- The existing Mixy drawer works unchanged. This GET form uses Yukon's filter slugs. --}}
                    <form method="GET" action="{{ url()->current() }}" class="mixy-filter-form">
                        <div class="ars-es-filter-search">
                            <label class="ars-visually-hidden" for="mixy-shop-search">Търси продукти</label>
                            <div class="ars-input-group">
                                <i class="ars-core-icon ars-icon ars-i-search" aria-hidden="true"></i>
                                <input class="ars-input" id="mixy-shop-search" name="q" type="search"
                                    value="{{ request('q') }}" placeholder="Търси продукти..." autocomplete="off">
                            </div>
                        </div>

                        <details class="ars-filter ars-es-filter mixy-filter-section" open>
                            <summary>Категории <i class="ars-core-icon ars-icon ars-i-chevron-down"
                                    aria-hidden="true"></i></summary>
                            <div class="ars-filter__body">
                                <a href="{{ route('shop.index') }}"
                                    class="mixy-category-all {{ $category ? '' : 'is-active' }}">
                                    Всички продукти
                                </a>
                                <ul class="mixy-category-tree">
                                    @foreach ($categoriesTree as $node)
                                        @include('Frontend.shop.partials.category-tree', [
                                            'node' => $node,
                                            'activeSlug' => $category?->slug,
                                        ])
                                    @endforeach
                                </ul>
                            </div>
                        </details>

                        <hr>

                        <h3>Филтри</h3>

                        {{-- Each attribute from the controller is a collapsible filter. --}}
                        @foreach ($filters as $filter)
                            <details class="ars-filter ars-es-filter mixy-filter-section mixy-attribute"
                                @if (request()->filled($filter['slug'])) open @endif>
                                <summary>
                                    <span>{{ $filter['name'] }}</span>
                                    <i class="ars-core-icon ars-icon ars-i-chevron-down" aria-hidden="true"></i>
                                </summary>
                                <div class="ars-filter__body">
                                    <label class="mixy-filter-label" for="mixy-filter-{{ $loop->index }}">
                                        {{ $filter['name'] }}
                                    </label>
                                    <select id="mixy-filter-{{ $loop->index }}" name="{{ $filter['slug'] }}"
                                        class="ars-select mixy-filter-select">
                                        <option value="">Всички</option>
                                        @foreach ($filter['values'] as $value)
                                            <option value="{{ $value['slug'] }}" @selected((string) request($filter['slug']) === (string) $value['slug'])>
                                                {{ $value['name'] }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </details>
                        @endforeach

                        {{-- @if (collect($filters)->contains(fn($filter) => request()->filled($filter['slug'])))
                            <div class="mixy-active-filters" aria-label="Приложени филтри">

                                <div class="mixy-active-filters__heading">
                                    <strong>Приложени филтри</strong>
                                    <a href="{{ url()->current() }}">Изчисти всички</a>
                                </div>

                                <div class="mixy-active-filters__chips">

                                    @foreach ($filters as $filter)
                                        @if (request()->filled($filter['slug']))
                                            <a class="mixy-filter-chip"
                                                href="{{ request()->fullUrlWithoutQuery([$filter['slug'], 'page']) }}">
                                                {{ $filter['name'] }}:
                                                {{ collect($filter['values'])->firstWhere('slug', request($filter['slug']))['name'] ?? request($filter['slug']) }}

                                                <span aria-hidden="true">×</span>
                                            </a>
                                        @endif
                                    @endforeach

                                </div>

                            </div>
                        @endif --}}

                        <div class="mixy-filter-actions">
                            <button type="submit" class="ars-btn ars-es-btn-primary mixy-filter-apply">
                                <i class="fa-solid fa-sliders" aria-hidden="true"></i> Приложи филтрите
                            </button>
                            <a href="{{ url()->current() }}"
                                class="ars-btn ars-es-btn-outline mixy-filter-clear">Изчисти</a>
                        </div>
                    </form>

                    {{-- Keep the existing mobile drawer close hook. --}}
                    <div class="ars-filters__actions mixy-filter-mobile-actions">
                        <button type="button" class="ars-btn ars-es-btn-primary" data-ar-drawer-close>Затвори</button>
                    </div>
                </aside>
                <div class="ars-es-shop__main">

                    <div class="ars-toolbar ars-es-toolbar">

                        <!-- Toolbar top -->
                        <div class="mixy-toolbar-top">

                            <!-- Open filters -->
                            <button type="button" class="ars-btn ars-es-btn-outline ars-filter-open d-md-none"
                                data-ar-drawer-open="ars-shop-filters">
                                <span class="ars-es-ico ars-es-ico--filter" aria-hidden="true"></span>
                                Филтри
                            </button>

                            @if ($products->hasPages())
                                <div class="catalog-pagination">
                                    {{ $products->onEachSide(1)->withQueryString()->links() }}
                                </div>
                            @endif

                        </div>



                        <!-- Breadcrumbs -->
                        @include('Frontend.shop.partials.breadcrumb', [
                            'breadcrumbs' => $breadcrumbs ?? 0,
                        ])

                        <!-- Applied filters -->
                        @if (collect($filters)->contains(fn($filter) => request()->filled($filter['slug'])))

                            <div class="mixy-active-filters" aria-label="Приложени филтри">

                                <div class="mixy-active-filters__heading">
                                    <strong>Приложени филтри</strong>

                                    <a href="{{ url()->current() }}">
                                        Изчисти всички
                                    </a>
                                </div>

                                <div class="mixy-active-filters__chips">

                                    @foreach ($filters as $filter)
                                        @if (request()->filled($filter['slug']))
                                            <a class="mixy-filter-chip"
                                                href="{{ request()->fullUrlWithoutQuery([$filter['slug'], 'page']) }}">
                                                <span>
                                                    {{ $filter['name'] }}:
                                                    {{ collect($filter['values'])->firstWhere('slug', request($filter['slug']))['name'] ?? request($filter['slug']) }}
                                                </span>

                                                <span aria-hidden="true">×</span>
                                            </a>
                                        @endif
                                    @endforeach

                                </div>

                            </div>

                        @endif

                    </div>
                    <div class="ars-chips" data-es-chips></div>

                    <div class="ars-es-grid ars-es-grid--3">

                        @forelse ($products as $product)
                            <article class="ars-product ars-es-card">

                                <div class="ars-es-card__media">

                                    <a class="ars-es-card__thumb" href="{{ route('shop.show', $product->slug) }}"
                                        tabindex="-1" aria-hidden="true">
                                        <img src="{{ $product->main_image
                                            ? asset('assets/images/products/' . $product->main_image)
                                            : asset('assets/images/shop/shop-product-1-1.jpg') }}"
                                            alt="{{ $product->name }}" width="600" height="450" loading="lazy"
                                            decoding="async">
                                    </a>


                                    <div class="ars-es-card__badges">

                                        <!-- Discount: regular customers only -->
                                        @if (!$isB2BClient && $product->discount > 0)
                                            <span class="ars-es-badge ars-es-badge--sale">
                                                −{{ $product->discount }}%
                                            </span>
                                        @endif

                                        <!-- Out of stock -->
                                        @if ($product->stock <= 0)
                                            <span class="ars-es-badge ars-es-badge--sale">
                                                Изчерпан
                                            </span>
                                        @endif

                                        <!-- B2B customer -->
                                        @if ($isB2BClient)
                                            <span class="ars-es-badge ars-es-badge--new">
                                                B2B
                                            </span>
                                        @endif

                                    </div>


                                    <div class="ars-es-card__tools">

                                        <!-- View product -->
                                        <a class="ars-es-tool" href="{{ route('shop.show', $product->slug) }}"
                                            aria-label="Разгледай {{ $product->name }}">
                                            <i class="ars-core-icon ars-icon ars-i-eye" aria-hidden="true"></i>
                                        </a>

                                    </div>

                                </div>

                                <div class="ars-es-card__body">

                                    <!-- Categories -->
                                    @if ($product->categories->isNotEmpty())
                                        <span class="ars-es-card__cat">
                                            {{ $product->categories->pluck('name')->join(' > ') }}
                                        </span>
                                    @endif

                                    <!-- Product title -->
                                    <h3 class="ars-es-card__title">

                                        <a href="{{ route('shop.show', $product->slug) }}">
                                            {{ $product->name }}
                                        </a>

                                    </h3>

                                    <!-- SKU -->
                                    @if ($product->sku)
                                        <span class="ars-es-card__sku">
                                            Арт. № {{ $product->sku }}
                                        </span>
                                    @endif

                                    <div class="ars-es-card__foot">

                                        <span class="ars-price ars-es-price">

                                            @if ($isB2BClient)
                                                <!-- B2B PRICE — NO DISCOUNT -->
                                                <ins>
                                                    <span class="text-black">
                                                        <u>B2B цена</u>
                                                    </span>

                                                    {{ number_format($product->retailer_price, 2, ',', ' ') }} €
                                                </ins>
                                            @elseif ($product->discount > 0)
                                                <!-- REGULAR PRICE WITH DISCOUNT -->
                                                <ins>
                                                    <span class="ars-visually-hidden">
                                                        Цена с отстъпка
                                                    </span>

                                                    {{ number_format($product->price * (1 - $product->discount / 100), 2, ',', ' ') }}
                                                    €
                                                </ins>

                                                <!-- ORIGINAL PRICE -->
                                                <del>
                                                    <span class="ars-visually-hidden">
                                                        Редовна цена
                                                    </span>

                                                    {{ number_format($product->price, 2, ',', ' ') }} €
                                                </del>
                                            @else
                                                <!-- REGULAR PRICE WITHOUT DISCOUNT -->
                                                <ins>
                                                    <span class="ars-visually-hidden">
                                                        Цена
                                                    </span>

                                                    {{ number_format($product->price, 2, ',', ' ') }} €
                                                </ins>
                                            @endif

                                        </span>

                                        <!-- Add to cart -->
                                        @if ($product->stock > 0)
                                            <button type="button" class="ars-es-add"
                                                data-product-id="{{ $product->id }}"
                                                aria-label="Добави {{ $product->name }} в количката">

                                                <span class="ars-es-ico ars-es-ico--cart" aria-hidden="true"></span>

                                                <span class="ars-es-add__label">
                                                    Добави
                                                </span>

                                            </button>
                                        @else
                                            <a href="{{ route('shop.show', $product->slug) }}" class="ars-es-add"
                                                aria-label="Разгледай {{ $product->name }}">

                                                <span class="ars-es-ico ars-es-ico--cart" aria-hidden="true"></span>

                                                <span class="ars-es-add__label">
                                                    Разгледай
                                                </span>

                                            </a>
                                        @endif

                                    </div>

                                </div>

                            </article>

                        @empty

                            <!-- =====================================
             NO PRODUCTS FOUND
             ===================================== -->

                            <div class="ars-shop-empty">

                                <h3>
                                    Няма намерени продукти
                                </h3>

                                <p>
                                    {{ $category ? 'Няма налични продукти с избраните филтри.' : 'Все още няма налични продукти.' }}
                                </p>

                                <a href="{{ route('shop.index') }}" class="ars-btn ars-es-btn-primary">
                                    Покажи всички продукти
                                </a>

                            </div>
                        @endforelse

                    </div>

                    <div class="ars-empty ars-es-empty" data-es-catalog-empty hidden>
                        <span class="ars-es-empty__ico"><span class="ars-es-ico ars-es-ico--search"
                                aria-hidden="true"></span></span><strong>No products match your filters</strong>
                        <p>Try a different keyword, widen the price range or clear a filter.</p>
                        <button type="button" class="ars-btn ars-es-btn-primary" data-es-filter-reset>Clear all
                            filters</button>
                    </div>
                    <nav class="ars-pagination ars-es-pagination" data-es-pagination aria-label="Product pages">
                    </nav>
                </div>
            </div>
        </div>
    </section>
    <!-- component: electronics/benefits -->
    <section class="ars-es-section ars-es-section--flush ars-es-section--pb" aria-label="Why shop with Arshan">
        <div class="ars-container">
            <ul class="ars-es-benefits">
                <li class="ars-es-benefit"><span class="ars-es-benefit__ico"><span
                            class="ars-es-ico ars-es-ico--shipping"
                            aria-hidden="true"></span></span><span><strong>Free Shipping</strong><small>On orders over
                            $99</small></span></li>
                <li class="ars-es-benefit"><span class="ars-es-benefit__ico"><span
                            class="ars-es-ico ars-es-ico--return" aria-hidden="true"></span></span><span><strong>Easy
                            Returns</strong><small>30 days money
                            back</small></span></li>
                <li class="ars-es-benefit"><span class="ars-es-benefit__ico"><span
                            class="ars-es-ico ars-es-ico--payment"
                            aria-hidden="true"></span></span><span><strong>Secure Payment</strong><small>100% secure
                            checkout</small></span></li>
                <li class="ars-es-benefit"><span class="ars-es-benefit__ico"><span
                            class="ars-es-ico ars-es-ico--support" aria-hidden="true"></span></span><span><strong>24/7
                            Support</strong><small>Dedicated tech
                            experts</small></span></li>
                <li class="ars-es-benefit"><span class="ars-es-benefit__ico"><span
                            class="ars-es-ico ars-es-ico--gift" aria-hidden="true"></span></span><span><strong>Member
                            Discount</strong><small>Exclusive
                            member
                            offers</small></span></li>
            </ul>
        </div>
    </section>



    <script>
        // Only category-tree behavior is added. Mixy's drawer open/close JS remains untouched.
        document.addEventListener('DOMContentLoaded', function() {
            const sidebar = document.getElementById('ars-shop-filters');
            if (!sidebar) return;
            sidebar.querySelectorAll('.mixy-category-tree').forEach(function(tree) {
                tree.querySelectorAll('.shop-category__item.active').forEach(function(active) {
                    let current = active;
                    while (current && tree.contains(current)) {
                        current.classList.add('open');
                        const button = current.querySelector(
                            ':scope > .shop-category__row > .category-toggle');
                        if (button) button.setAttribute('aria-expanded', 'true');
                        current = current.parentElement?.closest('.shop-category__item');
                    }
                });
                tree.addEventListener('click', function(event) {
                    const button = event.target.closest('.category-toggle');
                    if (!button || !tree.contains(button)) return;
                    event.preventDefault();
                    const item = button.closest('.shop-category__item');
                    const open = item.classList.toggle('open');
                    button.setAttribute('aria-expanded', String(open));
                });
            });
        });
    </script>
</x-frontend>
