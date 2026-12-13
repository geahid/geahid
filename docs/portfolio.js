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
