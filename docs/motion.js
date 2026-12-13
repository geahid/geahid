// Run in the head so the first paint belongs to the destination, not the archive.
(() => {
  const root = document.documentElement;
  const reduced = matchMedia("(prefers-reduced-motion: reduce)");
  const params = new URLSearchParams(location.search);
  const portfolio =
    params.has("portfolio") || location.pathname.endsWith("/portfolio.html");
  const start = performance.now();
  root.dataset.screen = "loading";
  root.setAttribute("aria-busy", "true");
  if (portfolio) root.classList.add("gsa-screen");

  function reveal() {
    if (root.dataset.screen !== "loading") return;
    // The template and web fonts can change the target's offset after initial parsing.
    const target = document.getElementById(location.hash.slice(1));
    if (target && !target.hidden)
      target.scrollIntoView({ behavior: "instant" });
    root.removeAttribute("aria-busy");
    root.dataset.screen = "ready";
    if (reduced.matches) return;
    if (!("IntersectionObserver" in window)) return;
    const observer = new IntersectionObserver((entries) => {
      for (const entry of entries) {
        if (!entry.isIntersecting) continue;
        entry.target.classList.add("arrived");
        observer.unobserve(entry.target);
      }
    });
    document
      .querySelectorAll(
        ".chapter > .eyebrow, .chapter h2, .bio, .stats, .sec .row, .jr, .blk, .facts",
      )
      .forEach((el) => observer.observe(el));
  }

  document.addEventListener(
    "DOMContentLoaded",
    () => {
      if (reduced.matches) return reveal();
      const wait = (ms) => new Promise((resolve) => setTimeout(resolve, ms));
      const image = document.querySelector(".scene img");
      // Allow the fonts and artwork to settle, but never hold the page for a slow asset.
      Promise.race([
        Promise.allSettled([
          document.fonts.ready,
          image?.decode(),
          wait(Math.max(0, 350 - (performance.now() - start))),
        ]),
        wait(1400),
      ]).then(reveal);
    },
    { once: true },
  );

  // A small depth effect on the engraving, without moving the actual controls.
  document.addEventListener(
    "DOMContentLoaded",
    () => {
      const hero = document.querySelector("#overview .hero");
      if (!hero) return;
      const scene = hero.querySelector(".scene");
      const finePointer = matchMedia(
        "(hover:hover) and (pointer:fine) and (min-width:701px)",
      );
      function resetDepth() {
        scene.style.removeProperty("--offset-x");
        scene.style.removeProperty("--offset-y");
      }
      hero.addEventListener(
        "pointermove",
        (event) => {
          if (reduced.matches || !finePointer.matches) return;
          const box = hero.getBoundingClientRect();
          const x = (event.clientX - box.left) / box.width - 0.5;
          const y = (event.clientY - box.top) / box.height - 0.5;
          scene.style.setProperty("--offset-x", `${x * 15}px`);
          scene.style.setProperty("--offset-y", `${y * 12}px`);
        },
        { passive: true },
      );
      hero.addEventListener("pointerleave", resetDepth);
      reduced.addEventListener("change", resetDepth);
      finePointer.addEventListener("change", resetDepth);
    },
    { once: true },
  );

  // Same-page anchors scroll normally. Don't intercept new tabs, downloads or external links.
  let reset;
  document.addEventListener("click", (event) => {
    const a = event.target.closest("a[href]");
    if (
      !a ||
      a.hasAttribute("download") ||
      (a.target && a.target !== "_self") ||
      event.defaultPrevented ||
      event.button ||
      event.metaKey ||
      event.ctrlKey ||
      event.shiftKey ||
      event.altKey ||
      reduced.matches
    )
      return;
    if (
      a.origin !== location.origin ||
      a.protocol !== location.protocol ||
      (a.pathname === location.pathname && a.search === location.search)
    )
      return;
    root.classList.add("departing");
    clearTimeout(reset);
    reset = setTimeout(() => root.classList.remove("departing"), 1800);
  });
  window.addEventListener("pageshow", () => root.classList.remove("departing"));
})();
