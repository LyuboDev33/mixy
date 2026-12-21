<x-frontend>
    @section('SEO')
        <title>{{ $product->name }} | ЮКОН – Картонени кутии и опаковки</title>

        <meta name="description" content="{{ strip_tags($product->description ?? '') }}">
        <meta name="robots" content="index,follow,max-image-preview:large">

        <link rel="canonical" href="{{ route('shop.show', $product->slug) }}">

        <meta property="og:locale" content="bg_BG">
        <meta property="og:type" content="product">
        <meta property="og:site_name" content="ЮКОН">
        <meta property="og:title" content="{{ $product->name }} | ЮКОН">
        <meta property="og:description" content="{{ strip_tags($product->description ?? '') }}">
        <meta property="og:url" content="{{ route('shop.show', $product->slug) }}">

        @if ($product->main_image)
            <meta property="og:image" content="{{ asset('assets/images/products/' . $product->main_image) }}">
            <meta property="og:image:alt" content="{{ $product->name }}">
        @endif

        <meta name="twitter:card" content="summary_large_image">
        <meta name="twitter:title" content="{{ $product->name }} | ЮКОН">
        <meta name="twitter:description" content="{{ strip_tags($product->description ?? '') }}">

        @if ($product->main_image)
            <meta name="twitter:image" content="{{ asset('assets/images/products/' . $product->main_image) }}">
        @endif
    @endsection


    {{-- <section class="ars-es-pagehead ars-es-pagehead--slim">
        <div class="ars-container">
            <nav class="ars-breadcrumb ars-es-crumbs" aria-label="Навигация">
                <ol>
                    <li><a href="{{ url('/') }}">Начало</a></li>
                    <li><a href="{{ route('shop.index') }}">Магазин</a></li>
                    @if ($product->categories->isNotEmpty())
                        <li>{{ $product->categories->first()->name }}</li>
                    @endif
                    <li aria-current="page">{{ $product->name }}</li>
                </ol>
            </nav>
        </div>
    </section> --}}

    <!-- Single product -->
    <section class="ars-es-section ars-es-section--top" aria-label="Продукт">
        <div class="ars-container">
            <div class="ars-single ars-es-single">
                <div role="region" class="ars-gallery ars-es-gallery" data-ar-gallery tabindex="0"
                    aria-label="Снимки на продукта, използвайте стрелките за навигация">
                    <div class="ars-gallery__thumbs" data-es-gallery-thumbs="">
                        @foreach ($galleryImages as $image)
                            <button type="button" class="ars-gallery__thumb" data-ar-gallery-thumb=""
                                data-src="{{ $image }}" data-alt="{{ $product->name }}"
                                aria-current="{{ $loop->first ? 'true' : 'false' }}"
                                aria-label="Покажи снимка {{ $loop->iteration }}"><img src="{{ $image }}"
                                    alt="{{ $product->name }}" width="600" height="450" loading="lazy"></button>
                        @endforeach
                    </div>
                    <div class="ars-gallery__main" data-ar-gallery-main="">
                        @if (!$isB2BClient && (float) $product->discount > 0)
                            <span class="ars-gallery__badge" data-es-single-badge=""><span
                                    class="ars-es-badge ars-es-badge--deal">-{{ (float) $product->discount }}%</span></span>
                        @endif
                        @if ($galleryImages->isNotEmpty())
                            <img src="{{ $galleryImages->first() }}" alt="{{ $product->name }}" width="1200"
                                height="900" fetchpriority="high">
                        @endif
                        @if ($galleryImages->count() > 1)
                            <button type="button" class="ars-gallery__nav ars-gallery__nav--prev"
                                data-ar-gallery-prev="" aria-label="Предишна снимка">
                                <i class="ars-core-icon ars-icon ars-i-chevron-left" aria-hidden="true"></i>
                            </button>
                            <button type="button" class="ars-gallery__nav ars-gallery__nav--next"
                                data-ar-gallery-next="" aria-label="Следваща снимка">
                                <i class="ars-core-icon ars-icon ars-i-chevron-right" aria-hidden="true"></i>
                            </button>
                            <span class="ars-gallery__counter" data-ar-gallery-count="">1 /
                                {{ $galleryImages->count() }}</span>
                        @endif
                    </div>
                </div>

                <div class="ars-summary ars-es-summary" data-es-buy>
                    <span class="ars-summary__cat"
                        data-es-single-brand="">{{ $product->categories->pluck('name')->join(' · ') }}</span>
                    <h1 class="ars-summary__title ars-es-summary__title" data-es-single-name="">{{ $product->name }}
                    </h1>
                    <div class="ars-summary__rating">
                        <span class="ars-rating ars-es-rating">
                            <span class="ars-stars" role="img" aria-label="Оценките все още не са налични"></span>
                        </span>
                        <a href="#ars-tab-отзива-panel" data-es-open-отзива="">
                            <span data-es-single-отзива="">0</span>
                            отзива
                        </a>
                        <span class="ars-es-stock ars-es-stock--low"
                            data-es-single-stock="">{{ (int) $product->stock > 0 ? 'В наличност: ' . $product->stock . ' бр.' : 'Изчерпан' }}</span>
                    </div>
                    <div class="ars-summary__price" data-es-single-price="">
                        <span class="ars-price ars-es-price ars-es-price--lg">
                            @if ($isB2BClient)
                                <ins>
                                    <span class="text-black"><u>B2B цена</u></span>
                                    {{ number_format((float) $product->retailer_price, 2, ',', ' ') }} €
                                </ins>
                            @elseif ((float) $product->discount > 0)
                                <ins>
                                    <span class="ars-visually-hidden">Цена с отстъпка</span>
                                    {{ number_format((float) $product->price * (1 - (float) $product->discount / 100), 2, ',', ' ') }}
                                    €
                                </ins>
                                <del>
                                    <span class="ars-visually-hidden">Редовна цена</span>
                                    {{ number_format((float) $product->price, 2, ',', ' ') }} €
                                </del>
                            @else
                                <ins>
                                    <span class="ars-visually-hidden">Цена</span>
                                    {{ number_format((float) $product->price, 2, ',', ' ') }} €
                                </ins>
                            @endif
                        </span>
                        @if (!$isB2BClient && (float) $product->discount > 0)
                            <span class="ars-es-save">Спестявате
                                {{ number_format(((float) $product->price * (float) $product->discount) / 100, 2, ',', ' ') }}
                                €</span>
                        @endif
                    </div>
                    @if ($isB2BClient)
                        <p class="ars-line__meta" role="status">
                            В момента виждате цените като търговец на дребно (B2B).
                        </p>
                    @endif
                    <p class="ars-summary__text" data-es-single-desc="">
                        {{ \Illuminate\Support\Str::limit(strip_tags($product->description ?? ''), 220) }}</p>
                    <ul class="ars-es-summary__keys" data-es-single-keys="">
                        <li><i class="ars-core-icon ars-icon ars-i-check-thin-8" aria-hidden="true"></i>Наличност:
                            {{ $product->stock }} бр.</li>
                        <li><i class="ars-core-icon ars-icon ars-i-check-thin-8" aria-hidden="true"></i>Каталожен
                            номер: {{ $product->sku }}</li>
                        <li><i class="ars-core-icon ars-icon ars-i-check-thin-8" aria-hidden="true"></i>Категория:
                            {{ $product->categories->pluck('name')->join(', ') }}</li>
                    </ul>
                    <fieldset class="ars-option" data-ar-option="" data-es-single-colors="">
                        <legend>
                            <span>
                                Вариант:
                                <strong data-ar-option-value="">{{ $product->name }}</strong>
                            </span>
                        </legend>
                        <div class="ars-swatch-set">
                            @foreach ($product->variantParent as $parent)
                                <a class="ars-swatch ars-es-swatch" href="{{ route('shop.show', $parent->slug) }}"
                                    title="{{ $parent->name }}">{{ $parent->name }}</a>
                            @endforeach
                            <span class="ars-swatch ars-es-swatch" aria-current="page">{{ $product->name }}</span>
                            @foreach ($product->variants as $variant)
                                <a class="ars-swatch ars-es-swatch" href="{{ route('shop.show', $variant->slug) }}"
                                    title="{{ $variant->name }}">{{ $variant->name }}</a>
                            @endforeach
                        </div>
                    </fieldset>
                    <form action="{{ route('product.cart.add', $product) }}" method="POST">
                        @csrf
                        <div class="ars-buy ars-es-buy">
                            <div class="ars-qty" data-ar-qty>
                                <button type="button" data-ar-qty-step="-1" aria-label="Намали количеството">
                                    <i class="ars-core-icon ars-icon ars-i-minus" aria-hidden="true"></i>
                                </button>
                                <input type="number" name="quantity" value="{{ old('quantity', 1) }}"
                                    min="1" max="{{ $product->stock }}" aria-label="Количество" required>
                                <button type="button" data-ar-qty-step="1" aria-label="Увеличи количеството">
                                    <i class="ars-core-icon ars-icon ars-i-plus" aria-hidden="true"></i>
                                </button>
                            </div>
                            <button type="submit" class="ars-btn ars-es-btn-accent"
                                @if ((int) $product->stock < 1) disabled @endif>
                                <span class="ars-es-ico ars-es-ico--cart" aria-hidden="true"></span>
                                Добави в количката
                            </button>

                        </div>
                        @error('quantity')
                            <p role="alert">{{ $message }}</p>
                        @enderror
                    </form>
                    <div class="ars-es-summary__tools">
                        <button type="button" class="ars-es-tool ars-es-tool--text"
                            data-es-wish="{{ $product->id }}" aria-pressed="false" aria-label="Добави в любими">
                            <span class="ars-es-ico ars-es-ico--heart" aria-hidden="true"></span>
                            <span>Добави в любими</span>
                        </button>
                        <button type="button" class="ars-es-tool ars-es-tool--text"
                            data-es-compare="{{ $product->id }}" aria-pressed="false"
                            aria-label="Сравни с друг продукт">
                            <span class="ars-es-ico ars-es-ico--compare" aria-hidden="true"></span>
                            <span>Сравни</span>
                        </button>
                        <button type="button" class="ars-es-tool ars-es-tool--text" data-ar-copy
                            aria-label="Копирай линк">
                            <i class="ars-core-icon ars-icon ars-i-share-bold" aria-hidden="true"></i>
                            <span>Сподели</span>
                        </button>
                    </div>
                    <ul class="ars-es-benefits ars-es-benefits--mini">
                        <li class="ars-es-benefit">
                            <span class="ars-es-benefit__ico"><span class="ars-es-ico ars-es-ico--shipping"
                                    aria-hidden="true"></span></span>
                            <span>
                                <strong>Доставка</strong>
                                <small>До адрес или офис</small>
                            </span>
                        </li>
                        <li class="ars-es-benefit">
                            <span class="ars-es-benefit__ico"><span class="ars-es-ico ars-es-ico--return"
                                    aria-hidden="true"></span></span>
                            <span>
                                <strong>Връщане</strong>
                                <small>Съгласно условията</small>
                            </span>
                        </li>
                        <li class="ars-es-benefit">
                            <span class="ars-es-benefit__ico"><span class="ars-es-ico ars-es-ico--payment"
                                    aria-hidden="true"></span></span>
                            <span>
                                <strong>Сигурно плащане</strong>
                                <small>Защитена връзка</small>
                            </span>
                        </li>
                        <li class="ars-es-benefit">
                            <span class="ars-es-benefit__ico"><span class="ars-es-ico ars-es-ico--support"
                                    aria-hidden="true"></span></span>
                            <span>
                                <strong>Съдействие</strong>
                                <small>Свържете се с нас</small>
                            </span>
                        </li>
                    </ul>
                    <dl class="ars-es-meta">
                        <div>
                            <dt>SKU</dt>
                            <dd data-es-single-sku="">{{ $product->sku }}</dd>
                        </div>
                        <div>
                            <dt>Категория</dt>
                            <dd><span
                                    data-es-single-catlink="">{{ $product->categories->pluck('name')->join(', ') }}</span>
                            </dd>
                        </div>
                        <div>
                            <dt>Информация</dt>
                            <dd>Свържете се с нас за подробности</dd>
                        </div>
                    </dl>
                </div>
            </div>
        </div>
    </section>

    <!-- component: electronics/product-tabs (main.js tabs) -->
    <section class="ars-es-section ars-es-section--tight" aria-label="Информация за продукта">
        <div class="ars-container">
            <div class="ars-es-ptabs">
                <div class="ars-tabs__list ars-es-ptabs__list" role="tablist" aria-label="Информация за продукта">
                    <button class="ars-tabs__tab" role="tab" id="ars-tab-desc" aria-selected="true"
                        aria-controls="ars-tab-desc-panel">
                        Описание
                    </button>
                    <button class="ars-tabs__tab" role="tab" id="ars-tab-specs" aria-selected="false"
                        aria-controls="ars-tab-specs-panel" tabindex="-1">
                        Характеристики
                    </button>
                    <button class="ars-tabs__tab" role="tab" id="ars-tab-отзива" aria-selected="false"
                        aria-controls="ars-tab-отзива-panel" tabindex="-1">
                        Отзиви (примерен изглед)
                        <sup data-es-single-отзива="">214</sup>
                    </button>
                </div>
                <div class="ars-tabs__panel ars-es-ptabs__panel" role="tabpanel" id="ars-tab-desc-panel"
                    aria-labelledby="ars-tab-desc" tabindex="0">
                    <div class="ars-es-desc">
                        <div class="ars-prose ars-es-prose">
                            <h2 data-es-single-name="">{{ $product->name }}</h2>
                            <p data-es-single-desc="">
                                {{ \Illuminate\Support\Str::limit(strip_tags($product->description ?? ''), 220) }}</p>
                            <p>
                                За повече информация относно продукта и условията за доставка се свържете с нас.
                            </p>
                            <ul>
                                <li>Свържете се с нас за подробности and lifetime tech support</li>
                                <li>Проверка на наличността преди изпращане</li>
                                <li>Подробности за продукта при запитване</li>
                            </ul>
                        </div>
                        <ul class="ars-es-hls">
                            <li class="ars-es-hl"><span class="ars-es-hl__ico"><i
                                        class="ars-core-icon ars-icon ars-i-cpu-alt"
                                        aria-hidden="true"></i></span><strong>Продукт</strong><small>{{ $product->name }}</small>
                            </li>
                            <li class="ars-es-hl"><span class="ars-es-hl__ico"><i
                                        class="ars-core-icon ars-icon ars-i-battery-alt"
                                        aria-hidden="true"></i></span><strong>Категории</strong><small>{{ $product->categories->pluck('name')->join(', ') }}</small>
                            </li>
                            <li class="ars-es-hl"><span class="ars-es-hl__ico"><i
                                        class="ars-core-icon ars-icon ars-i-bolt"
                                        aria-hidden="true"></i></span><strong>Наличност</strong><small>{{ $product->stock }}
                                    бр.</small></li>
                            <li class="ars-es-hl"><span class="ars-es-hl__ico"><i
                                        class="ars-core-icon ars-icon ars-i-shield"
                                        aria-hidden="true"></i></span><strong>Цена</strong><small>{{ number_format((float) ($isB2BClient ? $product->retailer_price : $product->price * (1 - (float) $product->discount / 100)), 2, ',', ' ') }}
                                    €</small></li>
                        </ul>
                    </div>
                </div>
                <div class="ars-tabs__panel ars-es-ptabs__panel" role="tabpanel" id="ars-tab-specs-panel"
                    aria-labelledby="ars-tab-specs" tabindex="0" hidden>
                    <div class="ars-table-wrap">
                        <table class="ars-spec ars-es-spec">
                            <caption class="ars-visually-hidden">Технически характеристики</caption>
                            <tbody data-es-single-specs="">
                                <tr>
                                    <th scope="row">Продукт</th>
                                    <td>{{ $product->name }}</td>
                                </tr>
                                <tr>
                                    <th scope="row">Категории</th>
                                    <td>{{ $product->categories->pluck('name')->join(', ') }}</td>
                                </tr>
                                <tr>
                                    <th scope="row">Наличност</th>
                                    <td>{{ $product->stock }} бр.</td>
                                </tr>
                                <tr>
                                    <th scope="row">Цена</th>
                                    <td>{{ number_format((float) ($isB2BClient ? $product->retailer_price : $product->price * (1 - (float) $product->discount / 100)), 2, ',', ' ') }}
                                        €</td>
                                </tr>
                                <tr>
                                    <th scope="row">Каталожен номер</th>
                                    <td>{{ $product->sku }}</td>
                                </tr>
                                <tr>
                                    <th scope="row">Отстъпка</th>
                                    <td>{{ $product->discount ?? 0 }}%</td>
                                </tr>
                                <tr>
                                    <th scope="row">Информация</th>
                                    <td>При запитване</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="ars-tabs__panel ars-es-ptabs__panel" role="tabpanel" id="ars-tab-отзива-panel"
                    aria-labelledby="ars-tab-отзива" tabindex="0" hidden>
                    <div class="ars-отзива">
                        <div class="ars-отзива__score">
                            <strong data-es-single-rating="">0.0</strong>
                            <span class="ars-stars ars-stars--lg " aria-hidden="true"></span>
                            <p>
                                На база
                                <span data-es-single-отзива="">0</span>
                                отзива
                            </p>
                            <ul class="ars-bars">
                                <li>
                                    <span>5 ★</span>
                                    <i class="ars-u-w-82"></i>
                                    <span>82%</span>
                                </li>
                                <li>
                                    <span>4 ★</span>
                                    <i class="ars-u-w-12"></i>
                                    <span>12%</span>
                                </li>
                                <li>
                                    <span>3 ★</span>
                                    <i class="ars-u-w-4"></i>
                                    <span>4%</span>
                                </li>
                                <li>
                                    <span>2 ★</span>
                                    <i class="ars-u-w-1"></i>
                                    <span>1%</span>
                                </li>
                                <li>
                                    <span>1 ★</span>
                                    <i class="ars-u-w-1"></i>
                                    <span>1%</span>
                                </li>
                            </ul>
                        </div>
                        <div>
                            <article class="ars-review ars-es-rev">
                                <div class="ars-review__head">
                                    <span class="ars-es-avatar" aria-hidden="true">—</span>
                                    <div>
                                        <strong>Пример</strong>
                                        <small>—</small>
                                    </div>
                                    <span class="ars-stars " role="img" aria-label="Няма реални оценки"></span>
                                </div>
                                <h3 class="ars-h4">Очакваме първите отзиви</h3>
                                <p>Все още няма публикувани отзиви за този продукт.</p>
                                <span class="ars-review__verified">
                                    <i class="ars-core-icon ars-icon ars-i-check-circle-alt-4" aria-hidden="true"></i>
                                    Примерен отзив
                                </span>
                            </article>
                            <article class="ars-review ars-es-rev">
                                <div class="ars-review__head">
                                    <span class="ars-es-avatar" aria-hidden="true">—</span>
                                    <div>
                                        <strong>Пример</strong>
                                        <small>—</small>
                                    </div>
                                    <span class="ars-stars " role="img" aria-label="Няма реални оценки"></span>
                                </div>
                                <h4>Вашето мнение е важно</h4>
                                <p>Споделете впечатленията си след покупка.</p>
                                <span class="ars-review__verified">
                                    <i class="ars-core-icon ars-icon ars-i-check-circle-alt-4" aria-hidden="true"></i>
                                    Примерен отзив
                                </span>
                            </article>
                            <article class="ars-review ars-es-rev">
                                <div class="ars-review__head">
                                    <span class="ars-es-avatar" aria-hidden="true">—</span>
                                    <div>
                                        <strong>Пример</strong>
                                        <small>—</small>
                                    </div>
                                    <span class="ars-stars " role="img" aria-label="Няма реални оценки"></span>
                                </div>
                                <h4>Помогнете на другите клиенти</h4>
                                <p>
                                    Took a few days to loosen up but now very comfortable. Наличност easily lasts a week
                                    of commutes.
                                </p>
                                <span class="ars-review__verified">
                                    <i class="ars-core-icon ars-icon ars-i-check-circle-alt-4" aria-hidden="true"></i>
                                    Примерен отзив
                                </span>
                            </article>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="ars-es-section ars-es-section--tight" aria-label="Предложение">
        <div class="ars-container">
            <article class="ars-es-promocard ars-es-promocard--wide ars-es-promocard--accent ars-es-promocard--flush">
                <div class="ars-es-promocard__copy">
                    <span class="ars-es-promocard__tag">Нашите предложения</span>
                    <h2 class="ars-es-promocard__title">Открийте още продукти</h2>
                    <p class="ars-es-promocard__text">Разгледайте каталога с продукти и изберете подходящото за вас.
                    </p>
                    <a class="ars-btn ars-es-btn-accent ars-es-promocard__btn" href="{{ route('shop.index') }}">Към
                        магазина <i class="ars-core-icon ars-icon--arrow ars-icon ars-i-arrow"
                            aria-hidden="true"></i><span class="ars-visually-hidden"> продукти</span></a>
                </div>
                <div class="ars-es-promocard__media">
                    <img src="{{ asset('assets/images/products/' . $product->main_image) }}"
                        alt="{{ $product->name }}" width="1200" height="900" loading="lazy" decoding="async">
                </div>
            </article>
        </div>
    </section>

    <!-- component: electronics/related-products -->
    <section class="ars-es-section" aria-labelledby="ars-related-title">
        <div class="ars-container">
            <div class="ars-es-head">
                <div>
                    <span class="ars-es-eyebrow">Още предложения</span>
                    <h2 class="ars-es-title" id="ars-related-title">Подобни продукти</h2>
                </div>
                <a class="ars-es-link" href="{{ route('shop.index') }}">
                    Виж всички
                    <i class="ars-core-icon ars-icon ars-i-arrow" aria-hidden="true"></i>
                </a>
            </div>

            <div class="ars-es-grid ars-es-grid--4" data-ar-reveal-group="4">

                @foreach ($similarProducts as $similarProduct)
                    <article class="ars-product ars-es-card" data-es-product="{{ $similarProduct->id }}"
                        data-url="{{ route('shop.show', $similarProduct->slug) }}"
                        data-cat="{{ $similarProduct->categories->first()?->slug }}"
                        data-price="{{ $isB2BClient ? $similarProduct->retailer_price : $similarProduct->price * (1 - (float) ($similarProduct->discount ?? 0) / 100) }}"
                        data-order="{{ $loop->iteration }}">

                        <div class="ars-es-card__media">

                            <a class="ars-es-card__thumb" href="{{ route('shop.show', $similarProduct->slug) }}"
                                tabindex="-1" aria-hidden="true">

                                <img src="{{ asset('assets/images/products/' . $similarProduct->main_image) }}"
                                    sizes="(max-width: 575px) 50vw, (max-width: 1199px) 33vw, 260px"
                                    alt="{{ $similarProduct->name }}" width="600" height="450" loading="lazy"
                                    decoding="async">
                            </a>

                            @if (!$isB2BClient && (float) ($similarProduct->discount ?? 0) > 0)
                                <div class="ars-es-card__badges">
                                    <span class="ars-es-badge ars-es-badge--sale">
                                        -{{ (float) $similarProduct->discount }}%
                                    </span>
                                </div>
                            @endif

                            <div class="ars-es-card__tools">

                                <button type="button" class="ars-es-tool" data-es-wish="{{ $similarProduct->id }}"
                                    aria-pressed="false" aria-label="Добави {{ $similarProduct->name }} в любими">

                                    <span class="ars-es-ico ars-es-ico--heart" aria-hidden="true"></span>
                                </button>

                                <button type="button" class="ars-es-tool"
                                    data-es-compare="{{ $similarProduct->id }}" aria-pressed="false"
                                    aria-label="Сравни {{ $similarProduct->name }}">

                                    <span class="ars-es-ico ars-es-ico--compare" aria-hidden="true"></span>
                                </button>

                                <a class="ars-es-tool" href="{{ route('shop.show', $similarProduct->slug) }}"
                                    aria-label="Виж {{ $similarProduct->name }}">

                                    <i class="ars-core-icon ars-icon ars-i-eye" aria-hidden="true"></i>
                                </a>

                            </div>

                        </div>

                        <div class="ars-es-card__body">

                            <span class="ars-es-card__cat">
                                {{ $similarProduct->categories->first()?->name }}
                            </span>

                            <h3 class="ars-es-card__title">
                                <a href="{{ route('shop.show', $similarProduct->slug) }}">
                                    {{ $similarProduct->name }}
                                </a>
                            </h3>

                            <span class="ars-rating ars-es-rating">
                                <span class="ars-stars" role="img" aria-label="Няма оценки"></span>
                                <span class="ars-es-rating__count">(0)</span>
                            </span>

                            <div class="ars-es-card__foot">

                                <span class="ars-price ars-es-price">
                                    @if ($isB2BClient)
                                        <ins>
                                            <span class="text-black"><u>B2B цена</u></span>
                                            {{ number_format((float) $similarProduct->retailer_price, 2, ',', ' ') }} €
                                        </ins>
                                    @elseif ((float) ($similarProduct->discount ?? 0) > 0)
                                        <ins>
                                            <span class="ars-visually-hidden">Цена с отстъпка</span>
                                            {{ number_format((float) $similarProduct->price * (1 - (float) $similarProduct->discount / 100), 2, ',', ' ') }}
                                            €
                                        </ins>
                                        <del>
                                            <span class="ars-visually-hidden">Редовна цена</span>
                                            {{ number_format((float) $similarProduct->price, 2, ',', ' ') }} €
                                        </del>
                                    @else
                                        <ins>
                                            <span class="ars-visually-hidden">Цена</span>
                                            {{ number_format((float) $similarProduct->price, 2, ',', ' ') }} €
                                        </ins>
                                    @endif
                                </span>

                                <form action="{{ route('product.cart.add', $similarProduct) }}" method="POST">
                                    @csrf

                                    <input type="hidden" name="quantity" value="1">

                                    <button type="submit" class="ars-es-add"
                                        aria-label="Добави {{ $similarProduct->name }} в количката"
                                        @if ((int) $similarProduct->stock < 1) disabled @endif>

                                        <span class="ars-es-ico ars-es-ico--cart" aria-hidden="true"></span>
                                        <span class="ars-es-add__label">Добави</span>
                                    </button>
                                </form>

                            </div>

                        </div>

                    </article>
                @endforeach

            </div>

        </div>
    </section>

    <x-modal :session="session()->has('success')">
        <h3>Продуктът беше добавен в количката!</h3>

        <p class="mb-4">
            Продуктът беше добавен успешно във вашата количка.
        </p>

        <div class="d-flex flex-column gap-3 mt-4">

            <a href="{{ route('cart') }}" class="ars-btn ars-es-btn-primary">
                Към количката
            </a>

            <button type="button" class="ars-btn" data-bs-dismiss="modal">
                Продължи с пазаруването
            </button>

        </div>
    </x-modal>

    {{-- <x-modal session="success">
        <h3>Успешно!</h3>
        <p>{{ session('success') }}</p>
    </x-modal> --}}

</x-frontend>
