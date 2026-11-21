<x-frontend>

    @section('SEO')
        <title>ЮКОН ООД | Производство на кашони и опаковки от велпапе</title>
        <meta name="description"
            content="ЮКОН ООД произвежда кашони и опаковки от велпапе в Кюстендил от 1996 г. Транспортни, щанцови, каширани опаковки, дисплеи и подложки по заявка.">
        <meta name="keywords"
            content="ЮКОН ООД, производство на кашони, кашони от велпапе, опаковки от велпапе, картонени кутии, транспортни опаковки, щанцови опаковки, каширани опаковки, рекламни дисплеи, сепаратори, подложки за пица, Кюстендил">
        <meta name="robots" content="index,follow,max-image-preview:large,max-snippet:-1,max-video-preview:-1">
        <meta name="googlebot" content="index,follow,max-image-preview:large,max-snippet:-1,max-video-preview:-1">
        <link rel="canonical" href="{{ url('/') }}">
        <meta property="og:locale" content="bg_BG">
        <meta property="og:type" content="website">
        <meta property="og:site_name" content="ЮКОН ООД">
        <meta property="og:title" content="ЮКОН ООД | Кашони и опаковки от велпапе">
        <meta property="og:description"
            content="Производство на транспортни, щанцови, каширани опаковки от велпапе. ЮКОН ООД, Кюстендил — доверен опит от 1996 година.">
        <meta property="og:url" content="{{ url('/') }}">
        <meta name="twitter:card" content="summary_large_image">
        <meta name="twitter:title" content="ЮКОН ООД | Кашони и опаковки от велпапе">
        <meta name="twitter:description"
            content="Кашони, картонени кутии и опаковки от велпапе за различни продукти и приложения. Свържете се с ЮКОН ООД в Кюстендил.">
        <meta name="author" content="ЮКОН ООД">
        <meta name="application-name" content="ЮКОН ООД">
        <meta name="theme-color" content="#171717">
    @endsection




    <!-- Hero slider -->
    <section class="ars-es-hero" aria-roledescription="carousel" aria-label="Featured products">
        <div class="ars-container">
            <div class="ars-es-hero__frame" data-es-autoplay="7000">
                <div class="ars-es-hero__slides" id="ars-es-hero-slider" data-slider>
                    <div class="ars-es-hero__slide ars-es-hero__slide--audio is-active" role="group"
                        aria-roledescription="slide" aria-label="1 of 3">
                        <div class="ars-es-hero__copy">
                            <span class="ars-es-eyebrow">New Collection</span>
                            <h1 class="ars-es-hero__title">Experience<br>Next Level Sound</h1>
                            <p class="ars-es-hero__text">Premium wireless headphones with adaptive noise cancelling,
                                all-day comfort
                                and 30 hours of battery.</p>
                            <div class="ars-es-hero__actions">
                                <a class="ars-btn ars-es-btn-accent" href="product-details.html">Shop Now <i
                                        class="ars-core-icon ars-icon--arrow ars-icon ars-i-arrow"
                                        aria-hidden="true"></i></a>
                                <a class="ars-btn ars-es-btn-outline" href="shop-grid.html?cat=headphones">Explore
                                    Audio</a>
                            </div>
                            <ul class="ars-es-hero__feats">
                                <li><i class="ars-core-icon ars-icon ars-i-noise" aria-hidden="true"></i>Noise
                                    Cancelling</li>
                                <li><i class="ars-core-icon ars-icon ars-i-hires" aria-hidden="true"></i>Hi-Res Audio
                                </li>
                                <li><i class="ars-core-icon ars-icon ars-i-battery-alt" aria-hidden="true"></i>30 Hours
                                    Battery</li>
                            </ul>
                        </div>
                        <div class="ars-es-hero__visual ars-u-bgimg-bg-01-blue-soft">
                            <img class="ars-es-hero__img"
                                src="/assets_frontend/images/welcome/headphones-01-champagne.webp"
                                alt="Wave X1 ANC Wireless Headphones"
                                width="1200" height="900" decoding="async" fetchpriority="high">
                            <div class="ars-es-hero__offer"><small>Up to</small><strong>40% OFF</strong><span>On
                                    headphones</span><i></i></div>
                            <a class="ars-es-hero__chip" href="product-details.html"><span>Wave X1
                                    Headphones</span><b>$279.00</b></a>
                        </div>
                    </div>
                    <div class="ars-es-hero__slide ars-es-hero__slide--watch" role="group"
                        aria-roledescription="slide" aria-label="2 of 3">
                        <div class="ars-es-hero__copy">
                            <span class="ars-es-eyebrow">Wearables</span>
                            <h2 class="ars-es-hero__title">Smarter<br>Every Day</h2>
                            <p class="ars-es-hero__text">Track workouts, sleep and heart health with the Pulse Watch
                                Pro: dual-band
                                GPS and up to 4 days of battery.</p>
                            <div class="ars-es-hero__actions">
                                <a class="ars-btn ars-es-btn-accent" href="product-details-pulse-watch.html">Shop Now <i
                                        class="ars-core-icon ars-icon--arrow ars-icon ars-i-arrow"
                                        aria-hidden="true"></i></a>
                                <a class="ars-btn ars-es-btn-outline" href="shop-grid.html?cat=smartwatches">Explore
                                    Wearables</a>
                            </div>
                            <ul class="ars-es-hero__feats">
                                <li><svg class="ars-core-icon" aria-hidden="true" viewBox="0 0 24 24">
                                        <g>
                                            <path d="M13 2 4 14h7l-1 8 9-12h-7z" />
                                        </g>
                                    </svg>4-Day Battery</li>
                                <li><svg class="ars-core-icon" aria-hidden="true" viewBox="0 0 24 24">
                                        <g>
                                            <path d="M12 21s-7-6.2-7-11.5a7 7 0 0 1 14 0C19 14.8 12 21 12 21z" />
                                            <circle cx="12" cy="9.5" r="2.5" />
                                        </g>
                                    </svg>Dual-band GPS</li>
                                <li><svg class="ars-core-icon" aria-hidden="true" viewBox="0 0 24 24">
                                        <g>
                                            <path d="M12 3s7 7.5 7 12a7 7 0 0 1-14 0c0-4.5 7-12 7-12z" />
                                        </g>
                                    </svg>5 ATM Water Resistant</li>
                            </ul>
                        </div>
                        <div class="ars-es-hero__visual ars-u-bgimg-bg-03-orange-soft">
                            <img class="ars-es-hero__img"
                                src="/assets_frontend/images/welcome/smartwatch-01-orange.webp"
                                alt="Pulse Watch Pro 45 mm GPS" width="1200"
                                height="900" loading="lazy" decoding="async">
                            <div class="ars-es-hero__offer"><small>From</small><strong>$249</strong><span>Pulse
                                    watches</span><i></i></div>
                            <a class="ars-es-hero__chip" href="product-details-pulse-watch.html"><span>Pulse Watch
                                    Pro</span><b>$299.00</b></a>
                        </div>
                    </div>
                    <div class="ars-es-hero__slide ars-es-hero__slide--laptop" role="group"
                        aria-roledescription="slide" aria-label="3 of 3">
                        <div class="ars-es-hero__copy">
                            <span class="ars-es-eyebrow">Laptops</span>
                            <h2 class="ars-es-hero__title">Ultra-thin.<br>Seriously Fast.</h2>
                            <p class="ars-es-hero__text">The NovaBook Air 14 pairs an 8-core chip with an 18-hour
                                battery in a 1.2
                                kg aluminium body.</p>
                            <div class="ars-es-hero__actions">
                                <a class="ars-btn ars-es-btn-accent" href="product-details-novabook-air.html">Shop Now
                                    <i class="ars-core-icon ars-icon--arrow ars-icon ars-i-arrow"
                                        aria-hidden="true"></i></a>
                                <a class="ars-btn ars-es-btn-outline" href="shop-grid.html?cat=laptops">Explore
                                    Laptops</a>
                            </div>
                            <ul class="ars-es-hero__feats">
                                <li><svg class="ars-core-icon" aria-hidden="true" viewBox="0 0 24 24">
                                        <g>
                                            <rect x="6" y="6" width="12" height="12" rx="2" />
                                            <rect x="9.5" y="9.5" width="5" height="5" rx="1" />
                                            <path d="M9 2v3M15 2v3M9 19v3M15 19v3M2 9h3M2 15h3M19 9h3M19 15h3" />
                                        </g>
                                    </svg>8-Core Nova N3</li>
                                <li><svg class="ars-core-icon" aria-hidden="true" viewBox="0 0 24 24">
                                        <g>
                                            <rect x="3" y="7" width="16" height="10" rx="2" />
                                            <path d="M22 11v2M6 10v4M9.5 10v4M13 10v4" />
                                        </g>
                                    </svg>18-Hour Battery</li>
                                <li><svg class="ars-core-icon" aria-hidden="true" viewBox="0 0 24 24">
                                        <g>
                                            <path
                                                d="M12 3c.5 4.5 2.5 6.5 7 7-4.5.5-6.5 2.5-7 7-.5-4.5-2.5-6.5-7-7 4.5-.5 6.5-2.5 7-7z" />
                                        </g>
                                    </svg>2.8K 120 Hz Display</li>
                            </ul>
                        </div>
                        <div class="ars-es-hero__visual ars-u-bgimg-bg-07-lavender-blue">
                            <img class="ars-es-hero__img"
                                src="/assets_frontend/images/welcome/4d571443-fbf5-4a6f-b539-8143100b1966.jpeg"
                                alt="NovaBook Air 14&quot; Ultra-thin Laptop"
                                width="1200" height="900" loading="lazy" decoding="async">
                            <div class="ars-es-hero__offer"><small>Save</small><strong>$150</strong><span>Limited
                                    time</span><i></i>
                            </div>
                            <a class="ars-es-hero__chip" href="product-details-novabook-air.html"><span>NovaBook Air
                                    14</span><b>$1,099.00</b></a>
                        </div>
                    </div>
                </div>
                <button type="button" class="ars-es-hero__arrow ars-es-hero__arrow--prev"
                    data-slider-prev="ars-es-hero-slider" aria-label="Previous slide"><i
                        class="ars-core-icon ars-icon ars-i-chevron-left" aria-hidden="true"></i></button>
                <button type="button" class="ars-es-hero__arrow ars-es-hero__arrow--next"
                    data-slider-next="ars-es-hero-slider" aria-label="Next slide"><i
                        class="ars-core-icon ars-icon ars-i-chevron-right" aria-hidden="true"></i></button>
                <div class="ars-es-hero__dots" data-slider-dots="ars-es-hero-slider"></div>
            </div>
        </div>
    </section><!-- component: electronics/category-strip -->
    <section class="ars-es-section ars-es-section--tight" aria-label="Shop by category">
        <div class="ars-container">
            <div class="ars-es-cattiles" data-ar-reveal-group="8"><a class="ars-es-cattile"
                    href="shop-grid.html?cat=headphones">
                    <span class="ars-es-cattile__copy"><strong>Headphones</strong><small>3 products</small><span
                            class="ars-es-cattile__go">Shop Now <i class="ars-core-icon ars-icon ars-i-arrow"
                                aria-hidden="true"></i></span></span>
                    <img src="/assets_frontend/images/demos/electronics-shop/categories/cat-01-headphones-sm.webp"
                        alt="" width="600" height="400" loading="lazy">
                </a><a class="ars-es-cattile" href="shop-grid.html?cat=smartwatches">
                    <span class="ars-es-cattile__copy"><strong>Smartwatches</strong><small>2 products</small><span
                            class="ars-es-cattile__go">Shop Now <i class="ars-core-icon ars-icon ars-i-arrow"
                                aria-hidden="true"></i></span></span>
                    <img src="/assets_frontend/images/demos/electronics-shop/categories/cat-02-smartwatches-sm.webp"
                        alt="" width="600" height="399" loading="lazy">
                </a><a class="ars-es-cattile" href="shop-grid.html?cat=laptops">
                    <span class="ars-es-cattile__copy"><strong>Laptops</strong><small>2 products</small><span
                            class="ars-es-cattile__go">Shop Now <i class="ars-core-icon ars-icon ars-i-arrow"
                                aria-hidden="true"></i></span></span>
                    <img src="/assets_frontend/images/demos/electronics-shop/categories/cat-03-laptops-sm.webp"
                        alt="" width="600" height="450" loading="lazy">
                </a><a class="ars-es-cattile" href="shop-grid.html?cat=cameras">
                    <span class="ars-es-cattile__copy"><strong>Cameras</strong><small>1 product</small><span
                            class="ars-es-cattile__go">Shop Now <i class="ars-core-icon ars-icon ars-i-arrow"
                                aria-hidden="true"></i></span></span>
                    <img src="/assets_frontend/images/demos/electronics-shop/categories/cat-04-cameras-sm.webp"
                        alt="" width="600" height="338" loading="lazy">
                </a><a class="ars-es-cattile" href="shop-grid.html?cat=speakers">
                    <span class="ars-es-cattile__copy"><strong>Speakers</strong><small>1 product</small><span
                            class="ars-es-cattile__go">Shop Now <i class="ars-core-icon ars-icon ars-i-arrow"
                                aria-hidden="true"></i></span></span>
                    <img src="/assets_frontend/images/demos/electronics-shop/categories/cat-05-speakers-sm.webp"
                        alt="" width="600" height="400" loading="lazy">
                </a><a class="ars-es-cattile" href="shop-grid.html?cat=earbuds">
                    <span class="ars-es-cattile__copy"><strong>Earbuds</strong><small>1 product</small><span
                            class="ars-es-cattile__go">Shop Now <i class="ars-core-icon ars-icon ars-i-arrow"
                                aria-hidden="true"></i></span></span>
                    <img src="/assets_frontend/images/demos/electronics-shop/categories/cat-06-earbuds-sm.webp"
                        alt="" width="600" height="400" loading="lazy">
                </a><a class="ars-es-cattile" href="shop-grid.html?cat=gaming">
                    <span class="ars-es-cattile__copy"><strong>Gaming</strong><small>1 product</small><span
                            class="ars-es-cattile__go">Shop Now <i class="ars-core-icon ars-icon ars-i-arrow"
                                aria-hidden="true"></i></span></span>
                    <img src="/assets_frontend/images/demos/electronics-shop/categories/cat-07-gaming-sm.webp"
                        alt="" width="600" height="400" loading="lazy">
                </a><a class="ars-es-cattile" href="shop-grid.html?cat=accessories">
                    <span class="ars-es-cattile__copy"><strong>Accessories</strong><small>1 product</small><span
                            class="ars-es-cattile__go">Shop Now <i class="ars-core-icon ars-icon ars-i-arrow"
                                aria-hidden="true"></i></span></span>
                    <img src="/assets_frontend/images/demos/electronics-shop/categories/cat-08-accessories-sm.webp"
                        alt="" width="600" height="322" loading="lazy">
                </a></div>
        </div>
    </section><!-- component: electronics/benefits -->
    <section class="ars-es-section ars-es-section--flush " aria-label="Why shop with Arshan">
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
                            Discount</strong><small>Exclusive member
                            offers</small></span></li>
            </ul>
        </div>
    </section><!-- Featured products -->
    <section class="ars-es-section" aria-labelledby="ars-featured-title" data-ar-collection>
        <div class="ars-container">
            <div class="ars-es-head">
                <div><span class="ars-es-eyebrow">Popular Products</span>
                    <h2 class="ars-es-title" id="ars-featured-title">Featured Products</h2>
                </div>
                <div class="ars-es-tabs" role="group" aria-label="Filter featured products"><button type="button"
                        class="ars-es-tab is-active" data-ar-filter="all" aria-pressed="true">All
                        Products</button><button type="button" class="ars-es-tab" data-ar-filter="headphones"
                        aria-pressed="false">Headphones</button><button type="button" class="ars-es-tab"
                        data-ar-filter="smartwatches" aria-pressed="false">Smart Watches</button><button
                        type="button" class="ars-es-tab" data-ar-filter="laptops"
                        aria-pressed="false">Laptops</button><button type="button" class="ars-es-tab"
                        data-ar-filter="cameras" aria-pressed="false">Cameras</button><button type="button"
                        class="ars-es-tab" data-ar-filter="speakers" aria-pressed="false">Speakers</button></div>
            </div>
            <div class="ars-es-grid ars-es-grid--5">
                <article class="ars-product ars-es-card" data-es-product="wave-x1" data-url="product-details.html"
                    data-cat="headphones" data-brand="arshan-audio" data-price="279" data-rating="4.8"
                    data-order="4" data-tags="sale bestseller featured" data-ar-item data-ar-category="headphones">
                    <div class="ars-es-card__media">
                        <a class="ars-es-card__thumb" href="product-details.html" tabindex="-1"
                            aria-hidden="true"><img
                                src="/assets_frontend/images/demos/electronics-shop/products/headphones-01-champagne.webp"
                                srcset="/assets_frontend/images/demos/electronics-shop/products/headphones-01-champagne-sm.webp 600w, /assets_frontend/images/demos/electronics-shop/products/headphones-01-champagne.webp 1200w"
                                sizes="(max-width: 575px) 50vw, (max-width: 1199px) 33vw, 260px"
                                alt="Wave X1 ANC Wireless Headphones" width="600" height="450" loading="lazy"
                                decoding="async"></a>
                        <div class="ars-es-card__badges"><span class="ars-es-badge ars-es-badge--sale">−20%</span>
                        </div>
                        <div class="ars-es-card__tools"><button type="button" class="ars-es-tool"
                                data-es-wish="wave-x1" aria-pressed="false"
                                aria-label="Add Wave X1 Headphones to wishlist"><span
                                    class="ars-es-ico ars-es-ico--heart" aria-hidden="true"></span></button><button
                                type="button" class="ars-es-tool" data-es-compare="wave-x1" aria-pressed="false"
                                aria-label="Add Wave X1 Headphones to compare"><span
                                    class="ars-es-ico ars-es-ico--compare" aria-hidden="true"></span></button><a
                                class="ars-es-tool" href="product-details.html"
                                aria-label="View Wave X1 Headphones details"><i
                                    class="ars-core-icon ars-icon ars-i-eye" aria-hidden="true"></i></a></div>
                    </div>
                    <div class="ars-es-card__body">
                        <span class="ars-es-card__cat">Headphones</span>
                        <h3 class="ars-es-card__title"><a href="product-details.html">Wave X1 ANC Wireless
                                Headphones</a></h3>
                        <span class="ars-rating ars-es-rating "><span class="ars-stars ars-u-r-4-8" role="img"
                                aria-label="Rated 4.8 out of 5"></span><span
                                class="ars-es-rating__count">(128)</span></span>
                        <div class="ars-es-card__foot">
                            <span class="ars-price ars-es-price"><ins><span class="ars-visually-hidden">Sale price
                                    </span>$279.00</ins><del><span class="ars-visually-hidden">Original price
                                    </span>$349.00</del></span>
                            <button type="button" class="ars-es-add" data-es-add="wave-x1"
                                aria-label="Add Wave X1 Headphones to cart"><span class="ars-es-ico ars-es-ico--cart"
                                    aria-hidden="true"></span><span class="ars-es-add__label">Add</span></button>
                        </div>
                    </div>
                </article>
                <article class="ars-product ars-es-card" data-es-product="pulse-watch"
                    data-url="product-details-pulse-watch.html" data-cat="smartwatches" data-brand="pulse"
                    data-price="299" data-rating="4.7" data-order="5" data-tags="featured bestseller" data-ar-item
                    data-ar-category="smartwatches">
                    <div class="ars-es-card__media">
                        <a class="ars-es-card__thumb" href="product-details-pulse-watch.html" tabindex="-1"
                            aria-hidden="true"><img
                                src="/assets_frontend/images/demos/electronics-shop/products/smartwatch-01-orange.webp"
                                srcset="/assets_frontend/images/demos/electronics-shop/products/smartwatch-01-orange-sm.webp 600w, /assets_frontend/images/demos/electronics-shop/products/smartwatch-01-orange.webp 1200w"
                                sizes="(max-width: 575px) 50vw, (max-width: 1199px) 33vw, 260px"
                                alt="Pulse Watch Pro 45 mm GPS" width="600" height="450" loading="lazy"
                                decoding="async"></a>
                        <div class="ars-es-card__badges"></div>
                        <div class="ars-es-card__tools"><button type="button" class="ars-es-tool"
                                data-es-wish="pulse-watch" aria-pressed="false"
                                aria-label="Add Pulse Watch Pro to wishlist"><span
                                    class="ars-es-ico ars-es-ico--heart" aria-hidden="true"></span></button><button
                                type="button" class="ars-es-tool" data-es-compare="pulse-watch"
                                aria-pressed="false" aria-label="Add Pulse Watch Pro to compare"><span
                                    class="ars-es-ico ars-es-ico--compare" aria-hidden="true"></span></button><a
                                class="ars-es-tool" href="product-details-pulse-watch.html"
                                aria-label="View Pulse Watch Pro details"><i class="ars-core-icon ars-icon ars-i-eye"
                                    aria-hidden="true"></i></a></div>
                    </div>
                    <div class="ars-es-card__body">
                        <span class="ars-es-card__cat">Smartwatches</span>
                        <h3 class="ars-es-card__title"><a href="product-details-pulse-watch.html">Pulse Watch Pro 45
                                mm GPS</a>
                        </h3>
                        <span class="ars-rating ars-es-rating "><span class="ars-stars ars-u-r-4-7" role="img"
                                aria-label="Rated 4.7 out of 5"></span><span
                                class="ars-es-rating__count">(88)</span></span>
                        <div class="ars-es-card__foot">
                            <span class="ars-price ars-es-price"><span>$299.00</span></span>
                            <button type="button" class="ars-es-add" data-es-add="pulse-watch"
                                aria-label="Add Pulse Watch Pro to cart"><span class="ars-es-ico ars-es-ico--cart"
                                    aria-hidden="true"></span><span class="ars-es-add__label">Add</span></button>
                        </div>
                    </div>
                </article>
                <article class="ars-product ars-es-card" data-es-product="novabook-air"
                    data-url="product-details-novabook-air.html" data-cat="laptops" data-brand="nova"
                    data-price="1099" data-rating="4.8" data-order="8" data-tags="sale featured" data-ar-item
                    data-ar-category="laptops">
                    <div class="ars-es-card__media">
                        <a class="ars-es-card__thumb" href="product-details-novabook-air.html" tabindex="-1"
                            aria-hidden="true"><img
                                src="/assets_frontend/images/demos/electronics-shop/products/laptop-01-blue.webp"
                                srcset="/assets_frontend/images/demos/electronics-shop/products/laptop-01-blue-sm.webp 600w, /assets_frontend/images/demos/electronics-shop/products/laptop-01-blue.webp 1200w"
                                sizes="(max-width: 575px) 50vw, (max-width: 1199px) 33vw, 260px"
                                alt="NovaBook Air 14&quot; Ultra-thin Laptop" width="600" height="450"
                                loading="lazy" decoding="async"></a>
                        <div class="ars-es-card__badges"><span class="ars-es-badge ars-es-badge--sale">−12%</span>
                        </div>
                        <div class="ars-es-card__tools"><button type="button" class="ars-es-tool"
                                data-es-wish="novabook-air" aria-pressed="false"
                                aria-label="Add NovaBook Air 14 to wishlist"><span
                                    class="ars-es-ico ars-es-ico--heart" aria-hidden="true"></span></button><button
                                type="button" class="ars-es-tool" data-es-compare="novabook-air"
                                aria-pressed="false" aria-label="Add NovaBook Air 14 to compare"><span
                                    class="ars-es-ico ars-es-ico--compare" aria-hidden="true"></span></button><a
                                class="ars-es-tool" href="product-details-novabook-air.html"
                                aria-label="View NovaBook Air 14 details"><i class="ars-core-icon ars-icon ars-i-eye"
                                    aria-hidden="true"></i></a></div>
                    </div>
                    <div class="ars-es-card__body">
                        <span class="ars-es-card__cat">Laptops</span>
                        <h3 class="ars-es-card__title"><a href="product-details-novabook-air.html">NovaBook Air
                                14&quot;
                                Ultra-thin Laptop</a></h3>
                        <span class="ars-rating ars-es-rating "><span class="ars-stars ars-u-r-4-8" role="img"
                                aria-label="Rated 4.8 out of 5"></span><span
                                class="ars-es-rating__count">(75)</span></span>
                        <div class="ars-es-card__foot">
                            <span class="ars-price ars-es-price"><ins><span class="ars-visually-hidden">Sale price
                                    </span>$1,099.00</ins><del><span class="ars-visually-hidden">Original price
                                    </span>$1,249.00</del></span>
                            <button type="button" class="ars-es-add" data-es-add="novabook-air"
                                aria-label="Add NovaBook Air 14 to cart"><span class="ars-es-ico ars-es-ico--cart"
                                    aria-hidden="true"></span><span class="ars-es-add__label">Add</span></button>
                        </div>
                    </div>
                </article>
                <article class="ars-product ars-es-card" data-es-product="visioncam-x5"
                    data-url="product-details-visioncam-x5.html" data-cat="cameras" data-brand="vision"
                    data-price="1299" data-rating="4.8" data-order="9" data-tags="sale featured" data-ar-item
                    data-ar-category="cameras">
                    <div class="ars-es-card__media">
                        <a class="ars-es-card__thumb" href="product-details-visioncam-x5.html" tabindex="-1"
                            aria-hidden="true"><img
                                src="/assets_frontend/images/demos/electronics-shop/products/camera-01-mirrorless.webp"
                                srcset="/assets_frontend/images/demos/electronics-shop/products/camera-01-mirrorless-sm.webp 600w, /assets_frontend/images/demos/electronics-shop/products/camera-01-mirrorless.webp 1200w"
                                sizes="(max-width: 575px) 50vw, (max-width: 1199px) 33vw, 260px"
                                alt="VisionCam X5 Mirrorless Camera Kit" width="600" height="450"
                                loading="lazy" decoding="async"></a>
                        <div class="ars-es-card__badges"><span class="ars-es-badge ars-es-badge--sale">−13%</span>
                        </div>
                        <div class="ars-es-card__tools"><button type="button" class="ars-es-tool"
                                data-es-wish="visioncam-x5" aria-pressed="false"
                                aria-label="Add VisionCam X5 to wishlist"><span class="ars-es-ico ars-es-ico--heart"
                                    aria-hidden="true"></span></button><button type="button" class="ars-es-tool"
                                data-es-compare="visioncam-x5" aria-pressed="false"
                                aria-label="Add VisionCam X5 to compare"><span class="ars-es-ico ars-es-ico--compare"
                                    aria-hidden="true"></span></button><a class="ars-es-tool"
                                href="product-details-visioncam-x5.html" aria-label="View VisionCam X5 details"><i
                                    class="ars-core-icon ars-icon ars-i-eye" aria-hidden="true"></i></a></div>
                    </div>
                    <div class="ars-es-card__body">
                        <span class="ars-es-card__cat">Cameras</span>
                        <h3 class="ars-es-card__title"><a href="product-details-visioncam-x5.html">VisionCam X5
                                Mirrorless Camera
                                Kit</a></h3>
                        <span class="ars-rating ars-es-rating "><span class="ars-stars ars-u-r-4-8" role="img"
                                aria-label="Rated 4.8 out of 5"></span><span
                                class="ars-es-rating__count">(68)</span></span>
                        <div class="ars-es-card__foot">
                            <span class="ars-price ars-es-price"><ins><span class="ars-visually-hidden">Sale price
                                    </span>$1,299.00</ins><del><span class="ars-visually-hidden">Original price
                                    </span>$1,499.00</del></span>
                            <button type="button" class="ars-es-add" data-es-add="visioncam-x5"
                                aria-label="Add VisionCam X5 to cart"><span class="ars-es-ico ars-es-ico--cart"
                                    aria-hidden="true"></span><span class="ars-es-add__label">Add</span></button>
                        </div>
                    </div>
                </article>
                <article class="ars-product ars-es-card" data-es-product="boomtube-go"
                    data-url="product-details-boomtube-go.html" data-cat="speakers" data-brand="boom"
                    data-price="129" data-rating="4.6" data-order="10" data-tags="sale featured popular"
                    data-ar-item data-ar-category="speakers">
                    <div class="ars-es-card__media">
                        <a class="ars-es-card__thumb" href="product-details-boomtube-go.html" tabindex="-1"
                            aria-hidden="true"><img
                                src="/assets_frontend/images/demos/electronics-shop/products/speaker-01-charcoal.webp"
                                srcset="/assets_frontend/images/demos/electronics-shop/products/speaker-01-charcoal-sm.webp 600w, /assets_frontend/images/demos/electronics-shop/products/speaker-01-charcoal.webp 1200w"
                                sizes="(max-width: 575px) 50vw, (max-width: 1199px) 33vw, 260px"
                                alt="BoomTube Go Portable Bluetooth Speaker" width="600" height="450"
                                loading="lazy" decoding="async"></a>
                        <div class="ars-es-card__badges"><span class="ars-es-badge ars-es-badge--sale">−19%</span>
                        </div>
                        <div class="ars-es-card__tools"><button type="button" class="ars-es-tool"
                                data-es-wish="boomtube-go" aria-pressed="false"
                                aria-label="Add BoomTube Go to wishlist"><span class="ars-es-ico ars-es-ico--heart"
                                    aria-hidden="true"></span></button><button type="button" class="ars-es-tool"
                                data-es-compare="boomtube-go" aria-pressed="false"
                                aria-label="Add BoomTube Go to compare"><span class="ars-es-ico ars-es-ico--compare"
                                    aria-hidden="true"></span></button><a class="ars-es-tool"
                                href="product-details-boomtube-go.html" aria-label="View BoomTube Go details"><i
                                    class="ars-core-icon ars-icon ars-i-eye" aria-hidden="true"></i></a></div>
                    </div>
                    <div class="ars-es-card__body">
                        <span class="ars-es-card__cat">Speakers</span>
                        <h3 class="ars-es-card__title"><a href="product-details-boomtube-go.html">BoomTube Go Portable
                                Bluetooth
                                Speaker</a></h3>
                        <span class="ars-rating ars-es-rating "><span class="ars-stars ars-u-r-4-6" role="img"
                                aria-label="Rated 4.6 out of 5"></span><span
                                class="ars-es-rating__count">(112)</span></span>
                        <div class="ars-es-card__foot">
                            <span class="ars-price ars-es-price"><ins><span class="ars-visually-hidden">Sale price
                                    </span>$129.00</ins><del><span class="ars-visually-hidden">Original price
                                    </span>$159.00</del></span>
                            <button type="button" class="ars-es-add" data-es-add="boomtube-go"
                                aria-label="Add BoomTube Go to cart"><span class="ars-es-ico ars-es-ico--cart"
                                    aria-hidden="true"></span><span class="ars-es-add__label">Add</span></button>
                        </div>
                    </div>
                </article>
                <article class="ars-product ars-es-card" data-es-product="wave-studio"
                    data-url="product-details-wave-studio.html" data-cat="headphones" data-brand="arshan-audio"
                    data-price="249" data-rating="4.9" data-order="6" data-tags="sale deal popular featured"
                    data-ar-item data-ar-category="headphones">
                    <div class="ars-es-card__media">
                        <a class="ars-es-card__thumb" href="product-details-wave-studio.html" tabindex="-1"
                            aria-hidden="true"><img
                                src="/assets_frontend/images/demos/electronics-shop/products/headphones-02-black.webp"
                                srcset="/assets_frontend/images/demos/electronics-shop/products/headphones-02-black-sm.webp 600w, /assets_frontend/images/demos/electronics-shop/products/headphones-02-black.webp 1200w"
                                sizes="(max-width: 575px) 50vw, (max-width: 1199px) 33vw, 260px"
                                alt="Wave Studio Pro Headphones" width="600" height="450" loading="lazy"
                                decoding="async"></a>
                        <div class="ars-es-card__badges"><span class="ars-es-badge ars-es-badge--deal">Deal</span>
                        </div>
                        <div class="ars-es-card__tools"><button type="button" class="ars-es-tool"
                                data-es-wish="wave-studio" aria-pressed="false"
                                aria-label="Add Wave Studio Pro to wishlist"><span
                                    class="ars-es-ico ars-es-ico--heart" aria-hidden="true"></span></button><button
                                type="button" class="ars-es-tool" data-es-compare="wave-studio"
                                aria-pressed="false" aria-label="Add Wave Studio Pro to compare"><span
                                    class="ars-es-ico ars-es-ico--compare" aria-hidden="true"></span></button><a
                                class="ars-es-tool" href="product-details-wave-studio.html"
                                aria-label="View Wave Studio Pro details"><i class="ars-core-icon ars-icon ars-i-eye"
                                    aria-hidden="true"></i></a></div>
                    </div>
                    <div class="ars-es-card__body">
                        <span class="ars-es-card__cat">Headphones</span>
                        <h3 class="ars-es-card__title"><a href="product-details-wave-studio.html">Wave Studio Pro
                                Headphones</a>
                        </h3>
                        <span class="ars-rating ars-es-rating "><span class="ars-stars ars-u-r-4-9" role="img"
                                aria-label="Rated 4.9 out of 5"></span><span
                                class="ars-es-rating__count">(214)</span></span>
                        <div class="ars-es-card__foot">
                            <span class="ars-price ars-es-price"><ins><span class="ars-visually-hidden">Sale price
                                    </span>$249.00</ins><del><span class="ars-visually-hidden">Original price
                                    </span>$379.00</del></span>
                            <button type="button" class="ars-es-add" data-es-add="wave-studio"
                                aria-label="Add Wave Studio Pro to cart"><span class="ars-es-ico ars-es-ico--cart"
                                    aria-hidden="true"></span><span class="ars-es-add__label">Add</span></button>
                        </div>
                    </div>
                </article>
                <article class="ars-product ars-es-card" data-es-product="buds-pro"
                    data-url="product-details-buds-pro.html" data-cat="earbuds" data-brand="arshan-audio"
                    data-price="149" data-rating="4.6" data-order="7" data-tags="bestseller sale popular"
                    data-ar-item data-ar-category="earbuds">
                    <div class="ars-es-card__media">
                        <a class="ars-es-card__thumb" href="product-details-buds-pro.html" tabindex="-1"
                            aria-hidden="true"><img
                                src="/assets_frontend/images/demos/electronics-shop/products/earbuds-01-white.webp"
                                srcset="/assets_frontend/images/demos/electronics-shop/products/earbuds-01-white-sm.webp 600w, /assets_frontend/images/demos/electronics-shop/products/earbuds-01-white.webp 1200w"
                                sizes="(max-width: 575px) 50vw, (max-width: 1199px) 33vw, 260px"
                                alt="Arshan Buds Pro 2 True Wireless Earbuds" width="600" height="450"
                                loading="lazy" decoding="async"></a>
                        <div class="ars-es-card__badges"><span class="ars-es-badge ars-es-badge--hot">Best
                                seller</span></div>
                        <div class="ars-es-card__tools"><button type="button" class="ars-es-tool"
                                data-es-wish="buds-pro" aria-pressed="false"
                                aria-label="Add Buds Pro 2 to wishlist"><span class="ars-es-ico ars-es-ico--heart"
                                    aria-hidden="true"></span></button><button type="button" class="ars-es-tool"
                                data-es-compare="buds-pro" aria-pressed="false"
                                aria-label="Add Buds Pro 2 to compare"><span class="ars-es-ico ars-es-ico--compare"
                                    aria-hidden="true"></span></button><a class="ars-es-tool"
                                href="product-details-buds-pro.html" aria-label="View Buds Pro 2 details"><i
                                    class="ars-core-icon ars-icon ars-i-eye" aria-hidden="true"></i></a></div>
                    </div>
                    <div class="ars-es-card__body">
                        <span class="ars-es-card__cat">Earbuds</span>
                        <h3 class="ars-es-card__title"><a href="product-details-buds-pro.html">Arshan Buds Pro 2 True
                                Wireless
                                Earbuds</a></h3>
                        <span class="ars-rating ars-es-rating "><span class="ars-stars ars-u-r-4-6" role="img"
                                aria-label="Rated 4.6 out of 5"></span><span
                                class="ars-es-rating__count">(212)</span></span>
                        <div class="ars-es-card__foot">
                            <span class="ars-price ars-es-price"><ins><span class="ars-visually-hidden">Sale price
                                    </span>$149.00</ins><del><span class="ars-visually-hidden">Original price
                                    </span>$179.00</del></span>
                            <button type="button" class="ars-es-add" data-es-add="buds-pro"
                                aria-label="Add Buds Pro 2 to cart"><span class="ars-es-ico ars-es-ico--cart"
                                    aria-hidden="true"></span><span class="ars-es-add__label">Add</span></button>
                        </div>
                    </div>
                </article>
                <article class="ars-product ars-es-card" data-es-product="pulse-sport"
                    data-url="product-details-pulse-sport.html" data-cat="smartwatches" data-brand="pulse"
                    data-price="249" data-rating="4.6" data-order="2" data-tags="new sale popular" data-ar-item
                    data-ar-category="smartwatches">
                    <div class="ars-es-card__media">
                        <a class="ars-es-card__thumb" href="product-details-pulse-sport.html" tabindex="-1"
                            aria-hidden="true"><img
                                src="/assets_frontend/images/demos/electronics-shop/products/smartwatch-01-cobalt.webp"
                                srcset="/assets_frontend/images/demos/electronics-shop/products/smartwatch-01-cobalt-sm.webp 600w, /assets_frontend/images/demos/electronics-shop/products/smartwatch-01-cobalt.webp 1200w"
                                sizes="(max-width: 575px) 50vw, (max-width: 1199px) 33vw, 260px"
                                alt="Pulse Watch Sport 41 mm – Cobalt" width="600" height="450" loading="lazy"
                                decoding="async"></a>
                        <div class="ars-es-card__badges"><span class="ars-es-badge ars-es-badge--new">New</span></div>
                        <div class="ars-es-card__tools"><button type="button" class="ars-es-tool"
                                data-es-wish="pulse-sport" aria-pressed="false"
                                aria-label="Add Pulse Watch Sport to wishlist"><span
                                    class="ars-es-ico ars-es-ico--heart" aria-hidden="true"></span></button><button
                                type="button" class="ars-es-tool" data-es-compare="pulse-sport"
                                aria-pressed="false" aria-label="Add Pulse Watch Sport to compare"><span
                                    class="ars-es-ico ars-es-ico--compare" aria-hidden="true"></span></button><a
                                class="ars-es-tool" href="product-details-pulse-sport.html"
                                aria-label="View Pulse Watch Sport details"><i
                                    class="ars-core-icon ars-icon ars-i-eye" aria-hidden="true"></i></a></div>
                    </div>
                    <div class="ars-es-card__body">
                        <span class="ars-es-card__cat">Smartwatches</span>
                        <h3 class="ars-es-card__title"><a href="product-details-pulse-sport.html">Pulse Watch Sport 41
                                mm –
                                Cobalt</a></h3>
                        <span class="ars-rating ars-es-rating "><span class="ars-stars ars-u-r-4-6" role="img"
                                aria-label="Rated 4.6 out of 5"></span><span
                                class="ars-es-rating__count">(37)</span></span>
                        <div class="ars-es-card__foot">
                            <span class="ars-price ars-es-price"><ins><span class="ars-visually-hidden">Sale price
                                    </span>$249.00</ins><del><span class="ars-visually-hidden">Original price
                                    </span>$279.00</del></span>
                            <button type="button" class="ars-es-add" data-es-add="pulse-sport"
                                aria-label="Add Pulse Watch Sport to cart"><span class="ars-es-ico ars-es-ico--cart"
                                    aria-hidden="true"></span><span class="ars-es-add__label">Add</span></button>
                        </div>
                    </div>
                </article>
                <article class="ars-product ars-es-card" data-es-product="novabook-pro"
                    data-url="product-details-novabook-pro.html" data-cat="laptops" data-brand="nova"
                    data-price="1799" data-rating="4.9" data-order="3" data-tags="new popular" data-ar-item
                    data-ar-category="laptops">
                    <div class="ars-es-card__media">
                        <a class="ars-es-card__thumb" href="product-details-novabook-pro.html" tabindex="-1"
                            aria-hidden="true"><img
                                src="/assets_frontend/images/demos/electronics-shop/products/laptop-01-violet.webp"
                                srcset="/assets_frontend/images/demos/electronics-shop/products/laptop-01-violet-sm.webp 600w, /assets_frontend/images/demos/electronics-shop/products/laptop-01-violet.webp 1200w"
                                sizes="(max-width: 575px) 50vw, (max-width: 1199px) 33vw, 260px"
                                alt="NovaBook Pro 16&quot; Creator Laptop" width="600" height="450"
                                loading="lazy" decoding="async"></a>
                        <div class="ars-es-card__badges"><span class="ars-es-badge ars-es-badge--new">New</span></div>
                        <div class="ars-es-card__tools"><button type="button" class="ars-es-tool"
                                data-es-wish="novabook-pro" aria-pressed="false"
                                aria-label="Add NovaBook Pro 16 to wishlist"><span
                                    class="ars-es-ico ars-es-ico--heart" aria-hidden="true"></span></button><button
                                type="button" class="ars-es-tool" data-es-compare="novabook-pro"
                                aria-pressed="false" aria-label="Add NovaBook Pro 16 to compare"><span
                                    class="ars-es-ico ars-es-ico--compare" aria-hidden="true"></span></button><a
                                class="ars-es-tool" href="product-details-novabook-pro.html"
                                aria-label="View NovaBook Pro 16 details"><i class="ars-core-icon ars-icon ars-i-eye"
                                    aria-hidden="true"></i></a></div>
                    </div>
                    <div class="ars-es-card__body">
                        <span class="ars-es-card__cat">Laptops</span>
                        <h3 class="ars-es-card__title"><a href="product-details-novabook-pro.html">NovaBook Pro
                                16&quot; Creator
                                Laptop</a></h3>
                        <span class="ars-rating ars-es-rating "><span class="ars-stars ars-u-r-4-9" role="img"
                                aria-label="Rated 4.9 out of 5"></span><span
                                class="ars-es-rating__count">(29)</span></span>
                        <div class="ars-es-card__foot">
                            <span class="ars-price ars-es-price"><span>$1,799.00</span></span>
                            <button type="button" class="ars-es-add" data-es-add="novabook-pro"
                                aria-label="Add NovaBook Pro 16 to cart"><span class="ars-es-ico ars-es-ico--cart"
                                    aria-hidden="true"></span><span class="ars-es-add__label">Add</span></button>
                        </div>
                    </div>
                </article>
                <article class="ars-product ars-es-card" data-es-product="play-controller"
                    data-url="product-details-play-controller.html" data-cat="gaming" data-brand="arshan-play"
                    data-price="69" data-rating="4.7" data-order="11" data-tags="popular" data-ar-item
                    data-ar-category="gaming">
                    <div class="ars-es-card__media">
                        <a class="ars-es-card__thumb" href="product-details-play-controller.html" tabindex="-1"
                            aria-hidden="true"><img
                                src="/assets_frontend/images/demos/electronics-shop/products/controller-01-white.webp"
                                srcset="/assets_frontend/images/demos/electronics-shop/products/controller-01-white-sm.webp 600w, /assets_frontend/images/demos/electronics-shop/products/controller-01-white.webp 1200w"
                                sizes="(max-width: 575px) 50vw, (max-width: 1199px) 33vw, 260px"
                                alt="Arshan Play Wireless Controller" width="600" height="450" loading="lazy"
                                decoding="async"></a>
                        <div class="ars-es-card__badges"></div>
                        <div class="ars-es-card__tools"><button type="button" class="ars-es-tool"
                                data-es-wish="play-controller" aria-pressed="false"
                                aria-label="Add Play Controller to wishlist"><span
                                    class="ars-es-ico ars-es-ico--heart" aria-hidden="true"></span></button><button
                                type="button" class="ars-es-tool" data-es-compare="play-controller"
                                aria-pressed="false" aria-label="Add Play Controller to compare"><span
                                    class="ars-es-ico ars-es-ico--compare" aria-hidden="true"></span></button><a
                                class="ars-es-tool" href="product-details-play-controller.html"
                                aria-label="View Play Controller details"><i class="ars-core-icon ars-icon ars-i-eye"
                                    aria-hidden="true"></i></a></div>
                    </div>
                    <div class="ars-es-card__body">
                        <span class="ars-es-card__cat">Gaming</span>
                        <h3 class="ars-es-card__title"><a href="product-details-play-controller.html">Arshan Play
                                Wireless
                                Controller</a></h3>
                        <span class="ars-rating ars-es-rating "><span class="ars-stars ars-u-r-4-7" role="img"
                                aria-label="Rated 4.7 out of 5"></span><span
                                class="ars-es-rating__count">(156)</span></span>
                        <div class="ars-es-card__foot">
                            <span class="ars-price ars-es-price"><span>$69.00</span></span>
                            <button type="button" class="ars-es-add" data-es-add="play-controller"
                                aria-label="Add Play Controller to cart"><span class="ars-es-ico ars-es-ico--cart"
                                    aria-hidden="true"></span><span class="ars-es-add__label">Add</span></button>
                        </div>
                    </div>
                </article>
                <p class="ars-empty" data-ar-empty hidden><strong>Nothing here yet</strong>New products in this
                    category are
                    on the way.</p>
            </div>
        </div>
    </section><!-- Promo banners -->
    <!-- Promo cards -->
    <section class="ars-es-section ars-es-section--tight" aria-label="Promotions">
        <div class="ars-container ars-es-promocards" data-ar-reveal-group="2">

            <article class="ars-es-promocard">
                <div class="ars-es-promocard__copy">
                    <span class="ars-es-promocard__tag">New Arrivals</span>
                    <h2 class="ars-es-promocard__title">Power your best ideas</h2>
                    <p class="ars-es-promocard__text">Laptops and smarter workspaces</p>
                    <a class="ars-btn ars-es-btn-primary ars-es-promocard__btn" href="shop-grid.html?cat=laptops">Shop
                        Now <i class="ars-core-icon ars-icon--arrow ars-icon ars-i-arrow" aria-hidden="true"></i><span
                            class="ars-visually-hidden"> laptops</span></a>
                </div>
                <div class="ars-es-promocard__media">
                    <img src="/assets_frontend/images/demos/electronics-shop/products/laptop-01-blue.webp"
                        srcset="/assets_frontend/images/demos/electronics-shop/products/laptop-01-blue-sm.webp 600w, /assets_frontend/images/demos/electronics-shop/products/laptop-01-blue.webp 1200w"
                        sizes="(max-width: 575px) 45vw, (max-width: 991px) 40vw, 320px" alt="NovaBook Air 14 laptop"
                        width="1200" height="900" loading="lazy" decoding="async">
                </div>
            </article>

            <article class="ars-es-promocard ars-es-promocard--accent">
                <div class="ars-es-promocard__copy">
                    <span class="ars-es-promocard__tag">New Arrivals</span>
                    <h2 class="ars-es-promocard__title">Smarter every day</h2>
                    <p class="ars-es-promocard__text">Discover new wearables</p>
                    <a class="ars-btn ars-es-btn-accent ars-es-promocard__btn"
                        href="shop-grid.html?cat=smartwatches">Shop Now
                        <i class="ars-core-icon ars-icon--arrow ars-icon ars-i-arrow" aria-hidden="true"></i><span
                            class="ars-visually-hidden"> wearables</span></a>
                </div>
                <div class="ars-es-promocard__media">
                    <img src="/assets_frontend/images/demos/electronics-shop/products/smartwatch-01-orange.webp"
                        srcset="/assets_frontend/images/demos/electronics-shop/products/smartwatch-01-orange-sm.webp 600w, /assets_frontend/images/demos/electronics-shop/products/smartwatch-01-orange.webp 1200w"
                        sizes="(max-width: 575px) 45vw, (max-width: 991px) 40vw, 320px"
                        alt="Pulse Watch Pro with orange strap" width="1200" height="900" loading="lazy"
                        decoding="async">
                </div>
            </article>

        </div>
    </section><!-- component: electronics/product-rail -->
    <section class="ars-es-section ars-es-section--soft" aria-labelledby="ars-popular-title">
        <div class="ars-container">
            <div class="ars-es-head">
                <div><span class="ars-es-eyebrow">Trending Now</span>
                    <h2 class="ars-es-title" id="ars-popular-title">Most Popular This Week</h2>
                </div>
                <div class="ars-es-head__aside"><a class="ars-es-link" href="shop-grid.html?sort=rating">View All
                        <i class="ars-core-icon ars-icon ars-i-arrow" aria-hidden="true"></i></a>
                    <div class="ars-es-arrows"><button type="button" class="ars-es-arrow"
                            data-scroll-prev="ars-es-popular" aria-label="Scroll back"><i
                                class="ars-core-icon ars-icon ars-i-chevron-left"
                                aria-hidden="true"></i></button><button type="button" class="ars-es-arrow"
                            data-scroll-next="ars-es-popular" aria-label="Scroll forward"><i
                                class="ars-core-icon ars-icon ars-i-chevron-right" aria-hidden="true"></i></button>
                    </div>
                </div>
            </div>
            <div role="region" class="ars-es-rail" id="ars-es-popular" tabindex="0"
                aria-label="Most popular products, scrollable">
                <article class="ars-product ars-es-card" data-es-product="wave-studio"
                    data-url="product-details-wave-studio.html" data-cat="headphones" data-brand="arshan-audio"
                    data-price="249" data-rating="4.9" data-order="6" data-tags="sale deal popular featured">
                    <div class="ars-es-card__media">
                        <a class="ars-es-card__thumb" href="product-details-wave-studio.html" tabindex="-1"
                            aria-hidden="true"><img
                                src="/assets_frontend/images/demos/electronics-shop/products/headphones-02-black.webp"
                                srcset="/assets_frontend/images/demos/electronics-shop/products/headphones-02-black-sm.webp 600w, /assets_frontend/images/demos/electronics-shop/products/headphones-02-black.webp 1200w"
                                sizes="(max-width: 575px) 50vw, (max-width: 1199px) 33vw, 260px"
                                alt="Wave Studio Pro Headphones" width="600" height="450" loading="lazy"
                                decoding="async"></a>
                        <div class="ars-es-card__badges"><span class="ars-es-badge ars-es-badge--deal">Deal</span>
                        </div>
                        <div class="ars-es-card__tools"><button type="button" class="ars-es-tool"
                                data-es-wish="wave-studio" aria-pressed="false"
                                aria-label="Add Wave Studio Pro to wishlist"><span
                                    class="ars-es-ico ars-es-ico--heart" aria-hidden="true"></span></button><button
                                type="button" class="ars-es-tool" data-es-compare="wave-studio"
                                aria-pressed="false" aria-label="Add Wave Studio Pro to compare"><span
                                    class="ars-es-ico ars-es-ico--compare" aria-hidden="true"></span></button><a
                                class="ars-es-tool" href="product-details-wave-studio.html"
                                aria-label="View Wave Studio Pro details"><i
                                    class="ars-core-icon ars-icon ars-i-eye" aria-hidden="true"></i></a></div>
                    </div>
                    <div class="ars-es-card__body">
                        <span class="ars-es-card__cat">Headphones</span>
                        <h3 class="ars-es-card__title"><a href="product-details-wave-studio.html">Wave Studio Pro
                                Headphones</a>
                        </h3>
                        <span class="ars-rating ars-es-rating "><span class="ars-stars ars-u-r-4-9" role="img"
                                aria-label="Rated 4.9 out of 5"></span><span
                                class="ars-es-rating__count">(214)</span></span>
                        <div class="ars-es-card__foot">
                            <span class="ars-price ars-es-price"><ins><span class="ars-visually-hidden">Sale price
                                    </span>$249.00</ins><del><span class="ars-visually-hidden">Original price
                                    </span>$379.00</del></span>
                            <button type="button" class="ars-es-add" data-es-add="wave-studio"
                                aria-label="Add Wave Studio Pro to cart"><span class="ars-es-ico ars-es-ico--cart"
                                    aria-hidden="true"></span><span class="ars-es-add__label">Add</span></button>
                        </div>
                    </div>
                </article>
                <article class="ars-product ars-es-card" data-es-product="buds-pro"
                    data-url="product-details-buds-pro.html" data-cat="earbuds" data-brand="arshan-audio"
                    data-price="149" data-rating="4.6" data-order="7" data-tags="bestseller sale popular">
                    <div class="ars-es-card__media">
                        <a class="ars-es-card__thumb" href="product-details-buds-pro.html" tabindex="-1"
                            aria-hidden="true"><img
                                src="/assets_frontend/images/demos/electronics-shop/products/earbuds-01-white.webp"
                                srcset="/assets_frontend/images/demos/electronics-shop/products/earbuds-01-white-sm.webp 600w, /assets_frontend/images/demos/electronics-shop/products/earbuds-01-white.webp 1200w"
                                sizes="(max-width: 575px) 50vw, (max-width: 1199px) 33vw, 260px"
                                alt="Arshan Buds Pro 2 True Wireless Earbuds" width="600" height="450"
                                loading="lazy" decoding="async"></a>
                        <div class="ars-es-card__badges"><span class="ars-es-badge ars-es-badge--hot">Best
                                seller</span></div>
                        <div class="ars-es-card__tools"><button type="button" class="ars-es-tool"
                                data-es-wish="buds-pro" aria-pressed="false"
                                aria-label="Add Buds Pro 2 to wishlist"><span class="ars-es-ico ars-es-ico--heart"
                                    aria-hidden="true"></span></button><button type="button" class="ars-es-tool"
                                data-es-compare="buds-pro" aria-pressed="false"
                                aria-label="Add Buds Pro 2 to compare"><span class="ars-es-ico ars-es-ico--compare"
                                    aria-hidden="true"></span></button><a class="ars-es-tool"
                                href="product-details-buds-pro.html" aria-label="View Buds Pro 2 details"><i
                                    class="ars-core-icon ars-icon ars-i-eye" aria-hidden="true"></i></a></div>
                    </div>
                    <div class="ars-es-card__body">
                        <span class="ars-es-card__cat">Earbuds</span>
                        <h3 class="ars-es-card__title"><a href="product-details-buds-pro.html">Arshan Buds Pro 2
                                True Wireless
                                Earbuds</a></h3>
                        <span class="ars-rating ars-es-rating "><span class="ars-stars ars-u-r-4-6" role="img"
                                aria-label="Rated 4.6 out of 5"></span><span
                                class="ars-es-rating__count">(212)</span></span>
                        <div class="ars-es-card__foot">
                            <span class="ars-price ars-es-price"><ins><span class="ars-visually-hidden">Sale price
                                    </span>$149.00</ins><del><span class="ars-visually-hidden">Original price
                                    </span>$179.00</del></span>
                            <button type="button" class="ars-es-add" data-es-add="buds-pro"
                                aria-label="Add Buds Pro 2 to cart"><span class="ars-es-ico ars-es-ico--cart"
                                    aria-hidden="true"></span><span class="ars-es-add__label">Add</span></button>
                        </div>
                    </div>
                </article>
                <article class="ars-product ars-es-card" data-es-product="novabook-pro"
                    data-url="product-details-novabook-pro.html" data-cat="laptops" data-brand="nova"
                    data-price="1799" data-rating="4.9" data-order="3" data-tags="new popular">
                    <div class="ars-es-card__media">
                        <a class="ars-es-card__thumb" href="product-details-novabook-pro.html" tabindex="-1"
                            aria-hidden="true"><img
                                src="/assets_frontend/images/demos/electronics-shop/products/laptop-01-violet.webp"
                                srcset="/assets_frontend/images/demos/electronics-shop/products/laptop-01-violet-sm.webp 600w, /assets_frontend/images/demos/electronics-shop/products/laptop-01-violet.webp 1200w"
                                sizes="(max-width: 575px) 50vw, (max-width: 1199px) 33vw, 260px"
                                alt="NovaBook Pro 16&quot; Creator Laptop" width="600" height="450"
                                loading="lazy" decoding="async"></a>
                        <div class="ars-es-card__badges"><span class="ars-es-badge ars-es-badge--new">New</span>
                        </div>
                        <div class="ars-es-card__tools"><button type="button" class="ars-es-tool"
                                data-es-wish="novabook-pro" aria-pressed="false"
                                aria-label="Add NovaBook Pro 16 to wishlist"><span
                                    class="ars-es-ico ars-es-ico--heart" aria-hidden="true"></span></button><button
                                type="button" class="ars-es-tool" data-es-compare="novabook-pro"
                                aria-pressed="false" aria-label="Add NovaBook Pro 16 to compare"><span
                                    class="ars-es-ico ars-es-ico--compare" aria-hidden="true"></span></button><a
                                class="ars-es-tool" href="product-details-novabook-pro.html"
                                aria-label="View NovaBook Pro 16 details"><i
                                    class="ars-core-icon ars-icon ars-i-eye" aria-hidden="true"></i></a></div>
                    </div>
                    <div class="ars-es-card__body">
                        <span class="ars-es-card__cat">Laptops</span>
                        <h3 class="ars-es-card__title"><a href="product-details-novabook-pro.html">NovaBook Pro
                                16&quot; Creator
                                Laptop</a></h3>
                        <span class="ars-rating ars-es-rating "><span class="ars-stars ars-u-r-4-9" role="img"
                                aria-label="Rated 4.9 out of 5"></span><span
                                class="ars-es-rating__count">(29)</span></span>
                        <div class="ars-es-card__foot">
                            <span class="ars-price ars-es-price"><span>$1,799.00</span></span>
                            <button type="button" class="ars-es-add" data-es-add="novabook-pro"
                                aria-label="Add NovaBook Pro 16 to cart"><span class="ars-es-ico ars-es-ico--cart"
                                    aria-hidden="true"></span><span class="ars-es-add__label">Add</span></button>
                        </div>
                    </div>
                </article>
                <article class="ars-product ars-es-card" data-es-product="pulse-sport"
                    data-url="product-details-pulse-sport.html" data-cat="smartwatches" data-brand="pulse"
                    data-price="249" data-rating="4.6" data-order="2" data-tags="new sale popular">
                    <div class="ars-es-card__media">
                        <a class="ars-es-card__thumb" href="product-details-pulse-sport.html" tabindex="-1"
                            aria-hidden="true"><img
                                src="/assets_frontend/images/demos/electronics-shop/products/smartwatch-01-cobalt.webp"
                                srcset="/assets_frontend/images/demos/electronics-shop/products/smartwatch-01-cobalt-sm.webp 600w, /assets_frontend/images/demos/electronics-shop/products/smartwatch-01-cobalt.webp 1200w"
                                sizes="(max-width: 575px) 50vw, (max-width: 1199px) 33vw, 260px"
                                alt="Pulse Watch Sport 41 mm – Cobalt" width="600" height="450"
                                loading="lazy" decoding="async"></a>
                        <div class="ars-es-card__badges"><span class="ars-es-badge ars-es-badge--new">New</span>
                        </div>
                        <div class="ars-es-card__tools"><button type="button" class="ars-es-tool"
                                data-es-wish="pulse-sport" aria-pressed="false"
                                aria-label="Add Pulse Watch Sport to wishlist"><span
                                    class="ars-es-ico ars-es-ico--heart" aria-hidden="true"></span></button><button
                                type="button" class="ars-es-tool" data-es-compare="pulse-sport"
                                aria-pressed="false" aria-label="Add Pulse Watch Sport to compare"><span
                                    class="ars-es-ico ars-es-ico--compare" aria-hidden="true"></span></button><a
                                class="ars-es-tool" href="product-details-pulse-sport.html"
                                aria-label="View Pulse Watch Sport details"><i
                                    class="ars-core-icon ars-icon ars-i-eye" aria-hidden="true"></i></a></div>
                    </div>
                    <div class="ars-es-card__body">
                        <span class="ars-es-card__cat">Smartwatches</span>
                        <h3 class="ars-es-card__title"><a href="product-details-pulse-sport.html">Pulse Watch Sport
                                41 mm –
                                Cobalt</a></h3>
                        <span class="ars-rating ars-es-rating "><span class="ars-stars ars-u-r-4-6" role="img"
                                aria-label="Rated 4.6 out of 5"></span><span
                                class="ars-es-rating__count">(37)</span></span>
                        <div class="ars-es-card__foot">
                            <span class="ars-price ars-es-price"><ins><span class="ars-visually-hidden">Sale price
                                    </span>$249.00</ins><del><span class="ars-visually-hidden">Original price
                                    </span>$279.00</del></span>
                            <button type="button" class="ars-es-add" data-es-add="pulse-sport"
                                aria-label="Add Pulse Watch Sport to cart"><span class="ars-es-ico ars-es-ico--cart"
                                    aria-hidden="true"></span><span class="ars-es-add__label">Add</span></button>
                        </div>
                    </div>
                </article>
                <article class="ars-product ars-es-card" data-es-product="play-controller"
                    data-url="product-details-play-controller.html" data-cat="gaming" data-brand="arshan-play"
                    data-price="69" data-rating="4.7" data-order="11" data-tags="popular">
                    <div class="ars-es-card__media">
                        <a class="ars-es-card__thumb" href="product-details-play-controller.html" tabindex="-1"
                            aria-hidden="true"><img
                                src="/assets_frontend/images/demos/electronics-shop/products/controller-01-white.webp"
                                srcset="/assets_frontend/images/demos/electronics-shop/products/controller-01-white-sm.webp 600w, /assets_frontend/images/demos/electronics-shop/products/controller-01-white.webp 1200w"
                                sizes="(max-width: 575px) 50vw, (max-width: 1199px) 33vw, 260px"
                                alt="Arshan Play Wireless Controller" width="600" height="450"
                                loading="lazy" decoding="async"></a>
                        <div class="ars-es-card__badges"></div>
                        <div class="ars-es-card__tools"><button type="button" class="ars-es-tool"
                                data-es-wish="play-controller" aria-pressed="false"
                                aria-label="Add Play Controller to wishlist"><span
                                    class="ars-es-ico ars-es-ico--heart" aria-hidden="true"></span></button><button
                                type="button" class="ars-es-tool" data-es-compare="play-controller"
                                aria-pressed="false" aria-label="Add Play Controller to compare"><span
                                    class="ars-es-ico ars-es-ico--compare" aria-hidden="true"></span></button><a
                                class="ars-es-tool" href="product-details-play-controller.html"
                                aria-label="View Play Controller details"><i
                                    class="ars-core-icon ars-icon ars-i-eye" aria-hidden="true"></i></a></div>
                    </div>
                    <div class="ars-es-card__body">
                        <span class="ars-es-card__cat">Gaming</span>
                        <h3 class="ars-es-card__title"><a href="product-details-play-controller.html">Arshan Play
                                Wireless
                                Controller</a></h3>
                        <span class="ars-rating ars-es-rating "><span class="ars-stars ars-u-r-4-7" role="img"
                                aria-label="Rated 4.7 out of 5"></span><span
                                class="ars-es-rating__count">(156)</span></span>
                        <div class="ars-es-card__foot">
                            <span class="ars-price ars-es-price"><span>$69.00</span></span>
                            <button type="button" class="ars-es-add" data-es-add="play-controller"
                                aria-label="Add Play Controller to cart"><span class="ars-es-ico ars-es-ico--cart"
                                    aria-hidden="true"></span><span class="ars-es-add__label">Add</span></button>
                        </div>
                    </div>
                </article>
                <article class="ars-product ars-es-card" data-es-product="creator-desk"
                    data-url="product-details-creator-desk.html" data-cat="accessories" data-brand="arshan-home"
                    data-price="899" data-rating="4.6" data-order="12" data-tags="sale popular">
                    <div class="ars-es-card__media">
                        <a class="ars-es-card__thumb" href="product-details-creator-desk.html" tabindex="-1"
                            aria-hidden="true"><img
                                src="/assets_frontend/images/demos/electronics-shop/lifestyle/desk-01-full-setup.webp"
                                srcset="/assets_frontend/images/demos/electronics-shop/lifestyle/desk-01-full-setup-sm.webp 720w, /assets_frontend/images/demos/electronics-shop/lifestyle/desk-01-full-setup.webp 1440w"
                                sizes="(max-width: 575px) 50vw, (max-width: 1199px) 33vw, 260px"
                                alt="Creator Desk Setup Bundle" width="600" height="450" loading="lazy"
                                decoding="async"></a>
                        <div class="ars-es-card__badges"><span class="ars-es-badge ars-es-badge--sale">Bundle</span>
                        </div>
                        <div class="ars-es-card__tools"><button type="button" class="ars-es-tool"
                                data-es-wish="creator-desk" aria-pressed="false"
                                aria-label="Add Creator Desk Bundle to wishlist"><span
                                    class="ars-es-ico ars-es-ico--heart" aria-hidden="true"></span></button><button
                                type="button" class="ars-es-tool" data-es-compare="creator-desk"
                                aria-pressed="false" aria-label="Add Creator Desk Bundle to compare"><span
                                    class="ars-es-ico ars-es-ico--compare" aria-hidden="true"></span></button><a
                                class="ars-es-tool" href="product-details-creator-desk.html"
                                aria-label="View Creator Desk Bundle details"><i
                                    class="ars-core-icon ars-icon ars-i-eye" aria-hidden="true"></i></a></div>
                    </div>
                    <div class="ars-es-card__body">
                        <span class="ars-es-card__cat">Accessories</span>
                        <h3 class="ars-es-card__title"><a href="product-details-creator-desk.html">Creator Desk
                                Setup Bundle</a>
                        </h3>
                        <span class="ars-rating ars-es-rating "><span class="ars-stars ars-u-r-4-6" role="img"
                                aria-label="Rated 4.6 out of 5"></span><span
                                class="ars-es-rating__count">(23)</span></span>
                        <div class="ars-es-card__foot">
                            <span class="ars-price ars-es-price"><ins><span class="ars-visually-hidden">Sale price
                                    </span>$899.00</ins><del><span class="ars-visually-hidden">Original price
                                    </span>$1,049.00</del></span>
                            <button type="button" class="ars-es-add" data-es-add="creator-desk"
                                aria-label="Add Creator Desk Bundle to cart"><span
                                    class="ars-es-ico ars-es-ico--cart" aria-hidden="true"></span><span
                                    class="ars-es-add__label">Add</span></button>
                        </div>
                    </div>
                </article>
                <article class="ars-product ars-es-card" data-es-product="wave-lite"
                    data-url="product-details-wave-lite.html" data-cat="headphones" data-brand="arshan-audio"
                    data-price="179" data-rating="4.5" data-order="1" data-tags="new sale">
                    <div class="ars-es-card__media">
                        <a class="ars-es-card__thumb" href="product-details-wave-lite.html" tabindex="-1"
                            aria-hidden="true"><img
                                src="/assets_frontend/images/demos/electronics-shop/products/headphones-01-silver-frost.webp"
                                srcset="/assets_frontend/images/demos/electronics-shop/products/headphones-01-silver-frost-sm.webp 600w, /assets_frontend/images/demos/electronics-shop/products/headphones-01-silver-frost.webp 1200w"
                                sizes="(max-width: 575px) 50vw, (max-width: 1199px) 33vw, 260px"
                                alt="Wave Lite Wireless Headphones – Frost" width="600" height="450"
                                loading="lazy" decoding="async"></a>
                        <div class="ars-es-card__badges"><span class="ars-es-badge ars-es-badge--new">New</span>
                        </div>
                        <div class="ars-es-card__tools"><button type="button" class="ars-es-tool"
                                data-es-wish="wave-lite" aria-pressed="false"
                                aria-label="Add Wave Lite Headphones to wishlist"><span
                                    class="ars-es-ico ars-es-ico--heart" aria-hidden="true"></span></button><button
                                type="button" class="ars-es-tool" data-es-compare="wave-lite"
                                aria-pressed="false" aria-label="Add Wave Lite Headphones to compare"><span
                                    class="ars-es-ico ars-es-ico--compare" aria-hidden="true"></span></button><a
                                class="ars-es-tool" href="product-details-wave-lite.html"
                                aria-label="View Wave Lite Headphones details"><i
                                    class="ars-core-icon ars-icon ars-i-eye" aria-hidden="true"></i></a></div>
                    </div>
                    <div class="ars-es-card__body">
                        <span class="ars-es-card__cat">Headphones</span>
                        <h3 class="ars-es-card__title"><a href="product-details-wave-lite.html">Wave Lite Wireless
                                Headphones –
                                Frost</a></h3>
                        <span class="ars-rating ars-es-rating "><span class="ars-stars ars-u-r-4-5" role="img"
                                aria-label="Rated 4.5 out of 5"></span><span
                                class="ars-es-rating__count">(41)</span></span>
                        <div class="ars-es-card__foot">
                            <span class="ars-price ars-es-price"><ins><span class="ars-visually-hidden">Sale price
                                    </span>$179.00</ins><del><span class="ars-visually-hidden">Original price
                                    </span>$219.00</del></span>
                            <button type="button" class="ars-es-add" data-es-add="wave-lite"
                                aria-label="Add Wave Lite Headphones to cart"><span
                                    class="ars-es-ico ars-es-ico--cart" aria-hidden="true"></span><span
                                    class="ars-es-add__label">Add</span></button>
                        </div>
                    </div>
                </article>
            </div>
        </div>
    </section><!-- Deal of the week -->
    <section class="ars-es-section" id="ars-deal" aria-labelledby="ars-deal-title">
        <div class="ars-container">
            <div class="ars-es-deal ars-u-bgimg-bg-03-orange-soft" data-ar-reveal>
                <div class="ars-es-deal__media">
                    <span class="ars-es-badge ars-es-badge--deal">−34%</span>
                    <img src="/assets_frontend/images/demos/electronics-shop/products/headphones-02-black.webp"
                        srcset="/assets_frontend/images/demos/electronics-shop/products/headphones-02-black-sm.webp 600w, /assets_frontend/images/demos/electronics-shop/products/headphones-02-black.webp 1200w"
                        sizes="(max-width: 767px) 90vw, 480px" alt="Wave Studio Pro Headphones" width="1200"
                        height="900" loading="lazy" decoding="async">
                </div>
                <div class="ars-es-deal__copy" data-es-buy>
                    <span class="ars-es-eyebrow">Deal of the Week</span>
                    <h2 id="ars-deal-title" class="ars-es-deal__title"><a
                            href="product-details-wave-studio.html">Wave Studio
                            Pro Headphones</a></h2>
                    <span class="ars-rating ars-es-rating "><span class="ars-stars ars-u-r-4-9" role="img"
                            aria-label="Rated 4.9 out of 5"></span><span class="ars-es-rating__count">(214
                            reviews)</span></span>
                    <span class="ars-price ars-es-price ars-es-price--lg"><ins><span
                                class="ars-visually-hidden">Sale price
                            </span>$249.00</ins><del><span class="ars-visually-hidden">Original price
                            </span>$379.00</del></span>
                    <p>Industry-leading noise cancelling with premium sound and all-day comfort. Includes travel case
                        and USB-C
                        audio cable.</p>
                    <div class="ars-es-deal__stock"><span>Sold: <strong>71%</strong></span><span>Available:
                            <strong>9</strong></span><i class="ars-u-w-71"></i></div>
                </div>
                <div class="ars-es-deal__side">
                    <p class="ars-es-deal__ends">Hurry up! Offer ends in:</p>
                    <div class="ars-es-countdown" data-countdown data-countdown-plain role="timer"
                        aria-label="Time left on this deal">
                        <div><b data-unit="d">02</b><small>Days</small></div>
                        <div><b data-unit="h">14</b><small>Hours</small></div>
                        <div><b data-unit="m">36</b><small>Mins</small></div>
                        <div><b data-unit="s">28</b><small>Secs</small></div>
                    </div>
                    <button type="button" class="ars-btn ars-es-btn-accent ars-es-deal__cta"
                        data-es-add="wave-studio"><span class="ars-es-ico ars-es-ico--cart"
                            aria-hidden="true"></span>Shop This Deal</button>
                    <a class="ars-es-link" href="product-details-wave-studio.html">View product details <i
                            class="ars-core-icon ars-icon ars-i-arrow" aria-hidden="true"></i></a>
                </div>
            </div>
        </div>
    </section><!-- component: electronics/discover-bento -->
    <section class="ars-es-section ars-es-section--soft" aria-labelledby="ars-discover-title">
        <div class="ars-container">
            <div class="ars-es-head">
                <div><span class="ars-es-eyebrow">Shop by Lifestyle</span>
                    <h2 class="ars-es-title" id="ars-discover-title">Discover Your Perfect Tech</h2>
                </div><a class="ars-es-link" href="shop-grid.html">View All Categories <i
                        class="ars-core-icon ars-icon ars-i-arrow" aria-hidden="true"></i></a>
            </div>
            <div class="ars-es-discover" data-ar-reveal-group="5"><a class="ars-es-disc ars-es-disc--lg"
                    href="shop-grid.html?cat=cameras">
                    <img src="/assets_frontend/images/demos/electronics-shop/lifestyle/camera-01-outdoor-photographer.webp"
                        srcset="/assets_frontend/images/demos/electronics-shop/lifestyle/camera-01-outdoor-photographer-sm.webp 720w, /assets_frontend/images/demos/electronics-shop/lifestyle/camera-01-outdoor-photographer.webp 1440w"
                        sizes="(max-width: 767px) 100vw, 40vw" alt="" width="1440" height="960"
                        loading="lazy" decoding="async">
                    <span class="ars-es-disc__copy"><small>Capture every journey</small><strong>Cameras</strong><span
                            class="ars-es-disc__go">Explore <i class="ars-core-icon ars-icon ars-i-arrow"
                                aria-hidden="true"></i></span></span>
                </a><a class="ars-es-disc " href="shop-grid.html?cat=laptops">
                    <img src="/assets_frontend/images/demos/electronics-shop/lifestyle/desk-03-city-workspace.webp"
                        srcset="/assets_frontend/images/demos/electronics-shop/lifestyle/desk-03-city-workspace-sm.webp 720w, /assets_frontend/images/demos/electronics-shop/lifestyle/desk-03-city-workspace.webp 1440w"
                        sizes="(max-width: 767px) 100vw, 40vw" alt="" width="1440" height="960"
                        loading="lazy" decoding="async">
                    <span class="ars-es-disc__copy"><small>Work from anywhere</small><strong>Laptops</strong><span
                            class="ars-es-disc__go">Explore <i class="ars-core-icon ars-icon ars-i-arrow"
                                aria-hidden="true"></i></span></span>
                </a><a class="ars-es-disc ars-es-disc--tall" href="shop-grid.html?cat=smartwatches">
                    <img src="/assets_frontend/images/demos/electronics-shop/lifestyle/phone-01-wellness-app.webp"
                        srcset="/assets_frontend/images/demos/electronics-shop/lifestyle/phone-01-wellness-app-sm.webp 720w, /assets_frontend/images/demos/electronics-shop/lifestyle/phone-01-wellness-app.webp 1440w"
                        sizes="(max-width: 767px) 100vw, 40vw" alt="" width="1440" height="960"
                        loading="lazy" decoding="async">
                    <span class="ars-es-disc__copy"><small>Health in your
                            pocket</small><strong>Wearables</strong><span class="ars-es-disc__go">Explore <i
                                class="ars-core-icon ars-icon ars-i-arrow" aria-hidden="true"></i></span></span>
                </a><a class="ars-es-disc " href="shop-grid.html?cat=accessories">
                    <img src="/assets_frontend/images/demos/electronics-shop/lifestyle/desk-02-creative-workspace.webp"
                        srcset="/assets_frontend/images/demos/electronics-shop/lifestyle/desk-02-creative-workspace-sm.webp 720w, /assets_frontend/images/demos/electronics-shop/lifestyle/desk-02-creative-workspace.webp 1440w"
                        sizes="(max-width: 767px) 100vw, 40vw" alt="" width="1440" height="960"
                        loading="lazy" decoding="async">
                    <span class="ars-es-disc__copy"><small>Tools for makers</small><strong>Creator Gear</strong><span
                            class="ars-es-disc__go">Explore <i class="ars-core-icon ars-icon ars-i-arrow"
                                aria-hidden="true"></i></span></span>
                </a><a class="ars-es-disc ars-es-disc--product" href="shop-grid.html?cat=gaming">
                    <img src="/assets_frontend/images/demos/electronics-shop/products/controller-01-white.webp"
                        srcset="/assets_frontend/images/demos/electronics-shop/products/controller-01-white-sm.webp 600w, /assets_frontend/images/demos/electronics-shop/products/controller-01-white.webp 1200w"
                        sizes="(max-width: 767px) 100vw, 40vw" alt="" width="1200" height="900"
                        loading="lazy" decoding="async">
                    <span class="ars-es-disc__copy"><small>Play without limits</small><strong>Gaming</strong><span
                            class="ars-es-disc__go">Explore <i class="ars-core-icon ars-icon ars-i-arrow"
                                aria-hidden="true"></i></span></span>
                </a></div>
        </div>
    </section><!-- component: electronics/feature-band -->
    <section class="ars-es-section ars-es-section--tight" aria-labelledby="ars-desk-title">
        <div class="ars-container">
            <div class="ars-es-band" data-ar-reveal>
                <div class="ars-es-band__copy">
                    <span class="ars-es-eyebrow">Elevate Your Workspace</span>
                    <h2 id="ars-desk-title" class="ars-es-title">The Complete Desk Setup</h2>
                    <p>Curated devices and accessories for a smarter, more productive workspace. Bundle and save
                        $150.00.</p>
                    <ul class="ars-es-band__list">
                        <li><svg class="ars-core-icon" aria-hidden="true" viewBox="0 0 24 24">
                                <g>
                                    <path d="m5 12.5 4.5 4.5L19 7.5" />
                                </g>
                            </svg>27" 4K USB-C monitor</li>
                        <li><svg class="ars-core-icon" aria-hidden="true" viewBox="0 0 24 24">
                                <g>
                                    <path d="m5 12.5 4.5 4.5L19 7.5" />
                                </g>
                            </svg>Wireless keyboard &amp; mouse</li>
                        <li><svg class="ars-core-icon" aria-hidden="true" viewBox="0 0 24 24">
                                <g>
                                    <path d="m5 12.5 4.5 4.5L19 7.5" />
                                </g>
                            </svg>Desk mat &amp; headphone stand</li>
                    </ul>
                    <div class="ars-es-hero__actions"><a class="ars-btn ars-es-btn-primary"
                            href="product-details-creator-desk.html">Shop the Collection <i
                                class="ars-core-icon ars-icon--arrow ars-icon ars-i-arrow"
                                aria-hidden="true"></i></a><button type="button"
                            class="ars-btn ars-es-btn-outline" data-es-add="creator-desk">Add bundle ·
                            $899.00</button></div>
                </div>
                <div class="ars-es-band__media"><img
                        src="/assets_frontend/images/demos/electronics-shop/lifestyle/desk-01-full-setup.webp"
                        srcset="/assets_frontend/images/demos/electronics-shop/lifestyle/desk-01-full-setup-sm.webp 720w, /assets_frontend/images/demos/electronics-shop/lifestyle/desk-01-full-setup.webp 1440w"
                        sizes="(max-width: 991px) 100vw, 60vw"
                        alt="Minimal desk with monitor, laptop, keyboard and headphones on a stand" width="1440"
                        height="810" loading="lazy" decoding="async"></div>
            </div>
        </div>
    </section><!-- component: electronics/testimonials + brands -->
    <section class="ars-es-section" aria-labelledby="ars-reviews-title">
        <div class="ars-container">
            <div class="ars-es-head">
                <div><span class="ars-es-eyebrow">What Our Customers Say</span>
                    <h2 class="ars-es-title" id="ars-reviews-title">Real Reviews, Real Tech Lovers</h2>
                </div>
                <div class="ars-es-score"><strong>4.8</strong><span class="ars-stars ars-u-r-4-8" role="img"
                        aria-label="Average 4.8 out of 5"></span><small>from 12,400+ reviews</small></div>
            </div>
            <div class="ars-es-reviews" data-ar-reveal-group="3">
                <figure class="ars-es-review">
                    <span class="ars-stars ars-u-r-5" role="img" aria-label="Rated 5 out of 5"></span>
                    <blockquote>“Amazing sound quality and super comfortable on long flights. The noise cancelling is
                        the best I
                        have owned.”</blockquote>
                    <figcaption><span class="ars-es-avatar" aria-hidden="true">SM</span><span><strong>Sarah
                                M.</strong><small><i class="ars-core-icon ars-icon ars-i-check-circle-alt-4"
                                    aria-hidden="true"></i>Verified buyer · Wave
                                X1 Headphones</small></span></figcaption>
                </figure>
                <figure class="ars-es-review">
                    <span class="ars-stars ars-u-r-5" role="img" aria-label="Rated 5 out of 5"></span>
                    <blockquote>“Ordered on Monday, laptop arrived Wednesday and setup took ten minutes. Support
                        answered my
                        question at 11 pm.”</blockquote>
                    <figcaption><span class="ars-es-avatar" aria-hidden="true">JO</span><span><strong>James
                                O.</strong><small><i class="ars-core-icon ars-icon ars-i-check-circle-alt-4"
                                    aria-hidden="true"></i>Verified buyer ·
                                NovaBook Air 14</small></span></figcaption>
                </figure>
                <figure class="ars-es-review">
                    <span class="ars-stars ars-u-r-5" role="img" aria-label="Rated 5 out of 5"></span>
                    <blockquote>“Easy return on a watch band size, refund in two days. Excellent products and a really
                        smooth
                        process.”</blockquote>
                    <figcaption><span class="ars-es-avatar" aria-hidden="true">PS</span><span><strong>Priya
                                S.</strong><small><i class="ars-core-icon ars-icon ars-i-check-circle-alt-4"
                                    aria-hidden="true"></i>Verified buyer ·
                                Pulse Watch Pro</small></span></figcaption>
                </figure>
            </div>
            <div class="ars-es-brands">
                <div><span class="ars-es-eyebrow">Our Brands</span>
                    <h3>Trusted by Millions</h3>
                </div>
                <ul>
                    <li><span class="ars-es-brandmark ars-es-brandmark--arshan-audio">Arshan Audio</span></li>
                    <li><span class="ars-es-brandmark ars-es-brandmark--pulse">Pulse</span></li>
                    <li><span class="ars-es-brandmark ars-es-brandmark--nova">Nova</span></li>
                    <li><span class="ars-es-brandmark ars-es-brandmark--vision">Vision</span></li>
                    <li><span class="ars-es-brandmark ars-es-brandmark--boom">Boom</span></li>
                    <li><span class="ars-es-brandmark ars-es-brandmark--arshan-play">Arshan Play</span></li>
                    <li><span class="ars-es-brandmark ars-es-brandmark--arshan-home">Arshan Home</span></li>
                </ul>
            </div>
        </div>
    </section><!-- component: electronics/blog-teaser -->
    <section class="ars-es-section ars-es-section--soft" aria-labelledby="ars-guides-title">
        <div class="ars-container">
            <div class="ars-es-head">
                <div><span class="ars-es-eyebrow">From Our Blog</span>
                    <h2 class="ars-es-title" id="ars-guides-title">Latest Buying Guides</h2>
                </div><a class="ars-es-link" href="blog.html">View All Articles <i
                        class="ars-core-icon ars-icon ars-i-arrow" aria-hidden="true"></i></a>
            </div>
            <div class="ars-es-posts ars-es-posts--compact" data-ar-reveal-group="3">
                <article class="ars-es-post">
                    <a class="ars-es-post__media" href="blog-details.html" tabindex="-1"
                        aria-hidden="true"><img
                            src="/assets_frontend/images/demos/electronics-shop/lifestyle/camera-01-outdoor-photographer.webp"
                            srcset="/assets_frontend/images/demos/electronics-shop/lifestyle/camera-01-outdoor-photographer-sm.webp 720w, /assets_frontend/images/demos/electronics-shop/lifestyle/camera-01-outdoor-photographer.webp 1440w"
                            sizes="(max-width: 767px) 100vw, 33vw" alt="Top 10 Cameras for Travel in 2026"
                            width="720" height="480" loading="lazy" decoding="async"><span
                            class="ars-es-post__cat">Photography</span></a>
                    <div class="ars-es-post__body">
                        <div class="ars-es-post__meta"><time datetime="2026-09-28">Sep 28, 2026</time><span>8 min
                                read</span>
                        </div>
                        <h3 class="ars-es-post__title"><a href="blog-details.html">Top 10 Cameras for Travel in
                                2026</a></h3>
                        <p>Compact, weather-sealed and light enough for a full day of hiking: the cameras our team packs
                            first.
                        </p>
                        <a class="ars-es-link" href="blog-details.html">Read more <i
                                class="ars-core-icon ars-icon ars-i-arrow" aria-hidden="true"></i><span
                                class="ars-visually-hidden"> about Top 10 Cameras for Travel in
                                2026</span></a>
                    </div>
                </article>
                <article class="ars-es-post">
                    <a class="ars-es-post__media" href="blog-details.html" tabindex="-1"
                        aria-hidden="true"><img
                            src="/assets_frontend/images/demos/electronics-shop/lifestyle/desk-03-city-workspace.webp"
                            srcset="/assets_frontend/images/demos/electronics-shop/lifestyle/desk-03-city-workspace-sm.webp 720w, /assets_frontend/images/demos/electronics-shop/lifestyle/desk-03-city-workspace.webp 1440w"
                            sizes="(max-width: 767px) 100vw, 33vw"
                            alt="How to Choose the Right Laptop for Your Needs" width="720" height="480"
                            loading="lazy" decoding="async"><span class="ars-es-post__cat">Buying
                            Guides</span></a>
                    <div class="ars-es-post__body">
                        <div class="ars-es-post__meta"><time datetime="2026-09-21">Sep 21, 2026</time><span>6 min
                                read</span>
                        </div>
                        <h3 class="ars-es-post__title"><a href="blog-details.html">How to Choose the Right Laptop
                                for Your
                                Needs</a></h3>
                        <p>Processor, memory, screen and battery explained in plain language, with picks for students,
                            creators
                            and teams.</p>
                        <a class="ars-es-link" href="blog-details.html">Read more <i
                                class="ars-core-icon ars-icon ars-i-arrow" aria-hidden="true"></i><span
                                class="ars-visually-hidden"> about How to Choose the Right Laptop for
                                Your Needs</span></a>
                    </div>
                </article>
                <article class="ars-es-post">
                    <a class="ars-es-post__media" href="blog-details.html" tabindex="-1"
                        aria-hidden="true"><img
                            src="/assets_frontend/images/demos/electronics-shop/lifestyle/desk-01-full-setup.webp"
                            srcset="/assets_frontend/images/demos/electronics-shop/lifestyle/desk-01-full-setup-sm.webp 720w, /assets_frontend/images/demos/electronics-shop/lifestyle/desk-01-full-setup.webp 1440w"
                            sizes="(max-width: 767px) 100vw, 33vw" alt="Best Wireless Headphones for Remote Work"
                            width="720" height="480" loading="lazy" decoding="async"><span
                            class="ars-es-post__cat">Audio</span></a>
                    <div class="ars-es-post__body">
                        <div class="ars-es-post__meta"><time datetime="2026-09-14">Sep 14, 2026</time><span>5 min
                                read</span>
                        </div>
                        <h3 class="ars-es-post__title"><a href="blog-details.html">Best Wireless Headphones for
                                Remote Work</a>
                        </h3>
                        <p>Noise cancelling, microphone quality and comfort matter most on long call days. Here is how
                            the leaders
                            compare.</p>
                        <a class="ars-es-link" href="blog-details.html">Read more <i
                                class="ars-core-icon ars-icon ars-i-arrow" aria-hidden="true"></i><span
                                class="ars-visually-hidden"> about Best Wireless Headphones for Remote
                                Work</span></a>
                    </div>
                </article>
            </div>
        </div>
    </section>




    <script>
        document.addEventListener('DOMContentLoaded', function() {
            initProductsSlider();
        });


        function initProductsSlider() {
            const productsSplide = document.getElementById('productsSplide');

            if (!productsSplide || typeof Splide === 'undefined') {
                return;
            }

            const productsSlider = new Splide(productsSplide, {
                type: 'loop',
                perPage: 4,
                perMove: 1,
                gap: '20px',
                arrows: false,
                pagination: false,
                autoplay: true,
                interval: 4500,
                pauseOnHover: true,
                pauseOnFocus: true,
                speed: 700,
                breakpoints: {
                    1200: {
                        perPage: 3
                    },
                    991: {
                        perPage: 2
                    },
                    575: {
                        perPage: 1
                    }
                }
            });

            productsSlider.mount();

            const previousButton = document.querySelector(
                '.header-slider-nav .product-slider-prev'
            );

            const nextButton = document.querySelector(
                '.header-slider-nav .product-slider-next'
            );

            if (previousButton) {
                previousButton.addEventListener('click', function() {
                    productsSlider.go('<');
                });
            }

            if (nextButton) {
                nextButton.addEventListener('click', function() {
                    productsSlider.go('>');
                });
            }
        }



    </script>

</x-frontend>
