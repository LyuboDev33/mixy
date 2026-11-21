/* Shop scripts */
(function () {
  "use strict";
  if (window.__arshanShop) return;
  window.__arshanShop = true;

  var reduced = function () {
    return window.matchMedia("(prefers-reduced-motion: reduce)").matches;
  };
  var $$ = function (sel, scope) {
    return Array.prototype.slice.call((scope || document).querySelectorAll(sel));
  };
  var money = function (n) {
    return "$" + (Math.round(n * 100) / 100).toFixed(2);
  };
  var esc = function (s) {
    var d = document.createElement("div");
    d.textContent = s == null ? "" : String(s);
    return d.innerHTML;
  };

  /* Toasts */
  var toastWrap = null;
  var toast = function (message, opts) {
    opts = opts || {};
    if (!toastWrap) {
      toastWrap = document.createElement("div");
      toastWrap.className = "ars-toasts";
      toastWrap.setAttribute("role", "status");
      toastWrap.setAttribute("aria-live", "polite");
      document.body.appendChild(toastWrap);
    }
    var t = document.createElement("div");
    t.className = "ars-toast";
    t.innerHTML =
      (opts.img
        ? '<img src="' + esc(opts.img) + '" alt="">'
        : '<i class="ars-core-icon ars-icon ars-i-check" aria-hidden="true"></i>') +
      "<span>" +
      esc(message) +
      "</span>" +
      (opts.href ? '<a href="' + esc(opts.href) + '">' + esc(opts.linkText || "View") + "</a>" : "");
    toastWrap.appendChild(t);
    while (toastWrap.children.length > 3) toastWrap.removeChild(toastWrap.firstChild);
    setTimeout(function () {
      t.classList.add("is-leaving");
      setTimeout(function () {
        t.remove();
      }, 300);
    }, 3200);
  };

  /* Header counters */
  var setCount = function (sel, value) {
    $$(sel).forEach(function (el) {
      el.textContent = value;
      if (value > 0) el.removeAttribute("data-zero");
      else el.setAttribute("data-zero", "");
      if (!reduced()) {
        el.classList.remove("is-bump");
        void el.offsetWidth;
        el.classList.add("is-bump");
      }
      var label = el.closest("[data-ar-count-label]");
      if (label) label.setAttribute("aria-label", label.getAttribute("data-ar-count-label").replace("{n}", value));
    });
  };
  var getCount = function (sel) {
    var el = document.querySelector(sel);
    return el ? parseInt(el.textContent, 10) || 0 : 0;
  };

  /* Quantity steppers */
  var qtyInput = function (wrap) {
    return wrap.querySelector("input");
  };
  var syncQtyButtons = function (wrap) {
    var input = qtyInput(wrap),
      v = parseInt(input.value, 10) || 0;
    var min = parseInt(input.min || "1", 10),
      max = parseInt(input.max || "99", 10);
    $$("[data-ar-qty-step]", wrap).forEach(function (b) {
      var step = parseInt(b.getAttribute("data-ar-qty-step"), 10);
      b.disabled = step < 0 ? v <= min : v >= max;
    });
  };
  $$("[data-ar-qty]").forEach(function (wrap) {
    var input = qtyInput(wrap);
    if (!input) return;
    var clamp = function () {
      var min = parseInt(input.min || "1", 10),
        max = parseInt(input.max || "99", 10);
      var v = parseInt(input.value, 10);
      input.value = isNaN(v) ? min : Math.min(max, Math.max(min, v));
      syncQtyButtons(wrap);
    };
    wrap.addEventListener("click", function (e) {
      var b = e.target.closest("[data-ar-qty-step]");
      if (!b || b.disabled) return;
      input.value = (parseInt(input.value, 10) || 0) + parseInt(b.getAttribute("data-ar-qty-step"), 10);
      clamp();
      input.dispatchEvent(new Event("change", { bubbles: true }));
    });
    input.addEventListener("change", clamp);
    clamp();
  });

  /* Add to cart */
  document.addEventListener("click", function (e) {
    var btn = e.target.closest("[data-ar-add-to-cart]");
    if (!btn || btn.disabled) return;
    e.preventDefault();
    var card = btn.closest("[data-ar-product]");
    var name = btn.getAttribute("data-name") || (card && card.getAttribute("data-name")) || "Item";
    var img = btn.getAttribute("data-img") || (card && card.getAttribute("data-img")) || "";
    var form = btn.closest("[data-ar-buy-form]");
    var qty = 1;
    if (form) {
      var q = form.querySelector("[data-ar-qty] input");
      if (q) qty = parseInt(q.value, 10) || 1;
      var size = form.querySelector('input[name="size"]:checked');
      if (form.querySelector('input[name="size"]') && !size) {
        toast("Please choose a size first.");
        var first = form.querySelector('input[name="size"]:not(:disabled)');
        if (first) first.focus();
        return;
      }
      if (size) name += " – " + size.value;
    }
    setCount("[data-ar-cart-count]", getCount("[data-ar-cart-count]") + qty);
    btn.classList.add("is-added");
    setTimeout(function () {
      btn.classList.remove("is-added");
    }, 1600);
    if (btn.hasAttribute("data-ar-redirect")) {
      location.href = btn.getAttribute("data-ar-redirect");
      return;
    }
    toast(name + (qty > 1 ? " ×" + qty : "") + " added to your bag", {
      img: img,
      href: btn.getAttribute("data-cart-url") || "cart.html",
      linkText: "View bag",
    });
  });

  /* Wishlist toggle */
  document.addEventListener("click", function (e) {
    var btn = e.target.closest("button[data-ar-wishlist]");
    if (!btn) return;
    var on = btn.getAttribute("aria-pressed") !== "true";
    btn.setAttribute("aria-pressed", String(on));
    var name =
      btn.getAttribute("data-name") || (btn.closest("[data-ar-product]") || btn).getAttribute("data-name") || "Item";
    btn.setAttribute("aria-label", (on ? "Remove " : "Add ") + name + (on ? " from wishlist" : " to wishlist"));
    setCount("[data-ar-wish-count]", Math.max(0, getCount("[data-ar-wish-count]") + (on ? 1 : -1)));
    if (on)
      toast(name + " saved to your wishlist", {
        href: btn.getAttribute("data-wishlist-url") || "wishlist.html",
        linkText: "Wishlist",
      });
  });

  /* Cart page */
  $$("[data-ar-cart]").forEach(function (cart) {
    var freeOver = parseFloat(cart.getAttribute("data-free-over") || "150");
    var shipRate = parseFloat(cart.getAttribute("data-shipping-rate") || "12");
    var taxRate = parseFloat(cart.getAttribute("data-tax-rate") || "0");
    var discountPct = 0;
    var out = function (sel, v) {
      $$(sel, cart).forEach(function (el) {
        el.textContent = v;
      });
    };
    var update = function () {
      var rows = $$("[data-ar-cart-row]", cart),
        sub = 0,
        items = 0;
      rows.forEach(function (row) {
        var q = parseInt(row.querySelector("[data-ar-qty] input").value, 10) || 1;
        var line = q * parseFloat(row.getAttribute("data-price"));
        sub += line;
        items += q;
        var lt = row.querySelector("[data-ar-line-total]");
        if (lt) lt.textContent = money(line);
      });
      var discount = sub * discountPct;
      var ship = sub - discount >= freeOver || !rows.length ? 0 : shipRate;
      var tax = (sub - discount) * taxRate;
      out("[data-ar-subtotal]", money(sub));
      out("[data-ar-discount]", "−" + money(discount));
      $$("[data-ar-discount-row]", cart).forEach(function (r) {
        r.hidden = !discountPct;
      });
      out("[data-ar-shipping]", ship ? money(ship) : "Free");
      out("[data-ar-tax]", money(tax));
      out("[data-ar-total]", money(sub - discount + ship + tax));
      out("[data-ar-items-count]", items + (items === 1 ? " item" : " items"));
      setCount("[data-ar-cart-count]", items);
      $$("[data-ar-ship-meter]", cart).forEach(function (m) {
        var left = freeOver - (sub - discount);
        var txt = m.querySelector("[data-ar-ship-text]");
        if (txt)
          txt.innerHTML =
            left > 0
              ? "You’re <strong>" + money(left) + "</strong> away from free shipping."
              : "<strong>You’ve unlocked free shipping.</strong>";
        m.querySelector("i").style.setProperty("--w", Math.min(100, ((sub - discount) / freeOver) * 100) + "%");
      });
      var empty = !rows.length;
      $$("[data-ar-cart-filled]", cart).forEach(function (el) {
        el.hidden = empty;
      });
      $$("[data-ar-cart-empty]", cart).forEach(function (el) {
        el.hidden = !empty;
      });
    };
    cart.addEventListener("change", function (e) {
      if (e.target.closest("[data-ar-qty]")) update();
    });
    cart.addEventListener("click", function (e) {
      var rm = e.target.closest("[data-ar-remove]");
      if (!rm) return;
      var row = rm.closest("[data-ar-cart-row]");
      var done = function () {
        row.remove();
        update();
      };
      if (reduced()) return done();
      row.classList.add("is-removing");
      setTimeout(done, 380);
    });
    var coupon = cart.querySelector("form[data-ar-coupon]");
    if (coupon) {
      var codes = { ARSHAN10: 0.1, WELCOME15: 0.15 };
      var msg = coupon.querySelector("[data-ar-coupon-msg]");
      coupon.addEventListener("submit", function (e) {
        e.preventDefault();
        var input = coupon.querySelector("input");
        var code = input.value.trim().toUpperCase();
        msg.classList.remove("is-error");
        if (!code) {
          msg.textContent = "Enter a promo code.";
          msg.classList.add("is-error");
          input.focus();
          return;
        }
        if (!codes[code]) {
          msg.textContent = "“" + code + "” isn’t a valid code. Try ARSHAN10.";
          msg.classList.add("is-error");
          input.setAttribute("aria-invalid", "true");
          return;
        }
        input.removeAttribute("aria-invalid");
        discountPct = codes[code];
        msg.textContent = "Code " + code + " applied: " + Math.round(discountPct * 100) + "% off your order.";
        update();
      });
    }
    update();
  });

  /* Wishlist page */
  $$("[data-ar-wishlist-page]").forEach(function (page) {
    var sync = function () {
      var n = $$("[data-ar-wish-row]", page).length;
      $$("[data-ar-wish-filled]", page).forEach(function (el) {
        el.hidden = !n;
      });
      $$("[data-ar-wish-empty]", page).forEach(function (el) {
        el.hidden = !!n;
      });
      $$("[data-ar-wish-total]", page).forEach(function (el) {
        el.textContent = n + (n === 1 ? " item" : " items");
      });
      setCount("[data-ar-wish-count]", n);
    };
    page.addEventListener("click", function (e) {
      var rm = e.target.closest("[data-ar-remove]");
      if (!rm) return;
      var row = rm.closest("[data-ar-wish-row]");
      var done = function () {
        row.remove();
        sync();
      };
      if (reduced()) return done();
      row.classList.add("is-removing");
      setTimeout(done, 380);
    });
    sync();
  });

  /* Checkout */
  $$("form[data-ar-checkout]").forEach(function (form) {
    var sub = parseFloat(form.getAttribute("data-subtotal") || "0");
    var tax = parseFloat(form.getAttribute("data-tax") || "0");
    var discount = parseFloat(form.getAttribute("data-discount") || "0");
    var totals = function () {
      var r = form.querySelector('input[name="shipping"]:checked');
      var ship = r ? parseFloat(r.getAttribute("data-cost") || "0") : 0;
      $$("[data-ar-shipping]", form).forEach(function (el) {
        el.textContent = ship ? money(ship) : "Free";
      });
      $$("[data-ar-total]", form).forEach(function (el) {
        el.textContent = money(sub - discount + ship + tax);
      });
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
      if (e.target.name === "shipping") totals();
      if (e.target.name === "payment") payPanels();
    });
    /* card number / expiry formatting */
    $$("[data-ar-format]", form).forEach(function (f) {
      f.addEventListener("input", function () {
        var d = f.value.replace(/\D/g, "");
        if (f.getAttribute("data-ar-format") === "card") f.value = d.slice(0, 16).replace(/(.{4})(?=.)/g, "$1 ");
        if (f.getAttribute("data-ar-format") === "expiry") f.value = d.slice(0, 4).replace(/^(\d{2})(?=\d)/, "$1 / ");
      });
    });
    var errFor = function (f) {
      var w = f.closest(".ars-field, .ars-check");
      return w ? w.querySelector(".ars-field__error") : null;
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
      var o = errFor(f);
      if (t) f.setAttribute("aria-invalid", "true");
      else f.removeAttribute("aria-invalid");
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
    form.setAttribute("novalidate", "");
    form.addEventListener("submit", function (e) {
      e.preventDefault();
      var bad = fields().filter(function (f) {
        return !check(f);
      });
      var msg = form.querySelector("[data-ar-form-msg]");
      if (bad.length) {
        if (msg) {
          msg.textContent =
            "Please complete the " + bad.length + " highlighted " + (bad.length === 1 ? "field." : "fields.");
          msg.classList.add("is-error");
        }
        bad[0].focus();
        return;
      }
      var btn = form.querySelector("[type=submit]");
      if (btn) {
        btn.disabled = true;
        btn.querySelector("span")
          ? (btn.querySelector("span").textContent = "Placing order…")
          : (btn.textContent = "Placing order…");
      }
      if (msg) {
        msg.classList.remove("is-error");
        msg.textContent = "Processing your order…";
      }
      setTimeout(
        function () {
          location.href = form.getAttribute("action") || "order-confirmation.html";
        },
        reduced() ? 0 : 700,
      );
    });
    totals();
    payPanels();
  });

  /* Product gallery */
  $$("[data-ar-gallery]").forEach(function (g) {
    var main = g.querySelector("[data-ar-gallery-main]");
    var img = main && main.querySelector("img");
    var thumbs = $$("[data-ar-gallery-thumb]", g);
    var counter = g.querySelector("[data-ar-gallery-count]");
    if (!img || !thumbs.length) return;
    var index = 0;
    var show = function (i) {
      index = (i + thumbs.length) % thumbs.length;
      var t = thumbs[index];
      thumbs.forEach(function (x) {
        x.setAttribute("aria-current", String(x === t));
      });
      if (counter) counter.textContent = index + 1 + " / " + thumbs.length;
      main.classList.remove("is-zoomed");
      var swap = function () {
        img.src = t.getAttribute("data-src");
        img.alt = t.getAttribute("data-alt") || img.alt;
        img.classList.remove("is-swapping");
      };
      if (reduced()) return swap();
      img.classList.add("is-swapping");
      setTimeout(swap, 180);
    };
    thumbs.forEach(function (t, i) {
      t.addEventListener("click", function () {
        show(i);
      });
    });
    $$("[data-ar-gallery-prev]", g).forEach(function (b) {
      b.addEventListener("click", function (e) {
        e.stopPropagation();
        show(index - 1);
      });
    });
    $$("[data-ar-gallery-next]", g).forEach(function (b) {
      b.addEventListener("click", function (e) {
        e.stopPropagation();
        show(index + 1);
      });
    });
    g.addEventListener("keydown", function (e) {
      if (e.key === "ArrowLeft") {
        show(index - 1);
      }
      if (e.key === "ArrowRight") {
        show(index + 1);
      }
    });
    /* hover zoom (mouse only) */
    main.addEventListener("click", function (e) {
      if (e.target.closest("button") || !window.matchMedia("(hover: hover)").matches) return;
      main.classList.toggle("is-zoomed");
    });
    main.addEventListener("mousemove", function (e) {
      var r = main.getBoundingClientRect();
      main.style.setProperty("--zx", (((e.clientX - r.left) / r.width) * 100).toFixed(1) + "%");
      main.style.setProperty("--zy", (((e.clientY - r.top) / r.height) * 100).toFixed(1) + "%");
    });
    main.addEventListener("mouseleave", function () {
      main.classList.remove("is-zoomed");
    });
  });

  /* Variations */
  $$("[data-ar-option]").forEach(function (set) {
    var out = set.querySelector("[data-ar-option-value]");
    set.addEventListener("change", function (e) {
      if (out && e.target.checked) out.textContent = e.target.getAttribute("data-label") || e.target.value;
    });
  });

  /* Shop catalogue */
  $$("[data-ar-shop]").forEach(function (shop) {
    var grid = shop.querySelector("[data-ar-shop-grid]");
    if (!grid) return;
    var items = $$("[data-ar-product]", grid);
    items.forEach(function (it, i) {
      it._arIndex = i;
    });
    var form = shop.querySelector("[data-ar-filter-form]");
    var sortSel = shop.querySelector("[data-ar-sort]");
    var countEl = shop.querySelector("[data-ar-result-count]");
    var chipsEl = shop.querySelector("[data-ar-chips]");
    var pager = shop.querySelector("[data-ar-pagination]");
    var empty = shop.querySelector("[data-ar-shop-empty]");
    var per = parseInt(shop.getAttribute("data-per-page") || "9", 10);
    var page = 1;
    var params = new URLSearchParams(location.search);
    var tag = params.get("tag") || "";
    var query = (params.get("q") || "").trim();
    var tagNames = {
      new: "New Arrivals",
      sale: "Sale",
      bestseller: "Best Sellers",
      women: "Women",
      men: "Men",
      accessories: "Accessories",
    };

    if (form) {
      (params.get("cat") || "").split(",").forEach(function (c) {
        var box = c && form.querySelector('input[name="cat"][value="' + c.replace(/[^a-z-]/g, "") + '"]');
        if (box) box.checked = true;
      });
    }
    if (sortSel && params.get("sort")) {
      var opt = sortSel.querySelector('option[value="' + params.get("sort").replace(/[^a-z-]/g, "") + '"]');
      if (opt) sortSel.value = opt.value;
    }
    var searchInputs = $$("[data-ar-shop-search]", shop);
    searchInputs.forEach(function (s) {
      s.value = query;
    });

    var state = function () {
      var st = { cat: [], color: [], size: [], price: Infinity, rating: 0 };
      if (!form) return st;
      $$("input:checked", form).forEach(function (f) {
        if (f.name === "rating") st.rating = parseFloat(f.value);
        else if (st[f.name]) st[f.name].push(f.value);
      });
      var range = form.querySelector('input[name="price"]');
      if (range && parseFloat(range.value) < parseFloat(range.max)) st.price = parseFloat(range.value);
      return st;
    };
    var has = function (list, attr) {
      var own = attr.split(" ");
      return list.some(function (v) {
        return own.indexOf(v) > -1;
      });
    };
    var labelFor = function (input) {
      var l = input.closest("label");
      return l ? l.getAttribute("data-chip") || l.textContent.replace(/\d+\s*$/, "").trim() : input.value;
    };

    var apply = function (resetPage) {
      if (resetPage) page = 1;
      var st = state(),
        q = query.toLowerCase();
      var matched = items.filter(function (it) {
        if (st.cat.length && st.cat.indexOf(it.getAttribute("data-cat")) < 0) return false;
        if (st.color.length && !has(st.color, it.getAttribute("data-colors") || "")) return false;
        if (st.size.length && !has(st.size, it.getAttribute("data-sizes") || "")) return false;
        if (parseFloat(it.getAttribute("data-price")) > st.price) return false;
        if (parseFloat(it.getAttribute("data-rating") || "0") < st.rating) return false;
        if (tag && (it.getAttribute("data-tags") || "").split(" ").indexOf(tag) < 0) return false;
        if (q && (it.textContent + " " + (it.getAttribute("data-keywords") || "")).toLowerCase().indexOf(q) < 0)
          return false;
        return true;
      });
      var mode = sortSel ? sortSel.value : "popular";
      var num = function (el, a) {
        return parseFloat(el.getAttribute(a) || "0");
      };
      matched.sort(function (a, b) {
        if (mode === "price-asc") return num(a, "data-price") - num(b, "data-price");
        if (mode === "price-desc") return num(b, "data-price") - num(a, "data-price");
        if (mode === "rating") return num(b, "data-rating") - num(a, "data-rating");
        if (mode === "newest") return num(a, "data-order") - num(b, "data-order");
        return a._arIndex - b._arIndex;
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
        var was = it.hidden;
        it.hidden = false;
        if (was && !reduced()) {
          it.classList.remove("ars-filter-in");
          void it.offsetWidth;
          it.classList.add("ars-filter-in");
        }
      });
      if (empty) empty.hidden = matched.length > 0;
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
      /* chips */
      if (chipsEl) {
        var chips = [];
        if (tag) chips.push({ key: "tag", text: tagNames[tag] || tag });
        if (query) chips.push({ key: "q", text: "“" + query + "”" });
        if (form)
          $$("input:checked", form).forEach(function (f) {
            chips.push({ key: f.name + ":" + f.value, text: labelFor(f) });
          });
        if (st.price !== Infinity) chips.push({ key: "price", text: "Under $" + st.price });
        chipsEl.innerHTML =
          chips
            .map(function (c) {
              return (
                '<button type="button" class="ars-chip" data-chip="' +
                esc(c.key) +
                '">' +
                esc(c.text) +
                ' <i class="ars-core-icon ars-icon ars-i-close" aria-hidden="true"></i><span class="ars-visually-hidden">Remove filter</span></button>'
              );
            })
            .join("") +
          (chips.length > 1
            ? '<button type="button" class="ars-chip ars-chip--clear" data-ar-filter-reset>Clear all</button>'
            : "");
      }
      /* pagination */
      if (pager) {
        if (pages < 2) {
          pager.innerHTML = "";
        } else {
          var h =
            '<button type="button" data-page="' +
            (page - 1) +
            '" aria-label="Previous page"' +
            (page === 1 ? " disabled" : "") +
            '><i class="ars-core-icon ars-icon ars-i-chevron-left-thin" aria-hidden="true"></i></button>';
          for (var p = 1; p <= pages; p++)
            h +=
              '<button type="button" data-page="' +
              p +
              '"' +
              (p === page ? ' aria-current="page"' : "") +
              ' aria-label="Page ' +
              p +
              '">' +
              p +
              "</button>";
          h +=
            '<button type="button" data-page="' +
            (page + 1) +
            '" aria-label="Next page"' +
            (page === pages ? " disabled" : "") +
            '><i class="ars-core-icon ars-icon ars-i-chevron-right-thin" aria-hidden="true"></i></button>';
          pager.innerHTML = h;
        }
      }
      $$("[data-ar-filter-total]", shop).forEach(function (el) {
        el.textContent = matched.length;
      });
    };

    var resetAll = function () {
      if (form) {
        form.reset();
        var r = form.querySelector('input[name="price"]');
        if (r) {
          r.value = r.max;
          r.dispatchEvent(new Event("input"));
        }
      }
      tag = "";
      query = "";
      searchInputs.forEach(function (s) {
        s.value = "";
      });
      apply(true);
    };
    if (form) {
      form.addEventListener("change", function () {
        apply(true);
      });
      form.addEventListener("submit", function (e) {
        e.preventDefault();
      });
      var range = form.querySelector('input[name="price"]');
      var rangeOut = form.querySelector("[data-ar-range-output]");
      if (range) {
        var showRange = function () {
          if (rangeOut) rangeOut.textContent = "$" + range.value;
        };
        range.addEventListener("input", function () {
          showRange();
          apply(true);
        });
        showRange();
      }
    }
    if (sortSel)
      sortSel.addEventListener("change", function () {
        apply(true);
      });
    searchInputs.forEach(function (s) {
      s.addEventListener("input", function () {
        query = s.value.trim();
        apply(true);
      });
      var f = s.closest("form");
      if (f)
        f.addEventListener("submit", function (e) {
          e.preventDefault();
        });
    });
    shop.addEventListener("click", function (e) {
      if (e.target.closest("[data-ar-filter-reset]")) {
        resetAll();
        return;
      }
      var chip = e.target.closest("[data-chip]");
      if (chip && chipsEl && chipsEl.contains(chip)) {
        var key = chip.getAttribute("data-chip");
        if (key === "tag") tag = "";
        else if (key === "q") {
          query = "";
          searchInputs.forEach(function (s) {
            s.value = "";
          });
        } else if (key === "price") {
          var r = form.querySelector('input[name="price"]');
          r.value = r.max;
          r.dispatchEvent(new Event("input"));
          return;
        } else {
          var parts = key.split(":");
          var box = form.querySelector('input[name="' + parts[0] + '"][value="' + parts[1] + '"]');
          if (box) box.checked = false;
        }
        apply(true);
        return;
      }
      var pb = e.target.closest("[data-page]");
      if (pb && pager && pager.contains(pb) && !pb.disabled) {
        page = parseInt(pb.getAttribute("data-page"), 10);
        apply(false);
        var top = shop.getBoundingClientRect().top + window.scrollY - 110;
        window.scrollTo({ top: top, behavior: reduced() ? "auto" : "smooth" });
      }
    });
    apply(true);
  });

  /* Drawer */
  var drawer = null,
    drawerReturn = null,
    drawerBackdrop = null;
  var closeDrawer = function () {
    if (!drawer) return;
    drawer.classList.remove("is-open");
    if (drawerBackdrop) drawerBackdrop.classList.remove("is-open");
    document.body.style.overflow = "";
    $$('[data-ar-drawer-open="' + drawer.id + '"]').forEach(function (b) {
      b.setAttribute("aria-expanded", "false");
    });
    drawer = null;
    if (drawerReturn) drawerReturn.focus();
  };
  $$("[data-ar-drawer-open]").forEach(function (btn) {
    var panel = document.getElementById(btn.getAttribute("data-ar-drawer-open"));
    if (!panel) return;
    btn.setAttribute("aria-expanded", "false");
    btn.addEventListener("click", function () {
      if (!drawerBackdrop) {
        drawerBackdrop = document.createElement("div");
        drawerBackdrop.className = "ars-drawer-backdrop";
        drawerBackdrop.addEventListener("click", closeDrawer);
        document.body.appendChild(drawerBackdrop);
      }
      drawer = panel;
      drawerReturn = btn;
      panel.classList.add("is-open");
      drawerBackdrop.classList.add("is-open");
      document.body.style.overflow = "hidden";
      btn.setAttribute("aria-expanded", "true");
      var f = panel.querySelector("[data-ar-drawer-close], button, input");
      if (f)
        setTimeout(function () {
          f.focus();
        }, 60);
    });
  });
  document.addEventListener("click", function (e) {
    if (e.target.closest("[data-ar-drawer-close]")) closeDrawer();
  });
  document.addEventListener("keydown", function (e) {
    if (e.key === "Escape") closeDrawer();
  });
  window.addEventListener("resize", function () {
    if (drawer && window.innerWidth > 991) closeDrawer();
  });

  /* Header search panel */

  /* Dialogs & quick view */
  var openDialog = function (d) {
    if (d && d.showModal && !d.open) d.showModal();
  };
  document.addEventListener("click", function (e) {
    var opener = e.target.closest("[data-ar-dialog-open]");
    if (opener) {
      e.preventDefault();
      openDialog(document.getElementById(opener.getAttribute("data-ar-dialog-open")));
      return;
    }
    var closer = e.target.closest("[data-ar-dialog-close]");
    if (closer) {
      var d = closer.closest("dialog");
      if (d) d.close();
      return;
    }
    var qv = e.target.closest("[data-ar-quick-view]");
    if (qv) {
      var card = qv.closest("[data-ar-product]");
      var dlg = document.getElementById(qv.getAttribute("data-ar-quick-view") || "quick-view");
      if (!card || !dlg) return;
      var put = function (sel, fn) {
        $$(sel, dlg).forEach(fn);
      };
      var link = card.querySelector(".ars-product__title a");
      put("[data-qv-img]", function (el) {
        el.src = card.getAttribute("data-img");
        el.alt = card.getAttribute("data-name");
      });
      put("[data-qv-title]", function (el) {
        el.textContent = card.getAttribute("data-name");
      });
      put("[data-qv-cat]", function (el) {
        var c = card.querySelector(".ars-product__cat");
        el.textContent = c ? c.textContent : "";
      });
      put("[data-qv-price]", function (el) {
        var p = card.querySelector(".ars-price");
        el.innerHTML = p ? p.innerHTML : "";
      });
      put("[data-qv-rating]", function (el) {
        var r = card.querySelector(".ars-rating");
        el.innerHTML = r ? r.innerHTML : "";
      });
      put("[data-qv-desc]", function (el) {
        el.textContent = card.getAttribute("data-desc") || "";
      });
      put("[data-qv-link]", function (el) {
        if (link) el.href = link.getAttribute("href");
      });
      put("[data-ar-add-to-cart]", function (el) {
        el.setAttribute("data-name", card.getAttribute("data-name"));
        el.setAttribute("data-img", card.getAttribute("data-img"));
      });
      openDialog(dlg);
    }
  });
  $$("dialog.ars-dialog").forEach(function (d) {
    d.addEventListener("click", function (e) {
      if (e.target === d) d.close();
    });
  });

  /* Hash tabs */
  $$("[data-ar-hash-tabs]").forEach(function (list) {
    var go = function (id) {
      var tab = list.querySelector('[role="tab"][aria-controls="' + id + '"]');
      if (tab) {
        tab.click();
        return true;
      }
      return false;
    };
    if (location.hash) go(location.hash.slice(1));
    document.addEventListener("click", function (e) {
      var a = e.target.closest("a[data-ar-tab-link]");
      if (!a) return;
      if (go(a.getAttribute("href").slice(1))) {
        e.preventDefault();
        window.scrollTo({
          top: list.getBoundingClientRect().top + window.scrollY - 120,
          behavior: reduced() ? "auto" : "smooth",
        });
      }
    });
    list.addEventListener("click", function (e) {
      var tab = e.target.closest('[role="tab"]');
      if (tab && history.replaceState) history.replaceState(null, "", "#" + tab.getAttribute("aria-controls"));
    });
  });

  /* Rotator */
  $$("[data-ar-rotator]").forEach(function (r) {
    var kids = Array.prototype.slice.call(r.children);
    if (kids.length < 2) return;
    var i = 0;
    kids[0].classList.add("is-active");
    setInterval(function () {
      if (reduced() || document.hidden) return;
      kids[i].classList.remove("is-active");
      i = (i + 1) % kids.length;
      kids[i].classList.add("is-active");
    }, 4200);
  });

  window.Arshan = window.Arshan || {};
  window.Arshan.shop = { toast: toast, setCount: setCount };
})();
