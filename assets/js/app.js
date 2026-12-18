/*
 * Mejoras progresivas: fondo por categoría al hacer scroll y búsqueda instantánea.
 * Toda la lógica de datos, carrito, usuarios y precios se ejecuta en PHP.
 */
(function () {
  "use strict";

  const body = document.body;
  const slotA = document.getElementById("bgSlotA");
  const slotB = document.getElementById("bgSlotB");
  if (!slotA || !slotB) return;

  let activeSlot = "A";
  let currentKey = "";

  function isMobile() {
    const width = Math.min(
      window.innerWidth || 9999,
      document.documentElement.clientWidth || 9999,
    );
    return width < 960;
  }

  function templateFor(category) {
    const view = isMobile() ? "m" : "d";
    return document.querySelector(
      'template[data-bg-scene="' +
        category +
        '"][data-bg-view="' +
        view +
        '"]',
    );
  }

  function setBackground(category) {
    const view = isMobile() ? "m" : "d";
    const key = view + ":" + category;
    if (key === currentKey) return;

    const template = templateFor(category);
    if (!template) return;

    currentKey = key;
    const next = activeSlot === "A" ? slotB : slotA;
    const previous = activeSlot === "A" ? slotA : slotB;
    const viewBox = isMobile() ? "0 0 430 900" : "0 0 1440 900";

    next.innerHTML =
      '<svg class="bg-art-scene" width="100%" height="100%" viewBox="' +
      viewBox +
      '" preserveAspectRatio="xMidYMid slice" xmlns="http://www.w3.org/2000/svg">' +
      template.innerHTML +
      "</svg>";
    next.classList.add("active");
    previous.classList.remove("active");
    activeSlot = activeSlot === "A" ? "B" : "A";
    body.dataset.category = category;
  }

  function syncBackground() {
    const activeCategory = body.dataset.activeCategory || "all";
    if (activeCategory !== "all") {
      setBackground(activeCategory);
      return;
    }

    const sections = Array.from(
      document.querySelectorAll("#menuContainer .menu-section"),
    );
    if (sections.length === 0) {
      setBackground("cafe-caliente");
      return;
    }
    if (window.scrollY < 80) {
      setBackground(sections[0].dataset.catId);
      return;
    }
    if (
      window.innerHeight + window.scrollY >=
      document.documentElement.scrollHeight - 40
    ) {
      setBackground(sections[sections.length - 1].dataset.catId);
      return;
    }

    const trigger = window.innerHeight * 0.38;
    let category = sections[0].dataset.catId;
    for (const section of sections) {
      if (section.getBoundingClientRect().top <= trigger) {
        category = section.dataset.catId;
      } else {
        break;
      }
    }
    setBackground(category);
  }

  currentKey = (isMobile() ? "m:" : "d:") + (body.dataset.category || "cafe-caliente");

  let ticking = false;
  window.addEventListener(
    "scroll",
    function () {
      if (!ticking) {
        window.requestAnimationFrame(function () {
          syncBackground();
          ticking = false;
        });
        ticking = true;
      }
    },
    { passive: true },
  );
  window.addEventListener("resize", syncBackground, { passive: true });
  window.addEventListener("load", syncBackground);
  syncBackground();

  // Búsqueda instantánea como mejora progresiva (sin JS funciona con Enter).
  const searchInput = document.getElementById("searchInput");
  if (searchInput && searchInput.form) {
    let timer = null;
    searchInput.addEventListener("input", function () {
      window.clearTimeout(timer);
      timer = window.setTimeout(function () {
        searchInput.form.submit();
      }, 450);
    });
  }
})();
