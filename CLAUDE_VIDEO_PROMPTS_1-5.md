# Claude-Ready Prompts (Copy/Paste) — Video for Case Studies 1–5

**What this is:** for each case study, a ready-to-paste prompt you can give to Claude (claude.ai). The prompt tells Claude to generate a **single-file HTML video presentation** (auto-playing slides + subtitles + voiceover-ready timing) that you can open in a browser and screen-record as your video.

> **Important:** Claude cannot export an MP4 directly. The prompt below makes Claude generate a self-contained HTML file that plays like a video (auto-advance slides, big subtitles, timer). Open it in Chrome, press Play, then screen-record it (Win+G / OBS / CapCut recorder). That gives you the MP4.

**Tip:** Paste ONE case study prompt at a time into Claude.

---

## CASE STUDY 1 — Equipment Information System

Copy everything inside the code block below and paste it into Claude.

````text
Create a single self-contained HTML file named case-study-1-equipment-information-system-video.html that plays like a 5-minute presentation video in the browser. No external libraries, no CDN, no frameworks. Everything in one HTML file with inline CSS and JS.

GOAL
- A code-defense presentation video for: Case Study 1 — Equipment Information System
- Student: Geahid S. Agao, BS Information Technology 3rd Year
- Live website reference: https://2450114.techxp.me/equipment-system/index.php
- The page should auto-play like a video: slides advance automatically with a timer, subtitles are shown at the bottom, and there is a Play/Pause button, Restart button, and a progress bar.
- Also support manual Next/Prev buttons and arrow keys.

DESIGN (must match)
- 16:9 slide layout, centered on page
- White background, dark text (#1a1a1a), grey borders (#d7dde5), blue links (#2563eb)
- Clean professional look (school code-defense style), not flashy
- Monospace code blocks (Consolas/Courier New) with light grey background
- Large readable subtitle/caption bar at the bottom: dark background (#111827), white text, centered, 20-22px
- A visible timer showing current slide time and total time
- Smooth fade transition between slides

VIDEO BEHAVIOR
- Auto-play on load (or show a big Play button)
- 10 slides total, ~30 seconds each (total ~5 minutes)
- Show the subtitle text for the current slide in the caption bar
- Highlight the slide title and file name clearly
- Progress bar at bottom showing overall progress

SLIDE CONTENT (use this exact content; do not invent code)

SLIDE 1 — INTRODUCTION
Title: Equipment Information System
Subtitle/script: Good day, everyone. I am Geahid S. Agao, a third-year BS Information Technology student. Today I will present my Equipment Information System, a PHP and MySQL project for managing equipment records such as equipment name, brand, storage location, and quantity. I will walk through the actual code and explain how each file handles CRUD operations.
On screen: show system name, 'Presenter: Geahid S. Agao', 'BS Information Technology – 3rd Year', 'PHP + MySQL CRUD System', and live URL https://2450114.techxp.me/equipment-system/index.php

SLIDE 2 — config.php (Database connection & helpers)
Subtitle/script: This is config.php. It connects the system to MySQL using PDO. For hosting it uses the agao2450114 database on localhost, and the local XAMPP settings for equipment_db are commented below for easy switching. I set PDO to throw exceptions and return associative arrays. The debug flag controls whether real connection errors are shown. The helper functions are: e() to escape HTML output, getRecordId() to accept only positive integer IDs, postValue() to trim POST input, and textLength() to count characters safely.
Code to show:
<?php
// ---- Hosting (techxp.me) settings. The only database on the hosting account is agao2450114. ----
$host = 'localhost';
$dbName = 'agao2450114';
$username = 'agao2450114';
$password = '********';

// ---- Local XAMPP settings: comment out the four lines above and use these instead ----
// $host = 'localhost';
// $dbName = 'equipment_db';
// $username = 'root';
// $password = '';

// Set to true only while fixing a connection problem, then set it back to false.
$debug = false;

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbName;charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );
} catch (PDOException $e) {
    if ($debug) {
        exit('Connection failed: ' . $e->getMessage());
    }
    exit('Database connection failed. Check config.php.');
}

// Escape database text before printing it in HTML.
function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

// Return a positive integer ID, or 0 when the value is missing or invalid.
function getRecordId($value) {
    $id = filter_var($value, FILTER_VALIDATE_INT);
    return ($id !== false && $id > 0) ? $id : 0;
}

// Read one trimmed text value from POST (an empty string if missing).
function postValue($name) {
    $value = $_POST[$name] ?? '';
    return is_string($value) ? trim($value) : '';
}

// Character count that also works for non-English text.
function textLength($value) {
    return function_exists('mb_strlen') ? mb_strlen($value, 'UTF-8') : strlen($value);
}

SLIDE 3 — index.php (List records / READ)
Subtitle/script: This is index.php, the main equipment list page. It loads config.php, then runs a SELECT query on the equipment table ordered by id DESC so the newest equipment record appears first. fetchAll() gets all rows. The foreach loop renders each record in a table showing ID, Equipment Name, Brand, Storage Location, and Quantity, plus View, Edit, and Delete links. Every value is printed through e() to prevent unsafe HTML output.
Code to show:
<?php
require_once 'config.php';

$records = $pdo->query('SELECT id, equipment_name, brand, storage_location, quantity FROM equipment ORDER BY id DESC')->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Equipment Information System</title>
<style>
body { font-family: Arial, sans-serif; margin: 20px; }
table { border-collapse: collapse; }
th, td { border: 1px solid #999; padding: 6px 10px; text-align: left; }
.error { color: #b00020; }
</style>
</head>
<body>
<h1>Equipment Information System</h1>
<p><a href="create.php">Add New</a></p>

<?php if (!$records): ?>
    <p>No records found.</p>
<?php else: ?>
    <table>
        <thead>
            <tr><th>ID</th><th>Equipment Name</th><th>Brand</th><th>Storage Location</th><th>Quantity</th><th>Actions</th></tr>
        </thead>
        <tbody>
        <?php foreach ($records as $record): ?>
            <tr>
                <td><?= e($record['id']) ?></td>
                <td><?= e($record['equipment_name']) ?></td>
                <td><?= e($record['brand']) ?></td>
                <td><?= e($record['storage_location']) ?></td>
                <td><?= e($record['quantity']) ?></td>
                <td>
                    <a href="view.php?id=<?= e($record['id']) ?>">View</a> |
                    <a href="edit.php?id=<?= e($record['id']) ?>">Edit</a> |
                    <a href="delete.php?id=<?= e($record['id']) ?>">Delete</a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>
</body>
</html>

SLIDE 4 — create.php (Add record / CREATE)
Subtitle/script: This is create.php, which adds a new equipment record. When the form is submitted with POST, postValue() reads and trims the equipment name, brand, storage location, and quantity. The code checks required fields and maximum lengths. For quantity, it uses preg_match to allow only whole numbers 0 or more, and it rejects values that are too large for an INT. If validation passes, it runs a prepared INSERT into the equipment table and redirects back to index.php.
Code to show:
<?php
require_once 'config.php';

$errors = [];
$values = ['equipment_name' => '', 'brand' => '', 'storage_location' => '', 'quantity' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $values['equipment_name'] = postValue('equipment_name');
    if ($values['equipment_name'] === '') {
        $errors[] = 'Equipment Name is required.';
    } elseif (textLength($values['equipment_name']) > 150) {
        $errors[] = 'Equipment Name must not exceed 150 characters.';
    }
    $values['brand'] = postValue('brand');
    if ($values['brand'] === '') {
        $errors[] = 'Brand is required.';
    } elseif (textLength($values['brand']) > 100) {
        $errors[] = 'Brand must not exceed 100 characters.';
    }
    $values['storage_location'] = postValue('storage_location');
    if ($values['storage_location'] === '') {
        $errors[] = 'Storage Location is required.';
    } elseif (textLength($values['storage_location']) > 50) {
        $errors[] = 'Storage Location must not exceed 50 characters.';
    }
    $values['quantity'] = postValue('quantity');
    if ($values['quantity'] === '') {
        $errors[] = 'Quantity is required.';
    } elseif (!preg_match('/^[0-9]+$/', $values['quantity'])) {
        $errors[] = 'Quantity must be a whole number that is 0 or more.';
    } elseif (strlen(ltrim($values['quantity'], '0')) > 10 || (int)$values['quantity'] > 2147483647) {
        $errors[] = 'Quantity is too large.';
    }

    if (!$errors) {
        $stmt = $pdo->prepare('INSERT INTO equipment (equipment_name, brand, storage_location, quantity) VALUES (:equipment_name, :brand, :storage_location, :quantity)');
        $stmt->execute([
            'equipment_name' => $values['equipment_name'],
            'brand' => $values['brand'],
            'storage_location' => $values['storage_location'],
            'quantity' => (int)$values['quantity']
        ]);
        header('Location: index.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Add New Record</title>
<style>
body { font-family: Arial, sans-serif; margin: 20px; }
table { border-collapse: collapse; }
th, td { border: 1px solid #999; padding: 6px 10px; text-align: left; }
.error { color: #b00020; }
</style>
</head>
<body>
<h1>Add New Record</h1>
<?php if ($errors): ?>
    <ul class="error">
    <?php foreach ($errors as $error): ?>
        <li><?= e($error) ?></li>
    <?php endforeach; ?>
    </ul>
<?php endif; ?>

<form method="post">
<p>
    <label for="equipment_name">Equipment Name</label><br>
    <input type="text" name="equipment_name" id="equipment_name" maxlength="150" value="<?= e($values['equipment_name']) ?>" required>
</p>
<p>
    <label for="brand">Brand</label><br>
    <input type="text" name="brand" id="brand" maxlength="100" value="<?= e($values['brand']) ?>" required>
</p>
<p>
    <label for="storage_location">Storage Location</label><br>
    <input type="text" name="storage_location" id="storage_location" maxlength="50" value="<?= e($values['storage_location']) ?>" required>
</p>
<p>
    <label for="quantity">Quantity</label><br>
    <input type="number" name="quantity" id="quantity" min="0" step="1" value="<?= e($values['quantity']) ?>" required>
</p>
<p><button type="submit">Save Record</button> <a href="index.php">Cancel</a></p>
</form>
</body>
</html>

SLIDE 5 — view.php (View one record / READ)
Subtitle/script: This is view.php. It reads the equipment ID from the URL using GET, then validates it with getRecordId(). If the ID is missing or invalid, it shows “Record not found.” It prepares a SELECT query for one equipment row, executes it, and uses fetch() to get that single record. If found, it displays the equipment name, brand, storage location, and quantity safely using e().
Code to show:
<?php
require_once 'config.php';

$id = getRecordId($_GET['id'] ?? 0);
if (!$id) {
    exit('Record not found. <a href="index.php">Back</a>');
}

$stmt = $pdo->prepare('SELECT id, equipment_name, brand, storage_location, quantity FROM equipment WHERE id = :id');
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();
if (!$record) {
    exit('Record not found. <a href="index.php">Back</a>');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Record Details</title>
<style>
body { font-family: Arial, sans-serif; margin: 20px; }
table { border-collapse: collapse; }
th, td { border: 1px solid #999; padding: 6px 10px; text-align: left; }
.error { color: #b00020; }
</style>
</head>
<body>
<h1>Record Details</h1>
<p><strong>ID:</strong> <?= e($record['id']) ?></p>
<p><strong>Equipment Name:</strong> <?= e($record['equipment_name']) ?></p>
<p><strong>Brand:</strong> <?= e($record['brand']) ?></p>
<p><strong>Storage Location:</strong> <?= e($record['storage_location']) ?></p>
<p><strong>Quantity:</strong> <?= e($record['quantity']) ?></p>
<p><a href="index.php">Back</a></p>
</body>
</html>
Also show a small 'View Page Output' box with this sample record: Digital Multimeter / TestLab / Laboratory 2 / Qty 3

SLIDE 6 — edit.php (Update record / UPDATE)
Subtitle/script: This is edit.php. It loads the selected equipment record first, using the ID from GET on page load or from POST on submit. The existing values are placed in the form. After submission, it applies the same validation rules as create.php, including the whole-number quantity check. If everything is valid, it runs a prepared UPDATE on the equipment table with WHERE id = :id so only that one equipment record is changed, then redirects to index.php.
Code to show:
<?php
require_once 'config.php';

$errors = [];
$isPost = $_SERVER['REQUEST_METHOD'] === 'POST';
$id = getRecordId($isPost ? ($_POST['id'] ?? 0) : ($_GET['id'] ?? 0));
if (!$id) {
    exit('Record not found. <a href="index.php">Back</a>');
}

$stmt = $pdo->prepare('SELECT id, equipment_name, brand, storage_location, quantity FROM equipment WHERE id = :id');
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();
if (!$record) {
    exit('Record not found. <a href="index.php">Back</a>');
}

$values = $record;

if ($isPost) {
    $values['equipment_name'] = postValue('equipment_name');
    if ($values['equipment_name'] === '') {
        $errors[] = 'Equipment Name is required.';
    } elseif (textLength($values['equipment_name']) > 150) {
        $errors[] = 'Equipment Name must not exceed 150 characters.';
    }
    $values['brand'] = postValue('brand');
    if ($values['brand'] === '') {
        $errors[] = 'Brand is required.';
    } elseif (textLength($values['brand']) > 100) {
        $errors[] = 'Brand must not exceed 100 characters.';
    }
    $values['storage_location'] = postValue('storage_location');
    if ($values['storage_location'] === '') {
        $errors[] = 'Storage Location is required.';
    } elseif (textLength($values['storage_location']) > 50) {
        $errors[] = 'Storage Location must not exceed 50 characters.';
    }
    $values['quantity'] = postValue('quantity');
    if ($values['quantity'] === '') {
        $errors[] = 'Quantity is required.';
    } elseif (!preg_match('/^[0-9]+$/', $values['quantity'])) {
        $errors[] = 'Quantity must be a whole number that is 0 or more.';
    } elseif (strlen(ltrim($values['quantity'], '0')) > 10 || (int)$values['quantity'] > 2147483647) {
        $errors[] = 'Quantity is too large.';
    }

    if (!$errors) {
        $stmt = $pdo->prepare('UPDATE equipment SET equipment_name = :equipment_name, brand = :brand, storage_location = :storage_location, quantity = :quantity WHERE id = :id');
        $stmt->execute([
            'equipment_name' => $values['equipment_name'],
            'brand' => $values['brand'],
            'storage_location' => $values['storage_location'],
            'quantity' => (int)$values['quantity'],
            'id' => $id
        ]);
        header('Location: index.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Record</title>
<style>
body { font-family: Arial, sans-serif; margin: 20px; }
table { border-collapse: collapse; }
th, td { border: 1px solid #999; padding: 6px 10px; text-align: left; }
.error { color: #b00020; }
</style>
</head>
<body>
<h1>Edit Record</h1>
<?php if ($errors): ?>
    <ul class="error">
    <?php foreach ($errors as $error): ?>
        <li><?= e($error) ?></li>
    <?php endforeach; ?>
    </ul>
<?php endif; ?>

<form method="post">
<input type="hidden" name="id" value="<?= e($id) ?>">
<p>
    <label for="equipment_name">Equipment Name</label><br>
    <input type="text" name="equipment_name" id="equipment_name" maxlength="150" value="<?= e($values['equipment_name']) ?>" required>
</p>
<p>
    <label for="brand">Brand</label><br>
    <input type="text" name="brand" id="brand" maxlength="100" value="<?= e($values['brand']) ?>" required>
</p>
<p>
    <label for="storage_location">Storage Location</label><br>
    <input type="text" name="storage_location" id="storage_location" maxlength="50" value="<?= e($values['storage_location']) ?>" required>
</p>
<p>
    <label for="quantity">Quantity</label><br>
    <input type="number" name="quantity" id="quantity" min="0" step="1" value="<?= e($values['quantity']) ?>" required>
</p>
<p><button type="submit">Save Changes</button> <a href="index.php">Cancel</a></p>
</form>
</body>
</html>

SLIDE 7 — delete.php (Delete record / DELETE)
Subtitle/script: This is delete.php. It first loads the selected equipment record and shows a confirmation page with the equipment name and storage location. The record is only deleted when the form is submitted by POST and the confirm button is pressed. Then it runs a prepared DELETE FROM equipment WHERE id = :id. If the user clicks Cancel, no delete query runs.
Code to show:
<?php
require_once 'config.php';

$isPost = $_SERVER['REQUEST_METHOD'] === 'POST';
$id = getRecordId($isPost ? ($_POST['id'] ?? 0) : ($_GET['id'] ?? 0));
if (!$id) {
    exit('Record not found. <a href="index.php">Back</a>');
}

$stmt = $pdo->prepare('SELECT id, equipment_name, brand, storage_location, quantity FROM equipment WHERE id = :id');
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();
if (!$record) {
    exit('Record not found. <a href="index.php">Back</a>');
}

// Delete only after the confirmation form is submitted with POST.
if ($isPost && isset($_POST['confirm'])) {
    $stmt = $pdo->prepare('DELETE FROM equipment WHERE id = :id');
    $stmt->execute(['id' => $id]);
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Confirm Delete</title>
<style>
body { font-family: Arial, sans-serif; margin: 20px; }
table { border-collapse: collapse; }
th, td { border: 1px solid #999; padding: 6px 10px; text-align: left; }
.error { color: #b00020; }
</style>
</head>
<body>
<h1>Confirm Deletion</h1>
<p>Are you sure you want to delete this record?</p>
<p><strong>Equipment Name:</strong> <?= e($record['equipment_name']) ?></p>
<p><strong>Storage Location:</strong> <?= e($record['storage_location']) ?></p>

<form method="post">
    <input type="hidden" name="id" value="<?= e($id) ?>">
    <button type="submit" name="confirm" value="1">Confirm Delete</button>
    <a href="index.php">Cancel</a>
</form>
</body>
</html>

SLIDE 8 — database.sql (Schema & sample data)
Subtitle/script: This is database.sql for the Equipment Information System. It creates the equipment table with id as an INT AUTO_INCREMENT PRIMARY KEY. The fields are equipment_name, brand, storage_location, and quantity. DROP TABLE IF EXISTS makes re-importing clean. The sample data inserts three items: a Digital Multimeter, an Oscilloscope, and a Soldering Station. On hosting the agao2450114 database is used; the CREATE DATABASE lines are for local XAMPP setup.
Code to show:
-- Equipment Information System
-- Database: equipment_db    Main table: equipment
--
-- HOSTING (techxp.me): you can only use the database agao2450114, so leave the two lines below
--   commented out and import this file while agao2450114 is selected in phpMyAdmin.
-- LOCAL (XAMPP / fresh MySQL): remove the leading "-- " from the two lines below.
-- CREATE DATABASE IF NOT EXISTS equipment_db;
-- USE equipment_db;

DROP TABLE IF EXISTS equipment;

CREATE TABLE equipment (
    id INT AUTO_INCREMENT PRIMARY KEY,
    equipment_name VARCHAR(150) NOT NULL,
    brand VARCHAR(100) NOT NULL,
    storage_location VARCHAR(50) NOT NULL,
    quantity INT NOT NULL
);

INSERT INTO equipment (equipment_name, brand, storage_location, quantity) VALUES
('Digital Multimeter', 'TestLab', 'Laboratory 2', 3),
('Oscilloscope', 'ScopeTech', 'Laboratory 1', 2),
('Soldering Station', 'HeatPro', 'Storage Room A', 5);

SLIDE 9 — README.md (Setup & documentation)
Subtitle/script: This is README.md. It explains how to run the Equipment Information System: place the folder in htdocs, start Apache and MySQL, import database.sql in phpMyAdmin, and check config.php credentials. The local URL is localhost/equipment-system/index.php and the hosted URL is 2450114.techxp.me/equipment-system. The key feature note is that quantity must be a whole number of 0 or more and invalid IDs show Record not found.
Code/text to show:
# Equipment Information System

## Requirements
Local PHP server with PDO MySQL support and a MySQL database.

## Database
Database name: equipment_db (on the techxp.me hosting, the provided database agao2450114 is used instead)
Main table: equipment

## Setup
1. Place the project folder in the web server's document root (htdocs for XAMPP, or the site root on the hosting).
2. Import database.sql in phpMyAdmin. On the hosting, select the agao2450114 database first and keep the two CREATE DATABASE / USE lines commented out. On a fresh local MySQL, remove the leading "-- " from those two lines.
3. Set the database name and credentials in config.php. The hosting settings are active by default; the local XAMPP settings (root, empty password, equipment_db) are included as comments.
4. Open the local URL below (or the hosted URL: https://2450114.techxp.me/equipment-system/index.php).

## Local URL
http://localhost/equipment-system/index.php

## Features
Create, list, view, edit, delete, and case-specific validation. Quantity must be a whole number of 0 or more (zero is valid). Records are saved with PDO prepared statements, changes use POST, saved values are escaped before display, and invalid or missing IDs show "Record not found".

SLIDE 10 — CONCLUSION / WORKFLOW
Subtitle/script: To conclude, the Equipment Information System completes CRUD for equipment records: Create adds equipment, Read lists and views it, Update edits it, and Delete removes it after confirmation. It uses PDO prepared statements, server-side validation, htmlspecialchars through e(), and ID validation through getRecordId(). The case rule is that quantity must be a whole number zero or more. Thank you, I am ready for questions.
On screen: show CRUD summary cards (CREATE=create.php INSERT, READ=index.php/view.php SELECT, UPDATE=edit.php UPDATE, DELETE=delete.php DELETE) and the case rule: Quantity must be a whole number of 0 or more (zero is allowed).

OUTPUT
- Return the complete HTML file content.
- Make sure the code blocks are escaped properly in HTML.
- Keep it self-contained and ready to save as .html and open in Chrome.
````

---

## CASE STUDY 2 — Activity Registration Information System

Copy everything inside the code block below and paste it into Claude.

````text
Create a single self-contained HTML file named case-study-2-activity-registration-information-system-video.html that plays like a 5-minute presentation video in the browser. No external libraries, no CDN, no frameworks. Everything in one HTML file with inline CSS and JS.

GOAL
- A code-defense presentation video for: Case Study 2 — Activity Registration Information System
- Student: Geahid S. Agao, BS Information Technology 3rd Year
- Live website reference: https://2450114.techxp.me/activity-registration-system/index.php
- The page should auto-play like a video: slides advance automatically with a timer, subtitles are shown at the bottom, and there is a Play/Pause button, Restart button, and a progress bar.
- Also support manual Next/Prev buttons and arrow keys.

DESIGN (must match)
- 16:9 slide layout, centered on page
- White background, dark text (#1a1a1a), grey borders (#d7dde5), blue links (#2563eb)
- Clean professional look (school code-defense style), not flashy
- Monospace code blocks (Consolas/Courier New) with light grey background
- Large readable subtitle/caption bar at the bottom: dark background (#111827), white text, centered, 20-22px
- A visible timer showing current slide time and total time
- Smooth fade transition between slides

VIDEO BEHAVIOR
- Auto-play on load (or show a big Play button)
- 10 slides total, ~30 seconds each (total ~5 minutes)
- Show the subtitle text for the current slide in the caption bar
- Highlight the slide title and file name clearly
- Progress bar at bottom showing overall progress

SLIDE CONTENT (use this exact content; do not invent code)

SLIDE 1 — INTRODUCTION
Title: Activity Registration Information System
Subtitle/script: Good day, everyone. I am Geahid S. Agao, a third-year BS Information Technology student. Today I will present my Activity Registration Information System, a PHP and MySQL project for managing registration records. Each record stores a registration number, participant name, activity name, event period, and status. I will explain how the code performs CRUD operations.
On screen: show system name, 'Presenter: Geahid S. Agao', 'BS Information Technology – 3rd Year', 'PHP + MySQL CRUD System', and live URL https://2450114.techxp.me/activity-registration-system/index.php

SLIDE 2 — config.php (Database connection & helpers)
Subtitle/script: This is config.php. It creates the PDO connection to MySQL. The hosting setup uses the agao2450114 database, while the local XAMPP option for activity_registration_db is commented out. PDO is configured with ERRMODE_EXCEPTION and FETCH_ASSOC. The debug flag controls error visibility. The helpers are e() for safe HTML output, getRecordId() for positive integer IDs, postValue() for trimmed POST values, and textLength() for proper character length checks.
Code to show:
<?php
// ---- Hosting (techxp.me) settings. The only database on the hosting account is agao2450114. ----
$host = 'localhost';
$dbName = 'agao2450114';
$username = 'agao2450114';
$password = '********';

// ---- Local XAMPP settings: comment out the four lines above and use these instead ----
// $host = 'localhost';
// $dbName = 'activity_registration_db';
// $username = 'root';
// $password = '';

// Set to true only while fixing a connection problem, then set it back to false.
$debug = true;

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbName;charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );
} catch (PDOException $e) {
    if ($debug) {
        exit('Connection failed: ' . $e->getMessage());
    }
    exit('Database connection failed. Check config.php.');
}

// Escape database text before printing it in HTML.
function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

// Return a positive integer ID, or 0 when the value is missing or invalid.
function getRecordId($value) {
    $id = filter_var($value, FILTER_VALIDATE_INT);
    return ($id !== false && $id > 0) ? $id : 0;
}

// Read one trimmed text value from POST (an empty string if missing).
function postValue($name) {
    $value = $_POST[$name] ?? '';
    return is_string($value) ? trim($value) : '';
}

// Character count that also works for non-English text.
function textLength($value) {
    return function_exists('mb_strlen') ? mb_strlen($value, 'UTF-8') : strlen($value);
}

SLIDE 3 — index.php (List records / READ)
Subtitle/script: This is index.php, the main registration list. It includes config.php and selects all rows from the registrations table ordered by id DESC. fetchAll() returns the records, and foreach displays them in a table. The columns are Registration Number, Participant Name, Activity Name, Event Period, and Status. Each row has View, Edit, and Delete links, and all displayed values use e().
Code to show:
<?php
require_once 'config.php';

$records = $pdo->query('SELECT id, registration_number, participant_name, activity_name, event_period, status FROM registrations ORDER BY id DESC')->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Activity Registration Information System</title>
<style>
body { font-family: Arial, sans-serif; margin: 20px; }
table { border-collapse: collapse; }
th, td { border: 1px solid #999; padding: 6px 10px; text-align: left; }
.error { color: #b00020; }
</style>
</head>
<body>
<h1>Activity Registration Information System</h1>
<p><a href="create.php">Add New</a></p>

<?php if (!$records): ?>
    <p>No records found.</p>
<?php else: ?>
    <table>
        <thead>
            <tr><th>ID</th><th>Registration Number</th><th>Participant Name</th><th>Activity Name</th><th>Event Period</th><th>Status</th><th>Actions</th></tr>
        </thead>
        <tbody>
        <?php foreach ($records as $record): ?>
            <tr>
                <td><?= e($record['id']) ?></td>
                <td><?= e($record['registration_number']) ?></td>
                <td><?= e($record['participant_name']) ?></td>
                <td><?= e($record['activity_name']) ?></td>
                <td><?= e($record['event_period']) ?></td>
                <td><?= e($record['status']) ?></td>
                <td>
                    <a href="view.php?id=<?= e($record['id']) ?>">View</a> |
                    <a href="edit.php?id=<?= e($record['id']) ?>">Edit</a> |
                    <a href="delete.php?id=<?= e($record['id']) ?>">Delete</a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>
</body>
</html>

SLIDE 4 — create.php (Add record / CREATE)
Subtitle/script: This is create.php. It handles new activity registration records. On POST, it reads and validates registration number, participant name, activity name, event period, and status. Required fields and max lengths are checked. The important case rule is status: it must be either Registered or Withdrawn, validated with in_array. If valid, the code inserts the record into registrations using a prepared statement and redirects to index.php.
Code to show:
<?php
require_once 'config.php';

$errors = [];
$values = ['registration_number' => '', 'participant_name' => '', 'activity_name' => '', 'event_period' => '', 'status' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $values['registration_number'] = postValue('registration_number');
    if ($values['registration_number'] === '') {
        $errors[] = 'Registration Number is required.';
    } elseif (textLength($values['registration_number']) > 30) {
        $errors[] = 'Registration Number must not exceed 30 characters.';
    }
    $values['participant_name'] = postValue('participant_name');
    if ($values['participant_name'] === '') {
        $errors[] = 'Participant Name is required.';
    } elseif (textLength($values['participant_name']) > 100) {
        $errors[] = 'Participant Name must not exceed 100 characters.';
    }
    $values['activity_name'] = postValue('activity_name');
    if ($values['activity_name'] === '') {
        $errors[] = 'Activity Name is required.';
    } elseif (textLength($values['activity_name']) > 100) {
        $errors[] = 'Activity Name must not exceed 100 characters.';
    }
    $values['event_period'] = postValue('event_period');
    if ($values['event_period'] === '') {
        $errors[] = 'Event Period is required.';
    } elseif (textLength($values['event_period']) > 50) {
        $errors[] = 'Event Period must not exceed 50 characters.';
    }
    $values['status'] = postValue('status');
    if ($values['status'] === '') {
        $errors[] = 'Status is required.';
    } elseif (!in_array($values['status'], ['Registered', 'Withdrawn'], true)) {
        $errors[] = 'Status must be either Registered or Withdrawn.';
    }

    if (!$errors) {
        $stmt = $pdo->prepare('INSERT INTO registrations (registration_number, participant_name, activity_name, event_period, status) VALUES (:registration_number, :participant_name, :activity_name, :event_period, :status)');
        $stmt->execute([
            'registration_number' => $values['registration_number'],
            'participant_name' => $values['participant_name'],
            'activity_name' => $values['activity_name'],
            'event_period' => $values['event_period'],
            'status' => $values['status']
        ]);
        header('Location: index.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Add New Record</title>
<style>
body { font-family: Arial, sans-serif; margin: 20px; }
table { border-collapse: collapse; }
th, td { border: 1px solid #999; padding: 6px 10px; text-align: left; }
.error { color: #b00020; }
</style>
</head>
<body>
<h1>Add New Record</h1>
<?php if ($errors): ?>
    <ul class="error">
    <?php foreach ($errors as $error): ?>
        <li><?= e($error) ?></li>
    <?php endforeach; ?>
    </ul>
<?php endif; ?>

<form method="post">
<p>
    <label for="registration_number">Registration Number</label><br>
    <input type="text" name="registration_number" id="registration_number" maxlength="30" value="<?= e($values['registration_number']) ?>" required>
</p>
<p>
    <label for="participant_name">Participant Name</label><br>
    <input type="text" name="participant_name" id="participant_name" maxlength="100" value="<?= e($values['participant_name']) ?>" required>
</p>
<p>
    <label for="activity_name">Activity Name</label><br>
    <input type="text" name="activity_name" id="activity_name" maxlength="100" value="<?= e($values['activity_name']) ?>" required>
</p>
<p>
    <label for="event_period">Event Period</label><br>
    <input type="text" name="event_period" id="event_period" maxlength="50" value="<?= e($values['event_period']) ?>" required>
</p>
<p>
    <label for="status">Status</label><br>
    <select name="status" id="status" required>
        <option value="">Select status</option>
        <?php foreach (['Registered', 'Withdrawn'] as $option): ?>
            <option value="<?= e($option) ?>"<?= (string)$values['status'] === (string)$option ? ' selected' : '' ?>><?= e($option) ?></option>
        <?php endforeach; ?>
    </select>
</p>
<p><button type="submit">Save Record</button> <a href="index.php">Cancel</a></p>
</form>
</body>
</html>

SLIDE 5 — view.php (View one record / READ)
Subtitle/script: This is view.php. It gets the registration ID from GET and validates it with getRecordId(). If the ID is bad or the record does not exist, it shows Record not found. If found, it fetches one registration row with a prepared SELECT and displays the registration number, participant name, activity name, event period, and status using e().
Code to show:
<?php
require_once 'config.php';

$id = getRecordId($_GET['id'] ?? 0);
if (!$id) {
    exit('Record not found. <a href="index.php">Back</a>');
}

$stmt = $pdo->prepare('SELECT id, registration_number, participant_name, activity_name, event_period, status FROM registrations WHERE id = :id');
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();
if (!$record) {
    exit('Record not found. <a href="index.php">Back</a>');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Record Details</title>
<style>
body { font-family: Arial, sans-serif; margin: 20px; }
table { border-collapse: collapse; }
th, td { border: 1px solid #999; padding: 6px 10px; text-align: left; }
.error { color: #b00020; }
</style>
</head>
<body>
<h1>Record Details</h1>
<p><strong>ID:</strong> <?= e($record['id']) ?></p>
<p><strong>Registration Number:</strong> <?= e($record['registration_number']) ?></p>
<p><strong>Participant Name:</strong> <?= e($record['participant_name']) ?></p>
<p><strong>Activity Name:</strong> <?= e($record['activity_name']) ?></p>
<p><strong>Event Period:</strong> <?= e($record['event_period']) ?></p>
<p><strong>Status:</strong> <?= e($record['status']) ?></p>
<p><a href="index.php">Back</a></p>
</body>
</html>
Also show a small 'View Page Output' box with this sample record: REG-001 / Casey Ramos / Basic Photography / November 2026 / Registered

SLIDE 6 — edit.php (Update record / UPDATE)
Subtitle/script: This is edit.php. It loads the existing registration record, then shows it in the form. When submitted, it validates the same fields as create.php. The status rule still applies: only Registered or Withdrawn are accepted. This means withdrawing changes the status but keeps the registration record. After validation, it runs a prepared UPDATE with WHERE id = :id and redirects to index.php.
Code to show:
<?php
require_once 'config.php';

$errors = [];
$isPost = $_SERVER['REQUEST_METHOD'] === 'POST';
$id = getRecordId($isPost ? ($_POST['id'] ?? 0) : ($_GET['id'] ?? 0));
if (!$id) {
    exit('Record not found. <a href="index.php">Back</a>');
}

$stmt = $pdo->prepare('SELECT id, registration_number, participant_name, activity_name, event_period, status FROM registrations WHERE id = :id');
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();
if (!$record) {
    exit('Record not found. <a href="index.php">Back</a>');
}

$values = $record;

if ($isPost) {
    $values['registration_number'] = postValue('registration_number');
    if ($values['registration_number'] === '') {
        $errors[] = 'Registration Number is required.';
    } elseif (textLength($values['registration_number']) > 30) {
        $errors[] = 'Registration Number must not exceed 30 characters.';
    }
    $values['participant_name'] = postValue('participant_name');
    if ($values['participant_name'] === '') {
        $errors[] = 'Participant Name is required.';
    } elseif (textLength($values['participant_name']) > 100) {
        $errors[] = 'Participant Name must not exceed 100 characters.';
    }
    $values['activity_name'] = postValue('activity_name');
    if ($values['activity_name'] === '') {
        $errors[] = 'Activity Name is required.';
    } elseif (textLength($values['activity_name']) > 100) {
        $errors[] = 'Activity Name must not exceed 100 characters.';
    }
    $values['event_period'] = postValue('event_period');
    if ($values['event_period'] === '') {
        $errors[] = 'Event Period is required.';
    } elseif (textLength($values['event_period']) > 50) {
        $errors[] = 'Event Period must not exceed 50 characters.';
    }
    $values['status'] = postValue('status');
    if ($values['status'] === '') {
        $errors[] = 'Status is required.';
    } elseif (!in_array($values['status'], ['Registered', 'Withdrawn'], true)) {
        $errors[] = 'Status must be either Registered or Withdrawn.';
    }

    if (!$errors) {
        $stmt = $pdo->prepare('UPDATE registrations SET registration_number = :registration_number, participant_name = :participant_name, activity_name = :activity_name, event_period = :event_period, status = :status WHERE id = :id');
        $stmt->execute([
            'registration_number' => $values['registration_number'],
            'participant_name' => $values['participant_name'],
            'activity_name' => $values['activity_name'],
            'event_period' => $values['event_period'],
            'status' => $values['status'],
            'id' => $id
        ]);
        header('Location: index.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Record</title>
<style>
body { font-family: Arial, sans-serif; margin: 20px; }
table { border-collapse: collapse; }
th, td { border: 1px solid #999; padding: 6px 10px; text-align: left; }
.error { color: #b00020; }
</style>
</head>
<body>
<h1>Edit Record</h1>
<?php if ($errors): ?>
    <ul class="error">
    <?php foreach ($errors as $error): ?>
        <li><?= e($error) ?></li>
    <?php endforeach; ?>
    </ul>
<?php endif; ?>

<form method="post">
<input type="hidden" name="id" value="<?= e($id) ?>">
<p>
    <label for="registration_number">Registration Number</label><br>
    <input type="text" name="registration_number" id="registration_number" maxlength="30" value="<?= e($values['registration_number']) ?>" required>
</p>
<p>
    <label for="participant_name">Participant Name</label><br>
    <input type="text" name="participant_name" id="participant_name" maxlength="100" value="<?= e($values['participant_name']) ?>" required>
</p>
<p>
    <label for="activity_name">Activity Name</label><br>
    <input type="text" name="activity_name" id="activity_name" maxlength="100" value="<?= e($values['activity_name']) ?>" required>
</p>
<p>
    <label for="event_period">Event Period</label><br>
    <input type="text" name="event_period" id="event_period" maxlength="50" value="<?= e($values['event_period']) ?>" required>
</p>
<p>
    <label for="status">Status</label><br>
    <select name="status" id="status" required>
        <option value="">Select status</option>
        <?php foreach (['Registered', 'Withdrawn'] as $option): ?>
            <option value="<?= e($option) ?>"<?= (string)$values['status'] === (string)$option ? ' selected' : '' ?>><?= e($option) ?></option>
        <?php endforeach; ?>
    </select>
</p>
<p><button type="submit">Save Changes</button> <a href="index.php">Cancel</a></p>
</form>
</body>
</html>

SLIDE 7 — delete.php (Delete record / DELETE)
Subtitle/script: This is delete.php. It loads the selected registration and asks for confirmation, showing the participant name and activity name. Deletion happens only on a POST request with confirm. It then executes a prepared DELETE from registrations by ID. Cancel leaves the record untouched.
Code to show:
<?php
require_once 'config.php';

$isPost = $_SERVER['REQUEST_METHOD'] === 'POST';
$id = getRecordId($isPost ? ($_POST['id'] ?? 0) : ($_GET['id'] ?? 0));
if (!$id) {
    exit('Record not found. <a href="index.php">Back</a>');
}

$stmt = $pdo->prepare('SELECT id, registration_number, participant_name, activity_name, event_period, status FROM registrations WHERE id = :id');
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();
if (!$record) {
    exit('Record not found. <a href="index.php">Back</a>');
}

// Delete only after the confirmation form is submitted with POST.
if ($isPost && isset($_POST['confirm'])) {
    $stmt = $pdo->prepare('DELETE FROM registrations WHERE id = :id');
    $stmt->execute(['id' => $id]);
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Confirm Delete</title>
<style>
body { font-family: Arial, sans-serif; margin: 20px; }
table { border-collapse: collapse; }
th, td { border: 1px solid #999; padding: 6px 10px; text-align: left; }
.error { color: #b00020; }
</style>
</head>
<body>
<h1>Confirm Deletion</h1>
<p>Are you sure you want to delete this record?</p>
<p><strong>Participant Name:</strong> <?= e($record['participant_name']) ?></p>
<p><strong>Activity Name:</strong> <?= e($record['activity_name']) ?></p>

<form method="post">
    <input type="hidden" name="id" value="<?= e($id) ?>">
    <button type="submit" name="confirm" value="1">Confirm Delete</button>
    <a href="index.php">Cancel</a>
</form>
</body>
</html>

SLIDE 8 — database.sql (Schema & sample data)
Subtitle/script: This is database.sql for the Activity Registration Information System. The registrations table uses an AUTO_INCREMENT primary key id and stores registration_number, participant_name, activity_name, event_period, and status. The sample records include Casey Ramos, Morgan Lee, and Taylor Cruz, with one Withdrawn example to show the status rule. DROP TABLE IF EXISTS supports clean re-import.
Code to show:
-- Activity Registration Information System
-- Database: activity_registration_db    Main table: registrations
--
-- HOSTING (techxp.me): you can only use the database agao2450114, so leave the two lines below
--   commented out and import this file while agao2450114 is selected in phpMyAdmin.
-- LOCAL (XAMPP / fresh MySQL): remove the leading "-- " from the two lines below.
-- CREATE DATABASE IF NOT EXISTS activity_registration_db;
-- USE activity_registration_db;

DROP TABLE IF EXISTS registrations;

CREATE TABLE registrations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    registration_number VARCHAR(30) NOT NULL,
    participant_name VARCHAR(100) NOT NULL,
    activity_name VARCHAR(100) NOT NULL,
    event_period VARCHAR(50) NOT NULL,
    status VARCHAR(20) NOT NULL
);

INSERT INTO registrations (registration_number, participant_name, activity_name, event_period, status) VALUES
('REG-001', 'Casey Ramos', 'Basic Photography', 'November 2026', 'Registered'),
('REG-002', 'Morgan Lee', 'Community Gardening', 'November 2026', 'Registered'),
('REG-003', 'Taylor Cruz', 'Basic Photography', 'December 2026', 'Withdrawn');

SLIDE 9 — README.md (Setup & documentation)
Subtitle/script: This is README.md. It gives the setup steps for XAMPP and phpMyAdmin, the local and hosted URLs, and the feature summary. The important feature is that status must be Registered or Withdrawn, and withdrawing changes status while keeping the record. It also notes prepared statements, POST changes, escaped output, and Record not found for invalid IDs.
Code/text to show:
# Activity Registration Information System

## Requirements
Local PHP server with PDO MySQL support and a MySQL database.

## Database
Database name: activity_registration_db (on the techxp.me hosting, the provided database agao2450114 is used instead)
Main table: registrations

## Setup
1. Place the project folder in the web server's document root (htdocs for XAMPP, or the site root on the hosting).
2. Import database.sql in phpMyAdmin. On the hosting, select the agao2450114 database first and keep the two CREATE DATABASE / USE lines commented out. On a fresh local MySQL, remove the leading "-- " from those two lines.
3. Set the database name and credentials in config.php. The hosting settings are active by default; the local XAMPP settings (root, empty password, activity_registration_db) are included as comments.
4. Open the local URL below (or the hosted URL: https://2450114.techxp.me/activity-registration-system/index.php).

## Local URL
http://localhost/activity-registration-system/index.php

## Features
Create, list, view, edit, delete, and case-specific validation. Status must be Registered or Withdrawn; withdrawing changes the status and keeps the record. Records are saved with PDO prepared statements, changes use POST, saved values are escaped before display, and invalid or missing IDs show "Record not found".

SLIDE 10 — CONCLUSION / WORKFLOW
Subtitle/script: To conclude, the Activity Registration Information System manages registration records with full CRUD. Create adds a registration, Read lists and views it, Update can change details or withdraw it, and Delete removes it only after confirmation. The case-specific rule is the status field: Registered or Withdrawn only. Thank you, I am ready for questions.
On screen: show CRUD summary cards (CREATE=create.php INSERT, READ=index.php/view.php SELECT, UPDATE=edit.php UPDATE, DELETE=delete.php DELETE) and the case rule: Status must be either Registered or Withdrawn; withdrawing keeps the record.

OUTPUT
- Return the complete HTML file content.
- Make sure the code blocks are escaped properly in HTML.
- Keep it self-contained and ready to save as .html and open in Chrome.
````

---

## CASE STUDY 3 — Employee Information System

Copy everything inside the code block below and paste it into Claude.

````text
Create a single self-contained HTML file named case-study-3-employee-information-system-video.html that plays like a 5-minute presentation video in the browser. No external libraries, no CDN, no frameworks. Everything in one HTML file with inline CSS and JS.

GOAL
- A code-defense presentation video for: Case Study 3 — Employee Information System
- Student: Geahid S. Agao, BS Information Technology 3rd Year
- Live website reference: https://2450114.techxp.me/employee-system/index.php
- The page should auto-play like a video: slides advance automatically with a timer, subtitles are shown at the bottom, and there is a Play/Pause button, Restart button, and a progress bar.
- Also support manual Next/Prev buttons and arrow keys.

DESIGN (must match)
- 16:9 slide layout, centered on page
- White background, dark text (#1a1a1a), grey borders (#d7dde5), blue links (#2563eb)
- Clean professional look (school code-defense style), not flashy
- Monospace code blocks (Consolas/Courier New) with light grey background
- Large readable subtitle/caption bar at the bottom: dark background (#111827), white text, centered, 20-22px
- A visible timer showing current slide time and total time
- Smooth fade transition between slides

VIDEO BEHAVIOR
- Auto-play on load (or show a big Play button)
- 10 slides total, ~30 seconds each (total ~5 minutes)
- Show the subtitle text for the current slide in the caption bar
- Highlight the slide title and file name clearly
- Progress bar at bottom showing overall progress

SLIDE CONTENT (use this exact content; do not invent code)

SLIDE 1 — INTRODUCTION
Title: Employee Information System
Subtitle/script: Good day, everyone. I am Geahid S. Agao, a third-year BS Information Technology student. Today I will present my Employee Information System, built with PHP and MySQL. It manages employee records containing employee number, full name, email, department, and shift number. I will explain how the code implements CRUD and validation.
On screen: show system name, 'Presenter: Geahid S. Agao', 'BS Information Technology – 3rd Year', 'PHP + MySQL CRUD System', and live URL https://2450114.techxp.me/employee-system/index.php

SLIDE 2 — config.php (Database connection & helpers)
Subtitle/script: This is config.php. It connects to MySQL through PDO using the hosting database agao2450114, with local XAMPP employee_db settings commented for local use. PDO is set to throw exceptions and fetch associative arrays. The debug flag controls error detail. Helper functions include e() for escaping HTML output, getRecordId() for validating IDs, postValue() for trimming POST data, and textLength() for character length checks.
Code to show:
<?php
// ---- Hosting (techxp.me) settings. The only database on the hosting account is agao2450114. ----
$host = 'localhost';
$dbName = 'agao2450114';
$username = 'agao2450114';
$password = '********';

// ---- Local XAMPP settings: comment out the four lines above and use these instead ----
// $host = 'localhost';
// $dbName = 'employee_db';
// $username = 'root';
// $password = '';

// Set to true only while fixing a connection problem, then set it back to false.
$debug = true;

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbName;charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );
} catch (PDOException $e) {
    if ($debug) {
        exit('Connection failed: ' . $e->getMessage());
    }
    exit('Database connection failed. Check config.php.');
}

// Escape database text before printing it in HTML.
function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

// Return a positive integer ID, or 0 when the value is missing or invalid.
function getRecordId($value) {
    $id = filter_var($value, FILTER_VALIDATE_INT);
    return ($id !== false && $id > 0) ? $id : 0;
}

// Read one trimmed text value from POST (an empty string if missing).
function postValue($name) {
    $value = $_POST[$name] ?? '';
    return is_string($value) ? trim($value) : '';
}

// Character count that also works for non-English text.
function textLength($value) {
    return function_exists('mb_strlen') ? mb_strlen($value, 'UTF-8') : strlen($value);
}

SLIDE 3 — index.php (List records / READ)
Subtitle/script: This is index.php. It loads config.php and queries the employees table, ordering records by id DESC. fetchAll() retrieves the rows and foreach displays them in the HTML table. The table shows Employee Number, Full Name, Email, Department, and Shift Number, with View, Edit, and Delete actions. All output is escaped with e().
Code to show:
<?php
require_once 'config.php';

$records = $pdo->query('SELECT id, employee_number, full_name, email, department, shift_number FROM employees ORDER BY id DESC')->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Employee Information System</title>
<style>
body { font-family: Arial, sans-serif; margin: 20px; }
table { border-collapse: collapse; }
th, td { border: 1px solid #999; padding: 6px 10px; text-align: left; }
.error { color: #b00020; }
</style>
</head>
<body>
<h1>Employee Information System</h1>
<p><a href="create.php">Add New</a></p>

<?php if (!$records): ?>
    <p>No records found.</p>
<?php else: ?>
    <table>
        <thead>
            <tr><th>ID</th><th>Employee Number</th><th>Full Name</th><th>Email</th><th>Department</th><th>Shift Number</th><th>Actions</th></tr>
        </thead>
        <tbody>
        <?php foreach ($records as $record): ?>
            <tr>
                <td><?= e($record['id']) ?></td>
                <td><?= e($record['employee_number']) ?></td>
                <td><?= e($record['full_name']) ?></td>
                <td><?= e($record['email']) ?></td>
                <td><?= e($record['department']) ?></td>
                <td><?= e($record['shift_number']) ?></td>
                <td>
                    <a href="view.php?id=<?= e($record['id']) ?>">View</a> |
                    <a href="edit.php?id=<?= e($record['id']) ?>">Edit</a> |
                    <a href="delete.php?id=<?= e($record['id']) ?>">Delete</a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>
</body>
</html>

SLIDE 4 — create.php (Add record / CREATE)
Subtitle/script: This is create.php. It adds a new employee record. On POST, it validates employee number, full name, email, department, and shift number. The case-specific checks are important here: email is validated with filter_var using FILTER_VALIDATE_EMAIL, and shift number must be one of 1, 2, 3, or 4 using in_array. If valid, it inserts into the employees table with a prepared statement and redirects to index.php.
Code to show:
<?php
require_once 'config.php';

$errors = [];
$values = ['employee_number' => '', 'full_name' => '', 'email' => '', 'department' => '', 'shift_number' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $values['employee_number'] = postValue('employee_number');
    if ($values['employee_number'] === '') {
        $errors[] = 'Employee Number is required.';
    } elseif (textLength($values['employee_number']) > 30) {
        $errors[] = 'Employee Number must not exceed 30 characters.';
    }
    $values['full_name'] = postValue('full_name');
    if ($values['full_name'] === '') {
        $errors[] = 'Full Name is required.';
    } elseif (textLength($values['full_name']) > 100) {
        $errors[] = 'Full Name must not exceed 100 characters.';
    }
    $values['email'] = postValue('email');
    if ($values['email'] === '') {
        $errors[] = 'Email is required.';
    } elseif (textLength($values['email']) > 100) {
        $errors[] = 'Email must not exceed 100 characters.';
    } elseif (!filter_var($values['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Enter a valid email address.';
    }
    $values['department'] = postValue('department');
    if ($values['department'] === '') {
        $errors[] = 'Department is required.';
    } elseif (textLength($values['department']) > 100) {
        $errors[] = 'Department must not exceed 100 characters.';
    }
    $values['shift_number'] = postValue('shift_number');
    if ($values['shift_number'] === '') {
        $errors[] = 'Shift Number is required.';
    } elseif (!in_array($values['shift_number'], ['1', '2', '3', '4'], true)) {
        $errors[] = 'Shift number must be 1, 2, 3, or 4.';
    }

    if (!$errors) {
        $stmt = $pdo->prepare('INSERT INTO employees (employee_number, full_name, email, department, shift_number) VALUES (:employee_number, :full_name, :email, :department, :shift_number)');
        $stmt->execute([
            'employee_number' => $values['employee_number'],
            'full_name' => $values['full_name'],
            'email' => $values['email'],
            'department' => $values['department'],
            'shift_number' => (int)$values['shift_number']
        ]);
        header('Location: index.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Add New Record</title>
<style>
body { font-family: Arial, sans-serif; margin: 20px; }
table { border-collapse: collapse; }
th, td { border: 1px solid #999; padding: 6px 10px; text-align: left; }
.error { color: #b00020; }
</style>
</head>
<body>
<h1>Add New Record</h1>
<?php if ($errors): ?>
    <ul class="error">
    <?php foreach ($errors as $error): ?>
        <li><?= e($error) ?></li>
    <?php endforeach; ?>
    </ul>
<?php endif; ?>

<form method="post">
<p>
    <label for="employee_number">Employee Number</label><br>
    <input type="text" name="employee_number" id="employee_number" maxlength="30" value="<?= e($values['employee_number']) ?>" required>
</p>
<p>
    <label for="full_name">Full Name</label><br>
    <input type="text" name="full_name" id="full_name" maxlength="100" value="<?= e($values['full_name']) ?>" required>
</p>
<p>
    <label for="email">Email</label><br>
    <input type="email" name="email" id="email" maxlength="100" value="<?= e($values['email']) ?>" required>
</p>
<p>
    <label for="department">Department</label><br>
    <input type="text" name="department" id="department" maxlength="100" value="<?= e($values['department']) ?>" required>
</p>
<p>
    <label for="shift_number">Shift Number</label><br>
    <select name="shift_number" id="shift_number" required>
        <option value="">Select shift number</option>
        <?php foreach (['1', '2', '3', '4'] as $option): ?>
            <option value="<?= e($option) ?>"<?= (string)$values['shift_number'] === (string)$option ? ' selected' : '' ?>><?= e($option) ?></option>
        <?php endforeach; ?>
    </select>
</p>
<p><button type="submit">Save Record</button> <a href="index.php">Cancel</a></p>
</form>
</body>
</html>

SLIDE 5 — view.php (View one record / READ)
Subtitle/script: This is view.php. It validates the employee ID from GET using getRecordId(). If the ID is invalid or no record exists, it returns Record not found. Otherwise it prepares a SELECT for one employee, fetches the row, and displays the employee number, full name, email, department, and shift number safely with e().
Code to show:
<?php
require_once 'config.php';

$id = getRecordId($_GET['id'] ?? 0);
if (!$id) {
    exit('Record not found. <a href="index.php">Back</a>');
}

$stmt = $pdo->prepare('SELECT id, employee_number, full_name, email, department, shift_number FROM employees WHERE id = :id');
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();
if (!$record) {
    exit('Record not found. <a href="index.php">Back</a>');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Record Details</title>
<style>
body { font-family: Arial, sans-serif; margin: 20px; }
table { border-collapse: collapse; }
th, td { border: 1px solid #999; padding: 6px 10px; text-align: left; }
.error { color: #b00020; }
</style>
</head>
<body>
<h1>Record Details</h1>
<p><strong>ID:</strong> <?= e($record['id']) ?></p>
<p><strong>Employee Number:</strong> <?= e($record['employee_number']) ?></p>
<p><strong>Full Name:</strong> <?= e($record['full_name']) ?></p>
<p><strong>Email:</strong> <?= e($record['email']) ?></p>
<p><strong>Department:</strong> <?= e($record['department']) ?></p>
<p><strong>Shift Number:</strong> <?= e($record['shift_number']) ?></p>
<p><a href="index.php">Back</a></p>
</body>
</html>
Also show a small 'View Page Output' box with this sample record: EMP-001 / Jordan Garcia / jordan@example.com / Customer Support / Shift 1

SLIDE 6 — edit.php (Update record / UPDATE)
Subtitle/script: This is edit.php. It loads the existing employee record by ID, then repopulates the form. On submit, it validates all fields again. The email must pass FILTER_VALIDATE_EMAIL, and the shift number must stay within 1 to 4. The shift field uses a select dropdown in the form. After successful validation, it runs a prepared UPDATE on employees with WHERE id = :id and redirects to index.php.
Code to show:
<?php
require_once 'config.php';

$errors = [];
$isPost = $_SERVER['REQUEST_METHOD'] === 'POST';
$id = getRecordId($isPost ? ($_POST['id'] ?? 0) : ($_GET['id'] ?? 0));
if (!$id) {
    exit('Record not found. <a href="index.php">Back</a>');
}

$stmt = $pdo->prepare('SELECT id, employee_number, full_name, email, department, shift_number FROM employees WHERE id = :id');
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();
if (!$record) {
    exit('Record not found. <a href="index.php">Back</a>');
}

$values = $record;

if ($isPost) {
    $values['employee_number'] = postValue('employee_number');
    if ($values['employee_number'] === '') {
        $errors[] = 'Employee Number is required.';
    } elseif (textLength($values['employee_number']) > 30) {
        $errors[] = 'Employee Number must not exceed 30 characters.';
    }
    $values['full_name'] = postValue('full_name');
    if ($values['full_name'] === '') {
        $errors[] = 'Full Name is required.';
    } elseif (textLength($values['full_name']) > 100) {
        $errors[] = 'Full Name must not exceed 100 characters.';
    }
    $values['email'] = postValue('email');
    if ($values['email'] === '') {
        $errors[] = 'Email is required.';
    } elseif (textLength($values['email']) > 100) {
        $errors[] = 'Email must not exceed 100 characters.';
    } elseif (!filter_var($values['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Enter a valid email address.';
    }
    $values['department'] = postValue('department');
    if ($values['department'] === '') {
        $errors[] = 'Department is required.';
    } elseif (textLength($values['department']) > 100) {
        $errors[] = 'Department must not exceed 100 characters.';
    }
    $values['shift_number'] = postValue('shift_number');
    if ($values['shift_number'] === '') {
        $errors[] = 'Shift Number is required.';
    } elseif (!in_array($values['shift_number'], ['1', '2', '3', '4'], true)) {
        $errors[] = 'Shift number must be 1, 2, 3, or 4.';
    }

    if (!$errors) {
        $stmt = $pdo->prepare('UPDATE employees SET employee_number = :employee_number, full_name = :full_name, email = :email, department = :department, shift_number = :shift_number WHERE id = :id');
        $stmt->execute([
            'employee_number' => $values['employee_number'],
            'full_name' => $values['full_name'],
            'email' => $values['email'],
            'department' => $values['department'],
            'shift_number' => (int)$values['shift_number'],
            'id' => $id
        ]);
        header('Location: index.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Record</title>
<style>
body { font-family: Arial, sans-serif; margin: 20px; }
table { border-collapse: collapse; }
th, td { border: 1px solid #999; padding: 6px 10px; text-align: left; }
.error { color: #b00020; }
</style>
</head>
<body>
<h1>Edit Record</h1>
<?php if ($errors): ?>
    <ul class="error">
    <?php foreach ($errors as $error): ?>
        <li><?= e($error) ?></li>
    <?php endforeach; ?>
    </ul>
<?php endif; ?>

<form method="post">
<input type="hidden" name="id" value="<?= e($id) ?>">
<p>
    <label for="employee_number">Employee Number</label><br>
    <input type="text" name="employee_number" id="employee_number" maxlength="30" value="<?= e($values['employee_number']) ?>" required>
</p>
<p>
    <label for="full_name">Full Name</label><br>
    <input type="text" name="full_name" id="full_name" maxlength="100" value="<?= e($values['full_name']) ?>" required>
</p>
<p>
    <label for="email">Email</label><br>
    <input type="email" name="email" id="email" maxlength="100" value="<?= e($values['email']) ?>" required>
</p>
<p>
    <label for="department">Department</label><br>
    <input type="text" name="department" id="department" maxlength="100" value="<?= e($values['department']) ?>" required>
</p>
<p>
    <label for="shift_number">Shift Number</label><br>
    <select name="shift_number" id="shift_number" required>
        <option value="">Select shift number</option>
        <?php foreach (['1', '2', '3', '4'] as $option): ?>
            <option value="<?= e($option) ?>"<?= (string)$values['shift_number'] === (string)$option ? ' selected' : '' ?>><?= e($option) ?></option>
        <?php endforeach; ?>
    </select>
</p>
<p><button type="submit">Save Changes</button> <a href="index.php">Cancel</a></p>
</form>
</body>
</html>

SLIDE 7 — delete.php (Delete record / DELETE)
Subtitle/script: This is delete.php. It shows a confirmation page for the selected employee, displaying employee number and full name. The delete only happens after a POST confirm action. It then executes a prepared DELETE FROM employees WHERE id = :id. Cancel keeps the employee record.
Code to show:
<?php
require_once 'config.php';

$isPost = $_SERVER['REQUEST_METHOD'] === 'POST';
$id = getRecordId($isPost ? ($_POST['id'] ?? 0) : ($_GET['id'] ?? 0));
if (!$id) {
    exit('Record not found. <a href="index.php">Back</a>');
}

$stmt = $pdo->prepare('SELECT id, employee_number, full_name, email, department, shift_number FROM employees WHERE id = :id');
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();
if (!$record) {
    exit('Record not found. <a href="index.php">Back</a>');
}

// Delete only after the confirmation form is submitted with POST.
if ($isPost && isset($_POST['confirm'])) {
    $stmt = $pdo->prepare('DELETE FROM employees WHERE id = :id');
    $stmt->execute(['id' => $id]);
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Confirm Delete</title>
<style>
body { font-family: Arial, sans-serif; margin: 20px; }
table { border-collapse: collapse; }
th, td { border: 1px solid #999; padding: 6px 10px; text-align: left; }
.error { color: #b00020; }
</style>
</head>
<body>
<h1>Confirm Deletion</h1>
<p>Are you sure you want to delete this record?</p>
<p><strong>Employee Number:</strong> <?= e($record['employee_number']) ?></p>
<p><strong>Full Name:</strong> <?= e($record['full_name']) ?></p>

<form method="post">
    <input type="hidden" name="id" value="<?= e($id) ?>">
    <button type="submit" name="confirm" value="1">Confirm Delete</button>
    <a href="index.php">Cancel</a>
</form>
</body>
</html>

SLIDE 8 — database.sql (Schema & sample data)
Subtitle/script: This is database.sql for the Employee Information System. The employees table has an AUTO_INCREMENT primary key and columns for employee_number, full_name, email, department, and shift_number. Sample data includes Jordan Garcia, Riley Santos, and Alex Morgan. The SQL also includes DROP TABLE IF EXISTS for clean setup and notes for hosting versus local XAMPP import.
Code to show:
-- Employee Information System
-- Database: employee_db    Main table: employees
--
-- HOSTING (techxp.me): you can only use the database agao2450114, so leave the two lines below
--   commented out and import this file while agao2450114 is selected in phpMyAdmin.
-- LOCAL (XAMPP / fresh MySQL): remove the leading "-- " from the two lines below.
-- CREATE DATABASE IF NOT EXISTS employee_db;
-- USE employee_db;

DROP TABLE IF EXISTS employees;

CREATE TABLE employees (
    id INT AUTO_INCREMENT PRIMARY KEY,
    employee_number VARCHAR(30) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    department VARCHAR(100) NOT NULL,
    shift_number INT NOT NULL
);

INSERT INTO employees (employee_number, full_name, email, department, shift_number) VALUES
('EMP-001', 'Jordan Garcia', 'jordan@example.com', 'Customer Support', 1),
('EMP-002', 'Riley Santos', 'riley@example.com', 'Information Technology', 2),
('EMP-003', 'Alex Morgan', 'alex@example.com', 'Human Resources', 4);

SLIDE 9 — README.md (Setup & documentation)
Subtitle/script: This is README.md. It documents requirements, setup, local URL, hosted URL, and features. The key feature is the case validation: email is checked with filter_var(FILTER_VALIDATE_EMAIL) and shift number must be 1, 2, 3, or 4. It also mentions prepared statements, POST changes, escaped output, and Record not found handling.
Code/text to show:
# Employee Information System

## Requirements
Local PHP server with PDO MySQL support and a MySQL database.

## Database
Database name: employee_db (on the techxp.me hosting, the provided database agao2450114 is used instead)
Main table: employees

## Setup
1. Place the project folder in the web server's document root (htdocs for XAMPP, or the site root on the hosting).
2. Import database.sql in phpMyAdmin. On the hosting, select the agao2450114 database first and keep the two CREATE DATABASE / USE lines commented out. On a fresh local MySQL, remove the leading "-- " from those two lines.
3. Set the database name and credentials in config.php. The hosting settings are active by default; the local XAMPP settings (root, empty password, employee_db) are included as comments.
4. Open the local URL below (or the hosted URL: https://2450114.techxp.me/employee-system/index.php).

## Local URL
http://localhost/employee-system/index.php

## Features
Create, list, view, edit, delete, and case-specific validation. Email is checked with filter_var(FILTER_VALIDATE_EMAIL) and the shift number must be 1, 2, 3, or 4. Records are saved with PDO prepared statements, changes use POST, saved values are escaped before display, and invalid or missing IDs show "Record not found".

SLIDE 10 — CONCLUSION / WORKFLOW
Subtitle/script: To conclude, the Employee Information System demonstrates CRUD for employee records. Create adds employees, Read lists and shows details, Update edits records, and Delete removes them after confirmation. The case-specific rules are valid email format and shift numbers limited to 1 through 4. Thank you, I am ready for questions.
On screen: show CRUD summary cards (CREATE=create.php INSERT, READ=index.php/view.php SELECT, UPDATE=edit.php UPDATE, DELETE=delete.php DELETE) and the case rule: Email must be valid (FILTER_VALIDATE_EMAIL) and shift number must be 1, 2, 3, or 4.

OUTPUT
- Return the complete HTML file content.
- Make sure the code blocks are escaped properly in HTML.
- Keep it self-contained and ready to save as .html and open in Chrome.
````

---

## CASE STUDY 4 — Vehicle Rental Information System

Copy everything inside the code block below and paste it into Claude.

````text
Create a single self-contained HTML file named case-study-4-vehicle-rental-information-system-video.html that plays like a 5-minute presentation video in the browser. No external libraries, no CDN, no frameworks. Everything in one HTML file with inline CSS and JS.

GOAL
- A code-defense presentation video for: Case Study 4 — Vehicle Rental Information System
- Student: Geahid S. Agao, BS Information Technology 3rd Year
- Live website reference: https://2450114.techxp.me/vehicle-rental-system/index.php
- The page should auto-play like a video: slides advance automatically with a timer, subtitles are shown at the bottom, and there is a Play/Pause button, Restart button, and a progress bar.
- Also support manual Next/Prev buttons and arrow keys.

DESIGN (must match)
- 16:9 slide layout, centered on page
- White background, dark text (#1a1a1a), grey borders (#d7dde5), blue links (#2563eb)
- Clean professional look (school code-defense style), not flashy
- Monospace code blocks (Consolas/Courier New) with light grey background
- Large readable subtitle/caption bar at the bottom: dark background (#111827), white text, centered, 20-22px
- A visible timer showing current slide time and total time
- Smooth fade transition between slides

VIDEO BEHAVIOR
- Auto-play on load (or show a big Play button)
- 10 slides total, ~30 seconds each (total ~5 minutes)
- Show the subtitle text for the current slide in the caption bar
- Highlight the slide title and file name clearly
- Progress bar at bottom showing overall progress

SLIDE CONTENT (use this exact content; do not invent code)

SLIDE 1 — INTRODUCTION
Title: Vehicle Rental Information System
Subtitle/script: Good day, everyone. I am Geahid S. Agao, a third-year BS Information Technology student. Today I will present my Vehicle Rental Information System, built with PHP and MySQL. It manages rental records including customer name, vehicle plate, rental start date, and return date. I will explain the actual code and how it performs CRUD operations.
On screen: show system name, 'Presenter: Geahid S. Agao', 'BS Information Technology – 3rd Year', 'PHP + MySQL CRUD System', and live URL https://2450114.techxp.me/vehicle-rental-system/index.php

SLIDE 2 — config.php (Database connection & helpers)
Subtitle/script: This is config.php. It connects the app to MySQL using PDO. The hosting config uses the agao2450114 database, and the local XAMPP vehicle_rental_db settings are commented below. PDO uses ERRMODE_EXCEPTION and FETCH_ASSOC. The helper functions are e() for safe output, getRecordId() for valid positive IDs, postValue() for trimmed POST input, and textLength() for length checks. This case also adds isValidDate(), which checks that a date is a real YYYY-MM-DD value.
Code to show:
<?php
// ---- Hosting (techxp.me) settings. The only database on the hosting account is agao2450114. ----
$host = 'localhost';
$dbName = 'agao2450114';
$username = 'agao2450114';
$password = '********';

// ---- Local XAMPP settings: comment out the four lines above and use these instead ----
// $host = 'localhost';
// $dbName = 'vehicle_rental_db';
// $username = 'root';
// $password = '';

// Set to true only while fixing a connection problem, then set it back to false.
$debug = true;

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbName;charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );
} catch (PDOException $e) {
    if ($debug) {
        exit('Connection failed: ' . $e->getMessage());
    }
    exit('Database connection failed. Check config.php.');
}

// Escape database text before printing it in HTML.
function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

// Return a positive integer ID, or 0 when the value is missing or invalid.
function getRecordId($value) {
    $id = filter_var($value, FILTER_VALIDATE_INT);
    return ($id !== false && $id > 0) ? $id : 0;
}

// Read one trimmed text value from POST (an empty string if missing).
function postValue($name) {
    $value = $_POST[$name] ?? '';
    return is_string($value) ? trim($value) : '';
}

// Character count that also works for non-English text.
function textLength($value) {
    return function_exists('mb_strlen') ? mb_strlen($value, 'UTF-8') : strlen($value);
}

function isValidDate($value) {
    $date = DateTime::createFromFormat('Y-m-d', $value);
    return $date !== false && $date->format('Y-m-d') === $value;
}

SLIDE 3 — index.php (List records / READ)
Subtitle/script: This is index.php, the rental list page. It loads config.php and selects all rentals ordered by id DESC so the newest rental appears first. fetchAll() gets the rows and foreach displays them in the table. The columns are Customer Name, Vehicle Plate, Rental Start, Return Date, and Actions. Each row has View, Edit, and Delete links. Values are escaped with e() before output.
Code to show:
<?php
require_once 'config.php';

$records = $pdo->query('SELECT id, customer_name, vehicle_plate, rental_start, return_date FROM rentals ORDER BY id DESC')->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Vehicle Rental Information System</title>
<style>
body { font-family: Arial, sans-serif; margin: 20px; }
table { border-collapse: collapse; }
th, td { border: 1px solid #999; padding: 6px 10px; text-align: left; }
.error { color: #b00020; }
</style>
</head>
<body>
<h1>Vehicle Rental Information System</h1>
<p><a href="create.php">Add New</a></p>

<?php if (!$records): ?>
    <p>No records found.</p>
<?php else: ?>
    <table>
        <thead>
            <tr><th>ID</th><th>Customer Name</th><th>Vehicle Plate</th><th>Rental Start</th><th>Return Date</th><th>Actions</th></tr>
        </thead>
        <tbody>
        <?php foreach ($records as $record): ?>
            <tr>
                <td><?= e($record['id']) ?></td>
                <td><?= e($record['customer_name']) ?></td>
                <td><?= e($record['vehicle_plate']) ?></td>
                <td><?= e($record['rental_start']) ?></td>
                <td><?= e($record['return_date']) ?></td>
                <td>
                    <a href="view.php?id=<?= e($record['id']) ?>">View</a> |
                    <a href="edit.php?id=<?= e($record['id']) ?>">Edit</a> |
                    <a href="delete.php?id=<?= e($record['id']) ?>">Delete</a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>
</body>
</html>

SLIDE 4 — create.php (Add record / CREATE)
Subtitle/script: This is create.php. It adds a new vehicle rental record. On POST, it validates customer name, vehicle plate, rental start, and return date. The case-specific rule is date validation: both dates must be real YYYY-MM-DD dates using isValidDate(), and the return date must be later than the rental start date. If valid, it inserts the rental into the rentals table with a prepared statement and redirects to index.php.
Code to show:
<?php
require_once 'config.php';

$errors = [];
$values = ['customer_name' => '', 'vehicle_plate' => '', 'rental_start' => '', 'return_date' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $values['customer_name'] = postValue('customer_name');
    if ($values['customer_name'] === '') {
        $errors[] = 'Customer Name is required.';
    } elseif (textLength($values['customer_name']) > 100) {
        $errors[] = 'Customer Name must not exceed 100 characters.';
    }
    $values['vehicle_plate'] = postValue('vehicle_plate');
    if ($values['vehicle_plate'] === '') {
        $errors[] = 'Vehicle Plate is required.';
    } elseif (textLength($values['vehicle_plate']) > 20) {
        $errors[] = 'Vehicle Plate must not exceed 20 characters.';
    }
    $values['rental_start'] = postValue('rental_start');
    if ($values['rental_start'] === '') {
        $errors[] = 'Rental Start is required.';
    } elseif (!isValidDate($values['rental_start'])) {
        $errors[] = 'Rental Start must be a valid date in YYYY-MM-DD format.';
    }
    $values['return_date'] = postValue('return_date');
    if ($values['return_date'] === '') {
        $errors[] = 'Return Date is required.';
    } elseif (!isValidDate($values['return_date'])) {
        $errors[] = 'Return Date must be a valid date in YYYY-MM-DD format.';
    }
    if (isValidDate($values['rental_start']) && isValidDate($values['return_date']) && $values['return_date'] <= $values['rental_start']) {
        $errors[] = 'Return date must be later than the rental start date.';
    }

    if (!$errors) {
        $stmt = $pdo->prepare('INSERT INTO rentals (customer_name, vehicle_plate, rental_start, return_date) VALUES (:customer_name, :vehicle_plate, :rental_start, :return_date)');
        $stmt->execute([
            'customer_name' => $values['customer_name'],
            'vehicle_plate' => $values['vehicle_plate'],
            'rental_start' => $values['rental_start'],
            'return_date' => $values['return_date']
        ]);
        header('Location: index.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Add New Record</title>
<style>
body { font-family: Arial, sans-serif; margin: 20px; }
table { border-collapse: collapse; }
th, td { border: 1px solid #999; padding: 6px 10px; text-align: left; }
.error { color: #b00020; }
</style>
</head>
<body>
<h1>Add New Record</h1>
<?php if ($errors): ?>
    <ul class="error">
    <?php foreach ($errors as $error): ?>
        <li><?= e($error) ?></li>
    <?php endforeach; ?>
    </ul>
<?php endif; ?>

<form method="post">
<p>
    <label for="customer_name">Customer Name</label><br>
    <input type="text" name="customer_name" id="customer_name" maxlength="100" value="<?= e($values['customer_name']) ?>" required>
</p>
<p>
    <label for="vehicle_plate">Vehicle Plate</label><br>
    <input type="text" name="vehicle_plate" id="vehicle_plate" maxlength="20" value="<?= e($values['vehicle_plate']) ?>" required>
</p>
<p>
    <label for="rental_start">Rental Start</label><br>
    <input type="date" name="rental_start" id="rental_start" value="<?= e($values['rental_start']) ?>" required>
</p>
<p>
    <label for="return_date">Return Date</label><br>
    <input type="date" name="return_date" id="return_date" value="<?= e($values['return_date']) ?>" required>
</p>
<p><button type="submit">Save Record</button> <a href="index.php">Cancel</a></p>
</form>
</body>
</html>

SLIDE 5 — view.php (View one record / READ)
Subtitle/script: This is view.php. It takes the rental ID from GET and validates it with getRecordId(). If the ID is invalid or the record is missing, it shows Record not found. Otherwise it prepares a SELECT for one rental, fetches it, and displays customer name, vehicle plate, rental start, and return date. All values are escaped with e().
Code to show:
<?php
require_once 'config.php';

$id = getRecordId($_GET['id'] ?? 0);
if (!$id) {
    exit('Record not found. <a href="index.php">Back</a>');
}

$stmt = $pdo->prepare('SELECT id, customer_name, vehicle_plate, rental_start, return_date FROM rentals WHERE id = :id');
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();
if (!$record) {
    exit('Record not found. <a href="index.php">Back</a>');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Record Details</title>
<style>
body { font-family: Arial, sans-serif; margin: 20px; }
table { border-collapse: collapse; }
th, td { border: 1px solid #999; padding: 6px 10px; text-align: left; }
.error { color: #b00020; }
</style>
</head>
<body>
<h1>Record Details</h1>
<p><strong>ID:</strong> <?= e($record['id']) ?></p>
<p><strong>Customer Name:</strong> <?= e($record['customer_name']) ?></p>
<p><strong>Vehicle Plate:</strong> <?= e($record['vehicle_plate']) ?></p>
<p><strong>Rental Start:</strong> <?= e($record['rental_start']) ?></p>
<p><strong>Return Date:</strong> <?= e($record['return_date']) ?></p>
<p><a href="index.php">Back</a></p>
</body>
</html>
Also show a small 'View Page Output' box with this sample record: Avery Tan / ABC-1234 / 2026-11-10 / 2026-11-12

SLIDE 6 — edit.php (Update record / UPDATE)
Subtitle/script: This is edit.php. It loads the existing rental record first, then allows updates. On POST, it validates the same fields as create.php. It checks that rental_start and return_date are real dates and that return_date is later than rental_start. If the data is valid, it runs a prepared UPDATE on rentals with WHERE id = :id so only the selected rental is changed, then redirects to index.php.
Code to show:
<?php
require_once 'config.php';

$errors = [];
$isPost = $_SERVER['REQUEST_METHOD'] === 'POST';
$id = getRecordId($isPost ? ($_POST['id'] ?? 0) : ($_GET['id'] ?? 0));
if (!$id) {
    exit('Record not found. <a href="index.php">Back</a>');
}

$stmt = $pdo->prepare('SELECT id, customer_name, vehicle_plate, rental_start, return_date FROM rentals WHERE id = :id');
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();
if (!$record) {
    exit('Record not found. <a href="index.php">Back</a>');
}

$values = $record;

if ($isPost) {
    $values['customer_name'] = postValue('customer_name');
    if ($values['customer_name'] === '') {
        $errors[] = 'Customer Name is required.';
    } elseif (textLength($values['customer_name']) > 100) {
        $errors[] = 'Customer Name must not exceed 100 characters.';
    }
    $values['vehicle_plate'] = postValue('vehicle_plate');
    if ($values['vehicle_plate'] === '') {
        $errors[] = 'Vehicle Plate is required.';
    } elseif (textLength($values['vehicle_plate']) > 20) {
        $errors[] = 'Vehicle Plate must not exceed 20 characters.';
    }
    $values['rental_start'] = postValue('rental_start');
    if ($values['rental_start'] === '') {
        $errors[] = 'Rental Start is required.';
    } elseif (!isValidDate($values['rental_start'])) {
        $errors[] = 'Rental Start must be a valid date in YYYY-MM-DD format.';
    }
    $values['return_date'] = postValue('return_date');
    if ($values['return_date'] === '') {
        $errors[] = 'Return Date is required.';
    } elseif (!isValidDate($values['return_date'])) {
        $errors[] = 'Return Date must be a valid date in YYYY-MM-DD format.';
    }
    if (isValidDate($values['rental_start']) && isValidDate($values['return_date']) && $values['return_date'] <= $values['rental_start']) {
        $errors[] = 'Return date must be later than the rental start date.';
    }

    if (!$errors) {
        $stmt = $pdo->prepare('UPDATE rentals SET customer_name = :customer_name, vehicle_plate = :vehicle_plate, rental_start = :rental_start, return_date = :return_date WHERE id = :id');
        $stmt->execute([
            'customer_name' => $values['customer_name'],
            'vehicle_plate' => $values['vehicle_plate'],
            'rental_start' => $values['rental_start'],
            'return_date' => $values['return_date'],
            'id' => $id
        ]);
        header('Location: index.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Record</title>
<style>
body { font-family: Arial, sans-serif; margin: 20px; }
table { border-collapse: collapse; }
th, td { border: 1px solid #999; padding: 6px 10px; text-align: left; }
.error { color: #b00020; }
</style>
</head>
<body>
<h1>Edit Record</h1>
<?php if ($errors): ?>
    <ul class="error">
    <?php foreach ($errors as $error): ?>
        <li><?= e($error) ?></li>
    <?php endforeach; ?>
    </ul>
<?php endif; ?>

<form method="post">
<input type="hidden" name="id" value="<?= e($id) ?>">
<p>
    <label for="customer_name">Customer Name</label><br>
    <input type="text" name="customer_name" id="customer_name" maxlength="100" value="<?= e($values['customer_name']) ?>" required>
</p>
<p>
    <label for="vehicle_plate">Vehicle Plate</label><br>
    <input type="text" name="vehicle_plate" id="vehicle_plate" maxlength="20" value="<?= e($values['vehicle_plate']) ?>" required>
</p>
<p>
    <label for="rental_start">Rental Start</label><br>
    <input type="date" name="rental_start" id="rental_start" value="<?= e($values['rental_start']) ?>" required>
</p>
<p>
    <label for="return_date">Return Date</label><br>
    <input type="date" name="return_date" id="return_date" value="<?= e($values['return_date']) ?>" required>
</p>
<p><button type="submit">Save Changes</button> <a href="index.php">Cancel</a></p>
</form>
</body>
</html>

SLIDE 7 — delete.php (Delete record / DELETE)
Subtitle/script: This is delete.php. It loads the selected rental and shows a confirmation page with the customer name, vehicle plate, rental start, and return date. Deletion happens only after a POST confirm action. Then it runs a prepared DELETE FROM rentals WHERE id = :id. Cancel leaves the rental record in the database.
Code to show:
<?php
require_once 'config.php';

$isPost = $_SERVER['REQUEST_METHOD'] === 'POST';
$id = getRecordId($isPost ? ($_POST['id'] ?? 0) : ($_GET['id'] ?? 0));
if (!$id) {
    exit('Record not found. <a href="index.php">Back</a>');
}

$stmt = $pdo->prepare('SELECT id, customer_name, vehicle_plate, rental_start, return_date FROM rentals WHERE id = :id');
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();
if (!$record) {
    exit('Record not found. <a href="index.php">Back</a>');
}

// Delete only after the confirmation form is submitted with POST.
if ($isPost && isset($_POST['confirm'])) {
    $stmt = $pdo->prepare('DELETE FROM rentals WHERE id = :id');
    $stmt->execute(['id' => $id]);
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Confirm Delete</title>
<style>
body { font-family: Arial, sans-serif; margin: 20px; }
table { border-collapse: collapse; }
th, td { border: 1px solid #999; padding: 6px 10px; text-align: left; }
.error { color: #b00020; }
</style>
</head>
<body>
<h1>Confirm Deletion</h1>
<p>Are you sure you want to delete this record?</p>
<p><strong>Customer Name:</strong> <?= e($record['customer_name']) ?></p>
<p><strong>Vehicle Plate:</strong> <?= e($record['vehicle_plate']) ?></p>
<p><strong>Rental Start:</strong> <?= e($record['rental_start']) ?></p>
<p><strong>Return Date:</strong> <?= e($record['return_date']) ?></p>

<form method="post">
    <input type="hidden" name="id" value="<?= e($id) ?>">
    <button type="submit" name="confirm" value="1">Confirm Delete</button>
    <a href="index.php">Cancel</a>
</form>
</body>
</html>

SLIDE 8 — database.sql (Schema & sample data)
Subtitle/script: This is database.sql for the Vehicle Rental Information System. The rentals table has an AUTO_INCREMENT primary key and four fields: customer_name, vehicle_plate, rental_start, and return_date. The date columns use the DATE type. Sample records include Avery Tan, Sam Reyes, and Jamie Cruz. DROP TABLE IF EXISTS makes the script safe to re-import.
Code to show:
-- Vehicle Rental Information System
-- Database: vehicle_rental_db    Main table: rentals
--
-- HOSTING (techxp.me): you can only use the database agao2450114, so leave the two lines below
--   commented out and import this file while agao2450114 is selected in phpMyAdmin.
-- LOCAL (XAMPP / fresh MySQL): remove the leading "-- " from the two lines below.
-- CREATE DATABASE IF NOT EXISTS vehicle_rental_db;
-- USE vehicle_rental_db;

DROP TABLE IF EXISTS rentals;

CREATE TABLE rentals (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_name VARCHAR(100) NOT NULL,
    vehicle_plate VARCHAR(20) NOT NULL,
    rental_start DATE NOT NULL,
    return_date DATE NOT NULL
);

INSERT INTO rentals (customer_name, vehicle_plate, rental_start, return_date) VALUES
('Avery Tan', 'ABC-1234', '2026-11-10', '2026-11-12'),
('Sam Reyes', 'XYZ-5678', '2026-11-15', '2026-11-18'),
('Jamie Cruz', 'GHI-9012', '2026-12-01', '2026-12-05');

SLIDE 9 — README.md (Setup & documentation)
Subtitle/script: This is README.md. It explains the local XAMPP setup, phpMyAdmin import, config.php credentials, and the local and hosted URLs. The hosted URL is 2450114.techxp.me/vehicle-rental-system. The feature note highlights the case rule: both dates must be real YYYY-MM-DD dates and the return date must be later than the rental start.
Code/text to show:
# Vehicle Rental Information System

## Requirements
Local PHP server with PDO MySQL support and a MySQL database.

## Database
Database name: vehicle_rental_db (on the techxp.me hosting, the provided database agao2450114 is used instead)
Main table: rentals

## Setup
1. Place the project folder in the web server's document root (htdocs for XAMPP, or the site root on the hosting).
2. Import database.sql in phpMyAdmin. On the hosting, select the agao2450114 database first and keep the two CREATE DATABASE / USE lines commented out. On a fresh local MySQL, remove the leading "-- " from those two lines.
3. Set the database name and credentials in config.php. The hosting settings are active by default; the local XAMPP settings (root, empty password, vehicle_rental_db) are included as comments.
4. Open the local URL below (or the hosted URL: https://2450114.techxp.me/vehicle-rental-system/index.php).

## Local URL
http://localhost/vehicle-rental-system/index.php

## Features
Create, list, view, edit, delete, and case-specific validation. Both dates must be real YYYY-MM-DD dates and the return date must be later than the rental start. Records are saved with PDO prepared statements, changes use POST, saved values are escaped before display, and invalid or missing IDs show "Record not found".

SLIDE 10 — CONCLUSION / WORKFLOW
Subtitle/script: To conclude, the Vehicle Rental Information System demonstrates CRUD for rental records. Create adds a rental, Read lists and shows details, Update changes a rental, and Delete removes it after confirmation. It uses PDO prepared statements, safe output with e(), ID checks with getRecordId(), and case-specific date validation with isValidDate(). Thank you, I am ready for questions.
On screen: show CRUD summary cards (CREATE=create.php INSERT, READ=index.php/view.php SELECT, UPDATE=edit.php UPDATE, DELETE=delete.php DELETE) and the case rule: Both dates must be real YYYY-MM-DD dates and return date must be later than rental start.

OUTPUT
- Return the complete HTML file content.
- Make sure the code blocks are escaped properly in HTML.
- Keep it self-contained and ready to save as .html and open in Chrome.
````

---

## CASE STUDY 5 — Service Information System

Copy everything inside the code block below and paste it into Claude.

````text
Create a single self-contained HTML file named case-study-5-service-information-system-video.html that plays like a 5-minute presentation video in the browser. No external libraries, no CDN, no frameworks. Everything in one HTML file with inline CSS and JS.

GOAL
- A code-defense presentation video for: Case Study 5 — Service Information System
- Student: Geahid S. Agao, BS Information Technology 3rd Year
- Live website reference: https://2450114.techxp.me/service-system/index.php
- The page should auto-play like a video: slides advance automatically with a timer, subtitles are shown at the bottom, and there is a Play/Pause button, Restart button, and a progress bar.
- Also support manual Next/Prev buttons and arrow keys.

DESIGN (must match)
- 16:9 slide layout, centered on page
- White background, dark text (#1a1a1a), grey borders (#d7dde5), blue links (#2563eb)
- Clean professional look (school code-defense style), not flashy
- Monospace code blocks (Consolas/Courier New) with light grey background
- Large readable subtitle/caption bar at the bottom: dark background (#111827), white text, centered, 20-22px
- A visible timer showing current slide time and total time
- Smooth fade transition between slides

VIDEO BEHAVIOR
- Auto-play on load (or show a big Play button)
- 10 slides total, ~30 seconds each (total ~5 minutes)
- Show the subtitle text for the current slide in the caption bar
- Highlight the slide title and file name clearly
- Progress bar at bottom showing overall progress

SLIDE CONTENT (use this exact content; do not invent code)

SLIDE 1 — INTRODUCTION
Title: Service Information System
Subtitle/script: Good day, everyone. I am Geahid S. Agao, a third-year BS Information Technology student. Today I will present my Service Information System, a PHP and MySQL project for managing service records. Each record stores a service name, category, fee, and available slots. I will explain how the code handles CRUD and validation.
On screen: show system name, 'Presenter: Geahid S. Agao', 'BS Information Technology – 3rd Year', 'PHP + MySQL CRUD System', and live URL https://2450114.techxp.me/service-system/index.php

SLIDE 2 — config.php (Database connection & helpers)
Subtitle/script: This is config.php. It connects to MySQL with PDO. The hosting database is agao2450114, and the local XAMPP service_db settings are commented for local setup. PDO is configured with ERRMODE_EXCEPTION and FETCH_ASSOC. The helpers are e() for escaping output, getRecordId() for validating positive IDs, postValue() for trimming POST input, and textLength() for checking character length.
Code to show:
<?php
// ---- Hosting (techxp.me) settings. The only database on the hosting account is agao2450114. ----
$host = 'localhost';
$dbName = 'agao2450114';
$username = 'agao2450114';
$password = '********';

// ---- Local XAMPP settings: comment out the four lines above and use these instead ----
// $host = 'localhost';
// $dbName = 'service_db';
// $username = 'root';
// $password = '';

// Set to true only while fixing a connection problem, then set it back to false.
$debug = true;

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbName;charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );
} catch (PDOException $e) {
    if ($debug) {
        exit('Connection failed: ' . $e->getMessage());
    }
    exit('Database connection failed. Check config.php.');
}

// Escape database text before printing it in HTML.
function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

// Return a positive integer ID, or 0 when the value is missing or invalid.
function getRecordId($value) {
    $id = filter_var($value, FILTER_VALIDATE_INT);
    return ($id !== false && $id > 0) ? $id : 0;
}

// Read one trimmed text value from POST (an empty string if missing).
function postValue($name) {
    $value = $_POST[$name] ?? '';
    return is_string($value) ? trim($value) : '';
}

// Character count that also works for non-English text.
function textLength($value) {
    return function_exists('mb_strlen') ? mb_strlen($value, 'UTF-8') : strlen($value);
}

SLIDE 3 — index.php (List records / READ)
Subtitle/script: This is index.php. It loads config.php and selects all services ordered by id DESC. fetchAll() returns the service records. The foreach loop displays Service Name, Category, Fee, and Available Slots in a table with View, Edit, and Delete actions. The fee is displayed using number_format to always show two decimal places, and all output uses e().
Code to show:
<?php
require_once 'config.php';

$records = $pdo->query('SELECT id, service_name, category, fee, available_slots FROM services ORDER BY id DESC')->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Service Information System</title>
<style>
body { font-family: Arial, sans-serif; margin: 20px; }
table { border-collapse: collapse; }
th, td { border: 1px solid #999; padding: 6px 10px; text-align: left; }
.error { color: #b00020; }
</style>
</head>
<body>
<h1>Service Information System</h1>
<p><a href="create.php">Add New</a></p>

<?php if (!$records): ?>
    <p>No records found.</p>
<?php else: ?>
    <table>
        <thead>
            <tr><th>ID</th><th>Service Name</th><th>Category</th><th>Fee</th><th>Available Slots</th><th>Actions</th></tr>
        </thead>
        <tbody>
        <?php foreach ($records as $record): ?>
            <tr>
                <td><?= e($record['id']) ?></td>
                <td><?= e($record['service_name']) ?></td>
                <td><?= e($record['category']) ?></td>
                <td><?= e(number_format((float)$record['fee'], 2)) ?></td>
                <td><?= e($record['available_slots']) ?></td>
                <td>
                    <a href="view.php?id=<?= e($record['id']) ?>">View</a> |
                    <a href="edit.php?id=<?= e($record['id']) ?>">Edit</a> |
                    <a href="delete.php?id=<?= e($record['id']) ?>">Delete</a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>
</body>
</html>

SLIDE 4 — create.php (Add record / CREATE)
Subtitle/script: This is create.php. It adds a new service record. On POST, it validates service name, category, fee, and available slots. The case-specific rules are: fee must be a number from 0 up to 99999999.99 with at most two decimal places, checked with preg_match; available slots must be a whole number 0 or more. If valid, it inserts into the services table with a prepared statement and redirects to index.php.
Code to show:
<?php
require_once 'config.php';

$errors = [];
$values = ['service_name' => '', 'category' => '', 'fee' => '', 'available_slots' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $values['service_name'] = postValue('service_name');
    if ($values['service_name'] === '') {
        $errors[] = 'Service Name is required.';
    } elseif (textLength($values['service_name']) > 100) {
        $errors[] = 'Service Name must not exceed 100 characters.';
    }
    $values['category'] = postValue('category');
    if ($values['category'] === '') {
        $errors[] = 'Category is required.';
    } elseif (textLength($values['category']) > 50) {
        $errors[] = 'Category must not exceed 50 characters.';
    }
    $values['fee'] = postValue('fee');
    if ($values['fee'] === '') {
        $errors[] = 'Fee is required.';
    } elseif (!preg_match('/^[0-9]{1,8}(\.[0-9]{1,2})?$/', $values['fee'])) {
        $errors[] = 'Fee must be a number from 0 to 99999999.99 with at most two decimal places.';
    }
    $values['available_slots'] = postValue('available_slots');
    if ($values['available_slots'] === '') {
        $errors[] = 'Available Slots is required.';
    } elseif (!preg_match('/^[0-9]+$/', $values['available_slots'])) {
        $errors[] = 'Available slots must be a whole number that is 0 or more.';
    } elseif (strlen(ltrim($values['available_slots'], '0')) > 10 || (int)$values['available_slots'] > 2147483647) {
        $errors[] = 'Available Slots is too large.';
    }

    if (!$errors) {
        $stmt = $pdo->prepare('INSERT INTO services (service_name, category, fee, available_slots) VALUES (:service_name, :category, :fee, :available_slots)');
        $stmt->execute([
            'service_name' => $values['service_name'],
            'category' => $values['category'],
            'fee' => $values['fee'],
            'available_slots' => (int)$values['available_slots']
        ]);
        header('Location: index.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Add New Record</title>
<style>
body { font-family: Arial, sans-serif; margin: 20px; }
table { border-collapse: collapse; }
th, td { border: 1px solid #999; padding: 6px 10px; text-align: left; }
.error { color: #b00020; }
</style>
</head>
<body>
<h1>Add New Record</h1>
<?php if ($errors): ?>
    <ul class="error">
    <?php foreach ($errors as $error): ?>
        <li><?= e($error) ?></li>
    <?php endforeach; ?>
    </ul>
<?php endif; ?>

<form method="post">
<p>
    <label for="service_name">Service Name</label><br>
    <input type="text" name="service_name" id="service_name" maxlength="100" value="<?= e($values['service_name']) ?>" required>
</p>
<p>
    <label for="category">Category</label><br>
    <input type="text" name="category" id="category" maxlength="50" value="<?= e($values['category']) ?>" required>
</p>
<p>
    <label for="fee">Fee</label><br>
    <input type="number" name="fee" id="fee" min="0" step="0.01" value="<?= e($values['fee']) ?>" required>
</p>
<p>
    <label for="available_slots">Available Slots</label><br>
    <input type="number" name="available_slots" id="available_slots" min="0" step="1" value="<?= e($values['available_slots']) ?>" required>
</p>
<p><button type="submit">Save Record</button> <a href="index.php">Cancel</a></p>
</form>
</body>
</html>

SLIDE 5 — view.php (View one record / READ)
Subtitle/script: This is view.php. It validates the service ID from GET. If the ID is invalid or the record is missing, it shows Record not found. Otherwise it fetches one service record with a prepared SELECT and displays service name, category, fee, and available slots. The fee is formatted to two decimals and output is escaped with e().
Code to show:
<?php
require_once 'config.php';

$id = getRecordId($_GET['id'] ?? 0);
if (!$id) {
    exit('Record not found. <a href="index.php">Back</a>');
}

$stmt = $pdo->prepare('SELECT id, service_name, category, fee, available_slots FROM services WHERE id = :id');
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();
if (!$record) {
    exit('Record not found. <a href="index.php">Back</a>');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Record Details</title>
<style>
body { font-family: Arial, sans-serif; margin: 20px; }
table { border-collapse: collapse; }
th, td { border: 1px solid #999; padding: 6px 10px; text-align: left; }
.error { color: #b00020; }
</style>
</head>
<body>
<h1>Record Details</h1>
<p><strong>ID:</strong> <?= e($record['id']) ?></p>
<p><strong>Service Name:</strong> <?= e($record['service_name']) ?></p>
<p><strong>Category:</strong> <?= e($record['category']) ?></p>
<p><strong>Fee:</strong> <?= e(number_format((float)$record['fee'], 2)) ?></p>
<p><strong>Available Slots:</strong> <?= e($record['available_slots']) ?></p>
<p><a href="index.php">Back</a></p>
</body>
</html>
Also show a small 'View Page Output' box with this sample record: Basic Haircut / Hair Care / 150.50 / 20 slots

SLIDE 6 — edit.php (Update record / UPDATE)
Subtitle/script: This is edit.php. It loads the selected service record and fills the form with existing values. On submit, it validates the same rules as create.php. The fee must match the decimal format and available slots must be a whole number. If valid, it runs a prepared UPDATE on services with WHERE id = :id so only the selected service is changed, then redirects to index.php.
Code to show:
<?php
require_once 'config.php';

$errors = [];
$isPost = $_SERVER['REQUEST_METHOD'] === 'POST';
$id = getRecordId($isPost ? ($_POST['id'] ?? 0) : ($_GET['id'] ?? 0));
if (!$id) {
    exit('Record not found. <a href="index.php">Back</a>');
}

$stmt = $pdo->prepare('SELECT id, service_name, category, fee, available_slots FROM services WHERE id = :id');
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();
if (!$record) {
    exit('Record not found. <a href="index.php">Back</a>');
}

$values = $record;

if ($isPost) {
    $values['service_name'] = postValue('service_name');
    if ($values['service_name'] === '') {
        $errors[] = 'Service Name is required.';
    } elseif (textLength($values['service_name']) > 100) {
        $errors[] = 'Service Name must not exceed 100 characters.';
    }
    $values['category'] = postValue('category');
    if ($values['category'] === '') {
        $errors[] = 'Category is required.';
    } elseif (textLength($values['category']) > 50) {
        $errors[] = 'Category must not exceed 50 characters.';
    }
    $values['fee'] = postValue('fee');
    if ($values['fee'] === '') {
        $errors[] = 'Fee is required.';
    } elseif (!preg_match('/^[0-9]{1,8}(\.[0-9]{1,2})?$/', $values['fee'])) {
        $errors[] = 'Fee must be a number from 0 to 99999999.99 with at most two decimal places.';
    }
    $values['available_slots'] = postValue('available_slots');
    if ($values['available_slots'] === '') {
        $errors[] = 'Available Slots is required.';
    } elseif (!preg_match('/^[0-9]+$/', $values['available_slots'])) {
        $errors[] = 'Available slots must be a whole number that is 0 or more.';
    } elseif (strlen(ltrim($values['available_slots'], '0')) > 10 || (int)$values['available_slots'] > 2147483647) {
        $errors[] = 'Available Slots is too large.';
    }

    if (!$errors) {
        $stmt = $pdo->prepare('UPDATE services SET service_name = :service_name, category = :category, fee = :fee, available_slots = :available_slots WHERE id = :id');
        $stmt->execute([
            'service_name' => $values['service_name'],
            'category' => $values['category'],
            'fee' => $values['fee'],
            'available_slots' => (int)$values['available_slots'],
            'id' => $id
        ]);
        header('Location: index.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Record</title>
<style>
body { font-family: Arial, sans-serif; margin: 20px; }
table { border-collapse: collapse; }
th, td { border: 1px solid #999; padding: 6px 10px; text-align: left; }
.error { color: #b00020; }
</style>
</head>
<body>
<h1>Edit Record</h1>
<?php if ($errors): ?>
    <ul class="error">
    <?php foreach ($errors as $error): ?>
        <li><?= e($error) ?></li>
    <?php endforeach; ?>
    </ul>
<?php endif; ?>

<form method="post">
<input type="hidden" name="id" value="<?= e($id) ?>">
<p>
    <label for="service_name">Service Name</label><br>
    <input type="text" name="service_name" id="service_name" maxlength="100" value="<?= e($values['service_name']) ?>" required>
</p>
<p>
    <label for="category">Category</label><br>
    <input type="text" name="category" id="category" maxlength="50" value="<?= e($values['category']) ?>" required>
</p>
<p>
    <label for="fee">Fee</label><br>
    <input type="number" name="fee" id="fee" min="0" step="0.01" value="<?= e($values['fee']) ?>" required>
</p>
<p>
    <label for="available_slots">Available Slots</label><br>
    <input type="number" name="available_slots" id="available_slots" min="0" step="1" value="<?= e($values['available_slots']) ?>" required>
</p>
<p><button type="submit">Save Changes</button> <a href="index.php">Cancel</a></p>
</form>
</body>
</html>

SLIDE 7 — delete.php (Delete record / DELETE)
Subtitle/script: This is delete.php. It loads the selected service and shows a confirmation page with the service name and category. The delete only happens on POST with confirm. It then executes a prepared DELETE FROM services WHERE id = :id. Cancel leaves the service record unchanged.
Code to show:
<?php
require_once 'config.php';

$isPost = $_SERVER['REQUEST_METHOD'] === 'POST';
$id = getRecordId($isPost ? ($_POST['id'] ?? 0) : ($_GET['id'] ?? 0));
if (!$id) {
    exit('Record not found. <a href="index.php">Back</a>');
}

$stmt = $pdo->prepare('SELECT id, service_name, category, fee, available_slots FROM services WHERE id = :id');
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();
if (!$record) {
    exit('Record not found. <a href="index.php">Back</a>');
}

// Delete only after the confirmation form is submitted with POST.
if ($isPost && isset($_POST['confirm'])) {
    $stmt = $pdo->prepare('DELETE FROM services WHERE id = :id');
    $stmt->execute(['id' => $id]);
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Confirm Delete</title>
<style>
body { font-family: Arial, sans-serif; margin: 20px; }
table { border-collapse: collapse; }
th, td { border: 1px solid #999; padding: 6px 10px; text-align: left; }
.error { color: #b00020; }
</style>
</head>
<body>
<h1>Confirm Deletion</h1>
<p>Are you sure you want to delete this record?</p>
<p><strong>Service Name:</strong> <?= e($record['service_name']) ?></p>
<p><strong>Category:</strong> <?= e($record['category']) ?></p>

<form method="post">
    <input type="hidden" name="id" value="<?= e($id) ?>">
    <button type="submit" name="confirm" value="1">Confirm Delete</button>
    <a href="index.php">Cancel</a>
</form>
</body>
</html>

SLIDE 8 — database.sql (Schema & sample data)
Subtitle/script: This is database.sql for the Service Information System. The services table has an AUTO_INCREMENT primary key id, service_name, category, fee as DECIMAL(10,2), and available_slots as INT. Sample data includes Basic Haircut, Manicure, and Hair Coloring. DROP TABLE IF EXISTS supports clean re-import, and the CREATE DATABASE lines are commented for hosting use.
Code to show:
-- Service Information System
-- Database: service_db    Main table: services
--
-- HOSTING (techxp.me): you can only use the database agao2450114, so leave the two lines below
--   commented out and import this file while agao2450114 is selected in phpMyAdmin.
-- LOCAL (XAMPP / fresh MySQL): remove the leading "-- " from the two lines below.
-- CREATE DATABASE IF NOT EXISTS service_db;
-- USE service_db;

DROP TABLE IF EXISTS services;

CREATE TABLE services (
    id INT AUTO_INCREMENT PRIMARY KEY,
    service_name VARCHAR(100) NOT NULL,
    category VARCHAR(50) NOT NULL,
    fee DECIMAL(10,2) NOT NULL,
    available_slots INT NOT NULL
);

INSERT INTO services (service_name, category, fee, available_slots) VALUES
('Basic Haircut', 'Hair Care', 150.50, 20),
('Manicure', 'Nail Care', 200.00, 12),
('Hair Coloring', 'Hair Care', 1200.00, 6);

SLIDE 9 — README.md (Setup & documentation)
Subtitle/script: This is README.md. It gives setup steps, local and hosted URLs, and the feature summary. The case-specific feature is that fee must be 0 or more with at most two decimal places and is shown with two decimals, while available slots must be a whole number 0 or more. It also lists the standard safety features: prepared statements, POST changes, escaped output, and Record not found.
Code/text to show:
# Service Information System

## Requirements
Local PHP server with PDO MySQL support and a MySQL database.

## Database
Database name: service_db (on the techxp.me hosting, the provided database agao2450114 is used instead)
Main table: services

## Setup
1. Place the project folder in the web server's document root (htdocs for XAMPP, or the site root on the hosting).
2. Import database.sql in phpMyAdmin. On the hosting, select the agao2450114 database first and keep the two CREATE DATABASE / USE lines commented out. On a fresh local MySQL, remove the leading "-- " from those two lines.
3. Set the database name and credentials in config.php. The hosting settings are active by default; the local XAMPP settings (root, empty password, service_db) are included as comments.
4. Open the local URL below (or the hosted URL: https://2450114.techxp.me/service-system/index.php).

## Local URL
http://localhost/service-system/index.php

## Features
Create, list, view, edit, delete, and case-specific validation. Fee must be 0 or more with at most two decimal places and is shown with two decimals; available slots must be a whole number of 0 or more. Records are saved with PDO prepared statements, changes use POST, saved values are escaped before display, and invalid or missing IDs show "Record not found".

SLIDE 10 — CONCLUSION / WORKFLOW
Subtitle/script: To conclude, the Service Information System demonstrates CRUD for service records. Create adds a service, Read lists and shows details, Update edits a service, and Delete removes it after confirmation. The case-specific rules are decimal fee validation with two-decimal display and whole-number available slots. Thank you, I am ready for questions.
On screen: show CRUD summary cards (CREATE=create.php INSERT, READ=index.php/view.php SELECT, UPDATE=edit.php UPDATE, DELETE=delete.php DELETE) and the case rule: Fee must be 0+ with at most 2 decimals; available slots must be a whole number >= 0.

OUTPUT
- Return the complete HTML file content.
- Make sure the code blocks are escaped properly in HTML.
- Keep it self-contained and ready to save as .html and open in Chrome.
````

---

## How to turn the generated HTML into an MP4 video

1. Paste one case-study prompt into Claude (claude.ai).
2. Save Claude's output as `case-study-X-video.html`.
3. Open it in Chrome.
4. Click Play (or let it auto-play) and press F11/fullscreen.
5. Record with **Windows Game Bar (Win+Alt+R)** or **OBS** or **CapCut screen recorder**.
6. Export/trim to MP4. That's your video with subtitles.

If you want Claude to generate a **Remotion** project instead (real MP4 render), replace the GOAL/OUTPUT section with: “Create a Remotion project that renders this as a 1080p MP4 video with the same slides, subtitles, and timing.”