"""Exercise the PHP manifest without accessing any deployed apps or databases."""
import json
from pathlib import Path
import subprocess
import tempfile
import unittest


class CourseLinks(unittest.TestCase):
    def setUp(self):
        tmp = tempfile.TemporaryDirectory()
        self.addCleanup(tmp.cleanup)
        self.root = Path(tmp.name)

    def install(self, path, content='<?php exit("Do not execute course files");'):
        file = self.root / path
        file.parent.mkdir(parents=True, exist_ok=True)
        file.write_text(content)

    def links(self):
        manifest = Path(__file__).resolve().parents[1] / 'techxp/course-links.php'
        script = '$_SERVER["DOCUMENT_ROOT"] = $argv[1]; require $argv[2];'
        result = subprocess.check_output(['php', '-r', script, self.root, manifest], text=True)
        return json.loads(result.removeprefix('window.techxpEntries = ').rstrip(';'))

    def test_all_originals(self):
        expected = {f'WST-WEEK{n}-LAB': f'/week{n}/index.php' for n in range(2, 19)}
        systems = ['equipment', 'activity-registration', 'employee', 'vehicle-rental', 'service']
        for i, name in enumerate(systems, 1):
            expected[f'CASE-STUDY-{i}'] = f'/{name}-system/index.php'
        for path in expected.values():
            self.install(path.lstrip('/'))
        self.assertEqual(self.links(), expected)

    def test_no_guessed_links(self):
        self.install('equipment-system/config.php')
        self.install('equipment-system/index.php', '')
        self.install('week15/task1-xss/vulnerable.php')
        self.assertFalse(any(self.links().values()))

    def test_variants(self):
        self.install('equipment-system/CASE-STUDY-1-main/index.php')
        self.install('week10/login.php')
        self.install('week12/week12/app.html')
        self.install('week13/week 13-14 main/task1-gallery/index.html')
        links = self.links()
        self.assertEqual(links['CASE-STUDY-1'], '/equipment-system/CASE-STUDY-1-main/index.php')
        self.assertEqual(links['WST-WEEK10-LAB'], '/week10/login.php')
        self.assertEqual(links['WST-WEEK12-LAB'], '/week12/week12/app.html')
        self.assertEqual(links['WST-WEEK13-LAB'], '/week13/week%2013-14%20main/task1-gallery/index.html')
