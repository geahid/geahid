<?php
define('TECHXP_STANDALONE', true);

// Only return existing, named public entry pages. Never include or execute a lab.
// Optional: enter a custom page relative to its week folder, without a leading slash.
$weekPages = [
    // 10 => 'lesson1/students.php',
];

$inline = defined('TECHXP_STANDALONE');
header('Content-Type: ' . ($inline ? 'text/html' : 'application/javascript') . '; charset=UTF-8');
header('Cache-Control: no-store');
header('X-Content-Type-Options: nosniff');
ini_set('display_errors', '0');

function findEntry(array $folders, array $files): ?string
{
    foreach ($folders as $folder) {
        foreach ($files as $file) {
            $path = $folder . '/' . $file;
            $local = (($_SERVER['DOCUMENT_ROOT'] ?? '') ?: __DIR__) . '/' . $path;
            if (is_file($local) && is_readable($local) && filesize($local) > 0) {
                return '/' . implode('/', array_map('rawurlencode', explode('/', $path)));
            }
        }
    }
    return null;
}

$entries = [];
$index = ['index.php', 'index.html', 'index.htm'];
// The standalone homepage retains its original five fixed case-study URLs.
if (!$inline) {
    $systems = ['equipment', 'activity-registration', 'employee', 'vehicle-rental', 'service'];
    foreach ($systems as $i => $system) {
        $repo = 'CASE-STUDY-' . ($i + 1);
        $folder = $system . '-system';
        $entries[$repo] = findEntry([
            $folder, "$folder/$folder", "$folder/$repo-main", "$folder/$repo", "$repo-main", $repo
        ], $index);
    }
}

// Some source trees don't have an index. Only select student-facing pages.
$alternatives = [
    7 => ['home.php', 'class-list.php'],
    8 => ['home.php', 'login.php', 'class-list.php'],
    10 => ['login.php', 'students.php'],
    11 => ['carinderia/index.html', 'lesson2/task3-form/add-student.php'],
    12 => ['app.html', 'applications.html', 'live.html'],
    13 => ['week 13-14 main/task1-gallery/index.html', 'task1-gallery/index.html', 'week13-l1/index.html'],
    14 => ['week14-l1/index.html'],
    15 => ['w15-l2-xss/dom-fixed.html', 'task1-xss/fixed.php'],
    16 => ['login.php'],
    18 => ['login.php'],
];
for ($week = 2; $week <= 18; $week++) {
    $repo = "WST-WEEK{$week}-LAB";
    $folder = "week$week";
    $files = array_merge($index, $alternatives[$week] ?? []);
    $preferred = $weekPages[$week] ?? '';
    if (preg_match('~^[a-z0-9 _-]+(?:/[a-z0-9 _-]+)*\.(?:php|html?)$~iD', $preferred)) {
        array_unshift($files, $preferred);
    }
    $entries[$repo] = findEntry([
        $folder, "Week$week", sprintf('week%02d', $week), "$folder/$folder",
        "$folder/$repo-main", "$folder/$repo-main/$folder", "$repo-main", "$repo-main/$folder"
    ], $files);
}
if (!$inline) {
    echo 'window.techxpEntries = ', json_encode($entries, JSON_UNESCAPED_SLASHES), ';';
}
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <style>/* Painted before the large embedded assets are parsed. Keep scroll positioning
   instant until anchors have been restored and the correct view is mounted. */
html[data-screen="loading"] {
  scroll-behavior: auto;
  background: #0b2b26;
}
html[data-screen="loading"] body {
  visibility: hidden;
}
html[data-screen="loading"]::before,
html[data-screen="loading"]::after {
  content: "";
  position: fixed;
  z-index: 2147483646;
  inset: 0;
  pointer-events: none;
}
html[data-screen="loading"]::before {
  content: "GA";
  background: radial-gradient(ellipse at center, #133e35, #092620 75%);
  color: #f0bc6b;
  display: grid;
  place-items: center;
  font:
    italic 34px/1 Georgia,
    serif;
  letter-spacing: -0.13em;
  padding-right: 5px;
}
html[data-screen="loading"]::after {
  margin: auto;
  width: 90px;
  height: 90px;
  border-radius: 50%;
  border: 1px solid #efc47a42;
  border-top: 2px solid #f0bc6b;
  border-left-color: #efc47a99;
  box-shadow:
    0 0 0 7px #efc47a0a,
    0 0 36px #efc47a12;
}
html.gsa-screen[data-screen="loading"]::before {
  content: "GSA";
  font:
    bold 23px Arial,
    sans-serif;
  letter-spacing: -0.06em;
  padding: 0;
  background: #070707;
  color: #eee;
}
html.gsa-screen[data-screen="loading"]::after {
  filter: grayscale(1);
}
.scene img {
  width: 100%;
  height: auto;
  display: block;
}
@keyframes orbit {
  to {
    transform: rotate(360deg);
  }
}
@keyframes enter {
  from {
    opacity: 0;
    translate: 0 13px;
  }
  to {
    opacity: 1;
    translate: 0 0;
  }
}
@keyframes awaken {
  from {
    opacity: 0;
    scale: 0.97;
  }
  to {
    opacity: 1;
    scale: 1;
  }
}
@keyframes curtain {
  from {
    opacity: 1;
  }
  to {
    opacity: 0;
  }
}
@keyframes star {
  0%,
  100% {
    scale: 0.55;
    opacity: 0.15;
  }
  50% {
    scale: 1.15;
    opacity: 1;
  }
}
@keyframes glint {
  from {
    background-position: 150% 50%;
  }
  to {
    background-position: -50% 50%;
  }
}
@keyframes answer {
  50% {
    scale: 1.02;
  }
}
@keyframes line-in {
  from {
    scale: 0 1;
  }
  to {
    scale: 1 1;
  }
}
@media (prefers-reduced-motion: no-preference) {
  html[data-screen="loading"]::after {
    animation: orbit 0.85s linear infinite;
  }
  html[data-screen="loading"] body * {
    animation-play-state: paused !important;
  }
  html[data-screen="ready"]::before,
  html.departing::after {
    content: "";
    position: fixed;
    inset: 0;
    z-index: 2147483645;
    background: #0b2b26;
    pointer-events: none;
    opacity: 0;
    animation: curtain 0.28s ease-out;
  }
  html.gsa-screen[data-screen="ready"]::before,
  html.gsa-screen.departing::after {
    background: #090909;
  }
  html.departing::after {
    animation: curtain 0.16s ease-out reverse forwards;
  }
  html[data-screen="ready"] .intro > * {
    animation: enter 0.58s cubic-bezier(0.2, 0.75, 0.24, 1) backwards;
  }
  html[data-screen="ready"] .intro h1 {
    animation-delay: 0.08s;
  }
  html[data-screen="ready"] .intro p {
    animation-delay: 0.15s;
  }
  html[data-screen="ready"] .intro .actions {
    animation-delay: 0.21s;
  }
  .intro h1 em {
    background: linear-gradient(
        105deg,
        var(--gold) 41%,
        #fff3c9 50%,
        var(--gold) 59%
      )
      150% 50% / 260% 100%;
    color: transparent;
    background-clip: text;
    animation: glint 2.5s 0.6s ease-in-out;
  }
  html[data-screen="ready"] .scene {
    animation: awaken 0.95s ease-out backwards;
    translate: var(--offset-x, 0px) var(--offset-y, 0px);
    transition: translate 0.55s ease-out;
  }
  .scene i {
    position: absolute;
    top: 16%;
    left: 19%;
    width: 2.2%;
    aspect-ratio: 1;
    background: #ffe5ab;
    clip-path: polygon(
      50% 0,
      60% 41%,
      100% 50%,
      60% 59%,
      50% 100%,
      40% 59%,
      0 50%,
      40% 41%
    );
    animation: star 3s ease-in-out infinite;
  }
  .scene i:nth-of-type(2) {
    top: 11%;
    left: 65%;
    animation-delay: -1.2s;
    width: 1.7%;
  }
  .scene i:nth-of-type(3) {
    top: 29%;
    left: 85%;
    animation-delay: -0.7s;
    width: 2.6%;
  }
  .scene i:nth-of-type(4) {
    top: 32%;
    left: 26%;
    animation-delay: -2s;
    width: 1.3%;
  }
  .scene i:nth-of-type(5) {
    top: 24%;
    left: 74%;
    animation-delay: -1.7s;
    width: 1.2%;
  }
  .arrived,
  #stage,
  #question > *:not(button),
  #nav.open li,
  #sections.expanded a,
  details[open] > .info,
  details[open] > p,
  .records article,
  #stage output {
    animation: enter 0.45s ease-out backwards;
  }
  .eyebrow.arrived::before {
    transform-origin: left;
    animation: line-in 0.65s ease-out;
  }
  .stats.arrived a {
    animation: enter 0.48s ease-out backwards;
  }
  .grid article,
  dialog[open],
  #nav.open,
  #sections.expanded,
  html[data-screen="ready"] .mk .ring {
    animation: awaken 0.35s ease-out backwards;
  }
  .grid article:nth-child(3n + 2),
  .stats.arrived a:nth-child(2) {
    animation-delay: 60ms;
  }
  .grid article:nth-child(3n),
  .stats.arrived a:nth-child(3) {
    animation-delay: 110ms;
  }
  .stats.arrived a:nth-child(4) {
    animation-delay: 160ms;
  }
  .button,
  .btn,
  .github,
  #filters button,
  #weeks a,
  .grid article,
  .options button,
  .row h3,
  summary h3,
  .stats svg,
  .project-links svg,
  .text-link svg,
  .actions svg,
  .up,
  #stage button,
  #quiz-list button,
  .search {
    transition:
      translate 0.22s,
      scale 0.22s,
      box-shadow 0.22s,
      background-color 0.22s,
      border-color 0.22s,
      color 0.22s;
  }
  .options button.correct {
    animation: answer 0.34s ease-out;
  }
  .options button {
    transition:
      background-color 0.22s,
      border-color 0.22s,
      translate 0.2s;
  }
  .search:focus-within {
    box-shadow: 0 0 0 4px #f0bc6b14;
  }
  button:active,
  .button:active,
  .btn:active,
  #weeks a:active {
    scale: 0.96;
  }
  @media (hover: hover) {
    .button:hover,
    .github:hover,
    .btn:hover,
    #weeks a:hover,
    .up:hover,
    #stage button:hover,
    .options button:not(:disabled):hover {
      translate: 0 -3px;
    }
    .actions .button:hover {
      box-shadow: 0 8px 25px #efc47a28;
    }
    .actions a:hover svg,
    .project-links a:hover svg {
      translate: 3px -3px;
    }
    .actions a[href="#activities"]:hover svg {
      translate: 0 4px;
    }
    .stats a:hover svg {
      translate: 0 -4px;
      scale: 1.08;
    }
    summary:hover h3,
    .row:hover h3,
    #quiz-list button:hover {
      translate: 5px 0;
    }
    .grid article:hover {
      translate: 0 -4px;
      background-color: #f0bc6b08;
      border-color: #f0bc6b80;
      box-shadow: 0 12px 28px #00181433;
    }
    .grid article:focus-within {
      border-color: var(--gold);
    }
  }
  @supports (animation-timeline: scroll()) {
    #overview::after {
      content: "";
      position: fixed;
      z-index: 4;
      top: 0;
      left: 0;
      width: 100%;
      height: 2px;
      pointer-events: none;
      background: var(--gold);
      transform-origin: left;
      animation: line-in linear both;
      animation-timeline: scroll(root);
    }
  }
}
@media (prefers-reduced-motion: reduce) {
  html {
    scroll-behavior: auto !important;
  }
  *,
  *::before,
  *::after {
    transition: none !important;
    animation: none !important;
  }
}
</style>
    <script>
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

</script>

    <title>Academic Compilation · Geahid S. Agao</title>
    <meta
      name="description"
      content="Explore Geahid S. Agao’s Web Systems Technologies activities, practice quizzes, projects, personal portfolio and case studies at Cotabato State University."
    />
    <link rel="icon" href="data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHZpZXdCb3g9IjAgMCA0MCA0MCI+PHJlY3Qgd2lkdGg9IjQwIiBoZWlnaHQ9IjQwIiByeD0iOCIgZmlsbD0iIzBjMzAyYSIvPjxwYXRoIGQ9Ik01IDEwUTE0IDggMjAgMTRRMjYgOCAzNSAxMFYzMFEyNiAyOCAyMCAzNFExNCAyOCA1IDMwWk0yMCAxNFYzNCIgc3Ryb2tlPSIjZWZiYjY4IiBzdHJva2Utd2lkdGg9IjIiIGZpbGw9Im5vbmUiLz48L3N2Zz4K" />
    <style id="main-style">@font-face {
  font-family: Serif;
  src: url(data:font/woff2;base64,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);
  font-weight: 200 900;
  font-display: swap;
}
@font-face {
  font-family: Serif;
  src: url(data:font/woff2;base64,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);
  font-weight: 200 900;
  font-style: italic;
  font-display: swap;
}
@font-face {
  font-family: Inter;
  src: url(data:font/woff2;base64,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);
  font-weight: 100 900;
  font-display: swap;
}
* {
  box-sizing: border-box;
}
:root {
  --pine: #0b2b26;
  --deep: #092620;
  --ink: #f7f2e5;
  --paper: #f6f2e8;
  --gold: #f0bc6b;
  --muted: #bed0c7;
  --line: #c4d6b838;
  --rail: 76px;
}
body {
  margin: 0;
  background: var(--pine);
  color: var(--ink);
  font:
    16px/1.6 Inter,
    Arial,
    sans-serif;
  padding-left: var(--rail);
}
[hidden] {
  display: none !important;
}
button,
input {
  border: 0;
  font: inherit;
  color: inherit;
  background: none;
  padding: 0;
}
button,
summary {
  cursor: pointer;
}
a {
  color: inherit;
  text-decoration: none;
}
:focus-visible {
  outline: 2px solid var(--gold);
  outline-offset: 4px;
}
h1,
h2,
h3,
p {
  margin: 0;
}
h1,
h2,
h3,
.brand,
.seal {
  font-family: Serif, Georgia, serif;
  font-weight: 430;
  letter-spacing: -0.05em;
  line-height: 1.08;
}
h2 {
  font-size: clamp(40px, 4.7vw, 74px);
  margin: 14px 0 26px;
}
h3 {
  font-size: clamp(25px, 2.25vw, 38px);
  letter-spacing: -0.035em;
}
p {
  color: var(--muted);
  max-width: 66ch;
  line-height: 1.7;
}
svg {
  width: 20px;
  height: 20px;
  fill: none;
  stroke: currentColor;
  stroke-width: 1.7;
  stroke-linecap: round;
  stroke-linejoin: round;
  flex-shrink: 0;
}
.wrap {
  width: min(87.5%, 1370px);
  margin-inline: auto;
}
.bar,
.brand,
.toplinks,
.github,
.toplinks span,
.eyebrow,
.button,
.text-link,
.actions,
.row,
.stats a,
.project-links,
.project-links a,
.search,
.bio,
footer a,
#filters {
  display: flex;
  align-items: center;
}
.row,
.bar {
  justify-content: space-between;
  gap: 20px;
}
.rail {
  position: fixed;
  left: 0;
  top: 0;
  height: 100dvh;
  width: var(--rail);
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: space-between;
  background: var(--deep);
  border-right: 1px solid var(--line);
  z-index: 5;
}
.seal {
  color: var(--gold);
  font-size: 28px;
  letter-spacing: -0.15em;
  padding-right: 4px;
  display: grid;
  place-items: center;
  height: 92px;
}
.up {
  display: grid;
  place-items: center;
  border-radius: 50%;
  border: 1px solid var(--line);
  width: 36px;
  height: 36px;
  margin-bottom: 27px;
  color: var(--gold);
}
#sections {
  display: flex;
  align-items: stretch;
  flex-direction: column;
  justify-content: space-evenly;
  width: 100%;
  flex: 1;
  max-height: 720px;
  gap: 8px;
}
#sections a {
  writing-mode: vertical-rl;
  transform: rotate(180deg);
  text-align: center;
  display: grid;
  place-items: center;
  position: relative;
  font-size: 14px;
  font-weight: 500;
  color: #d8e1d7;
  letter-spacing: 0.01em;
}
#sections a[aria-current],
#sections a:hover {
  color: var(--gold);
}
#sections a[aria-current]:after {
  content: "";
  position: absolute;
  left: -1px;
  height: 100%;
  width: 3px;
  border-radius: 6px;
  background: var(--gold);
}
#menu-button {
  display: none;
}
.bar {
  height: 92px;
  border-bottom: 1px solid var(--line);
}
.brand {
  font-size: 26px;
  gap: 13px;
  letter-spacing: -0.035em;
  font-weight: 500;
}
.brand svg {
  width: 34px;
  height: 34px;
  color: var(--gold);
  stroke-width: 1.55;
}
.toplinks {
  gap: 27px;
  font-size: 14px;
}
.toplinks span {
  gap: 13px;
  font-size: 12px;
  letter-spacing: 0.08em;
  color: #d3dace;
  font-weight: 500;
}
.toplinks i {
  height: 4px;
  width: 4px;
  border-radius: 50%;
  background: var(--gold);
}
.github {
  gap: 10px;
  border-radius: 25px;
  padding: 9px 17px;
  border: 1px solid #aabba370;
  font-weight: 500;
}
.github svg:last-child,
.project-links svg {
  width: 15px;
  height: 15px;
}
#overview {
  isolation: isolate;
  background: var(--pine);
}
.hero {
  position: relative;
  padding: clamp(64px, 5.5vw, 99px) 0 clamp(64px, 5.8vw, 110px);
}
.scene {
  position: absolute;
  z-index: -1;
  right: -4.7%;
  top: 50%;
  transform: translateY(-50%);
  width: 54%;
  height: auto;
  mix-blend-mode: screen;
  pointer-events: none;
}
.intro {
  position: relative;
}
.eyebrow {
  font-size: 12px;
  line-height: 1.45;
  text-transform: uppercase;
  letter-spacing: 0.19em;
  font-weight: 600;
  color: var(--gold);
  gap: 15px;
}
.eyebrow:before {
  content: "";
  width: 38px;
  height: 1px;
  background: var(--gold);
}
h1 {
  font-size: clamp(74px, 7.44vw, 122px);
  letter-spacing: -0.065em;
  line-height: 0.98;
  margin: 28px 0 26px;
  font-weight: 440;
}
h1 em {
  color: var(--gold);
  font-weight: 410;
  letter-spacing: -0.066em;
}
.intro p {
  width: 44%;
  max-width: 488px;
  color: #ced9d0;
  font-size: clamp(16px, 1.26vw, 20px);
  line-height: 1.65;
  text-wrap: pretty;
}
.actions {
  gap: 29px;
  flex-wrap: wrap;
  margin-top: 34px;
}
.button,
.text-link {
  gap: 12px;
  font-size: 15px;
  font-weight: 550;
  justify-content: center;
}
.button {
  background: var(--gold);
  border-radius: 7px;
  color: #102e26;
  padding: 15px 23px;
  font-weight: 630;
  gap: 19px;
  width: fit-content;
}
.button:hover {
  background: #ffce82;
}
.text-link svg,
.project-links a:first-child,
.github:hover,
.text-link:hover,
.stats a:hover,
.up:hover,
footer a:hover {
  color: var(--gold);
}
.stats {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  background: #ffffff04;
  border-block: 1px solid var(--line);
  padding: 30px 0;
}
.stats a {
  justify-content: center;
  gap: 22px;
  font-size: 15px;
  color: #d1dcd2;
  line-height: 1.4;
}
.stats a + a {
  border-left: 1px solid var(--line);
}
.stats b {
  display: block;
  font:
    440 43px/1 Serif,
    Georgia;
  color: var(--ink);
  margin-bottom: 5px;
  letter-spacing: -0.06em;
}
.stats svg {
  height: 36px;
  width: 36px;
  color: var(--gold);
  stroke-width: 1.35;
}
.chapter {
  padding: clamp(64px, 6vw, 120px) 0;
  border-bottom: 1px solid var(--line);
  scroll-margin-top: 0;
}
.search {
  padding: 9px 15px;
  gap: 11px;
  border: 1px solid var(--line);
  border-radius: 7px;
  color: var(--muted);
  width: 270px;
}
.search:focus-within {
  border-color: var(--gold);
}
.search input {
  width: 100%;
  min-width: 0;
  font-size: 15px;
  outline: none;
}
.search input::placeholder {
  color: #b6c9bf;
}
#weeks {
  display: grid;
  grid-template-columns: repeat(17, 1fr);
  gap: 6px;
  margin: 10px 0 36px;
}
#weeks a,
#filters button,
.options button {
  padding: 10px 0;
  text-align: center;
  border: 1px solid var(--line);
  border-radius: 6px;
  font-size: 14px;
}
#weeks a:hover,
#filters [aria-pressed="true"],
#filters button:hover,
.options button:not(:disabled):hover {
  color: var(--deep);
  background: var(--gold);
}
details {
  border-top: 1px solid var(--line);
  scroll-margin-top: 24px;
}
summary {
  list-style: none;
  display: grid;
  grid-template-columns: 105px 1fr auto 32px;
  align-items: center;
  gap: 24px;
  padding: 25px 0;
}
summary::-webkit-details-marker {
  display: none;
}
summary span,
small {
  color: var(--gold);
  font-size: 13px;
  font-weight: 500;
}
summary small {
  color: var(--muted);
}
summary svg {
  justify-self: end;
  color: var(--gold);
  transition: transform 0.2s;
}
summary:hover h3,
details[open] h3 {
  color: var(--gold);
}
details[open] summary svg {
  transform: rotate(45deg);
}
.info {
  margin: 0 0 30px 129px;
}
.info p + p {
  margin-top: 9px;
}
.project-links {
  gap: 18px;
  flex-wrap: wrap;
  font-size: 14px;
  margin-top: 20px;
  font-weight: 550;
}
.project-links a {
  gap: 5px;
}
.project-links a:hover {
  text-decoration: underline;
}
.grid {
  display: grid;
  grid-template-columns: repeat(3, minmax(0, 1fr));
  gap: 18px;
  margin-top: 24px;
}
article {
  padding: 26px;
  background: #ffffff04;
  border: 1px solid var(--line);
  border-radius: 10px;
  display: flex;
  align-items: start;
  flex-direction: column;
}
article h3 {
  margin: 18px 0 12px;
  font-size: 30px;
}
article p {
  font-size: 15px;
  margin-bottom: 18px;
}
article .project-links,
article button {
  margin-top: auto;
}
article button {
  color: var(--gold);
}
article button:hover {
  text-decoration: underline;
}
#cases {
  margin-top: 42px;
}
#filters {
  gap: 8px;
  flex-wrap: wrap;
  margin: 10px 0 18px;
}
#filters button {
  padding: 8px 16px;
}
#results {
  font-size: 14px;
}
#more {
  margin: 28px auto 0;
}
.bio {
  gap: 48px;
  margin-top: 28px;
}
.bio img {
  object-fit: cover;
  border-radius: 50%;
  border: 1px solid var(--gold);
  padding: 6px;
}
.stack {
  color: var(--gold);
  margin-top: 14px;
  font-size: 14px;
}
footer {
  font-size: 14px;
  padding: 36px 0;
  color: var(--muted);
}
footer a {
  gap: 8px;
}
dialog {
  width: min(90%, 550px);
  padding: 32px;
  border: 1px solid #526b61;
  color: var(--ink);
  border-radius: 16px;
  background: var(--pine);
}
dialog::backdrop {
  background: #041b17cb;
}
dialog h2 {
  font-size: 36px;
}
dialog h3 {
  font-size: 24px;
  margin: 14px 0 20px;
  line-height: 1.25;
}
.options {
  display: grid;
  gap: 10px;
}
.options button {
  text-align: left;
  padding: 12px;
  overflow-wrap: anywhere;
}
.options button.correct {
  border-color: #7fe2ae;
  background: #1a513d;
}
.options button.wrong {
  border-color: #ffb09c;
}
#question p {
  margin: 15px 0;
  font-size: 15px;
}
body:has(dialog[open]) {
  overflow: hidden;
}
@media (max-height: 730px) {
  #sections a {
    font-size: 12px;
  }
  .seal {
    height: 64px;
  }
  .up {
    margin-bottom: 15px;
  }
}
@media (max-width: 1100px) {
  :root {
    --rail: 60px;
  }
  .wrap {
    width: 90%;
  }
  .hero {
    padding-block: 54px;
  }
  .scene {
    width: 53%;
    right: -4%;
  }
  .stats a {
    gap: 14px;
  }
  .stats svg {
    width: 31px;
  }
  .grid {
    grid-template-columns: repeat(2, minmax(0, 1fr));
  }
  .actions {
    gap: 20px;
  }
  .intro p {
    width: 49%;
    font-size: 15px;
  }
  h1 {
    font-size: 7.5vw;
  }
  .eyebrow {
    font-size: 11px;
  }
  .bar {
    height: 78px;
  }
  .button {
    padding: 13px 17px;
    gap: 10px;
  }
  .toplinks span {
    display: none;
  }
  .stats {
    padding: 22px 0;
  }
  .stats b {
    font-size: 37px;
  }
  .stats a {
    font-size: 14px;
  }
}
@media (max-width: 800px), (max-height: 600px) {
  body {
    padding: 0;
  }
  .rail {
    display: contents;
  }
  .rail > a {
    display: none;
  }
  #sections {
    display: none;
    position: fixed;
    inset: 0 0 auto;
    max-height: 100dvh;
    overflow: auto;
    z-index: 5;
    background: var(--deep);
    padding: 70px 5% 20px;
    border-bottom: 1px solid var(--line);
    box-shadow: 0 30px 50px #0005;
  }
  #sections.expanded {
    display: block;
  }
  #sections a {
    writing-mode: horizontal-tb;
    transform: none;
    display: block;
    padding: 8px 20px;
    text-align: left;
    font-size: 17px;
  }
  #sections a[aria-current]:after {
    top: 0;
  }
  #menu-button {
    display: grid;
    place-items: center;
    z-index: 6;
    background: var(--deep);
    border: 1px solid var(--line);
    border-radius: 50%;
    width: 40px;
    height: 40px;
    position: fixed;
    top: 16px;
    right: 5%;
    color: var(--gold);
  }
  .bar {
    height: 72px;
    padding-right: 50px;
  }
  .brand {
    font-size: 22px;
    gap: 9px;
  }
  .brand svg {
    width: 28px;
  }
  .github {
    font-size: 13px;
    gap: 6px;
    padding: 8px 13px;
  }
  .stats a {
    gap: 10px;
  }
  .intro p {
    width: 50%;
  }
  .hero {
    padding: 44px 0;
  }
  .chapter > .row {
    align-items: flex-start;
    flex-direction: column;
    gap: 0;
    margin-bottom: 20px;
  }
  .search {
    width: 100%;
  }
  #weeks {
    grid-template-columns: repeat(9, 1fr);
  }
  summary {
    grid-template-columns: 78px 1fr 24px;
    gap: 12px;
  }
  summary small {
    display: none;
  }
  .info {
    margin-left: 90px;
  }
  .bio {
    align-items: start;
    flex-direction: column;
    gap: 22px;
  }
  .bio img {
    width: 126px;
    height: 126px;
  }
  .stats svg {
    width: 28px;
  }
}
@media (max-width: 700px) {
  .scene {
    position: relative;
    top: auto;
    right: auto;
    transform: none;
    width: 100%;
    margin: 18px 0 -8px;
    display: block;
  }
  .hero {
    padding: 44px 0 26px;
  }
  .intro p {
    width: 100%;
    font-size: 16px;
    max-width: 460px;
  }
  h1 {
    font-size: clamp(49px, 14.65vw, 94px);
    margin: 20px 0;
  }
  .actions {
    margin-top: 24px;
    gap: 18px;
  }
  .button,
  .text-link {
    font-size: 14px;
    gap: 8px;
  }
  .stats {
    grid-template-columns: 1fr 1fr;
    padding: 0 12px;
  }
  .stats a {
    gap: 17px;
    padding: 18px 0;
    justify-content: start;
  }
  .stats a + a {
    border: 0;
  }
  .stats a:nth-child(even) {
    padding-left: 18px;
  }
  .stats b {
    font-size: 31px;
  }
  .stats svg {
    width: 26px;
  }
  .grid {
    grid-template-columns: 1fr;
  }
  .info {
    margin-left: 0;
  }
  summary {
    grid-template-columns: 1fr 30px;
    gap: 8px;
    padding: 22px 0;
  }
  summary span {
    grid-column: 1/-1;
  }
  .chapter {
    padding-block: 46px;
  }
  .eyebrow {
    letter-spacing: 0.12em;
    gap: 10px;
  }
  .eyebrow:before {
    width: 25px;
  }
  footer {
    font-size: 12px;
  }
  #filters button {
    padding: 6px 11px;
  }
  dialog {
    padding: 22px;
  }
  h2 {
    font-size: 38px;
  }
  .bio .actions {
    gap: 14px;
  }
  .github svg:last-child {
    display: none;
  }
  .brand {
    font-size: 20px;
  }
  .bar {
    gap: 4px;
  }
  .toplinks {
    gap: 0;
  }
}
@media (max-width: 390px) {
  .actions {
    gap: 13px;
  }
  .button,
  .text-link {
    font-size: 13px;
  }
  .button {
    padding: 12px;
  }
  .stats a:nth-child(even) {
    padding-left: 5px;
  }
  .github {
    font-size: 0;
    gap: 0;
    padding: 9px;
  }
  .github svg {
    width: 18px;
    height: 18px;
  }
  .stats a {
    font-size: 12px;
    gap: 8px;
  }
  .intro p {
    font-size: 15px;
  }
  .brand {
    font-size: 19px;
  }
  #weeks {
    grid-template-columns: repeat(6, 1fr);
  }
}
@media (prefers-reduced-motion: no-preference) {
  html {
    scroll-behavior: smooth;
  }
}
</style>



  </head>
  <body>
<template id="archive-page">
    <svg hidden aria-hidden="true">
      <symbol id="github" viewBox="0 0 24 24">
        <path
          fill="currentColor"
          stroke="none"
          d="M12 .7a11.5 11.5 0 0 0-3.63 22.41c.58.1.79-.25.79-.55v-2.12c-3.2.7-3.88-1.36-3.88-1.36-.52-1.33-1.28-1.68-1.28-1.68-1.05-.72.08-.7.08-.7 1.16.08 1.77 1.19 1.77 1.19 1.03 1.77 2.71 1.26 3.37.96.1-.75.4-1.26.73-1.55-2.56-.29-5.25-1.28-5.25-5.69 0-1.26.45-2.29 1.18-3.09-.12-.29-.51-1.46.11-3.05 0 0 .96-.31 3.16 1.18a11 11 0 0 1 5.75 0c2.2-1.49 3.16-1.18 3.16-1.18.63 1.59.24 2.76.12 3.05.73.8 1.18 1.83 1.18 3.09 0 4.42-2.7 5.39-5.27 5.68.42.36.79 1.06.79 2.14v3.13c0 .31.21.66.8.55A11.5 11.5 0 0 0 12 .7"
        />
      </symbol>
      <symbol id="graduation-cap" viewBox="0 0 24 24">
        <path
          d="M21.42 10.922a1 1 0 0 0-.019-1.838L12.83 5.18a2 2 0 0 0-1.66 0L2.6 9.08a1 1 0 0 0 0 1.832l8.57 3.908a2 2 0 0 0 1.66 0z"
        />
        <path d="M22 10v6" />
        <path d="M6 12.5V16a6 3 0 0 0 12 0v-3.5" />
      </symbol>
      <symbol id="notebook-pen" viewBox="0 0 24 24">
        <path
          d="M13.4 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-7.4"
        />
        <path d="M2 6h4" />
        <path d="M2 10h4" />
        <path d="M2 14h4" />
        <path d="M2 18h4" />
        <path
          d="M21.378 5.626a1 1 0 1 0-3.004-3.004l-5.01 5.012a2 2 0 0 0-.506.854l-.837 2.87a.5.5 0 0 0 .62.62l2.87-.837a2 2 0 0 0 .854-.506z"
        />
      </symbol>
      <symbol id="clipboard-check" viewBox="0 0 24 24">
        <rect width="8" height="4" x="8" y="2" rx="1" ry="1" />
        <path
          d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"
        />
        <path d="m9 14 2 2 4-4" />
      </symbol>
      <symbol id="folder-open" viewBox="0 0 24 24">
        <path
          d="m6 14 1.5-2.9A2 2 0 0 1 9.24 10H20a2 2 0 0 1 1.94 2.5l-1.54 6a2 2 0 0 1-1.95 1.5H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h3.9a2 2 0 0 1 1.69.9l.81 1.2a2 2 0 0 0 1.67.9H18a2 2 0 0 1 2 2v2"
        />
      </symbol>
      <symbol id="briefcase-business" viewBox="0 0 24 24">
        <path d="M12 12h.01" />
        <path d="M16 6V4a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2" />
        <path d="M22 13a18.15 18.15 0 0 1-20 0" />
        <rect width="20" height="14" x="2" y="6" rx="2" />
      </symbol>
      <symbol id="arrow-down" viewBox="0 0 24 24">
        <path d="M12 5v14" />
        <path d="m19 12-7 7-7-7" />
      </symbol>
      <symbol id="arrow-up-right" viewBox="0 0 24 24">
        <path d="M7 7h10v10" />
        <path d="M7 17 17 7" />
      </symbol>
      <symbol id="search" viewBox="0 0 24 24">
        <path d="m21 21-4.34-4.34" />
        <circle cx="11" cy="11" r="8" />
      </symbol>
      <symbol id="plus" viewBox="0 0 24 24">
        <path d="M5 12h14" />
        <path d="M12 5v14" />
      </symbol>
      <symbol id="arrow-up" viewBox="0 0 24 24">
        <path d="m5 12 7-7 7 7" />
        <path d="M12 19V5" />
      </symbol>
      <symbol id="menu" viewBox="0 0 24 24">
        <path d="M4 5h16" />
        <path d="M4 12h16" />
        <path d="M4 19h16" />
      </symbol>
      <symbol id="x" viewBox="0 0 24 24">
        <path d="M18 6 6 18" />
        <path d="m6 6 12 12" />
      </symbol>
    </svg>
    <aside class="rail">
      <a href="#overview" class="seal" aria-label="Geahid Agao home">GA</a>
      <nav id="sections" aria-label="Compilation sections">
        <a href="#overview" aria-current="location">Overview</a
        ><a href="#activities">Activities</a><a href="#quizzes">Quizzes</a
        ><a href="#projects">Projects</a
        ><a href="?portfolio=intro">Portfolio</a
        ><a href="#case-studies">Case studies</a>
      </nav>
      <a href="#overview" class="up" aria-label="Back to top"
        ><svg aria-hidden="true"><use href="#arrow-up" /></svg
      ></a>
    </aside>
    <main>
      <section id="overview">
        <header class="wrap bar">
          <a href="#portfolio" class="brand"
            ><svg aria-hidden="true"><use href="#graduation-cap" /></svg> Geahid
            S. Agao</a
          >
          <div class="toplinks">
            <span>BSIT 2B <i></i> A.Y. 2026–2027</span
            ><a
              class="github"
              href="https://github.com/geahid"
              target="_blank"
              rel="noopener"
              ><svg aria-hidden="true"><use href="#github" /></svg> GitHub
              <svg aria-hidden="true"><use href="#arrow-up-right" /></svg
            ></a>
            <button
              type="button"
              id="menu-button"
              aria-controls="sections"
              aria-expanded="false"
              aria-label="Toggle sections"
            >
              <svg aria-hidden="true"><use href="#menu" /></svg>
            </button>
          </div>
        </header>
        <div class="wrap hero">
          <div class="intro">
            <div class="eyebrow">Web Systems Technologies</div>
            <h1>Academic<br /><em>Compilation</em></h1>
            <p>
              My weekly activities, quizzes, projects, and case studies as an
              Information Technology student at Cotabato State University.
            </p>
            <div class="actions">
              <a href="#activities" class="button"
                >Explore activities
                <svg aria-hidden="true"><use href="#arrow-down" /></svg></a
              ><a href="?portfolio=intro" class="text-link"
                >My portfolio
                <svg aria-hidden="true"><use href="#arrow-up-right" /></svg
              ></a>
            </div>
          </div>
          <div class="scene">
            <img
              src="data:image/webp;base64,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"
              width="1451"
              height="1084"
              alt="Golden engraving of a palm-lined university and clock tower at sunset"
              fetchpriority="high"
            />
            <i></i><i></i><i></i><i></i><i></i>
          </div>
        </div>
        <div class="wrap stats">
          <a href="#activities"
            ><svg aria-hidden="true"><use href="#notebook-pen" /></svg>
            <span><b id="activity-count"></b>Activities</span></a
          >
          <a href="#quizzes"
            ><svg aria-hidden="true"><use href="#clipboard-check" /></svg>
            <span><b id="quiz-count"></b>Quizzes</span></a
          >
          <a href="#projects"
            ><svg aria-hidden="true"><use href="#folder-open" /></svg>
            <span><b id="project-count"></b>Projects</span></a
          >
          <a href="#case-studies"
            ><svg aria-hidden="true"><use href="#briefcase-business" /></svg>
            <span><b id="case-count"></b>Case studies</span></a
          >
        </div>
      </section>
      <section class="wrap chapter" id="activities">
        <div class="eyebrow">01 / Coursework</div>
        <div class="row">
          <h2>Weekly activities</h2>
          <label class="search"
            ><svg aria-hidden="true"><use href="#search" /></svg
            ><input
              type="search"
              id="week-search"
              placeholder="Search activities"
              aria-label="Search activities"
          /></label>
        </div>
        <div id="weeks" aria-label="Jump to a week"></div>
        <div id="labs"></div>
      </section>
      <section class="wrap chapter" id="quizzes">
        <div class="eyebrow">02 / Self-assessment</div>
        <h2>Practice quizzes</h2>
        <p>
          Review the course topics with short, interactive quizzes. Your
          practice results stay in this browser and are not official grades.
        </p>
        <div id="quiz-list" class="grid"></div>
      </section>
      <section class="wrap chapter" id="projects">
        <div class="eyebrow">03 / Work archive</div>
        <div class="row">
          <h2>Projects</h2>
          <label class="search"
            ><svg aria-hidden="true"><use href="#search" /></svg
            ><input
              type="search"
              id="project-search"
              placeholder="Search all repositories"
              aria-label="Search all repositories"
          /></label>
        </div>
        <div id="filters" role="group" aria-label="Project groups"></div>
        <p id="results" role="status"></p>
        <div id="cards" class="grid"></div>
        <button class="button" id="more" hidden>
          Show more <svg aria-hidden="true"><use href="#arrow-down" /></svg>
        </button>
      </section>
      <section class="wrap chapter" id="portfolio">
        <div class="eyebrow">04 / Portfolio</div>
        <div class="bio">
          <img
            loading="lazy"
            width="180"
            height="180"
            src="data:image/jpeg;base64,/9j/4AAQSkZJRgABAQAAAQABAAD/7QCEUGhvdG9zaG9wIDMuMAA4QklNBAQAAAAAAGgcAigAYkZCTUQwYTAwMGFhZTAxMDAwMGMzMDQwMDAwZGQwNzAwMDBiZDA4MDAwMDZjMDkwMDAwMjkwYjAwMDAxNzEwMDAwMGE0MTAwMDAwYWUxMTAwMDA1ZTEyMDAwMDFmMTkwMDAwAP/bAIQABQYGCwgLCwsLCw0LCwsNDg4NDQ4ODw0ODg4NDxAQEBEREBAQEA8TEhMPEBETFBQTERMWFhYTFhUVFhkWGRYWEgEFBQUKBwoICQkICwgKCAsKCgkJCgoMCQoJCgkMDQsKCwsKCw0MCwsICwsMDAwNDQwMDQoLCg0MDQ0MExQTExOc/8IAEQgAyADIAwEiAAIRAQMRAf/EAHkAAAEFAQEAAAAAAAAAAAAAAAMAAQIFBgQHEAACAgEDAwMDAwMFAAAAAAAAAQIDEQQQEhMhMSAwQRQiYQUVUTJAcSMzgaHwEQACAQIEBQMDBAIBBQAAAAAAAREhMRBBUWEgcYGRoQKx8DDB0RIy4fEiQAMEQlBScv/aAAwDAQACAAMAAAABZOhTTOztFJJJndIckmUWlUprOOFBJvQoZCxZ7qNDcJyRlBngMkIoAjhSbU5fUMnTojRTplFOyUXdJRT16VbiHHODGCSTECVkhXNKVl6E9BfjLCE4xcQTBTNqMvqGRGIxFBiJmEiskNTSQ8Xt8C7Z5dVsxKawvrYR8/16K3ILyWp3WHkIu7882LxtIEhAgRGEzR0+Z0zLqYzEYamkhsRJxqbJD852+MgYXY0RdNjp8d3xJqu/z2unz67IdZ0PG7PLb3o5owJGE+cZRs0dNmdMys2LxEj1R8gA69lXjkk3sEfJdinsc1ssty2R+e+7xnyGle9mLzOv9IiQHm9lssyw+PQUN+YIoyiyAIwmaGmzOmZ7minUOvOF6P5yWEUk8Ve0dk0vY6Sz4xFqJ1/Bx3XXPn6SNaXOU5Zcekz9Vpp8pH6AkGEZRswRFEmHpszpmWQzvX1vOxze0oUsumcwF0882f03too8/ZzdHD081oq/u5pw4xPYHrrW76AE5gDMNIAjCi4BFEmFpszpkvNydkGI+pwGiZY2OizxwPOE0to/Pd8dlXcXfxi7w19lUm4+fl763prrvRYckhbLuwjJeiAxVg0r8UojkLS5vSJUubICJeUd/wAU4Kt1NhGWQrd93pqDRdPVEmdpNpjgWFdzd1aXn57Kn9L6K/n899PoWjjpqBoWgwWaYlzSWQyE0ua0o542kta1ycImgQBXFNKfby3EZrq7LUJq7PXwUsuC07SDtbThLFtAPm4VHM0OjzRodtnT9RIWpOMrPZ6bMafnN57TEGWB5MOM++VXFlbTpOhPYzHewn1W1Jdjlm+i85UqnorAlEaS4kqzj6WMJrLh6pwn28R2VzpsvqOc/mlf0iOKMoTaRB+sUwTYTptOlpZrr76KUND1ZMrN6V34K7EbqxG76k2GrttiSi4YwOcJrLh65RmQUErXX4Td85vM+T1dGh5ML15MqyFsuc+A6dslPHx2SkPDm2S6OfJ9GkSaurtEoT4Oky4+zPcetTqVxSpnlkdYpN516Kkbm//aAAgBAQABBQL3c/29upjWT1DmRsaFq5RPrELWEZ8vS/d1Wp4DeyY96bXEjLP9hfb04t59HExvpZ/2H6g+5gUCNRDTci3Td7K+O1cuLi8r2cen9Q/rhDJGshQKnBXDJ0+18MjW2leY+9rXysSE5Ir1GCNwrUSuTVsS2nbTRxH3dQ8RsgeBWo7SIE7GcpkdRJEnlQhyljHsYMb421I+5GnJKkVRTpe10HBqTOWR9oaSv2L7OlCepskdaZ15n1FgtTYaTWc5XV8lKOHUxs7EHiMopn0EB0RganxTy5evWRdlXp0H+8atdoyHMwSsmUSchW4LbsHTd4opevXz4w0+qNVo+qPfJppcZ1Wc1q/6EybaI5Y26xalDsHJzdClWP163U9WXPBVqsLUPMt6/Ohka1/bFmDiSyxRwSkaWjHtQjWU00yP1Cvg94+dM+Ls1HWH2FMyMlI0cYyk/ZlFoim402FkVqK2sboqng44bMHEnnZshq5xIa1NfXQIXxn6mPupR4FFprsOWy7EPHHlF7Nj7j24s5tHHkKtik0Q1MhPO8pwtF2dxUy2huEdLYz6G0cJQdFMuFCwX1cCRJ7TZptL1VLTQjDxsjPVI9yqfHea4P5p4lklmjUcF9afUi1cWRvrQrqy9clJHEslginJ1w6UOOVqNIm5RcWVycWu5greUzURZkk2cmcmcmc2RsyKRyIXsulKuTukxLJpaOBz5SrRYjVw7kELttDyx5mXWZHvjJ0mVaSR0IxK5UtOnvdWpLjEiL7I19lVcjU2drZf6YpmZYiQlll8xnRYqhQiNingepYpOW1RxyThxdVfIslzlJlnm9lstkyMuRjtX5Y9uqdRnJjzsoEJcROtkVgjI4cixcI1llgvudr+6fkTPvIrtHC2s4mNkOGNkdORkhPB1URuyVswWUqRfTKBpyT7tnci2ISEIl52i+9DzHUpCMk4ciScTImV6nB9SVyyeR6fBOuUN0YRxjhtopeVcsS2Ro5dtXsns6XI/b7Gftdx+2Wi/T8EKq6yzUxUoW8l5LNHCRXpeJVhGS2uDL6kiiR//9oACAEDAAE/AfVyEzOfeT9hkKsnSSJRLIYI+jPoVGYcs/PgUEvLwdP/AJJ1ku5H05MmSh5hj89xr8Fja8Df5wMccehRyNY2Szgr7SX+drB4Y5dxvPowWeNl8FcOU0Itl2Jzx29WBPPZjWBfBQ8S/wAjRqH/AAWdjJyOe7MfI4Z+Tp/naqfKPfyi7t3Y3yY1syD2usTk/wD3gb2jkRl/Dwxpy8vP/e2BrG0fO0vJ2OX4Ob2RIR/BLZbNkTicPyPsKYmSjkccD3RJd3/kR87SkOf4FNnUf8kfCOK/gY4p/Aj/2gAIAQIAAT8B9XEx7aXofsIlPB1MiZCeSXsc8PBl/wAGRSF9o/TgwYLPImR7iR8mc+hvAnnZku6YkJHg4i7ejJDzsxy+17REs+rI+3dCedpiKyJgwcN0Z7HPHwdT8GRrDId+yP6URlsixfO0I9kY2eBiwcseFge0X22l42Xg7nH8nFDGJ7x2eyRI5nMXccBxIz4kZZFuyPhD3jEUPycEdNfwSWGzm/GRCk18k/J//9oACAEBAQY/Av8Awmrx1WFv9OFf2/2J7fRj/Q9K24UUssZJ+uuXG8eX1+ixrwt4c/rcxcNC5XBL66xqsKjLYv1dPoer1aEv1P2P3Puz9/q7n7/V3P3+rufo9VdPVaeJlcKLDaPoP9Km3F6Ovth6eeNyjK5Y0yKcf/04IZ+v0fuzWv8APCnph1XBVT5KUwgjL6EL9vp84/q/9q8LQlq+C+P6nd2+l/ki3k9OkU4Efq0FSEuL/KKWX036svThGd1z4njfggqq7VMyj4oZGTxXqWd+fDOn0KOCacrYXZWq88EeojFepVrY/Z6ux+3yiqaeEGz4fURExnnwRn6azqlhs8Ywf6lJ/j6V6VwVxpwr05sjUcf4vx/BDusJV8eWH6srfTammRfCf+52NlgxerL1e64emDlx6PS6v5dlFHpVFx/5ersRBRkvIsaH6s3RYQ8I6rG2FMElZe7u+O/FsRksVwZm2M7/AEqYVKE4engsaYUwj05Xer4KqPpUoyqpg8bYMtg+G303+kquGjrNsGP6P7W+hT0+rsW+xV+hc/UV/wCb/iXUr/1Ho6D/AEv9S1gnCn+LP8qlEsK+lFOwz//aAAgBAQEBPyH6UYMSPBjweLHguB/QpHRX3L84WmRWJgcVjcKMw50EZv3FJKwfAYsI+j5H+MySuuEAyZJJnFM0IWVYeLwXHGEE9mtzD3l1bu8UsDwpwi/qr1HgxjFhBA1hGEYcvM+7/gbFIa8CQlp9hcoUEvFTS0Y2NQmTEqTPBjwRHCjgelovu8BJZDG4M2NabImqt/JCTQiYiiavfBjGIggjGOBDYcqAfCSNxJ9MCGtULPYh1irKJECoVjVODGMRBBBBBGEHVEEjbMTgTq0JBoUFoGDURNPU3pfgUEKywYxiuQRiQRgglCrVvsPNDkwFjdExTZvkKiOQnfqKkQ8BfeT7jwYxivhRGY0WrsvI1fI02i5JHy77n9oP7AIP7wbJJ6xKxquQ5UXTI+VElAU7id0iks3Hgpqk1ZfKSzE6lENykl6SyjFjGK46CXczlGbSc24vI9wgqGnvRAU2NpVVCOFPtS+5YSKQUiFyrkhalVCiR4MYzMbGsjouy0wXOHtPx9wjTadGsXRBHOrzQqRTMJkMtjnCdhTovdWG14B9xASrbhGTKpmaP7lVSBjGPDpgbs3+BTDym7Pcz4HhSrsexF8ik8JyGkUoLmBQ7RH5Y0WvNjHgxjGMaGrj8FDp6vyQ1Z0utny4PILcbSOivYmtfITcuubElIhocx0Rjo2lCZ3f3jAxjGMYxlgLIoE+olOjHjL+LnYYzTo1R43oclBdUlcmKNRvkIs8KhHo1G9fuPEyTQ0f46mx4fksTOjoxoYxjGadVNZOjEkm8xZOBrp5EEVFyh9jF5J6DSjQ4K3u5fxgZCO2KFgrkOPAru5HAo6keck3NTC7DVlPJp+zk2K3YhZzAlU1ZjGJczJ5oqNFh5S5lHkIQbKDRTcsfeL3gfzj9ykhaqBhNisbMkU2NtijBSzMsZFpCSTerf4J8SCzNqNSfMko5iZJVQ2zZJ6tewlz6EiH+BjGSuTLkNx0E81qlSVMDNIclnuT25WKNZnYpCU3qi0JLkNWFVSeeJTQhISq26Clm498xGnY+y7/AMvA1IjIJgUmwufuuqoyFSUTlpsMc0of28YGElsctpsNmJO5uC1DeEgtMGbLRiiamajqUr8B9qkVFq09i1HIjRRnaKBUO3FCgfw0H9msVJbOnXIbHhlr7H+MCRLuFp2XYQllSMLvGr3bqxprinsQmjtY+x9iVMnGO+fcQmqIWVOaXGgl5mI3ZQGlb7CJHq6sQbZE2LSSSW68H8CcDckSwq6DTDsKXkUruv4GTOy0+dVm806YUw1GKCshOIMcoaYkh1FKa5EyXYQqDDAzS7wV0HNpbC7keQjUegnaS40CKERE/bAzjmL7jrYlERgTGYJNmsJZSpRe1DJFcomVaDShJQ5qWUZ2Ezcbo/YnbYrTlhoyFLRSmnV5jM1X5QxstTNSyJNskrIothXRIdecygobFImqY7k1RomEVhVNhsVqVKVcSt1A1zGeRO7yRI7criC/8hp251OvnLdCtNRAt5U7CRzH74xJzI6amkdkNAgvm1GEMRhGGDVGQpHCQ6p5CpKZyyGDmW+XczEKmUshahtKPRKHyM0GyNfsQPf3rgxrcyWBkJrhQ3kfesFYLn/QTbd7X3CV4dGfck8Qkb+4tIWIkU6i0JmSridfQW7CXoW/IyQ5JCFxfRCWae5fkQ2mtex//9oADAMBAQIBAwEAABBqWTiqOtPU1/OOHMWq8fHT97oevTsNr8Kc1V/DMFU2jC2HZdKwDmNsLNS0zasIkjsqeT2oMUgX9x50Nxn1flybw/gL0Gkr0bRwKyafjkG0lL6DB/a8yP6mGKojyXvGeKjwl/6/Bi/v3yIEMFFBzRB2ye9nS6MAKJDJLPGMBOAL/9oACAEDAQE/EOFjCXmL6Q3PBMh4zwWD63TDoTO7NOo+BOED3ZUFqWb8ipVDtWCu/IxCdE3BRhi5j4hBcNqbE1voZNSEkUeB+rkQtG76FCsURMVMTViV+SEqlBITn8CseQrkROb4J5C/dg8PmRtO76FNOxOyFpAnB4uBU0GTGtC6VFKkSqdk75dzrCEolL3EoXckiS3EmNLizVyc1UYtpD0itkrRGtB/ID+w/siQZ1h4JaYQPRW9g3Ul7ib43EY4aiM04lF2+rBdzJjwsYZmuGCsJLCrnXBZQsGw1R9i7CoXF8YSvetcBLE7RzKnXB0wtR3t7n3YJIaRJposB8yQ0s1SIHMJFFjlGWn/2gAIAQIBAT8Q4USJoagfDPBBwLGMcN2CbWDIOxwPB8LtGVxstIcdh0Xgk0ofGMOfC4lE4yod0rVJspG5RRwjWWnBnaid3HksJr5iQ4I5jrBYyD4XGs0O0XzxeK1CgiJjFoxyWZXLIERvzxQyBAnmIanKMAeBLgKHAUw2RA6qUyHACIrbgm4RXKMqcGSEpglOAcg9hDnwIMhm4RwCw2eIsDQ0Wa4Z4DgCyKGQOOKYD//aAAgBAQEBPxB4wPBvBrEyCVaFoafJpj4Q2PFaLHwJhAhiQ0MmJQdLmy9ya8BDuD9Qiciu7qvuOiMb5qNOmWoV50nqOuBjEwZ8GEPBomMJIL3ru0fHQazZy6myRw3Z6k1YoGubWie+W+RgY8LKZxgeDGIEFXe01e3a7HVjYlmrHhMUESmGNFYWQpt+xyX8YlxMxHAMYIwMfoOpwewkpYZkHFh+Yx5RPnA5DgZ/kJ0/yjQwSCyos8C1jNCGsRIaIPmlJPqdigQIFEiFlJfIbO7zgakGv7f0PdI5K7Hok8KWvAoIwQQUITlSlVUVfcWQlhSDkqQ8xQbqCK3ZkQgpc7jpLlO4rM0VSs1HiWQ+BLXoPAZeIgYpei3K7FQ0Sl0KtEjsHzXTyHRNSh8Z0EtQu/EpVASuokZ1keSr8C1IhCSWiQ0KLxYNtGS0HjFgH4KnubgrJJ1HIQqeAvKW2MwTt4KpDnqWo9inX4gdoK0oK3yodSDOTyc264GJjWCBLC46i0jqynYrsT7MmEoEkwvkfuL5X7ko8p4ZJwKjoZhtpsIAS041TWQ+YNKjUaESITUJwOwiqXYlEu6DNLNOzZa1rY/EkzzhV+SO6QRUsu/Cz6jI4HYIq23CSlvRIZsJVMDaLrZXGmnDpwNoUTY6dO7+CKiVGqgaZsK5aNWZSIo1kXzZ5lV6EQMkZHNR1WSKkuZIxGHOHnG0iDWFMConMmLDadL7kJGwlmL4a6zuL4cwlCQ007pq+DGtKIWynvcbf3tPsYqlSagVM0R92vYoBTjCqmO6ESxlzse4IcstI1MrknaJHMVuL1CWlqQHk2u7j4RZrmLRmyfU/p2cyDcl/WFql/QeWEDRz3Qkfd5rq/k1iR2c+6K0aCsgtUfKykUivktFRB0VCKt25vglzFwtYF4Kp5ISVnajxUnJOSUX0/eLcoETg8coInSDuFKi3HzpWqDYUTpbyMgF3V0FBATQiw3Blvw+xrhUXAnCte/kMupDucvChbZiQ0SixusaIva4IDkNDyaGJnlkjTJPsRqKPyBe5Khq4vXvGbKTdWVuwlYF0P3+w2sog+Nm5WqneGFHc+KT+2EouJGyjRwdxipTE0OGWNrYS11UJbC9V+e9VfF6S7SKs5qRSPTjfr6vA1ML0wwqJQ29xKqJnD8rFM5lewb/ABZgJCflkaRdZ7MGUXZCnuD47jA5RKeJZ6i33noNUpVzYf8AAsMoEnrKmUaOnIc1nNHuSCmvZM7BpbyTsknFQ5U51RSmfiUV/wC6PimA6xGpXMgUqZKkX2mNuzG537WLwmquqEPkyOjY+ieoZG2smgzP7+Tk8xsL6vr6hSHr7CcrxDmDFLrgPq/AhF6M9B5y8i2oSCKr0KvMPL5dWdhpUk+QxNCupNExW6jS61oKbpyatlcCwZ5n2XIh2dLuWZn1Bo69K6l+UYPcq3y2aY8i594oVzJqgaDpiKzpz+RTKI3U50XdYYFUTKMmr7oGE/GMcMqD1hqo9SZ7I1rkxyGhS+opD5iO2a7D/wBVW2a/YSypeiXsG0MYWR6E73QKvSex+SSdEnO7EsxCehCrodEkhbNAmObwEKe69zrbsJOcl1i9wwz28B7xv9CPK4FPxxQa8sEy/BkC7jHzTDyOoXOn5nCGGadnZMCCcLJnNcOafJ7giASNtD7FYNMz6kNzwQsaXUc6CJ2zzKPL+C5dykVYbKTsJENlyTcjGR1R62MG1ZUWi5o7EBbcxFMoQqsKq1L3qKCNdKDdE3Qe5vcVq1HK10IaDUWQ1qhDKC7aoyqvsV/SIXFIoFqLqTaFGQIpsw3PPIDRFLO9jgrHDCl65/IhyV0rkPEJQHpDI0JJwauQFxQmRVWu3bSKsvREZwKGvdWz1THF0TLVX1KXmDJVPDFsXuwf/BaiaQ6a7iezr/kU5MwhhqSttDdVPaSSuoq5wTujXuBmPMD1zK9Q2Mq1uCCzdHcikjSMZNDfIbVE1dMTNFGKuSCElIyAmTI5YyHA5yFRvdfgqMyFq75lTU/Jz6ET9iSw5sfYP3dIfyJ2jadXk/MJCBNd07+BqVvfqghenvhoUpknCVoJCo6iUp0Zj+oXQqcqCmjYsogTy0a2JyQmmRablDUutmsHSyFcMpT5ojhNXW7ttC6Guyr2DUlD5UiynsEJaoCuQJVV5lFPqW9z5o0HM618NyRCvsQjHexOomhIK0Z9GxfCRej/ALHz0OYsH864+JL2PkTdi9YOSn2CfsrQpuLwZEhE07pw0+lipF2dfz2g5bW7sIi6CPsIaye0IrLDWJ91DGSeGZ9iaBZsihox/9k="
            alt="Geahid S. Agao"
          />
          <div>
            <h2>Geahid S. Agao</h2>
            <p>
              I describe myself as an editor, and I study IT. I do photography,
              photo editing, video editing, videography and layout. I also build
              small, self-contained web apps.
            </p>
            <p class="stack">Code · Image · Motion · Network</p>
            <div class="actions">
              <a class="button" href="https://github.com/geahid"
                ><svg aria-hidden="true"><use href="#github" /></svg> GitHub</a
              ><a class="text-link" href="?portfolio=intro"
                >Developer portfolio
                <svg aria-hidden="true"><use href="#arrow-up-right" /></svg
              ></a>
            </div>
          </div>
        </div>
      </section>
      <section class="wrap chapter" id="case-studies">
        <div class="eyebrow">05 / Applied development</div>
        <h2>Case studies</h2>
        <p>
          Five PHP and MySQL systems. Try each browser demo with temporary
          sample data. The separate TechXP links require the original apps to be installed on the server.
        </p>
        <div id="cases"></div>
      </section>
      <footer class="wrap row">
        <span>© 2026 Geahid S. Agao</span
        ><a href="#overview"
          >Back to top <svg aria-hidden="true"><use href="#arrow-up" /></svg
        ></a>
      </footer>
    </main>
    <dialog id="quiz" aria-labelledby="quiz-title">
      <div class="row">
        <div class="eyebrow">Practice quiz</div>
        <button aria-label="Close quiz" id="close">
          <svg aria-hidden="true"><use href="#x" /></svg>
        </button>
      </div>
      <h2 id="quiz-title"></h2>
      <div id="question"></div>
    </dialog>
    <noscript
      >Enable JavaScript to browse the coursework or
      <a href="https://github.com/geahid">visit Geahid on GitHub</a>.</noscript
    >
  </template>
<noscript>Enable JavaScript to open the interactive compilation.</noscript>
<template id="portfolio-page"><style>@font-face {
  font-family: Anton;
  src: url(data:font/woff2;base64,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);
  font-display: swap;
}
@font-face {
  font-family: "JetBrains Mono";
  src: url(data:font/woff2;base64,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);
  font-weight: 100 800;
  font-display: swap;
}
@font-face {
  font-family: Inter;
  src: url(data:font/woff2;base64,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);
  font-weight: 100 900;
  font-display: swap;
}
:root {
  --bg: #070707;
  --bg2: #141414;
  --ink: #f2eee6;
  --mut: #9b9ea2;
  --line: rgba(242, 238, 230, 0.16);
  --grid: rgba(242, 238, 230, 0.045);
  --rail: 96px;
  --d: "Anton", "Oswald", "Bebas Neue", Impact, sans-serif;
  --m: "JetBrains Mono", ui-monospace, Consolas, monospace;
  --b: "Inter", system-ui, sans-serif;
}
[data-theme="light"] {
  --bg: #efebe3;
  --bg2: #e0dbd0;
  --ink: #0b0b0b;
  --mut: #585a5d;
  --line: rgba(11, 11, 11, 0.2);
  --grid: rgba(11, 11, 11, 0.06);
}
* {
  box-sizing: border-box;
  margin: 0;
}
html {
  scroll-behavior: smooth;
}
body {
  background: var(--bg);
  color: var(--ink);
  font: 400 1rem/1.65 var(--b);
  min-height: 100vh;
  background-image:
    linear-gradient(var(--grid) 1px, transparent 1px),
    linear-gradient(90deg, var(--grid) 1px, transparent 1px);
  background-size: 64px 64px;
  background-attachment: fixed;
}
body.lock {
  overflow: hidden;
}
a {
  color: inherit;
}
:focus-visible {
  outline: 2px solid var(--ink);
  outline-offset: 3px;
}
.skip {
  position: absolute;
  left: 8px;
  top: -60px;
  background: var(--ink);
  color: var(--bg);
  padding: 8px 12px;
  font: 12px var(--m);
  z-index: 99;
}
.skip:focus {
  top: 8px;
}
.back {
  position: absolute;
  top: 26px;
  right: 64px;
  font: 12px var(--m);
  color: var(--mut);
  text-decoration: none;
  z-index: 2;
}
.back:hover {
  color: var(--ink);
}
.rail {
  position: fixed;
  inset: 0 auto 0 0;
  width: var(--rail);
  background: var(--bg);
  border-right: 1px solid var(--line);
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: space-between;
  padding: 24px 0;
  z-index: 50;
  overflow: auto;
  gap: 24px;
}
.brand {
  font: 1.3rem var(--d);
  letter-spacing: 0.06em;
  text-decoration: none;
}
.rail ul {
  list-style: none;
  padding: 0;
  display: grid;
  gap: 26px;
}
.rail li a {
  display: grid;
  justify-items: center;
  gap: 2px;
  font: 11px var(--m);
  color: var(--mut);
  text-decoration: none;
  padding: 4px 8px;
}
.rail li i {
  font: normal 1rem var(--m);
  color: var(--ink);
}
.rail li a:hover,
.rail li a[aria-current] {
  color: var(--ink);
}
.rail li a[aria-current] i {
  text-decoration: underline;
  text-underline-offset: 6px;
}
.inv {
  width: 28px;
  height: 28px;
  flex-shrink: 0;
  border-radius: 50%;
  border: 1px solid var(--ink);
  background: linear-gradient(90deg, var(--ink) 50%, transparent 50%);
  cursor: pointer;
  transition: transform 0.4s;
}
.inv[aria-pressed="true"] {
  transform: rotate(180deg);
}
.bar {
  display: none;
}
.side {
  position: fixed;
  right: 18px;
  top: 50%;
  writing-mode: vertical-rl;
  transform: translateY(-50%) rotate(180deg);
  font: 11px var(--m);
  letter-spacing: 0.24em;
  color: var(--mut);
}
main {
  margin-left: var(--rail);
  padding: 0 64px 0 clamp(24px, 5vw, 72px);
}
.hero {
  min-height: 100svh;
  display: grid;
  grid-template-columns: minmax(0, 1.4fr) minmax(0, 1fr);
  gap: 40px;
  align-items: center;
  padding: 60px 0;
}
.first {
  display: block;
  font: 13px var(--m);
  letter-spacing: 0.2em;
  color: var(--mut);
  margin-bottom: clamp(14px, 2vw, 34px);
}
.word {
  display: block;
  font-family: var(--d);
  font-weight: 400;
  font-size: clamp(7rem, 23vw, 22rem);
  line-height: 0.8;
  letter-spacing: -0.01em;
}
.st {
  font: clamp(1.6rem, 3.4vw, 3rem)/1.05 var(--d);
  text-transform: uppercase;
  margin: clamp(44px, 6vw, 96px) 0 16px;
}
.lead {
  max-width: 46ch;
  color: var(--mut);
}
.acts {
  display: flex;
  flex-wrap: wrap;
  gap: 12px;
  margin-top: 28px;
}
.btn {
  font: 13px var(--m);
  padding: 12px 20px;
  border: 1px solid var(--ink);
  text-decoration: none;
  transition:
    background 0.2s,
    color 0.2s;
}
.btn:hover,
.btn.p {
  background: var(--ink);
  color: var(--bg);
}
.btn.p:hover {
  background: transparent;
  color: var(--ink);
}
.mk {
  position: relative;
  justify-self: center;
  width: min(100%, 420px);
  container-type: inline-size;
  animation: drift 12s ease-in-out infinite;
}
.mk::before {
  content: "";
  position: absolute;
  left: 50%;
  bottom: 100%;
  height: 40vh;
  width: 1px;
  background: var(--line);
}
.ring {
  aspect-ratio: 1;
  border-radius: 50%;
  position: relative;
  display: grid;
  place-items: center;
}
.ring::before {
  content: "";
  position: absolute;
  inset: 0;
  border-radius: 50%;
  background: conic-gradient(
    #fafafa,
    #6c7074,
    #eeebe4,
    #26282a,
    #d2d5d8,
    #585b5e,
    #fafafa
  );
  mask: radial-gradient(
    farthest-side,
    #0000 calc(100% - 16px),
    #000 calc(100% - 15px)
  );
  animation: spin 30s linear infinite;
}
.ring::after {
  content: "";
  position: absolute;
  inset: 9%;
  border-radius: 50%;
  background: radial-gradient(
    circle at 30% 26%,
    #fff,
    #cdd0d4 30%,
    #74787d 65%,
    #1c1d1f
  );
  box-shadow: 0 30px 70px rgba(0, 0, 0, 0.55);
}
.ring b {
  position: relative;
  z-index: 1;
  font: 400 8rem/1 var(--d);
  font-size: 46cqw;
  color: #0c0c0c;
  text-shadow: 0 2px 0 rgba(255, 255, 255, 0.35);
}
.sec {
  padding: clamp(64px, 10vw, 120px) 0;
  border-top: 1px solid var(--line);
}
.h2 {
  font: 400 clamp(2.4rem, 6vw, 5rem)/1 var(--d);
  text-transform: uppercase;
  margin-bottom: 36px;
}
.ph {
  padding: clamp(72px, 10vw, 130px) 0 48px;
}
.h1 {
  font: 400 clamp(2.8rem, 8vw, 7.5rem)/1.02 var(--d);
  text-transform: uppercase;
  max-width: 14ch;
  margin-bottom: 24px;
}
.row {
  display: grid;
  grid-template-columns: 70px minmax(0, 1.1fr) 150px minmax(0, 1.6fr);
  gap: 24px;
  align-items: baseline;
  padding: 28px 0;
  border-top: 1px solid var(--line);
  transition:
    padding 0.3s,
    background 0.3s;
}
.row:hover {
  background: var(--bg2);
  padding-left: 16px;
}
.row h3 {
  font: 400 clamp(1.6rem, 3vw, 2.6rem)/1 var(--d);
  text-transform: uppercase;
}
.row span {
  font: 12px var(--m);
  color: var(--mut);
}
.row p {
  color: var(--mut);
}
.two {
  display: grid;
  grid-template-columns: repeat(2, minmax(0, 1fr));
  gap: 0 48px;
}
.two p {
  max-width: 60ch;
  color: var(--mut);
  margin-bottom: 1em;
}
.facts {
  display: grid;
  grid-template-columns: 150px 1fr;
  border-top: 1px solid var(--line);
}
.facts dt,
.facts dd {
  padding: 14px 0;
  border-bottom: 1px solid var(--line);
}
.facts dt {
  font: 12px var(--m);
  color: var(--mut);
}
.jr {
  display: grid;
  grid-template-columns: 130px 1fr;
  gap: 24px;
  padding: 18px 0;
  border-top: 1px solid var(--line);
}
.jr time {
  font: 12px var(--m);
  color: var(--mut);
}
.blk {
  padding: 32px 0;
  border-top: 1px solid var(--line);
}
.blk h3 {
  font: 400 clamp(2rem, 4vw, 3.2rem)/1 var(--d);
  text-transform: uppercase;
  margin-bottom: 10px;
}
.blk p {
  color: var(--mut);
  max-width: 44ch;
  margin-bottom: 16px;
}
.blk ul {
  list-style: none;
  padding: 0;
  max-width: 44ch;
}
.blk li {
  font: 13px var(--m);
  padding: 7px 0;
  border-bottom: 1px solid var(--line);
}
.mail {
  display: block;
  font: 400 clamp(1.8rem, 6.5vw, 5.5rem)/1.1 var(--d);
  text-decoration: none;
  overflow-wrap: anywhere;
  margin: 12px 0 28px;
  border-bottom: 2px solid var(--ink);
  padding-bottom: 8px;
}
.mail:hover {
  background: var(--ink);
  color: var(--bg);
}
footer {
  margin-left: var(--rail);
  padding: 32px 64px 32px clamp(24px, 5vw, 72px);
  border-top: 1px solid var(--line);
  display: flex;
  justify-content: space-between;
  gap: 16px;
  flex-wrap: wrap;
  font: 12px var(--m);
  color: var(--mut);
}
.in {
  animation: up 0.8s both cubic-bezier(0.2, 0.7, 0.2, 1);
  animation-delay: calc(var(--i) * 90ms);
}
@keyframes up {
  from {
    opacity: 0;
    transform: translateY(24px);
  }
}
@keyframes spin {
  to {
    transform: rotate(360deg);
  }
}
@keyframes drift {
  50% {
    transform: translateY(-14px);
  }
}
@media (max-width: 899px) {
  :root {
    --rail: 0px;
  }
  .bar {
    display: flex;
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    height: 56px;
    align-items: center;
    justify-content: space-between;
    padding: 0 20px;
    background: var(--bg);
    border-bottom: 1px solid var(--line);
    z-index: 60;
  }
  .bar button {
    font: 13px var(--m);
    background: none;
    border: 1px solid var(--ink);
    color: var(--ink);
    padding: 6px 12px;
    cursor: pointer;
  }
  .back {
    top: 76px;
    right: 24px;
  }
  .rail {
    width: 100%;
    border: 0;
    padding: 96px 24px 32px;
    align-items: flex-start;
    visibility: hidden;
    opacity: 0;
  }
  .rail.open {
    visibility: visible;
    opacity: 1;
  }
  .rail > .brand {
    display: none;
  }
  .rail ul {
    gap: 10px;
  }
  .rail li a {
    grid-auto-flow: column;
    justify-items: start;
    align-items: baseline;
    gap: 16px;
    font: 400 clamp(2.4rem, 12vw, 4rem) var(--d);
    text-transform: uppercase;
  }
  .rail li i {
    font-size: 13px;
  }
  main {
    padding: 56px 24px 0;
  }
  .side {
    display: none;
  }
  footer {
    padding: 28px 24px;
  }
  .hero {
    grid-template-columns: 1fr;
    min-height: auto;
    padding: 66px 0 64px;
  }
  .mk {
    width: min(70%, 300px);
    justify-self: start;
  }
  .mk::before {
    display: none;
  }
  .row,
  .jr,
  .two,
  .facts {
    grid-template-columns: 1fr;
    gap: 6px;
  }
  .facts dt {
    border: 0;
    padding-bottom: 0;
  }
  #archive {
    scroll-margin-top: 56px;
  }
}
@media (prefers-reduced-motion: reduce) {
  *,
  ::before,
  ::after {
    animation: none !important;
    transition: none !important;
  }
  html {
    scroll-behavior: auto;
  }
}
</style>
    <a class="skip" href="#main">Skip to content</a>
    <header class="bar">
      <a class="brand" href="?portfolio=intro">GSA</a
      ><button id="menu" aria-expanded="false" aria-controls="nav">Menu</button>
    </header>
    <nav class="rail" id="nav" aria-label="Primary">
      <a class="brand" href="?portfolio=intro" aria-label="Geahid S. Agao, home"
        >GSA</a
      >
      <ul>
        <li>
          <a href="?portfolio=intro"><i>01</i>Intro</a>
        </li>
        <li>
          <a href="?portfolio=profile"><i>02</i>Profile</a>
        </li>
        <li>
          <a href="?portfolio=skills"><i>03</i>Skills</a>
        </li>
        <li>
          <a href="?portfolio=contact"><i>04</i>Contact</a>
        </li>
      </ul>
      <button
        class="inv"
        id="inv"
        aria-pressed="false"
        aria-label="Invert colors"
      ></button>
    </nav>
    <a class="back" href="?#portfolio">← Academic compilation</a>
    <div class="side" aria-hidden="true"></div>
    <main id="main">
      <div id="intro">
        <section class="hero">
          <div>
            <h1 class="in" style="--i: 1">
              <span class="first">Geahid S.</span><span class="word">Agao</span>
            </h1>
            <p class="st in" style="--i: 2">
              Cutting frames.<br />Writing code.
            </p>
            <p class="lead in" style="--i: 3">
              BS Information Technology student in the Philippines. I build
              small web apps and edit photo and video.
            </p>
            <div class="acts in" style="--i: 4">
              <a class="btn p" href="#archive">See the archive</a
              ><a class="btn" href="?portfolio=contact">Get in touch</a>
            </div>
          </div>
          <div class="mk" aria-hidden="true">
            <div class="ring"><b>G</b></div>
          </div>
        </section>
        <section class="sec" id="archive">
          <h2 class="h2">Archive</h2>
          <article class="row">
            <span>2026</span>
            <h3>KuryenteKo</h3>
            <span>Web app / PWA</span>
            <p>
              Electric bill calculator for Philippine households. Installs to
              the phone's home screen.
            </p>
          </article>
          <article class="row">
            <span>2026</span>
            <h3>GE-STUDY</h3>
            <span>Web app</span>
            <p>
              A single-file study app for college subjects. One file to open,
              share and fix.
            </p>
          </article>
          <article class="row">
            <span>2026</span>
            <h3>Library Loans</h3>
            <span>PHP + MySQL</span>
            <p>
              The wst_lib database of members and loans, built in XAMPP and read
              through a PHP PDO page.
            </p>
          </article>
          <article class="row">
            <span>2026</span>
            <h3>Student CRUD</h3>
            <span>PHP + MySQL</span>
            <p>
              Create, read, update and delete student records with PDO, hashed
              passwords and bound search queries.
            </p>
          </article>
          <article class="row">
            <span>2026</span>
            <h3>Accreditation Video</h3>
            <span>Video</span>
            <p>
              Ten-scene video with voice-over for the BSIT Level III Phase II
              accreditation at the CSU University Library.
            </p>
          </article>
        </section>
      </div>
      <div id="profile" hidden>
        <header class="ph">
          <h1 class="h1 in" style="--i: 1">From the camera to the code.</h1>
          <p class="lead in" style="--i: 2">
            I describe myself as an editor, and I study IT.
          </p>
        </header>
        <section class="sec two">
          <div>
            <p>
              I do photography, photo editing, video editing, videography and
              layout. I also build small, self-contained web apps, usually in a
              single file so they are easy to open, share and fix.
            </p>
            <p>
              I am a BS Information Technology student in the Philippines.
              School work covers databases, PHP, login security and networking.
              The rest of my time goes to making things look right and work
              properly.
            </p>
          </div>
          <dl class="facts">
            <dt>Name</dt>
            <dd>Geahid S. Agao</dd>
            <dt>Program</dt>
            <dd>BS Information Technology</dd>
            <dt>Based in</dt>
            <dd>Philippines</dd>
            <dt>Works in</dt>
            <dd>Web apps, photo, video, layout</dd>
          </dl>
        </section>
        <section class="sec">
          <h2 class="h2">Journey</h2>
          <div class="jr">
            <time>Dec 2026</time>
            <p>Built this portfolio site.</p>
          </div>
          <div class="jr">
            <time>Nov 2026</time>
            <p>
              Made the BSIT accreditation video for the CSU University Library.
            </p>
          </div>
          <div class="jr">
            <time>Nov 2026</time>
            <p>
              Web systems labs: PDO student CRUD, a library loans database,
              login and session security.
            </p>
          </div>
          <div class="jr">
            <time>Aug 2026</time>
            <p>Networking labs in Cisco Packet Tracer.</p>
          </div>
          <div class="jr">
            <time>Jul 2026</time>
            <p>Built KuryenteKo and GE-STUDY.</p>
          </div>
        </section>
      </div>
      <div id="skills" hidden>
        <header class="ph">
          <h1 class="h1 in" style="--i: 1">What I work with.</h1>
          <p class="lead in" style="--i: 2">
            Four areas, from code to the final export.
          </p>
        </header>
        <section class="two">
          <div class="blk">
            <h3>Code</h3>
            <p>Small web apps and the databases behind them.</p>
            <ul>
              <li>HTML, CSS, JavaScript</li>
              <li>PHP with PDO</li>
              <li>MySQL, XAMPP, phpMyAdmin</li>
              <li>Progressive web apps</li>
              <li>Login and session security</li>
              <li>Git and GitHub</li>
            </ul>
          </div>
          <div class="blk">
            <h3>Image</h3>
            <p>Photos that are shot, edited and laid out with care.</p>
            <ul>
              <li>Photography</li>
              <li>Photo editing</li>
              <li>Layout</li>
            </ul>
          </div>
          <div class="blk">
            <h3>Motion</h3>
            <p>Video from script to final cut.</p>
            <ul>
              <li>Videography</li>
              <li>Video editing</li>
              <li>Scripting and voice-over timing</li>
            </ul>
          </div>
          <div class="blk">
            <h3>Network</h3>
            <p>Lab work on how devices talk to each other.</p>
            <ul>
              <li>Cisco Packet Tracer</li>
              <li>Network lab design</li>
            </ul>
          </div>
        </section>
      </div>
      <div id="contact" hidden>
        <header class="ph">
          <h1 class="h1 in" style="--i: 1">Let's make something.</h1>
          <p class="lead in" style="--i: 2">
            Message me about a web app, a video, photos or a layout.
          </p>
        </header>
        <section class="sec">
          <a class="mail" href="mailto:geahiddd@gmail.com"
            >geahiddd@gmail.com</a
          >
          <div class="acts">
            <a
              class="btn p"
              href="https://github.com/geahid"
              target="_blank"
              rel="noopener"
              >GitHub: geahid</a
            ><a class="btn" href="?portfolio=intro#archive"
              >Back to the archive</a
            >
          </div>
        </section>
      </div>
    </main>
    <footer>
      <span>&copy; 2026 Geahid S. Agao</span
      ><a id="next" href="?portfolio=profile">Next: Profile</a>
    </footer>
  </template>
<template id="demo-page"><style>main.wrap {
  max-width: 920px;
  padding: 48px 0;
}
h1 {
  font-size: clamp(34px, 5vw, 58px);
  letter-spacing: -0.045em;
  white-space: normal;
}
h2 {
  margin: 8px 0 20px;
  font-size: 26px;
}
#stage {
  padding: clamp(16px, 4vw, 32px);
  border: 1px solid var(--line);
  border-radius: 16px;
  background: white;
  margin: 28px 0;
}
form,
.records {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(min(255px, 100%), 1fr));
  gap: 18px;
}
label {
  font-weight: 600;
  font-size: 14px;
  display: block;
}
input:not([type="checkbox"]),
select,
textarea {
  width: 100%;
  font:
    400 16px Inter,
    sans-serif;
  background: var(--paper);
  border: 1px solid #cbc4bb;
  border-radius: 7px;
  padding: 11px;
  margin-top: 7px;
  color: var(--ink);
}
input:focus-visible {
  outline: 2px solid var(--accent);
}
.controls,
output,
pre {
  grid-column: 1/-1;
}
.controls {
  display: flex;
  gap: 8px;
  flex-wrap: wrap;
}
button {
  border-radius: 7px;
  background: #f6ede5;
  color: #983405;
  font-size: 14px;
  font-weight: 600;
  padding: 11px 16px;
}
button:hover {
  background: #ffddbe;
}
button[type="submit"] {
  background: var(--ink);
  color: white;
}
form,
#stage > p {
  margin-bottom: 24px;
}
article,
pre,
output {
  background: var(--paper);
  border: 1px solid var(--line);
  padding: 16px;
  border-radius: 10px;
  overflow-wrap: anywhere;
  white-space: pre-wrap;
  display: block;
}
output,
pre {
  margin-top: 16px;
  line-height: 1.6;
}
dl {
  display: grid;
  grid-template-columns: auto 1fr;
  gap: 9px;
  font-size: 14px;
}
dt {
  color: var(--muted);
}
dd {
  margin: 0;
  font-weight: 600;
}
.check {
  padding: 14px 0;
  line-height: 1.6;
  border-bottom: 1px solid var(--line);
}
input[type="checkbox"] {
  accent-color: var(--accent);
  margin-right: 10px;
}
details {
  padding: 15px 0;
  border-bottom: 1px solid var(--line);
}
summary {
  cursor: pointer;
  font-weight: 600;
}
#stage .project-links + h2 {
  margin-top: 40px;
}
#stage .project-links h3 {
  flex-basis: 100%;
}
body {
  padding: 0;
  background: var(--paper);
  color: #102d27;
  --line: #c4d0c8;
  --muted: #4c615b;
  --ink: #102d27;
  --gold: #8f4509;
  --accent: #92510a;
}
header .bar {
  padding-right: 0;
}
header .bar > a:last-child {
  font-size: 14px;
}
form + h2 {
  font-size: 26px;
}
article {
  display: block;
}
</style>
    <header>
      <div class="bar wrap">
        <a class="brand" href="index.html"
          ><img
            src="data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHZpZXdCb3g9IjAgMCA0MCA0MCI+PHJlY3Qgd2lkdGg9IjQwIiBoZWlnaHQ9IjQwIiByeD0iOCIgZmlsbD0iIzBjMzAyYSIvPjxwYXRoIGQ9Ik01IDEwUTE0IDggMjAgMTRRMjYgOCAzNSAxMFYzMFEyNiAyOCAyMCAzNFExNCAyOCA1IDMwWk0yMCAxNFYzNCIgc3Ryb2tlPSIjZWZiYjY4IiBzdHJva2Utd2lkdGg9IjIiIGZpbGw9Im5vbmUiLz48L3N2Zz4K"
            width="33"
            height="28"
            alt=""
          />geahid<span>.</span></a
        ><a href="index.html#activities">← Activities</a>
      </div>
    </header>
    <main class="wrap">
      <div class="eyebrow">BROWSER DEMO</div>
      <h1>Choose a project</h1>
      <p id="note">Open a demo from the project archive.</p>
      <div id="stage"></div>
      <div class="project-links">
        <a href="index.html#activities">All activities</a>
      </div>
    </main>
  </template>
<template id="lab-13"><style>body {
  font-family: Arial, sans-serif;
  margin: 0;
  padding: 20px;
  background: #f4f4f4;
}

h1 {
  text-align: center;
}

.gallery {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
  gap: 16px;
  max-width: 1000px;
  margin: 0 auto;
}

figure {
  margin: 0;
  background: white;
  padding: 8px;
  border-radius: 6px;
}

figure img {
  width: 100%;
  height: auto;
  display: block;
}

figcaption {
  text-align: center;
  padding-top: 6px;
}
</style>
  <a href="?#wk-13">← Portfolio</a> · <a href="https://github.com/geahid/WST-WEEK13-LAB">Week 13 source</a>
  <h1>Colour Gallery</h1>

  <div class="gallery">
    <figure>
      <img src="data:image/jpeg;base64,/9j/4AAQSkZJRgABAQAAAQABAAD/2wBDAAYEBAUEBAYFBQUGBgYHCQ4JCQgICRINDQoOFRIWFhUSFBQXGiEcFxgfGRQUHScdHyIjJSUlFhwpLCgkKyEkJST/2wBDAQYGBgkICREJCREkGBQYJCQkJCQkJCQkJCQkJCQkJCQkJCQkJCQkJCQkJCQkJCQkJCQkJCQkJCQkJCQkJCQkJCT/wAARCAJYAyADASIAAhEBAxEB/8QAHwAAAQUBAQEBAQEAAAAAAAAAAAECAwQFBgcICQoL/8QAtRAAAgEDAwIEAwUFBAQAAAF9AQIDAAQRBRIhMUEGE1FhByJxFDKBkaEII0KxwRVS0fAkM2JyggkKFhcYGRolJicoKSo0NTY3ODk6Q0RFRkdISUpTVFVWV1hZWmNkZWZnaGlqc3R1dnd4eXqDhIWGh4iJipKTlJWWl5iZmqKjpKWmp6ipqrKztLW2t7i5usLDxMXGx8jJytLT1NXW19jZ2uHi4+Tl5ufo6erx8vP09fb3+Pn6/8QAHwEAAwEBAQEBAQEBAQAAAAAAAAECAwQFBgcICQoL/8QAtREAAgECBAQDBAcFBAQAAQJ3AAECAxEEBSExBhJBUQdhcRMiMoEIFEKRobHBCSMzUvAVYnLRChYkNOEl8RcYGRomJygpKjU2Nzg5OkNERUZHSElKU1RVVldYWVpjZGVmZ2hpanN0dXZ3eHl6goOEhYaHiImKkpOUlZaXmJmaoqOkpaanqKmqsrO0tba3uLm6wsPExcbHyMnK0tPU1dbX2Nna4uPk5ebn6Onq8vP09fb3+Pn6/9oADAMBAAIRAxEAPwDu6KWivzI/TxKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBcUYoooJuGKMUUUBcMUYoooC4YoxRRQFwxRiiigLhijFFFAXDFGKKKAuGKMUUUBcMUYoooC4YoxRRQFwxRiiigLhijFFFAXDFGKKKAuGKMUUUBcMUYoooC4YoxRRQFwxRiiigLhijFFFAXDFGKKKAuGKMUUUBcMUYoooC4YoxRRQFwxRiiigLhijFFFAXDFGKKKAuGKMUUUBcMUYoooC4YoxRRQFwxRiiigLhijFFFAXDFGKKKAuGKMUUUBcMUYoooC4YoxRRQFwxRiiigLhijFFFAXDFGKKKAuGKMUUUBcMUYoooC4YoxRRQFwxRiiigLhijFFFAXDFGKKKAuGKMUUUBcMUYoooC4YoxRRQFwxRiiigLhijFFFAXDFGKKKAuGKMUUUBcXFGKdijFAhuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKACilxRigVxKKXFGKAuJRS4oxQFxKKXFGKAuJRS4oxQFxKKXFGKAuJRS4oxQFxKKXFGKAuJRS4oxQFxKKXFGKAuJRS4oxQFxKKXFGKAuJRS4oxQFxKKXFGKAuJRS4oxQFxKKXFGKAuJRS4oxQFxKKXFGKAuJRS4oxQFxKKXFGKAuJRS4oxQFxKKXFGKAuJRS4oxQFxKKXFGKAuJRS4oxQFxKKXFGKAuJRS4oxQFxKKXFGKAuJRS4oxQFxKKXFGKAuJRS4oxQFxKKXFGKAuJRS4oxQFxKKXFGKAuJRS4oxQFxKKXFGKAuJRS4oxQFxKKXFGKAuJRS4oxQFxKKXFGKAuJRS4oxQFxKKXFGKAuJRS4oxQFxKKXFGKAuJRS4oxQFxKKXFGKAuJRS4oxQFxKKXFGKAuJRS4oxQFxKKXFGKAuLijFLRQK4mKMUtFAXExRilooC4mKMUtFAXExRilooC4mKMUtFAXExRilooC4mKMUtFAXExRilooC4mKMUtFAXExRilooC4mKMUtFAXExRilooC4mKMUtFAXExRilooC4mKMUtFAXExRilooC4mKMUtFAXExRilooC4mKMUtFAXExRilooC4mKMUtFAXExRilooC4mKMUtFAXExRilooC4mKMUtFAXExRilooC4mKMUtFAXExRilooC4mKMUtFAXExRilooC4mKMUtFAXExRilooC4mKMUtFAXExRilooC4mKMUtFAXExRilooC4mKMUtFAXExRilooC4mKMUtFAXExRilooC4mKMUtFAXExRilooC4mKMUtFAXExRilooC4mKMUtFAXExRilooC4mKMUtFAXExRilooC4mKMUtFAXDFGKWigVxMUYpaKAuJijFLRQFxMUYpaKAuJijFLRQFxMUYpaKAuJijFLRQFxMUYpaKAuJijFLRQFxMUYpaKAuJijFLRQFxMUYpaKAuJijFLRQFxMUYpaKAuJijFLRQFxMUYpaKAuJijFLRQFxMUYpaKAuJijFLRQFxMUYpaKAuJijFLRQFxMUYpaKAuJijFLRQFxMUYpaKAuJijFLRQFxMUYpaKAuJijFLRQFxMUYpaKAuJijFLRQFxMUYpaKAuJijFLRQFxMUYpaKAuJijFLRQFxMUYpaKAuJijFLRQFxMUYpaKAuJijFLRQFxMUYpaKAuJijFLRQFxMUYpaKAuJijFLRQFxMUYpaKAuJijFLRQFxMUYpaKAuJijFLRQFxMUYpaKAuJijFLRQFxMUYpaKAuJijFLRQFxMUYpaKAuLRRRTJuFFFFAXCiiigLhRRRQFwooooC4UUUUBcKKKKAuFFFFAXCiiigLhRRRQFwooooC4UUUUBcKKKKAuFFFFAXCiiigLhRRRQFwooooC4UUUUBcKKKKAuFFFFAXCiiigLhRRRQFwooooC4UUUUBcKKKKAuFFFFAXCiiigLhRRRQFwooooC4UUUUBcKKKKAuFFFFAXCiiigLhRRRQFwooooC4UUUUBcKKKKAuFFFFAXCiiigLhRRRQFwooooC4UUUUBcKKKKAuFFFFAXCiiigLhRRRQFwooooC4UUUUBcKKKKAuFFFFAXHUUtFKwriUUtFFguJRS0UWC4lFLRRYLiUUtFFguJRS0UWC4lFLRRYLiUUtFFguJRS0UWC4lFLRRYLiUUtFFguJRS0UWC4lFLRRYLiUUtFFguJRS0UWC4lFLRRYLiUUtFFguJRS0UWC4lFLRRYLiUUtFFguJRS0UWC4lFLRRYLiUUtFFguJRS0UWC4lFLRRYLiUUtFFguJRS0UWC4lFLRRYLiUUtFFguJRS0UWC4lFLRRYLiUUtFFguJRS0UWC4lFLRRYLiUUtFFguJRS0UWC4lFLRRYLiUUtFFguJRS0UWC4lFLRRYLiUUtFFguJRS0UWC4lFLRRYLiUUtFFguJRS0UWC4lFLRRYLiUUtFFguJRS0UWC4lFLRRYLiUUtFFguFFLRQK4lFLRQFxKKWigLiUUtFAXEopaKAuJRS0UBcSilooC4lFLRQFxKKWigLiUUtFAXEopaKAuJRS0UBcSilooC4lFLRQFxKKWigLiUUtFAXEopaKAuJRS0UBcSilooC4lFLRQFxKKWigLiUUtFAXEopaKAuJRS0UBcSilooC4lFLRQFxKKWigLiUUtFAXEopaKAuJRS0UBcSilooC4lFLRQFxKKWigLiUUtFAXEopaKAuJRS0UBcSilooC4lFLRQFxKKWigLiUUtFAXEopaKAuJRS0UBcSilooC4lFLRQFxKKWigLiUUtFAXEopaKAuJRS0UBcSilooC4lFLRQFxcUYpaKYriYoxS0UBcTFGKWigLiYoxS0UBcTFGKWigLiYoxS0UBcTFGKWigLiYoxS0UBcTFGKWigLiYoxS0UBcTFGKWigLiYoxS0UBcTFGKWigLiYoxS0UBcTFGKWigLiYoxS0UBcTFGKWigLiYoxS0UBcTFGKWigLiYoxS0UBcTFGKWigLiYoxS0UBcTFGKWigLiYoxS0UBcTFGKWigLiYoxS0UBcTFGKWigLiYoxS0UBcTFGKWigLiYoxS0UBcTFGKWigLiYoxS0UBcTFGKWigLiYoxS0UBcTFGKWigLiYoxS0UBcTFGKWigLiYoxS0UBcTFGKWigLiYoxS0UBcTFGKWigLiYoxS0UBcTFGKWigLiYoxS0UBcTFGKWigLiYoxS0UBcTFGKWigLiYoxS0UBcTFGKWigLiYoxS0UBcXFGKXFGKCRMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoAKKXFGKBCUUuKMUAJRS4oxQAlFLijFACUUuKMUAJRS4oxQAlFLijFACUUuKMUAJRS4oxQAlFLijFACUUuKMUAJRS4oxQAlFLijFACUUuKMUAJRS4oxQAlFLijFACUUuKMUAJRS4oxQAlFLijFACUUuKMUAJRS4oxQAlFLijFACUUuKMUAJRS4oxQAlFLijFACUUuKMUAJRS4oxQAlFLijFACUUuKMUAJRS4oxQAlFLijFACUUuKMUAJRS4oxQAlFLijFACUUuKMUAJRS4oxQAlFLijFACUUuKMUAJRS4oxQAlFLijFACUUuKMUAJRS4oxQAlFLijFACUUuKMUAJRS4oxQAlFLijFACUUuKMUAJRS4oxQAlFLijFACUUuKMUALijFLRQITFGKWigBMUYpaKAExRilooATFGKWigBMUYpaKAExRilooATFGKWigBMUYpaKAExRilooATFGKWigBMUYpaKAExRilooATFGKWigBMUYpaKAExRilooATFGKWigBMUYpaKAExRilooATFGKWigBMUYpaKAExRilooATFGKWigBMUYpaKAExRilooATFGKWigBMUYpaKAExRilooATFGKWigBMUYpaKAExRilooATFGKWigBMUYpaKAExRilooATFGKWigBMUYpaKAExRilooATFGKWigBMUYpaKAExRilooATFGKWigBMUYpaKAExRilooATFGKWigBMUYpaKAExRilooATFGKWigBMUYpaKAExRilooATFGKWigAxRinUUCuNxRinUUBcbijFOooC43FGKdRQFxuKMU6igLjcUYp1FAXG4oxTqKAuNxRinUUBcbijFOooC43FGKdRQFxuKMU6igLjcUYp1FAXG4oxTqKAuNxRinUUBcbijFOooC43FGKdRQFxuKMU6igLjcUYp1FAXG4oxTqKAuNxRinUUBcbijFOooC43FGKdRQFxuKMU6igLjcUYp1FAXG4oxTqKAuNxRinUUBcbijFOooC43FGKdRQFxuKMU6igLjcUYp1FAXG4oxTqKAuNxRinUUBcbijFOooC43FGKdRQFxuKMU6igLjcUYp1FAXG4oxTqKAuNxRinUUBcbijFOooC43FGKdRQFxuKMU6igLjcUYp1FAXG4oxTqKAuNxRinUUBcbijFOooC43FGKdRQFxuKMU6igLjcUYp1FAXG4oxTqKAuNxRinUUBcWiiigVwooooC4UUUUBcKKKKAuFFFFAXCiiigLhRRRQFwooooC4UUUUBcKKKKAuFFFFAXCiiigLhRRRQFwooooC4UUUUBcKKKKAuFFFFAXCiiigLhRRRQFwooooC4UUUUBcKKKKAuFFFFAXCiiigLhRRRQFwooooC4UUUUBcKKKKAuFFFFAXCiiigLhRRRQFwooooC4UUUUBcKKKKAuFFFFAXCiiigLhRRRQFwooooC4UUUUBcKKKKAuFFFFAXCiiigLhRRRQFwooooC4UUUUBcKKKKAuFFFFAXCiiigLhRRRQFwooooC4tFLRQK4lFLRQFxKKWigLiUUtFAXEopaKAuJRS0UBcSilooC4lFLRQFxKKWigLiUUtFAXEopaKAuJRS0UBcSilooC4lFLRQFxKKWigLiUUtFAXEopaKAuJRS0UBcSilooC4lFLRQFxKKWigLiUUtFAXEopaKAuJRS0UBcSilooC4lFLRQFxKKWigLiUUtFAXEopaKAuJRS0UBcSilooC4lFLRQFxKKWigLiUUtFAXEopaKAuJRS0UBcSilooC4lFLRQFxKKWigLiUUtFAXEopaKAuJRS0UBcSilooC4lFLRQFxKKWigLiUUtFAXEopaKAuJRS0UBcSilooC4lFLRQFwopcUYoFcSilxRigLiUUuKMUBcSilxRigLiUUuKMUBcSilxRigLiUUuKMUBcSilxRigLiUUuKMUBcSilxRigLiUUuKMUBcSilxRigLiUUuKMUBcSilxRigLiUUuKMUBcSilxRigLiUUuKMUBcSilxRigLiUUuKMUBcSilxRigLiUUuKMUBcSilxRigLiUUuKMUBcSilxRigLiUUuKMUBcSilxRigLiUUuKMUBcSilxRigLiUUuKMUBcSilxRigLiUUuKMUBcSilxRigLiUUuKMUBcSilxRigLiUUuKMUBcSilxRigLiUUuKMUBcSilxRigLiUUuKMUBcSilxRigLiUUuKMUBcSilxRigLiUUuKMUBcSilxRigLiUUuKMUBcSilxRigLiUUuKMUBcSilxRigLiUUuKMUBcSilxRigLjsUYoooJuGKMUUUBcMUYoooC4YoxRRQFwxRiiigLhijFFFAXDFGKKKAuGKMUUUBcMUYoooC4YoxRRQFwxRiiigLhijFFFAXDFGKKKAuGKMUUUBcMUYoooC4YoxRRQFwxRiiigLhijFFKAWIABJPQCgLiYoxVldNvmGVs7kj1ETf4VFLbTwf62GSP/eUirdOaV2mSqkW7JkeKMUUVBVwxRiiigLhijFFFAXDFGKKKAuGKMUVYGn3jJvFpcFf7wjOP5VUYSl8KuJyS3ZXxRilIKkgggjsaSpHcMUYoooC4YoxUsNpcXAzDBLKP9hCf5U2WKSByksbxuOqsMGqcJJc1tBcyva5148Gafj/XXX/fS/8AxNc7rmnRaZfm3hZ2QKDlyCefpWwPG/H/AB4f+Rv/ALGsTV9R/tW8Nz5XlZULt3Z6e+K9rMamBlSth7c1+z/U8vBRxaqXrbeqKWKMUVNFZ3M4zFbzSD1VCa8SMXJ2SPUcktWQ4oxVh9PvIxl7S4Uf7UZFVyMcGnKEo/ErApJ7MMUYooqR3DFGKmisrqcZitppB6qhNJNaXFuMzQSxj/bQj+dX7OVua2hPPG9rkWKMUUVBVwxRiiigLhijFFFAXDFGKKKAuGKMUUUBcMUYoooC4YoxRRQFwxRiiigLhijFFFAXDFGKKKAuGKMUUUBcMUYoooC4YoxRRQFwxRiiigLhijFFFAXDFGKKKAuGKMUUUBcMUYoooC4uKMUuKMUCExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBY4zLIqKMsxAH1r0HTNJt9LgVIkUyY+aQjlj/hXBWsgguoZT0R1Y/ga9JVldQykFWGQR3FfScP04Nzm/iVjxM4nJKMVsyjca9pttIYpbpQ6nBABbB/AU+DV9PuztiuomJ/hJwT+BrHvPBwlleSC62hiTtdc4/Gs248J6jCCUEcwH9xuf1xXZUxmPpyd6Sa8v+H/AEOaGGwk0rVLPz/r9RPFcUcWq4jRUBjUkKMc81Y8F/8AH7P/ANcv6isOZZVfZNvDp8uHzlfat3wZ/wAfs/8A1y/qK8XCVPaZgp2td7Hp4mHJg3G97I6fUP8Ajwuf+uT/AMjXm2K9I1H/AJB9z/1yf+RrzjFdnEPxw9Gc2TfBI6/wZ/yD5v8Arr/QVZ8Vf8gaX/eX+dV/Bn/IPm/66/0FWPFX/IGl/wB5f516FL/kWf8Abr/U5Kn+/fNHH6WP+Jnaf9dk/wDQhXo9ec6WP+Jlaf8AXZP/AEIV6NXPw9/Dn6muc/HH0M2PS7S0u59QuChkd8hnIAQe2e/vV+KeK4XfDKki+qMCP0rjPFV49xqTQbj5cOFC9s4yTUnhCVk1Nowx2vGcj3GMVpSzOEMT9Wpw0va/n3+8ipgZSoe2nLW23kbXiPSIr6zknVALiJdwYDlgOoNcPivT2UMpU9CMV5jiuHiChGFSNSK1d7/L/hzryerKUJQfQ7vwx/yBLf8A4H/6EasajpkWpPB5/McTFiv972+lV/DH/IEt/wDgf/oRpvia/ksdO/dMVklbYGHUDuf8+te1CVOOBjKqrpRX5I8uSnLFSUHZtsvG7srYiE3FvFt4CbwuPwrjvFLK+ruysGBRcEHI6Vk9e9GK+cxuavFU/ZuNlc9vC5eqE+fmuenjoK4jxaP+Jw3/AFzWu3HQVxPiwf8AE3b/AK5rXt57/uy9V+p5eU/x/kXfCujQzRG+uEEh3bY1YZAx3robu/tdPRWuZliB6A9T9AKzfCc6SaUIgRuicgj6nP8AWpta0GPVyjmZopEBAOMgj6VeEi6WCjLDRTk0vm+pGIkp4pqu2kmPj8Q6XKcLeIP94Ff5iqnicQT6O86CKQ7lxIuD39ay5vBt4mTFPDJ7HKmsu7sL3Tsx3Eckav7/ACt+XBrz8VjsUqUoYilo1a66fmdmHwmHdSMqNTVdP6sUwpYgAEk8ACu10Tw3BZRLNcostwRnDchPYe/vXO+HbcT6xbhhkKS/5DI/XFd7SyLBwmnXmr2dkPNsVKLVKLt3K15qdnp+BczpGT0XqfyFLa3trqMTNBKkydGH+INc7f8AhfUr68luHntjvYkZZuB2HT0qxonh++0u+EzzQGIqVdUY5I7dvXFejDF4qVfllS9y/wA/U4pYfDqlzKp7xD4j8OxRxNe2abNvMkY6Y9R6Vy+K9PZVdSrDKsMEHuK81uIvJnkiz9xiv5GvHzzBwozjUgrKX5npZViZVIuE3exFijFLijFeEesJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFAC0UYoxQIKKMUYoAKKMUYoAKKMUYoAKKMUYoAKKMUYoAKKMUYoAKKMUYoAKKMUYoAKKMUYoAKKMUYoAKKMUYoAKKMUYoAKKMUYoAKKMUYoAKKMUYoAKKMUYoAK0tO8Q3unII0ZZIh0RxnH0NUbcfv4/8AfH867u60LTrwlpLZQx/iT5T+lerluEr1eadCXK0cGNxFKnaFWN0zJi8aIcebZsPdHz/StzT9Qh1K3E8G7bnBDDBB9KzD4P0/Od9wPbcP8K1rOzgsIBBAm1Bz1ySfWvo8FHGqX+0NNfj+B4mKlhXH9ymmYHjK1Ty4LoAB93lsfUYyP5Gq3g0/6dOP+mX9RS+LNSiuXjtIWDiMlnI6Z9KztCvl07UY5XOI2BRz6A9/zxXiV69OOZKonpdX/JnqUqU5YJwe9juL1DJZzooyWjYD8q83r01WDqGUgqRkEdDVKTRNNaYzvax785JOcfl0r180y6WLcZQaVu55+AxscOpKS3KnhS2eDStzjBlcuM+mAB/Kn+Kv+QNJ/vL/ADq7ZX0F6Jfs5ykTbNw6HgdPaqXin/kDSf7y/wA61qQjDAShB3Si9TOE5SxalJWbaOQ0z/kJWn/XZP8A0IV6LXnWmD/iZWn/AF2T/wBCFei1wcPfw5+p15x8cfQ4DXv+Qxdf7/8ASrPhP/kLr/uNVbXh/wATe6/3/wClWvCY/wCJuv8AuNXkUf8Af1/i/U9Gp/un/bv6Ha15ia9OrzIjmvT4i/5d/P8AQ4cm+38v1O58M/8AIEt/+Bf+hGqPjP8A49bf/rof5Ve8M/8AIEt/+Bf+hGqXjP8A49bf/rof5V2Yj/kWL/DH9Dmo/wC/fN/qclRRijFfGn0p6cOgrivFn/IXb/cWu1HQVxXiwf8AE3b/AK5rX2We/wC6r1X6nzWU/wAf5GbZ31xYS+bbyFG6H0I9xW7B4zlUAT2iOfVG2/pzVrw5Y217o4W4gST942CRyOneppPCWmucr50fsr/4g15+EweNhSjPDz0etv8Ah7o7MRicLKbjWjqupLpniO11OYQKkkcpBIDdD+NXdQtUvbKaBwCGU49j2NVtO0Gy0yTzYg7SYwGc5Ip2talFp1nISw811IjXuT6/SvbhKpDDyeMa6/ceXJQlWSw1zlPDUoi1mDccBsr+Y4ruq8zjdonV0O1lIII7Gu70fWodUhUFlS4A+aP+o9q8nIMVBRdCT1vdHoZtQk2qq22Zi3finUbS6lgaG2BjYryrf41D/wAJjf8A/PG1/wC+W/8Aiq6PUNFstSYPPGRIBjehwapx+EdOQ5YzyD0Z/wDACtauEzHnfs6mnr/wCKeIwfKueGpkr4v1FzhYLZj1wEY/1rEmlaeZ5WADOxY46ZJru7i0s9O064EMcUIMbDPQnj1PWuBxXlZrTrUuWNafM/yO/ATpT5pU4coUUYoxXkHohRRijFABRRijFABRRijFABRRijFABRRijFABRRijFABRRijFABRRijFABRRijFABRRijFABRRijFABRRijFABRRijFABRRijFABRRijFABRRijFAC4oxS0UCExRilooATFGKWigBMUYpaKAExRilooATFGKWigBMUYpaKAExRilooATFGKWigBMUYpaKAExRilooATFGKWigBMUYpaKAExRilooATFGKWigBMUYpaKAExRilooATFWodSvbcARXUygdtxx+VVqKqE5Qd4uxMoxlpJXNIeI9VAx9rP4ov+FQXGrX90pWW6lZT1AOAfwFVKK2liq0laU216szVCkndRX3CYoxS0VzmxatdVvrJdsFw6L/d6j8jS3Wr396uye5dlPVRgA/gKqUVt9Yq8vJzO3a7sZeyp83Nyq/oSw3dzbKVhuJolJyQjkAn8KWW+u50KS3U8iH+F5CRUNFR7SduW+hXJG97agrMjB0JVlOQQcEGrP8Aaeof8/t1/wB/W/xqtRRGpKPwuw3GMt0LI7yuXkZnc8lmOSaWKaWB98Mjxt03IxB/Sm0VPM736jsrWLP9p6h/z+3X/f1v8aq4paKqU5S+J3FGMY7InivryBBHFdTxoOirIQB+FNmu7m5AE9xLKByA7lsfnUVFHtJtct9Bckb3tqJijFLRUFln+07/AP5/br/v63+NQSzS3D75pHkbpudiT+tNoq5VJyVpO5ChFapEkNxPbnMMskZ9UYiria/qkYwLtz/vAH+YrPoqoV6lP4JNejFKlCfxJM0H8QapIMG7cf7oA/kKoSSSSuXkdnY9WY5JpKKKlapU+OTfqwhThD4UkJilBKkFSQR0IoorIsvxa7qcIwt3IR/tYb+dK/iDVJBg3bj/AHQB/IVn0V0fW69rc7t6sy+r0r35V9yHyzTTtumkeRvV2JNR4paKwbbd2apJaITFGKWikMTFGKWigBMUYpaKAExRilooATFGKWigBMUYpaKAExRilooATFGKWigBMUYpaKAExRilooATFGKWigBMUYpaKAExRilooATFGKWigBMUYpaKAExRilooATFGKWigBaKWigkSilooASilooASilooASilooASilooASilooASilooASilooASilooASilooASilooASilooASilooASilooASilooASilooASilooASilooASilooASilooASilooASilooASilooASilooASilooASilooASilooASilooASilooASilooASilooASilooASilooASilooASilooASilooASilooASilooASilooASilooASilooASilooASilooASilooASilooASilooASilooASilooASilooAWiiigQUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUALRTqKBDaKdRQA2inUUANop1FADaKdRQA2inUUANop1FADaKdRQA2inUUANop1FADaKdRQA2inUUANop1FADaKdRQA2inUUANop1FADaKdRQA2inUUANop1FADaKdRQA2inUUANop1FADaKdRQA2inUUANop1FADaKdRQA2inUUANop1FADaKdRQA2inUUANop1FADaKdRQA2inUUANop1FADaKdRQA2inUUANop1FADaKdRQA2inUUANop1FADaKdRQA2inUUANop1FADaKdRQA2inUUANop1FADaKdRQA2inUUANop1FADaKdRQAUUuKMUCuJRS4oxQFxKKXFGKAuJRS4oxQFxKKXFGKAuJRS4oxQFxKKXFGKAuJRS4oxQFxKKXFGKAuJRS4oxQFxKKXFGKAuJRS4oxQFxKKXFGKAuJRS4oxQFxKKXFGKAuJRS4oxQFxKKXFGKAuJRS4oxQFxKKXFGKAuJRS4oxQFxKKXFGKAuJRS4oxQFxKKXFGKAuJRS4oxQFxKKXFGKAuJRS4oxQFxKKXFGKAuJRS4oxQFxKKXFGKAuJRS4oxQFxKKXFGKAuJRS4oxQFxKKXFGKAuJRS4oxQFxKKXFGKAuJRS4oxQFxKKXFGKAuJRS4oxQFxKKXFGKAuJRS4oxQFxKKXFGKAuJRS4oxQFxKKXFGKAuJRS4oxQFxKKXFGKAuJRS4oxQFxKKXFGKAuJRS4oxQFxKKXFGKAuJRS4oxQFxcUYoooFcMUYoooC4YoxRRQFwxRiiigLhijFFFAXDFGKKKAuGKMUUUBcMUYoooC4YoxRRQFwxRiiigLhijFFFAXDFGKKKAuGKMUUUBcMUYoooC4YoxRRQFwxRiiigLhijFFFAXDFGKKKAuGKMUUUBcMUYoooC4YoxRRQFwxRiiigLhijFFFAXDFGKKKAuGKMUUUBcMUYoooC4YoxRRQFwxRiiigLhijFFFAXDFGKKKAuGKMUUUBcMUYoooC4YoxRRQFwxRiiigLhijFFFAXDFGKKKAuGKMUUUBcMUYoooC4YoxRRQFwxRiiigLhijFFFAXDFGKKKAuGKMUUUBcMUYoooC4YoxRRQFwxRiiigLhijFFFAXDFGKKKAuGKMUUUBcMUYoooC4uKMUuKMUxCYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAtFLijFBIlFLijFACUUuKMUAJRS4oxQAlFLijFACUUuKMUAJRS4oxQAlFLijFACUUuKMUAJRS4oxQAlFLijFACUUuKMUAJRS4oxQAlFLijFACUUuKMUAJRS4oxQAlFLijFACUUuKMUAJRS4oxQAlFLijFACUUuKMUAJRS4oxQAlFLijFACUUuKMUAJRS4oxQAlFLijFACUUuKMUAJRS4oxQAlFLijFACUUuKMUAJRS4oxQAlFLijFACUUuKMUAJRS4oxQAlFLijFACUUuKMUAJRS4oxQAlFLijFACUUuKMUAJRS4oxQAlFLijFACUUuKMUAJRS4oxQAlFLijFACUUuKMUAJRS4oxQAlFLijFACUUuKMUAJRS4oxQAlFLijFAC4oxS0UCExRilooATFGKWigBMUYpaKAExRilooATFGKWigBMUYpaKAExRilooATFGKWigBMUYpaKAExRilooATFGKWigBMUYpaKAExRilooATFGKWigBMUYpaKAExRilooATFGKWigBMUYpaKAExRilooATFGKWigBMUYpaKAExRilooATFGKWigBMUYpaKAExRilooATFGKWigBMUYpaKAExRilooATFGKWigBMUYpaKAExRilooATFGKWigBMUYpaKAExRilooATFGKWigBMUYpaKAExRilooATFGKWigBMUYpaKAExRilooATFGKWigBMUYpaKAExRilooATFGKWigBMUYpaKAExRilooATFGKWigBMUYpaKAExRilooAKKWigQlFLRQAlFLRQAlFLRQAlFLRQAlFLRQAlFLRQAlFLRQAlFLRQAlFLRQAlFLRQAlFLRQAlFLRQAlFLRQAlFLRQAlFLRQAlFLRQAlFLRQAlFLRQAlFLRQAlFLRQAlFLRQAlFLRQAlFLRQAlFLRQAlFLRQAlFLRQAlFLRQAlFLRQAlFLRQAlFLRQAlFLRQAlFLRQAlFLRQAlFLRQAlFLRQAlFLRQAlFLRQAlFLRQAlFLRQAlFLRQAlFLRQAlFLRQAlFLRQAlFLRQAlFLRQAlFLRQAlFLRQAlFLRQAlFLRQAtFFFAgooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAdRS0UEiUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFABRS4oxQISilxRigBKKXFGKAEopcUYoASilxRigBKKXFGKAEopcUYoASilxRigBKKXFGKAEopcUYoASilxRigBKKXFGKAEopcUYoASilxRigBKKXFGKAEopcUYoASilxRigBKKXFGKAEopcUYoASilxRigBKKXFGKAEopcUYoASilxRigBKKXFGKAEopcUYoASilxRigBKKXFGKAEopcUYoASilxRigBKKXFGKAEopcUYoASilxRigBKKXFGKAEopcUYoASilxRigBKKXFGKAEopcUYoASilxRigBKKXFGKAEopcUYoASilxRigBKKXFGKAEopcUYoASilxRigBKKXFGKAEopcUYoASilxRigBKKXFGKAEopcUYoASilxRigBcUYpaKBCYoxS0UAJijFLRQAmKMUtFACYoxS0UAJijFLRQAmKMUtFACYoxS0UAJijFLRQAmKMUtFACYoxS0UAJijFLRQAmKMUtFACYoxS0UAJijFLRQAmKMUtFACYoxS0UAJijFLRQAmKMUtFACYoxS0UAJijFLRQAmKMUtFACYoxS0UAJijFLRQAmKMUtFACYoxS0UAJijFLRQAmKMUtFACYoxS0UAJijFLRQAmKMUtFACYoxS0UAJijFLRQAmKMUtFACYoxS0UAJijFLRQAmKMUtFACYoxS0UAJijFLRQAmKMUtFACYoxS0UAJijFLRQAmKMUtFACYoxS0UAJijFLRQAmKMUtFACYoxS0UAJijFLRQAmKMUtFACYoxS0UAGKMU7FGKBXG4oxTsUYoC43FGKdijFAXG4oxTsUYoC43FGKdijFAXG4oxTsUYoC43FGKdijFAXG4oxTsUYoC43FGKdijFAXG4oxTsUYoC43FGKdijFAXG4oxTsUYoC43FGKdijFAXG4oxTsUYoC43FGKdijFAXG4oxTsUYoC43FGKdijFAXG4oxTsUYoC43FGKdijFAXG4oxTsUYoC43FGKdijFAXG4oxTsUYoC43FGKdijFAXG4oxTsUYoC43FGKdijFAXG4oxTsUYoC43FGKdijFAXG4oxTsUYoC43FGKdijFAXG4oxTsUYoC43FGKdijFAXG4oxTsUYoC43FGKdijFAXG4oxTsUYoC43FGKdijFAXG4oxTsUYoC43FGKdijFAXG4oxTsUYoC43FGKdijFAXG4oxTsUYoC43FGKdijFAXG4oxTsUYoC43FGKdijFAXG4oxTsUYoC43FGKdijFAXG4oxTsUYoC43FGKdijFAXG4oxTsUYoC43FGKdijFAXG4oxTsUYoC4UUuKMUCEopcUYoASilxRigBKKXFGKAEopcUYoASilxRigBKKXFGKAEopcUYoASilxRigBKKXFGKAEopcUYoASilxRigBKKXFGKAEopcUYoASilxRigBKKXFGKAEopcUYoASilxRigBKKXFGKAEopcUYoASilxRigBKKXFGKAEopcUYoASilxRigBKKXFGKAEopcUYoASilxRigBKKXFGKAEopcUYoASilxRigBKKXFGKAEopcUYoASilxRigBKKXFGKAEopcUYoASilxRigBKKXFGKAEopcUYoASilxRigBKKXFGKAEopcUYoASilxRigBKKXFGKAEopcUYoASilxRigBKKXFGKAEopcUYoASilxRigBKKXFGKAEopcUYoAXFGKWigQmKMUtFACYoxS0UAJijFLRQAmKMUtFACYoxS0UAJijFLRQAmKMUtFACYoxS0UAJijFLRQAmKMUtFACYoxS0UAJijFLRQAmKMUtFACYoxS0UAJijFLRQAmKMUtFACYoxS0UAJijFLRQAmKMUtFACYoxS0UAJijFLRQAmKMUtFACYoxS0UAJijFLRQAmKMUtFACYoxS0UAJijFLRQAmKMUtFACYoxS0UAJijFLRQAmKMUtFACYoxS0UAJijFLRQAmKMUtFACYoxS0UAJijFLRQAmKMUtFACYoxS0UAJijFLRQAmKMUtFACYoxS0UAJijFLRQAmKMUtFACYoxS0UAJijFLRQAmKMUtFACYoxS0UAJijFLRQAmKMUtFABRRRQIKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKAP//Z"
           sizes="(max-width: 600px) 100vw, 33vw"
           width="800" height="600" loading="lazy"
           alt="Orange-to-yellow gradient labelled sunrise">
      <figcaption>Sunrise</figcaption>
    </figure>
    <figure>
      <img src="data:image/jpeg;base64,/9j/4AAQSkZJRgABAQAAAQABAAD/2wBDAAYEBAUEBAYFBQUGBgYHCQ4JCQgICRINDQoOFRIWFhUSFBQXGiEcFxgfGRQUHScdHyIjJSUlFhwpLCgkKyEkJST/2wBDAQYGBgkICREJCREkGBQYJCQkJCQkJCQkJCQkJCQkJCQkJCQkJCQkJCQkJCQkJCQkJCQkJCQkJCQkJCQkJCQkJCT/wAARCAJYAyADASIAAhEBAxEB/8QAHwAAAQUBAQEBAQEAAAAAAAAAAAECAwQFBgcICQoL/8QAtRAAAgEDAwIEAwUFBAQAAAF9AQIDAAQRBRIhMUEGE1FhByJxFDKBkaEII0KxwRVS0fAkM2JyggkKFhcYGRolJicoKSo0NTY3ODk6Q0RFRkdISUpTVFVWV1hZWmNkZWZnaGlqc3R1dnd4eXqDhIWGh4iJipKTlJWWl5iZmqKjpKWmp6ipqrKztLW2t7i5usLDxMXGx8jJytLT1NXW19jZ2uHi4+Tl5ufo6erx8vP09fb3+Pn6/8QAHwEAAwEBAQEBAQEBAQAAAAAAAAECAwQFBgcICQoL/8QAtREAAgECBAQDBAcFBAQAAQJ3AAECAxEEBSExBhJBUQdhcRMiMoEIFEKRobHBCSMzUvAVYnLRChYkNOEl8RcYGRomJygpKjU2Nzg5OkNERUZHSElKU1RVVldYWVpjZGVmZ2hpanN0dXZ3eHl6goOEhYaHiImKkpOUlZaXmJmaoqOkpaanqKmqsrO0tba3uLm6wsPExcbHyMnK0tPU1dbX2Nna4uPk5ebn6Onq8vP09fb3+Pn6/9oADAMBAAIRAxEAPwDzvFGKdijFffXPiBuKMU7FGKLgNxRinYoxRcBuKMU7FGKLgNxRinYoxRcBuKMU7FGKLgNxRinYoxRcBuKMU7FGKLgNxRinYoxRcBuKMU7FGKLgNxRinYoxRcBuKMU7FGKLgNxRinYoxRcBuKMU7FGKLgNxRinYoxRcBuKMU7FGKLgNxRinYoxRcBuKMU7FGKLgNxRinYoxRcBuKMU7FGKLgNxRinYoxRcBuKMU7FGKLgNxRinYoxRcBuKMU7FGKLgNxRinYoxRcBuKMU7FGKLgNxRinYoxRcBuKMU7FGKLgNxRinYoxRcBuKMU7FGKLgNxRinYoxRcBuKMU7FGKLgNxRinYoxRcBuKMU7FGKLgNxRinYoxRcBuKMU7FGKLgNxRinYoxRcBuKMU7FGKLgNxRinYoxRcBuKMU7FGKLgNxRinYoxRcBuKMU7FGKLgNxRinYoxRcBuKMU7FGKLgNxRinYoxRcBuKMU7FGKLgNxRinYoxRcBuKMU7FGKLgNxRinYoxRcBuKMU7FGKLgOxRilxRikAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAOxRinYoxQIbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBcUYpcUYpAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFADsUYp2KMUCG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAXFGKdijFIQ3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFAC4oxT8UYpAMxRin4oxQAzFGKfijFADMUYp+KMUAMxRin4oxQAzFGKfijFADMUYp+KMUAMxRin4oxQAzFGKfijFADMUYp+KMUAMxRin4oxQAzFGKfijFADMUYp+KMUAMxRin4oxQAzFGKfijFADMUYp+KMUAMxRin4oxQAzFGKfijFADMUYp+KMUAMxRin4oxQAzFGKfijFADMUYp+KMUAMxRin4oxQAzFGKfijFADMUYp+KMUAMxRin4oxQAzFGKfijFADMUYp+KMUAMxRin4oxQAzFGKfijFADMUYp+KMUAMxRin4oxQAzFGKfijFADMUYp+KMUAMxRin4oxQAzFGKfijFADMUYp+KMUAMxRin4oxQAzFGKfijFADMUYp+KMUAMxRin4oxQAzFGKfijFADMUYp+KMUAMxRin4oxQAzFGKfijFADMUYp+KMUAMxRin4oxQAzFGKfijFADMUYp+KMUAMxRin4oxQAuKMU6ikA3FGKdRQA3FGKdRQA3FGKdRQA3FGKdRQA3FGKdRQA3FGKdRQA3FGKdRQA3FGKdRQA3FGKdRQA3FGKdRQA3FGKdRQA3FGKdRQA3FGKdRQA3FGKdRQA3FGKdRQA3FGKdRQA3FGKdRQA3FGKdRQA3FGKdRQA3FGKdRQA3FGKdRQA3FGKdRQA3FGKdRQA3FGKdRQA3FGKdRQA3FGKdRQA3FGKdRQA3FGKdRQA3FGKdRQA3FGKdRQA3FGKdRQA3FGKdRQA3FGKdRQA3FGKdRQA3FGKdRQA3FGKdRQA3FGKdRQA3FGKdRQA3FGKdRQA3FGKdRQA3FGKdRQA3FGKdRQA3FGKdRQA3FGKdRQA3FGKdRQA3FGKdRQA3FGKdRQA3FGKdRQA3FGKdRQAuKMU7FGKBDcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUAOxRilxRikITFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAHYoxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigB2KMUuKMUgExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBcUYp2KMUCG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAdijFOxRikIbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBcUYpcUYpCExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigB+KMUuKMUXATFGKXFGKLgJijFLijFFwExRilxRii4CYoxS4oxRcBMUYpcUYouAmKMUuKMUXATFGKXFGKLgJijFLijFFwExRilxRii4CYoxS4oxRcBMUYpcUYouAmKMUuKMUXATFGKXFGKLgJijFLijFFwExRilxRii4CYoxS4oxRcBMUYpcUYouAmKMUuKMUXATFGKXFGKLgJijFLijFFwExRilxRii4CYoxS4oxRcBMUYpcUYouAmKMUuKMUXATFGKXFGKLgJijFLijFFwExRilxRii4CYoxS4oxRcBMUYpcUYouAmKMUuKMUXATFGKXFGKLgJijFLijFFwExRilxRii4CYoxS4oxRcBMUYpcUYouAmKMUuKMUXATFGKXFGKLgJijFLijFFwExRilxRii4CYoxS4oxRcBMUYpcUYouAmKMUuKMUXATFGKXFGKLgJijFLijFFwExRilxRii4CYoxS4oxRcBMUYpcUYouAmKMUuKMUXATFGKXFGKLgOxRilxRikITFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAHYoxTsUYpANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYq3Z6NqWojdZafd3I9YYWf+QpNpasaTeiKWKMVo3Xh/WLFC91pV/boOrS27qB+YqhihST2YOLjo0NxRinYoxTENxRirNpp93fsUtLWe4Ydooy5/SrkvhfXYE3y6Lqca/3mtXA/lUucVo2UoSaukZWKMU9kKsVYEEcEEdKTFUSNxRinhSxAAJJ4AFaUXhjXZ03xaLqcif3ktXI/lSckt2VGLlsjKxRirF1Y3VjJ5d1bzW7/wB2VCp/I1DimncTVtGNxRinYqe2sLu9bba20859Ioy38qG7bgk3oitijFa//CJ+INu7+wtV2+v2STH8qz7i0uLOTy7mCWB/7siFT+RqVOL2Y3CUd0QYoxTsUYqiRuKMU7FGKAG4oxWmnhrW5IRMmj6i0RGQ62zlfzxWe8bRsUdSrA4IIwRSUk9mU4tboZijFOxRimSNxRinYoxQA3FGKdijFADcUYp2KMUANxRinYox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9QCetVYpZIJUmhd45I2DI6HDKRyCCOhpMUYpqKSsiXJt3bNT/hLPEX/Qe1b/AMC5P8azri4nu5nnuZpJpnOWkkYszH3J60zFGKFCK2Q5TlL4ncls72706YT2VzPbTAEeZDIUbHpkVf8A+Es8Rf8AQe1b/wAC5P8AGsvFGKThF6tBGpKOiYnNGKXFGKokTFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoAdijFOxRigQ3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFAC0U7FGKQhtFOxRigBtFOxRigBtFOxRigBtFOxRigBtFOxRigBtFOxRigBtFOxRigBtFOxRigBtFOxRigBtFOxRigBtFOxRigBtFOxRigBtFOxRigBtFOxRigBtFOxRigBtFOxRigBtFOxRigBtFOxRigBtFOxRigBtFOxRigBtFOxRigBtFOxRigBtFOxRigBtFOxRigBtFOxRigBtFOxRigBtFOxRigBtFOxRigBtFOxRigBtFOxRigBtFOxRigBtFOxRigBtFOxRigBtFOxRigBtFOxRigBtFOxRigBtFOxRigBtFOxRigBtFOxRigBtFOxRigBtFOxRigBtFOxRigBtFOxRigBtFOxRigBtFOxRigBtFOxRigBtFOxRigBtFOxRigBtFOxRigB2KMU7FGKQhuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAHYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUALijFOxRikIbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigB2KMUuKMUgExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigB2KMU7FGKBDcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUALijFOopCG4oxTqKAG4oxTqKAG4oxTqKAG4oxTqKAG4oxTqKAG4oxTqKAG4oxTqKAG4oxTqKAG4oxTqKAG4oxTqKAG4oxTqKAG4oxTqKAG4oxTqKAG4oxTqKAG4oxTqKAG4oxTqKAG4oxTqKAG4oxTqKAG4oxTqKAG4oxTqKAG4oxTqKAG4oxTqKAG4oxTqKAG4oxTqKAG4oxTqKAG4oxTqKAG4oxTqKAG4oxTqKAG4oxTqKAG4oxTqKAG4oxTqKAG4oxTqKAG4oxTqKAG4oxTqKAG4oxTqKAG4oxTqKAG4oxTqKAG4oxTqKAG4oxTqKAG4oxTqKAG4oxTqKAG4oxTqKAG4oxTqKAG4oxTqKAG4oxTqKAG4oxTqKAG4oxTqKAG4oxTqKAG4oxTqKAFxRinYoxSuA3FGKdijFFwG4oxTsUYouA3FGKdijFFwG4oxTsUYouA3FGKdijFFwG4oxTsUYouA3FGKdijFFwG4oxTsUYouA3FGKdijFFwG4oxTsUYouA3FGKdijFFwG4oxTsUYouA3FGKdijFFwG4oxTsUYouA3FGKdijFFwG4oxTsUYouA3FGKdijFFwG4oxTsUYouA3FGKdijFFwG4oxTsUYouA3FGKdijFFwG4oxTsUYouA3FGKdijFFwG4oxTsUYouA3FGKdijFFwG4oxTsUYouA3FGKdijFFwG4oxTsUYouA3FGKdijFFwG4oxTsUYouA3FGKdijFFwG4oxTsUYouA3FGKdijFFwG4oxTsUYouA3FGKdijFFwG4oxTsUYouA3FGKdijFFwG4oxTsUYouA3FGKdijFFwG4oxTsUYouA3FGKdijFFwG4oxTsUYouA3FGKdijFFwG4oxTsUYouA3FGKdijFFwG4oxTsUYouA3FGKdijFFwG4oxTsUYouA3FGKdijFFwHYoxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBcUYp2KMUhDcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUAOxRinYoxSENxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQAuKMUuKMUgExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigB2KMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAXFGKdijFIQ3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADsUYpcUYoEJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFADqKKKBBRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQB/9k="
           sizes="(max-width: 600px) 100vw, 33vw"
           width="800" height="600" loading="lazy"
           alt="Deep blue to turquoise gradient labelled ocean">
      <figcaption>Ocean</figcaption>
    </figure>
    <figure>
      <img src="data:image/jpeg;base64,/9j/4AAQSkZJRgABAQAAAQABAAD/2wBDAAYEBAUEBAYFBQUGBgYHCQ4JCQgICRINDQoOFRIWFhUSFBQXGiEcFxgfGRQUHScdHyIjJSUlFhwpLCgkKyEkJST/2wBDAQYGBgkICREJCREkGBQYJCQkJCQkJCQkJCQkJCQkJCQkJCQkJCQkJCQkJCQkJCQkJCQkJCQkJCQkJCQkJCQkJCT/wAARCAJYAyADASIAAhEBAxEB/8QAHwAAAQUBAQEBAQEAAAAAAAAAAAECAwQFBgcICQoL/8QAtRAAAgEDAwIEAwUFBAQAAAF9AQIDAAQRBRIhMUEGE1FhByJxFDKBkaEII0KxwRVS0fAkM2JyggkKFhcYGRolJicoKSo0NTY3ODk6Q0RFRkdISUpTVFVWV1hZWmNkZWZnaGlqc3R1dnd4eXqDhIWGh4iJipKTlJWWl5iZmqKjpKWmp6ipqrKztLW2t7i5usLDxMXGx8jJytLT1NXW19jZ2uHi4+Tl5ufo6erx8vP09fb3+Pn6/8QAHwEAAwEBAQEBAQEBAQAAAAAAAAECAwQFBgcICQoL/8QAtREAAgECBAQDBAcFBAQAAQJ3AAECAxEEBSExBhJBUQdhcRMiMoEIFEKRobHBCSMzUvAVYnLRChYkNOEl8RcYGRomJygpKjU2Nzg5OkNERUZHSElKU1RVVldYWVpjZGVmZ2hpanN0dXZ3eHl6goOEhYaHiImKkpOUlZaXmJmaoqOkpaanqKmqsrO0tba3uLm6wsPExcbHyMnK0tPU1dbX2Nna4uPk5ebn6Onq8vP09fb3+Pn6/9oADAMBAAIRAxEAPwDyuilxRiuO58oJRS4oxRcBKKXFGKLgJRS4oxRcBKKXFGKLgJRS4oxRcBKKXFGKLgJRS4oxRcBKKXFGKLgJRS4oxRcBKKXFGKLgJRS4oxRcBKKXFGKLgJRS4oxRcBKKXFGKLgJRS4oxRcBKKXFGKLgJRS4oxRcBKKXFGKLgJRS4oxRcBKKXFGKLgJRS4oxRcBKKXFGKLgJRS4oxRcBKKXFGKLgJRS4oxRcBKKXFGKLgJRS4oxRcBKKXFGKLgJRS4oxRcBKKXFGKLgJRS4oxRcBKKXFGKLgJRS4oxRcBKKXFGKLgJRS4oxRcBKKXFGKLgJRS4oxRcBKKXFGKLgJRS4oxRcBKKXFGKLgJRS4oxRcBKKXFGKLgJRS4oxRcBKKXFGKLgJRS4oxRcBKKXFGKLgJRS4oxRcBKKXFGKLgJRS4oxRcBcUYp2KMUrgNxRinYoxRcBuKMU7FGKLgNxRinYoxRcBuKMU7FGKLgNxRinYoxRcBuKMU7FGKLgNxRinYoxRcBuKMU7FGKLgNxRinYoxRcBuKMU7FGKLgNxRinYoxRcBuKMU7FGKLgNxRinYoxRcBuKMU7FGKLgNxRinYoxRcBuKMU7FGKLgNxRinYoxRcBuKMU7FGKLgNxRinYoxRcBuKMU7FGKLgNxRinYoxRcBuKMU7FGKLgNxRinYoxRcBuKMU7FGKLgNxRinYoxRcBuKMU7FGKLgNxRinYoxRcBuKMU7FGKLgNxRinYoxRcBuKMU7FGKLgNxRinYoxRcBuKMU7FGKLgNxRinYoxRcBuKMU7FGKLgNxRinYoxRcBuKMU7FGKLgNxRinYoxRcBuKMU7FGKLgNxRinYoxRcBuKMU7FGKLgNxRinYoxRcBuKMU7FGKLgNxRinYoxRcBuKMU7FGKLgNxRinYoxRcBuKMU7FGKLgNxRinYoxRcBuKMU7FGKLgNxRinYoxRcB2KMU7FGKQxuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAHYoxS4oxSGJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFADsUYp2KMUgG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAWilxRikAlFLijFACUUuKMUAJRS4oxQAlFLijFACUUuKMUAJRS4oxQAlFLijFACUUuKMUAJRS4oxQAlFLijFACUUuKMUAJRS4oxQAlFLijFACUUuKMUAJRS4oxQAlFLijFACUUuKMUAJRS4oxQAlFLijFACUUuKMUAJRS4oxQAlFLijFACUUuKMUAJRS4oxQAlFLijFACUUuKMUAJRS4oxQAlFLijFACUUuKMUAJRS4oxQAlFLijFACUUuKMUAJRS4oxQAlFLijFACUUuKMUAJRS4oxQAlFLijFACUUuKMUAJRS4oxQAlFLijFACUUuKMUAJRS4oxQAlFLijFACUUuKMUAJRS4oxQAlFLijFACUUuKMUAJRS4oxQAlFLijFADsUYp2KMUgG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAXFGKdijFIBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAHYoxTsUYpANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA7FGKXFGKQCYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQA7FGKdRSGNxRinUUANxRinUUANxRinUUANxRinUUANxRinUUANxRinUUANxRinUUANxRinUUANxRinUUANxRinUUANxRinUUANxRinUUANxRinUUANxRinUUANxRinUUANxRinUUANxRinUUANxRinUUANxRinUUANxRinUUANxRinUUANxRinUUANxRinUUANxRinUUANxRinUUANxRinUUANxRinUUANxRinUUANxRinUUANxRinUUANxRinUUANxRinUUANxRinUUANxRinUUANxRinUUANxRinUUANxRinUUANxRinUUANxRinUUANxRinUUANxRinUUANxRinUUANxRinUUANxRinUUANxRinUUANxRinUUANxRinUUANxRinUUANxRinUUAGKMU7FGKVwG4oxTsUYouA3FGKdijFFwG4oxTsUYouA3FGKdijFFwG4oxTsUYouA3FGKdijFFwG4oxTsUYouA3FGKdijFFwG4oxTsUYouA3FGKdijFFwG4oxTsUYouA3FGKdijFFwG4oxTsUYouA3FGKdijFFwG4oxTsUYouA3FGKdijFFwG4oxTsUYouA3FGKdijFFwG4oxTsUYouA3FGKdijFFwG4oxTsUYouA3FGKdijFFwG4oxTsUYouA3FGKdijFFwG4oxTsUYouA3FGKdijFFwG4oxTsUYouA3FGKdijFFwG4oxTsUYouA3FGKdijFFwG4oxTsUYouA3FGKdijFFwG4oxTsUYouA3FGKdijFFwG4oxTsUYouA3FGKdijFFwG4oxTsUYouA3FGKdijFFwG4oxTsUYouA3FGKdijFFwG4oxTsUYouA3FGKdijFFwG4oxTsUYouA3FGKdijFFwG4oxTsUYouA3FGKdijFFwG4oxTsUYouA3FGKdijFFwG4oxTsUYouA7FGKdijFIBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAFxRinYoxUgNxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA7FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUAOxRilxRipuAmKMUuKMUXATFGKXFGKLgJijFLijFFwExRilxRii4CYoxS4oxRcBMUYpcUYouAmKMUuKMUXATFGKXFGKLgJijFLijFFwExRilxRii4CYoxS4oxRcBMUYpcUYouAmKMUuKMUXATFGKXFGKLgJijFLijFFwExRilxRii4CYoxS4oxRcBMUYpcUYouAmKMUuKMUXATFGKXFGKLgJijFLijFFwExRilxRii4CYoxS4oxRcBMUYpcUYouAmKMUuKMUXATFGKXFGKLgJijFLijFFwExRilxRii4CYoxS4oxRcBMUYpcUYouAmKMUuKMUXATFGKXFGKLgJijFLijFFwExRilxRii4CYoxS4oxRcBMUYpcUYouAmKMUuKMUXATFGKXFGKLgJijFLijFFwExRilxRii4CYoxS4oxRcBMUYpcUYouAmKMUuKMUXATFGKXFGKLgJijFLijFFwExRilxRii4CYoxS4oxRcBMUYpcUYouAmKMUuKMUXAdijFLijFK4CYoxS4oxRcBMUYpcUYouAmKMUuKMUXATFGKXFGKLgJijFLijFFwExRilxRii4CYoxS4oxRcBMUYpcUYouAmKMUuKMUXATFGKXFGKLgJijFLijFFwExRilxRii4CYoxS4oxRcBMUYpcUYouAmKMUuKMUXATFGKXFGKLgJijFLijFFwExRilxRii4CYoxS4oxRcBMUYpcUYouAmKMUuKMUXATFGKXFGKLgJijFLijFFwExRilxRii4CYoxS4oxRcBMUYpcUYouAmKMUuKMUXATFGKXFGKLgJijFLijFFwExRilxRii4CYoxS4oxRcBMUYpcUYouAmKMUuKMUXATFGKXFGKLgJijFLijFFwExRilxRii4CYoxS4oxRcBMUYpcUYouAmKMUuKMUXATFGKXFGKLgJijFLijFFwExRilxRii4CYoxS4oxRcBMUYpcUYouAmKMUuKMUXATFGKXFGKLgJijFLijFFwExRilxRii4CYoxS4oxRcBcUYp2KMUhjcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFAHW+BPhtqPjdpJo5VtLCJtj3Druy391R3PTuOtekwfADw+qAT6nqsj9yjRqPyKmum+GNpHZ+BNHSNQN8Pmt7liWP86wvjB431fwlFpsGkSpBJdeYzysgcgLtwADkfxenavRjSpwp88lc9aGHpU6XPNXOV+IXwn0Twn4Zm1SxutRknSRECzyIVwTg8BAf1ryjFdLrXxC8TeIrBtP1TU/tFs7BinkRrkg5HKqDXOYrjqyjKV4KyPPryhKV6ashuKMVcstKv9SJFlY3V0R1EMTPj8hVm48La9aoZLjRNThQdWktZFH5kVnZ9jJRb1sZWKMU7GKMUhDcUYp2KMUANxRirljpV/qbFLGxurth1EETOR+QpL/S77S5RFf2VzZyMMhJ4mjJHrginZ7j5Xa5UxRinYq5ZaLqepDNjp15dD1ghZ/5ChaglfYo4oxWleeHtY06MyXuk6haoOrTW7oPzIrPxQ01uDjbcbijFOxQBk4AyTSENxRitWDwtr1yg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KMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAHYoxTsUYpDG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAXFGKdijFIY3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADsUYp2KMUrgNxRinYoxRcBuKMU7FGKLgNxRinYoxRcBuKMU7FGKLgNxRinYoxRcBuKMU7FGKLgNxRinYoxRcBuKMU7FGKLgNxRinYoxRcBuKMU7FGKLgNxRinYoxRcBuKMU7FGKLgNxRinYoxRcBuKMU7FGKLgNxRinYoxRcBuKMU7FGKLgNxRinYoxRcBuKMU7FGKLgNxRinYoxRcBuKMU7FGKLgNxRinYoxRcBuKMU7FGKLgNxRinYoxRcBuKMU7FGKLgNxRinYoxRcBuKMU7FGKLgNxRinYoxRcBuKMU7FGKLgNxRinYoxRcBuKMU7FGKLgNxRinYoxRcBuKMU7FGKLgNxRinYoxRcBuKMU7FGKLgNxRinYoxRcBuKMU7FGKLgNxRinYoxRcBuKMU7FGKLgNxRinYoxRcBuKMU7FGKLgNxRinYoxRcBuKMU7FGKLgNxRinYoxRcBuKMU7FGKLgNxRinYoxRcBuKMU7FGKLgNxRinYoxRcBuKMU7FGKLgNxRinYoxRcBcUYpcUYpAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFADsUYp2KMVIDcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUALijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAHYoxTsUYqbgNxRinYoxRcBuKMU7FGKLgNxRinYoxRcBuKMU7FGKLgNxRinYoxRcBuKMU7FGKLgNxRinYoxRcBuKMU7FGKLgNxRinYoxRcBuKMU7FGKLgNxRinYoxRcBuKMU7FGKLgNxRinYoxRcBuKMU7FGKLgNxRinYoxRcBuKMU7FGKLgNxRinYoxRcBuKMU7FGKLgNxRinYoxRcBuKMU7FGKLgNxRinYoxRcBuKMU7FGKLgNxRinYoxRcBuKMU7FGKLgNxRinYoxRcBuKMU7FGKLgNxRinYoxRcBuKMU7FGKLgNxRinYoxRcBuKMU7FGKLgNxRinYoxRcBuKMU7FGKLgNxRinYoxRcBuKMU7FGKLgNxRinYoxRcBuKMU7FGKLgNxRinYoxRcBuKMU7FGKLgNxRinYoxRcBuKMU7FGKLgNxRinYoxRcBuKMU7FGKLgNxRinYoxRcBuKMU7FGKLgNxRinYoxRcBuKMU7FGKLgNxRinYoxRcBuKMU7FGKLgNxRinYoxRcBcUYp2KMUrgNxRinYoxRcBuKMU7FGKLgNxRinYoxRcBuKMU7FGKLgNxRinYoxRcBuKMU7FGKLgNxRinYoxRcBuKMU7FGKLgNxRinYoxRcBuKMU7FGKLgNxRinYoxRcBuKMU7FGKLgNxRinYoxRcBuKMU7FGKLgNxRinYoxRcBuKMU7FGKLgNxRinYoxRcBuKMU7FGKLgNxRinYoxRcBuKMU7FGKLgNxRinYoxRcBuKMU7FGKLgNxRinYoxRcBuKMU7FGKLgNxRinYoxRcBuKMU7FGKLgNxRinYoxRcBuKMU7FGKLgNxRinYoxRcBuKMU7FGKLgNxRinYoxRcBuKMU7FGKLgNxRinYoxRcBuKMU7FGKLgNxRinYoxRcBuKMU7FGKLgNxRinYoxRcBuKMU7FGKLgNxRinYoxRcBuKMU7FGKLgNxRinYoxRcBuKMU7FGKLgNxRinYoxRcBuKMU7FGKLgNxRinYoxRcBuKMU7FGKLgNxRinYoxRcBuKMU7FGKLgNxRinYoxRcB2KMUuKMUgExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBcUYp2KMUhjcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUAOxRinYoxSAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBcUYp2KMUgG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAbijFOxRigBuKMU7FGKAG4oxTsUYoAdijFOxRikA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADsUYoopAGKMUUUAGKMUUUAGKMUUUAGKMUUUAGKMUUUAGKMUUUAGKMUUUAGKMUUUAGKMUUUAGKMUUUAGKMUUUAGKMUUUAGKMUUUAGKMUUUAGKMUUUAGKMUUUAGKMUUUAGKMUUUAGKMUUUAGKMUUUAGKMUUUAGKMUUUAGKMUUUAGKMUUUAGKMUUUAGKMUUUAGKMUUUAGKMUUUAGKMUUUAGKMUUUAGKMUUUAGKMUUUAGKMUUUAGKMUUUAGKMUUUAGKMUUUAGKMUUUAGKMUUUAGKMUUUAGKMUUUAGKMUUUAGKMUUUAGKMUUUAGKMUUUAGKMUUUAGKMUUUAGKMUUUAGKMUUUAGKMUUUAf/9k=" width="800" height="600" loading="lazy"
           alt="Dark green to light green gradient labelled forest">
      <figcaption>Forest</figcaption>
    </figure>
    <figure>
      <img src="data:image/jpeg;base64,/9j/4AAQSkZJRgABAQAAAQABAAD/2wBDAAYEBAUEBAYFBQUGBgYHCQ4JCQgICRINDQoOFRIWFhUSFBQXGiEcFxgfGRQUHScdHyIjJSUlFhwpLCgkKyEkJST/2wBDAQYGBgkICREJCREkGBQYJCQkJCQkJCQkJCQkJCQkJCQkJCQkJCQkJCQkJCQkJCQkJCQkJCQkJCQkJCQkJCQkJCT/wAARCAJYAyADASIAAhEBAxEB/8QAHwAAAQUBAQEBAQEAAAAAAAAAAAECAwQFBgcICQoL/8QAtRAAAgEDAwIEAwUFBAQAAAF9AQIDAAQRBRIhMUEGE1FhByJxFDKBkaEII0KxwRVS0fAkM2JyggkKFhcYGRolJicoKSo0NTY3ODk6Q0RFRkdISUpTVFVWV1hZWmNkZWZnaGlqc3R1dnd4eXqDhIWGh4iJipKTlJWWl5iZmqKjpKWmp6ipqrKztLW2t7i5usLDxMXGx8jJytLT1NXW19jZ2uHi4+Tl5ufo6erx8vP09fb3+Pn6/8QAHwEAAwEBAQEBAQEBAQAAAAAAAAECAwQFBgcICQoL/8QAtREAAgECBAQDBAcFBAQAAQJ3AAECAxEEBSExBhJBUQdhcRMiMoEIFEKRobHBCSMzUvAVYnLRChYkNOEl8RcYGRomJygpKjU2Nzg5OkNERUZHSElKU1RVVldYWVpjZGVmZ2hpanN0dXZ3eHl6goOEhYaHiImKkpOUlZaXmJmaoqOkpaanqKmqsrO0tba3uLm6wsPExcbHyMnK0tPU1dbX2Nna4uPk5ebn6Onq8vP09fb3+Pn6/9oADAMBAAIRAxEAPwDdop1FfBn2A2inUUANop1FADaKdRQA2inUUANop1FADaKdRQA2inUUANop1FADaKdRQA2inUUANop1FADaKdRQA2inUUANop1FADaKdRQA2inUUANop1FADaKdRQA2inUUANop1FADaKdRQA2inUUANop1FADaKdRQA2inUUANop1FADaKdRQA2inUUANop1FADaKdRQA2inUUANop1FADaKdRQA2inUUANop1FADaKdRQA2inUUANop1FADaKdRQA2inUUANop1FADaKdRQA2inUUANop1FADaKdRQA2inUUANop1FADaKdRQA2inUUALRS4oxQISilxRigBKKXFGKAEopcUYoASilxRigBKKXFGKAEopcUYoASilxRigBKKXFGKAEopcUYoASilxRigBKKXFGKAEopcUYoASilxRigBKKXFGKAEopcUYoASilxRigBKKXFGKAEopcUYoASilxRigBKKXFGKAEopcUYoASilxRigBKKXFGKAEopcUYoASilxRigBKKXFGKAEopcUYoASilxRigBKKXFGKAEopcUYoASilxRigBKKXFGKAEopcUYoASilxRigBKKXFGKAEopcUYoASilxRigBKKXFGKAEopcUYoASilxRigBKKXFGKAEopcUYoASilxRigBKKXFGKAEopcUYoASilxRigBKKXFGKAEopcUYoASilxRigAop1FADaKdRQA2inUUANop1FADaKdRQA2inUUANop1FADaKdRQA2inUUANop1FADaKdRQA2inUUANop1FADaKdRQA2inUUANop1FADaKdRQA2inUUANop1FADaKdRQA2inUUANop1FADaKdRQA2inUUANop1FADaKdRQA2inUUANop1FADaKdRQA2inUUANop1FADaKdRQA2inUUANop1FADaKdRQA2inUUANop1FADaKdRQA2inUUANop1FADaKdRQA2inUUANop1FADaKdRQA2inUUANop1FADaKdRQA2inUUANop1FADaKdRQAtFLRTEJRS0UAJRS0UAJRS0UAJRS0UAJRS0UAJRS0UAJRS0UAJRS0UAJRS0UAJRS0UAJRS0UAJRS0UAJRS0UAJRS0UAJRS0UAJRS0UAJRS0UAJRS0UAJRS0UAJRS0UAJRS0UAJRS0UAJRS0UAJRS0UAJRS0UAJRS0UAJRS0UAJRS0UAJRS0UAJRS0UAJRS0UAJRS0UAJRS0UAJRS0UAJRS0UAJRS0UAJRS0UAJRS0UAJRS0UAJRS0UAJRS0UAJRS0UAJRS0UAJRS0UAJRS0UAJRS0UAJRS0UAJRS0UAJRS0UAOopaKBCUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFAC0UuKMUAJRS4oxQAlFLijFACUUuKMUAJRS4oxQAlFLijFACUUuKMUAJRS4oxQAlFLijFACUUuKMUAJRS4oxQAlFLijFACUUuKMUAJRS4oxQAlFLijFACUUuKMUAJRS4oxQAlFLijFACUUuKMUAJRS4oxQAlFLijFACUUuKMUAJRS4oxQAlFLijFACUUuKMUAJRS4oxQAlFLijFACUUuKMUAJRS4oxQAlFLijFACUUuKMUAJRS4oxQAlFLijFACUUuKMUAJRS4oxQAlFLijFACUUuKMUAJRS4oxQAlFLijFACUUuKMUAJRS4oxQAlFLijFACUUuKMUAJRS4oxQAlFLijFACUUuKMUAJRS4oxQAlFLijFACUUuKMUAJRS4oxQA7FGKXFGKBCYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAUU6igBtFOooAbRTqKAG0U6igBtFOooAbRTqKAG0U6igBtFOooAbRTqKAG0U6igBtFOooAbRTqKAG0U6igBtFOooAbRTqKAG0U6igBtFOooAbRTqKAG0U6igBtFOooAbRTqKAG0U6igBtFOooAbRTqKAG0U6igBtFOooAbRTqKAG0U6igBtFOooAbRTqKAG0U6igBtFOooAbRTqKAG0U6igBtFOooAbRTqKAG0U6igBtFOooAbRTqKAG0U6igBtFOooAbRTqKAG0U6igBtFOooAbRTqKAG0U6igBtFOooAbRTqKAG0U6igBtFOooAWiloqhCUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFADqKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBaKXFGKBCUUuKMUAJRS4oxQAlFLijFACUUuKMUAJRS4oxQAlFLijFACUUuKMUAJRS4oxQAlFLijFACUUuKMUAJRS4oxQAlFLijFACUUuKMUAJRS4oxQAlFLijFACUUuKMUAJRS4oxQAlFLijFACUUuKMUAJRS4oxQAlFLijFACUUuKMUAJRS4oxQAlFLijFACUUuKMUAJRS4oxQAlFLijFACUUuKMUAJRS4oxQAlFLijFACUUuKMUAJRS4oxQAlFLijFACUUuKMUAJRS4oxQAlFLijFACUUuKMUAJRS4oxQAlFLijFACUUuKMUAJRS4oxQAlFLijFACUUuKMUAJRS4oxQAlFLijFACUUuKMUAJRS4oxQAlFLijFACUUuKMUALRS0UCEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAFop1FADaKdRQA2inUUANop1FADaKdRQA2inUUANop1FADaKdRQA2inUUANop1FADaKdRQA2inUUANop1FADaKdRQA2inUUANop1FADaKdRQA2inUUANop1FADaKdRQA2inUUANop1FADaKdRQA2inUUANop1FADaKdRQA2inUUANop1FADaKdRQA2inUUANop1FADaKdRQA2inUUANop1FADaKdRQA2inUUANop1FADaKdRQA2inUUANop1FADaKdRQA2inUUANop1FADaKdRQA2inUUANop1FADaKdRQA2inUUANop1FADaKdRQAtFLRTEJRS0UAJRS0UAJRS0UAJRS0UAJRS0UAJRS0UAJRS0UAJRS0UAJRS0UAJRS0UAJRS0UAJRS0UAJRS0UAJRS0UAJRS0UAJRS0UAJRS0UAJRS0UAJRS0UAJRS0UAJRS0UAJRS0UAJRS0UAJRS0UAJRS0UAJRS0UAJRS0UAJRS0UAJRS0UAJRS0UAJRS0UAJRS0UAJRS0UAJRS0UAJRS0UAJRS0UAJRS0UAJRS0UAJRS0UAJRS0UAJRS0UAJRS0UAJRS0UAJRS0UAJRS0UAJRS0UAJRS0UAJRS0UAJRS0UAOopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAFopcUYoASilxRigBKKXFGKAEopcUYoASilxRigBKKXFGKAEopcUYoASilxRigBKKXFGKAEopcUYoASilxRigBKKXFGKAEopcUYoASilxRigBKKXFGKAEopcUYoASilxRigBKKXFGKAEopcUYoASilxRigBKKXFGKAEopcUYoASilxRigBKKXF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FADaKdRQA2inUUANop1FADaKdRQA2inUUANop1FADaKdRQA2inUUANop1FADaKdRQA2inUUANop1FAC0UtFMBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBcUYpaKYhMUYpaKAExRilooATFGKWigBMUYpaKAExRilooATFGKWigBMUYpaKAExRilooATFGKWigBMUYpaKAExRilooATFGKWigBMUYpaKAExRilooATFGKWigBMUYpaKAExRilooATFGKWigBMUYpaKAExRilooATFGKWigBMUYpaKAExRilooATFGKWigBMUYpaKAExRilooATFGKWigBMUYpaKAExRilooATFGKWigBMUYpaKAExRilooATFGKWigBMUYpaKAExRilooATFGKWigBMUYpaKAExRilooATFGKWigBMUYpaKAExRilooATFGKWigBMUYpaKAExRilooATFGKWigBMUYpaKAExRilooATFGKWigBMUYpaKAFopaKBCUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFADqKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBaKdRTENop1FADaKdRQA2inUUANop1FADaKdRQA2inUUANop1FADaKdRQA2inUUANop1FADaKdRQA2inUUANop1FADaKdRQA2inUUANop1FADaKdRQA2inUUANop1FADaKdRQA2inUUANop1FADaKdRQA2inUUANop1FADaKdRQA2inUUANop1FADaKdRQA2inUUANop1FADaKdRQA2inUUANop1FADaKdRQA2inUUANop1FADaKdRQA2inUUANop1FADaKdRQA2inUUANop1FADaKdRQA2inUUANop1FADaKdRQA2inUUANop1FAC4oxS0UAJijFLRQAmKMUtFACYoxS0UAJijFLRQAmKMUtFACYoxS0UAJijFLRQAmKMUtFACYoxS0UAJijFLRQAmKMUtFACYoxS0UAJijFLRQAmKMUtFACYoxS0UAJijFLRQAmKMUtFACYoxS0UAJijFLRQAmKMUtFACYoxS0UAJijFLRQAmKMUtFACYoxS0UAJijFLRQAmKMUtFACYoxS0UAJijFLRQAmKMUtFACYoxS0UAJijFLRQAmKMUtFACYoxS0UAJijFLRQAmKMUtFACYoxS0UAJijFLRQAmKMUtFACYoxS0UAJijFLRQAmKMUtFACYoxS0UAJijFLRQAmKMUtFACYoxS0UAJijFLRQAmKMUtFACYoxS0UAJijFLRQAuKMUtFAhMUYpaKAExRilooATFGKWigBMUYpaKAExRilooATFGKWigBMUYpaKAExRilooATFGKWigBMUYpaKAExRilooATFGKWigBMUYpaKAExRilooATFGKWigBMUYpaKAExRilooATFGKWigBMUYpaKAExRilooATFGKWigBMUYpaKAExRilooATFGKWigBMUYpaKAExRilooATFGKWigBMUYpaKAExRilooATFGKWigBMUYpaKAExRilooATFGKWigBMUYpaKAExRilooATFGKWigBMUYpaKAExRilooATFGKWigBMUYpaKAExRilooATFGKWigBMUYpaKAExRilooATFGKWigBMUYpaKAExRilooATFGKWigBMUYpaKAFopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAHUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFAC0U6igkbRTqKAG0U6igBtFOooAbRTqKAG0U6igBtFOooAbRTqKAG0U6igBtFOooAbRTqKAG0U6igBtFOooAbRTqKAG0U6igBtFOooAbRTqKAG0U6igBtFOooAbRTqKAG0U6igBtFOooAbRTqKAG0U6igBtFOooAbRTqKAG0U6igBtFOooAbRTqKAG0U6igBtFOooAbRTqKAG0U6igBtFOooAbRTqKAG0U6igBtFOooAbRTqKAG0U6igBtFOooAbRTqKAG0U6igBtFOooAbRTqKAG0U6igBtFOooAbRTqKAG0U6igBtFOooAbRTqKADFGKWimAmKMUtFACYoxS0UAJijFLRQAmKMUtFACYoxS0UAJijFLRQAmKMUtFACYoxS0UAJijFLRQAmKMUtFACYoxS0UAJijFLRQAmKMUtFACYoxS0UAJijFLRQAmKMUtFACYoxS0UAJijFLRQAmKMUtFACYoxS0UAJijFLRQAmKMUtFACYoxS0UAJijFLRQAmKMUtFACYoxS0UAJijFLRQAmKMUtFACYoxS0UAJijFLRQAmKMUtFACYoxS0UAJijFLRQAmKMUtFACYoxS0UAJijFLRQAmKMUtFACYoxS0UAJijFLRQAmKMUtFACYoxS0UAJijFLRQAmKMUtFACYoxS0UAJijFLRQAmKMUtFACYoxS0UAJijFLRQAmKMUtFAC0U6igBtFOooAbRTqKAG0U6igBtFOooAbRTqKAG0U6igBtFOooAbRTqKAG0U6igBtFOooAbRTqKAG0U6igBtFOooAbRTqKAG0U6igBtFOooAbRTqKAG0U6igBtFOooAbRTqKAG0U6igBtFOooAbRTqKAG0U6igBtFOooAbRTqKAG0U6igBtFOooAbRTqKAG0U6igBtFOooAbRTqKAG0U6igBtFOooAbRTqKAG0U6igBtFOooAbRTqKAG0U6igBtFOooAbRTqKAG0U6igBtFOooAbRTqKAG0U6igBtFOooAbRTqKAG0U6igBtFOooAWilooEJRS0UAJRS0UAJRS0UAJRS0UAJRS0UAJRS0UAJRS0UAJRS0UAJRS0UAJRS0UAJRS0UAJRS0UAJRS0UAJRS0UAJRS0UAJRS0UAJRS0UAJRS0UAJRS0UAJRS0UAJRS0UAJRS0UAJRS0UAJRS0UAJRS0UAJRS0UAJRS0UAJRS0UAJRS0UAJRS0UAJRS0UAJRS0UAJRS0UAJRS0UAJRS0UAJRS0UAJRS0UAJRS0UAJRS0UAJRS0UAJRS0UAJRS0UAJRS0UAJRS0UAJRS0UAJRS0UAJRS0UAJRS0UAJRS0UAOopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAHUUUUCCiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigD/2Q==" width="800" height="600" loading="lazy"
           alt="Sandy brown gradient labelled desert">
      <figcaption>Desert</figcaption>
    </figure>
    <figure>
      <img src="data:image/jpeg;base64,/9j/4AAQSkZJRgABAQAAAQABAAD/2wBDAAYEBAUEBAYFBQUGBgYHCQ4JCQgICRINDQoOFRIWFhUSFBQXGiEcFxgfGRQUHScdHyIjJSUlFhwpLCgkKyEkJST/2wBDAQYGBgkICREJCREkGBQYJCQkJCQkJCQkJCQkJCQkJCQkJCQkJCQkJCQkJCQkJCQkJCQkJCQkJCQkJCQkJCQkJCT/wAARCAJYAyADASIAAhEBAxEB/8QAHwAAAQUBAQEBAQEAAAAAAAAAAAECAwQFBgcICQoL/8QAtRAAAgEDAwIEAwUFBAQAAAF9AQIDAAQRBRIhMUEGE1FhByJxFDKBkaEII0KxwRVS0fAkM2JyggkKFhcYGRolJicoKSo0NTY3ODk6Q0RFRkdISUpTVFVWV1hZWmNkZWZnaGlqc3R1dnd4eXqDhIWGh4iJipKTlJWWl5iZmqKjpKWmp6ipqrKztLW2t7i5usLDxMXGx8jJytLT1NXW19jZ2uHi4+Tl5ufo6erx8vP09fb3+Pn6/8QAHwEAAwEBAQEBAQEBAQAAAAAAAAECAwQFBgcICQoL/8QAtREAAgECBAQDBAcFBAQAAQJ3AAECAxEEBSExBhJBUQdhcRMiMoEIFEKRobHBCSMzUvAVYnLRChYkNOEl8RcYGRomJygpKjU2Nzg5OkNERUZHSElKU1RVVldYWVpjZGVmZ2hpanN0dXZ3eHl6goOEhYaHiImKkpOUlZaXmJmaoqOkpaanqKmqsrO0tba3uLm6wsPExcbHyMnK0tPU1dbX2Nna4uPk5ebn6Onq8vP09fb3+Pn6/9oADAMBAAIRAxEAPwD5zopcUYr3DnEopcUYoASilxRigBKKXFGKAEopcUYoASilxRigBKKXFGKAEopcUYoASilxRigBKKXFGKAEopcUYoASilxRigBKKXFGKAEopcUYoASilxRigBKKXFGKAEopcUYoASilxRigBKKXFGKAEopcUYoASilxRigBKKXFGKAEopcUYoASilxRigBKKXFGKAEopcUYoASilxRigBKKXFGKAEopcUYoASilxRigBKKXFGKAEopcUYoASilxRigBKKXFGKAEopcUYoASilxRigBKKXFGKAEopcUYoASilxRigBKKXFGKAEopcUYoASilxRigBKKXFGKAEopcUYoASilxRigBKKXFGKAEopcUYoASilxRigBKKXFGKAEopcUYoAXFGKXFGKYxMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoAdijFFFABijFFFABijFFFABijFFFABijFFFABijFFFABijFFFABijFFFABijFFFABijFFFABijFFFABijFFFABijFFFABijFFFABijFFFABijFFFABijFFFABijFFFABijFFFABijFFFABijFFFABijFFFABijFFFABijFFFABijFFFABijFFFABijFFFABijFFFABijFFFABijFFFABijFFFABijFFFABijFFFABijFFFABijFFFABijFFFABijFFFABijFFFABijFFFABijFFFABijFFFABijFFFABijFFFABijFFFABijFFFABijFFFABijFFFABijFFFABijFFFABijFFFADqKMUYpgFFGKMUAFFGKMUAFFGKMUAFFGKMUAFFGKMUAFFGKMUAFFGKMUAFFGKMUAFFGKMUAFFGKMUAFFGKMUAFFGKMUAFFGKMUAFFGKMUAFFGKMUAFFGKMUAFFGKMUAFFGKMUAFFGKMUAFFGKMUAFFGKMUAFFGKMUAFFGKMUAFFGKMUAFFGKMUAFFGKMUAFFGKMUAFFGKMUAFFGKMUAFFGKMUAFFGKMUAFFGKMUAFFGKMUAFFGKMUAFFGKMUAFFGKMUAFFGKMUAFFGKMUAFFGKMUAFFGKMUAFFGKMUAFFGKMUAFFGKMUAFFGKMUAFFGKMUAFFGKMUAFFGKMUAFFGKMUAFFGKMUAOxRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoAXFGKWimMTFGKWigBMUYpaKAExRilooATFGKWigBMUYpaKAExRilooATFGKWigBMUYpaKAExRilooATFGKWigBMUYpaKAExRilooATFGKWigBMUYpaKAExRilooATFGKWigBMUYpaKAExRilooATFGKWigBMUYpaKAExRilooATFGKWigBMUYpaKAExRilooATFGKWigBMUYpaKAExRilooATFGKWigBMUYpaKAExRilooATFGKWigBMUYpaKAExRilooATFGKWigBMUYpaKAExRilooATFGKWigBMUYpaKAExRilooATFGKWigBMUYpaKAExRilooATFGKWigBMUYpaKAExRilooATFGKWigBMUYpaKAExRilooATFGKWigBaKXFGKBiUUuKMUAJRS4oxQAlFLijFACUUuKMUAJRS4oxQAlFLijFACUUuKMUAJRS4oxQAlFLijFACUUuKMUAJRS4oxQAlFLijFACUUuKMUAJRS4oxQAlFLijFACUUuKMUAJRS4oxQAlFLijFACUUuKMUAJRS4oxQAlFLijFACUUuKMUAJRS4oxQAlFLijFACUUuKMUAJRS4oxQAlFLijFACUUuKMUAJRS4oxQAlFLijFACUUuKMUAJRS4oxQAlFLijFACUUuKMUAJRS4oxQAlFLijFACUUuKMUAJRS4oxQAlFLijFACUUuKMUAJRS4oxQAlFLijFACUUuKMUAJRS4oxQAlFLijFACUUuKMUAJRS4oxQAlFLijFACUUuKMUALRS0UwEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAHYoxS0UAJijFLRQAmKMUtFACYoxS0UAJijFLRQAmKMUtFACYoxS0UAJijFLRQAmKMUtFACYoxS0UAJijFLRQAmKMUtFACYoxS0UAJijFLRQAmKMUtFACYoxS0UAJijFLRQAmKMUtFACYoxS0UAJijFLRQAmKMUtFACYoxS0UAJijFLRQAmKMUtFACYoxS0UAJijFLRQAmKMUtFACYoxS0UAJijFLRQAmKMUtFACYoxS0UAJijFLRQAmKMUtFACYoxS0UAJijFLRQAmKMUtFACYoxS0UAJijFLRQAmKMUtFACYoxS0UAJijFLRQAmKMUtFACYoxS0UAJijFLRQAmKMUtFACYoxS0UAJijFLRQAmKMUtFACYoxS0UAJijFLRQAtFLijFMBKKXFGKAEopcUYoASilxRigBKKXFGKAEopcUYoASilxRigBKKXFGKAEopcUYoASilxRigBKKXFGKAEopcUYoASilxRigBKKXFGKAEopcUYoASilxRigBKKXFGKAEopcUYoASilxRigBKKXFGKAEopcUYoASilxRigBKKXFGKAEopcUYoASilxRigBKKXFGKAEopcUYoASilxRigBKKXFGKAEopcUYoASilxRigBKKXFGKAEopcUYoASilxRigBKKXFGKAEopcUYoASilxRigBKKXFGKAEopcUYoASilxRigBKKXFGKAEopcUYoASilxRigBKKXFGKAEopcUYoASilxRigBKKXFGKAEopcUYoASilxRigBKKXFGKACinYoxTGNop2KMUANop2KMUANop2KMUANop2KMUANop2KMUANop2KMUANop2KMUANop2KMUANop2KMUANop2KMUANop2KMUANop2KMUANop2KMUANop2KMUANop2KMUANop2KMUANop2KMUANop2KMUANop2KMUANop2KMUANop2KMUANop2KMUANop2KMUANop2KMUANop2KMUANop2KMUANop2KMUANop2KMUANop2KMUANop2KMUANop2KMUANop2KMUANop2KMUANop2KMUANop2KMUANop2KMUANop2KMUANop2KMUANop2KMUANop2KMUANop2KMUANop2KMUANop2KMUANop2KMUANop2KMUANop2KMUANop2KMUANop2KMUANop2KMUAOxRiiigAxRiiigAxRiiigAxRiiigAxRiiigAxRiiigAxRiiigAxRiiigAxRiiigAxRiiigAxRiiigAxRiiigAxRiiigAxRiiigAxRiiigAxRiiigAxRiiigAxRiiigAxRiiigAxRiiigAxRiiigAxRiiigAxRiiigAxRiiigAxRiiigAxRiiigAxRiiigAxRiiigAxRiiigAxRiiigAxRiiigAxRiiigAxRiiigAxRiiigAxRiiigAxRiiigAxRiiigAxRiiigAxRiiigAxRiiigAxRiiigAxRiiigAxRiiigAxRiiigAxRiiigAxRiiigAxRiiigAxRiiigAxRiiigAxRiiigB1FGKMUwCijFGKACijFGKACijFGKACijFGKACijFGKACijFGKACijFGKACijFGKACijFGKACijFGKACijFGKACijFGKACijFGKACijFGKACijFGKACijFGKACijFGKACijFGKACijFGKACijFGKACijFGKACijFGKACijFGKACijFGKACijFGKACijFGKACijFGKACijFGKACijFGKACijFGKACijFGKACijFGKACijFGKACijFGKACijFGKACijFGKACijFGKACijFGKACijFGKACijFGKACijFGKACijFGKACijFGKACijFGKACijFGKACijFGKACijFGKACijFGKACijFGKAFopaKBiUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFADqKWimAlFLRQAlFLRQAlFLRQAlFLRQAlFLRQAlFLRQAlFLRQAlFLRQAlFLRQAlFLRQAlFLRQAlFLRQAlFLRQAlFLRQAlFLRQAlFLRQAlFLRQAlFLRQAlFLRQAlFLRQAlFLRQAlFLRQAlFLRQAlFLRQAlFLRQAlFLRQAlFLRQAlFLRQAlFLRQAlFLRQAlFLRQAlFLRQAlFLRQAlFLRQAlFLRQAlFLRQAlFLRQAlFLRQAlFLRQAlFLRQAlFLRQAlFLRQAlFLRQAlFLRQAlFLRQAlFLRQAlFLRQAlFLRQAlFLRQAtFLijFACUUuKMUAJRS4oxQAlFLijFACUUuKMUAJRS4oxQAlFLijFACUUuKMUAJRS4oxQAlFLijFACUUuKMUAJRS4oxQAlFLijFACUUuKMUAJRS4oxQAlFLijFACUUuKMUAJRS4oxQAlFLijFACUUuKMUAJRS4oxQAlFLijFACUUuKMUAJRS4oxQAlFLijFACUUuKMUAJRS4oxQAlFLijFACUUuKMUAJRS4oxQAlFLijFACUUuKMUAJRS4oxQAlFLijFACUUuKMUAJRS4oxQAlFLijFACUUuKMUAJRS4oxQAlFLijFACUUuKMUAJRS4oxQAlFLijFACUUuKMUAJRS4oxQAlFLijFACUUuKMUAJRS4oxQAlFLijFACUUuKMUALRS0UwEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAFop1FAxtFOooAbRTqKAG0U6igBtFOooAbRTqKAG0U6igBtFOooAbRTqKAG0U6igBtFOooAbRTqKAG0U6igBtFOooAbRTqKAG0U6igBtFOooAbRTqKAG0U6igBtFOooAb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AJRS0UAJRS0UAJRS0UAJRS0UAJRS0UAJRS0UAJRS0UAJRS0UAJRS0UAOooxRimAUUYoxQAUUYoxQAUUYoxQAUUYoxQAUUYoxQAUUYoxQAUUYoxQAUUYoxQAUUYoxQAUUYoxQAUUYoxQAUUYoxQAUUYoxQAUUYoxQAUUYoxQAUUYoxQAUUYoxQAUUYoxQAUUYoxQAUUYoxQAUUYoxQAUUYoxQAUUYoxQAUUYoxQAUUYoxQAUUYoxQAUUYoxQAUUYoxQAUUYoxQAUUYoxQAUUYoxQAUUYoxQAUUYoxQAUUYoxQAUUYoxQAUUYoxQAUUYoxQAUUYoxQAUUYoxQAUUYoxQAUUYoxQAUUYoxQAUUYoxQAUUYoxQAUUYoxQAUUYoxQAUUYoxQAUUYoxQAUUYoxQAtFLRQMSilooASilooASilooASilooASilooASilooASilooASilooASilooASilooASilooASilooASilooASilooASilooASilooASilooASilooASilooASilooASilooASilooASilooASilooASilooASilooASilooASilooASilooASilooASilooASilooASilooASilooASilooASilooASilooASilooASilooASilooASilooASilooASilooASilooASilooASilooASilooASilooASilooAdRS0UwEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAFopcUYoASilxRigBKKXFGKAEopcUYoASilxRigBKKXFGKAEopcUYoASilxRigBKKXFGKAEopcUYoASilxRigBKKXFGKAEopcUYoASilxRigBKKXFGKAEopcUYoASilxRigBKKXFGKAEopcUYoASilxRigBKKXFGKAEopcUYoASilxRigBKKXFGKAEopcUYoASilxRigBKKXFGKAEopcUYoASilxRigBKKXFGKAEopcUYoASilxRigBKKXFGKAEopcUYoASilxRigBKKXFGKAEopcUYoASilxRigBKKXFGKAEopcUYoASilxRigBKKXFGKAEopcUYoASilxRigBKKXFGKAEopcUYoASilxRigBKKXFGKAEopcUYoASilxRigBaKWimMSilooASilooASilooASilooASilooASilooASilooASilooASilooASilooASilooASilooASilooASilooASilooASilooASilooASilooASilooASilooASilooASilooASilooASilooASilooASilooASilooASilooASilooASilooASilooASilooASilooASilooASilooASilooASilooASilooASilooASilooASilooASilooASilooASilooASilooASilooASilooASilooASilooAWinUUwG0U6igBtFOooAbRTqKAG0U6igBtFOooAbRTqKAG0U6igBtFOooAbRTqKAG0U6igBtFOooAbRTqKAG0U6igBtFOooAbRTqKAG0U6igBtFOooAbRTqKAG0U6igBtFOooAbRTqKAG0U6igBtFOooAbRTqKAG0U6igBtFOooAbRTqKAG0U6igBtFOooAbRTqKAG0U6igBtFOooAbRTqKAG0U6igBtFOooAbRTqKAG0U6igBtFOooAbRTqKAG0U6igBtFOooAbRTqKAG0U6igBtFOooAbRTqKAG0U6igBtFOooAbRTqKAG0U6igBaKXFGKAEopcUYoASilxRigBKKXFGKAEopcUYoASilxRigBKKXFGKAEopcUYoASilxRigBKKXFGKAEopcUYoASilxRigBKKXFGKAEopcUYoASilxRigBKKXFGKAEopcUYoASilxRigBKKXFGKAEopcUYoASilxRigBKKXFGKAEopcUYoASilxRigBKKXFGKAEopcUYoASilxRigBKKXFGKAEopcUYoASilxRigBKKXFGKAEopcUYoASilxRigBKKXFGKAEopcUYoASilxRigBKKXFGKAEopcUYoASilxRigBKKXFGKAEopcUYoASilxRigBKKXFGKAEopcUYoASilxRigBKKXFGKAEopcUYoASilxRigBKKXFGKAEopcUYoAKKdRTAbRTqKAG0U6igBtFOooAbRTqKAG0U6igBtFOooAbRTqKAG0U6igBtFOooAbRTqKAG0U6igBtFOooAbRTqKAG0U6igBtFOooAbRTqKAG0U6igBtFOooAbRTqKAG0U6igBtFOooAbRTqKAG0U6igBtFOooAbRTqKAG0U6igBtFOooAbRTqKAG0U6igBtFOooAbRTqKAG0U6igBtFOooAbRTqKAG0U6igBtFOooAbRTqKAG0U6igBtFOooAbRTqKAG0U6igBtFOooAbRTqKAG0U6igBtFOooAbRTqKAG0U6igBtFOooAbRTqKAFopaKBiUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFADqKMUYpjCijFGKACijFGKACijFGKACijFGKACijFGKACijFGKACijFGKACijFGKACijFGKACijFGKACijFGKACijFGKACijFGKACijFGKACijFGKACijFGKACijFGKACijFGKACijFGKACijFGKACijFGKACijFGKACijFGKACijFGKACijFGKACijFGKACijFGKACijFGKACijFGKACijFGKACijFGKACijFGKACijFGKACijFGKACijFGKACijFGKACijFGKACijFGKACijFGKACijFGKACijFGKACijFGKACijFGKACijFGKACijFGKACijFGKACijFGKACijFGKACijFGKAFopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAHUUtFMBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBKKWigBaKXFGKYCUUuKMUAJRS4oxQAlFLijFACUUuKMUAJRS4oxQAlFLijFACUUuKMUAJRS4oxQAlFLijFACUUuKMUAJRS4oxQAlFLijFACUUuKMUAJRS4oxQAlFLijFACUUuKMUAJRS4oxQAlFLijFACUUuKMUAJRS4oxQAlFLijFACUUuKMUAJRS4oxQAlFLijFACUUuKMUAJRS4oxQAlFLijFACUUuKMUAJRS4oxQAlFLijFACUUuKMUAJRS4oxQAlFLijFACUUuKMUAJRS4oxQAlFLijFACUUuKMUAJRS4oxQAlFLijFACUUuKMUAJRS4oxQAlFLijFACUUuKMUAJRS4oxQAlFLijFACUUuKMUAJRS4oxQAlFLijFACUUuKMUALRS0UDEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAEopaKAFop1FMBtFOooAbRTqKAG0U6igBtFOooAbRTqKAG0U6igBtFOooAbRTqKAG0U6igBtFOooAbRTqKAG0U6igBtFOooAbRTqKAG0U6igBtFOooAbRTqKAG0U6igBtFOooAbRTqKAG0U6igBtFOooAbRTqKAG0U6igBtFOooAbRTqKAG0U6igBtFOooAbRTqKAG0U6igBtFOooAbRTqKAG0U6igBtFOooAbRTqKAG0U6igBtFOooAbRTqKAG0U6igBtFOooAbRTqKAG0U6igBtFOooAbRTqKAG0U6igBtFOooAbRTqKAG0U6igBtFOooAWilxRigBKKXFGKAEopcUYoASilxRigBKKXFGKAEopcUYoASilxRigBKKXFGKAEopcUYoASilxRigBKKXFGKAEopcUYoASilxRigBKKXFGKAEopcUYoASilxRigBKKXFGKAEopcUYoASilxRigBKKXFGKAEopcUYoASilxRigBKKXFGKAEopcUYoASilxRigBKKXFGKAEopcUYoASilxRigBKKXFGKAEopcUYoASilxRigBKKXFGKAEopcUYoASilxRigBKKXFGKAEopcUYoASilxRigBKKXFGKAEopcUYoASilxRigBKKXFGKAEopcUYoASilxRigBKKXFGKAEopcUYoASilxRigBKKXFGKAEopcUYoASilxRigBKKXFGKACiiimAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAf//Z" width="800" height="600" loading="lazy"
           alt="Dark navy to purple gradient labelled night">
      <figcaption>Night</figcaption>
    </figure>
    <figure>
      <img src="data:image/jpeg;base64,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AMxRin4oxQAzFGKfijFADMUYp+KMUAMxRin4oxQAzFGKfijFADMUYp+KMUAMxRin4oxQAzFGKfijFADMUYp+KMUAMxRin4oxQAzFGKfijFADMUYp+KMUAMxRin4oxQAuKMUtFK5QmKMUtFFwExRiloouAmKMUtFFwExRiloouAmKMUtFFwExRiloouAmKMUtFFwExRiloouAmKMUtFFwExRiloouAmKMUtFFwExRiloouAmKMUtFFwExRiloouAmKMUtFFwExRiloouAmKMUtFFwExRiloouAmKMUtFFwExRiloouAmKMUtFFwExRiloouAmKMUtFFwExRiloouAmKMUtFFwExRiloouAmKMUtFFwExRiloouAmKMUtFFwExRiloouAmKMUtFFwExRiloouAmKMUtFFwExRiloouAmKMUtFFwExRiloouAmKMUtFFwExRiloouAmKMUtFFwExRiloouAmKMUtFFwExRiloouAmKMUtFFwExRiloouAmKMUtFFwExRiloouAmKMUtFFwExRiloouAmKMUtFFwFop2KMUrjG0U7FGKLgNop2KMUXAbRTsUYouA2inYoxRcBtFOxRii4DaKdijFFwG0U7FGKLgNop2KMUXAbRTsUYouA2inYoxRcBtFOxRii4DaKdijFFwG0U7FGKLgNop2KMUXAbRTsUYouA2inYoxRcBtFOxRii4DaKdijFFwG0U7FGKLgNop2KMUXAbRTsUYouA2inYoxRcBtFOxRii4DaKdijFFwG0U7FGKLgNop2KMUXAbRTsUYouA2inYoxRcBtFOxRii4DaKdijFFwG0U7FGKLgNop2KMUXAbRTsUYouA2inYoxRcBtFOxRii4DaKdijFFwG0U7FGKLgNop2KMUXAbRTsUYouA2inYoxRcBtFOxRii4DaKdijFFwG0U7FGKLgNop2KMUXAbRTsUYouA2inYoxRcBtFOxRii4DaKdijFFwG0U7FGKLgLijFLijFIYmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUALRTsUYpDG0U7FGKAG0U7FGKAG0U7FGKAG0U7FGKAG0U7FGKAG0U7FGKAG0U7FGKAG0U7FGKAG0U7FGKAG0U7FGKAG0U7FGKAG0U7FGKAG0U7FGKAG0U7FGKAG0U7FGKAG0U7FGKAG0U7FGKAG0U7FGKAG0U7FGKAG0U7FGKAG0U7FGKAG0U7FGKAG0U7FGKAG0U7FGKAG0U7FGKAG0U7FGKAG0U7FGKAG0U7FGKAG0U7FGKAG0U7FGKAG0U7FGKAG0U7FGKAG0U7FGKAG0U7FGKAG0U7FGKAG0U7FGKAG0U7FGKAG0U7FGKAG0U7FGKAG0U7FGKAG0U7FGKAG0U7FGKAG0U7FGKAG0U7FGKAG0U7FGKAG0U7FGKAG0U7FGKAG0U7FGKAG0U7FGKAHYoxS4oxUjsJijFLijFAWExRilxRigLCYoxS4oxQFhMUYpcUYoCwmKMUuKMUBYTFGKXFGKAsJijFLijFAWExRilxRigLCYoxS4oxQFhMUYpcUYoCwmKMUuKMUBYTFGKXFGKAsJijFLijFAWExRilxRigLCYoxS4oxQFhMUYpcUYoCwmKMUuKMUBYTFGKXFGKAsJijFLijFAWExRilxRigLCYoxS4oxQFhMUYpcUYoCwmKMUuKMUBYTFGKXFGKAsJijFLijFAWExRilxRigLCYoxS4oxQFhMUYpcUYoCwmKMUuKMUBYTFGKXFGKAsJijFLijFAWExRilxRigLCYoxS4oxQFhMUYpcUYoCwmKMUuKMUBYTFGKXFGKAsJijFLijFAWExRilxRigLCYoxS4oxQFhMUYpcUYoCwmKMUuKMUBYTFGKXFGKAsJijFLijFAWExRilxRigLCYoxS4oxQFhMUYpcUYoCwmKMUuKMUBYTFGKXFGKAsJijFLijFAWFxRinYoxRcobijFOxRii4DcUYp2KMUXAbijFOxRii4DcUYp2KMUXAbijFOxRii4DcUYp2KMUXAbijFOxRii4DcUYp2KMUXAbijFOxRii4DcUYp2KMUXAbijFOxRii4DcUYp2KMUXAbijFOxRii4DcUYp2KMUXAbijFOxRii4DcUYp2KMUXAbijFOxRii4DcUYp2KMUXAbijFOxRii4DcUYp2KMUXAbijFOxRii4DcUYp2KMUXAbijFOxRii4DcUYp2KMUXAbijFOxRii4DcUYp2KMUXAbijFOxRii4DcUYp2KMUXAbijFOxRii4DcUYp2KMUXAbijFOxRii4DcUYp2KMUXAbijFOxRii4DcUYp2KMUXAbijFOxRii4DcUYp2KMUXAbijFOxRii4DcUYp2KMUXAbijFOxRii4DcUYp2KMUXAbijFOxRii4DcUYp2KMUXAbijFOxRii4DcUYp2KMUXAbijFOxRii4DcUYp2KMUXAbijFOxRii4DcUYp2KMUXAbijFOxRii4C4oxTsUYpDsNxRinYoxQFhuKMU7FGKAsNxRinYoxQFhuKMU7FGKAsNxRinYoxQFhuKMU7FGKAsNxRinYoxQFhuKMU7FGKAsNxRinYoxQFhuKMU7FGKAsNxRinYoxQFhuKMU7FGKAsNxRinYoxQFhuKMU7FGKAsNxRinYoxQFhuKMU7FGKAsNxRinYoxQFhuKMU7FGKAsNxRinYoxQFhuKMU7FGKAsNxRinYoxQFhuKMU7FGKAsNxRinYoxQFhuKMU7FGKAsNxRinYoxQFhuKMU7FGKAsNxRinYoxQFhuKMU7FGKAsNxRinYoxQFhuKMU7FGKAsNxRinYoxQFhuKMU7FGKAsNxRinYoxQFhuKMU7FGKAsNxRinYoxQFhuKMU7FGKAsNxRinYoxQFhuKMU7FGKAsNxRinYoxQFhuKMU7FGKAsNxRinYoxQFhuKMU7FGKAsNxRinYoxQFhuKMU7FGKAsNxRinYoxQFhuKMU7FGKAsNxRinYoxQFhuKMU7FGKAsNxRinYoxQFhcUYpcUYpFCYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQA7FGKWikMTFGKWigBMUYpaKAExRilooATFGKWigBMUYpaKAExRilooATFGKWigBMUYpaKAExRilooATFGKWigBMUYpaKAExRilooATFGKWigBMUYpaKAExRilooATFGKWigBMUYpaKAExRilooATFGKWigBMUYpaKAExRilooATFGKWigBMUYpaKAExRilooATFGKWigBMUYpaKAExRilooATFGKWigBMUYpaKAExRilooATFGKWigBMUYpaKAExRilooATFGKWigBMUYpaKAExRilooATFGKWigBMUYpaKAExRilooATFGKWigBMUYpaKAExRilooATFGKWigBMUYpaKAExRilooATFGKWigBMUYpaKAExRilooATFGKWigBcUYpcUYpDExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigB2KMU6ikUNxRinUUANxRinUUANxRinUUANxRinUUANxRinUUANxRinUUANxRinUUANxRinUUANxRinUUANxRinUUANxRinUUANxRinUUANxRinUUANxRinUUANxRinUUANxRinUUANxRinUUANxRinUUANxRinUUANxRinUUANxRinUUANxRinUUANxRinUUANxRinUUANxRinUUANxRinUUANxRinUUANxRinUUANxRinUUANxRinUUANxRinUUANxRinUUANxRinUUANxRinUUANxRinUUANxRinUUANxRinUUANxRinUUANxRinUUANxRinUUANxRinUUANxRinUUANxRinUUANxRinUUANxRinUUANxRinUUANxRinUUANxRinUUANxRinUUALRS4oxSuOwlFLijFFwsJRS4oxRcLCUUuKMUXCwlFLijFFwsJRS4oxRcLCUUuKMUXCwlFLijFFwsJRS4oxRcLCUUuKMUXCwlFLijFFwsJRS4oxRcLCUUuKMUXCwlFLijFFwsJRS4oxRcLCUUuKMUXCwlFLijFFwsJRS4oxRcLCUUuKMUXCwlFLijFFwsJRS4oxRcLCUUuKMUXCwlFLijFFwsJRS4oxRcLCUUuKMUXCwlFLijFFwsJRS4oxRcLCUUuKMUXCwlFLijFFwsJRS4oxRcLCUUuKMUXCwlFLijFFwsJRS4oxRcLCUUuKMUXCwlFLijFFwsJRS4oxRcLCUUuKMUXCwlFLijFFwsJRS4oxRcLCUUuKMUXCwlFLijFFwsJRS4oxRcLCUUuKMUXCwlFLijFFwsJRS4oxRcLCUUuKMUXCwlFLijFFwsJRS4oxRcLCUUuKMUXCwlFLijFFwsLijFOopDG4oxTqKAG4oxTqKAG4oxTqKAG4oxTqKAG4oxTqKAG4oxTqKAG4oxTqKAG4oxTqKAG4oxTqKAG4oxTqKAG4oxTqKAG4oxTqKAG4oxTqKAG4oxTqKAG4oxTqKAG4oxTqKAG4oxTqKAG4oxTqKAG4oxTqKAG4oxTqKAG4oxTqKAG4oxTqKAG4oxTqKAG4oxTqKAG4oxTqKAG4oxTqKAG4oxTqKAG4oxTqKAG4oxTqKAG4oxTqKAG4oxTqKAG4oxTqKAG4oxTqKAG4oxTqKAG4oxTqKAG4oxTqKAG4oxTqKAG4oxTqKAG4oxTqKAG4oxTqKAG4oxTqKAG4oxTqKAG4oxTqKAG4oxTqKAG4oxTqKAG4oxTqKAG4oxTqKAG4oxTqKAG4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jFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAtFOxRikMbRTsUYoAbRTsUYoAbRTsUYoAbRTsUYoAbRTsUYoAbRTsUYoAbRTsUYoAbRTsUYoAbRTsUYoAbRTsUYoAbRTsUYoAbRTsUYoAbRTsUYoAbRTsUYoAbRTsUYoAbRTsUYoAbRTsUYoAbRTsUYoAbRTsUYoAbRTsUYoAbRTsUYoAbRTsUYoAbRTsUYoAbRTsUYoAbRTsUYoAbRTsUYoAbRTsUYoAbRTsUYoAbRTsUYoAbRTsUYoAbRTsUYoAbRTsUYoAbRTsUYoAbRTsUYoAbRTsUYoAbRTsUYoAbRTsUYoAbRTsUYoAbRTsUYoAbRTsUYoAbRTsUYoAbRTsUYoAbRTsUYoAbRTsUYoAbRTsUYoAbRTsUYoAbRTsUYoAbRTsUYoAbRTsUYoAXFGKXFGKChMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoATFGKXFGKAExRilxRigBMUYpcUYoAXFGKdijFIY3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADcUYp2KMUANxRinYoxQA3FGKdijFADqKXFGKVx2EopcUYouFhKKXFGKLhYSilxRii4WEopcUYouFhKKXFGKLhYSilxRii4WEopcUYouFhKKXFGKLhYSilxRii4WEopcUYouFhKKXFGKLhYSilxRii4WEopcUYouFhKKXFGKLhYSilxRii4WEopcUYouFhKKXFGKLhYSilxRii4WEopcUYouFhKKXFGKLhYSilxRii4WEopcUYouFhKKXFGKLhYSilxRii4WEopcUYouFhKKXFGKLhYSilxRii4WEopcUYouFhKKXFGKLhYSilxRii4WEopcUYouFhKKXFGKLhYSilxRii4WEopcUYouFhKKXFGKLhYSilxRii4WEopcUYouFhKKXFGKLhYSilxRii4WEopcUYouFhKKXFGKLhYSilxRii4WEopcUYouFhKKXFGKLhYSilxRii4WEopcUYouFhKKXFGKLhYSilxRii4WEopcUYouFhcUYpcUYpFCYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQA7FGKdRSGNxRinUUANxRinUUANxRinUUANxRinUUANxRinUUANxRinUUANxRinUUANxRinUUANxRinUUANxRinUUANxRinUUANxRinUUANxRinUUANxRinUUANxRinUUANxRinUUANxRinUUANxRinUUANxRinUUANxRinUUANxRinUUANxRinUUANxRinUUANxRinUUANxRinUUANxRinUUANxRinUUANxRinUUANxRinUUANxRinUUANxRinUUANxRinUUANxRinUUANxRinUUANxRinUUANxRinUUANxRinUUANxRinUUANxRinUUANxRinUUANxRinUUANxRinUUANxRinUUANxRinUUANxRinUUANxRinUUANxRinUUANxRinUUANxRinUUALijFLijFIYmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAJijFLijFACYoxS4oxQAmKMUuKMUAOxRilopXKExRiloouAmKMUtFFwExRiloouAmKMUtFFwExRiloouAmKMUtFFwExRiloouAmKMUtFFwExRiloouAmKMUtFFwExRiloouAmKMUtFFwExRiloouAmKMUtFFwExRiloouAmKMUtFFwExRiloouAmKMUtFFwExRiloouAmKMUtFFwExRiloouAmKMUtFFwExRiloouAmKMUtFFwExRiloouAmKMUtFFwExRiloouAmKMUtFFwExRiloouAmKMUtFFwExRiloouAmKMUtFFwExRiloouAmKMUtFFwExRiloouAmKMUtFFwExRiloouAmKMUtFFwExRiloouAmKMUtFFwExRiloouAmKMUtFFwExRiloouAmKMUtFFwExRiloouAmKMUtFFwExRiloouAmKMUtFFwExRiloouAtFLijFK4xKKXFGKLgJRS4oxRcBKKXFGKLgJRS4oxRcBKKXFGKLgJRS4oxRcBKKXFGKLgJRS4oxRcBKKXFGKLgJRS4oxRcBKKXFGKLgJRS4oxRcBKKXFGKLgJRS4oxRcBKKXFGKLgJRS4oxRcBKKXFGKLgJRS4oxRcBKKXFGKLgJRS4oxRcBKKXFGKLgJRS4oxRcBKKXFGKLgJRS4oxRcBKKXFGKLgJRS4oxRcBKKXFGKLgJRS4oxRcBKKXFGKLgJRS4oxRcBKKXFGKLgJRS4oxRcBKKXFGKLgJRS4oxRcBKKXFGKLgJRS4oxRcBKKXFGKLgJRS4oxRcBKKXFGKLgJRS4oxRcBKKXFGKLgJRS4oxRcBKKXFGKLgJRS4oxRcBKKXFGKLgJRS4oxRcBKKXFGKLgJRS4oxRcBKKXFGKLgOxRilopDExRilooATFGKWigBMUYpaKAExRilooATFGKWigBMUYpaKAExRilooATFGKWigBMUYpaKAExRilooATFGKWigBMUYpaKAExRilooATFGKWigBMUYpaKAExRilooATFGKWigBMUYpaKAExRilooATFGKWigBMUYpaKAExRilooATFGKWigBMUYpaKAExRilooATFGKWigBMUYpaKAExRilooATFGKWigBMUYpaKAExRilooATFGKWigBMUYpaKAExRilooATFGKWigBMUYpaKAExRilooATFGKWigBMUYpaKAExRilooATFGKWigBMUYpaKAExRilooATFGKWigBMUYpaKAExRilooATFGKWigBMUYpaKAExRilooAdRS0UhiUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFACUUtFAC4oxTsUYpXKG4oxTsUYouA3FGKdijFFwG4oxTsUYouA3FGKdijFFwG4oxTsUYouA3FGKdijFFwG4oxTsUYouA3FGKdijFFwG4oxTsUYouA3FGKdijFFwG4oxTsUYouA3FGKdijFFwG4oxTsUYouA3FGKdijFFwG4oxTsUYouA3FGKdijFFwG4oxTsUYouA3FGKdijFFwG4oxTsUYouA3FGKdijFFwG4oxTsUYouA3FGKdijFFwG4oxTsUYouA3FGKdijFFwG4oxTsUYouA3FGKdijFFwG4oxTsUYouA3FGKdijFFwG4oxTsUYouA3FGKdijFFwG4oxTsUYouA3FGKdijFFwG4oxTsUYouA3FGKdijFFwG4oxTsUYouA3FGKdijFFwG4oxTsUYouA3FGKdijFFwG4oxTsUYouA3FGKdijFFwG4oxTsUYouA3FGKdijFFwG4oxTsUYouA3FGKdijFFwG4oxTsUYouA3FGKdijFFwG4oxTsUYouA3FGKdijFFwG4oxTsUYouAuKMUtFIoTFGKWigBMUYpaKAExRilooATFGKWigBMUYpaKAExRilooATFGKWigBMUYpaKAExRilooATFGKWigBMUYpaKAExRilooATFGKWigBMUYpaKAExRilooATFGKWigBMUYpaKAExRilooATFGKWigBMUYpaKAExRilooATFGKWigBMUYpaKAExRilooATFGKWigBMUYpaKAExRilooATFGKWigBMUYpaKAExRilooATFGKWigBMUYpaKAExRilooATFGKWigBMUYpaKAExRilooATFGKWigBMUYpaKAExRilooATFGKWigBMUYpaKAExRilooATFGKWigBMUYpaKAExRilooATFGKWigBMUYpaKAExRilooATFGKWigB1FOxRikMbRTsUYoAbRTsUYoAbRTsUYoAbRTsUYoAbRTsUYoAbRTsUYoAbRTsUYoAbRTsUYoAbRTsUYoAbRTsUYoAbRTsUYoAbRTsUYoAbRTsUYoAbRTsUYoAbRTsUYoAbRTsUYoAbRTsUYoAbRTsUYoAbRTsUYoAbRTsUYoAbRTsUYoAbRTsUYoAbRTsUYoAbRTsUYoAbRTsUYoAbRTsUYoAbRTsUYoAbRTsUYoAbRTsUYoAbRTsUYoAbRTsUYoAbRTsUYoAbRTsUYoAbRTsUYoAbRTsUYoAbRTsUYoAbRTsUYoAbRTsUYoAbRTsUYoAbRTsUYoAbRTsUYoAbRTsUYoAbRTsUYoAbRTsUYoAbRTsUYoAbRTsUYoAbRTsUYoAbRTsUYoAbRTsUYoAXFGKXFGKVxiYoxS4oxRcBMUYpcUYouAmKMUuKMUXATFGKXFGKLgJijFLijFFwExRilxRii4CYoxS4oxRcBMUYpcUYouAmKMUuKMUXATFGKXFGKLgJijFLijFFwExRilxRii4CYoxS4oxRcBMUYpcUYouAmKMUuKMUXATFGKXFGKLgJijFLijFFwExRilxRii4CYoxS4oxRcBMUYpcUYouAmKMUuKMUXATFGKXFGKLgJijFLijFFwExRilxRii4CYoxS4oxRcBMUYpcUYouAmKMUuKMUXATFGKXFGKLgJijFLijFFwExRilxRii4CYoxS4oxRcBMUYpcUYouAmKMUuKMUXATFGKXFGKLgJijFLijFFwExRilxRii4CYoxS4oxRcBMUYpcUYouAmKMUuKMUXATFGKXFGKLgJijFLijFFwExRilxRii4CYoxS4oxRcBMUYpcUYouAmKMUuKMUXATFGKXFGKLgJijFLijFFwExRilxRii4CYoxS4oxRcBaKKKBhRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQAUUUUAFFFFABRRRQB//2Q==" width="800" height="600" loading="lazy"
           alt="Green to yellow gradient labelled meadow">
      <figcaption>Meadow</figcaption>
    </figure>
  </div>
</template>
<template id="lab-14"><style>body { font-family: Arial, sans-serif; max-width: 700px; margin: 0 auto; padding: 16px; }
section { margin-bottom: 30px; }
h2 { border-bottom: 1px solid #ccc; }

.icon { width: 48px; height: 48px; fill: currentColor; }
.btn { color: #444; }
.btn:hover { color: crimson; }

canvas { border: 1px solid #333; max-width: 100%; }
</style>
  <a href="?#wk-14">← Portfolio</a> · <a href="https://github.com/geahid/WST-WEEK14-LAB">Week 14 source</a>
  <h1>Canvas &amp; SVG</h1>

  <section>
    <h2>1. Inline SVG (hover to change colour)</h2>
    <p class="btn">
      <svg class="icon" viewBox="0 0 24 24" role="img">
        <title>Home</title>
        <path d="M12 3 L2 12 H5 V21 H10 V15 H14 V21 H19 V12 H22 Z"/>
      </svg>
      Home
    </p>
    <p class="btn">
      <svg class="icon" viewBox="0 0 24 24" aria-hidden="true">
        <circle cx="12" cy="12" r="9"/>
      </svg>
      Decorative icon (hidden from screen readers)
    </p>
  </section>

  <section>
    <h2>2. SVG as an image</h2>
    <img src="data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHZpZXdCb3g9IjAgMCAxMDAgMTAwIj4KICA8dGl0bGU+TG9nbzwvdGl0bGU+CiAgPGNpcmNsZSBjeD0iNTAiIGN5PSI1MCIgcj0iNDAiIGZpbGw9InRlYWwiLz4KICA8cGF0aCBkPSJNMzAgNTUgTDQ1IDcwIEw3MiAzNSIgZmlsbD0ibm9uZSIgc3Ryb2tlPSJ3aGl0ZSIgc3Ryb2tlLXdpZHRoPSI4Ii8+Cjwvc3ZnPgo=" width="80" height="80" alt="Teal circle with a white tick">
    <p>Same file, but page CSS can't style it.</p>
  </section>

  <section>
    <h2>3. Canvas shapes</h2>
    <canvas id="shapes" width="400" height="150"></canvas>
  </section>

  <section>
    <h2>4. Canvas animation</h2>
    <canvas id="anim" width="400" height="150"></canvas>
  </section>


</template>
<template id="lab-2"><style>
      body {
        max-width: 70ch;
        margin: auto;
        padding: 1rem;
        font: 1rem/1.6 system-ui;
      }
      img {
        max-width: 100%;
        height: auto;
      }
    </style>
    <a href="?#wk-2">← Week 2</a>

    <h1>Hi, I'm Geahid!</h1>

    <p>
      This semester, I want to learn more about web development and improve my
      skills in HTML, CSS, and JavaScript. I want to build useful and
      interactive websites that can help students in their daily activities.
    </p>

    <h2>Useful Website</h2>

    <p>
      I use
      <a href="https://www.w3schools.com/"> W3Schools </a>
      to learn programming and web development.
    </p>
  </template>
<template id="lab-3"><style>
      body {
        max-width: 70ch;
        margin: auto;
        padding: 1rem;
        font: 1rem/1.6 system-ui;
      }
      img {
        max-width: 100%;
        height: auto;
      }
    </style>
    <a href="?#wk-3">← Week 3</a>

    <a href="#main-content">Skip to main content</a>

    <header>
      <h1>Student Organization Announcement Board</h1>

      <nav>
        <ul>
          <li><a href="#announcements">Announcements</a></li>
          <li><a href="#activities">Activities</a></li>
          <li><a href="#reminders">Reminders</a></li>
          <li><a href="#contact">Contact Information</a></li>
        </ul>
      </nav>
    </header>

    <main id="main-content">
      <article id="announcements">
        <h2>Latest Announcements</h2>

        <section>
          <h3>General Meeting</h3>

          <p>
            All student organization members are invited to the upcoming general
            meeting on
            <time datetime="2026-10-10">October 10, 2026</time>.
          </p>

          <p>
            The meeting will cover upcoming activities, membership updates, and
            plans for the semester.
          </p>
        </section>

        <section>
          <h3>Membership Updates</h3>

          <p>
            Students who want to join the organization may register during the
            scheduled membership period.
          </p>

          <ul>
            <li>Bring your student ID.</li>
            <li>Complete the membership form.</li>
            <li>Attend the orientation session.</li>
          </ul>
        </section>
      </article>

      <article id="activities">
        <h2>Upcoming Activities</h2>

        <div>
          <h3>Community Clean-Up</h3>

          <p>
            Members will participate in a community clean-up activity this
            Saturday morning.
          </p>
        </div>

        <div>
          <h3>Student Workshop</h3>

          <p>
            A workshop about basic web development will be held for interested
            students.
          </p>

          <ol>
            <li>Register for the workshop.</li>
            <li>Bring your own laptop.</li>
            <li>Attend the workshop on time.</li>
          </ol>
        </div>

        <p>
          <a href="#announcements">Return to the latest announcements</a>
        </p>
      </article>

      <aside id="reminders">
        <h2>Important Reminders</h2>

        <ul>
          <li>Bring your student ID.</li>
          <li>Attend meetings on time.</li>
          <li>Check the announcement board regularly.</li>
        </ul>

        <p>
          For more information about student activities, visit
          <a
            href="https://www.unesco.org/"
            target="_blank"
            rel="noopener noreferrer"
          >
            the UNESCO website </a
          >.
        </p>
      </aside>

      <section id="contact">
        <h2>Contact Information</h2>

        <p>
          For questions about the organization, contact the student organization
          officers through the school office.
        </p>

        <p>
          <a href="#main-content">Back to main content</a>
        </p>
      </section>
    </main>

    <footer>
      <p>&copy; 2026 Student Organization. All rights reserved.</p>
    </footer>
  </template>
<template id="lab-4"><style>/*
Real phone test observations:
1. The real phone showed slightly different text wrapping compared with DevTools emulation.
2. The navigation links were easier to tap on the real touchscreen because each link has a 44px minimum height.
3. The real phone's browser address bar changed the available screen height compared with DevTools.

Fix made:
I added min-height: 44px and padding to the navigation links so they have a comfortable touch area on a real phone.
*/





*,
*::before,
*::after {
    box-sizing: border-box;
}

:root {
    --brand: #2563eb;
    --radius: 8px;
}

body {
    font-family: Arial, sans-serif;
    line-height: 1.6;
    max-width: 70ch;
    margin: 0 auto;
    padding: 1rem;
}

img {
    max-width: 100%;
    height: auto;
}

h1 {
    font-size: clamp(1.8rem, 5vw, 3rem);
}

.navbar {
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    align-items: center;
    gap: 1rem;
    margin-bottom: 1.5rem;
}

.logo {
    font-weight: bold;
}

.navbar nav {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
    width: 100%;
}

.navbar a {
    display: flex;
    align-items: center;
    justify-content: center;
    min-height: 44px;
    padding: 0.5rem 1rem;
    text-decoration: none;
    color: var(--brand);
}

.navbar a:hover {
    color: #1d4ed8;
}

.card-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 1rem;
}

.card {
    display: flex;
    flex-direction: column;
    width: 100%;
    max-width: 320px;
    min-height: 250px;
    padding: 1rem;
    border: 1px solid #333;
    border-radius: var(--radius);
}

.card .btn {
    margin-top: auto;
}

.btn {
    display: inline-block;
    padding: 0.5rem 1rem;
    background-color: var(--brand);
    color: white;
    text-decoration: none;
    border-radius: 4px;
}

.btn:hover {
    background-color: #1d4ed8;
}

/* Navbar becomes horizontal when there is enough space. */
@media (min-width: 600px) {
    .navbar {
        flex-direction: row;
    }

    .navbar nav {
        flex-direction: row;
        width: auto;
        gap: 1rem;
    }
}
details {margin-top:auto}
summary {cursor:pointer}
</style>
  <a href="?#wk-4">← Portfolio</a> · <a href="https://github.com/geahid/WST-WEEK4-LAB">Week 4 source</a>

    <header class="navbar">
        <div class="logo">Student Organization</div>

        <nav>
            <a href="#events">Events</a>
            <a href="#workshops">Workshops</a>
            <a href="#membership">Membership</a>
        </nav>
    </header>

    <main class="card-grid" id="events">

        <div class="card">
            <h1>Student Events</h1>
            <p>Join upcoming student activities and events.</p>
            <details><summary class="btn">Learn more</summary>Student welcome day · Campus hall</details>
        </div>

        <div class="card">
            <h2 id="workshops">Workshops</h2>
            <p>Develop new skills through student workshops.</p>
            <details><summary class="btn">Learn more</summary>Introduction to HTML and CSS · Computer lab</details>
        </div>

        <div class="card">
            <h2>Community</h2>
            <p>Connect with other students in the organization.</p>
            <details><summary class="btn">Learn more</summary>Peer mentoring · Student lounge</details>
        </div>

        <div class="card">
            <h2>Projects</h2>
            <p>Take part in meaningful student projects.</p>
            <details><summary class="btn">Learn more</summary>Build an announcement board in small teams.</details>
        </div>

        <div class="card">
            <h2>Activities</h2>
            <p>Participate in fun and educational activities.</p>
            <details><summary class="btn">Learn more</summary>Practice public speaking at the debate club.</details>
        </div>

        <div class="card">
            <h2 id="membership">Membership</h2>
            <p>Become a member and get involved with the organization.</p>
            <details><summary class="btn">Learn more</summary>Visit the student organization desk to join.</details>
        </div>

    </main>

</template>
<template id="lab-6"><style>* {
  box-sizing: border-box;
}

body {
  font-family: Arial, sans-serif;
  max-width: 700px;
  margin: 0 auto;
  padding: 2rem;
  line-height: 1.6;
}

h1,
h2 {
  margin-bottom: 1rem;
}

.filters {
  display: flex;
  gap: 0.5rem;
  margin-bottom: 1rem;
}

button {
  padding: 0.5rem 1rem;
  cursor: pointer;
}

#list {
  padding-left: 0;
  list-style-position: inside;
}

#list li {
  margin-bottom: 0.5rem;
}

#list li.failing {
  color: red;
}

.student-row {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 1rem;
}

form {
  display: flex;
  flex-direction: column;
  gap: 0.5rem;
}

input {
  padding: 0.6rem;
  font-size: 1rem;
}

#message {
  min-height: 1.5rem;
  color: red;
}

.delete-button {
  padding: 0.25rem 0.6rem;
}
</style>
    <a href="?#wk-6">← Week 6</a>

    <main>
      <h1>Class List</h1>

      <div class="filters">
        <button id="allButton" type="button">All</button>
        <button id="passingButton" type="button">Passing only</button>
      </div>

      <ul id="list"></ul>

      <h2>Add Student</h2>

      <form id="studentForm">
        <label for="name">Name</label>
        <input type="text" id="name" name="name" placeholder="Student name" />

        <label for="score">Score</label>
        <input type="number" id="score" name="score" placeholder="Score" />

        <button type="submit">Add Student</button>

        <p id="message"></p>
      </form>
    </main>


  </template><script>
window.techxpEntries = <?= json_encode($entries, JSON_UNESCAPED_SLASHES) ?>;
</script>
<script>
// External destinations come from GitHub Pages metadata, project homepages and case-study READMEs.

const published = {
  "geahid.github.io": "?portfolio=intro",
  geahid: "index.html#portfolio",
};
for (const repo of [
  "armina-portfolio",
  "geahid-portfolio",
  "LoveCount",
  "Quantitative",
  "REVIEWER",
])
  published[repo] = `https://geahid.github.io/${repo}/`;
// The TechXP build checks known entry files on disk. Static builds keep the
// self-contained activities and demos, never a guessed remote PHP address.
function views(repo) {
  const links = localViews(repo);
  const original = globalThis.techxpEntries?.[repo];
  if (original) links.push(["TechXP", original]);
  return links;
}
function localViews(repo) {
  const week = Number(repo.match(/^WST-WEEK(\d+)-LAB$/)?.[1]);
  const study = Number(repo.match(/^CASE-STUDY-(\d)$/)?.[1]);
  if (repo === "academic-compilation")
    return [["Current archive", "index.html#overview"]];
  if (published[repo]) return [["Live view", published[repo]]];
  if (study) return [["Try demo", `demo.html?case=${study}`]];
  if ([2, 3, 4, 6, 13, 14].includes(week))
    return [["Live view", `labs/${week}/index.html`]];
  if (week)
    return [[week === 17 ? "Checklist" : "Try demo", `demo.html?week=${week}`]];
  if (repo === "ALL-LAB") return [["Week 9 demo", "demo.html?week=9"]];
  if (repo === "WST-ADS-ITB-26-27") return [["Course index", "course.html"]];
  if (repo === "WST-COMPILED") return [["Lab index", "index.html#activities"]];
  return [];
}
// One entry per public repository: name, display title, collection, summary, technologies, optional cover.
// Week 18 is served from the profile repo until the standalone lab has content.
const projects = [
  [
    "academic-compilation",
    "Academic Compilation",
    "Web apps",
    "The original coursework archive project with file storage and an admin workspace.",
    "Next.js · TypeScript · Supabase",
    "academic",
  ],
  [
    "WST-WEEK18-LAB",
    "Campus Ledger",
    "WST labs",
    "Week 18 • A student records portal with private accounts, deployment notes and mobile performance tests.",
    "PHP · MySQL · JavaScript",
    "ledger",
  ],
  [
    "CASE-STUDY-4",
    "Vehicle Rental System",
    "Case studies",
    "Organize vehicle details and manage rental records with a database-backed web app.",
    "PHP · MySQL",
    "rental",
  ],
  [
    "geahid.github.io",
    "Developer Portfolio",
    "Personal",
    "Cutting frames. Writing code. My work in web apps, photography, video and networking.",
    "HTML · CSS · JavaScript",
  ],
  [
    "REVIEWER",
    "Research Reviewer",
    "Study tools",
    "Study, practice and review research concepts in psychology.",
    "HTML · JavaScript",
  ],
  [
    "CASE-STUDY-5",
    "Service Information System",
    "Case studies",
    "Manage service fees, available slots and service records with input validation.",
    "PHP · MySQL",
  ],
  [
    "CASE-STUDY-3",
    "Employee Information System",
    "Case studies",
    "Maintain and update employee records in a database-backed directory.",
    "PHP · MySQL",
  ],
  [
    "CASE-STUDY-2",
    "Activity Registration",
    "Case studies",
    "Organize activities, participants and their registrations.",
    "PHP · MySQL",
  ],
  [
    "CASE-STUDY-1",
    "Equipment Information System",
    "Case studies",
    "Create, browse, update and remove equipment inventory records.",
    "PHP · MySQL",
  ],
  [
    "Quantitative",
    "Quantitative Methods",
    "Study tools",
    "An oral recitation guide for reviewing quantitative methods lectures.",
    "HTML",
  ],
  [
    "LoveCount",
    "LoveCount",
    "Web apps",
    "A personal web page that counts time together.",
    "HTML · JavaScript",
  ],
  [
    "geahid-portfolio",
    "Student Portfolio",
    "Personal",
    "My student introduction, projects and early web design work.",
    "HTML · CSS · JavaScript",
  ],
  [
    "armina-portfolio",
    "Armina Portfolio",
    "Personal",
    "A personal portfolio website built with HTML and CSS.",
    "HTML · CSS",
  ],
  [
    "geahid",
    "GitHub Profile",
    "Personal",
    "The source for this project archive, my profile README and Week 18 coursework.",
    "HTML · CSS · JavaScript",
  ],
  ...[
    [
      17,
      "Workflow & Deployment",
      "Git documentation, debugging, testing and a TechXP deployment checklist.",
      "Git · Markdown",
    ],
    [
      16,
      "Account Security",
      "Practice account lockouts, secure sessions and owner-only access to records.",
      "PHP · MySQL",
    ],
    [
      15,
      "Web Security",
      "Course exercises on input validation, authentication, XSS and CSRF prevention.",
      "PHP · MySQL",
    ],
    [
      14,
      "Canvas & SVG",
      "Explore vector icons, drawing shapes and animating them on a canvas.",
      "JavaScript · SVG · PHP",
    ],
    [
      13,
      "Media Gallery",
      "Build an image gallery and explore responsive layouts with Bootstrap.",
      "HTML · JavaScript · Bootstrap",
    ],
    [
      12,
      "Student API",
      "Connect browser forms to endpoints for students, messages and applications.",
      "PHP · JavaScript",
    ],
    [
      11,
      "Server & API Basics",
      "Set up a PHP server, check requests and work with student data.",
      "PHP · MySQL",
    ],
    [
      10,
      "Student Enrollment",
      "Manage students and enrollment through authenticated database forms.",
      "PHP · MySQL",
    ],
    [
      9,
      "Database Design",
      "Sketch database schemas and document lesson exercises.",
      "SQL · PHP",
    ],
    [
      8,
      "Lab Exercises",
      "Downloadable lesson archives for Week 8 of Web Systems Technologies.",
      "ZIP",
    ],
    [
      7,
      "Reusable PHP Pages",
      "Build class lists, reusable headers and footers, and practice output escaping.",
      "PHP · SQL",
    ],
    [
      6,
      "Interactive Class List",
      "Use JavaScript to manage a class list in the browser.",
      "JavaScript · HTML",
    ],
    [
      5,
      "JavaScript Basics",
      "Practice programming fundamentals with browser-based exercises.",
      "JavaScript · HTML",
    ],
    [
      4,
      "Student Events",
      "Build a responsive events page for different screen sizes.",
      "HTML · CSS",
    ],
    [
      3,
      "Announcement Board",
      "Link a student organization board to profile, contact and order pages.",
      "HTML",
    ],
    [
      2,
      "Personal Homepage",
      "My first lab homepage and an introduction to HTML structure.",
      "HTML",
    ],
  ].map(([week, title, summary, stack]) => [
    `WST-WEEK${week}-LAB`,
    `Week ${week} · ${title}`,
    "WST labs",
    summary,
    stack,
  ]),
  [
    "ALL-LAB",
    "Lab Archives",
    "WST labs",
    "A collection of downloadable Week 9 lesson files.",
    "ZIP",
  ],
  [
    "WST-COMPILED",
    "WST Compilation",
    "WST labs",
    "Portfolio quality improvements and an index of weekly activities.",
    "HTML · JavaScript",
  ],
  [
    "WST-ADS-ITB-26-27",
    "WST & ADS",
    "WST labs",
    "Course repository for ITB 2026–27. Currently a placeholder.",
    "Markdown",
  ],
].map(([repo, title, group, summary, stack, cover]) => ({
  repo,
  title,
  group,
  summary,
  stack,
  cover,
  views: views(repo),
  url:
    "https://github.com/geahid/" +
    (repo === "WST-WEEK18-LAB" ? "geahid/tree/main/week18" : repo),
}));
if (typeof module !== "undefined") module.exports = projects;

</script>
<script>
// Original practice questions, not imported submissions or official assessments.
// [prompt, choices, zero-based answer, feedback]
const quizzes = [
  [
    "HTML & CSS",
    [
      [
        "Which element marks the main content of a page?",
        ["<nav>", "<main>", "<aside>"],
        1,
        "The main element identifies the primary content for readers and assistive tools.",
      ],
      [
        "How can a layout adapt to the width of a phone?",
        ["Use a media query", "Add a title tag", "Set every element to 1200px"],
        0,
        "A media query applies styles when conditions such as viewport width match.",
      ],
      [
        "What does alt text provide?",
        ["Image compression", "A CSS class", "A text alternative for an image"],
        2,
        "Meaningful images need an alternative that conveys the same information.",
      ],
    ],
  ],
  [
    "JavaScript",
    [
      [
        "Which array method keeps only passing students?",
        ["map", "join", "filter"],
        2,
        "filter returns the items that pass a test.",
      ],
      [
        "What is the value of 75 >= 75?",
        ["true", "false", "undefined"],
        0,
        "Greater than or equal includes the boundary value.",
      ],
      [
        "Which event fires as someone types into a search field?",
        ["submit", "input", "load"],
        1,
        "The input event fires when a user changes the field value.",
      ],
    ],
  ],
  [
    "PHP & forms",
    [
      [
        "Where does PHP normally execute?",
        ["On the server", "In CSS", "In the address bar"],
        0,
        "The server executes PHP and returns a response to the browser.",
      ],
      [
        "Where does PHP expose a standard POST form field?",
        ["$_GET", "$_POST", "$_FILES only"],
        1,
        "Ordinary POST form values are available in $_POST.",
      ],
      [
        "Which expression locates the directory of the current PHP file?",
        ["__LINE__", "$_POST", "__DIR__"],
        2,
        "__DIR__ lets includes work without depending on the working directory.",
      ],
    ],
  ],
  [
    "Databases",
    [
      [
        "Which SQL clause limits results to a specific owner?",
        ["WHERE", "ORDER BY", "GROUP BY"],
        0,
        "WHERE filters rows based on a condition.",
      ],
      [
        "Which key links a student to a user in another table?",
        ["A CSS selector", "A foreign key", "A PHP session"],
        1,
        "A foreign key references a key in the related table.",
      ],
      [
        "What can make an owner-based lookup faster?",
        [
          "Loading all rows first",
          "Repeating the query",
          "Indexing the owner column",
        ],
        2,
        "An index can reduce how many entries the database needs to examine.",
      ],
    ],
  ],
  [
    "APIs & security",
    [
      [
        "Which response means a record was not found?",
        ["200", "404", "201"],
        1,
        "HTTP 404 means the requested resource was not found.",
      ],
      [
        "Where should private database configuration live?",
        [
          "In public JavaScript",
          "In a public repository",
          "Outside the web root and version control",
        ],
        2,
        "Keep credentials out of files visitors can retrieve.",
      ],
      [
        "How should data values be passed to a SQL statement?",
        ["Bound parameters", "String concatenation", "CSS properties"],
        0,
        "Prepared statements separate data values from SQL structure.",
      ],
    ],
  ],
  [
    "Deployment & SEO",
    [
      [
        "Which image normally should not be lazy-loaded?",
        ["A footer logo", "An offscreen thumbnail", "The main hero image"],
        2,
        "Delaying a prominent first-screen image can worsen loading time.",
      ],
      [
        "Which metric measures unexpected layout shifts?",
        ["LCP", "CLS", "HTTP"],
        1,
        "Cumulative Layout Shift measures visual stability.",
      ],
      [
        "How should a production PHP warning be handled?",
        [
          "Log privately without displaying details",
          "Display a full stack trace",
          "Print the database config",
        ],
        0,
        "Private logging supports diagnosis without exposing internal details.",
      ],
    ],
  ],
];

</script>
<script>

const routes = new URLSearchParams(location.search);
const systems = ['equipment','activity-registration','employee','vehicle-rental','service'];
for (const project of projects) {
    const study = project.repo.match(/^CASE-STUDY-(\d)$/);
    if (study) project.views.push(['TechXP app', `https://2450114.techxp.me/${systems[study[1]-1]}-system/index.php`]);
    for (const view of project.views) {
        if (view[1] === 'course.html') view[1] = 'index.html#activities';
        view[1] = view[1].replace(/^labs\/(\d+)\/index.html$/, '?lab=$1').replace(/^demo\.html\?/, '?');
    }
}
function openPage(id) {
    const content = document.getElementById(id).content.cloneNode(true);
    document.body.replaceChildren(content);
}
function runPortfolio() {
    document.querySelector('#main-style').remove();
    openPage('portfolio-page');
    const pages = ["Intro", "Profile", "Skills", "Contact"];
const page = new URLSearchParams(location.search).get("portfolio");
const current = Math.max(
  0,
  pages.findIndex((name) => name.toLowerCase() === page),
);
const root = document.documentElement;
const menu = document.getElementById("menu");
const nav = document.getElementById("nav");
const invert = document.getElementById("inv");
const next = document.getElementById("next");
const nextTitle = pages[(current + 1) % pages.length];
next.href = "?portfolio=" + nextTitle.toLowerCase();
next.textContent = "Next: " + nextTitle;
for (const [i, name] of pages.entries())
  document.getElementById(name.toLowerCase()).hidden = current !== i;
nav.querySelectorAll("li a")[current].setAttribute("aria-current", "page");
document.title = pages[current] + " | Geahid S. Agao";
document.querySelector(".side").textContent =
  pages[current] + " / 0" + (current + 1);
function setTheme(light) {
  root.dataset.theme = light ? "light" : "dark";
  invert.setAttribute("aria-pressed", String(light));
}
let light = false;
try {
  light = localStorage.getItem("theme") === "light";
} catch {}
setTheme(light);
invert.onclick = () => {
  setTheme(root.dataset.theme !== "light");
  try {
    localStorage.setItem("theme", root.dataset.theme);
  } catch {}
};
function setMenu(open) {
  nav.classList.toggle("open", open);
  menu.setAttribute("aria-expanded", String(open));
  menu.textContent = open ? "Close" : "Menu";
  document.body.classList.toggle("lock", open);
  if (open) nav.querySelector("li a").focus();
}
menu.onclick = () => setMenu(!nav.classList.contains("open"));
document.addEventListener("keydown", (e) => {
  if (e.key === "Escape" && nav.classList.contains("open")) {
    setMenu(false);
    menu.focus();
  }
});
matchMedia("(min-width:900px)").onchange = () => setMenu(false);
if (current === 0 && location.hash === "#archive")
  document.getElementById("archive").scrollIntoView({ behavior: "instant" });

}
function runDemo() {
    openPage('demo-page');
    // Interactive companions for projects that need PHP, a database or a local server.
// No accounts, credentials, persistent storage or requests to the real applications.
const params = new URLSearchParams(location.search);
const study = Number(params.get("case"));
const week = Number(params.get("week"));
const project = projects.find(
  (p) => p.repo === (study ? `CASE-STUDY-${study}` : `WST-WEEK${week}-LAB`),
);
const stage = document.querySelector("#stage");
function element(parent, tag, text, props = {}) {
  const node = document.createElement(tag);
  if (text !== null) node.textContent = text;
  Object.assign(node, props);
  parent.append(node);
  return node;
}
function field(parent, label, type = "text", value = "") {
  const wrap = element(parent, "label", label);
  if (Array.isArray(type)) {
    const select = element(wrap, "select", null);
    type.forEach((v) => element(select, "option", v));
    return select;
  }
  const input = element(wrap, "input", null, {
    type,
    required: true,
    maxLength: 100,
    value,
  });
  if (type === "number") input.min = "0";
  return input;
}
// Input descriptions, then a fictional example in the same field order.
const records = {
  case1: [
    [["Equipment"], ["Brand"], ["Location"], ["Quantity", "number"]],
    ["Camera", "North", "Studio 2", "0"],
  ],
  case2: [
    [
      ["Registration no."],
      ["Participant"],
      ["Activity"],
      ["Event period"],
      ["Status", ["Registered", "Withdrawn"]],
    ],
    ["R-101", "Alex Demo", "Film club", "Afternoon", "Registered"],
  ],
  case3: [
    [
      ["Employee no."],
      ["Full name"],
      ["Email", "email"],
      ["Department"],
      ["Shift", ["1", "2", "3", "4"]],
    ],
    ["E-201", "Sky Sample", "sky@example.invalid", "Media", "2"],
  ],
  case4: [
    [
      ["Customer"],
      ["Plate"],
      ["Rental start", "date"],
      ["Return date", "date"],
    ],
    ["Sam Sample", "DEMO 01", "2026-12-15", "2026-12-17"],
  ],
  case5: [
    [
      ["Service"],
      ["Category"],
      ["Fee", "number"],
      ["Available slots", "number"],
    ],
    ["Photo editing", "Creative", "150.00", "5"],
  ],
  week8: [
    [["Student name"], ["Section"], ["Email", "email"]],
    ["Jo Demo", "BSIT 2A", "jo@example.invalid"],
  ],
  week9: [
    [["Member"], ["Program"], ["Event"], ["Venue"]],
    ["Lee Demo", "BSIT", "Student forum", "Hall A"],
  ],
  week10: [
    [["Student"], ["Course"], ["Semester", ["First", "Second"]]],
    ["Kim Sample", "Web Systems", "First"],
  ],
};
function manager([fields, example]) {
  const rows = [example];
  let editing = null;
  const heading = element(stage, "h2", "Add a record");
  const form = element(stage, "form", null);
  const inputs = fields.map(([name, type]) => field(form, name, type));
  if (study === 5) {
    inputs[2].step = "0.01";
    inputs[2].max = "99999999.99";
  }
  const controls = element(form, "div", null, { className: "controls" });
  element(controls, "button", "Save record", { type: "submit" });
  element(controls, "button", "Cancel", { type: "button", onclick: clear });
  const count = element(stage, "h2", "Records", { ariaLive: "polite" });
  const list = element(stage, "div", null, { className: "records" });
  function clear() {
    editing = null;
    heading.textContent = "Add a record";
    form.reset();
    inputs.forEach((i) => i.setCustomValidity(""));
  }
  form.oninput = () => inputs.forEach((i) => i.setCustomValidity(""));
  form.onsubmit = (e) => {
    e.preventDefault();
    const values = inputs.map((i) => i.value.trim());
    values.forEach((v, i) => {
      if (!v) inputs[i].setCustomValidity("Enter a value.");
    });
    if (study === 4 && values[3] <= values[2])
      inputs[3].setCustomValidity("Choose a date after the rental start.");
    if (study === 5) values[2] = Number(values[2]).toFixed(2);
    if (!form.reportValidity()) return;
    if (editing) rows[rows.indexOf(editing)] = values;
    else rows.push(values);
    clear();
    renderRows();
  };
  function renderRows() {
    count.textContent = `Records (${rows.length})`;
    list.replaceChildren();
    rows.forEach((row) => {
      const article = element(list, "article", null);
      const dl = element(article, "dl", null);
      row.forEach((v, i) => {
        element(dl, "dt", fields[i][0]);
        element(dl, "dd", v);
      });
      const actions = element(article, "div", null, { className: "controls" });
      element(actions, "button", "Edit", {
        onclick: () => {
          clear();
          editing = row;
          heading.textContent = "Edit record";
          inputs.forEach((input, i) => (input.value = row[i]));
          inputs[0].focus();
        },
      });
      element(actions, "button", "Delete", {
        onclick: () => {
          if (editing === row) clear();
          rows.splice(rows.indexOf(row), 1);
          renderRows();
        },
      });
    });
  }
  renderRows();
}
function scores() {
  element(stage, "h2", "Class list · Score calculator");
  const scores = [
    ["Ana", 88],
    ["Ben", 92],
    ["Carla", 74],
    ["Daniel", 81],
    ["Ella", 70],
  ];
  const form = element(stage, "div", null, { className: "records" });
  const inputs = scores.map(([name, score]) =>
    field(form, name, "number", score),
  );
  inputs.forEach((i) => (i.max = "100"));
  const report = element(stage, "output", null);
  function remark(v) {
    if (v >= 90) return "Excellent";
    if (week === 7 && v >= 85) return "Very Good";
    if (week === 7 && v >= 80) return "Good";
    return v >= 75 ? "Passed" : week === 7 ? "Failed" : "Needs improvement";
  }
  form.oninput = () => {
    if (inputs.some((i) => !i.validity.valid)) {
      report.textContent = "Use whole scores from 0 to 100.";
      return;
    }
    const values = inputs.map((i) => Number(i.value));
    report.textContent =
      values.map((v, i) => `${scores[i][0]} · ${remark(v)}`).join("\n") +
      `\n\nAverage: ${(values.reduce((a, b) => a + b) / values.length).toFixed(2)} · Passing: ${values.filter((v) => v >= 75).length}/${values.length}`;
  };
  form.oninput();
}
function students() {
  const samples = [
    { id: 1, name: "Ari Sample", year: 2, owner: "Account A" },
    { id: 2, name: "Kai Demo", year: 3, owner: "Account B" },
    { id: 3, name: "Max Test", year: 1, owner: "Account A" },
  ];
  const api = week === 12;
  element(
    stage,
    "h2",
    api ? "Student API · Sample responses" : "My student records",
  );
  const choice = field(
    stage,
    api ? "Simulated GET endpoint" : "Switch sample account",
    api
      ? [
          "/students",
          "/students/1",
          "/students/2",
          "/students/3",
          "/students/99",
        ]
      : ["Account A", "Account B"],
  );
  const list = element(stage, "div", null);
  choice.onchange = () => {
    list.replaceChildren();
    if (api) {
      const id = Number(choice.value.split("/")[2]);
      const data = id ? samples.find((r) => r.id === id) : samples;
      element(
        list,
        "pre",
        data
          ? "200 OK\n" + JSON.stringify(data, null, 2)
          : "404 · Student not found",
      );
    } else {
      element(
        list,
        "p",
        "Only records assigned to this sample account are shown.",
      );
      samples
        .filter((r) => r.owner === choice.value)
        .forEach((r) => {
          const item = element(list, "details", null);
          element(item, "summary", r.name);
          element(
            item,
            "output",
            `Student ${r.id} · Year ${r.year} · ${r.owner}`,
          );
        });
    }
  };
  choice.onchange();
}
function checklist() {
  element(stage, "h2", "Deployment rehearsal");
  const tasks = [
    "Commit the project and review the diff",
    "Clone the committed files into a clean directory",
    "Configure the database privately",
    "Check HTTPS and production logging",
    "Test registration, login and record ownership",
    "Remove temporary accounts and SQL exports",
  ];
  const boxes = tasks.map((task) => {
    const label = element(stage, "label", null, { className: "check" });
    const box = element(label, "input", null, { type: "checkbox" });
    label.append(task);
    return box;
  });
  const status = element(stage, "output", null);
  stage.onchange = () =>
    (status.textContent = `${boxes.filter((b) => b.checked).length} of ${tasks.length} checks marked locally`);
  stage.onchange();
}
function show() {
  document.title = project.title + " | Geahid";
  document.querySelector("h1").textContent = project.title;
  document.querySelector("#note").textContent =
    "Interactive sample only. Use fictional data. Changes reset on refresh and never reach the original server.";
  const links = document.querySelector(".project-links");
  const hosted = project.views.find(([label]) => label === "TechXP");
  if (hosted) element(links, "a", "TechXP app ↗", { href: hosted[1] });
  element(links, "a", "View source ↗", { href: project.url });
  const schema = records[study ? "case" + study : "week" + week];
  if (schema) manager(schema);
  else if ([5, 7].includes(week)) scores();
  else if ([12, 16, 18].includes(week)) students();
  else if (week === 17) checklist();
  else if (week === 11) {
    element(stage, "h2", "Browser request details");
    const locationInfo = element(stage, "output", null);
    function inspect() {
      locationInfo.textContent = `Protocol: ${location.protocol}\nHost: ${location.host || "Local file"}\nPath: ${location.pathname}\nViewport: ${innerWidth} × ${innerHeight}\nLanguage: ${navigator.language}`;
    }
    window.addEventListener("resize", inspect);
    inspect();
  } else if (week === 15) {
    element(stage, "h2", "Safe text output");
    element(
      stage,
      "p",
      "Enter markup. The preview displays the characters as text instead of interpreting them as HTML.",
    );
    const text = field(
      stage,
      "Message",
      "text",
      "<strong>Hello, world!</strong>",
    );
    const output = element(stage, "output", text.value);
    text.oninput = () => (output.textContent = text.value);
  }
}
if (
  project &&
  project.views.some(([, path]) => path === location.search)
)
  show();
if (study)
  document.querySelectorAll('a[href="index.html#activities"]').forEach((a) => {
    a.href = "index.html#case-studies";
    a.textContent = "← Case studies";
  });

    for (const a of document.querySelectorAll('a[href^="index.html"]')) {
        a.href = '?' + (a.hash || '#overview');
    }
}
function runArchive() {
    openPage('archive-page');
    const $ = (selector) => document.querySelector(selector);
function node(tag, text, attributes = {}) {
  const el = document.createElement(tag);
  if (text != null) el.textContent = text;
  Object.assign(el, attributes);
  return el;
}
const icon = (name) => `<svg aria-hidden="true"><use href="#${name}"/></svg>`;
const number = (p) => Number(p.repo.match(/\d+/)?.[0]);
const labs = projects
  .filter((p) => p.repo.startsWith("WST-WEEK"))
  .sort((a, b) => number(a) - number(b));
const cases = projects
  .filter((p) => p.group === "Case studies")
  .sort((a, b) => number(a) - number(b));
const work = projects.filter((p) => !labs.includes(p) && !cases.includes(p));
for (const [id, items] of Object.entries({
  activity: labs,
  case: cases,
  project: work,
  quiz: quizzes,
}))
  $(`#${id}-count`).textContent = items.length;
const pad = (n) => String(n).padStart(2, "0");
function actions(p) {
  const links = node("div", null, { className: "project-links" });
  for (const [label, href] of [...p.views, ["GitHub source", p.url]]) {
    const internal = href.startsWith("index.html#");
    const link = node("a", label === "TechXP" ? "TechXP app" : label, {
      href: internal ? href.slice("index.html".length) : href,
      target: internal || href.startsWith("?") ? "_self" : "_blank",
      rel: "noopener noreferrer",
    });
    link.insertAdjacentHTML("beforeend", icon("arrow-up-right"));
    links.append(link);
  }
  return links;
}
const caseRules = [
  "Inventory counts accept zero but reject negative or fractional quantities.",
  "Changing a registration to Withdrawn keeps a record of the original entry.",
  "The employee form checks the email format and limits shifts to 1 through 4.",
  "The return date must be later than the rental start date.",
  "Fees use two decimal places, while available slots must be nonnegative whole numbers.",
];
function entry(p, isCase) {
  const n = number(p);
  const item = node("details", null, { id: (isCase ? "case-" : "wk-") + n });
  const title = node("summary");
  title.append(
    node("span", `${isCase ? "Case" : "Week"} ${pad(n)}`),
    node("h3", p.title.replace(/^Week \d+ · /, "")),
    node("small", p.stack),
  );
  title.insertAdjacentHTML("beforeend", icon("plus"));
  const info = node("div", null, { className: "info" });
  info.append(node("p", p.summary));
  if (isCase) info.append(node("p", caseRules[n - 1]));
  const links = actions(p);
  if (p.repo === "WST-WEEK18-LAB")
    for (const [title, file] of [
      ["Deployment notes", "DEPLOY.md"],
      ["Performance results", "week18/performance.md"],
    ])
      links.append(
        node("a", title, {
          href: `https://github.com/geahid/geahid/blob/main/${file}`,
          target: "_blank",
          rel: "noopener",
        }),
      );
  info.append(links);
  item.append(title, info);
  return item;
}
const searchText = (p) =>
  [p.title, p.repo, p.stack, p.summary, p.group].join(" ").toLowerCase();
const matches = (p, q) =>
  q
    .trim()
    .toLowerCase()
    .split(/\s+/)
    .every((word) => searchText(p).includes(word));
for (const p of labs) {
  const n = number(p);
  const jump = node("a", pad(n), {
    href: `#wk-${n}`,
    title: p.title,
    ariaLabel: `Week ${n}`,
  });
  jump.onclick = () => showWeek(n);
  $("#weeks").append(jump);
  $("#labs").append(entry(p, false));
}
for (const p of cases) $("#cases").append(entry(p, true));
const empty = node("p", "No activities match this search.", { hidden: true });
$("#labs").append(empty);
$("#week-search").oninput = () => {
  let visible = 0;
  for (const p of labs) {
    const row = $(`#wk-${number(p)}`);
    row.hidden = !matches(p, $("#week-search").value);
    if (!row.hidden) visible++;
  }
  empty.hidden = visible !== 0;
};
function showWeek(n) {
  const row = $(`#wk-${n}`);
  if (!row) return;
  $("#week-search").value = "";
  $("#week-search").oninput();
  row.open = true;
  row.scrollIntoView();
}
function goToHash() {
  const hash = location.hash;
  if (/^#case-[1-5]$/.test(hash)) {
    const item = $(hash);
    item.open = true;
    item.scrollIntoView();
  }
  if (/^#wk-\d+$/.test(hash)) showWeek(Number(hash.slice(4)));
  if (hash === "#about") location.replace("#portfolio");
  if (hash === "#home") location.replace("#overview");
}
const menu = $("#menu-button");
const nav = $("#sections");
function toggleMenu(open) {
  nav.classList.toggle("expanded", open);
  menu.setAttribute("aria-expanded", open);
  menu.innerHTML = icon(open ? "x" : "menu");
}
menu.onclick = () => toggleMenu(!nav.classList.contains("expanded"));
document.addEventListener("click", (e) => {
  if (!e.composedPath().includes(menu) && nav.classList.contains("expanded"))
    toggleMenu(false);
});
document.addEventListener("keydown", (e) => {
  if (e.key === "Escape" && nav.classList.contains("expanded")) {
    toggleMenu(false);
    menu.focus();
  }
});
const chapters = [...document.querySelectorAll("main > section")];
function updateNav() {
  const last =
    window.innerHeight + scrollY >= document.documentElement.scrollHeight - 3;
  const current = last
    ? chapters.at(-1)
    : chapters
        .filter((el) => el.getBoundingClientRect().top < innerHeight * 0.3)
        .at(-1);
  for (const a of nav.children) {
    if (a.hash === "#" + current?.id)
      a.setAttribute("aria-current", "location");
    else a.removeAttribute("aria-current");
  }
}
window.addEventListener("scroll", updateNav, { passive: true });
window.addEventListener("hashchange", goToHash);
// Project search covers the complete catalog, including records in the weekly and case sections.
let collection = "Projects";
let limit = 6;
function renderCards() {
  const items = projects.filter(
    (p) =>
      (collection === "All" ||
        (collection === "Projects"
          ? work.includes(p)
          : p.group === collection)) &&
      matches(p, $("#project-search").value),
  );
  $("#results").textContent = items.length
    ? `Showing ${Math.min(limit, items.length)} of ${items.length}`
    : "No results. Try a different name or technology.";
  for (const button of $("#filters").children)
    button.setAttribute("aria-pressed", button.textContent === collection);
  $("#cards").replaceChildren(
    ...items.slice(0, limit).map((p) => {
      const el = node("article");
      el.append(
        node("small", p.stack),
        node("h3", p.title),
        node("p", p.summary),
        actions(p),
      );
      return el;
    }),
  );
  $("#more").hidden = limit >= items.length;
}
for (const label of [
  "Projects",
  "All",
  "WST labs",
  "Case studies",
  "Study tools",
  "Personal",
]) {
  $("#filters").append(
    node("button", label, {
      onclick() {
        collection = label;
        limit = 6;
        renderCards();
      },
    }),
  );
}
$("#project-search").oninput = () => {
  collection = $("#project-search").value ? "All" : "Projects";
  limit = 6;
  renderCards();
};
$("#more").onclick = () => {
  limit += 6;
  renderCards();
  $("#cards")
    .children[limit - 6].querySelector("a")
    .focus({ preventScroll: true });
};
renderCards();
const dialog = $("#quiz");
const panel = $("#question");
$("#close").onclick = () => dialog.close();
function startQuiz(index, scoreLabel) {
  const [title, questions] = quizzes[index];
  let step = 0,
    score = 0;
  $("#quiz-title").textContent = title;
  function next() {
    panel.replaceChildren();
    if (step === questions.length) {
      const result = `${score} / ${questions.length}`;
      try {
        localStorage.setItem(`practice-${title}`, result);
      } catch {}
      scoreLabel.textContent = `Last score: ${result}`;
      panel.append(
        node("h3", `Your score: ${result}`),
        node("button", "Try again", {
          className: "button",
          onclick() {
            step = score = 0;
            next();
          },
        }),
      );
    } else {
      const [prompt, options, correct, explanation] = questions[step];
      const feedback = node("p", null, { role: "status" });
      const forward = node(
        "button",
        step === questions.length - 1 ? "See score" : "Next question",
        {
          className: "button",
          hidden: true,
          onclick() {
            step++;
            next();
          },
        },
      );
      const optionsBox = node("div", null, { className: "options" });
      options.forEach((text, i) => {
        const choice = node("button", text, {
          onclick() {
            if (i === correct) score++;
            else choice.classList.add("wrong");
            optionsBox.children[correct].classList.add("correct");
            for (const btn of optionsBox.children) btn.disabled = true;
            feedback.textContent =
              (i === correct ? "Correct. " : `Answer: ${options[correct]}. `) +
              explanation;
            forward.hidden = false;
            forward.focus();
          },
        });
        optionsBox.append(choice);
      });
      panel.append(
        node("small", `Question ${step + 1} of ${questions.length}`),
        node("h3", prompt),
        optionsBox,
        feedback,
        forward,
      );
    }
    panel.querySelector("button").focus();
  }
  dialog.showModal();
  next();
}
quizzes.forEach(([title, questions], i) => {
  const el = node("article");
  const status = node("p", `${questions.length} questions`);
  try {
    const result = localStorage.getItem(`practice-${title}`);
    if (result) status.textContent = `Last score: ${result}`;
  } catch {}
  el.append(
    node("small", `Quiz ${pad(i + 1)}`),
    node("h3", title),
    status,
    node("button", "Start quiz →", { onclick: () => startQuiz(i, status) }),
  );
  $("#quiz-list").append(el);
});
if (new URLSearchParams(location.search).get("group") === "labs")
  location.replace("#activities");
goToHash();
updateNav();

}
switch (routes.get('lab')) {
case "13": {
        document.title = "Gallery";
        document.querySelector('#main-style').remove();
        openPage('lab-13');

        break;
    }
case "14": {
        document.title = "Week 14 L1 - Canvas & SVG";
        document.querySelector('#main-style').remove();
        openPage('lab-14');
        // shapes
var c1 = document.getElementById("shapes").getContext("2d");

c1.fillStyle = "teal";
c1.fillRect(20, 20, 100, 80);

c1.strokeStyle = "black";
c1.lineWidth = 3;
c1.strokeRect(140, 20, 100, 80);

c1.beginPath();
c1.arc(310, 60, 40, 0, Math.PI * 2);
c1.fillStyle = "orange";
c1.fill();

// animation: ball bouncing left and right
var canvas = document.getElementById("anim");
var ctx = canvas.getContext("2d");
var x = 30;
var speed = 3;

function loop() {
  ctx.clearRect(0, 0, canvas.width, canvas.height);

  x += speed;
  if (x > canvas.width - 20 || x < 20) speed = -speed;

  ctx.beginPath();
  ctx.arc(x, 75, 20, 0, Math.PI * 2);
  ctx.fillStyle = "crimson";
  ctx.fill();

  requestAnimationFrame(loop);
}
loop();

        break;
    }
case "2": {
        document.title = "My Personal Homepage";
        document.querySelector('#main-style').remove();
        openPage('lab-2');

        break;
    }
case "3": {
        document.title = "Student Organization Announcement Board";
        document.querySelector('#main-style').remove();
        openPage('lab-3');

        break;
    }
case "4": {
        document.title = "Week 4 - Responsive Page";
        document.querySelector('#main-style').remove();
        openPage('lab-4');

        break;
    }
case "6": {
        document.title = "Week 6 Hands-On";
        document.querySelector('#main-style').remove();
        openPage('lab-6');
        // ==========================================
// Week 6 Hands-On
// ==========================================

// Five students from Week 5

const classList = [
  {
    id: 1,
    name: "Ana",
    score: 88,
    section: "3-A",
  },
  {
    id: 2,
    name: "Ben",
    score: 92,
    section: "3-B",
  },
  {
    id: 3,
    name: "Carla",
    score: 74,
    section: "3-A",
  },
  {
    id: 4,
    name: "Daniel",
    score: 81,
    section: "3-B",
  },
  {
    id: 5,
    name: "Ella",
    score: 70,
    section: "3-A",
  },
];

const list = document.getElementById("list");
const allButton = document.getElementById("allButton");
const passingButton = document.getElementById("passingButton");
const studentForm = document.getElementById("studentForm");
const nameInput = document.getElementById("name");
const scoreInput = document.getElementById("score");
const message = document.getElementById("message");

// ==========================================
// Task 1 — Render a class list from data
// ==========================================

function render(rows) {
  // Clear the list before rendering.
  // This prevents duplicate rows when render() is called again.
  list.replaceChildren();

  rows.forEach(function (student) {
    const li = document.createElement("li");

    li.classList.add("student-row");

    if (student.score < 75) {
      li.classList.add("failing");
    }

    const studentText = document.createElement("span");

    studentText.textContent = `${student.name} — ${student.score}%`;

    const deleteButton = document.createElement("button");

    deleteButton.type = "button";
    deleteButton.textContent = "Delete";
    deleteButton.dataset.id = student.id;
    deleteButton.classList.add("delete-button");

    li.appendChild(studentText);
    li.appendChild(deleteButton);

    list.appendChild(li);
  });
}

// Initial render

render(classList);

// ==========================================
// Task 2 — Filter buttons
// ==========================================

let currentFilter = "all";

allButton.addEventListener("click", function () {
  currentFilter = "all";

  render(classList);
});

passingButton.addEventListener("click", function () {
  currentFilter = "passing";

  const passingStudents = classList.filter(function (student) {
    return student.score >= 75;
  });

  render(passingStudents);
});

// ==========================================
// Task 2 — Add student form
// ==========================================

studentForm.addEventListener("submit", function (event) {
  event.preventDefault();

  const name = nameInput.value.trim();
  const score = Number(scoreInput.value);

  // Validate empty name
  if (name === "") {
    message.textContent = "Please enter a student name.";
    return;
  }

  // Validate score
  if (scoreInput.value.trim() === "" || Number.isNaN(score)) {
    message.textContent = "Please enter a valid numeric score.";
    return;
  }

  const newStudent = {
    id: Date.now(),
    name: name,
    score: score,
    section: "3-A",
  };

  classList.push(newStudent);

  message.textContent = "Student added successfully.";

  studentForm.reset();

  // Re-render using the current filter.
  if (currentFilter === "passing") {
    const passingStudents = classList.filter(function (student) {
      return student.score >= 75;
    });

    render(passingStudents);
  } else {
    render(classList);
  }
});

// ==========================================
// Task 3 — Delete with event delegation
// ==========================================

list.addEventListener("click", function (event) {
  if (!event.target.classList.contains("delete-button")) {
    return;
  }

  const id = Number(event.target.dataset.id);

  const index = classList.findIndex(function (student) {
    return student.id === id;
  });

  if (index !== -1) {
    classList.splice(index, 1);
  }

  // Re-render after deletion.
  if (currentFilter === "passing") {
    const passingStudents = classList.filter(function (student) {
      return student.score >= 75;
    });

    render(passingStudents);
  } else {
    render(classList);
  }
});

        break;
    }
    default:
        if (routes.has("portfolio")) runPortfolio();
        else if (projects.some(p => p.views.some(([,href]) => href === location.search))) runDemo();
        else runArchive();
}

</script>
<!--
Copyright 2016 The Inter Project Authors (https://github.com/rsms/inter) Inter-Italic[opsz,wght].ttf: Copyright 2016 The Inter Project Authors (https://github.com/rsms/inter)

This Font Software is licensed under the SIL Open Font License, Version 1.1.
This license is copied below, and is also available with a FAQ at:
http://scripts.sil.org/OFL


- -- -- -- -- -- -- -- -- -- -- -- -- -- -- -- -- -- -- -- -- -- -- -- -- -- -- -- -- --
SIL OPEN FONT LICENSE Version 1.1 - 26 February 2007
- -- -- -- -- -- -- -- -- -- -- -- -- -- -- -- -- -- -- -- -- -- -- -- -- -- -- -- -- --

PREAMBLE
The goals of the Open Font License (OFL) are to stimulate worldwide
development of collaborative font projects, to support the font creation
efforts of academic and linguistic communities, and to provide a free and
open framework in which fonts may be shared and improved in partnership
with others.

The OFL allows the licensed fonts to be used, studied, modified and
redistributed freely as long as they are not sold by themselves. The
fonts, including any derivative works, can be bundled, embedded,
redistributed and/or sold with any software provided that any reserved
names are not used by derivative works. The fonts and derivatives,
however, cannot be released under any other type of license. The
requirement for fonts to remain under this license does not apply
to any document created using the fonts or their derivatives.

DEFINITIONS
"Font Software" refers to the set of files released by the Copyright
Holder(s) under this license and clearly marked as such. This may
include source files, build scripts and documentation.

"Reserved Font Name" refers to any names specified as such after the
copyright statement(s).

"Original Version" refers to the collection of Font Software components as
distributed by the Copyright Holder(s).

"Modified Version" refers to any derivative made by adding to, deleting,
or substituting - - in part or in whole - - any of the components of the
Original Version, by changing formats or by porting the Font Software to a
new environment.

"Author" refers to any designer, engineer, programmer, technical
writer or other person who contributed to the Font Software.

PERMISSION & CONDITIONS
Permission is hereby granted, free of charge, to any person obtaining
a copy of the Font Software, to use, study, copy, merge, embed, modify,
redistribute, and sell modified and unmodified copies of the Font
Software, subject to the following conditions:

1) Neither the Font Software nor any of its individual components,
in Original or Modified Versions, may be sold by itself.

2) Original or Modified Versions of the Font Software may be bundled,
redistributed and/or sold with any software, provided that each copy
contains the above copyright notice and this license. These can be
included either as stand-alone text files, human-readable headers or
in the appropriate machine-readable metadata fields within text or
binary files as long as those fields can be easily viewed by the user.

3) No Modified Version of the Font Software may use the Reserved Font
Name(s) unless explicit written permission is granted by the corresponding
Copyright Holder. This restriction only applies to the primary font name as
presented to the users.

4) The name(s) of the Copyright Holder(s) or the Author(s) of the Font
Software shall not be used to promote, endorse or advertise any
Modified Version, except to acknowledge the contribution(s) of the
Copyright Holder(s) and the Author(s) or with their explicit written
permission.

5) The Font Software, modified or unmodified, in part or in whole,
must be distributed entirely under this license, and must not be
distributed under any other license. The requirement for fonts to
remain under this license does not apply to any document created
using the Font Software.

TERMINATION
This license becomes null and void if any of the above conditions are
not met.

DISCLAIMER
THE FONT SOFTWARE IS PROVIDED "AS IS", WITHOUT WARRANTY OF ANY KIND,
EXPRESS OR IMPLIED, INCLUDING BUT NOT LIMITED TO ANY WARRANTIES OF
MERCHANTABILITY, FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT
OF COPYRIGHT, PATENT, TRADEMARK, OR OTHER RIGHT. IN NO EVENT SHALL THE
COPYRIGHT HOLDER BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER LIABILITY,
INCLUDING ANY GENERAL, SPECIAL, INDIRECT, INCIDENTAL, OR CONSEQUENTIAL
DAMAGES, WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING
FROM, OUT OF THE USE OR INABILITY TO USE THE FONT SOFTWARE OR FROM
OTHER DEALINGS IN THE FONT SOFTWARE.

-->
<!--
Google Inc.

This Font Software is licensed under the SIL Open Font License, Version 1.1.
This license is copied below, and is also available with a FAQ at:
http://scripts.sil.org/OFL


- -- -- -- -- -- -- -- -- -- -- -- -- -- -- -- -- -- -- -- -- -- -- -- -- -- -- -- -- --
SIL OPEN FONT LICENSE Version 1.1 - 26 February 2007
- -- -- -- -- -- -- -- -- -- -- -- -- -- -- -- -- -- -- -- -- -- -- -- -- -- -- -- -- --

PREAMBLE
The goals of the Open Font License (OFL) are to stimulate worldwide
development of collaborative font projects, to support the font creation
efforts of academic and linguistic communities, and to provide a free and
open framework in which fonts may be shared and improved in partnership
with others.

The OFL allows the licensed fonts to be used, studied, modified and
redistributed freely as long as they are not sold by themselves. The
fonts, including any derivative works, can be bundled, embedded,
redistributed and/or sold with any software provided that any reserved
names are not used by derivative works. The fonts and derivatives,
however, cannot be released under any other type of license. The
requirement for fonts to remain under this license does not apply
to any document created using the fonts or their derivatives.

DEFINITIONS
"Font Software" refers to the set of files released by the Copyright
Holder(s) under this license and clearly marked as such. This may
include source files, build scripts and documentation.

"Reserved Font Name" refers to any names specified as such after the
copyright statement(s).

"Original Version" refers to the collection of Font Software components as
distributed by the Copyright Holder(s).

"Modified Version" refers to any derivative made by adding to, deleting,
or substituting - - in part or in whole - - any of the components of the
Original Version, by changing formats or by porting the Font Software to a
new environment.

"Author" refers to any designer, engineer, programmer, technical
writer or other person who contributed to the Font Software.

PERMISSION & CONDITIONS
Permission is hereby granted, free of charge, to any person obtaining
a copy of the Font Software, to use, study, copy, merge, embed, modify,
redistribute, and sell modified and unmodified copies of the Font
Software, subject to the following conditions:

1) Neither the Font Software nor any of its individual components,
in Original or Modified Versions, may be sold by itself.

2) Original or Modified Versions of the Font Software may be bundled,
redistributed and/or sold with any software, provided that each copy
contains the above copyright notice and this license. These can be
included either as stand-alone text files, human-readable headers or
in the appropriate machine-readable metadata fields within text or
binary files as long as those fields can be easily viewed by the user.

3) No Modified Version of the Font Software may use the Reserved Font
Name(s) unless explicit written permission is granted by the corresponding
Copyright Holder. This restriction only applies to the primary font name as
presented to the users.

4) The name(s) of the Copyright Holder(s) or the Author(s) of the Font
Software shall not be used to promote, endorse or advertise any
Modified Version, except to acknowledge the contribution(s) of the
Copyright Holder(s) and the Author(s) or with their explicit written
permission.

5) The Font Software, modified or unmodified, in part or in whole,
must be distributed entirely under this license, and must not be
distributed under any other license. The requirement for fonts to
remain under this license does not apply to any document created
using the Font Software.

TERMINATION
This license becomes null and void if any of the above conditions are
not met.

DISCLAIMER
THE FONT SOFTWARE IS PROVIDED "AS IS", WITHOUT WARRANTY OF ANY KIND,
EXPRESS OR IMPLIED, INCLUDING BUT NOT LIMITED TO ANY WARRANTIES OF
MERCHANTABILITY, FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT
OF COPYRIGHT, PATENT, TRADEMARK, OR OTHER RIGHT. IN NO EVENT SHALL THE
COPYRIGHT HOLDER BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER LIABILITY,
INCLUDING ANY GENERAL, SPECIAL, INDIRECT, INCIDENTAL, OR CONSEQUENTIAL
DAMAGES, WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING
FROM, OUT OF THE USE OR INABILITY TO USE THE FONT SOFTWARE OR FROM
OTHER DEALINGS IN THE FONT SOFTWARE.

-->
<!--
ISC License

Copyright (c) 2026 Lucide Icons and Contributors

Permission to use, copy, modify, and/or distribute this software for any
purpose with or without fee is hereby granted, provided that the above
copyright notice and this permission notice appear in all copies.

THE SOFTWARE IS PROVIDED "AS IS" AND THE AUTHOR DISCLAIMS ALL WARRANTIES
WITH REGARD TO THIS SOFTWARE INCLUDING ALL IMPLIED WARRANTIES OF
MERCHANTABILITY AND FITNESS. IN NO EVENT SHALL THE AUTHOR BE LIABLE FOR
ANY SPECIAL, DIRECT, INDIRECT, OR CONSEQUENTIAL DAMAGES OR ANY DAMAGES
WHATSOEVER RESULTING FROM LOSS OF USE, DATA OR PROFITS, WHETHER IN AN
ACTION OF CONTRACT, NEGLIGENCE OR OTHER TORTIOUS ACTION, ARISING OUT OF
OR IN CONNECTION WITH THE USE OR PERFORMANCE OF THIS SOFTWARE.

- --

The following Lucide icons are derived from the Feather project:

airplay, alert-circle, alert-octagon, alert-triangle, aperture, arrow-down-circle, arrow-down-left, arrow-down-right, arrow-down, arrow-left-circle, arrow-left, arrow-right-circle, arrow-right, arrow-up-circle, arrow-up-left, arrow-up-right, arrow-up, at-sign, calendar, cast, check, chevron-down, chevron-left, chevron-right, chevron-up, chevrons-down, chevrons-left, chevrons-right, chevrons-up, circle, clipboard, clock, code, columns, command, compass, corner-down-left, corner-down-right, corner-left-down, corner-left-up, corner-right-down, corner-right-up, corner-up-left, corner-up-right, crosshair, database, divide-circle, divide-square, dollar-sign, download, external-link, feather, frown, hash, headphones, help-circle, info, italic, key, layout, life-buoy, link-2, link, loader, lock, log-in, log-out, maximize, meh, minimize, minimize-2, minus-circle, minus-square, minus, monitor, moon, more-horizontal, more-vertical, move, music, navigation-2, navigation, octagon, pause-circle, percent, plus-circle, plus-square, plus, power, radio, rss, search, server, share, shopping-bag, sidebar, smartphone, smile, square, table-2, tablet, target, terminal, trash-2, trash, triangle, tv, type, upload, x-circle, x-octagon, x-square, x, zoom-in, zoom-out

The MIT License (MIT) (for the icons listed above)

Copyright (c) 2013-present Cole Bemis

Permission is hereby granted, free of charge, to any person obtaining a copy
of this software and associated documentation files (the "Software"), to deal
in the Software without restriction, including without limitation the rights
to use, copy, modify, merge, publish, distribute, sublicense, and/or sell
copies of the Software, and to permit persons to whom the Software is
furnished to do so, subject to the following conditions:

The above copyright notice and this permission notice shall be included in all
copies or substantial portions of the Software.

THE SOFTWARE IS PROVIDED "AS IS", WITHOUT WARRANTY OF ANY KIND, EXPRESS OR
IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY,
FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT. IN NO EVENT SHALL THE
AUTHORS OR COPYRIGHT HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER
LIABILITY, WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING FROM,
OUT OF OR IN CONNECTION WITH THE SOFTWARE OR THE USE OR OTHER DEALINGS IN THE
SOFTWARE.

-->
<!--
Copyright 2020 The Anton Project Authors (https://github.com/googlefonts/AntonFont.git)

This Font Software is licensed under the SIL Open Font License, Version 1.1.
This license is copied below, and is also available with a FAQ at:
http://scripts.sil.org/OFL


- -- -- -- -- -- -- -- -- -- -- -- -- -- -- -- -- -- -- -- -- -- -- -- -- -- -- -- -- --
SIL OPEN FONT LICENSE Version 1.1 - 26 February 2007
- -- -- -- -- -- -- -- -- -- -- -- -- -- -- -- -- -- -- -- -- -- -- -- -- -- -- -- -- --

PREAMBLE
The goals of the Open Font License (OFL) are to stimulate worldwide
development of collaborative font projects, to support the font creation
efforts of academic and linguistic communities, and to provide a free and
open framework in which fonts may be shared and improved in partnership
with others.

The OFL allows the licensed fonts to be used, studied, modified and
redistributed freely as long as they are not sold by themselves. The
fonts, including any derivative works, can be bundled, embedded,
redistributed and/or sold with any software provided that any reserved
names are not used by derivative works. The fonts and derivatives,
however, cannot be released under any other type of license. The
requirement for fonts to remain under this license does not apply
to any document created using the fonts or their derivatives.

DEFINITIONS
"Font Software" refers to the set of files released by the Copyright
Holder(s) under this license and clearly marked as such. This may
include source files, build scripts and documentation.

"Reserved Font Name" refers to any names specified as such after the
copyright statement(s).

"Original Version" refers to the collection of Font Software components as
distributed by the Copyright Holder(s).

"Modified Version" refers to any derivative made by adding to, deleting,
or substituting - - in part or in whole - - any of the components of the
Original Version, by changing formats or by porting the Font Software to a
new environment.

"Author" refers to any designer, engineer, programmer, technical
writer or other person who contributed to the Font Software.

PERMISSION & CONDITIONS
Permission is hereby granted, free of charge, to any person obtaining
a copy of the Font Software, to use, study, copy, merge, embed, modify,
redistribute, and sell modified and unmodified copies of the Font
Software, subject to the following conditions:

1) Neither the Font Software nor any of its individual components,
in Original or Modified Versions, may be sold by itself.

2) Original or Modified Versions of the Font Software may be bundled,
redistributed and/or sold with any software, provided that each copy
contains the above copyright notice and this license. These can be
included either as stand-alone text files, human-readable headers or
in the appropriate machine-readable metadata fields within text or
binary files as long as those fields can be easily viewed by the user.

3) No Modified Version of the Font Software may use the Reserved Font
Name(s) unless explicit written permission is granted by the corresponding
Copyright Holder. This restriction only applies to the primary font name as
presented to the users.

4) The name(s) of the Copyright Holder(s) or the Author(s) of the Font
Software shall not be used to promote, endorse or advertise any
Modified Version, except to acknowledge the contribution(s) of the
Copyright Holder(s) and the Author(s) or with their explicit written
permission.

5) The Font Software, modified or unmodified, in part or in whole,
must be distributed entirely under this license, and must not be
distributed under any other license. The requirement for fonts to
remain under this license does not apply to any document created
using the Font Software.

TERMINATION
This license becomes null and void if any of the above conditions are
not met.

DISCLAIMER
THE FONT SOFTWARE IS PROVIDED "AS IS", WITHOUT WARRANTY OF ANY KIND,
EXPRESS OR IMPLIED, INCLUDING BUT NOT LIMITED TO ANY WARRANTIES OF
MERCHANTABILITY, FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT
OF COPYRIGHT, PATENT, TRADEMARK, OR OTHER RIGHT. IN NO EVENT SHALL THE
COPYRIGHT HOLDER BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER LIABILITY,
INCLUDING ANY GENERAL, SPECIAL, INDIRECT, INCIDENTAL, OR CONSEQUENTIAL
DAMAGES, WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING
FROM, OUT OF THE USE OR INABILITY TO USE THE FONT SOFTWARE OR FROM
OTHER DEALINGS IN THE FONT SOFTWARE.

-->
<!--
Copyright 2020 The JetBrains Mono Project Authors (https://github.com/JetBrains/JetBrainsMono) JetBrainsMono-Italic[wght].ttf: Copyright 2020 The JetBrains Mono Project Authors (https://github.com/JetBrains/JetBrainsMono)

This Font Software is licensed under the SIL Open Font License, Version 1.1.
This license is copied below, and is also available with a FAQ at:
http://scripts.sil.org/OFL


- -- -- -- -- -- -- -- -- -- -- -- -- -- -- -- -- -- -- -- -- -- -- -- -- -- -- -- -- --
SIL OPEN FONT LICENSE Version 1.1 - 26 February 2007
- -- -- -- -- -- -- -- -- -- -- -- -- -- -- -- -- -- -- -- -- -- -- -- -- -- -- -- -- --

PREAMBLE
The goals of the Open Font License (OFL) are to stimulate worldwide
development of collaborative font projects, to support the font creation
efforts of academic and linguistic communities, and to provide a free and
open framework in which fonts may be shared and improved in partnership
with others.

The OFL allows the licensed fonts to be used, studied, modified and
redistributed freely as long as they are not sold by themselves. The
fonts, including any derivative works, can be bundled, embedded,
redistributed and/or sold with any software provided that any reserved
names are not used by derivative works. The fonts and derivatives,
however, cannot be released under any other type of license. The
requirement for fonts to remain under this license does not apply
to any document created using the fonts or their derivatives.

DEFINITIONS
"Font Software" refers to the set of files released by the Copyright
Holder(s) under this license and clearly marked as such. This may
include source files, build scripts and documentation.

"Reserved Font Name" refers to any names specified as such after the
copyright statement(s).

"Original Version" refers to the collection of Font Software components as
distributed by the Copyright Holder(s).

"Modified Version" refers to any derivative made by adding to, deleting,
or substituting - - in part or in whole - - any of the components of the
Original Version, by changing formats or by porting the Font Software to a
new environment.

"Author" refers to any designer, engineer, programmer, technical
writer or other person who contributed to the Font Software.

PERMISSION & CONDITIONS
Permission is hereby granted, free of charge, to any person obtaining
a copy of the Font Software, to use, study, copy, merge, embed, modify,
redistribute, and sell modified and unmodified copies of the Font
Software, subject to the following conditions:

1) Neither the Font Software nor any of its individual components,
in Original or Modified Versions, may be sold by itself.

2) Original or Modified Versions of the Font Software may be bundled,
redistributed and/or sold with any software, provided that each copy
contains the above copyright notice and this license. These can be
included either as stand-alone text files, human-readable headers or
in the appropriate machine-readable metadata fields within text or
binary files as long as those fields can be easily viewed by the user.

3) No Modified Version of the Font Software may use the Reserved Font
Name(s) unless explicit written permission is granted by the corresponding
Copyright Holder. This restriction only applies to the primary font name as
presented to the users.

4) The name(s) of the Copyright Holder(s) or the Author(s) of the Font
Software shall not be used to promote, endorse or advertise any
Modified Version, except to acknowledge the contribution(s) of the
Copyright Holder(s) and the Author(s) or with their explicit written
permission.

5) The Font Software, modified or unmodified, in part or in whole,
must be distributed entirely under this license, and must not be
distributed under any other license. The requirement for fonts to
remain under this license does not apply to any document created
using the Font Software.

TERMINATION
This license becomes null and void if any of the above conditions are
not met.

DISCLAIMER
THE FONT SOFTWARE IS PROVIDED "AS IS", WITHOUT WARRANTY OF ANY KIND,
EXPRESS OR IMPLIED, INCLUDING BUT NOT LIMITED TO ANY WARRANTIES OF
MERCHANTABILITY, FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT
OF COPYRIGHT, PATENT, TRADEMARK, OR OTHER RIGHT. IN NO EVENT SHALL THE
COPYRIGHT HOLDER BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER LIABILITY,
INCLUDING ANY GENERAL, SPECIAL, INDIRECT, INCIDENTAL, OR CONSEQUENTIAL
DAMAGES, WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING
FROM, OUT OF THE USE OR INABILITY TO USE THE FONT SOFTWARE OR FROM
OTHER DEALINGS IN THE FONT SOFTWARE.

--></body>
</html>
