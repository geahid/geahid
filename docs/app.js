const $ = (selector) => document.querySelector(selector);
const input = $("input");
const cards = $("#cards");
const more = $("#more");
const batch = 6;
let limit = batch;
let group = "All";
const collections = [
  "All",
  "WST labs",
  "Case studies",
  "Web apps",
  "Study tools",
  "Personal",
];

function choose(container, button) {
  container
    .querySelectorAll("button")
    .forEach((b) => b.setAttribute("aria-pressed", b === button));
}
for (const label of collections) {
  const button = document.createElement("button");
  button.textContent = label;
  button.setAttribute("aria-pressed", label === group);
  button.onclick = () => {
    group = label;
    choose($(".filters"), button);
    reset();
  };
  $(".filters").append(button);
}
for (const button of document.querySelectorAll(".views button")) {
  button.onclick = () => {
    choose($(".views"), button);
    cards.classList.toggle("list", button.dataset.view === "list");
  };
}
function card(project) {
  const { title, group, cover, summary, stack, url, repo } = project;
  const link = document.createElement("article");
  link.className = "card";
  link.tabIndex = -1;
  const art = cover
    ? `<img width="800" height="320" loading="lazy" src="assets/${cover}.webp" alt="">`
    : `<div class="tile theme${collections.indexOf(group)}" aria-hidden="true"><b>${repo.match(/WEEK(\d+)/)?.[1] || ["", "WST", "CS" + repo.slice(-1), "&lt;/&gt;", "Aa", "@"][collections.indexOf(group)]}</b></div>`;
  link.innerHTML = `${art}<div class="copy"><div class="row"><h3></h3></div><p></p><small></small></div>`;
  link.querySelector("h3").textContent = title;
  link.querySelector("p").textContent = summary;
  link.querySelector("small").textContent = stack;
  const actions = document.createElement("div");
  actions.className = "project-links";
  for (const [label, href] of [...project.views, ["Source", url]]) {
    const a = document.createElement("a");
    a.href = href;
    a.target = "_blank";
    a.rel = "noopener noreferrer";
    a.textContent = label;
    a.setAttribute("aria-label", `${label}: ${title} (new tab)`);
    actions.append(a);
  }
  if (!project.views.length) actions.prepend("No site yet");
  link.querySelector(".copy").append(actions);
  return link;
}
function render() {
  const words = input.value.toLowerCase().trim().split(/\s+/);
  const matches = projects.filter((p) => {
    const text = [p.repo, p.title, p.group, p.summary, p.stack]
      .join(" ")
      .toLowerCase();
    return (
      (group === "All" || p.group === group) &&
      words.every((word) => text.includes(word))
    );
  });
  $("#total").textContent = matches.length;
  $("#results").textContent = `${matches.length} projects found`;
  cards.replaceChildren(...matches.slice(0, limit).map(card));
  more.hidden = limit >= matches.length;
  if (!matches.length) {
    const clear = document.createElement("button");
    clear.textContent = "Clear search and filters";
    clear.onclick = () => {
      input.value = "";
      $(".filters button").click();
      input.focus();
    };
    cards.append(clear);
  }
}
function reset() {
  limit = batch;
  render();
}
more.onclick = () => {
  limit += batch;
  render();
  cards.children[limit - batch].focus({ preventScroll: true });
};
input.oninput = reset;
document.addEventListener("keydown", (e) => {
  if (
    e.key === "/" &&
    document.activeElement !== input &&
    !e.metaKey &&
    !e.ctrlKey &&
    !e.altKey
  ) {
    e.preventDefault();
    input.focus();
  }
});
function activeLink() {
  const hash = location.hash || "#home";
  document.querySelectorAll("nav a").forEach((link) => {
    if (link.hash === hash) link.setAttribute("aria-current", "location");
    else link.removeAttribute("aria-current");
  });
}
window.addEventListener("hashchange", activeLink);
activeLink();
if (new URLSearchParams(location.search).get("group") === "labs")
  $(".filters button:nth-child(2)").click();
else render();
