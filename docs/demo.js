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
  if (hosted) element(links, "a", "Original on TechXP ↗", { href: hosted[1] });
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
  project.views.some(([, path]) => path === "demo.html" + location.search)
)
  show();
if (study)
  document.querySelectorAll('a[href="index.html#activities"]').forEach((a) => {
    a.href = "index.html#case-studies";
    a.textContent = "← Case studies";
  });
