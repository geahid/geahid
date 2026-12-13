# Academic Compilation

The six-section site lives in `docs/`. The landing page, activity index, quizzes, project catalog, portfolio and case studies work without GitHub Pages, an iframe, a remote database or external scripts. The site links out to the original repositories and hosted examples. It does not import private files or quiz history from the former Supabase project.

## Publish to TechXP from GitHub

1. Download the approved revision of `geahid/geahid` using **Code → Download ZIP**. Extract it on your computer. Never upload the entire repository to the web root.
2. Copy the **contents** of `docs/` and `techxp/index.php` into one staging folder. Alternatively run `python scripts/package.py` from the repository root to build `academic-site.zip` with this layout.
3. In TechXP back up the existing root `index.php` and any conflicting assets privately. Test the new package in a new folder first. Keep all existing week and case-study directories intact.
4. Place the package contents directly in `htdocs/2450114.techxp.me/`. Confirm that `index.php`, `index.html`, `style.css`, `app.js`, `projects.js`, `quizzes.js`, `assets/` and `labs/` are siblings. Replace the old `index.php` last. Remove uploaded archives. The new PHP file reads the local HTML; it does not redirect or embed another site.
5. Test the root URL, `/#activities`, `/#quizzes`, `/#projects`, `/#portfolio`, and `/#case-studies` on a phone. Verify one quiz, a project search, an activity and each hosted application. Restore the backup if the checks fail. Pushing to GitHub alone does not modify TechXP.

## Run and maintain

Run `python -m http.server 8080 --directory docs` or open `docs/index.html`. GitHub Pages is optional: its source would be `main` → `/docs` after merge. The static host only needs `index.html`.

- `docs/projects.js` catalogs the public repositories. The project search includes every entry; weekly activities and case studies have dedicated sections. To update the GitHub profile after editing, run `node scripts/profile.cjs` then `node scripts/profile.cjs --check`. The profile generator targets the TechXP root.
- `docs/quizzes.js` contains original practice sets, not official grades. Each entry specifies the prompt, options, zero-based answer index and explanation. Only the last practice score per quiz is stored in the current browser.
- `docs/course.html` preserves the compact course index. Weeks 4, 13 and 14 are adapted from the original static labs. Other entries link to an existing live view, an interactive exercise, or the Week 17 checklist. The WST & ADS placeholder links to the course index. The compilation tooling repository links to the activities section.
- **Try demo** is an in-memory sample, not the PHP implementation. Case-study changes reset on reload. **TechXP** links are the original addresses listed in the case-study READMEs. The Week 18 PHP application has its own [deployment checklist](DEPLOY.md).

The portrait comes from [Geahid’s student portfolio](https://github.com/geahid/geahid-portfolio). The engraved campus is an original AI illustration, not a photograph of the university. Inter, Source Serif 4 and Lucide icons are used under the licenses in `docs/assets/`.
