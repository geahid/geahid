# Portfolio guide

The profile README and the interactive site in `docs/` share one curated list of public repositories. The site does not need a GitHub token, Node server, database or third-party CDN. Links open the source repositories, not copies of their applications. The PHP application in `week18/` has [separate hosting requirements](DEPLOY.md).

## Run it

Open `docs/index.html` directly or run `python -m http.server 8080 --directory docs` from the repository root. Search by keyword, language or repository name. Press `/` to focus the search field. Try switching between grid and list, filtering by collection, and clearing a search with no results.

## Publish

Once merged, `README.md` is the GitHub profile on the public `geahid/geahid` repository. To publish the interactive site separately, open **Settings → Pages → Deploy from a branch**, select **main** and **/docs**, then **Save**. Use the URL that Pages reports; the expected project path is `https://geahid.github.io/geahid/`. This does not replace the separate `geahid.github.io` repository. Do not select the project root or include database configuration in the site.

## Update the catalog

1. Compare `docs/projects.js` with the public repositories (`gh repo list geahid --visibility public --limit 200`). Only include public material. The catalog is a snapshot, not an authenticated live API feed.
2. Add or update the repository name, title, collection, summary and stack in `docs/projects.js`. If Week 18 moves, update its special link and the text in `scripts/profile.cjs`.
3. Run `node scripts/profile.cjs` and `node scripts/profile.cjs --check`. Commit the updated catalog and README together. Node is only needed to regenerate the profile.

The profile photo comes from [Geahid's student portfolio](https://github.com/geahid/geahid-portfolio). The illustrated covers and banner are original AI-generated artwork, not application screenshots. Inter and Space Grotesk are self-hosted under the licenses in `docs/assets/`.

## What the view links open

- [Course index](https://geahid.github.io/geahid/course.html): one page with all 17 weekly projects and five case studies. The empty WST & ADS course placeholder points to this index, not a separate deployment. The WST-COMPILED index file contains Node tooling rather than a browser application, so its lab index opens the filtered portfolio. ALL-LAB links to the Week 9 companion.
- **Live view** opens the listed site or static lab. Weeks 4, 13 (gallery), and 14 (canvas) are adapted from the corresponding public labs in `docs/labs/`; Week 4 replaces placeholder navigation with local section links and sample event details.
- **Try demo** opens an interactive, in-memory illustration of the exercise, not the PHP implementation. Week 17 provides a local checklist. Security labs do not publish vulnerable code. Case studies include create, view, edit and delete using fictional data. Reload to reset.
- **TechXP** opens the original deployment address documented by each case study. Availability and database connections must be checked on the host. GitHub Pages does not serve PHP. **Source** opens the original GitHub code or, for Week 18, the working project folder.
