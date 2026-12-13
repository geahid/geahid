# Academic Compilation

The six-section site lives in `docs/`. The landing page, activity index, quizzes, project catalog, portfolio and case studies work without GitHub Pages, an iframe, a remote database or external scripts. The site links out to the original repositories and hosted examples. It does not import private files or quiz history from the former Supabase project.

## One PHP file with automatic TechXP links

Run `python scripts/standalone.py --techxp` to build the standalone **root `index.php`**. This generated file includes the compilation and the local entry-point lookup. It is different from the small multi-file `techxp/index.php` wrapper. Test it on TechXP under a temporary name such as `preview.php`, then back up the previous homepage and replace only the active `index.php`.

A **TechXP app** link appears next to the demo for each installed activity or case study with a recognized entry file. To prefer a nonstandard entry file in `week10/lesson1/students.php`, uncomment `10 => 'lesson1/students.php',` in `$weekPages` near the top of the generated file. Use only public-facing course pages. The check does not run the application or verify its database. To keep overrides when rebuilding, edit the same array in `techxp/course-links.php` before generating the file.

## One HTML file for offline use

The **root `index.html`** is the complete HTML version. Download this file alone, not `docs/index.html`. It embeds the images, fonts, scripts, weekly views and practice demos. No redirect, iframe, PHP configuration or database is needed for these views. External links open separate sites; this file does not restore separate databases or original server applications.

1. Back up the current homepage outside the public directory. For a safe preview upload the standalone HTML as `preview.html` and open `/preview.html`.
2. Replace only the root homepage file in TechXP. If the active file is `index.php`, use the HTML as its entire contents (no PHP tags), or rename the uploaded file to `index.php` after backing up the old one. Do not change any case study or week folder.
3. Refresh the homepage. Test `#portfolio`, `#activities`, `#case-studies` and `?case=1`. If the old page is still served, check whether a different index file has priority.

For maintainers: edit sources in `docs/` and run `python scripts/standalone.py` to regenerate the single file. With Pillow installed, the script compresses the illustration for smaller uploads.

## Alternative: multi-file TechXP deployment with original-file detection

1. Download the approved revision of `geahid/geahid` using **Code → Download ZIP**. Extract it on your computer. Never upload the entire repository to the web root.
2. Run `python scripts/package.py` from the repository root. Use the resulting `academic-site.zip` for TechXP. The build includes `course-links.php` before the catalog on all three pages. Uploading only `docs/` gives the static version without local PHP app detection.
3. In TechXP back up the existing root `index.php` and any conflicting assets privately. Test the new package in a new folder first. Keep all existing week and case-study directories intact.
4. Place the package contents directly in `htdocs/2450114.techxp.me/`. Confirm that `index.php`, `index.html`, `course-links.php`, `style.css`, `app.js`, `projects.js`, `quizzes.js`, `assets/` and `labs/` are siblings. Replace the old `index.php` last. Remove uploaded archives. The new PHP file reads the local HTML; it does not redirect or embed another site.
5. Test the root URL, `/#activities`, `/#quizzes`, `/#projects`, `/#portfolio`, and `/#case-studies` on a phone. Verify one quiz, a project search, an activity and each hosted application. Restore the backup if the checks fail. Pushing to GitHub alone does not modify TechXP.

## Run and maintain

Run `python -m http.server 8080 --directory docs` or open `docs/index.html`. GitHub Pages is optional: its source would be `main` → `/docs` after merge. The static host only needs `index.html`.

- `docs/projects.js` catalogs the public repositories. The project search includes every entry; weekly activities and case studies have dedicated sections. To update the GitHub profile after editing, run `node scripts/profile.cjs` then `node scripts/profile.cjs --check`. The profile generator targets the TechXP root.
- `docs/quizzes.js` contains original practice sets, not official grades. Each entry specifies the prompt, options, zero-based answer index and explanation. Only the last practice score per quiz is stored in the current browser.
- `docs/course.html` preserves the compact course index. Weeks 2, 3, 4, 6, 13 and 14 are adapted from the original static labs. Other entries link to an existing live view, an interactive exercise, or the Week 17 checklist. The WST & ADS placeholder links to the course index. The compilation tooling repository links to the activities section.
- **Try demo** is an in-memory sample, not the PHP implementation. Case-study changes reset on reload. **TechXP app** uses the first nonempty readable entry page in the known TechXP folders. This confirms a file, not a database connection or a successful HTTP response. The Week 18 PHP application has its own [deployment checklist](DEPLOY.md).

The portrait comes from [Geahid’s student portfolio](https://github.com/geahid/geahid-portfolio). The engraved campus is an original AI illustration, not a photograph of the university. Inter, Source Serif 4 and Lucide icons are used under the licenses in `docs/assets/`.

## Troubleshooting original links

The compilation ZIP never writes to a `weekN` or `*-system` directory and contains no database configuration. A portfolio link cannot restore a deleted application. After extracting the site, check `/#case-1` and `/#wk-10`. If only the demo appears, inspect that folder in the TechXP file manager. `course-links.php` uses a fixed list of paths relative to the document root, including nested GitHub downloads and course-specific entry files. Add the exact relative path to that list if necessary. Do not link directly to configuration, SQL, seed scripts or intentionally vulnerable exercises.

The equipment application normally lives at `equipment-system/index.php`. If that URL fails even when typed directly, check the folder name and whether the file exists. Restore missing files from a backup; do not replace a working config or reimport a database. If the file exists but you see an error, check the HTTP status and private server log before changing the application. Share only a redacted error description. Run `python -m unittest discover -s tests` with PHP CLI on PATH to check the link manifest against synthetic folder layouts.
