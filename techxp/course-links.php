<?php
// Only return existing, named public entry pages. Never include or execute a lab.
header('Content-Type: application/javascript; charset=UTF-8');
header('Cache-Control: no-store');
header('X-Content-Type-Options: nosniff');
ini_set('display_errors', '0');

function findEntry(array $folders, array $files): ?string
{
    foreach ($folders as $folder) {
        foreach ($files as $file) {
            $path = $folder . '/' . $file;
            $local = ($_SERVER['DOCUMENT_ROOT'] ?: __DIR__) . '/' . $path;
            if (is_file($local) && is_readable($local) && filesize($local) > 0) {
                return '/' . implode('/', array_map('rawurlencode', explode('/', $path)));
            }
        }
    }
    return null;
}

$entries = [];
$index = ['index.php', 'index.html', 'index.htm'];
$systems = ['equipment', 'activity-registration', 'employee', 'vehicle-rental', 'service'];
foreach ($systems as $i => $system) {
    $repo = 'CASE-STUDY-' . ($i + 1);
    $folder = $system . '-system';
    $entries[$repo] = findEntry([
        $folder, "$folder/$folder", "$folder/$repo-main", "$folder/$repo", "$repo-main", $repo
    ], $index);
}

// Some source trees don't have an index. Only select student-facing pages.
$alternatives = [
    7 => ['home.php', 'class-list.php'],
    8 => ['home.php', 'login.php', 'class-list.php'],
    10 => ['login.php', 'students.php'],
    11 => ['carinderia/index.html', 'lesson2/task3-form/add-student.php'],
    12 => ['app.html', 'applications.html', 'live.html'],
    13 => ['week 13-14 main/task1-gallery/index.html', 'task1-gallery/index.html', 'week13-l1/index.html'],
    14 => ['week14-l1/index.html'],
    15 => ['w15-l2-xss/dom-fixed.html', 'task1-xss/fixed.php'],
    16 => ['login.php'],
    18 => ['login.php'],
];
for ($week = 2; $week <= 18; $week++) {
    $repo = "WST-WEEK{$week}-LAB";
    $folder = "week$week";
    $entries[$repo] = findEntry([
        $folder, "Week$week", sprintf('week%02d', $week), "$folder/$folder",
        "$folder/$repo-main", "$folder/$repo-main/$folder", "$repo-main", "$repo-main/$folder"
    ], array_merge($index, $alternatives[$week] ?? []));
}
echo 'window.techxpEntries = ', json_encode($entries, JSON_UNESCAPED_SLASHES), ';';
