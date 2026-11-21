/* Shared site scripts */
(function () {
  "use strict";
  if (window.__arshanInit) return; /* guard against the file being included twice */
  window.__arshanInit = true;

  var root = document.documentElement;
  root.classList.add("ars-js");

  var motionQuery = window.matchMedia("(prefers-reduced-motion: reduce)");
  var prefersReduced = function () { return motionQuery.matches; };

  /* Sticky header shadow */
  var header = document.querySelector(".ars-site-header");
  if (header) {
    var onScroll = function () { header.classList.toggle("is-scrolled", window.scrollY > 8); };
    onScroll();
    window.addEventListener("scroll", onScroll, { passive: true });
  }

  /* Mobile navigation */
  var toggle = document.querySelector(".ars-nav-toggle");
  var nav = document.getElementById("ars-primary-nav");
  if (toggle && nav) {
    var setOpen = function (open) {
      nav.classList.toggle("is-open", open);
      toggle.setAttribute("aria-expanded", String(open));
      toggle.setAttribute("aria-label", open ? "Close menu" : "Open menu");
      if (!open) nav.dispatchEvent(new CustomEvent("ar:nav-close"));
    };
    toggle.addEventListener("click", function () { setOpen(!nav.classList.contains("is-open")); });
    nav.addEventListener("click", function (e) { if (e.target.closest("a")) setOpen(false); });
    document.addEventListener("keydown", function (e) { if (e.key === "Escape") setOpen(false); });
    window.addEventListener("resize", function () { if (window.innerWidth > 991) setOpen(false); });
  }

  /* Filters */
  document.querySelectorAll("[data-filter-group]").forEach(function (filterWrap) {
    var grid = document.getElementById(filterWrap.getAttribute("data-filter-group"));
    if (!grid) return;
    var cards = grid.querySelectorAll("[data-category]");
    var empty = grid.querySelector(".ars-demo-empty");
    filterWrap.addEventListener("click", function (e) {
      var btn = e.target.closest("[data-filter]");
      if (!btn) return;
      var value = btn.getAttribute("data-filter");
      filterWrap.querySelectorAll("[data-filter]").forEach(function (b) {
        var active = b === btn;
        b.classList.toggle("is-active", active);
        b.setAttribute("aria-pressed", String(active));
      });
      var shown = 0;
      cards.forEach(function (card) {
        var match = value === "all" || card.getAttribute("data-category").split(" ").indexOf(value) > -1;
        card.hidden = !match;
        if (match && !prefersReduced()) {
          card.classList.remove("ars-filter-in");
          void card.offsetWidth; /* restart the animation */
          card.classList.add("ars-filter-in");
        }
        if (match) shown++;
      });
      if (empty) empty.hidden = shown > 0;
    });
  });

  /* Newsletter (front-end only – connect to your mail provider) */
  document.querySelectorAll("[data-newsletter]").forEach(function (form) {
    var msg = form.parentElement.querySelector(".ars-newsletter__msg");
    form.addEventListener("submit", function (e) {
      e.preventDefault();
      var input = form.querySelector("input[type=email]");
      if (!input.value || !input.checkValidity()) {
        msg.textContent = "Enter a valid email address, like name@example.com.";
        input.focus();
        return;
      }
      msg.textContent = "Subscribed. Check your inbox to confirm.";
      form.reset();
    });
  });

  /* Pricing billing toggle */
  document.querySelectorAll("[data-billing]").forEach(function (group) {
    var scope = document.getElementById(group.getAttribute("data-billing-scope") || "") || group.closest("section") || document;
    group.addEventListener("click", function (e) {
      var btn = e.target.closest("[data-billing-option]");
      if (!btn) return;
      var period = btn.getAttribute("data-billing-option");
      group.querySelectorAll("[data-billing-option]").forEach(function (b) {
        var on = b === btn;
        b.classList.toggle("is-active", on);
        b.setAttribute("aria-pressed", String(on));
      });
      scope.querySelectorAll("[data-price-" + period + "]").forEach(function (el) {
        el.textContent = el.getAttribute("data-price-" + period);
      });
      scope.querySelectorAll("[data-billing-note]").forEach(function (el) {
        el.textContent = period === "yearly" ? "Billed yearly" : "";
      });
    });
  });

  /* Simple fade slider */
  document.querySelectorAll("[data-slider]").forEach(function (slider) {
    var slides = slider.children;
    if (slides.length < 2) return;
    var index = 0;
    var dotsWrap = document.querySelector('[data-slider-dots="' + slider.id + '"]');
    var dots = [];
    var go = function (step) {
      slides[index].classList.remove("is-active");
      index = (index + step + slides.length) % slides.length;
      slides[index].classList.add("is-active");
      dots.forEach(function (d, i) { d.setAttribute("aria-current", String(i === index)); });
    };
    if (dotsWrap) {
      for (var i = 0; i < slides.length; i++) {
        (function (n) {
          var d = document.createElement("button");
          d.type = "button";
          d.setAttribute("aria-label", "Show slide " + (n + 1));
          d.setAttribute("aria-current", String(n === 0));
          d.addEventListener("click", function () { go(n - index); });
          dotsWrap.appendChild(d); dots.push(d);
        })(i);
      }
    }
    document.querySelectorAll('[data-slider-prev="' + slider.id + '"]').forEach(function (b) { b.addEventListener("click", function () { go(-1); }); });
    document.querySelectorAll('[data-slider-next="' + slider.id + '"]').forEach(function (b) { b.addEventListener("click", function () { go(1); }); });
  });

  /* Accordions / FAQ */
  var Accordion = (function () {
    var DURATION = 380, EASING = "cubic-bezier(.4, 0, .2, 1)";
    var bodyOf = function (d) { return Array.prototype.filter.call(d.children, function (c) { return c.tagName !== "SUMMARY"; }); };
    var closedHeight = function (d) {
      var cs = getComputedStyle(d), s = d.querySelector(":scope > summary");
      return s.offsetHeight + parseFloat(cs.paddingTop) + parseFloat(cs.paddingBottom) + parseFloat(cs.borderTopWidth) + parseFloat(cs.borderBottomWidth);
    };
    /* Summary icons rotate via selectors */
    var closedIconTransforms = function (d) {
      var icons = d.querySelectorAll(":scope > summary .ars-core-icon");
      var current = Array.prototype.map.call(icons, function (i) { return getComputedStyle(i).transform; });
      /* read the closed value without letting a transition start */
      icons.forEach(function (i, n) { i.style.transition = "none"; i.style.transform = current[n]; });
      icons.forEach(function (i) { i.style.transform = ""; });
      d.open = false;
      var values = Array.prototype.map.call(icons, function (i) { return getComputedStyle(i).transform; });
      d.open = true;
      icons.forEach(function (i, n) { i.style.transform = current[n]; });
      void d.offsetWidth;
      icons.forEach(function (i) { i.style.transition = ""; });
      return { icons: icons, values: values };
    };
    var finish = function (d) {
      d.style.height = ""; d.classList.remove("is-animating"); stopFades(d);
      if (d._arIcons) { d._arIcons.icons.forEach(function (i) { i.style.transform = ""; }); d._arIcons = null; }
      d._arAnim = null; d._arClosing = false;
    };
    var run = function (d, from, to, onDone) {
      if (d._arAnim) d._arAnim.cancel();
      d.classList.add("is-animating");
      var anim = d.animate({ height: [from + "px", to + "px"] }, { duration: DURATION, easing: EASING });
      d._arAnim = anim;
      anim.onfinish = function () { if (onDone) onDone(); finish(d); };
      anim.oncancel = function () { if (d._arAnim === anim) finish(d); };
    };
    var stopFades = function (d) { (d._arFades || []).forEach(function (a) { a.cancel(); }); d._arFades = []; };
    var fade = function (d, keyframes, duration, delay, fill) {
      stopFades(d);
      d._arFades = bodyOf(d).map(function (el) { return el.animate(keyframes, { duration: duration, delay: delay || 0, easing: EASING, fill: fill || "backwards" }); });
    };
    var open = function (d) {
      var from = d.getBoundingClientRect().height;
      if (d._arIcons) { d._arIcons.icons.forEach(function (i) { i.style.transform = ""; }); d._arIcons = null; }
      d._arClosing = false;
      d.open = true;
      d.style.height = "";
      var to = d.getBoundingClientRect().height;
      run(d, from, to);
      fade(d, [{ opacity: 0, transform: "translateY(-4px)" }, { opacity: 1, transform: "none" }], DURATION, 60);
      var group = d.closest("[data-accordion]");
      if (group) group.querySelectorAll("details[open]").forEach(function (o) { if (o !== d && !o._arClosing && o.closest("[data-accordion]") === group) close(o); });
    };
    var close = function (d) {
      var from = d.getBoundingClientRect().height;
      var to = closedHeight(d);
      d._arClosing = true;
      var ic = closedIconTransforms(d);
      ic.icons.forEach(function (i, n) { i.style.transform = ic.values[n] === "none" ? "none" : ic.values[n]; });
      d._arIcons = ic;
      fade(d, [{ opacity: 1 }, { opacity: 0 }], DURATION * 0.6, 0, "forwards");
      run(d, from, to, function () { d.open = false; });
    };
    var init = function (scope) {
      (scope || document).querySelectorAll("details").forEach(function (d) {
        if (d._arAcc || d.matches(".ars-ui-menu, [data-ar-static]")) return;
        var s = d.querySelector(":scope > summary");
        if (!s) return;
        d._arAcc = true;
        s.addEventListener("click", function (e) {
          if (prefersReduced() || typeof d.animate !== "function") return; /* native toggle */
          e.preventDefault();
          if (d.open && !d._arClosing) close(d); else open(d);
        });
      });
      /* Native toggles */
      (scope || document).querySelectorAll("[data-accordion]").forEach(function (list) {
        if (list._arAccGroup) return;
        list._arAccGroup = true;
        list.addEventListener("toggle", function (e) {
          var d = e.target;
          if (!d.open || d._arAnim) return;
          list.querySelectorAll("details[open]").forEach(function (o) { if (o !== d && !o._arClosing) o.open = false; });
        }, true);
      });
    };
    return { init: init, open: open, close: close };
  })();
  Accordion.init();
  window.Arshan = window.Arshan || {};
  window.Arshan.accordion = Accordion;

  /* Header components */
  var isBurgerMode = function (hdr) {
    var b = hdr.querySelector(".ars-hdr-burger");
    return b && getComputedStyle(b).display !== "none";
  };

  // Auto-collapse
  document.querySelectorAll(".ars-hdr").forEach(function (hdr) {
    var bar = hdr.querySelector(".ars-hdr__bar");
    if (!bar || !hdr.querySelector(".ars-hdr__nav")) return;
    var fit = function () {
      hdr.classList.remove("is-collapsed");
      if (bar.scrollWidth > bar.clientWidth + 1) hdr.classList.add("is-collapsed");
    };
    fit();
    if ("ResizeObserver" in window) new ResizeObserver(fit).observe(hdr);
    else window.addEventListener("resize", fit);
    if (document.fonts && document.fonts.ready) document.fonts.ready.then(fit);
  });

  // Burger toggle
  document.querySelectorAll("[data-hdr-toggle]").forEach(function (btn) {
    var hdr = btn.closest(".ars-hdr");
    btn.addEventListener("click", function () {
      var open = !hdr.classList.contains("is-open");
      hdr.classList.toggle("is-open", open);
      btn.setAttribute("aria-expanded", String(open));
      btn.setAttribute("aria-label", open ? "Close menu" : "Open menu");
    });
  });

  // In burger mode
  document.querySelectorAll(".ars-hdr .has-dd > .ars-hdr-menu__link").forEach(function (link) {
    link.addEventListener("click", function (e) {
      var hdr = link.closest(".ars-hdr");
      if (!isBurgerMode(hdr)) return;
      e.preventDefault();
      var li = link.parentElement;
      var open = !li.classList.contains("is-expanded");
      li.classList.toggle("is-expanded", open);
      link.setAttribute("aria-expanded", String(open));
    });
  });

  // Close open header menus with Escape or an outside click
  var closeHeaders = function (except) {
    document.querySelectorAll(".ars-hdr.is-open").forEach(function (h) {
      if (h === except) return;
      h.classList.remove("is-open");
      var b = h.querySelector("[data-hdr-toggle]");
      if (b) { b.setAttribute("aria-expanded", "false"); b.setAttribute("aria-label", "Open menu"); }
    });
  };
  document.addEventListener("keydown", function (e) { if (e.key === "Escape") closeHeaders(); });
  document.addEventListener("click", function (e) { closeHeaders(e.target.closest(".ars-hdr")); });

  // Pinned mega menu
  document.querySelectorAll(".has-mega.is-pinned").forEach(function (li) {
    var hdr = li.closest(".ars-hdr");
    var mega = li.querySelector(".ars-hdr-mega");
    var fit = function () {
      var visible = !isBurgerMode(hdr);
      hdr.style.marginBottom = visible ? (mega.offsetHeight + 8) + "px" : "";
    };
    fit();
    if ("ResizeObserver" in window) new ResizeObserver(fit).observe(hdr);
    window.addEventListener("resize", fit);
  });

  // Theme toggle (creative minimal header)
  document.querySelectorAll("[data-hdr-theme]").forEach(function (btn) {
    btn.addEventListener("click", function () {
      var hdr = btn.closest(".ars-hdr");
      var dark = hdr.classList.toggle("is-dark");
      btn.setAttribute("aria-pressed", String(dark));
      btn.setAttribute("aria-label", dark ? "Light mode" : "Dark mode");
    });
  });

  // Dismissible promo bar
  document.querySelectorAll("[data-hdr-dismiss]").forEach(function (btn) {
    btn.addEventListener("click", function () { btn.closest("[data-hdr-promo]").hidden = true; });
  });

  // Countdown
  document.querySelectorAll("[data-countdown]").forEach(function (el) {
    var units = {};
    var plain = el.hasAttribute("data-countdown-plain");
    el.querySelectorAll("[data-unit]").forEach(function (u) { units[u.getAttribute("data-unit")] = u; });
    var end = Date.parse(el.getAttribute("data-countdown"));
    if (isNaN(end)) {
      var n = function (k) { return units[k] ? parseInt(units[k].textContent, 10) || 0 : 0; };
      end = Date.now() + (((n("d") * 24 + n("h")) * 60 + n("m")) * 60 + n("s")) * 1000;
    }
    var pad = function (v) { return (v < 10 ? "0" : "") + v; };
    var tick = function () {
      var t = Math.max(0, Math.floor((end - Date.now()) / 1000));
      var parts = { d: Math.floor(t / 86400), h: Math.floor(t / 3600) % 24, m: Math.floor(t / 60) % 60, s: t % 60 };
      Object.keys(units).forEach(function (k) { units[k].textContent = pad(parts[k]) + (plain ? "" : k); });
      if (t === 0) clearInterval(timer);
    };
    var timer = setInterval(tick, 1000);
    tick();
  });

  /* Offcanvas / mobile navigation */
  var ocBackdrop = null, ocOpen = null, ocReturn = null;
  var closeOc = function () {
    if (!ocOpen) return;
    ocOpen.classList.remove("is-open");
    ocOpen.setAttribute("aria-hidden", "true");
    if (ocBackdrop) ocBackdrop.classList.remove("is-open");
    document.body.classList.remove("ars-oc-lock");
    document.querySelectorAll('[data-oc-open="' + ocOpen.id + '"]').forEach(function (b) { b.setAttribute("aria-expanded", "false"); });
    ocOpen = null;
    if (ocReturn) ocReturn.focus();
  };
  document.querySelectorAll("[data-oc-open]").forEach(function (btn) {
    var panel = document.getElementById(btn.getAttribute("data-oc-open"));
    if (!panel) return;
    panel.setAttribute("aria-hidden", "true");
    btn.setAttribute("aria-expanded", "false");
    btn.addEventListener("click", function () {
      if (!ocBackdrop) {
        ocBackdrop = document.createElement("div");
        ocBackdrop.className = "ars-oc-backdrop";
        ocBackdrop.addEventListener("click", closeOc);
        document.body.appendChild(ocBackdrop);
      }
      ocReturn = btn; ocOpen = panel;
      panel.classList.add("is-open");
      panel.removeAttribute("aria-hidden");
      ocBackdrop.classList.add("is-open");
      document.body.classList.add("ars-oc-lock");
      btn.setAttribute("aria-expanded", "true");
      var first = panel.querySelector("[data-oc-close], a, button, input");
      if (first) setTimeout(function () { first.focus(); }, 50);
    });
  });
  document.querySelectorAll("[data-oc-close]").forEach(function (b) { b.addEventListener("click", closeOc); });
  document.addEventListener("keydown", function (e) {
    if (!ocOpen) return;
    if (e.key === "Escape") closeOc();
    if (e.key === "Tab") { // keep focus inside the open panel
      var f = ocOpen.querySelectorAll("a, button, input, select");
      if (!f.length) return;
      var a = f[0], z = f[f.length - 1];
      if (e.shiftKey && document.activeElement === a) { e.preventDefault(); z.focus(); }
      else if (!e.shiftKey && document.activeElement === z) { e.preventDefault(); a.focus(); }
    }
  });

  // Submenu toggles
  document.querySelectorAll(".ars-oc-toggle[aria-controls]").forEach(function (btn) {
    var sub = document.getElementById(btn.getAttribute("aria-controls"));
    if (!sub) return;
    btn.addEventListener("click", function () {
      var open = btn.getAttribute("aria-expanded") !== "true";
      btn.setAttribute("aria-expanded", String(open));
      sub.hidden = !open;
    });
  });

  // Radio groups (language, theme mode)
  document.querySelectorAll('[role="radiogroup"]').forEach(function (group) {
    group.addEventListener("click", function (e) {
      var r = e.target.closest('[role="radio"]');
      if (!r) return;
      group.querySelectorAll('[role="radio"]').forEach(function (x) { x.setAttribute("aria-checked", String(x === r)); });
    });
  });

  // Mini cart
  document.querySelectorAll("[data-cart]").forEach(function (cart) {
    var root = cart.closest(".ars-oc") || document;
    var total = root.querySelector("[data-cart-total]");
    var count = root.querySelector("[data-cart-count]");
    var update = function () {
      var sum = 0, n = 0;
      cart.querySelectorAll(".ars-oc-line").forEach(function (line) {
        var q = parseInt(line.querySelector("output").value, 10);
        sum += q * parseFloat(line.getAttribute("data-price")); n += q;
      });
      if (total) total.value = "$" + sum.toFixed(2);
      if (count) count.textContent = n;
      if (!cart.querySelector(".ars-oc-line")) cart.innerHTML = '<p class="ars-oc-empty">Your cart is empty.</p>';
    };
    cart.addEventListener("click", function (e) {
      var line = e.target.closest(".ars-oc-line");
      if (!line) return;
      var step = e.target.closest("[data-qty]");
      if (step) {
        var out = line.querySelector("output");
        var v = Math.max(1, parseInt(out.value, 10) + parseInt(step.getAttribute("data-qty"), 10));
        out.value = v;
        update();
      }
      if (e.target.closest("[data-remove]")) { line.remove(); update(); }
    });
    update();
  });

  /* Tabs */
  document.querySelectorAll('[role="tablist"]').forEach(function (list) {
    list.addEventListener("click", function (e) {
      var tab = e.target.closest('[role="tab"]');
      if (!tab) return;
      list.querySelectorAll('[role="tab"]').forEach(function (t) {
        var on = t === tab;
        t.setAttribute("aria-selected", String(on));
        t.tabIndex = on ? 0 : -1;
        var panel = t.getAttribute("aria-controls") && document.getElementById(t.getAttribute("aria-controls"));
        if (panel) {
          var wasHidden = panel.hidden;
          panel.hidden = !on;
          if (on && wasHidden && !prefersReduced()) {
            panel.classList.remove("ars-tab-in");
            void panel.offsetWidth;
            panel.classList.add("ars-tab-in");
          }
        }
      });
      var form = list.closest("[data-book]");
      if (form) form.setAttribute("data-type", tab.textContent.trim());
    });
    /* Keyboard */
    list.addEventListener("keydown", function (e) {
      var tabs = Array.prototype.slice.call(list.querySelectorAll('[role="tab"]'));
      var i = tabs.indexOf(document.activeElement);
      if (i < 0) return;
      var vertical = list.getAttribute("aria-orientation") === "vertical";
      var next = { ArrowRight: !vertical && i + 1, ArrowLeft: !vertical && i - 1, ArrowDown: vertical && i + 1, ArrowUp: vertical && i - 1, Home: 0, End: tabs.length - 1 }[e.key];
      if (next === undefined || next === false) return;
      e.preventDefault();
      var tab = tabs[(next + tabs.length) % tabs.length];
      tab.focus();
      tab.click();
    });
  });

  /* Booking form (demo): requires a destination, then confirms */
  document.querySelectorAll("form[data-book]").forEach(function (form) {
    var msg = form.querySelector(".ars-hs-book__msg");
    form.addEventListener("submit", function (e) {
      e.preventDefault();
      var dest = form.querySelector("[name=destination]");
      if (!dest.value.trim()) { msg.textContent = "Enter a destination to search."; dest.focus(); return; }
      msg.textContent = "Searching " + (form.getAttribute("data-type") || "Flights").toLowerCase() + " to " + dest.value.trim() + "…";
    });
  });

  /* Count-up numbers and progress rings */
  var reduceMotion = window.matchMedia && window.matchMedia("(prefers-reduced-motion: reduce)").matches;
  if ("IntersectionObserver" in window && !reduceMotion) {
    var counters = document.querySelectorAll("[data-count]");
    var rings = document.querySelectorAll(".ars-st-ring");
    rings.forEach(function (r) { r.classList.add("is-pending"); });
    var countIO = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) {
        if (!en.isIntersecting) return;
        var el = en.target;
        countIO.unobserve(el);
        if (el.classList.contains("ars-st-ring")) {
          requestAnimationFrame(function () { el.classList.remove("is-pending"); });
          return;
        }
        var raw = el.getAttribute("data-count");
        var end = parseFloat(raw), dec = (raw.split(".")[1] || "").length;
        var pre = el.getAttribute("data-prefix") || "", suf = el.getAttribute("data-suffix") || "";
        var t0 = null, dur = 1400;
        var stepFn = function (ts) {
          if (!t0) t0 = ts;
          var k = Math.min(1, (ts - t0) / dur), eased = 1 - Math.pow(1 - k, 3);
          el.textContent = pre + (end * eased).toFixed(dec) + suf;
          if (k < 1) requestAnimationFrame(stepFn);
        };
        requestAnimationFrame(stepFn);
      });
    }, { threshold: 0.4 });
    counters.forEach(function (c) { countIO.observe(c); });
    rings.forEach(function (r) { countIO.observe(r); });
  }

  /* Progress tracker */
  document.querySelectorAll("[data-progress]").forEach(function (wrap) {
    var btns = wrap.querySelectorAll("[data-step]");
    var label = wrap.querySelector("[data-progress-label]");
    var pctEl = wrap.querySelector("[data-progress-pct]");
    var fill = wrap.querySelector(".ars-pr-progress__fill");
    var set = function (n) {
      btns.forEach(function (b, i) {
        var state = i + 1 < n ? "done" : i + 1 === n ? "current" : "pending";
        b.setAttribute("data-state", state);
        b.setAttribute("aria-current", state === "current" ? "step" : "false");
        var s = b.querySelector("small");
        if (s) s.textContent = state === "done" ? "Completed" : state === "current" ? "In Progress" : "Pending";
      });
      var pct = Math.round(n / btns.length * 100);
      if (fill) fill.style.setProperty("--pct", pct + "%");
      var bar = wrap.querySelector("[role=progressbar]");
      if (bar) { bar.setAttribute("aria-valuenow", pct); bar.setAttribute("aria-valuemin", "0"); bar.setAttribute("aria-valuemax", "100"); bar.setAttribute("aria-valuetext", "Step " + n + " of " + btns.length); }
      if (label) label.textContent = "Step " + n + " of " + btns.length;
      if (pctEl) pctEl.textContent = pct + "%";
    };
    btns.forEach(function (b) { b.addEventListener("click", function () { set(parseInt(b.getAttribute("data-step"), 10)); }); });
    set(parseInt(wrap.getAttribute("data-progress"), 10) || 1);
  });

  /* Billing switch */
  document.querySelectorAll("[data-billing-switch]").forEach(function (sw) {
    var scope = sw.closest("section") || document;
    var apply = function () {
      var period = sw.getAttribute("aria-checked") === "true" ? "yearly" : "monthly";
      scope.querySelectorAll("[data-price-" + period + "]").forEach(function (el) { el.textContent = el.getAttribute("data-price-" + period); });
      scope.querySelectorAll("[data-note-" + period + "]").forEach(function (el) { el.textContent = el.getAttribute("data-note-" + period); });
    };
    sw.addEventListener("click", function () {
      sw.setAttribute("aria-checked", sw.getAttribute("aria-checked") === "true" ? "false" : "true");
      apply();
    });
    apply();
  });

  /* Plan builder */
  document.querySelectorAll("[data-builder]").forEach(function (b) {
    var base = parseFloat(b.getAttribute("data-base")) || 0;
    var boxes = b.querySelectorAll("input[data-price]");
    var total = b.querySelector("[data-builder-total]");
    var regular = b.querySelector("[data-builder-regular]");
    var list = b.querySelector("[data-builder-list]");
    var tick = list ? (list.getAttribute("data-tick") || "") : "";
    var update = function () {
      var sum = base, items = [];
      boxes.forEach(function (c) { if (c.checked) { sum += parseFloat(c.getAttribute("data-price")); items.push(c.getAttribute("data-label")); } });
      if (total) total.textContent = "$" + sum;
      if (regular) regular.textContent = "$" + Math.round(sum / 0.75);
      if (list) list.innerHTML = items.length ? items.map(function (t) { return "<li>" + tick + t + "</li>"; }).join("") : "<li>Core features only</li>";
    };
    boxes.forEach(function (c) { c.addEventListener("change", update); });
    update();
  });

  /* Toggle buttons */
  document.querySelectorAll("button[data-toggle]").forEach(function (b) {
    b.addEventListener("click", function () {
      var on = b.getAttribute("aria-pressed") !== "true";
      b.setAttribute("aria-pressed", String(on));
      var onL = b.getAttribute("data-on-label"), offL = b.getAttribute("data-off-label");
      var label = b.querySelector("[data-toggle-label]");
      if (label && onL && offL) label.textContent = on ? onL : offL;
    });
  });

  /* Close details menus on outside click or Escape */
  document.addEventListener("click", function (e) {
    document.querySelectorAll("details.ars-ui-menu[open]").forEach(function (d) { if (!d.contains(e.target)) d.open = false; });
  });
  document.addEventListener("keydown", function (e) {
    if (e.key !== "Escape") return;
    document.querySelectorAll("details.ars-ui-menu[open]").forEach(function (d) { d.open = false; d.querySelector("summary").focus(); });
  });

  /* Lightbox */
  var lb = document.querySelector("dialog.ars-lightbox");
  if (lb && lb.showModal) {
    var lbFig = lb.querySelector(".ars-lightbox__media"), lbCap = lb.querySelector(".ars-lightbox__cap");
    var lbItems = [], lbIndex = 0;
    var show = function (i) {
      lbIndex = (i + lbItems.length) % lbItems.length;
      var it = lbItems[lbIndex];
      var src = it.querySelector(".ars-gl-img");
      lbFig.innerHTML = src ? src.innerHTML : "";
      lbCap.textContent = it.getAttribute("data-caption") || "";
    };
    document.querySelectorAll("[data-lightbox]").forEach(function (it) {
      it.addEventListener("click", function (e) {
        e.preventDefault();
        lbItems = Array.prototype.slice.call(document.querySelectorAll('[data-lightbox="' + it.getAttribute("data-lightbox") + '"]'));
        show(lbItems.indexOf(it));
        lb.showModal();
      });
    });
    lb.querySelector("[data-lb-prev]").addEventListener("click", function () { show(lbIndex - 1); });
    lb.querySelector("[data-lb-next]").addEventListener("click", function () { show(lbIndex + 1); });
    lb.querySelector("[data-lb-close]").addEventListener("click", function () { lb.close(); });
    lb.addEventListener("click", function (e) { if (e.target === lb) lb.close(); });
    lb.addEventListener("keydown", function (e) {
      if (e.key === "ArrowLeft") show(lbIndex - 1);
      if (e.key === "ArrowRight") show(lbIndex + 1);
    });
  }

  /* Switcher */
  document.querySelectorAll("[data-switcher]").forEach(function (sw) {
    var main = sw.querySelector("[data-switch-main]");
    var title = sw.querySelector("[data-switch-title]");
    var sub = sw.querySelector("[data-switch-sub]");
    sw.querySelectorAll("[data-switch]").forEach(function (b) {
      b.addEventListener("click", function () {
        sw.querySelectorAll("[data-switch]").forEach(function (x) { x.setAttribute("aria-current", String(x === b)); });
        var art = b.querySelector(".ars-gl-img");
        if (main && art) main.innerHTML = art.innerHTML;
        if (title && b.getAttribute("data-title")) title.textContent = b.getAttribute("data-title");
        if (sub && b.getAttribute("data-sub")) sub.textContent = b.getAttribute("data-sub");
      });
    });
  });

  /* Dismissible alerts */
  document.addEventListener("click", function (e) {
    var btn = e.target.closest("[data-dismiss]");
    if (!btn) return;
    var box = btn.closest("[data-alert]");
    if (!box) return;
    var next = box.nextElementSibling && box.nextElementSibling.querySelector("[data-dismiss]");
    box.remove();
    if (next) next.focus();
  });

  /* Progress bars */
  var bars = document.querySelectorAll(".ars-pg-fill[data-value]");
  var setBar = function (el) { el.style.width = el.getAttribute("data-value") + "%"; };
  if ("IntersectionObserver" in window && !(window.matchMedia && window.matchMedia("(prefers-reduced-motion: reduce)").matches)) {
    var barIO = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) { if (en.isIntersecting) { setBar(en.target); barIO.unobserve(en.target); } });
    }, { threshold: 0.4 });
    bars.forEach(function (b) { b.style.width = "0"; barIO.observe(b); });
  } else bars.forEach(setBar);

  /* Search filter */
  document.querySelectorAll("input[data-search-list]").forEach(function (input) {
    var list = document.getElementById(input.getAttribute("data-search-list"));
    if (!list) return;
    var items = list.querySelectorAll("li");
    var empty = list.parentElement.querySelector("[data-search-empty]");
    input.addEventListener("input", function () {
      var q = input.value.trim().toLowerCase(), shown = 0;
      items.forEach(function (li) {
        var hay = (li.textContent + " " + (li.getAttribute("data-keywords") || "")).toLowerCase();
        var match = !q || hay.indexOf(q) > -1;
        li.hidden = !match;
        if (match) shown++;
      });
      if (empty) empty.hidden = shown > 0;
    });
  });

  /* Horizontal scroller */
  document.querySelectorAll("[data-scroll-prev], [data-scroll-next]").forEach(function (btn) {
    var id = btn.getAttribute("data-scroll-prev") || btn.getAttribute("data-scroll-next");
    var track = document.getElementById(id);
    if (!track) return;
    var dir = btn.hasAttribute("data-scroll-prev") ? -1 : 1;
    btn.addEventListener("click", function () { track.scrollBy({ left: dir * track.clientWidth * 0.8, behavior: "smooth" }); });
  });

  /* Contact forms */
  document.querySelectorAll("form[data-contact]").forEach(function (form) {
    var msg = form.querySelector(".ars-core-form-msg");
    form.addEventListener("submit", function (e) {
      e.preventDefault();
      var bad = Array.prototype.filter.call(form.querySelectorAll("input, textarea"), function (f) { return !f.checkValidity(); });
      form.querySelectorAll("[aria-invalid]").forEach(function (f) { f.removeAttribute("aria-invalid"); });
      if (bad.length) {
        bad.forEach(function (f) { f.setAttribute("aria-invalid", "true"); });
        msg.textContent = "Please fill in " + bad.map(function (f) { return f.getAttribute("data-label") || f.name; }).join(", ") + ".";
        msg.classList.add("is-error");
        bad[0].focus();
        return;
      }
      msg.classList.remove("is-error");
      msg.textContent = "Thanks! Your message has been sent. We'll reply within one business day.";
      form.reset();
    });
  });

  /* Map zoom buttons */
  document.querySelectorAll(".ars-map-wrap").forEach(function (w) {
    var z = 1, map = w.querySelector(".ars-map-x");
    w.querySelectorAll("[data-zoom]").forEach(function (b) {
      b.addEventListener("click", function () {
        z = Math.min(2, Math.max(1, z + (b.getAttribute("data-zoom") === "in" ? 0.25 : -0.25)));
        map.style.setProperty("--z", z);
      });
    });
  });

  /* Before/after comparison */
  document.querySelectorAll("[data-compare]").forEach(function (box) {
    var r = box.querySelector("input[type=range]");
    var set = function () { box.style.setProperty("--pos", r.value + "%"); };
    r.addEventListener("input", set);
    set();
  });


  /* Main navigation menus */
  document.querySelectorAll("[data-ar-nav]").forEach(function (navEl) {
    if (navEl._arNav) return;
    navEl._arNav = true;
    var mobileMQ = window.matchMedia("(max-width: 991px)");
    var items = Array.prototype.slice.call(navEl.querySelectorAll(".ars-nav__item.has-sub"));
    var timers = new WeakMap();
    var isMobile = function () { return mobileMQ.matches; };
    var trigger = function (item) { return item.querySelector(":scope > .ars-nav__trigger"); };
    var panel = function (item) { return item.querySelector(":scope > .ars-nav__panel"); };

    /* keep dropdown panels inside the viewport */
    var fit = function (item) {
      var p = panel(item);
      if (!p || isMobile() || p.classList.contains("ars-nav__panel--mega")) return;
      p.style.removeProperty("--ar-shift");
      var box = (p.querySelector(".ars-nav__panel-inner") || p).getBoundingClientRect();
      var gutter = 16, shift = 0;
      if (box.right > window.innerWidth - gutter) shift = window.innerWidth - gutter - box.right;
      if (box.left + shift < gutter) shift = gutter - box.left;
      if (shift) p.style.setProperty("--ar-shift", Math.round(shift) + "px");
    };
    var setOpen = function (item, open) {
      clearTimeout(timers.get(item));
      item.classList.toggle("is-open", open);
      trigger(item).setAttribute("aria-expanded", String(open));
      if (open) {
        fit(item);
        items.forEach(function (other) { if (other !== item && other.classList.contains("is-open")) setOpen(other, false); });
      }
    };
    var closeAll = function () { items.forEach(function (i) { if (i.classList.contains("is-open")) setOpen(i, false); }); };

    items.forEach(function (item) {
      var btn = trigger(item);
      if (!btn || !panel(item)) return;
      item.addEventListener("mouseenter", function () {
        if (isMobile()) return;
        clearTimeout(timers.get(item));
        if (!item.classList.contains("is-open")) { setOpen(item, true); item._arHoverAt = Date.now(); }
      });
      item.addEventListener("mouseleave", function () {
        if (isMobile()) return;
        timers.set(item, setTimeout(function () { setOpen(item, false); }, 180));
      });
      btn.addEventListener("click", function () {
        /* A click right after hover-open should not immediately close it */
        if (!isMobile() && item._arHoverAt && Date.now() - item._arHoverAt < 400) return;
        setOpen(item, !item.classList.contains("is-open"));
      });
      btn.addEventListener("keydown", function (e) {
        if (e.key === "ArrowDown" && !isMobile()) {
          e.preventDefault();
          setOpen(item, true);
          var first = panel(item).querySelector("a[href]");
          if (first) first.focus();
        }
      });
      item.addEventListener("focusout", function (e) {
        if (!isMobile() && !item.contains(e.relatedTarget)) setOpen(item, false);
      });
      item.addEventListener("keydown", function (e) {
        if (e.key === "Escape" && item.classList.contains("is-open")) {
          e.stopPropagation();
          setOpen(item, false);
          btn.focus();
        }
      });
    });

    /* Links inside a panel close it */
    navEl.addEventListener("click", function (e) { if (e.target.closest(".ars-nav__panel a[href]")) closeAll(); });
    document.addEventListener("click", function (e) { if (!isMobile() && !navEl.contains(e.target)) closeAll(); });
    navEl.addEventListener("ar:nav-close", closeAll);
    var onMode = function () { closeAll(); };
    if (mobileMQ.addEventListener) mobileMQ.addEventListener("change", onMode); else mobileMQ.addListener(onMode);
    window.addEventListener("resize", function () { items.forEach(function (i) { if (i.classList.contains("is-open")) fit(i); }); });

    /* Active states */
    var here = location.href.split("#")[0];
    var path = location.pathname.toLowerCase();
    var section = document.body.getAttribute("data-ar-section") ||
      (/\/demos\//.test(path) ? "demos" : /\/elements\//.test(path) ? "elements" : /blog/.test(path) ? "blog" : /shop|product|cart|checkout/.test(path) ? "shop" : "");
    navEl.querySelectorAll("a.ars-nav-menu__link[href], a.ars-nav-menu__item[href]").forEach(function (a) {
      if (a.getAttribute("href").charAt(0) !== "#" && a.href.split("#")[0] === here) {
        a.classList.add("is-current");
        a.setAttribute("aria-current", "page");
      }
    });
    navEl.querySelectorAll("[data-ar-nav-key]").forEach(function (li) {
      var on = li.getAttribute("data-ar-nav-key") === section;
      li.classList.toggle("is-active", on);
      var link = li.querySelector(":scope > a.ars-nav__link");
      if (link) {
        link.classList.toggle("is-active", on);
        if (on && link.href.split("#")[0] === here) link.setAttribute("aria-current", "page");
      }
    });
  });

  /* Placeholder links must not jump to the top of the page */
  document.addEventListener("click", function (e) {
    var a = e.target.closest('a[href="#"]');
    if (a) e.preventDefault();
  });

  /* Scroll reveal */
  (function () {
    document.querySelectorAll("[data-ar-reveal-group]").forEach(function (group) {
      var per = parseInt(group.getAttribute("data-ar-reveal-group"), 10) || 6;
      var kids = Array.prototype.filter.call(group.children, function (c) { return !c.hidden && !c.hasAttribute("data-ar-reveal-skip"); });
      kids.forEach(function (child, i) {
        if (!child.hasAttribute("data-ar-reveal")) child.setAttribute("data-ar-reveal", group.getAttribute("data-ar-reveal-effect") || "");
        child.style.setProperty("--ar-stagger", i % per);
      });
    });
    var targets = document.querySelectorAll("[data-ar-reveal]");
    if (!targets.length) return;
    var done = function (el) {
      el.classList.add("is-revealed");
      /* Hand transform/transition back to the component once revealed */
      setTimeout(function () { el.removeAttribute("data-ar-reveal"); el.classList.remove("is-revealed"); el.style.removeProperty("--ar-stagger"); }, 1400);
    };
    if (prefersReduced() || !("IntersectionObserver" in window)) { targets.forEach(function (el) { el.removeAttribute("data-ar-reveal"); }); return; }
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (!entry.isIntersecting) return;
        io.unobserve(entry.target);
        done(entry.target);
      });
    }, { rootMargin: "0px 0px -8% 0px", threshold: 0.08 });
    targets.forEach(function (el) { io.observe(el); });
  })();

  /* Collections */
  document.querySelectorAll("[data-ar-collection]").forEach(function (col) {
    var items = Array.prototype.slice.call(col.querySelectorAll("[data-ar-item]"));
    var filters = col.querySelectorAll("[data-ar-filter]");
    var search = col.querySelector("[data-ar-search]");
    var empty = col.querySelector("[data-ar-empty]");
    var count = col.querySelector("[data-ar-count]");
    var current = "all";
    var apply = function (animate) {
      var q = search ? search.value.trim().toLowerCase() : "", shown = 0;
      items.forEach(function (item) {
        var cats = (item.getAttribute("data-ar-category") || "").split(" ");
        var hay = (item.textContent + " " + (item.getAttribute("data-keywords") || "")).toLowerCase();
        var match = (current === "all" || cats.indexOf(current) > -1) && (!q || hay.indexOf(q) > -1);
        var was = !item.hidden;
        item.hidden = !match;
        if (match && animate && !was && !prefersReduced()) {
          item.classList.remove("ars-filter-in");
          void item.offsetWidth;
          item.classList.add("ars-filter-in");
        }
        if (!match && item.tagName === "DETAILS") item.open = false;
        if (match) shown++;
      });
      if (empty) empty.hidden = shown > 0;
      if (count) count.textContent = shown + (shown === 1 ? " result" : " results");
    };
    filters.forEach(function (btn) {
      btn.addEventListener("click", function () {
        current = btn.getAttribute("data-ar-filter");
        filters.forEach(function (b) {
          var on = b === btn;
          b.classList.toggle("is-active", on);
          b.setAttribute("aria-pressed", String(on));
        });
        apply(true);
      });
    });
    if (search) {
      search.addEventListener("input", function () { apply(true); });
      var form = search.closest("form");
      if (form) form.addEventListener("submit", function (e) { e.preventDefault(); apply(true); });
    }
    var reset = col.querySelector("[data-ar-reset]");
    if (reset) reset.addEventListener("click", function () {
      if (search) search.value = "";
      var all = col.querySelector('[data-ar-filter="all"]');
      if (all) all.click(); else apply(true);
    });
  });

  /* Forms */
  document.querySelectorAll("form[data-ar-form]").forEach(function (form) {
    var msg = form.querySelector("[data-ar-form-msg]");
    var fields = Array.prototype.slice.call(form.querySelectorAll("input, textarea, select")).filter(function (f) { return f.type !== "submit" && f.type !== "button"; });
    var errorFor = function (f) {
      var wrap = f.closest(".ars-field, .ars-check");
      return wrap ? wrap.querySelector(".ars-field__error") : null;
    };
    var check = function (f) {
      var text = "";
      var label = f.getAttribute("data-label") || "This field";
      if (f.validity.valueMissing) text = f.type === "checkbox" ? (f.getAttribute("data-required-msg") || "Please accept to continue.") : label + " is required.";
      else if (f.validity.typeMismatch && f.type === "email") text = "Enter a valid email, like name@company.com.";
      else if (f.validity.tooShort) text = label + " must be at least " + f.getAttribute("minlength") + " characters.";
      else if (f.validity.patternMismatch) text = f.getAttribute("data-pattern-msg") || "Please check the format.";
      else if (f.hasAttribute("data-ar-match")) {
        var other = document.getElementById(f.getAttribute("data-ar-match"));
        if (other && other.value !== f.value) text = f.getAttribute("data-match-msg") || "Values don't match.";
      }
      var out = errorFor(f);
      if (text) f.setAttribute("aria-invalid", "true"); else f.removeAttribute("aria-invalid");
      if (out) out.textContent = text;
      return !text;
    };
    fields.forEach(function (f) {
      var ev = f.type === "checkbox" ? "change" : "blur";
      f.addEventListener(ev, function () { if (f.value || f.type === "checkbox" || f.hasAttribute("aria-invalid")) check(f); });
      f.addEventListener("input", function () { if (f.hasAttribute("aria-invalid")) check(f); });
    });
    form.setAttribute("novalidate", "");
    form.addEventListener("submit", function (e) {
      e.preventDefault();
      var bad = fields.filter(function (f) { return !check(f); });
      if (msg) msg.classList.toggle("is-error", bad.length > 0);
      if (bad.length) {
        if (msg) msg.textContent = bad.length === 1 ? "Please fix the highlighted field." : "Please fix the " + bad.length + " highlighted fields.";
        bad[0].focus();
        return;
      }
      if (msg) msg.textContent = form.getAttribute("data-ar-success") || "Thanks! We've received your details.";
      form.reset();
      form.querySelectorAll("[data-ar-strength-meter]").forEach(function (m) { m.setAttribute("data-level", "0"); });
    });
  });

  /* Password visibility */
  document.querySelectorAll("[data-ar-password-toggle]").forEach(function (btn) {
    var input = document.getElementById(btn.getAttribute("aria-controls"));
    if (!input) return;
    btn.addEventListener("click", function () {
      var show = input.type === "password";
      input.type = show ? "text" : "password";
      btn.setAttribute("aria-pressed", String(show));
      btn.setAttribute("aria-label", show ? "Hide password" : "Show password");
    });
  });

  /* Password strength */
  document.querySelectorAll("input[data-ar-strength]").forEach(function (input) {
    var meter = document.getElementById(input.getAttribute("data-ar-strength"));
    if (!meter) return;
    var label = meter.querySelector("[data-ar-strength-label]");
    var words = ["", "Weak", "Fair", "Good", "Strong"];
    input.addEventListener("input", function () {
      var v = input.value, score = 0;
      if (v.length >= 8) score++;
      if (/[A-Z]/.test(v) && /[a-z]/.test(v)) score++;
      if (/\d/.test(v)) score++;
      if (/[^A-Za-z0-9]/.test(v) || v.length >= 14) score++;
      if (!v) score = 0;
      meter.setAttribute("data-level", score);
      if (label) label.textContent = words[score];
    });
  });

  /* Reading progress */
  document.querySelectorAll("[data-ar-read-progress]").forEach(function (bar) {
    var target = document.getElementById(bar.getAttribute("data-ar-read-progress"));
    if (!target) return;
    var ticking = false;
    var update = function () {
      ticking = false;
      var r = target.getBoundingClientRect();
      var total = r.height - window.innerHeight * 0.6;
      var p = Math.min(1, Math.max(0, -r.top / (total > 0 ? total : 1)));
      bar.style.setProperty("--ar-progress", p.toFixed(4));
    };
    window.addEventListener("scroll", function () { if (!ticking) { ticking = true; requestAnimationFrame(update); } }, { passive: true });
    window.addEventListener("resize", update);
    update();
  });

  /* Copy link */
  document.querySelectorAll("[data-ar-copy]").forEach(function (btn) {
    btn.addEventListener("click", function () {
      var text = btn.getAttribute("data-ar-copy") || location.href;
      var done = function () {
        btn.classList.add("is-copied");
        var label = btn.getAttribute("aria-label");
        btn.setAttribute("aria-label", "Link copied");
        setTimeout(function () { btn.classList.remove("is-copied"); btn.setAttribute("aria-label", label); }, 1800);
      };
      if (navigator.clipboard && navigator.clipboard.writeText) navigator.clipboard.writeText(text).then(done, done); else done();
    });
  });

  /* Disclosure toggle */
  document.querySelectorAll("[data-ar-toggle]").forEach(function (btn) {
    var target = document.getElementById(btn.getAttribute("data-ar-toggle"));
    if (!target) return;
    btn.addEventListener("click", function () {
      var open = !target.classList.contains("is-open");
      target.classList.toggle("is-open", open);
      btn.setAttribute("aria-expanded", String(open));
    });
    target.addEventListener("click", function (e) {
      if (e.target.closest("a[href^='#']") && target.classList.contains("is-open")) {
        target.classList.remove("is-open");
        btn.setAttribute("aria-expanded", "false");
      }
    });
  });

  /* Scrollspy */
  document.querySelectorAll("[data-ar-scrollspy]").forEach(function (spy) {
    var links = Array.prototype.slice.call(spy.querySelectorAll('a[href^="#"]'));
    var sections = links.map(function (a) { return document.getElementById(a.getAttribute("href").slice(1)); });
    if (!sections.some(Boolean)) return;
    var ticking = false;
    var update = function () {
      ticking = false;
      var line = (parseFloat(getComputedStyle(root).getPropertyValue("--ar-header-h")) || 80) + 40;
      var current = 0;
      sections.forEach(function (s, i) { if (s && s.getBoundingClientRect().top - line <= 0) current = i; });
      links.forEach(function (a, i) {
        var on = i === current;
        a.classList.toggle("is-current", on);
        if (on) a.setAttribute("aria-current", "location"); else a.removeAttribute("aria-current");
      });
    };
    window.addEventListener("scroll", function () { if (!ticking) { ticking = true; requestAnimationFrame(update); } }, { passive: true });
    update();
  });

  /* Hotkey focus */
  document.addEventListener("keydown", function (e) {
    if (e.ctrlKey || e.metaKey || e.altKey || /input|textarea|select/i.test(document.activeElement.tagName)) return;
    var el = document.querySelector('[data-ar-hotkey="' + e.key + '"]');
    if (el) { e.preventDefault(); el.focus(); }
  });

  /* Header search panel */
  document.querySelectorAll("[data-ar-search-toggle]").forEach(function (btn) {
    if (btn._arSearch) return;
    var panel = document.getElementById(btn.getAttribute("aria-controls"));
    if (!panel) return;
    btn._arSearch = true;
    var set = function (open) {
      panel.classList.toggle("is-open", open);
      btn.setAttribute("aria-expanded", String(open));
      if (open) { var i = panel.querySelector("input"); if (i) setTimeout(function () { i.focus(); }, 60); }
    };
    btn.addEventListener("click", function () { set(!panel.classList.contains("is-open")); });
    panel.querySelectorAll("[data-ar-search-close]").forEach(function (c) { c.addEventListener("click", function () { set(false); btn.focus(); }); });
    document.addEventListener("keydown", function (e) { if (e.key === "Escape" && panel.classList.contains("is-open")) { set(false); btn.focus(); } });
    document.addEventListener("click", function (e) { if (panel.classList.contains("is-open") && !panel.contains(e.target) && !btn.contains(e.target)) set(false); });
  });

  /* Brand icons for integration tiles */
  (function () {
    var tiles = document.querySelectorAll("[data-ar-brand]");
    if (!tiles.length) return;
    var me = document.querySelector('script[src*="assets/js/main.js"]');
    var base = me ? me.src.replace(/js\/main\.js.*$/, "images/logos/") : "assets/images/logos/";
    var isLight = function (el) {
      var m = getComputedStyle(el).color.match(/\d+(\.\d+)?/g);
      return m && (+m[0] * 0.299 + +m[1] * 0.587 + +m[2] * 0.114) > 200;
    };
    /* True when the loaded icon has no visible pixels */
    var isBlank = function (img) {
      try {
        var c = document.createElement("canvas"); c.width = c.height = 32;
        var x = c.getContext("2d"); x.drawImage(img, 0, 0, 32, 32);
        var d = x.getImageData(0, 0, 32, 32).data;
        for (var i = 3; i < d.length; i += 4) if (d[i] > 8) return false;
        return true;
      } catch (e) { return false; }
    };
    tiles.forEach(function (tile) {
      var slug = tile.getAttribute("data-ar-brand");
      if (!/^[a-z0-9-]+$/.test(slug) || tile.querySelector(".ars-brand-img")) return;
      var img = new Image();
      img.className = "ars-brand-img";
      img.alt = "";
      img.decoding = "async";
      img.onload = function () {
        if (isBlank(img)) return; /* empty / invisible file: keep the letter fallback */
        tile.classList.add("has-brand-icon");
        if (isLight(tile)) tile.classList.add("has-brand-icon--light");
        tile.appendChild(img);
      };
      img.src = base + slug + ".svg";
    });
  })();

  /* Typewriter */
  document.querySelectorAll("[data-ar-typewriter]").forEach(function (el) {
    var words = el.getAttribute("data-ar-typewriter").split("|").filter(Boolean);
    if (words.length < 2 || window.matchMedia("(prefers-reduced-motion: reduce)").matches) return;
    var w = 0, i = words[0].length, del = true, wait = 1800;
    el.classList.add("is-typing");
    var tick = function () {
      var word = words[w];
      if (del) { i--; if (i <= 0) { del = false; w = (w + 1) % words.length; } }
      else { i++; if (i >= words[w].length) { del = true; el.textContent = words[w]; return setTimeout(tick, wait); } }
      el.textContent = words[w].slice(0, Math.max(i, 0)) || "\u200b";
      setTimeout(tick, del ? 45 : 85);
    };
    setTimeout(tick, wait);
  });


  if (document.querySelector("i.fa-brands") && document.fonts && document.fonts.load) {
    document.fonts.load('400 16px "Font Awesome 6 Brands"').then(function (f) {
      if (f && f.length) document.documentElement.classList.add("fa-ready");
    }).catch(function () {});
  }

  /* Video lightbox */
  (function () {
    if (!document.querySelector("[data-ar-video]")) return;
    var me = document.querySelector('script[src*="assets/js/main.js"]');
    var base = me ? me.src.replace(/js\/main\.js.*$/, "videos/") : "assets/videos/";
    var dlg, stage, title, opener;
    var build = function () {
      dlg = document.createElement("dialog");
      dlg.className = "ars-vbox";
      dlg.setAttribute("aria-label", "Video");
      dlg.innerHTML = '<div class="ars-vbox__inner"><div class="ars-vbox__bar"><strong class="ars-vbox__title"></strong><button type="button" class="ars-vbox__close" aria-label="Close video"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button></div><div class="ars-vbox__stage"></div></div>';
      document.body.appendChild(dlg);
      stage = dlg.querySelector(".ars-vbox__stage");
      title = dlg.querySelector(".ars-vbox__title");
      dlg.querySelector(".ars-vbox__close").addEventListener("click", function () { dlg.close(); });
      dlg.addEventListener("click", function (e) { if (e.target === dlg) dlg.close(); });
      dlg.addEventListener("close", function () { stage.innerHTML = ""; document.documentElement.classList.remove("ars-vbox-open"); if (opener) opener.focus(); });
    };
    var yt = function (u) { var m = u.match(/(?:youtu\.be\/|v=|embed\/|shorts\/)([\w-]{11})/); return m && m[1]; };
    var vm = function (u) { var m = u.match(/vimeo\.com\/(?:video\/)?(\d+)/); return m && m[1]; };
    var open = function (src, label, el) {
      var id = yt(src), vid = vm(src);
      if (id && location.protocol === "file:") { window.open("https://www.youtube.com/watch?v=" + id, "_blank", "noopener"); return; }
      if (!dlg) build();
      opener = el;
      title.textContent = label || "Video";
      if (id) stage.innerHTML = '<iframe src="https://www.youtube-nocookie.com/embed/' + id + '?autoplay=1&rel=0" title="' + (label || "Video").replace(/"/g, "&quot;") + '" allow="autoplay; encrypted-media; picture-in-picture; fullscreen" allowfullscreen></iframe>';
      else if (vid) stage.innerHTML = '<iframe src="https://player.vimeo.com/video/' + vid + '?autoplay=1" title="Video" allow="autoplay; fullscreen; picture-in-picture" allowfullscreen></iframe>';
      else {
        var url = /^(https?:|\.|\/)/.test(src) || /\.(mp4|webm)(\?|$)/.test(src) ? src : base + src + ".mp4";
        var v = document.createElement("video");
        v.src = url; v.controls = true; v.autoplay = true; v.playsInline = true; v.preload = "auto";
        v.addEventListener("error", function () {
          stage.innerHTML = '<div class="ars-vbox__missing"><strong>Video file not found</strong><span>Add <code>' + url.split("/").slice(-2).join("/") + '</code> or run <code>tools/DOWNLOAD-VIDEOS.bat</code>. You can also set <code>data-ar-video</code> to a YouTube or Vimeo link.</span></div>';
        });
        stage.innerHTML = ""; stage.appendChild(v);
      }
      document.documentElement.classList.add("ars-vbox-open");
      dlg.showModal();
    };
    document.addEventListener("click", function (e) {
      var el = e.target.closest("[data-ar-video]");
      if (!el) return;
      e.preventDefault(); e.stopPropagation();
      open(el.getAttribute("data-ar-video"), el.getAttribute("data-ar-video-title") || el.getAttribute("aria-label") || el.textContent.trim(), el);
    }, true);
  })();

  /* Dropdown search */
  (function () {
    var drops = document.querySelectorAll('[data-ar-search-style="dropdown"]');
    if (!drops.length) return;
    var TRIG = '[data-co-search-open],[data-it-search-open],[data-ak-search-open],[data-ac-search-open],[data-ft-search-open],[data-ar-search-toggle]';
    var place = function (btn) {
      if (!btn || !btn.offsetWidth) btn = Array.prototype.filter.call(document.querySelectorAll(TRIG), function (b) { return b.offsetWidth > 0; })[0];
      if (!btn) return;
      var r = btn.getBoundingClientRect();
      drops.forEach(function (d) {
        d.style.setProperty("--sd-top", Math.round(r.bottom + 12) + "px");
        d.style.setProperty("--sd-right", Math.max(12, Math.round(window.innerWidth - r.right - 8)) + "px");
      });
    };
    document.addEventListener("click", function (e) { var b = e.target.closest(TRIG); if (b) place(b); }, true);
    document.addEventListener("keydown", function () { place(); }, true);
    window.addEventListener("resize", function () { place(); });
    place();
  })();

  /* Demo forms */
  document.querySelectorAll("form[data-ar-demo-form]").forEach(function (form) {
    var msg = form.querySelector("[data-ar-form-msg]");
    form.addEventListener("submit", function (e) {
      e.preventDefault();
      var bad = Array.prototype.filter.call(form.elements, function (el) { return el.willValidate && !el.checkValidity(); });
      Array.prototype.forEach.call(form.elements, function (el) { if (el.willValidate) el.toggleAttribute("aria-invalid", !el.checkValidity()); });
      if (bad.length) {
        bad[0].focus();
        if (msg) { msg.className = msg.className.replace(/\s?is-(ok|error)/g, "") + " is-error"; msg.textContent = "Please check the highlighted fields."; }
        return;
      }
      if (msg) { msg.className = msg.className.replace(/\s?is-(ok|error)/g, "") + " is-ok"; msg.textContent = form.getAttribute("data-ar-demo-form") || "Thank you!"; }
      if (!form.hasAttribute("data-ar-keep")) form.reset();
    });
    form.addEventListener("input", function (e) { if (e.target.hasAttribute("aria-invalid") && e.target.checkValidity()) e.target.removeAttribute("aria-invalid"); });
  });

  /* Countdown */
  document.querySelectorAll("[data-ar-countdown]").forEach(function (box) {
    var end = new Date(box.getAttribute("data-ar-countdown")).getTime();
    if (isNaN(end)) return;
    var pad = function (n) { return (n < 10 ? "0" : "") + n; };
    var set = function (k, v) { var el = box.querySelector('[data-ar-cd="' + k + '"]'); if (el) el.textContent = pad(v); };
    var tick = function () {
      var t = Math.max(0, end - Date.now()), s = Math.floor(t / 1000);
      set("days", Math.floor(s / 86400)); set("hours", Math.floor(s % 86400 / 3600)); set("minutes", Math.floor(s % 3600 / 60)); set("seconds", s % 60);
      if (t > 0) setTimeout(tick, 1000);
    };
    tick();
  });

  /* Copy page link */
  document.querySelectorAll("[data-ar-copy-link]").forEach(function (b) {
    b.addEventListener("click", function () {
      var done = function () { b.classList.add("is-copied"); b.setAttribute("aria-label", "Link copied"); setTimeout(function () { b.classList.remove("is-copied"); b.setAttribute("aria-label", "Copy link"); }, 1800); };
      if (navigator.clipboard) navigator.clipboard.writeText(location.href).then(done, done); else done();
    });
  });

  /* Filter / search forms that only update the page in place */
  document.addEventListener("submit", function (e) {
    if (e.target.matches && e.target.matches("form[data-ar-no-submit]")) e.preventDefault();
  });

  /* Footer year */
  var year = document.querySelector("[data-year]");
  if (year) year.textContent = new Date().getFullYear();
})();
