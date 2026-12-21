<header class="ars-site-header ars-es-header">
    <div class="ars-container ars-es-header__main">
        <x-logo width="250" mobileWidth="200" />
        <div class="ars-es-search" id="ars-es-search" data-es-search>
            <form class="ars-es-search__form" action="shop-grid.html" method="get" role="search"
                aria-label="Search the Arshan store">
                <label class="ars-visually-hidden" for="ars-es-search-cat">Search in</label>
                <select class="ars-es-search__cat" id="ars-es-search-cat" name="cat" data-es-search-cat>
                    <option value="">All Categories</option>
                    <option value="headphones">Headphones</option>
                    <option value="smartwatches">Smartwatches</option>
                    <option value="laptops">Laptops</option>
                    <option value="cameras">Cameras</option>
                    <option value="speakers">Speakers</option>
                    <option value="earbuds">Earbuds</option>
                    <option value="gaming">Gaming</option>
                    <option value="accessories">Accessories</option>
                </select>
                <label class="ars-visually-hidden" for="ars-es-search-q">Search products, categories, articles and
                    pages</label>
                <input class="ars-es-search__input" id="ars-es-search-q" type="text" inputmode="search"
                    enterkeyhint="search" name="q" placeholder="Search for products, brands and more…"
                    autocomplete="off" role="combobox" aria-expanded="false" aria-controls="ars-es-search-results"
                    aria-autocomplete="list" data-es-search-input>
                <button class="ars-es-search__submit" type="submit" aria-label="Search"><span
                        class="ars-es-ico ars-es-ico--search" aria-hidden="true"></span></button>
            </form>
            <div class="ars-es-search__panel" id="ars-es-search-results" role="listbox" aria-label="Search suggestions"
                data-es-search-panel hidden></div>
        </div>
        <div class="ars-es-utils">

           @if (Auth::check())
    <a class="ars-btn ars-es-btn-primary ars-es-promocard__btn"
        href="{{ route('dashboard') }}">
        Моят акаунт
        <i class="ars-core-icon ars-icon--arrow ars-icon ars-i-arrow"
            aria-hidden="true"></i>
    </a>
@else
    <a class="ars-es-util ars-es-util--account"
        href="{{ route('login') }}"
        data-es-account>
        <span class="ars-es-ico ars-es-ico--user"
            aria-hidden="true"></span>
        <span class="ars-es-util__text">
            <small data-es-account-hello>Вход в</small>
            <strong>Акаунта</strong>
        </span>
    </a>
@endif

            <button type="button" class="ars-es-util ars-es-util--wish" data-es-drawer-open="wishlist"
                aria-label="Wishlist, 0 items" data-es-count-label="Wishlist, {n} items"><span
                    class="ars-es-ico ars-es-ico--heart" aria-hidden="true"></span><span class="ars-es-count"
                    data-es-count="wishlist" data-zero aria-hidden="true">0</span></button>
            <a href="{{ route('cart') }}" type="button" class="ars-es-util ars-es-util--cart" data-es-drawer-open="cart"
                aria-label="Shopping cart, 0 items" data-es-count-label="Shopping cart, {n} items"><span
                    class="ars-es-ico ars-es-ico--cart" aria-hidden="true"></span>
                    <span
                    class="ars-es-count ars-es-count--accent" data-es-count="cart" data-zero
                    aria-hidden="true">{{ count(Session::get('products', [])) }}</span><span class="ars-es-util__text">
                        <small>Количка</small></span></a>
            <button class="ars-es-util ars-nav-toggle" type="button" aria-controls="ars-primary-nav"
                aria-expanded="false" aria-label="Open menu"><span class="ars-es-ico ars-es-ico--menu"
                    aria-hidden="true"></span></button>
        </div>
    </div>

    <div class="ars-es-navbar">
        <div class="ars-container ars-es-navbar__inner">
            <nav class="ars-nav ars-es-nav" id="ars-primary-nav" aria-label="Primary" data-ar-nav>
                <div class="ars-es-nav__head"><a href="index.html" class="ars-es-logo"
                        aria-label="Arshan Electronics home"><span class="ars-es-logo__mark" aria-hidden="true"><i
                                class="ars-icon ars-i-arshan-electronics-home" aria-hidden="true"></i></span><span
                            class="ars-es-logo__word">Arshan</span></a><button type="button" class="ars-es-util"
                        data-es-nav-close aria-label="Close menu"><i class="ars-core-icon ars-icon ars-i-close"
                            aria-hidden="true"></i></button></div>
                <ul class="ars-nav__list">
                    <li class="ars-nav__item" data-ar-nav-key="home"><a href="index.html"
                            class="ars-nav__link">Home</a></li>
                    {{-- <li class="ars-nav__item has-sub has-mega" data-ar-nav-key="shop"><button
                            class="ars-nav__link ars-nav__trigger" type="button" aria-expanded="false"
                            aria-controls="ars-nav-shop">Shop <i
                                class="ars-core-icon ars-nav__caret ars-icon ars-i-chevron-down"
                                aria-hidden="true"></i></button>
                        <div class="ars-nav__panel ars-nav__panel--mega" id="ars-nav-shop">
                            <div class="ars-nav__panel-inner">
                                <div class="ars-nav-menu ars-es-mega">
                                    <div class="ars-nav-menu__col"><span class="ars-nav-menu__title"><i
                                                class="ars-core-icon ars-icon ars-i-hires"
                                                aria-hidden="true"></i>Audio</span>
                                        <ul class="ars-nav-menu__list">
                                            <li><a class="ars-nav-menu__link"
                                                    href="shop-grid.html?cat=headphones">Headphones</a></li>
                                            <li><a class="ars-nav-menu__link"
                                                    href="shop-grid.html?cat=earbuds">Earbuds</a></li>
                                            <li><a class="ars-nav-menu__link"
                                                    href="shop-grid.html?cat=speakers">Speakers</a></li>
                                            <li><a class="ars-nav-menu__link"
                                                    href="shop-grid.html?cat=headphones,earbuds,speakers&amp;tag=sale">Audio
                                                    Deals <span
                                                        class="ars-nav-badge ars-es-nav-badge--hot">Hot</span></a></li>
                                        </ul>
                                    </div>
                                    <div class="ars-nav-menu__col"><span class="ars-nav-menu__title"><i
                                                class="ars-core-icon ars-icon ars-i-cpu-alt"
                                                aria-hidden="true"></i>Computing</span>
                                        <ul class="ars-nav-menu__list">
                                            <li><a class="ars-nav-menu__link"
                                                    href="shop-grid.html?cat=laptops">Laptops</a></li>
                                            <li><a class="ars-nav-menu__link"
                                                    href="shop-grid.html?cat=accessories">Accessories</a></li>
                                            <li><a class="ars-nav-menu__link" href="shop-grid.html?q=desk">Home
                                                    Office</a></li>
                                            <li><a class="ars-nav-menu__link"
                                                    href="product-details-novabook-pro.html">Creator Laptops <span
                                                        class="ars-nav-badge ars-nav-badge--new">New</span></a></li>
                                        </ul>
                                    </div>
                                    <div class="ars-nav-menu__col"><span class="ars-nav-menu__title"><i
                                                class="ars-core-icon ars-icon ars-i-clock-alt-2"
                                                aria-hidden="true"></i>Wearables</span>
                                        <ul class="ars-nav-menu__list">
                                            <li><a class="ars-nav-menu__link"
                                                    href="shop-grid.html?cat=smartwatches">Smartwatches</a></li>
                                            <li><a class="ars-nav-menu__link" href="shop-grid.html?q=sport">Fitness
                                                    Tech</a></li>
                                            <li><a class="ars-nav-menu__link"
                                                    href="product-details-pulse-watch.html">Pulse Watch Pro</a></li>
                                        </ul>
                                    </div>
                                    <div class="ars-nav-menu__col"><span class="ars-nav-menu__title"><i
                                                class="ars-core-icon ars-icon ars-i-sparkle-alt"
                                                aria-hidden="true"></i>Photo &amp; Gaming</span>
                                        <ul class="ars-nav-menu__list">
                                            <li><a class="ars-nav-menu__link"
                                                    href="shop-grid.html?cat=cameras">Cameras</a></li>
                                            <li><a class="ars-nav-menu__link"
                                                    href="product-details-visioncam-x5.html">Camera Kits</a></li>
                                            <li><a class="ars-nav-menu__link"
                                                    href="shop-grid.html?cat=gaming">Controllers</a></li>
                                            <li><a class="ars-nav-menu__link"
                                                    href="shop-grid.html?cat=gaming,accessories">Gaming Accessories</a>
                                            </li>
                                        </ul>
                                    </div>
                                    <div class="ars-nav-menu__col"><span class="ars-nav-menu__title"><i
                                                class="ars-core-icon ars-icon ars-i-grid-alt-4"
                                                aria-hidden="true"></i>Shop Pages</span>
                                        <ul class="ars-nav-menu__list">
                                            <li><a class="ars-nav-menu__link" href="shop-grid.html">Shop Grid</a></li>
                                            <li><a class="ars-nav-menu__link" href="shop-list.html">Shop List</a></li>
                                            <li><a class="ars-nav-menu__link" href="product-details.html">Product
                                                    Details</a></li>
                                            <li><a class="ars-nav-menu__link"
                                                    href="shop-grid.html?tag=new&amp;sort=newest">New Arrivals <span
                                                        class="ars-nav-badge ars-nav-badge--new">New</span></a></li>
                                            <li><a class="ars-nav-menu__link" href="shop-grid.html?tag=sale">Deals</a>
                                            </li>
                                        </ul>
                                    </div>
                                    <a class="ars-es-mega__promo" href="product-details-wave-studio.html">
                                        <span class="ars-es-mega__promo-tag">Deal of the week</span>
                                        <strong>Wave Studio Pro</strong>
                                        <span class="ars-es-mega__promo-price">$249.00 <del>$379.00</del></span>
                                        <img src="../../assets/images/demos/electronics-shop/products/headphones-02-black.webp"
                                            srcset="../../assets/images/demos/electronics-shop/products/headphones-02-black-sm.webp 600w, ../../assets/images/demos/electronics-shop/products/headphones-02-black.webp 1200w"
                                            sizes="240px" alt="" width="600" height="450"
                                            loading="lazy" decoding="async">
                                        <span class="ars-es-link">Shop the deal <i
                                                class="ars-core-icon ars-icon ars-i-arrow"
                                                aria-hidden="true"></i></span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </li>
                    <li class="ars-nav__item has-sub" data-ar-nav-key="categories"><button
                            class="ars-nav__link ars-nav__trigger" type="button" aria-expanded="false"
                            aria-controls="ars-nav-cats">Categories <i
                                class="ars-core-icon ars-nav__caret ars-icon ars-i-chevron-down"
                                aria-hidden="true"></i></button>
                        <div class="ars-nav__panel" id="ars-nav-cats">
                            <div class="ars-nav__panel-inner">
                                <div class="ars-nav-menu ars-es-catmenu">
                                    <div class="ars-nav-menu__col"><span class="ars-nav-menu__title">Shop by
                                            category</span>
                                        <ul class="ars-nav-menu__list">
                                            <li><a class="ars-nav-menu__link ars-es-catlink"
                                                    href="shop-grid.html?cat=headphones"><span
                                                        class="ars-es-catlink__img"><img
                                                            src="../../assets/images/demos/electronics-shop/categories/cat-01-headphones-sm.webp"
                                                            alt="" width="60" height="40"
                                                            loading="lazy"></span><span><strong>Headphones</strong><small>Over-ear
                                                            ANC & studio sound</small></span></a></li>
                                            <li><a class="ars-nav-menu__link ars-es-catlink"
                                                    href="shop-grid.html?cat=smartwatches"><span
                                                        class="ars-es-catlink__img"><img
                                                            src="../../assets/images/demos/electronics-shop/categories/cat-02-smartwatches-sm.webp"
                                                            alt="" width="60" height="40"
                                                            loading="lazy"></span><span><strong>Smartwatches</strong><small>Health,
                                                            fitness & alerts</small></span></a></li>
                                            <li><a class="ars-nav-menu__link ars-es-catlink"
                                                    href="shop-grid.html?cat=laptops"><span
                                                        class="ars-es-catlink__img"><img
                                                            src="../../assets/images/demos/electronics-shop/categories/cat-03-laptops-sm.webp"
                                                            alt="" width="60" height="45"
                                                            loading="lazy"></span><span><strong>Laptops</strong><small>Thin,
                                                            light & powerful</small></span></a></li>
                                            <li><a class="ars-nav-menu__link ars-es-catlink"
                                                    href="shop-grid.html?cat=cameras"><span
                                                        class="ars-es-catlink__img"><img
                                                            src="../../assets/images/demos/electronics-shop/categories/cat-04-cameras-sm.webp"
                                                            alt="" width="60" height="34"
                                                            loading="lazy"></span><span><strong>Cameras</strong><small>Mirrorless
                                                            & creator kits</small></span></a></li>
                                            <li><a class="ars-nav-menu__link ars-es-catlink"
                                                    href="shop-grid.html?cat=speakers"><span
                                                        class="ars-es-catlink__img"><img
                                                            src="../../assets/images/demos/electronics-shop/categories/cat-05-speakers-sm.webp"
                                                            alt="" width="60" height="40"
                                                            loading="lazy"></span><span><strong>Speakers</strong><small>Portable,
                                                            waterproof bass</small></span></a></li>
                                            <li><a class="ars-nav-menu__link ars-es-catlink"
                                                    href="shop-grid.html?cat=earbuds"><span
                                                        class="ars-es-catlink__img"><img
                                                            src="../../assets/images/demos/electronics-shop/categories/cat-06-earbuds-sm.webp"
                                                            alt="" width="60" height="40"
                                                            loading="lazy"></span><span><strong>Earbuds</strong><small>True
                                                            wireless freedom</small></span></a></li>
                                            <li><a class="ars-nav-menu__link ars-es-catlink"
                                                    href="shop-grid.html?cat=gaming"><span
                                                        class="ars-es-catlink__img"><img
                                                            src="../../assets/images/demos/electronics-shop/categories/cat-07-gaming-sm.webp"
                                                            alt="" width="60" height="40"
                                                            loading="lazy"></span><span><strong>Gaming</strong><small>Controllers
                                                            & gear</small></span></a></li>
                                            <li><a class="ars-nav-menu__link ars-es-catlink"
                                                    href="shop-grid.html?cat=accessories"><span
                                                        class="ars-es-catlink__img"><img
                                                            src="../../assets/images/demos/electronics-shop/categories/cat-08-accessories-sm.webp"
                                                            alt="" width="60" height="32"
                                                            loading="lazy"></span><span><strong>Accessories</strong><small>Desk
                                                            setups & add-ons</small></span></a></li>
                                        </ul>
                                    </div>
                                    <div class="ars-nav-menu__foot"><span>12 products across 8 categories</span><a
                                            class="ars-nav-menu__more" href="shop-grid.html">Browse all products <i
                                                class="ars-core-icon ars-icon ars-i-arrow" aria-hidden="true"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </li> --}}
                    <li class="ars-nav__item has-sub" data-ar-nav-key="pages">
                        <button class="ars-nav__link ars-nav__trigger" type="button" aria-expanded="false"
                            aria-controls="ars-nav-pages">Pages
                            <i class="ars-core-icon ars-nav__caret ars-icon ars-i-chevron-down" aria-hidden="true">
                            </i>
                        </button>
                        <div class="ars-nav__panel" id="ars-nav-pages">
                            <div class="ars-nav__panel-inner">
                                <div class="ars-nav-menu ars-nav-menu--cols-3">
                                    <div class="ars-nav-menu__col">
                                        <span class="ars-nav-menu__title">Shopping</span>
                                        <ul class="ars-nav-menu__list">
                                            <li><a class="ars-nav-menu__link" href="{{ route('shop.index') }}">Всички
                                                    продукти</a></li>
                                            <li><a class="ars-nav-menu__link" href="checkout.html">Checkout</a></li>
                                            <li><a class="ars-nav-menu__link" href="order-confirmation.html">Order
                                                    Confirmation</a></li>
                                            <li><a class="ars-nav-menu__link" href="product-details.html">Product
                                                    Details</a></li>
                                        </ul>
                                    </div>
                                    <div class="ars-nav-menu__col"><span class="ars-nav-menu__title">Account</span>
                                        <ul class="ars-nav-menu__list">
                                            <li><a class="ars-nav-menu__link" href="my-account.html">My Account</a>
                                            </li>
                                            <li><a class="ars-nav-menu__link"
                                                    href="my-account.html#ars-panel-orders">Order History</a></li>
                                            <li><a class="ars-nav-menu__link" href="login.html">Sign In</a></li>
                                            <li><a class="ars-nav-menu__link" href="register.html">Create Account</a>
                                            </li>
                                        </ul>
                                    </div>
                                    <div class="ars-nav-menu__col"><span class="ars-nav-menu__title">Company</span>
                                        <ul class="ars-nav-menu__list">
                                            <li><a class="ars-nav-menu__link" href="about.html">About Arshan</a></li>
                                            <li><a class="ars-nav-menu__link" href="contact.html">Contact &amp;
                                                    Support</a></li>
                                            <li><a class="ars-nav-menu__link" href="contact.html#ars-faq">Shipping
                                                    &amp; Returns</a></li>
                                            <li><a class="ars-nav-menu__link" href="404.html">404 Page</a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </li>
                    <li class="ars-nav__item" data-ar-nav-key="blog"><a href="blog.html"
                            class="ars-nav__link">Blog</a></li>
                    <li class="ars-nav__item" data-ar-nav-key="about"><a href="about.html"
                            class="ars-nav__link">About</a></li>
                    <li class="ars-nav__item" data-ar-nav-key="contact"><a href="contact.html"
                            class="ars-nav__link">Contact</a></li>
                </ul>
                <div class="ars-es-nav__extras">
                    <button type="button" class="ars-es-nav__extra" data-es-drawer-open="wishlist"><span
                            class="ars-es-ico ars-es-ico--heart" aria-hidden="true"></span>Wishlist <span
                            class="ars-es-count ars-es-count--inline" data-es-count="wishlist"
                            data-zero>0</span></button>
                    <button type="button" class="ars-es-nav__extra" data-es-drawer-open="compare"><span
                            class="ars-es-ico ars-es-ico--compare" aria-hidden="true"></span>Compare <span
                            class="ars-es-count ars-es-count--inline" data-es-count="compare"
                            data-zero>0</span></button>
                    <a class="ars-es-nav__extra" href="my-account.html#ars-panel-orders"><span
                            class="ars-es-ico ars-es-ico--shipping" aria-hidden="true"></span>Track Order</a>
                    <a class="ars-es-nav__extra ars-es-nav__extra--deal" href="shop-grid.html?tag=sale"><svg
                            class="ars-core-icon" aria-hidden="true" viewBox="0 0 24 24">
                            <g>
                                <path
                                    d="M12 21a7 7 0 0 0 7-7c0-4-3-6-4-10-2 2-3 4-3 6-1-1-2-2-2-4-2 2-5 5-5 8a7 7 0 0 0 7 7z" />
                            </g>
                        </svg>Today’s Deals</a>
                </div>
            </nav>
            <div class="ars-es-navbar__promo">
                <a href="shop-grid.html?tag=sale"><i class="ars-core-icon ars-icon ars-i-tag"
                        aria-hidden="true"></i>Special Offers</a>
                <a href="index.html#ars-deal"><i class="ars-core-icon ars-icon ars-i-fire"
                        aria-hidden="true"></i>Today’s Deals</a>
            </div>
        </div>
    </div>
</header>
