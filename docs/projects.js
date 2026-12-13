// External destinations come from GitHub Pages metadata, project homepages and case-study READMEs.

const published = {
  "geahid.github.io": "portfolio.html?portfolio=intro",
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
