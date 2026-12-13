// Rebuild the GitHub profile from the same catalog used by the portfolio.
const fs = require("node:fs");
const path = require("node:path");
const projects = require("../docs/projects.js");
const readme = path.resolve(__dirname, "../README.md");
const unique = new Set(projects.map((p) => p.repo));
if (unique.size !== projects.length)
  throw new Error("Duplicate repository in catalog");
const featured = projects.filter((p) => p.cover);
const groupNames = {
  "Web apps": "Web applications",
  "Case studies": "Database case studies",
  "WST labs": "Web Systems Technologies · Weeks 2–18 and lab collections",
  "Study tools": "Study tools",
  Personal: "Personal sites and portfolios",
};
const site = "https://2450114.techxp.me/";
function links(p) {
  const week = p.repo.match(/^WST-WEEK(\d+)-LAB$/);
  const study = p.repo.match(/^CASE-STUDY-(\d+)$/);
  const views = [...p.views];
  if (week) views.unshift(["Activity", `#wk-${week[1]}`]);
  if (study) views.unshift(["Case study", `#case-${study[1]}`]);
  return (
    views
      .map(
        ([label, href]) =>
          `[${label}](${new URL(href === "portfolio.html?portfolio=intro" ? "#portfolio" : href, site)})`,
      )
      .join(" · ") || "No site yet"
  );
}
const groups = Object.entries(groupNames).map(([group, heading]) => {
  const items = projects.filter((p) => p.group === group);
  return `<details>
<summary><strong>${heading}</strong> (${items.length})</summary>

| Project | What’s inside | Tools | View |
|:---|:---|:---|:---|
${items.map((p) => `| [${p.title}](${p.url}) | ${p.summary} | ${p.stack} | ${links(p)} |`).join("\n")}

</details>`;
});
const profile = `<!-- Generated with node scripts/profile.cjs. Edit docs/projects.js to update the project index. -->
![Geahid Sungka Agao · IT student and web developer](profile.png)

I'm **Geahid Sungka Agao**, a BS Information Technology student at **Cotabato State University** in the Philippines. I build web applications and document the steps from a first HTML page to a PHP application with authentication, database queries and deployment tests.

Outside of programming, I work on photography, film editing and post-production.

**[Academic compilation](${site})** · [Activities](${site}#activities) · [Quizzes](${site}#quizzes) · [Portfolio](${site}#portfolio) · [Case studies](${site}#case-studies)

## Featured projects

${featured.map((p) => `[![${p.title}](docs/assets/${p.cover}.webp)](${p.url})`).join(" | ")}
${featured.map(() => ":---").join(" | ")}
${featured.map((p) => `**[${p.title}](${p.url})**`).join(" | ")}
${featured.map((p) => p.stack).join(" | ")}

[Week 18 deployment checklist](DEPLOY.md) · [Mobile performance results](week18/performance.md)

## Project archive

Browser demos use temporary sample data, not the PHP databases. The archive links to original TechXP pages when installed.

Browse **${projects.length} public repositories** by collection. The [standalone Week 18 repository](https://github.com/geahid/WST-WEEK18-LAB) is empty, so Campus Ledger links to the [working files in this repository](week18/).

${groups.join("\n\n")}

## Interactive portfolio

[Portfolio source](docs/) · [Run locally or deploy to TechXP](PORTFOLIO.md) · [All repositories](https://github.com/geahid?tab=repositories)
`;
if (process.argv.includes("--check")) {
  if (fs.readFileSync(readme, "utf8") !== profile)
    throw new Error("Run node scripts/profile.cjs to update README.md");
} else fs.writeFileSync(readme, profile);
