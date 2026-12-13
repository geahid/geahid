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
    const link = node("a", label === "TechXP" ? "Open original" : label, {
      href: internal ? href.slice("index.html".length) : href,
      target: internal ? "_self" : "_blank",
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
