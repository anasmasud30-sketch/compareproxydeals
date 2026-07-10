/* =====================================================================
   Compare Proxy Deals — front-end interactions (vanilla JS, no deps)
   - Mobile nav  - FAQ accordion  - provider expand + value filter
   - deal directory filter/search  - sticky deal bar  - back-to-top
   - reading progress  - header shadow on scroll
   ===================================================================== */
(function () {
  "use strict";
  var doc = document;
  var on = function (el, ev, fn, opt) { if (el) el.addEventListener(ev, fn, opt || false); };
  var $ = function (s, c) { return (c || doc).querySelector(s); };
  var $$ = function (s, c) { return Array.prototype.slice.call((c || doc).querySelectorAll(s)); };

  /* ---------- Mobile navigation ---------- */
  var toggle = $(".nav-toggle");
  var nav = $("#site-nav");
  var backdrop = $(".nav-backdrop");
  function setNav(open) {
    if (!nav || !toggle) return;
    nav.classList.toggle("is-open", open);
    if (backdrop) backdrop.classList.toggle("is-open", open);
    toggle.setAttribute("aria-expanded", open ? "true" : "false");
    doc.body.style.overflow = open && window.innerWidth <= 860 ? "hidden" : "";
  }
  on(toggle, "click", function () { setNav(!nav.classList.contains("is-open")); });
  on(backdrop, "click", function () { setNav(false); });
  $$(".mobile-nav a").forEach(function (a) { on(a, "click", function () { setNav(false); }); });
  on(doc, "keydown", function (e) { if (e.key === "Escape") setNav(false); });
  on(window, "resize", function () { if (window.innerWidth > 860) setNav(false); });

  /* ---------- Header shadow on scroll + reading progress ---------- */
  var header = $(".topbar");
  var progress = $("#progress");
  function onScroll() {
    var y = window.pageYOffset || doc.documentElement.scrollTop;
    if (header) header.classList.toggle("is-scrolled", y > 6);
    if (progress) {
      var h = doc.documentElement;
      var max = h.scrollHeight - h.clientHeight;
      progress.style.width = (max > 0 ? (y / max) * 100 : 0) + "%";
    }
    var tt = $("#to-top");
    if (tt) tt.classList.toggle("is-visible", y > 600);
    handleDealBar(y);
  }
  on(window, "scroll", onScroll, { passive: true });

  /* ---------- FAQ accordion ---------- */
  $$(".faq-q").forEach(function (btn) {
    on(btn, "click", function () {
      var item = btn.closest(".faq-item");
      var ans = item.querySelector(".faq-a");
      var open = item.classList.toggle("is-open");
      btn.setAttribute("aria-expanded", open ? "true" : "false");
      ans.style.maxHeight = open ? ans.scrollHeight + "px" : "0";
    });
  });
  // keep open answers sized correctly on resize
  on(window, "resize", function () {
    $$(".faq-item.is-open .faq-a").forEach(function (a) { a.style.maxHeight = a.scrollHeight + "px"; });
  });

  /* ---------- Provider expand (compare page) ---------- */
  $$(".prov-toggle").forEach(function (btn) {
    on(btn, "click", function () {
      var notes = btn.closest(".prov").querySelector(".prov-notes");
      var open = notes.classList.toggle("is-open");
      btn.setAttribute("aria-expanded", open ? "true" : "false");
      var lbl = btn.querySelector("span");
      if (lbl) lbl.textContent = open ? "Hide notes" : "Deal notes";
    });
  });

  /* ---------- Provider value filter (compare page) ---------- */
  var vfilters = $$(".vfilter");
  if (vfilters.length) {
    vfilters.forEach(function (b) {
      on(b, "click", function () {
        vfilters.forEach(function (x) { x.classList.remove("is-active"); });
        b.classList.add("is-active");
        var tag = (b.getAttribute("data-tag") || "all").toLowerCase();
        $$(".prov").forEach(function (card) {
          var tags = (card.getAttribute("data-tags") || "").toLowerCase();
          card.style.display = (tag === "all" || tags.indexOf(tag) !== -1) ? "" : "none";
        });
      });
    });
  }

  /* ---------- Deal directory: filter tabs + search ---------- */
  var dirGrid = $("#dir-grid");
  if (dirGrid) {
    var cards = $$(".dir-card", dirGrid);
    var tabs = $$(".filter-tab");
    var search = $("#dir-search");
    var countEl = $("#dir-count");
    var emptyEl = $("#dir-empty");
    var activeCat = "all";

    function apply() {
      var q = (search && search.value ? search.value : "").trim().toLowerCase();
      var shown = 0;
      cards.forEach(function (card) {
        var catOk = activeCat === "all" || card.getAttribute("data-cat") === activeCat;
        var text = card.getAttribute("data-search") || "";
        var qOk = !q || text.indexOf(q) !== -1;
        var vis = catOk && qOk;
        card.style.display = vis ? "" : "none";
        if (vis) shown++;
      });
      if (countEl) countEl.textContent = shown + (shown === 1 ? " deal page" : " deal pages") + " shown";
      if (emptyEl) emptyEl.hidden = shown !== 0;
    }
    tabs.forEach(function (t) {
      on(t, "click", function () {
        tabs.forEach(function (x) { x.classList.remove("is-active"); });
        t.classList.add("is-active");
        activeCat = t.getAttribute("data-cat") || "all";
        apply();
      });
    });
    if (search) on(search, "input", apply);
    apply();
  }

  /* ---------- Sticky "Best Value Proxy Deal" bar ---------- */
  var dealBar = $(".deal-bar");
  var dealBarDismissed = false;
  try { dealBarDismissed = sessionStorage.getItem("cpd_bar") === "1"; } catch (e) {}
  function handleDealBar(y) {
    if (!dealBar || dealBarDismissed) return;
    dealBar.classList.toggle("is-visible", y > 900);
  }
  if (dealBar) {
    var closeBtn = $(".db-close", dealBar);
    on(closeBtn, "click", function () {
      dealBarDismissed = true;
      dealBar.classList.remove("is-visible");
      try { sessionStorage.setItem("cpd_bar", "1"); } catch (e) {}
    });
  }

  /* ---------- Back to top ---------- */
  on($("#to-top"), "click", function () {
    window.scrollTo({ top: 0, behavior: "smooth" });
  });

  // initial paint
  onScroll();
})();
