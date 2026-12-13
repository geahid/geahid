"""Bundle the static site with TechXP's local entry-point detection."""
from pathlib import Path
from zipfile import ZipFile, ZIP_DEFLATED

root = Path(__file__).resolve().parents[1]
site = root / 'docs'
with ZipFile(root / 'academic-site.zip', 'w', ZIP_DEFLATED) as bundle:
    for file in sorted(site.rglob('*')):
        if not file.is_file() or file.name.startswith('.'):
            continue
        name = file.relative_to(site).as_posix()
        if name in ('index.html', 'demo.html', 'course.html'):
            # Load the local manifest before the shared catalog. GitHub Pages stays static.
            html = file.read_text(encoding='utf-8')
            assert html.count('src="projects.js"') == 1
            start = html.rindex('<script', 0, html.index('src="projects.js"'))
            html = html[:start] + '<script src="course-links.php"></script>\n' + html[start:]
            for script in ('projects.js', 'app.js', 'demo.js'):
                html = html.replace(f'src="{script}"', f'src="{script}?v=links2"')
            bundle.writestr(name, html)
        else:
            bundle.write(file, name)
    for name in ['index.php', 'course-links.php']:
        bundle.write(root / 'techxp' / name, name)
