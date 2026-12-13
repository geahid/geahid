"""Build a TechXP document root from the static GitHub site and local entry point."""
from pathlib import Path
from zipfile import ZipFile, ZIP_DEFLATED

root = Path(__file__).resolve().parents[1]
site = root / 'docs'
with ZipFile(root / 'academic-site.zip', 'w', ZIP_DEFLATED) as bundle:
    for file in sorted(site.rglob('*')):
        if file.is_file() and not file.name.startswith('.'):
            bundle.write(file, file.relative_to(site))
    bundle.write(root / 'techxp/index.php', 'index.php')
