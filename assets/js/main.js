/**
 * Avonix Studio theme behaviour.
 * Vanilla JS, no dependencies. Replaces the framer-motion interactions from the
 * original Figma build. Progressive enhancement: the site works without this file.
 */
(function () {
  "use strict";

  var reduceMotion = window.matchMedia
    ? window.matchMedia("(prefers-reduced-motion: reduce)").matches
    : false;

  /* ---- Sticky nav scrolled state ---- */
  function initNav() {
    var nav = document.querySelector("[data-avx-nav]");
    if (!nav) return;

    var onScroll = function () {
      if (window.scrollY > 60) {
        nav.classList.add("is-scrolled");
      } else {
        nav.classList.remove("is-scrolled");
      }
    };
    onScroll();
    window.addEventListener("scroll", onScroll, { passive: true });
  }

  /* ---- Mobile menu ---- */
  function initMobileMenu() {
    var toggle = document.querySelector("[data-avx-menu-toggle]");
    var menu = document.getElementById("avx-mobile-menu");
    if (!toggle || !menu) return;

    var setOpen = function (open) {
      toggle.setAttribute("aria-expanded", open ? "true" : "false");
      if (open) {
        menu.hidden = false;
      } else {
        menu.hidden = true;
      }
    };

    toggle.addEventListener("click", function () {
      setOpen(toggle.getAttribute("aria-expanded") !== "true");
    });

    menu.querySelectorAll("[data-avx-menu-link]").forEach(function (link) {
      link.addEventListener("click", function () {
        setOpen(false);
      });
    });

    window.addEventListener("keydown", function (e) {
      if (e.key === "Escape") setOpen(false);
    });
  }

  /* ---- Scroll reveals (reveal + stagger) ---- */
  function initReveals() {
    var targets = document.querySelectorAll(".avx-reveal, .avx-stagger");

    if (reduceMotion || !("IntersectionObserver" in window)) {
      targets.forEach(function (el) {
        el.classList.add("is-visible");
      });
      return;
    }

    // Apply per-element delays declared via data-avx-delay.
    document.querySelectorAll("[data-avx-delay]").forEach(function (el) {
      el.style.setProperty(
        "--avx-delay",
        el.getAttribute("data-avx-delay") + "s",
      );
    });

    var observer = new IntersectionObserver(
      function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            entry.target.classList.add("is-visible");
            observer.unobserve(entry.target);
          }
        });
      },
      { rootMargin: "0px 0px -80px 0px", threshold: 0.1 },
    );

    targets.forEach(function (el) {
      observer.observe(el);
    });
  }

  /* ---- Animated stat counters ---- */
  function animateCount(el) {
    var target = parseFloat(el.getAttribute("data-avx-count"));
    var suffix = el.getAttribute("data-avx-suffix") || "";
    var decimals = parseInt(el.getAttribute("data-avx-decimals"), 10) || 0;
    var duration = 1600;
    var start = null;

    function frame(ts) {
      if (start === null) start = ts;
      var progress = Math.min((ts - start) / duration, 1);
      // easeOutCubic-ish to match the original ease curve.
      var eased = 1 - Math.pow(1 - progress, 3);
      var value = (target * eased).toFixed(decimals);
      el.textContent = value + suffix;
      if (progress < 1) {
        window.requestAnimationFrame(frame);
      } else {
        el.textContent = target.toFixed(decimals) + suffix;
      }
    }
    window.requestAnimationFrame(frame);
  }

  function initCounters() {
    var counters = document.querySelectorAll("[data-avx-count]");
    if (!counters.length) return;

    if (reduceMotion || !("IntersectionObserver" in window)) {
      return; // Leave the server-rendered final value in place.
    }

    var observer = new IntersectionObserver(
      function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            animateCount(entry.target);
            observer.unobserve(entry.target);
          }
        });
      },
      { rootMargin: "0px 0px -40px 0px", threshold: 0.4 },
    );

    counters.forEach(function (el) {
      observer.observe(el);
    });
  }

  /* ---- Contact form: clear the status param after showing it ---- */
  function initForm() {
    if (
      window.history &&
      window.history.replaceState &&
      window.location.search.indexOf("avonix=") !== -1
    ) {
      var notice = document.querySelector(".avx-cta__notice");
      if (notice) {
        // Scroll to the contact section so the notice is seen.
        var section = document.getElementById("start");
        if (section) {
          section.scrollIntoView({
            behavior: reduceMotion ? "auto" : "smooth",
          });
        }
      }
      // Strip the query string but keep the hash, so a refresh does not re-show it.
      var clean = window.location.pathname + "#start";
      window.history.replaceState({}, document.title, clean);
    }
  }

  function init() {
    initNav();
    initMobileMenu();
    initReveals();
    initCounters();
    initForm();
  }

  if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", init);
  } else {
    init();
  }
})();
