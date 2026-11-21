/* Electronics demo */
(function () {
    "use strict";
    if (window.__arshanElectronics) return;
    window.__arshanElectronics = true;

    var DATA = (function () {
        var t = document.querySelector("template[data-es-data]");
        if (!t) return null;
        var c = t.content,
            a = function (el, k) { return el.getAttribute("data-" + k); };
        var list = function (name) {
            var el = c.querySelector('[data-es-list="' + name + '"]');
            return el ? Array.prototype.slice.call(el.children) : [];
        };
        var NUM = ["price", "rating", "reviews", "stock", "old"],
            LIST = ["tags", "gallery"];
        return {
            imgBase: a(t, "img-base"),
            categories: list("categories").map(function (el) { return { slug: a(el, "slug"), name: el.textContent.trim(), img: a(el, "img"), blurb: a(el, "blurb") }; }),
            brands: list("brands").map(function (el) { return { slug: a(el, "slug"), name: el.textContent.trim() }; }),
            products: Array.prototype.map.call(c.querySelectorAll("[data-es-product]"), function (el) {
                var p = { id: a(el, "es-product"), old: null, badge: null, tags: [], gallery: [] };
                Array.prototype.forEach.call(el.attributes, function (at) {
                    if (at.name.indexOf("data-") !== 0 || at.name === "data-es-product") return;
                    var k = at.name.slice(5), v = at.value;
                    p[k] = NUM.indexOf(k) > -1 ? +v : LIST.indexOf(k) > -1 ? v.split(" ").filter(Boolean) : k === "badge" ? v.split("|") : v;
                });
                p.specs = Array.prototype.map.call(el.querySelectorAll("[data-spec]"), function (sp) { return [sp.getAttribute("data-spec"), sp.textContent]; });
                var cols = Array.prototype.map.call(el.querySelectorAll("[data-color]"), function (sp) {
                    var o = { name: sp.getAttribute("data-color"), hex: sp.getAttribute("data-hex") };
                    if (sp.hasAttribute("data-img")) o.img = sp.getAttribute("data-img");
                    return o;
                });
                if (cols.length) p.colors = cols;
                return p;
            })
        };
    })();
    if (!DATA) return;
    var IMG = DATA.imgBase;
    var $ = function (s, c) {
        return (c || document).querySelector(s);
    };
    var $$ = function (s, c) {
        return Array.prototype.slice.call((c || document).querySelectorAll(s));
    };
    var reduced = function () {
        return window.matchMedia("(prefers-reduced-motion: reduce)").matches;
    };
    var esc = function (s) {
        var d = document.createElement("div");
        d.textContent = s == null ? "" : String(s);
        return d.innerHTML;
    };
    var money = function (n) {
        return "$" + Number(n).toLocaleString("en-US", { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    };
    var params = new URLSearchParams(location.search);
    var FREE_OVER = 99,
        STD_SHIP = 9.99,
        MAX_COMPARE = 4;
    var COUPONS = {
        ARSHAN10: { pct: 0.1, label: "10% off" },
        TECH20: { pct: 0.2, label: "20% off" },
        WELCOME15: { pct: 0.15, label: "15% off" },
    };

    var byId = {};
    DATA.products.forEach(function (p) {
        byId[p.id] = p;
    });
    var catName = {};
    DATA.categories.forEach(function (c) {
        catName[c.slug] = c.name;
    });
    var brandName = {};
    DATA.brands.forEach(function (b) {
        brandName[b.slug] = b.name;
    });
    var src = function (path, small) {
        if (!path) return "";
        if (small && /^(products|lifestyle|banners)\//.test(path)) path = path.replace(/\.webp$/, "-sm.webp");
        return IMG + path;
    };
    var url = function (p) {
        return p.url || "product-details.html";
    };
    var ico = function (name) {
        return '<span class="ars-es-ico ars-es-ico--' + name + '" aria-hidden="true"></span>';
    };
    var ICONS = { "check": "check-thin-8", "chev-left": "chevron-left", "chev-right": "chevron-right", "cpu": "cpu-alt", "battery": "battery-alt" };
    var svg = function (name) {
        return '<i class="ars-core-icon ars-icon ars-i-' + (ICONS[name] || name) + '" aria-hidden="true"></i>';
    };
    var toast = function (msg, opts) {
        if (window.Arshan && window.Arshan.shop) window.Arshan.shop.toast(msg, opts);
    };

    /* Storage */
    var mem = {};
    var KEY = {
        cart: "arshanElectronicsCart",
        wishlist: "arshanElectronicsWishlist",
        compare: "arshanElectronicsCompare",
        coupon: "arshanElectronicsCoupon",
        user: "arshanElectronicsUser",
        orders: "arshanElectronicsOrders",
        last: "arshanElectronicsLastOrder",
        seeded: "arshanElectronicsSeeded",
    };
    var read = function (k, fallback) {
        try {
            var v = localStorage.getItem(k);
            return v == null ? fallback : JSON.parse(v);
        } catch (e) {
            return k in mem ? mem[k] : fallback;
        }
    };
    var write = function (k, v) {
        mem[k] = v;
        try {
            if (v == null) localStorage.removeItem(k);
            else localStorage.setItem(k, JSON.stringify(v));
        } catch (e) {
            /* memory only */
        }
    };

    var state = {
        cart: read(KEY.cart, []),
        wishlist: read(KEY.wishlist, []),
        compare: read(KEY.compare, []),
        coupon: read(KEY.coupon, ""),
        user: read(KEY.user, null),
    };
    /* First visit */
    if (!read(KEY.seeded, false)) {
        state.cart = [
            { key: "wave-x1|Champagne", id: "wave-x1", qty: 1, color: "Champagne" },
            { key: "pulse-watch|Sunset Orange", id: "pulse-watch", qty: 1, color: "Sunset Orange" },
            { key: "boomtube-go|Charcoal", id: "boomtube-go", qty: 1, color: "Charcoal" },
        ];
        state.wishlist = ["novabook-air", "buds-pro"];
        state.compare = ["visioncam-x5"];
        write(KEY.cart, state.cart);
        write(KEY.wishlist, state.wishlist);
        write(KEY.compare, state.compare);
        write(KEY.seeded, 1);
    }
    /* drop records for products that no longer exist */
    state.cart = state.cart.filter(function (l) {
        return byId[l.id] && l.qty > 0;
    });
    state.wishlist = state.wishlist.filter(function (id) {
        return byId[id];
    });
    state.compare = state.compare.filter(function (id) {
        return byId[id];
    });

    var save = function (what) {
        write(KEY[what], state[what]);
        render();
    };
    /* keep several open tabs in sync */
    window.addEventListener("storage", function (e) {
        var map = {
            arshanElectronicsCart: "cart",
            arshanElectronicsWishlist: "wishlist",
            arshanElectronicsCompare: "compare",
            arshanElectronicsCoupon: "coupon",
            arshanElectronicsUser: "user",
        };
        if (map[e.key]) {
            state[map[e.key]] = read(e.key, state[map[e.key]]);
            render();
        }
    });

    /* Totals */
    var lineImg = function (l) {
        var p = byId[l.id],
            c = (p.colors || []).filter(function (x) {
                return x.name === l.color && x.img;
            })[0];
        return c ? c.img : p.img;
    };
    var totals = function (shipMethod) {
        var sub = 0,
            items = 0;
        state.cart.forEach(function (l) {
            sub += byId[l.id].price * l.qty;
            items += l.qty;
        });
        var c = COUPONS[state.coupon];
        var discount = c ? Math.round(sub * c.pct * 100) / 100 : 0;
        var net = sub - discount;
        var shipping = !items ? 0 : shipMethod === "express" ? 24.99 : net >= FREE_OVER ? 0 : STD_SHIP;
        return {
            sub: sub,
            items: items,
            discount: discount,
            shipping: shipping,
            total: net + shipping,
            coupon: c ? state.coupon : "",
        };
    };

    /* Cart / wishlist / compare actions */
    var addToCart = function (id, qty, color) {
        var p = byId[id];
        if (!p) return;
        color = color || (p.colors && p.colors[0] ? p.colors[0].name : "");
        var key = id + "|" + color;
        var line = state.cart.filter(function (l) {
            return l.key === key;
        })[0];
        if (line) line.qty = Math.min(20, line.qty + qty);
        else state.cart.push({ key: key, id: id, qty: qty, color: color });
        save("cart");
    };
    var setQty = function (key, qty) {
        state.cart = state.cart.map(function (l) {
            if (l.key === key) l.qty = Math.max(1, Math.min(20, qty));
            return l;
        });
        save("cart");
    };
    var removeLine = function (key) {
        state.cart = state.cart.filter(function (l) {
            return l.key !== key;
        });
        save("cart");
    };
    var toggleList = function (list, id) {
        var i = state[list].indexOf(id);
        if (i > -1) {
            state[list].splice(i, 1);
            save(list);
            return false;
        }
        if (list === "compare" && state.compare.length >= MAX_COMPARE) {
            toast("You can compare up to " + MAX_COMPARE + " products. Remove one first.", { href: "#", linkText: "Open" });
            openDrawer("compare");
            return null;
        }
        state[list].push(id);
        save(list);
        return true;
    };

    /* Rendering helpers */
    var bump = function (el) {
        if (reduced()) return;
        el.classList.remove("is-bump");
        void el.offsetWidth;
        el.classList.add("is-bump");
    };
    var stars = function (r, count) {
        return (
            '<span class="ars-rating ars-es-rating"><span class="ars-stars" style="--r:' +
            r +
            '" role="img" aria-label="Rated ' +
            r +
            ' out of 5"></span>' +
            (count != null ? '<span class="ars-es-rating__count">(' + count + ")</span>" : "") +
            "</span>"
        );
    };
    var priceHtml = function (p) {
        return p.old
            ? '<span class="ars-price ars-es-price"><ins><span class="ars-visually-hidden">Sale price </span>' +
            money(p.price) +
            '</ins><del><span class="ars-visually-hidden">Original price </span>' +
            money(p.old) +
            "</del></span>"
            : '<span class="ars-price ars-es-price"><span>' + money(p.price) + "</span></span>";
    };
    var badgeHtml = function (p) {
        return p.badge ? '<span class="ars-es-badge ars-es-badge--' + p.badge[0] + '">' + esc(p.badge[1]) + "</span>" : "";
    };
    /* JS version of the static product card markup */
    var cardHtml = function (p) {
        var n = esc(p.short);
        return (
            '<article class="ars-product ars-es-card" data-es-product="' +
            p.id +
            '"><div class="ars-es-card__media"><a class="ars-es-card__thumb" href="' +
            url(p) +
            '" tabindex="-1" aria-hidden="true"><img src="' +
            src(p.img, true) +
            '" alt="' +
            esc(p.name) +
            '" width="600" height="450" loading="lazy"></a><div class="ars-es-card__badges">' +
            badgeHtml(p) +
            '</div><div class="ars-es-card__tools">' +
            '<button type="button" class="ars-es-tool" data-es-wish="' +
            p.id +
            '" aria-pressed="false" aria-label="Add ' +
            n +
            ' to wishlist">' +
            ico("heart") +
            "</button>" +
            '<button type="button" class="ars-es-tool" data-es-compare="' +
            p.id +
            '" aria-pressed="false" aria-label="Add ' +
            n +
            ' to compare">' +
            ico("compare") +
            "</button>" +
            '<a class="ars-es-tool" href="' +
            url(p) +
            '" aria-label="View ' +
            n +
            ' details">' +
            svg("eye") +
            '</a></div></div><div class="ars-es-card__body"><span class="ars-es-card__cat">' +
            esc(catName[p.cat]) +
            '</span><h3 class="ars-es-card__title"><a href="' +
            url(p) +
            '">' +
            esc(p.name) +
            "</a></h3>" +
            stars(p.rating, p.reviews) +
            '<div class="ars-es-card__foot">' +
            priceHtml(p) +
            '<button type="button" class="ars-es-add" data-es-add="' +
            p.id +
            '" aria-label="Add ' +
            n +
            ' to cart">' +
            ico("cart") +
            '<span class="ars-es-add__label">Add</span></button></div></div></article>'
        );
    };
    var qtyHtml = function (l, label) {
        return (
            '<div class="ars-qty ars-qty--sm ars-es-qty" data-es-qty="' +
            esc(l.key) +
            '"><button type="button" data-es-step="-1" aria-label="Decrease quantity of ' +
            esc(label) +
            '"' +
            (l.qty <= 1 ? " disabled" : "") +
            ">" +
            svg("minus") +
            '</button><input type="number" min="1" max="20" value="' +
            l.qty +
            '" aria-label="Quantity of ' +
            esc(label) +
            '"><button type="button" data-es-step="1" aria-label="Increase quantity of ' +
            esc(label) +
            '"' +
            (l.qty >= 20 ? " disabled" : "") +
            ">" +
            svg("plus") +
            "</button></div>"
        );
    };
    var emptyHtml = function (icon, title, text, href, cta) {
        return (
            '<div class="ars-es-empty ars-es-empty--drawer"><span class="ars-es-empty__ico">' +
            ico(icon) +
            "</span><strong>" +
            title +
            "</strong><p>" +
            text +
            '</p><a class="ars-btn ars-es-btn-primary" href="' +
            href +
            '">' +
            cta +
            " " +
            svg("arrow") +
            "</a></div>"
        );
    };
    var shipMeter = function (t) {
        var left = FREE_OVER - (t.sub - t.discount);
        var pct = Math.min(100, ((t.sub - t.discount) / FREE_OVER) * 100);
        return (
            '<div class="ars-es-ship-meter"><span>' +
            (left > 0
                ? "Add <strong>" + money(left) + "</strong> more for free shipping."
                : "<strong>You’ve unlocked free shipping.</strong>") +
            '</span><i style="--w:' +
            pct.toFixed(1) +
            '%"></i></div>'
        );
    };

    /* Drawers */
    var drawers = {};
    $$("[data-es-drawer]").forEach(function (d) {
        drawers[d.getAttribute("data-es-drawer")] = d;
    });
    var backdrop = $("[data-es-drawer-backdrop]");
    var openKey = null,
        returnFocus = null;

    var renderDrawer = function (key) {
        var d = drawers[key];
        if (!d) return;
        var body = $("[data-es-drawer-body]", d),
            foot = $("[data-es-drawer-foot]", d);
        if (key === "cart") {
            var t = totals();
            if (!state.cart.length) {
                body.innerHTML = emptyHtml(
                    "cart",
                    "Your Cart is Empty",
                    "Browse our latest electronics and add something you love.",
                    "shop-grid.html",
                    "Explore Products",
                );
                foot.innerHTML = "";
                foot.hidden = true;
                return;
            }
            foot.hidden = false;
            body.innerHTML =
                shipMeter(t) +
                '<ul class="ars-es-dlines">' +
                state.cart
                    .map(function (l) {
                        var p = byId[l.id];
                        return (
                            '<li class="ars-es-dline" data-es-line="' +
                            esc(l.key) +
                            '"><a class="ars-es-dline__img" href="' +
                            url(p) +
                            '"><img src="' +
                            src(lineImg(l), true) +
                            '" alt="" width="600" height="450"></a><div class="ars-es-dline__body"><a class="ars-es-dline__name" href="' +
                            url(p) +
                            '">' +
                            esc(p.name) +
                            "</a>" +
                            "<small>" +
                            (l.color ? esc(l.color) + " · " : "") +
                            money(p.price) +
                            "</small>" +
                            qtyHtml(l, p.short) +
                            '</div><div class="ars-es-dline__end"><strong>' +
                            money(p.price * l.qty) +
                            '</strong><button type="button" class="ars-es-remove" data-es-remove="' +
                            esc(l.key) +
                            '" aria-label="Remove ' +
                            esc(p.short) +
                            ' from cart">' +
                            svg("trash") +
                            "</button></div></li>"
                        );
                    })
                    .join("") +
                "</ul>";
            foot.innerHTML =
                '<dl class="ars-es-sumlist"><div><dt>Subtotal (' +
                t.items +
                (t.items === 1 ? " item" : " items") +
                ")</dt><dd>" +
                money(t.sub) +
                "</dd></div>" +
                (t.discount
                    ? '<div class="is-discount"><dt>Discount ' + esc(t.coupon) + "</dt><dd>−" + money(t.discount) + "</dd></div>"
                    : "") +
                "<div><dt>Shipping</dt><dd>" +
                (t.shipping ? money(t.shipping) : "Free") +
                '</dd></div><div class="ars-es-sumlist__total"><dt>Total</dt><dd>' +
                money(t.total) +
                "</dd></div></dl>" +
                '<div class="ars-es-drawer__btns"><a class="ars-btn ars-es-btn-outline" href="cart.html">View Cart</a><a class="ars-btn ars-es-btn-accent" href="checkout.html">Checkout ' +
                svg("arrow") +
                "</a></div>";
        }
        if (key === "wishlist") {
            if (!state.wishlist.length) {
                body.innerHTML = emptyHtml(
                    "heart",
                    "No Saved Products Yet",
                    "Tap the heart on any product to save it for later.",
                    "shop-grid.html",
                    "Browse Products",
                );
                foot.innerHTML = "";
                foot.hidden = true;
                return;
            }
            foot.hidden = false;
            body.innerHTML =
                '<ul class="ars-es-dlines">' +
                state.wishlist
                    .map(function (id) {
                        var p = byId[id];
                        return (
                            '<li class="ars-es-dline"><a class="ars-es-dline__img" href="' +
                            url(p) +
                            '"><img src="' +
                            src(p.img, true) +
                            '" alt="" width="600" height="450"></a><div class="ars-es-dline__body"><a class="ars-es-dline__name" href="' +
                            url(p) +
                            '">' +
                            esc(p.name) +
                            "</a>" +
                            stars(p.rating) +
                            priceHtml(p) +
                            '</div><div class="ars-es-dline__end"><button type="button" class="ars-es-add ars-es-add--sm" data-es-add="' +
                            p.id +
                            '" aria-label="Add ' +
                            esc(p.short) +
                            ' to cart">' +
                            ico("cart") +
                            '</button><button type="button" class="ars-es-remove" data-es-unwish="' +
                            p.id +
                            '" aria-label="Remove ' +
                            esc(p.short) +
                            ' from wishlist">' +
                            svg("trash") +
                            "</button></div></li>"
                        );
                    })
                    .join("") +
                "</ul>";
            foot.innerHTML =
                '<div class="ars-es-drawer__btns"><a class="ars-btn ars-es-btn-outline" href="my-account.html#ars-panel-wishlist">View in Account</a><button type="button" class="ars-btn ars-es-btn-accent" data-es-wish-all>Add All to Cart</button></div>';
        }
        if (key === "compare") {
            if (!state.compare.length) {
                body.innerHTML = emptyHtml(
                    "compare",
                    "No Products to Compare",
                    "Choose products from the shop to compare their features side by side.",
                    "shop-grid.html",
                    "Browse Products",
                );
                foot.innerHTML = "";
                foot.hidden = true;
                return;
            }
            foot.hidden = false;
            var ps = state.compare.map(function (id) {
                return byId[id];
            });
            var labels = [];
            ps.forEach(function (p) {
                p.specs.forEach(function (s) {
                    if (labels.indexOf(s[0]) < 0) labels.push(s[0]);
                });
            });
            var specVal = function (p, l) {
                var s = p.specs.filter(function (x) {
                    return x[0] === l;
                })[0];
                return s ? esc(s[1]) : '<span class="ars-es-muted">—</span>';
            };
            var row = function (th, fn) {
                return (
                    '<tr><th scope="row">' +
                    th +
                    "</th>" +
                    ps
                        .map(function (p) {
                            return "<td>" + fn(p) + "</td>";
                        })
                        .join("") +
                    "</tr>"
                );
            };
            body.innerHTML =
                '<p class="ars-es-compare__hint">Comparing ' +
                ps.length +
                " of " +
                MAX_COMPARE +
                ' products. Scroll sideways on small screens.</p><div class="ars-es-compare"><table class="ars-es-compare__table"><caption class="ars-visually-hidden">Product comparison</caption><thead><tr><td></td>' +
                ps
                    .map(function (p) {
                        return (
                            '<th scope="col"><div class="ars-es-compare__prod"><button type="button" class="ars-es-remove" data-es-uncompare="' +
                            p.id +
                            '" aria-label="Remove ' +
                            esc(p.short) +
                            ' from compare">' +
                            svg("close") +
                            '</button><a href="' +
                            url(p) +
                            '"><img src="' +
                            src(p.img, true) +
                            '" alt="" width="600" height="450"><strong>' +
                            esc(p.name) +
                            "</strong></a></div></th>"
                        );
                    })
                    .join("") +
                "</tr></thead><tbody>" +
                row("Price", priceHtml) +
                row("Category", function (p) {
                    return esc(catName[p.cat]);
                }) +
                row("Brand", function (p) {
                    return esc(brandName[p.brand]);
                }) +
                row("Rating", function (p) {
                    return stars(p.rating, p.reviews);
                }) +
                labels
                    .map(function (l) {
                        return row(esc(l), function (p) {
                            return specVal(p, l);
                        });
                    })
                    .join("") +
                row("Availability", function (p) {
                    return p.stock < 10
                        ? '<span class="ars-es-stock ars-es-stock--low">Only ' + p.stock + " left</span>"
                        : '<span class="ars-es-stock">In stock</span>';
                }) +
                row("", function (p) {
                    return (
                        '<button type="button" class="ars-btn ars-es-btn-accent ars-btn--sm" data-es-add="' +
                        p.id +
                        '">' +
                        ico("cart") +
                        "Add to Cart</button>"
                    );
                }) +
                "</tbody></table></div>";
            foot.innerHTML =
                '<div class="ars-es-drawer__btns"><button type="button" class="ars-btn ars-es-btn-outline" data-es-compare-clear>' +
                svg("trash") +
                'Clear All</button><a class="ars-btn ars-es-btn-primary" href="shop-grid.html">Add More Products</a></div>';
        }
    };

    var focusables = function (el) {
        return $$(
            'a[href], button:not([disabled]), input:not([disabled]), select, textarea, [tabindex]:not([tabindex="-1"])',
            el,
        ).filter(function (x) {
            return x.offsetParent !== null;
        });
    };
    var openDrawer = function (key) {
        var d = drawers[key];
        if (!d) return;
        if (openKey && openKey !== key) closeDrawer(true);
        closeNav();
        renderDrawer(key);
        openKey = key;
        if (!returnFocus) returnFocus = document.activeElement;
        d.classList.add("is-open");
        d.setAttribute("aria-hidden", "false");
        if (backdrop) backdrop.classList.add("is-open");
        document.documentElement.classList.add("ars-es-lock");
        $$('[data-es-drawer-open="' + key + '"]').forEach(function (b) {
            b.setAttribute("aria-expanded", "true");
        });
        setTimeout(function () {
            var f = $("[data-es-drawer-close]", d);
            (f || d).focus();
        }, 60);
    };
    var closeDrawer = function (silent) {
        if (!openKey) return;
        var d = drawers[openKey];
        d.classList.remove("is-open");
        d.setAttribute("aria-hidden", "true");
        $$('[data-es-drawer-open="' + openKey + '"]').forEach(function (b) {
            b.setAttribute("aria-expanded", "false");
        });
        openKey = null;
        if (silent) return;
        if (backdrop) backdrop.classList.remove("is-open");
        document.documentElement.classList.remove("ars-es-lock");
        if (returnFocus && document.contains(returnFocus) && returnFocus.offsetParent !== null) returnFocus.focus();
        returnFocus = null;
    };
    $$("[data-es-drawer-open]").forEach(function (b) {
        b.setAttribute("aria-expanded", "false");
        b.setAttribute("aria-haspopup", "dialog");
    });
    document.addEventListener("keydown", function (e) {
        if (!openKey) return;
        if (e.key === "Escape") {
            e.preventDefault();
            closeDrawer();
            return;
        }
        if (e.key === "Tab") {
            var f = focusables(drawers[openKey]);
            if (!f.length) return;
            var a = f[0],
                z = f[f.length - 1];
            if (e.shiftKey && document.activeElement === a) {
                e.preventDefault();
                z.focus();
            } else if (!e.shiftKey && document.activeElement === z) {
                e.preventDefault();
                a.focus();
            }
        }
    });

    /* Global UI refresh */
    var renderCounts = function () {
        var n = { cart: totals().items, wishlist: state.wishlist.length, compare: state.compare.length };
        Object.keys(n).forEach(function (k) {
            $$('[data-es-count="' + k + '"]').forEach(function (el) {
                var old = el.textContent;
                el.textContent = n[k];
                if (n[k] > 0) el.removeAttribute("data-zero");
                else el.setAttribute("data-zero", "");
                if (old !== String(n[k]) && rendered) bump(el);
            });
            $$('[data-es-drawer-open="' + k + '"][data-es-count-label]').forEach(function (b) {
                b.setAttribute("aria-label", b.getAttribute("data-es-count-label").replace("{n}", n[k]));
            });
        });
        $$("[data-es-cart-subtotal]").forEach(function (el) {
            el.textContent = money(totals().sub);
        });
        $$("[data-es-wish]").forEach(function (b) {
            var on = state.wishlist.indexOf(b.getAttribute("data-es-wish")) > -1,
                p = byId[b.getAttribute("data-es-wish")];
            b.setAttribute("aria-pressed", String(on));
            if (p)
                b.setAttribute("aria-label", (on ? "Remove " : "Add ") + p.short + (on ? " from wishlist" : " to wishlist"));
            var t = $("span:not(.ars-es-ico)", b);
            if (t && b.classList.contains("ars-es-tool--text"))
                t.textContent = on ? "Saved" : b.closest(".ars-es-summary") ? "Add to Wishlist" : "Wishlist";
        });
        $$("[data-es-compare]").forEach(function (b) {
            var on = state.compare.indexOf(b.getAttribute("data-es-compare")) > -1,
                p = byId[b.getAttribute("data-es-compare")];
            b.setAttribute("aria-pressed", String(on));
            if (p) b.setAttribute("aria-label", (on ? "Remove " : "Add ") + p.short + (on ? " from compare" : " to compare"));
            var t = $("span:not(.ars-es-ico)", b);
            if (t && b.classList.contains("ars-es-tool--text")) t.textContent = on ? "Comparing" : "Compare";
        });
    };
    var rendered = false;
    var pageRenderers = [];
    function render() {
        renderCounts();
        if (openKey) renderDrawer(openKey);
        pageRenderers.forEach(function (fn) {
            fn();
        });
        rendered = true;
    }

    /* Delegated clicks */
    document.addEventListener("click", function (e) {
        var t = e.target;
        var opener = t.closest("[data-es-drawer-open]");
        if (opener) {
            e.preventDefault();
            var k = opener.getAttribute("data-es-drawer-open");
            if (openKey === k) closeDrawer();
            else openDrawer(k);
            return;
        }
        if (t.closest("[data-es-drawer-close]") || t === backdrop) {
            closeDrawer();
            return;
        }

        var add = t.closest("[data-es-add]");
        if (add) {
            e.preventDefault();
            var id = add.getAttribute("data-es-add"),
                p = byId[id];
            if (!p) return;
            var scope = add.closest("[data-es-buy]");
            var qty = 1,
                color = "";
            if (scope) {
                var q = $("[data-ar-qty] input", scope);
                if (q) qty = Math.max(1, parseInt(q.value, 10) || 1);
                var c = $('input[name="color"]:checked', scope);
                if (c) color = c.value;
            }
            addToCart(id, qty, color);
            add.classList.add("is-added");
            setTimeout(function () {
                add.classList.remove("is-added");
            }, 1400);
            if (add.hasAttribute("data-es-buy-now")) {
                location.href = "checkout.html";
                return;
            }
            var line = state.cart.filter(function (l) {
                return l.id === id;
            })[0];
            toast(p.short + (qty > 1 ? " ×" + qty : "") + " added to your cart", {
                img: src(line ? lineImg(line) : p.img, true),
                href: "cart.html",
                linkText: "View cart",
            });
            return;
        }
        var w = t.closest("[data-es-wish]");
        if (w) {
            var wid = w.getAttribute("data-es-wish"),
                on = toggleList("wishlist", wid);
            if (on) toast(byId[wid].short + " saved to your wishlist", { img: src(byId[wid].img, true) });
            return;
        }
        var cmp = t.closest("[data-es-compare]");
        if (cmp) {
            var cid = cmp.getAttribute("data-es-compare"),
                con = toggleList("compare", cid);
            if (con)
                toast(byId[cid].short + " added to compare (" + state.compare.length + "/" + MAX_COMPARE + ")", {
                    img: src(byId[cid].img, true),
                });
            return;
        }
        var rm = t.closest("[data-es-remove]");
        if (rm) {
            var key = rm.getAttribute("data-es-remove"),
                row = rm.closest("[data-es-line], tr");
            var done = function () {
                removeLine(key);
            };
            if (row && !reduced()) {
                row.classList.add("is-removing");
                setTimeout(done, 280);
            } else done();
            return;
        }
        var unw = t.closest("[data-es-unwish]");
        if (unw) {
            toggleList("wishlist", unw.getAttribute("data-es-unwish"));
            return;
        }
        var unc = t.closest("[data-es-uncompare]");
        if (unc) {
            toggleList("compare", unc.getAttribute("data-es-uncompare"));
            return;
        }
        if (t.closest("[data-es-compare-clear]")) {
            state.compare = [];
            save("compare");
            return;
        }
        if (t.closest("[data-es-wish-all]")) {
            state.wishlist.forEach(function (id) {
                addToCart(id, 1);
            });
            toast(state.wishlist.length + " saved products added to your cart", { href: "cart.html", linkText: "View cart" });
            openDrawer("cart");
            return;
        }
        if (t.closest("[data-es-cart-clear]")) {
            state.cart = [];
            save("cart");
            return;
        }
        var step = t.closest("[data-es-step]");
        if (step) {
            var wrap = step.closest("[data-es-qty]"),
                l = state.cart.filter(function (x) {
                    return x.key === wrap.getAttribute("data-es-qty");
                })[0];
            if (l) setQty(l.key, l.qty + parseInt(step.getAttribute("data-es-step"), 10));
            var again = $(
                '[data-es-qty="' +
                (window.CSS && CSS.escape ? CSS.escape(wrap.getAttribute("data-es-qty")) : wrap.getAttribute("data-es-qty")) +
                '"] [data-es-step="' +
                step.getAttribute("data-es-step") +
                '"]',
                step.closest("[data-es-drawer], [data-es-cart-page]") || document,
            );
            if (again && !again.disabled) again.focus();
            return;
        }
        if (t.closest("[data-es-social]")) {
            toast(
                t.closest("[data-es-social]").getAttribute("data-es-social") +
                " sign-in is a front-end demo. Use the form to continue.",
            );
            return;
        }
    });
    document.addEventListener("change", function (e) {
        var wrap = e.target.closest("[data-es-qty]");
        if (wrap && e.target.matches("input")) setQty(wrap.getAttribute("data-es-qty"), parseInt(e.target.value, 10) || 1);
    });

    /* Mobile navigation drawer */
    var nav = document.getElementById("ars-primary-nav"),
        navToggle = $(".ars-nav-toggle");

    console.log(nav);


    function closeNav() {
        if (nav && nav.classList.contains("is-open") && navToggle) navToggle.click();
    }
    if (nav) {
        var navBackdrop = document.createElement("div");
        navBackdrop.className = "ars-es-nav-backdrop";
        document.body.appendChild(navBackdrop);
        navBackdrop.addEventListener("click", closeNav);
        $$("[data-es-nav-close]").forEach(function (b) {
            b.addEventListener("click", function () {
                closeNav();
                if (navToggle) navToggle.focus();
            });
        });
        new MutationObserver(function () {
            var open = nav.classList.contains("is-open");
            document.documentElement.classList.toggle("ars-es-nav-open", open);
            navBackdrop.classList.toggle("is-open", open);
            if (open)
                setTimeout(function () {
                    var f = $("[data-es-nav-close]", nav);
                    if (f) f.focus();
                }, 80);
        }).observe(nav, { attributes: true, attributeFilter: ["class"] });
        nav.addEventListener("keydown", function (e) {
            if (e.key !== "Tab" || !nav.classList.contains("is-open")) return;
            var f = focusables(nav);
            if (!f.length) return;
            if (e.shiftKey && document.activeElement === f[0]) {
                e.preventDefault();
                f[f.length - 1].focus();
            } else if (!e.shiftKey && document.activeElement === f[f.length - 1]) {
                e.preventDefault();
                f[0].focus();
            }
        });
    }

    /* HIGH-LEVEL header search */
    (function () {
        var box = $("[data-es-search]");
        if (!box) return;
        var input = $("[data-es-search-input]", box),
            panel = $("[data-es-search-panel]", box),
            catSel = $("[data-es-search-cat]", box),
            form = $("form", box);
        var toggle = $("[data-es-search-toggle]");
        var norm = function (s) {
            return String(s || "")
                .toLowerCase()
                .normalize("NFD")
                .replace(/[̀-ͯ]/g, "");
        };
        var index = [];
        var idxTpl = $("template[data-es-search-index]"),
            suggestTpl = $("template[data-es-search-suggest]"),
            emptyTpl = $("template[data-es-search-empty]");
        if (idxTpl)
            $$("a", idxTpl.content).forEach(function (el) {
                var t = $("strong", el), sb = $("small", el), im = $("img", el);
                index.push({ group: el.getAttribute("data-group"), title: t ? t.textContent.trim() : "", sub: sb ? sb.textContent.trim() : "", url: el.getAttribute("href"), img: im ? im.getAttribute("src") : "", cat: el.getAttribute("data-cat") || "", hay: norm(el.getAttribute("data-keywords") || "") });
            });
        var active = -1,
            results = [];
        var score = function (item, terms) {
            var s = 0,
                t = norm(item.title);
            for (var i = 0; i < terms.length; i++) {
                var w = terms[i];
                if (item.hay.indexOf(w) < 0 && t.indexOf(w) < 0) {
                    /* tolerate a trailing plural ("cameras" → "camera") */
                    if (w.length > 3 && /s$/.test(w) && item.hay.indexOf(w.slice(0, -1)) > -1) {
                        s += 1;
                        continue;
                    }
                    return 0;
                }
                s += t.indexOf(w) === 0 ? 6 : t.indexOf(w) > -1 ? 4 : 1;
            }
            return s;
        };
        var mark = function (text, terms) {
            var out = esc(text);
            terms.forEach(function (w) {
                if (w.length < 2) return;
                out = out.replace(new RegExp("(" + w.replace(/[.*+?^${}()|[\]\\]/g, "\\$&") + ")", "ig"), "<mark>$1</mark>");
            });
            return out;
        };
        var setOpen = function (open) {
            panel.hidden = !open;
            input.setAttribute("aria-expanded", String(open));
            box.classList.toggle("has-results", open);
            if (!open) {
                active = -1;
                input.removeAttribute("aria-activedescendant");
            }
        };
        var suggestions = function () {
            if (!suggestTpl) return "";
            $$(".ars-es-sr__item", suggestTpl.content).forEach(function (a) {
                results.push({ url: a.getAttribute("href") });
            });
            return suggestTpl.innerHTML;
        };
        var run = function () {
            var raw = input.value.trim(),
                q = norm(raw),
                cat = catSel ? catSel.value : "";
            results = [];
            if (!q) {
                if (document.activeElement !== input) return setOpen(false);
                panel.innerHTML = suggestions();
                setOpen(true);
                return;
            }
            var terms = q.split(/\s+/).filter(Boolean);
            var groups = { Products: [], Categories: [], Articles: [], Pages: [] };
            index.forEach(function (it) {
                if (cat && it.group === "Products" && it.cat !== cat) return;
                var s = score(it, terms);
                if (s) groups[it.group].push({ it: it, s: s });
            });
            var limits = { Products: 5, Categories: 3, Articles: 3, Pages: 3 },
                html = "",
                n = 0,
                total = 0;
            Object.keys(groups).forEach(function (g) {
                var list = groups[g].sort(function (a, b) {
                    return b.s - a.s;
                });
                total += list.length;
                if (!list.length) return;
                html +=
                    '<div class="ars-es-sr__group" role="group" aria-label="' +
                    g +
                    '"><p class="ars-es-sr__label">' +
                    g +
                    " <span>" +
                    list.length +
                    "</span></p>";
                list.slice(0, limits[g]).forEach(function (r) {
                    results.push(r.it);
                    html +=
                        '<a class="ars-es-sr__item' +
                        (r.it.img ? "" : " ars-es-sr__item--page") +
                        '" role="option" aria-selected="false" id="es-sr-' +
                        n +
                        '" href="' +
                        esc(r.it.url) +
                        '">' +
                        (r.it.img
                            ? '<img src="' + esc(r.it.img) + '" alt="" width="600" height="450" loading="lazy">'
                            : '<span class="ars-es-sr__ico">' + svg(g === "Pages" ? "link" : "tag") + "</span>") +
                        "<span><strong>" +
                        mark(r.it.title, terms) +
                        "</strong><small>" +
                        esc(r.it.sub) +
                        "</small></span></a>";
                    n++;
                });
                html += "</div>";
            });
            if (!total) {
                var box2 = document.createElement("div");
                if (emptyTpl) box2.appendChild(emptyTpl.content.cloneNode(true));
                $$("[data-es-q]", box2).forEach(function (el) {
                    el.textContent = raw;
                });
                var qc = $("[data-es-qcat]", box2);
                if (qc && cat) {
                    qc.hidden = false;
                    $("span", qc).textContent = catName[cat];
                }
                html = box2.innerHTML;
            } else {
                html +=
                    '<a class="ars-es-sr__all" href="shop-grid.html?q=' +
                    encodeURIComponent(raw) +
                    (cat ? "&cat=" + cat : "") +
                    '">See all product results for “' +
                    esc(raw) +
                    "” " +
                    svg("arrow") +
                    "</a>";
            }
            panel.innerHTML =
                '<p class="ars-visually-hidden" role="status" aria-live="polite">' + total + " results</p>" + html;
            active = -1;
            setOpen(true);
        };
        var move = function (d) {
            var items = $$(".ars-es-sr__item", panel);
            if (!items.length) return;
            active = (active + d + items.length) % items.length;
            items.forEach(function (el, i) {
                el.classList.toggle("is-active", i === active);
                el.setAttribute("aria-selected", String(i === active));
            });
            input.setAttribute("aria-activedescendant", items[active].id);
            items[active].scrollIntoView({ block: "nearest" });
        };
        var timer;
        input.addEventListener("input", function () {
            clearTimeout(timer);
            timer = setTimeout(run, 80);
        });
        input.addEventListener("focus", run);
        if (catSel)
            catSel.addEventListener("change", function () {
                if (input.value.trim()) run();
            });
        input.addEventListener("keydown", function (e) {
            if (e.key === "ArrowDown") {
                e.preventDefault();
                if (panel.hidden) run();
                move(1);
            } else if (e.key === "ArrowUp") {
                e.preventDefault();
                move(-1);
            } else if (e.key === "Escape") {
                if (!panel.hidden) {
                    e.stopPropagation();
                    setOpen(false);
                } else if (toggle && box.classList.contains("is-open")) closeMobile();
            } else if (e.key === "Enter" && active > -1) {
                e.preventDefault();
                var a = $$(".ars-es-sr__item", panel)[active];
                if (a) location.href = a.href;
            }
        });
        panel.addEventListener("click", function (e) {
            var chip = e.target.closest("[data-es-term]");
            if (chip) {
                input.value = chip.getAttribute("data-es-term");
                input.focus();
                run();
            }
        });
        panel.addEventListener("mousedown", function (e) {
            if (e.target.closest("[data-es-term]")) e.preventDefault();
        });
        form.addEventListener("submit", function (e) {
            if (!input.value.trim()) {
                e.preventDefault();
                input.focus();
                return;
            }
            if (catSel && !catSel.value) catSel.disabled = true; /* keep the URL clean */
            setTimeout(function () {
                if (catSel) catSel.disabled = false;
            }, 0);
        });
        document.addEventListener("click", function (e) {
            if (!box.contains(e.target) && (!toggle || !toggle.contains(e.target))) {
                setOpen(false);
                if (toggle && box.classList.contains("is-open") && !e.target.closest(".ars-es-header")) closeMobile();
            }
        });
        /* "/" focuses search (not while typing) */
        document.addEventListener("keydown", function (e) {
            if (e.key !== "/" || e.ctrlKey || e.metaKey || /input|textarea|select/i.test(document.activeElement.tagName))
                return;
            e.preventDefault();
            if (toggle && getComputedStyle(toggle).display !== "none") openMobile();
            else input.focus();
        });
        /* mobile: the search row slides down under the header */
        var openMobile = function () {
            box.classList.add("is-open");
            toggle.setAttribute("aria-expanded", "true");
            setTimeout(function () {
                input.focus();
            }, 60);
        };
        var closeMobile = function () {
            box.classList.remove("is-open");
            toggle.setAttribute("aria-expanded", "false");
            setOpen(false);
            toggle.focus();
        };
        if (toggle)
            toggle.addEventListener("click", function () {
                if (box.classList.contains("is-open")) closeMobile();
                else openMobile();
            });
        /* reflect ?q= on the catalogue pages */
        if (params.get("q") && !$("[data-es-catalog]")) input.value = params.get("q");
    })();

    /* Account link state */
    var renderAccount = function () {
        var u = state.user;
        $$("[data-es-account]").forEach(function (a) {
            a.setAttribute("href", u ? "my-account.html" : "login.html");
            a.setAttribute("aria-label", u ? "My account, signed in as " + u.first : "Sign in to your account");
            var hello = $("[data-es-account-hello]", a);
            if (hello) hello.textContent = u ? "Hello, " + u.first : "Hello, sign in";
        });
        if (u) {
            var full = (u.first + " " + (u.last || "")).trim();
            $$("[data-es-user-name]").forEach(function (el) {
                el.textContent = full;
            });
            $$("[data-es-user-first]").forEach(function (el) {
                el.textContent = u.first;
            });
            $$("[data-es-user-email]").forEach(function (el) {
                el.textContent = u.email;
            });
            $$("[data-es-user-initials]").forEach(function (el) {
                el.textContent = (u.first[0] + ((u.last || "")[0] || "")).toUpperCase();
            });
        }
    };
    pageRenderers.push(renderAccount);
    document.addEventListener("click", function (e) {
        if (!e.target.closest("[data-es-logout]")) return;
        write(KEY.user, null);
        state.user = null;
        location.href = "login.html";
    });
    $$("form[data-es-auth]").forEach(function (form) {
        /* Capture phase */
        form.addEventListener(
            "submit",
            function () {
                var match = $$("[data-ar-match]", form).every(function (f) {
                    var o = document.getElementById(f.getAttribute("data-ar-match"));
                    return !o || o.value === f.value;
                });
                if (!form.checkValidity() || !match) return;
                var email = ($('input[type="email"]', form) || {}).value || "";
                var first =
                    ($("#ars-rg-first", form) || {}).value ||
                    email
                        .split("@")[0]
                        .replace(/[._-]+/g, " ")
                        .replace(/\b\w/g, function (c) {
                            return c.toUpperCase();
                        })
                        .split(" ")[0] ||
                    "Customer";
                var last = ($("#ars-rg-last", form) || {}).value || "";
                write(KEY.user, { first: first.trim(), last: last.trim(), email: email.trim() });
                setTimeout(
                    function () {
                        location.href = "my-account.html";
                    },
                    reduced() ? 300 : 900,
                );
            },
            true,
        );
    });

    /* Hero autoplay */
    $$("[data-es-autoplay]").forEach(function (frame) {
        var next = $("[data-slider-next]", frame),
            ms = parseInt(frame.getAttribute("data-es-autoplay"), 10) || 7000,
            paused = false;
        if (!next) return;
        ["mouseenter", "focusin"].forEach(function (ev) {
            frame.addEventListener(ev, function () {
                paused = true;
            });
        });
        ["mouseleave", "focusout"].forEach(function (ev) {
            frame.addEventListener(ev, function () {
                paused = false;
            });
        });
        setInterval(function () {
            if (!paused && !reduced() && !document.hidden) next.click();
        }, ms);
        /* swipe on touch screens */
        var x0 = null;
        frame.addEventListener(
            "touchstart",
            function (e) {
                x0 = e.touches[0].clientX;
            },
            { passive: true },
        );
        frame.addEventListener("touchend", function (e) {
            if (x0 == null) return;
            var dx = e.changedTouches[0].clientX - x0;
            x0 = null;
            if (Math.abs(dx) > 50) $(dx < 0 ? "[data-slider-next]" : "[data-slider-prev]", frame).click();
        });
    });

    /* PRODUCT-ONLY catalogue */
    $$("[data-es-catalog]").forEach(function (shop) {
        var grid = $("[data-es-catalog-grid]", shop);
        if (!grid) return;
        var items = $$("[data-es-product]", grid);
        items.forEach(function (it, i) {
            it._i = i;
        });
        var form = $("[data-es-filter-form]", shop),
            sortSel = $("[data-es-sort]", shop),
            search = $("[data-es-catalog-search]", shop);
        var countEl = $("[data-es-result-count]", shop),
            chipsEl = $("[data-es-chips]", shop),
            pager = $("[data-es-pagination]", shop),
            empty = $("[data-es-catalog-empty]", shop);
        var per = parseInt(shop.getAttribute("data-per-page") || "9", 10),
            page = 1;
        var min = $('input[name="min"]', form),
            max = $('input[name="max"]', form),
            fill = $("[data-es-range-fill]", form);
        var STEP = 10,
            MAX = max ? parseFloat(max.max) : 2000;
        var urlTag = params.get("tag") || "";

        /* Pre-fill from the URL */
        var check = function (name, list) {
            (list || "").split(",").forEach(function (v) {
                var b = v && $('input[name="' + name + '"][value="' + v.replace(/[^a-z0-9.-]/gi, "") + '"]', form);
                if (b) b.checked = true;
            });
        };
        check("cat", params.get("cat"));
        check("brand", params.get("brand"));
        if (urlTag) {
            var tb = $('input[name="tag"][value="' + urlTag.replace(/[^a-z]/g, "") + '"]', form);
            if (tb) {
                tb.checked = true;
                urlTag = "";
            }
        }
        if (sortSel && params.get("sort")) {
            var o = $('option[value="' + params.get("sort").replace(/[^a-z-]/g, "") + '"]', sortSel);
            if (o) sortSel.value = o.value;
        }
        if (search && params.get("q")) search.value = params.get("q");
        if (min && params.get("min")) min.value = params.get("min");
        if (max && params.get("max")) max.value = params.get("max");

        var showRange = function () {
            if (!min || !max) return;
            var a = parseFloat(min.value),
                b = parseFloat(max.value);
            $$("[data-es-range-min]", shop).forEach(function (el) {
                el.textContent = money(a).replace(".00", "");
            });
            $$("[data-es-range-max]", shop).forEach(function (el) {
                el.textContent = money(b).replace(".00", "") + (b >= MAX ? "+" : "");
            });
            if (fill) {
                fill.style.left = (a / MAX) * 100 + "%";
                fill.style.right = 100 - (b / MAX) * 100 + "%";
            }
        };
        if (min && max) {
            min.addEventListener("input", function () {
                if (+min.value > +max.value - STEP) min.value = +max.value - STEP;
                showRange();
                apply(true);
            });
            max.addEventListener("input", function () {
                if (+max.value < +min.value + STEP) max.value = +min.value + STEP;
                showRange();
                apply(true);
            });
        }
        var st = function () {
            var s = {
                cat: [],
                brand: [],
                tag: [],
                rating: 0,
                min: min ? +min.value : 0,
                max: max ? +max.value : Infinity,
                q: search ? search.value.trim().toLowerCase() : "",
            };
            $$("input:checked", form).forEach(function (f) {
                if (f.name === "rating") s.rating = parseFloat(f.value);
                else if (s[f.name]) s[f.name].push(f.value);
            });
            if (urlTag) s.tag.push(urlTag);
            return s;
        };
        var labelOf = function (f) {
            var l = f.closest("label");
            return l ? $("span:not(.ars-stars)", l).textContent : f.value;
        };
        var apply = function (reset) {
            if (reset) page = 1;
            var s = st();
            var matched = items.filter(function (it) {
                var p = byId[it.getAttribute("data-es-product")] || {};
                if (s.cat.length && s.cat.indexOf(p.cat) < 0) return false;
                if (s.brand.length && s.brand.indexOf(p.brand) < 0) return false;
                if (
                    s.tag.length &&
                    !s.tag.every(function (t) {
                        return (p.tags || []).indexOf(t) > -1;
                    })
                )
                    return false;
                if (p.price < s.min || (s.max < MAX && p.price > s.max)) return false;
                if (p.rating < s.rating) return false;
                if (s.q) {
                    var hay = [
                        p.name,
                        catName[p.cat],
                        brandName[p.brand],
                        p.desc,
                        (p.tags || []).join(" "),
                        p.specs
                            .map(function (x) {
                                return x[1];
                            })
                            .join(" "),
                    ]
                        .join(" ")
                        .toLowerCase();
                    if (
                        !s.q.split(/\s+/).every(function (w) {
                            return hay.indexOf(w) > -1 || (w.length > 3 && /s$/.test(w) && hay.indexOf(w.slice(0, -1)) > -1);
                        })
                    )
                        return false;
                }
                return true;
            });
            var mode = sortSel ? sortSel.value : "featured";
            var P = function (el) {
                return byId[el.getAttribute("data-es-product")];
            };
            matched.sort(function (a, b) {
                if (mode === "price-asc") return P(a).price - P(b).price;
                if (mode === "price-desc") return P(b).price - P(a).price;
                if (mode === "rating") return P(b).rating - P(a).rating || P(b).reviews - P(a).reviews;
                if (mode === "newest")
                    return parseFloat(a.getAttribute("data-order")) - parseFloat(b.getAttribute("data-order"));
                return a._i - b._i;
            });
            var pages = Math.max(1, Math.ceil(matched.length / per));
            page = Math.min(page, pages);
            var start = (page - 1) * per,
                visible = matched.slice(start, start + per);
            items.forEach(function (it) {
                it.hidden = true;
            });
            visible.forEach(function (it) {
                grid.appendChild(it);
                it.hidden = false;
                if (!reduced()) {
                    it.classList.remove("ars-filter-in");
                    void it.offsetWidth;
                    it.classList.add("ars-filter-in");
                }
            });
            if (empty) empty.hidden = matched.length > 0;
            grid.hidden = !matched.length;
            if (countEl)
                countEl.innerHTML = matched.length
                    ? "Showing <strong>" +
                    (start + 1) +
                    "–" +
                    (start + visible.length) +
                    "</strong> of <strong>" +
                    matched.length +
                    "</strong> products"
                    : "No products found";
            $$("[data-es-total]", shop).forEach(function (el) {
                el.textContent = matched.length;
            });
            /* chips */
            if (chipsEl) {
                var chips = [];
                if (urlTag) chips.push(["urltag", urlTag === "sale" ? "On sale" : urlTag === "new" ? "New arrivals" : urlTag]);
                if (s.q) chips.push(["q", "“" + s.q + "”"]);
                $$("input:checked", form).forEach(function (f) {
                    chips.push([f.name + ":" + f.value, f.name === "rating" ? f.value + "+ stars" : labelOf(f)]);
                });
                if (min && (+min.value > 0 || +max.value < MAX))
                    chips.push(["price", money(+min.value).replace(".00", "") + " – " + money(+max.value).replace(".00", "")]);
                chipsEl.innerHTML =
                    chips
                        .map(function (c) {
                            return (
                                '<button type="button" class="ars-chip" data-chip="' +
                                esc(c[0]) +
                                '">' +
                                esc(c[1]) +
                                " " +
                                svg("close") +
                                '<span class="ars-visually-hidden">Remove filter</span></button>'
                            );
                        })
                        .join("") +
                    (chips.length > 1
                        ? '<button type="button" class="ars-chip ars-chip--clear" data-es-filter-reset>Clear all</button>'
                        : "");
            }
            /* pagination */
            if (pager) {
                if (pages < 2) pager.innerHTML = "";
                else {
                    var h =
                        '<button type="button" data-page="' +
                        (page - 1) +
                        '" aria-label="Previous page"' +
                        (page === 1 ? " disabled" : "") +
                        ">" +
                        svg("chev-left") +
                        "</button>";
                    for (var i = 1; i <= pages; i++)
                        h +=
                            '<button type="button" data-page="' +
                            i +
                            '"' +
                            (i === page ? ' aria-current="page"' : "") +
                            ' aria-label="Page ' +
                            i +
                            '">' +
                            i +
                            "</button>";
                    h +=
                        '<button type="button" data-page="' +
                        (page + 1) +
                        '" aria-label="Next page"' +
                        (page === pages ? " disabled" : "") +
                        ">" +
                        svg("chev-right") +
                        "</button>";
                    pager.innerHTML = h;
                }
            }
            renderCounts();
        };
        var resetAll = function () {
            form.reset();
            urlTag = "";
            if (min) {
                min.value = 0;
                max.value = MAX;
                showRange();
            }
            if (search) search.value = "";
            apply(true);
        };
        form.addEventListener("change", function (e) {
            if (e.target.type !== "range") apply(true);
        });
        form.addEventListener("submit", function (e) {
            e.preventDefault();
        });
        if (search) {
            var tmr;
            search.addEventListener("input", function () {
                clearTimeout(tmr);
                tmr = setTimeout(function () {
                    apply(true);
                }, 120);
            });
        }
        if (sortSel)
            sortSel.addEventListener("change", function () {
                apply(true);
            });
        shop.addEventListener("click", function (e) {
            if (e.target.closest("[data-es-filter-reset]")) {
                resetAll();
                return;
            }
            var chip = e.target.closest("[data-chip]");
            if (chip && chipsEl.contains(chip)) {
                var k = chip.getAttribute("data-chip");
                if (k === "urltag") urlTag = "";
                else if (k === "q") search.value = "";
                else if (k === "price") {
                    min.value = 0;
                    max.value = MAX;
                    showRange();
                } else {
                    var parts = k.split(":");
                    var b = $('input[name="' + parts[0] + '"][value="' + parts[1] + '"]', form);
                    if (b) b.checked = false;
                }
                apply(true);
                return;
            }
            var pb = e.target.closest("[data-page]");
            if (pb && pager.contains(pb) && !pb.disabled) {
                page = parseInt(pb.getAttribute("data-page"), 10);
                apply(false);
                window.scrollTo({
                    top: grid.getBoundingClientRect().top + window.scrollY - 180,
                    behavior: reduced() ? "auto" : "smooth",
                });
            }
        });
        showRange();
        apply(true);
    });

    /* Product page hydration + colour → image */
    $$("[data-es-single]").forEach(function (single) {
        /* Colour swatch → matching gallery image */
        single.addEventListener("change", function (e) {
            var img = e.target.getAttribute && e.target.getAttribute("data-es-swatch-img");
            if (!img) return;
            var thumb = $$("[data-ar-gallery-thumb]", single).filter(function (t) {
                return t.getAttribute("data-src") === img;
            })[0];
            if (thumb) thumb.click();
        });
        var rv = $("[data-es-open-reviews]");
        if (rv)
            rv.addEventListener("click", function (e) {
                var tab = document.getElementById("ars-tab-reviews");
                if (tab) {
                    e.preventDefault();
                    tab.click();
                    tab.scrollIntoView({ behavior: reduced() ? "auto" : "smooth", block: "center" });
                    tab.focus({ preventScroll: true });
                }
            });
    });

    /* Shared totals output */
    var outTotals = function (scope, t) {
        var o = function (sel, v) {
            $$(sel, scope).forEach(function (el) {
                el.textContent = v;
            });
        };
        o("[data-es-subtotal]", money(t.sub));
        o("[data-es-discount]", "−" + money(t.discount));
        o("[data-es-shipping]", t.shipping ? money(t.shipping) : "Free");
        o("[data-es-total]", money(t.total));
        o("[data-es-coupon-code]", t.coupon ? "(" + t.coupon + ")" : "");
        o("[data-es-items-count]", t.items + (t.items === 1 ? " item" : " items"));
        $$("[data-es-discount-row]", scope).forEach(function (r) {
            r.hidden = !t.discount;
        });
    };

    /* Cart page */
    $$("[data-es-cart-page]").forEach(function (page) {
        var rows = $("[data-es-cart-rows]", page);
        var draw = function () {
            var t = totals();
            rows.innerHTML = state.cart
                .map(function (l) {
                    var p = byId[l.id];
                    return (
                        '<tr data-es-line="' +
                        esc(l.key) +
                        '"><td><div class="ars-line"><a class="ars-line__img ars-es-line__img" href="' +
                        url(p) +
                        '"><img src="' +
                        src(lineImg(l), true) +
                        '" alt="" width="600" height="450"></a><div><span class="ars-es-card__cat">' +
                        esc(catName[p.cat]) +
                        '</span><h3 class="ars-line__title ars-es-line__title"><a href="' +
                        url(p) +
                        '">' +
                        esc(p.name) +
                        '</a></h3><p class="ars-line__meta">' +
                        (l.color ? "Colour: " + esc(l.color) : "") +
                        "</p>" +
                        stars(p.rating, p.reviews) +
                        "</div></div></td>" +
                        '<td data-label="Price">' +
                        money(p.price) +
                        (p.old ? ' <del class="ars-es-muted">' + money(p.old) + "</del>" : "") +
                        '</td><td data-label="Quantity">' +
                        qtyHtml(l, p.short) +
                        '</td><td data-label="Total" class="ars-cart__total-cell">' +
                        money(p.price * l.qty) +
                        '</td><td><button type="button" class="ars-es-remove" data-es-remove="' +
                        esc(l.key) +
                        '" aria-label="Remove ' +
                        esc(p.short) +
                        ' from cart">' +
                        svg("close") +
                        "</button></td></tr>"
                    );
                })
                .join("");
            var empty = !state.cart.length;
            $$("[data-es-cart-filled]", page).forEach(function (el) {
                el.hidden = empty;
            });
            $$("[data-es-cart-empty]", page).forEach(function (el) {
                el.hidden = !empty;
            });
            outTotals(page, t);
            var meter = $("[data-es-ship-meter]", page);
            if (meter) {
                var left = FREE_OVER - (t.sub - t.discount);
                $("[data-es-ship-text]", meter).innerHTML =
                    left > 0
                        ? "Add <strong>" + money(left) + "</strong> more for free shipping."
                        : "<strong>You’ve unlocked free shipping.</strong>";
                $("i", meter).style.setProperty("--w", Math.min(100, ((t.sub - t.discount) / FREE_OVER) * 100) + "%");
                meter.hidden = empty;
            }
            $$("[data-es-checkout-link]", page).forEach(function (a) {
                a.classList.toggle("is-disabled", empty);
                a.setAttribute("aria-disabled", String(empty));
                if (empty) a.setAttribute("tabindex", "-1");
                else a.removeAttribute("tabindex");
            });
        };
        page.addEventListener("click", function (e) {
            var a = e.target.closest("[data-es-checkout-link]");
            if (a && !state.cart.length) e.preventDefault();
        });
        var coupon = $("[data-es-coupon]", page);
        if (coupon) {
            var msg = $("[data-es-coupon-msg]", coupon),
                input = $("input", coupon);
            if (state.coupon) {
                input.value = state.coupon;
                msg.textContent = "Code " + state.coupon + " applied: " + COUPONS[state.coupon].label + ".";
            }
            coupon.addEventListener("submit", function (e) {
                e.preventDefault();
                var code = input.value.trim().toUpperCase();
                msg.classList.remove("is-error");
                input.removeAttribute("aria-invalid");
                if (!code) {
                    state.coupon = "";
                    save("coupon");
                    msg.textContent = "Coupon removed.";
                    return;
                }
                if (!COUPONS[code]) {
                    msg.textContent = "“" + code + "” isn’t a valid code. Try ARSHAN10.";
                    msg.classList.add("is-error");
                    input.setAttribute("aria-invalid", "true");
                    return;
                }
                state.coupon = code;
                save("coupon");
                msg.textContent = "Code " + code + " applied: " + COUPONS[code].label + ".";
            });
        }
        pageRenderers.push(draw);
    });

    /* Checkout */
    $$("form[data-es-checkout]").forEach(function (form) {
        var lines = $("[data-es-checkout-lines]", form),
            notice = $("[data-es-checkout-empty]");
        var method = function () {
            var r = $('input[name="shipping"]:checked', form);
            return r ? r.value : "standard";
        };
        var draw = function () {
            var t = totals(method());
            lines.innerHTML =
                state.cart
                    .map(function (l) {
                        var p = byId[l.id];
                        return (
                            '<div class="ars-mini-line ars-es-mini-line"><div class="ars-mini-line__img"><img src="' +
                            src(lineImg(l), true) +
                            '" alt="" width="600" height="450"><b>' +
                            l.qty +
                            "</b></div><div><strong>" +
                            esc(p.name) +
                            "</strong><small>" +
                            (l.color ? esc(l.color) + " · " : "") +
                            "Qty " +
                            l.qty +
                            " × " +
                            money(p.price) +
                            "</small></div><span>" +
                            money(p.price * l.qty) +
                            "</span></div>"
                        );
                    })
                    .join("") ||
                '<p class="ars-es-muted">No items yet. <a class="ars-link" href="shop-grid.html">Browse products</a></p>';
            outTotals(form, t);
            var std = $("[data-es-standard-cost]", form);
            if (std) std.textContent = t.sub - t.discount >= FREE_OVER ? "Free" : money(STD_SHIP);
            if (notice) notice.hidden = !!state.cart.length;
            var btn = $("[data-es-place-order]", form);
            if (btn) btn.disabled = !state.cart.length;
        };
        var payPanels = function () {
            $$('input[name="payment"]', form).forEach(function (r) {
                var panel = document.getElementById(r.getAttribute("aria-controls") || "");
                if (!panel) return;
                panel.hidden = !r.checked;
                $$("input, select", panel).forEach(function (f) {
                    f.disabled = !r.checked;
                });
            });
        };
        form.addEventListener("change", function (e) {
            if (e.target.name === "shipping") draw();
            if (e.target.name === "payment") payPanels();
        });
        $$("[data-es-format]", form).forEach(function (f) {
            f.addEventListener("input", function () {
                var d = f.value.replace(/\D/g, "");
                f.value =
                    f.getAttribute("data-es-format") === "card"
                        ? d.slice(0, 16).replace(/(.{4})(?=.)/g, "$1 ")
                        : d.slice(0, 4).replace(/^(\d{2})(?=\d)/, "$1 / ");
            });
        });
        /* prefill from the signed-in demo user */
        if (state.user) {
            var f1 = $("#ars-co-first", form),
                f2 = $("#ars-co-last", form),
                f3 = $("#ars-co-email", form);
            if (f1 && !f1.value) f1.value = state.user.first;
            if (f2 && !f2.value) f2.value = state.user.last || "";
            if (f3 && !f3.value) f3.value = state.user.email;
        }
        var errFor = function (f) {
            var w = f.closest(".ars-field, .ars-check");
            return w ? $(".ars-field__error", w) : null;
        };
        var check = function (f) {
            var t = "",
                label = f.getAttribute("data-label") || "This field";
            if (f.validity.valueMissing)
                t =
                    f.type === "checkbox"
                        ? f.getAttribute("data-required-msg") || "Please accept to continue."
                        : label + " is required.";
            else if (f.validity.typeMismatch && f.type === "email") t = "Enter a valid email, like name@example.com.";
            else if (f.validity.patternMismatch) t = f.getAttribute("data-pattern-msg") || "Please check the format.";
            if (t) f.setAttribute("aria-invalid", "true");
            else f.removeAttribute("aria-invalid");
            var o = errFor(f);
            if (o) o.textContent = t;
            return !t;
        };
        var fields = function () {
            return $$("input, select, textarea", form).filter(function (f) {
                return !f.disabled && f.type !== "radio" && f.type !== "submit";
            });
        };
        fields().forEach(function (f) {
            f.addEventListener("blur", function () {
                if (f.value || f.hasAttribute("aria-invalid")) check(f);
            });
            f.addEventListener("input", function () {
                if (f.hasAttribute("aria-invalid")) check(f);
            });
        });
        form.addEventListener("submit", function (e) {
            e.preventDefault();
            var msg = $("[data-es-form-msg]", form);
            if (!state.cart.length) {
                if (msg) {
                    msg.textContent = "Your cart is empty.";
                    msg.classList.add("is-error");
                }
                return;
            }
            var bad = fields().filter(function (f) {
                return !check(f);
            });
            if (bad.length) {
                if (msg) {
                    msg.textContent =
                        "Please complete the " + bad.length + " highlighted " + (bad.length === 1 ? "field." : "fields.");
                    msg.classList.add("is-error");
                }
                bad[0].focus();
                return;
            }
            var v = function (id) {
                var el = document.getElementById(id);
                return el ? el.value.trim() : "";
            };
            var t = totals(method());
            var now = new Date();
            var order = {
                no: "#AR-" + String(Math.floor(100000 + Math.random() * 900000)),
                date: now.toLocaleDateString("en-US", { month: "long", day: "numeric", year: "numeric" }),
                email: v("ars-co-email"),
                name: v("ars-co-first") + " " + v("ars-co-last"),
                phone: v("ars-co-phone"),
                address: [v("ars-co-address"), v("ars-co-apartment"), v("ars-co-city") + ", " + v("ars-co-zip"), v("ars-co-country")].filter(
                    Boolean,
                ),
                payment: ($('input[name="payment"]:checked', form) || {}).value || "Credit / Debit Card",
                shipMethod:
                    method() === "express" ? "Express Delivery · 1–2 business days" : "Standard Delivery · 3–5 business days",
                items: state.cart.map(function (l) {
                    var p = byId[l.id];
                    return { id: l.id, name: p.name, img: lineImg(l), color: l.color, qty: l.qty, price: p.price };
                }),
                sub: t.sub,
                discount: t.discount,
                coupon: t.coupon,
                shipping: t.shipping,
                total: t.total,
                status: "Processing",
            };
            write(KEY.last, order);
            var orders = read(KEY.orders, []);
            orders.unshift(order);
            write(KEY.orders, orders.slice(0, 20));
            if ($("#ars-co-account", form) && $("#ars-co-account", form).checked && !state.user)
                write(KEY.user, { first: v("ars-co-first"), last: v("ars-co-last"), email: v("ars-co-email") });
            var btn = $("[data-es-place-order]", form);
            if (btn) {
                btn.disabled = true;
                $("span", btn).textContent = "Placing order…";
            }
            if (msg) {
                msg.classList.remove("is-error");
                msg.textContent = "Processing your order…";
            }
            state.cart = [];
            write(KEY.cart, []);
            state.coupon = "";
            write(KEY.coupon, "");
            setTimeout(
                function () {
                    location.href = form.getAttribute("action") || "order-confirmation.html";
                },
                reduced() ? 0 : 700,
            );
        });
        payPanels();
        pageRenderers.push(draw);
    });

    /* Order confirmation */
    $$("[data-es-order]").forEach(function (box) {
        var o = read(KEY.last, null);
        if (!o) return; /* keeps the sample order */
        var put = function (sel, v, html) {
            $$(sel, box).forEach(function (el) {
                if (html) el.innerHTML = v;
                else el.textContent = v;
            });
        };
        put("[data-es-order-no]", o.no);
        put("[data-es-order-date]", o.date);
        put("[data-es-order-email]", o.email);
        put("[data-es-order-pay]", o.payment);
        put("[data-es-order-total]", money(o.total));
        put("[data-es-order-sub]", money(o.sub));
        put("[data-es-order-ship]", o.shipping ? money(o.shipping) : "Free");
        put("[data-es-order-discount]", "−" + money(o.discount));
        $$("[data-es-order-discount-row]", box).forEach(function (r) {
            r.hidden = !o.discount;
        });
        var n = o.items.reduce(function (a, i) {
            return a + i.qty;
        }, 0);
        put("[data-es-order-count]", n + (n === 1 ? " item" : " items"));
        put(
            "[data-es-order-items]",
            o.items
                .map(function (i) {
                    return (
                        '<li class="ars-es-oline"><img src="' +
                        src(i.img, true) +
                        '" alt="" width="600" height="450"><div><strong>' +
                        esc(i.name) +
                        "</strong><small>" +
                        (i.color ? esc(i.color) + " · " : "") +
                        "Qty " +
                        i.qty +
                        " × " +
                        money(i.price) +
                        "</small></div><span>" +
                        money(i.price * i.qty) +
                        "</span></li>"
                    );
                })
                .join(""),
            true,
        );
        put(
            "[data-es-order-address]",
            "<strong>" +
            esc(o.name) +
            "</strong><br>" +
            o.address.map(esc).join("<br>") +
            (o.phone ? "<br>" + esc(o.phone) : ""),
            true,
        );
        put("[data-es-order-shipmethod]", o.shipMethod);
    });

    /* My account */
    var SAMPLE_ORDERS = [
        { no: "#AR-12345", date: "September 30, 2026", items: [{ qty: 2 }], total: 808, status: "Completed" },
        { no: "#AR-12344", date: "September 12, 2026", items: [{ qty: 1 }], total: 299, status: "Shipped" },
        { no: "#AR-12343", date: "August 28, 2026", items: [{ qty: 3 }], total: 1527, status: "Completed" },
    ];
    var statusCls = { Completed: "ok", Shipped: "info", Processing: "wait" };
    $$("[data-es-orders]").forEach(function (tb) {
        var all = read(KEY.orders, []).concat(SAMPLE_ORDERS);
        var lim = parseInt(tb.getAttribute("data-limit") || "0", 10);
        tb.innerHTML = (lim ? all.slice(0, lim) : all)
            .map(function (o) {
                var n = o.items.reduce(function (a, i) {
                    return a + i.qty;
                }, 0);
                return (
                    "<tr><td><strong>" +
                    esc(o.no) +
                    "</strong></td><td>" +
                    esc(o.date) +
                    "</td><td>" +
                    n +
                    (n === 1 ? " item" : " items") +
                    "</td><td>" +
                    money(o.total) +
                    '</td><td><span class="ars-es-status ars-es-status--' +
                    (statusCls[o.status] || "info") +
                    '">' +
                    o.status +
                    '</span></td><td><a href="' +
                    (o.email ? "order-confirmation.html" : "shop-grid.html") +
                    '">' +
                    (o.email ? "View" : "Buy again") +
                    "</a></td></tr>"
                );
            })
            .join("");
        $$('[data-es-stat="orders"]').forEach(function (el) {
            el.textContent = all.length;
        });
    });
    $$("[data-es-wishlist-grid]").forEach(function (g) {
        var empty = $("[data-es-wishlist-empty]");
        var draw = function () {
            var key = state.wishlist.join(",");
            if (g._key !== key) {
                g.innerHTML = state.wishlist
                    .map(function (id) {
                        return cardHtml(byId[id]);
                    })
                    .join("");
                g._key = key;
            }
            g.hidden = !state.wishlist.length;
            if (empty) empty.hidden = !!state.wishlist.length;
        };
        pageRenderers.push(draw);
    });

    /* Blog & contact */
    var bq = $("[data-es-blog-search]");
    if (bq && params.get("q")) {
        bq.value = params.get("q");
        bq.dispatchEvent(new Event("input", { bubbles: true }));
    }
    var subj = $("[data-es-subject]");
    if (subj && params.get("subject")) {
        var so = $('option[value="' + params.get("subject").replace(/[^a-z]/g, "") + '"]', subj);
        if (so) subj.value = so.value;
    }

    render();
    window.Arshan = window.Arshan || {};
    window.Arshan.electronics = {
        state: state,
        addToCart: addToCart,
        openDrawer: openDrawer,
        closeDrawer: closeDrawer,
        totals: totals,
        reset: function () {
            Object.keys(KEY).forEach(function (k) {
                write(KEY[k], null);
            });
            location.reload();
        },
    };
})();
