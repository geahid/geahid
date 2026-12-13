"""Generate one portable HTML file for hosting as either index.html or index.php."""
from base64 import b64encode
from io import BytesIO
from pathlib import Path
import mimetypes
import re

ROOT = Path(__file__).resolve().parents[1]
SITE = ROOT / 'docs'


def read(path):
    return (SITE / path).read_text(encoding='utf-8')


def data_uri(path):
    data = path.read_bytes()
    # Pillow is optional. A smaller copy helps with upload and file editor limits.
    if path.name == 'engraving.webp':
        try:
            from PIL import Image
        except ImportError:
            pass
        else:
            out = BytesIO()
            with Image.open(path) as img:
                img.thumbnail((1080, 810))
                img.save(out, format='WEBP', quality=85)
            data = out.getvalue()
    mime = mimetypes.guess_type(path.name)[0]
    return f'data:{mime};base64,' + b64encode(data).decode('ascii')


def inline_assets(html, folder):
    return re.sub(r'(?<=src=")([^"#:]+\.(jpg|webp|svg))',
                  lambda m: data_uri(folder / m[1]), html)


def body(html):
    return html.split('<body>', 1)[1].split('</body>', 1)[0]


def script(code):
    assert '</script' not in code.lower()
    return '<script>\n' + code + '\n</script>\n'


def lab(folder):
    html = (folder / 'index.html').read_text(encoding='utf-8')
    title = re.search(r'<title>(.*?)</title>', html)[1]
    css = '\n'.join(re.findall(r'<style>(.*?)</style>', html, re.S))
    if (folder / 'style.css').exists():
        css += (folder / 'style.css').read_text(encoding='utf-8')
    js = '\n'.join(f.read_text(encoding='utf-8') for f in sorted(folder.glob('*.js')))
    content = re.sub(r'<script.*?</script>', '', body(html), flags=re.S)
    content = re.sub(r'\s+srcset="[^"]+"', '', content)
    content = re.sub(r'../../index.html#[\w-]+', '?#wk-' + folder.name, content)
    template = f'<template id="lab-{folder.name}"><style>{css}</style>{inline_assets(content, folder)}</template>'
    run = f'''case "{folder.name}": {{
        document.title = "{title}";
        document.querySelector('#main-style').remove();
        openPage('lab-{folder.name}');
        {js}
        break;
    }}'''
    return template, run


def build():
    page = read('index.html').split('</body>')[0]
    page = re.sub(r'<script defer src="[^"]+"></script>', '', page)
    page = inline_assets(page, SITE)
    page = page.replace('href="assets/mark.svg"', 'href="' + data_uri(SITE/'assets/mark.svg') + '"')
    css = re.sub(r'url\((assets/[^)]+)\)', lambda m: 'url(' + data_uri(SITE / m[1]) + ')', read('style.css'))
    page = page.replace('<link rel="stylesheet" href="style.css" />', '<style id="main-style">' + css + '</style>')
    page = page.replace('“Open original” appears when the TechXP entry file is present.',
                        'The separate TechXP links require the original apps to be installed on the server.')
    demo = inline_assets(body(read('demo.html')), SITE)
    page += f'<template id="demo-page"><style>{read("demo.css")}</style>{demo}</template>\n'
    labs = [lab(folder) for folder in sorted((SITE/'labs').iterdir()) if folder.is_dir()]
    page += '\n'.join(template for template, _ in labs)
    page += script(read('projects.js'))
    page += script(read('quizzes.js'))
    # Keep all in-site destinations relative to the current filename. There is no
    # iframe, network loader or dependency on the owner's existing directory layout.
    page += script('''
const routes = new URLSearchParams(location.search);
const systems = ['equipment','activity-registration','employee','vehicle-rental','service'];
for (const project of projects) {
    const study = project.repo.match(/^CASE-STUDY-(\\d)$/);
    if (study) project.views.push(['TechXP app', `https://2450114.techxp.me/${systems[study[1]-1]}-system/index.php`]);
    for (const view of project.views) {
        if (view[1] === 'course.html') view[1] = 'index.html#activities';
        view[1] = view[1].replace(/^labs\\/(\\d+)\\/index.html$/, '?lab=$1').replace(/^demo\\.html\\?/, '?');
    }
}
function openPage(id) {
    const content = document.getElementById(id).content.cloneNode(true);
    document.body.replaceChildren(content);
}
function runDemo() {
    openPage('demo-page');
    ''' + read('demo.js').replace('"demo.html" + location.search', 'location.search') + '''
    for (const a of document.querySelectorAll('a[href^="index.html"]')) {
        a.href = '?' + (a.hash || '#overview');
    }
}
function runArchive() {
    ''' + read('app.js').replace('target: internal ?', 'target: internal || href.startsWith("?") ?') + '''
}
switch (routes.get('lab')) {
''' + '\n'.join(code for _, code in labs) + '''
    default:
        if (projects.some(p => p.views.some(([,href]) => href === location.search))) runDemo();
        else runArchive();
}
''')
    for license in ['inter', 'serif', 'icons']:
        text = read(f'assets/{license}-license.txt').replace('--', '- -')
        page += f'<!--\n{text}\n-->\n'
    page = re.sub(r'[ 	]+$', '', page, flags=re.M)
    assert '<?' not in page and '<iframe' not in page
    return page.rstrip() + '</body>\n</html>\n'


if __name__ == '__main__':
    (ROOT/'index.html').write_text(build(), encoding='utf-8')
