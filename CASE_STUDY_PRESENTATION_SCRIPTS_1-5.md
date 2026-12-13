# Case Study Presentation Scripts (1–5)

**Student:** Geahid S. Agao  
**Course:** BS Information Technology – 3rd Year  
**Format:** 5-minute code-defense slideshow per case study (same structure as the template)

This document is based on the **actual code** in your GitHub repos (`CASE-STUDY-1` to `CASE-STUDY-5`) as of 2026-04-13. Each script follows the same slide-by-slide, code-defense format: show the live website, then walk through `config.php`, `index.php`, `create.php`, `view.php`, `edit.php`, `delete.php`, `database.sql`, and `README.md`.

> **Important note about numbering.** Your GitHub profile README maps the case studies like this:
> - Case Study 1 = Equipment Information System (`CASE-STUDY-1`)
> - Case Study 2 = Activity Registration Information System (`CASE-STUDY-2`)
> - Case Study 3 = Employee Information System (`CASE-STUDY-3`)
> - Case Study 4 = Vehicle Rental Information System (`CASE-STUDY-4`)
> - Case Study 5 = Service Information System (`CASE-STUDY-5`)
>
> The sample/template you gave was labeled “Case Study 1 – Vehicle Rental Information System”, but the actual Vehicle Rental code lives in **CASE-STUDY-4**. The scripts below follow the **actual repo numbering** so they match your GitHub. If your instructor expects a different order, just rename the case study number on the title slide — the content stays the same.

> **Important note about the code shown.** Your deployed repos contain the hosting config (techxp.me / `agao2450114`) plus commented local XAMPP settings, a `$debug` flag, and helper functions (`e`, `getRecordId`, `postValue`, `textLength`, and in CS4 also `isValidDate`). The scripts below quote that real code. For Slide 2, I show the real structure but focus the explanation on the PDO connection and the helpers — do **not** read the password out loud during your presentation.

---

# CASE STUDY 1 – EQUIPMENT INFORMATION SYSTEM

**Presenter:** Geahid S. Agao  
**Course:** BS Information Technology – 3rd Year  
**Duration:** Approximately 5 minutes  
**Repo:** `CASE-STUDY-1`  
**Live reference:** [https://2450114.techxp.me/equipment-system/index.php](https://2450114.techxp.me/equipment-system/index.php)

---

## Video / Slideshow Plan

- **Slide 1 – Introduction:** Show the actual website and system title.
- **Slide 2 – `config.php`:** Highlight database connection, debug flag, and helper functions.
- **Slide 3 – `index.php`:** Highlight `require_once`, the `SELECT` query, `fetchAll()`, and the `foreach` table loop.
- **Slide 4 – `create.php`:** Highlight POST handling, `postValue()`, validation, prepared `INSERT`, and redirect.
- **Slide 5 – `view.php`:** Highlight GET id validation, prepared `SELECT`, and `fetch()`.
- **Slide 6 – `edit.php`:** Highlight loading the existing record, validation, prepared `UPDATE`, and redirect.
- **Slide 7 – `delete.php`:** Highlight the confirmation form and the prepared `DELETE`.
- **Slide 8 – `database.sql`:** Highlight `CREATE TABLE`, primary key, field types, and sample `INSERT` data.
- **Slide 9 – `README.md`:** Highlight requirements, setup, and local/hosted URLs.
- **Slide 10 – Workflow / Conclusion:** Return to the live site and summarize CRUD + validation + security.

**Editing notes:** 16:9 slides, white background, dark text, grey table borders, blue links. Use a monospaced font for code. Slow zoom on the highlighted lines. Subtitles at the bottom. Simple fades between slides.

---

## SLIDE 1 – INTRODUCTION

**ON SCREEN:** Open the live Equipment Information System website (https://2450114.techxp.me/equipment-system/index.php).

**SPEAKING SCRIPT:**

Good day, everyone. I am Geahid S. Agao, a third-year BS Information Technology student.

Today, I will present my Equipment Information System. This system was developed using PHP and MySQL. Its purpose is to manage equipment records. The main fields in this system are Equipment Name, Brand, Storage Location, Quantity.

I will explain the important PHP files, the database structure, and how the system performs create, read, update, and delete operations.

---

## SLIDE 2 – config.php

**OPEN:** `config.php`

**HIGHLIGHT:** database credentials, PDO connection, and `$debug`.

```php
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
```

**THEN HIGHLIGHT THE HELPERS:**

```php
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
```

**SPEAKING SCRIPT:**

First is `config.php`. This file connects the PHP application to the MySQL database.

The hosting settings point to the `agao2450114` database on localhost. The file also includes commented local XAMPP settings for `equipment_db` with the root user. This makes it easy to switch between hosting and local development.

I used PDO to connect to MySQL. `PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION` makes database errors throw exceptions, and `PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC` returns rows as associative arrays. There is also a `$debug` flag: when it is true, the page shows the real connection error; when false, it shows a generic message.

The helper functions are important. `e()` uses `htmlspecialchars()` to escape output before printing it in HTML, which helps prevent XSS. `getRecordId()` uses `filter_var()` to make sure the ID is a positive integer. `postValue()` reads and trims POST input safely. `textLength()` uses `mb_strlen()` when available so character counting works correctly for non-English text.

---

## SLIDE 3 – index.php

**OPEN:** `index.php`

**HIGHLIGHT:** the SELECT query and the table loop.

```php
require_once 'config.php';

$records = $pdo->query('SELECT id, equipment_name, brand, storage_location, quantity FROM equipment ORDER BY id DESC')->fetchAll();
```

**THEN HIGHLIGHT:**

```php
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
```

**SPEAKING SCRIPT:**

Next is `index.php`. This is the main page of the system.

`require_once 'config.php';` loads the database connection and helper functions. The SQL query selects the records from the `equipment` table and orders them by `id DESC`, so the newest record appears first. `fetchAll()` retrieves all rows into the `$records` array.

The page then checks if there are records. If none exist, it shows “No records found.” Otherwise, a `foreach` loop renders each row in an HTML table.

The table displays Equipment Name, Brand, Storage Location, Quantity, plus action links for View, Edit, and Delete. Notice that every displayed value goes through `e()`, which escapes HTML characters before output.

---

## SLIDE 4 – create.php

**OPEN:** `create.php`

**HIGHLIGHT:** POST handling and validation.

```php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $values['equipment_name'] = postValue('equipment_name');
    if ($values['equipment_name'] === '') {
        $errors[] = 'Equipment Name is required.';
    } elseif (textLength($values['equipment_name']) > 150) {
    // ... validation for the other fields ...
```

**THEN HIGHLIGHT:** the INSERT.

```php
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
```

**SPEAKING SCRIPT:**

The `create.php` file adds a new record.

When the request method is POST, the code reads each field using `postValue()`, which trims the input. It validates required fields and maximum lengths. The quantity field is validated with preg_match('/^[0-9]+$/') so only whole numbers are accepted. It also checks that the value is not too large for the INT column. Zero is a valid quantity, which is important for equipment that is currently out of stock.

If there are no errors, the code prepares an `INSERT INTO equipment` statement with named placeholders. Using a prepared statement keeps the SQL structure separate from the user input. `execute()` runs the statement with the validated values, then the page redirects back to `index.php`.

The form also uses `e()` when redisplaying values, so if validation fails the user does not lose what they typed, and the output stays safe.

---

## SLIDE 5 – view.php

**OPEN:** `view.php`

**HIGHLIGHT:** ID validation, prepared SELECT, fetch.

```php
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
```

**SPEAKING SCRIPT:**

`view.php` displays the full details of one record.

It reads the ID from `$_GET['id']` and validates it with `getRecordId()`. If the ID is missing or invalid, it stops and shows “Record not found.”

It then prepares a `SELECT` statement for the `equipment` table with a `:id` placeholder, executes it, and calls `fetch()` to retrieve one row. If no row is found, it shows the same not-found message.

Otherwise it displays the record fields: Equipment Name, Brand, Storage Location, Quantity. Every value is escaped with `e()` before being printed.

---

## SLIDE 6 – edit.php

**OPEN:** `edit.php`

**HIGHLIGHT:** loading the record, then UPDATE.

```php
$isPost = $_SERVER['REQUEST_METHOD'] === 'POST';
$id = getRecordId($isPost ? ($_POST['id'] ?? 0) : ($_GET['id'] ?? 0));
...
$stmt = $pdo->prepare('SELECT ... FROM equipment WHERE id = :id');
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();
```

**THEN HIGHLIGHT:**

```php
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
```

**SPEAKING SCRIPT:**

`edit.php` updates an existing record.

First, it determines the ID from POST when the form is submitted, or from GET when the page is first opened. It loads the existing record from the database. If the record does not exist, it shows “Record not found.”

When the form is submitted, the code validates the inputs using the same rules as `create.php`. Quantity must be a whole number of 0 or more (zero is allowed).

If validation passes, it runs a prepared `UPDATE equipment ... WHERE id = :id` statement. The `WHERE id = :id` condition is critical because it limits the update to the selected record only. After a successful save, it redirects to `index.php`.

---

## SLIDE 7 – delete.php

**OPEN:** `delete.php`

**HIGHLIGHT:** confirmation and DELETE.

```php
// Delete only after the confirmation form is submitted with POST.
if ($isPost && isset($_POST['confirm'])) {
    $stmt = $pdo->prepare('DELETE FROM equipment WHERE id = :id');
    $stmt->execute(['id' => $id]);
    header('Location: index.php');
    exit;
}
```

**SPEAKING SCRIPT:**

`delete.php` removes a record safely.

It first loads the record by ID and shows a confirmation page. The confirmation page displays the key fields so the user can verify they are deleting the right record.

The actual deletion only happens when the request is POST and the `confirm` value is present. Then it prepares `DELETE FROM equipment WHERE id = :id` and executes it. After deletion, it redirects to the main list.

If the user clicks Cancel, no DELETE query runs and the record stays in the database.

---

## SLIDE 8 – database.sql

**OPEN:** `database.sql`

**HIGHLIGHT:** table structure and sample data.

```sql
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
```

**SPEAKING SCRIPT:**

`database.sql` defines the database structure for the system. The main table is `equipment`.

The `id` column is an `INT AUTO_INCREMENT PRIMARY KEY`, which gives every record a unique identifier automatically. The other columns match the system fields: `equipment_name`, `brand`, `storage_location`, `quantity`.

The file also includes `DROP TABLE IF EXISTS` so the script can be re-imported cleanly during setup. The `INSERT INTO` statements add sample records so the system can be tested immediately after import.

On hosting, the database name is `agao2450114`, so the `CREATE DATABASE` / `USE` lines are commented out. For local XAMPP setup, those lines can be uncommented to create `equipment_db`.

---

## SLIDE 9 – README.md

**OPEN:** `README.md`

**HIGHLIGHT:** Requirements, Setup, and Features.

**SPEAKING SCRIPT:**

The README explains how to run the project.

It requires a local PHP server with PDO MySQL support and a MySQL database. For local setup, the folder goes inside `htdocs`, then `database.sql` is imported through phpMyAdmin. The database credentials are set in `config.php`.

The local URL is `http://localhost/equipment-system/index.php`. The hosted version is `https://2450114.techxp.me/equipment-system/index.php`.

The README also summarizes the key feature: Create, list, view, edit, delete, and case-specific validation. Quantity must be a whole number of 0 or more (zero is valid). Records are saved with PDO prepared statements, changes use POST, saved values are escaped before display, and invalid or missing IDs show "Record not found".

---

## SLIDE 10 – SYSTEM WORKFLOW AND CONCLUSION

**ON SCREEN:** Return to the live website and show the records table.

**SPEAKING SCRIPT:**

To summarize, my Equipment Information System demonstrates the four main CRUD operations.

Create adds a new equipment record. Read displays the saved records on the main page and in the detail view. Update changes an existing record. Delete removes a record after confirmation.

The system uses PDO prepared statements for database operations, server-side validation for user input, and `htmlspecialchars()` through the `e()` helper to safely display values. It also checks IDs with `getRecordId()` and shows a “Record not found” message for invalid or missing records.

The case-specific rule for this system is: Quantity must be a whole number of 0 or more (zero is allowed).

That concludes my presentation. Thank you, and I am ready for your questions.

---

## Timing Guide

| Slide | Target time |
| --- | --- |
| Introduction | 25 seconds |
| config.php | 40 seconds |
| index.php | 35 seconds |
| create.php | 40 seconds |
| view.php | 30 seconds |
| edit.php | 35 seconds |
| delete.php | 30 seconds |
| database.sql | 35 seconds |
| README.md | 20 seconds |
| Conclusion | 30 seconds |
| **Total** | **~5 minutes 20 seconds** (trim a little as you practice) |

---

## 10 Oral-Defense Questions (with short answers)

1. **Why did you use PDO instead of mysqli?**
   - PDO gives a consistent prepared-statement API and supports named placeholders. I used prepared statements with execute() for all SQL operations to separate SQL from user input.
2. **What does `require_once 'config.php';` do?**
   - It loads config.php once so the $pdo connection and helper functions are available. `require_once` stops the script if the file is missing and prevents duplicate loading.
3. **What is the purpose of the `e()` function?**
   - It wraps `htmlspecialchars()` with `ENT_QUOTES` and UTF-8 so values from the database or user input are escaped before being printed in HTML, reducing XSS risk.
4. **How does `getRecordId()` protect the app?**
   - It uses `filter_var()` with `FILTER_VALIDATE_INT` and only accepts values greater than zero. Invalid or missing IDs become 0, so the page shows “Record not found” instead of running a bad query.
5. **Why do you use prepared statements?**
   - Prepared statements separate the SQL query from the data. The values are bound through `execute()`, which prevents SQL injection and also handles quoting safely.
6. **What is the difference between `fetch()` and `fetchAll()`?**
   - `fetch()` returns one row (used in view/edit/delete for a single record). `fetchAll()` returns all matching rows (used in index.php to list records).
7. **Why do you redirect after a successful POST?**
   - After insert/update/delete I call `header('Location: index.php')` and `exit`. This prevents duplicate submissions if the user refreshes the page (Post/Redirect/Get pattern).
8. **Why does delete use POST confirmation instead of a GET link?**
   - Deleting via GET is dangerous because links can be triggered accidentally. The form requires a POST with a confirm value, so deletion only happens on an intentional action.
9. **How do you validate quantity?**
   - I trim the input, require it, then use `preg_match('/^[0-9]+$/', ...)` to allow only whole numbers. I also reject values that are too large for an INT. Zero is accepted because stock can be zero.
10. **Why is quantity stored as INT and not VARCHAR?**
   - Quantity is a numeric value used for counting, so INT is the correct type. It prevents non-numeric data and makes numeric comparisons reliable.

---

# CASE STUDY 2 – ACTIVITY REGISTRATION INFORMATION SYSTEM

**Presenter:** Geahid S. Agao  
**Course:** BS Information Technology – 3rd Year  
**Duration:** Approximately 5 minutes  
**Repo:** `CASE-STUDY-2`  
**Live reference:** [https://2450114.techxp.me/activity-registration-system/index.php](https://2450114.techxp.me/activity-registration-system/index.php)

---

## Video / Slideshow Plan

- **Slide 1 – Introduction:** Show the actual website and system title.
- **Slide 2 – `config.php`:** Highlight database connection, debug flag, and helper functions.
- **Slide 3 – `index.php`:** Highlight `require_once`, the `SELECT` query, `fetchAll()`, and the `foreach` table loop.
- **Slide 4 – `create.php`:** Highlight POST handling, `postValue()`, validation, prepared `INSERT`, and redirect.
- **Slide 5 – `view.php`:** Highlight GET id validation, prepared `SELECT`, and `fetch()`.
- **Slide 6 – `edit.php`:** Highlight loading the existing record, validation, prepared `UPDATE`, and redirect.
- **Slide 7 – `delete.php`:** Highlight the confirmation form and the prepared `DELETE`.
- **Slide 8 – `database.sql`:** Highlight `CREATE TABLE`, primary key, field types, and sample `INSERT` data.
- **Slide 9 – `README.md`:** Highlight requirements, setup, and local/hosted URLs.
- **Slide 10 – Workflow / Conclusion:** Return to the live site and summarize CRUD + validation + security.

**Editing notes:** 16:9 slides, white background, dark text, grey table borders, blue links. Use a monospaced font for code. Slow zoom on the highlighted lines. Subtitles at the bottom. Simple fades between slides.

---

## SLIDE 1 – INTRODUCTION

**ON SCREEN:** Open the live Activity Registration Information System website (https://2450114.techxp.me/activity-registration-system/index.php).

**SPEAKING SCRIPT:**

Good day, everyone. I am Geahid S. Agao, a third-year BS Information Technology student.

Today, I will present my Activity Registration Information System. This system was developed using PHP and MySQL. Its purpose is to manage activity registration records. The main fields in this system are Registration Number, Participant Name, Activity Name, Event Period, Status.

I will explain the important PHP files, the database structure, and how the system performs create, read, update, and delete operations.

---

## SLIDE 2 – config.php

**OPEN:** `config.php`

**HIGHLIGHT:** database credentials, PDO connection, and `$debug`.

```php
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
```

**THEN HIGHLIGHT THE HELPERS:**

```php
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
```

**SPEAKING SCRIPT:**

First is `config.php`. This file connects the PHP application to the MySQL database.

The hosting settings point to the `agao2450114` database on localhost. The file also includes commented local XAMPP settings for `activity_registration_db` with the root user. This makes it easy to switch between hosting and local development.

I used PDO to connect to MySQL. `PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION` makes database errors throw exceptions, and `PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC` returns rows as associative arrays. There is also a `$debug` flag: when it is true, the page shows the real connection error; when false, it shows a generic message.

The helper functions are important. `e()` uses `htmlspecialchars()` to escape output before printing it in HTML, which helps prevent XSS. `getRecordId()` uses `filter_var()` to make sure the ID is a positive integer. `postValue()` reads and trims POST input safely. `textLength()` uses `mb_strlen()` when available so character counting works correctly for non-English text.

---

## SLIDE 3 – index.php

**OPEN:** `index.php`

**HIGHLIGHT:** the SELECT query and the table loop.

```php
require_once 'config.php';

$records = $pdo->query('SELECT id, registration_number, participant_name, activity_name, event_period, status FROM registrations ORDER BY id DESC')->fetchAll();
```

**THEN HIGHLIGHT:**

```php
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
```

**SPEAKING SCRIPT:**

Next is `index.php`. This is the main page of the system.

`require_once 'config.php';` loads the database connection and helper functions. The SQL query selects the records from the `registrations` table and orders them by `id DESC`, so the newest record appears first. `fetchAll()` retrieves all rows into the `$records` array.

The page then checks if there are records. If none exist, it shows “No records found.” Otherwise, a `foreach` loop renders each row in an HTML table.

The table displays Registration Number, Participant Name, Activity Name, Event Period, Status, plus action links for View, Edit, and Delete. Notice that every displayed value goes through `e()`, which escapes HTML characters before output.

---

## SLIDE 4 – create.php

**OPEN:** `create.php`

**HIGHLIGHT:** POST handling and validation.

```php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $values['registration_number'] = postValue('registration_number');
    if ($values['registration_number'] === '') {
        $errors[] = 'Registration Number is required.';
    } elseif (textLength($values['registration_number']) > 30) {
    // ... validation for the other fields ...
```

**THEN HIGHLIGHT:** the INSERT.

```php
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
```

**SPEAKING SCRIPT:**

The `create.php` file adds a new record.

When the request method is POST, the code reads each field using `postValue()`, which trims the input. It validates required fields and maximum lengths. The status field is validated with in_array(..., ['Registered', 'Withdrawn'], true). This means only those two exact values are accepted. Withdrawing changes the status but keeps the record in the database, so the history is preserved.

If there are no errors, the code prepares an `INSERT INTO registrations` statement with named placeholders. Using a prepared statement keeps the SQL structure separate from the user input. `execute()` runs the statement with the validated values, then the page redirects back to `index.php`.

The form also uses `e()` when redisplaying values, so if validation fails the user does not lose what they typed, and the output stays safe.

---

## SLIDE 5 – view.php

**OPEN:** `view.php`

**HIGHLIGHT:** ID validation, prepared SELECT, fetch.

```php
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
```

**SPEAKING SCRIPT:**

`view.php` displays the full details of one record.

It reads the ID from `$_GET['id']` and validates it with `getRecordId()`. If the ID is missing or invalid, it stops and shows “Record not found.”

It then prepares a `SELECT` statement for the `registrations` table with a `:id` placeholder, executes it, and calls `fetch()` to retrieve one row. If no row is found, it shows the same not-found message.

Otherwise it displays the record fields: Registration Number, Participant Name, Activity Name, Event Period, Status. Every value is escaped with `e()` before being printed.

---

## SLIDE 6 – edit.php

**OPEN:** `edit.php`

**HIGHLIGHT:** loading the record, then UPDATE.

```php
$isPost = $_SERVER['REQUEST_METHOD'] === 'POST';
$id = getRecordId($isPost ? ($_POST['id'] ?? 0) : ($_GET['id'] ?? 0));
...
$stmt = $pdo->prepare('SELECT ... FROM registrations WHERE id = :id');
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();
```

**THEN HIGHLIGHT:**

```php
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
```

**SPEAKING SCRIPT:**

`edit.php` updates an existing record.

First, it determines the ID from POST when the form is submitted, or from GET when the page is first opened. It loads the existing record from the database. If the record does not exist, it shows “Record not found.”

When the form is submitted, the code validates the inputs using the same rules as `create.php`. Status must be either Registered or Withdrawn.

If validation passes, it runs a prepared `UPDATE registrations ... WHERE id = :id` statement. The `WHERE id = :id` condition is critical because it limits the update to the selected record only. After a successful save, it redirects to `index.php`.

---

## SLIDE 7 – delete.php

**OPEN:** `delete.php`

**HIGHLIGHT:** confirmation and DELETE.

```php
// Delete only after the confirmation form is submitted with POST.
if ($isPost && isset($_POST['confirm'])) {
    $stmt = $pdo->prepare('DELETE FROM registrations WHERE id = :id');
    $stmt->execute(['id' => $id]);
    header('Location: index.php');
    exit;
}
```

**SPEAKING SCRIPT:**

`delete.php` removes a record safely.

It first loads the record by ID and shows a confirmation page. The confirmation page displays the key fields so the user can verify they are deleting the right record.

The actual deletion only happens when the request is POST and the `confirm` value is present. Then it prepares `DELETE FROM registrations WHERE id = :id` and executes it. After deletion, it redirects to the main list.

If the user clicks Cancel, no DELETE query runs and the record stays in the database.

---

## SLIDE 8 – database.sql

**OPEN:** `database.sql`

**HIGHLIGHT:** table structure and sample data.

```sql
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
```

**SPEAKING SCRIPT:**

`database.sql` defines the database structure for the system. The main table is `registrations`.

The `id` column is an `INT AUTO_INCREMENT PRIMARY KEY`, which gives every record a unique identifier automatically. The other columns match the system fields: `registration_number`, `participant_name`, `activity_name`, `event_period`, `status`.

The file also includes `DROP TABLE IF EXISTS` so the script can be re-imported cleanly during setup. The `INSERT INTO` statements add sample records so the system can be tested immediately after import.

On hosting, the database name is `agao2450114`, so the `CREATE DATABASE` / `USE` lines are commented out. For local XAMPP setup, those lines can be uncommented to create `activity_registration_db`.

---

## SLIDE 9 – README.md

**OPEN:** `README.md`

**HIGHLIGHT:** Requirements, Setup, and Features.

**SPEAKING SCRIPT:**

The README explains how to run the project.

It requires a local PHP server with PDO MySQL support and a MySQL database. For local setup, the folder goes inside `htdocs`, then `database.sql` is imported through phpMyAdmin. The database credentials are set in `config.php`.

The local URL is `http://localhost/activity-registration-system/index.php`. The hosted version is `https://2450114.techxp.me/activity-registration-system/index.php`.

The README also summarizes the key feature: Create, list, view, edit, delete, and case-specific validation. Status must be Registered or Withdrawn; withdrawing changes the status and keeps the record. Records are saved with PDO prepared statements, changes use POST, saved values are escaped before display, and invalid or missing IDs show "Record not found".

---

## SLIDE 10 – SYSTEM WORKFLOW AND CONCLUSION

**ON SCREEN:** Return to the live website and show the records table.

**SPEAKING SCRIPT:**

To summarize, my Activity Registration Information System demonstrates the four main CRUD operations.

Create adds a new registration record. Read displays the saved records on the main page and in the detail view. Update changes an existing record. Delete removes a record after confirmation.

The system uses PDO prepared statements for database operations, server-side validation for user input, and `htmlspecialchars()` through the `e()` helper to safely display values. It also checks IDs with `getRecordId()` and shows a “Record not found” message for invalid or missing records.

The case-specific rule for this system is: Status must be either Registered or Withdrawn.

That concludes my presentation. Thank you, and I am ready for your questions.

---

## Timing Guide

| Slide | Target time |
| --- | --- |
| Introduction | 25 seconds |
| config.php | 40 seconds |
| index.php | 35 seconds |
| create.php | 40 seconds |
| view.php | 30 seconds |
| edit.php | 35 seconds |
| delete.php | 30 seconds |
| database.sql | 35 seconds |
| README.md | 20 seconds |
| Conclusion | 30 seconds |
| **Total** | **~5 minutes 20 seconds** (trim a little as you practice) |

---

## 10 Oral-Defense Questions (with short answers)

1. **Why did you use PDO instead of mysqli?**
   - PDO gives a consistent prepared-statement API and supports named placeholders. I used prepared statements with execute() for all SQL operations to separate SQL from user input.
2. **What does `require_once 'config.php';` do?**
   - It loads config.php once so the $pdo connection and helper functions are available. `require_once` stops the script if the file is missing and prevents duplicate loading.
3. **What is the purpose of the `e()` function?**
   - It wraps `htmlspecialchars()` with `ENT_QUOTES` and UTF-8 so values from the database or user input are escaped before being printed in HTML, reducing XSS risk.
4. **How does `getRecordId()` protect the app?**
   - It uses `filter_var()` with `FILTER_VALIDATE_INT` and only accepts values greater than zero. Invalid or missing IDs become 0, so the page shows “Record not found” instead of running a bad query.
5. **Why do you use prepared statements?**
   - Prepared statements separate the SQL query from the data. The values are bound through `execute()`, which prevents SQL injection and also handles quoting safely.
6. **What is the difference between `fetch()` and `fetchAll()`?**
   - `fetch()` returns one row (used in view/edit/delete for a single record). `fetchAll()` returns all matching rows (used in index.php to list records).
7. **Why do you redirect after a successful POST?**
   - After insert/update/delete I call `header('Location: index.php')` and `exit`. This prevents duplicate submissions if the user refreshes the page (Post/Redirect/Get pattern).
8. **Why does delete use POST confirmation instead of a GET link?**
   - Deleting via GET is dangerous because links can be triggered accidentally. The form requires a POST with a confirm value, so deletion only happens on an intentional action.
9. **How do you validate the status field?**
   - I check that status is not empty and then use `in_array($values['status'], ['Registered', 'Withdrawn'], true)` so only those two exact values are accepted.
10. **Why keep a withdrawn record instead of deleting it?**
   - The case requires that withdrawing changes the status and keeps the record. This preserves registration history while still showing the current state.

---

# CASE STUDY 3 – EMPLOYEE INFORMATION SYSTEM

**Presenter:** Geahid S. Agao  
**Course:** BS Information Technology – 3rd Year  
**Duration:** Approximately 5 minutes  
**Repo:** `CASE-STUDY-3`  
**Live reference:** [https://2450114.techxp.me/employee-system/index.php](https://2450114.techxp.me/employee-system/index.php)

---

## Video / Slideshow Plan

- **Slide 1 – Introduction:** Show the actual website and system title.
- **Slide 2 – `config.php`:** Highlight database connection, debug flag, and helper functions.
- **Slide 3 – `index.php`:** Highlight `require_once`, the `SELECT` query, `fetchAll()`, and the `foreach` table loop.
- **Slide 4 – `create.php`:** Highlight POST handling, `postValue()`, validation, prepared `INSERT`, and redirect.
- **Slide 5 – `view.php`:** Highlight GET id validation, prepared `SELECT`, and `fetch()`.
- **Slide 6 – `edit.php`:** Highlight loading the existing record, validation, prepared `UPDATE`, and redirect.
- **Slide 7 – `delete.php`:** Highlight the confirmation form and the prepared `DELETE`.
- **Slide 8 – `database.sql`:** Highlight `CREATE TABLE`, primary key, field types, and sample `INSERT` data.
- **Slide 9 – `README.md`:** Highlight requirements, setup, and local/hosted URLs.
- **Slide 10 – Workflow / Conclusion:** Return to the live site and summarize CRUD + validation + security.

**Editing notes:** 16:9 slides, white background, dark text, grey table borders, blue links. Use a monospaced font for code. Slow zoom on the highlighted lines. Subtitles at the bottom. Simple fades between slides.

---

## SLIDE 1 – INTRODUCTION

**ON SCREEN:** Open the live Employee Information System website (https://2450114.techxp.me/employee-system/index.php).

**SPEAKING SCRIPT:**

Good day, everyone. I am Geahid S. Agao, a third-year BS Information Technology student.

Today, I will present my Employee Information System. This system was developed using PHP and MySQL. Its purpose is to manage employee records. The main fields in this system are Employee Number, Full Name, Email, Department, Shift Number.

I will explain the important PHP files, the database structure, and how the system performs create, read, update, and delete operations.

---

## SLIDE 2 – config.php

**OPEN:** `config.php`

**HIGHLIGHT:** database credentials, PDO connection, and `$debug`.

```php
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
```

**THEN HIGHLIGHT THE HELPERS:**

```php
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
```

**SPEAKING SCRIPT:**

First is `config.php`. This file connects the PHP application to the MySQL database.

The hosting settings point to the `agao2450114` database on localhost. The file also includes commented local XAMPP settings for `employee_db` with the root user. This makes it easy to switch between hosting and local development.

I used PDO to connect to MySQL. `PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION` makes database errors throw exceptions, and `PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC` returns rows as associative arrays. There is also a `$debug` flag: when it is true, the page shows the real connection error; when false, it shows a generic message.

The helper functions are important. `e()` uses `htmlspecialchars()` to escape output before printing it in HTML, which helps prevent XSS. `getRecordId()` uses `filter_var()` to make sure the ID is a positive integer. `postValue()` reads and trims POST input safely. `textLength()` uses `mb_strlen()` when available so character counting works correctly for non-English text.

---

## SLIDE 3 – index.php

**OPEN:** `index.php`

**HIGHLIGHT:** the SELECT query and the table loop.

```php
require_once 'config.php';

$records = $pdo->query('SELECT id, employee_number, full_name, email, department, shift_number FROM employees ORDER BY id DESC')->fetchAll();
```

**THEN HIGHLIGHT:**

```php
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
```

**SPEAKING SCRIPT:**

Next is `index.php`. This is the main page of the system.

`require_once 'config.php';` loads the database connection and helper functions. The SQL query selects the records from the `employees` table and orders them by `id DESC`, so the newest record appears first. `fetchAll()` retrieves all rows into the `$records` array.

The page then checks if there are records. If none exist, it shows “No records found.” Otherwise, a `foreach` loop renders each row in an HTML table.

The table displays Employee Number, Full Name, Email, Department, Shift Number, plus action links for View, Edit, and Delete. Notice that every displayed value goes through `e()`, which escapes HTML characters before output.

---

## SLIDE 4 – create.php

**OPEN:** `create.php`

**HIGHLIGHT:** POST handling and validation.

```php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $values['employee_number'] = postValue('employee_number');
    if ($values['employee_number'] === '') {
        $errors[] = 'Employee Number is required.';
    } elseif (textLength($values['employee_number']) > 30) {
    // ... validation for the other fields ...
```

**THEN HIGHLIGHT:** the INSERT.

```php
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
```

**SPEAKING SCRIPT:**

The `create.php` file adds a new record.

When the request method is POST, the code reads each field using `postValue()`, which trims the input. It validates required fields and maximum lengths. The email is checked with filter_var($values['email'], FILTER_VALIDATE_EMAIL), which confirms the format is a real email address. The shift number is validated with in_array(..., ['1','2','3','4'], true) so only the four allowed shifts are accepted. In the form, the shift is a <select> dropdown, which also helps prevent invalid input.

If there are no errors, the code prepares an `INSERT INTO employees` statement with named placeholders. Using a prepared statement keeps the SQL structure separate from the user input. `execute()` runs the statement with the validated values, then the page redirects back to `index.php`.

The form also uses `e()` when redisplaying values, so if validation fails the user does not lose what they typed, and the output stays safe.

---

## SLIDE 5 – view.php

**OPEN:** `view.php`

**HIGHLIGHT:** ID validation, prepared SELECT, fetch.

```php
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
```

**SPEAKING SCRIPT:**

`view.php` displays the full details of one record.

It reads the ID from `$_GET['id']` and validates it with `getRecordId()`. If the ID is missing or invalid, it stops and shows “Record not found.”

It then prepares a `SELECT` statement for the `employees` table with a `:id` placeholder, executes it, and calls `fetch()` to retrieve one row. If no row is found, it shows the same not-found message.

Otherwise it displays the record fields: Employee Number, Full Name, Email, Department, Shift Number. Every value is escaped with `e()` before being printed.

---

## SLIDE 6 – edit.php

**OPEN:** `edit.php`

**HIGHLIGHT:** loading the record, then UPDATE.

```php
$isPost = $_SERVER['REQUEST_METHOD'] === 'POST';
$id = getRecordId($isPost ? ($_POST['id'] ?? 0) : ($_GET['id'] ?? 0));
...
$stmt = $pdo->prepare('SELECT ... FROM employees WHERE id = :id');
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();
```

**THEN HIGHLIGHT:**

```php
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
```

**SPEAKING SCRIPT:**

`edit.php` updates an existing record.

First, it determines the ID from POST when the form is submitted, or from GET when the page is first opened. It loads the existing record from the database. If the record does not exist, it shows “Record not found.”

When the form is submitted, the code validates the inputs using the same rules as `create.php`. Email must be valid and shift number must be 1, 2, 3, or 4.

If validation passes, it runs a prepared `UPDATE employees ... WHERE id = :id` statement. The `WHERE id = :id` condition is critical because it limits the update to the selected record only. After a successful save, it redirects to `index.php`.

---

## SLIDE 7 – delete.php

**OPEN:** `delete.php`

**HIGHLIGHT:** confirmation and DELETE.

```php
// Delete only after the confirmation form is submitted with POST.
if ($isPost && isset($_POST['confirm'])) {
    $stmt = $pdo->prepare('DELETE FROM employees WHERE id = :id');
    $stmt->execute(['id' => $id]);
    header('Location: index.php');
    exit;
}
```

**SPEAKING SCRIPT:**

`delete.php` removes a record safely.

It first loads the record by ID and shows a confirmation page. The confirmation page displays the key fields so the user can verify they are deleting the right record.

The actual deletion only happens when the request is POST and the `confirm` value is present. Then it prepares `DELETE FROM employees WHERE id = :id` and executes it. After deletion, it redirects to the main list.

If the user clicks Cancel, no DELETE query runs and the record stays in the database.

---

## SLIDE 8 – database.sql

**OPEN:** `database.sql`

**HIGHLIGHT:** table structure and sample data.

```sql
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
```

**SPEAKING SCRIPT:**

`database.sql` defines the database structure for the system. The main table is `employees`.

The `id` column is an `INT AUTO_INCREMENT PRIMARY KEY`, which gives every record a unique identifier automatically. The other columns match the system fields: `employee_number`, `full_name`, `email`, `department`, `shift_number`.

The file also includes `DROP TABLE IF EXISTS` so the script can be re-imported cleanly during setup. The `INSERT INTO` statements add sample records so the system can be tested immediately after import.

On hosting, the database name is `agao2450114`, so the `CREATE DATABASE` / `USE` lines are commented out. For local XAMPP setup, those lines can be uncommented to create `employee_db`.

---

## SLIDE 9 – README.md

**OPEN:** `README.md`

**HIGHLIGHT:** Requirements, Setup, and Features.

**SPEAKING SCRIPT:**

The README explains how to run the project.

It requires a local PHP server with PDO MySQL support and a MySQL database. For local setup, the folder goes inside `htdocs`, then `database.sql` is imported through phpMyAdmin. The database credentials are set in `config.php`.

The local URL is `http://localhost/employee-system/index.php`. The hosted version is `https://2450114.techxp.me/employee-system/index.php`.

The README also summarizes the key feature: Create, list, view, edit, delete, and case-specific validation. Email is checked with filter_var(FILTER_VALIDATE_EMAIL) and the shift number must be 1, 2, 3, or 4. Records are saved with PDO prepared statements, changes use POST, saved values are escaped before display, and invalid or missing IDs show "Record not found".

---

## SLIDE 10 – SYSTEM WORKFLOW AND CONCLUSION

**ON SCREEN:** Return to the live website and show the records table.

**SPEAKING SCRIPT:**

To summarize, my Employee Information System demonstrates the four main CRUD operations.

Create adds a new employee record. Read displays the saved records on the main page and in the detail view. Update changes an existing record. Delete removes a record after confirmation.

The system uses PDO prepared statements for database operations, server-side validation for user input, and `htmlspecialchars()` through the `e()` helper to safely display values. It also checks IDs with `getRecordId()` and shows a “Record not found” message for invalid or missing records.

The case-specific rule for this system is: Email must be valid and shift number must be 1, 2, 3, or 4.

That concludes my presentation. Thank you, and I am ready for your questions.

---

## Timing Guide

| Slide | Target time |
| --- | --- |
| Introduction | 25 seconds |
| config.php | 40 seconds |
| index.php | 35 seconds |
| create.php | 40 seconds |
| view.php | 30 seconds |
| edit.php | 35 seconds |
| delete.php | 30 seconds |
| database.sql | 35 seconds |
| README.md | 20 seconds |
| Conclusion | 30 seconds |
| **Total** | **~5 minutes 20 seconds** (trim a little as you practice) |

---

## 10 Oral-Defense Questions (with short answers)

1. **Why did you use PDO instead of mysqli?**
   - PDO gives a consistent prepared-statement API and supports named placeholders. I used prepared statements with execute() for all SQL operations to separate SQL from user input.
2. **What does `require_once 'config.php';` do?**
   - It loads config.php once so the $pdo connection and helper functions are available. `require_once` stops the script if the file is missing and prevents duplicate loading.
3. **What is the purpose of the `e()` function?**
   - It wraps `htmlspecialchars()` with `ENT_QUOTES` and UTF-8 so values from the database or user input are escaped before being printed in HTML, reducing XSS risk.
4. **How does `getRecordId()` protect the app?**
   - It uses `filter_var()` with `FILTER_VALIDATE_INT` and only accepts values greater than zero. Invalid or missing IDs become 0, so the page shows “Record not found” instead of running a bad query.
5. **Why do you use prepared statements?**
   - Prepared statements separate the SQL query from the data. The values are bound through `execute()`, which prevents SQL injection and also handles quoting safely.
6. **What is the difference between `fetch()` and `fetchAll()`?**
   - `fetch()` returns one row (used in view/edit/delete for a single record). `fetchAll()` returns all matching rows (used in index.php to list records).
7. **Why do you redirect after a successful POST?**
   - After insert/update/delete I call `header('Location: index.php')` and `exit`. This prevents duplicate submissions if the user refreshes the page (Post/Redirect/Get pattern).
8. **Why does delete use POST confirmation instead of a GET link?**
   - Deleting via GET is dangerous because links can be triggered accidentally. The form requires a POST with a confirm value, so deletion only happens on an intentional action.
9. **How do you validate the email address?**
   - I first check that it is not empty and not too long, then use `filter_var($values['email'], FILTER_VALIDATE_EMAIL)`. If it fails, the form shows “Enter a valid email address.”
10. **How do you validate the shift number?**
   - I only accept '1', '2', '3', or '4' using `in_array(..., ['1','2','3','4'], true)`. The form also uses a <select> dropdown to limit choices.

---

# CASE STUDY 4 – VEHICLE RENTAL INFORMATION SYSTEM

**Presenter:** Geahid S. Agao  
**Course:** BS Information Technology – 3rd Year  
**Duration:** Approximately 5 minutes  
**Repo:** `CASE-STUDY-4`  
**Live reference:** [https://2450114.techxp.me/vehicle-rental-system/index.php](https://2450114.techxp.me/vehicle-rental-system/index.php)

---

## Video / Slideshow Plan

- **Slide 1 – Introduction:** Show the actual website and system title.
- **Slide 2 – `config.php`:** Highlight database connection, debug flag, and helper functions.
- **Slide 3 – `index.php`:** Highlight `require_once`, the `SELECT` query, `fetchAll()`, and the `foreach` table loop.
- **Slide 4 – `create.php`:** Highlight POST handling, `postValue()`, validation, prepared `INSERT`, and redirect.
- **Slide 5 – `view.php`:** Highlight GET id validation, prepared `SELECT`, and `fetch()`.
- **Slide 6 – `edit.php`:** Highlight loading the existing record, validation, prepared `UPDATE`, and redirect.
- **Slide 7 – `delete.php`:** Highlight the confirmation form and the prepared `DELETE`.
- **Slide 8 – `database.sql`:** Highlight `CREATE TABLE`, primary key, field types, and sample `INSERT` data.
- **Slide 9 – `README.md`:** Highlight requirements, setup, and local/hosted URLs.
- **Slide 10 – Workflow / Conclusion:** Return to the live site and summarize CRUD + validation + security.

**Editing notes:** 16:9 slides, white background, dark text, grey table borders, blue links. Use a monospaced font for code. Slow zoom on the highlighted lines. Subtitles at the bottom. Simple fades between slides.

---

## SLIDE 1 – INTRODUCTION

**ON SCREEN:** Open the live Vehicle Rental Information System website (https://2450114.techxp.me/vehicle-rental-system/index.php).

**SPEAKING SCRIPT:**

Good day, everyone. I am Geahid S. Agao, a third-year BS Information Technology student.

Today, I will present my Vehicle Rental Information System. This system was developed using PHP and MySQL. Its purpose is to manage vehicle rental records. The main fields in this system are Customer Name, Vehicle Plate, Rental Start, Return Date.

I will explain the important PHP files, the database structure, and how the system performs create, read, update, and delete operations.

---

## SLIDE 2 – config.php

**OPEN:** `config.php`

**HIGHLIGHT:** database credentials, PDO connection, and `$debug`.

```php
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
```

**THEN HIGHLIGHT THE HELPERS:**

```php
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
```

**SPEAKING SCRIPT:**

First is `config.php`. This file connects the PHP application to the MySQL database.

The hosting settings point to the `agao2450114` database on localhost. The file also includes commented local XAMPP settings for `vehicle_rental_db` with the root user. This makes it easy to switch between hosting and local development.

I used PDO to connect to MySQL. `PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION` makes database errors throw exceptions, and `PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC` returns rows as associative arrays. There is also a `$debug` flag: when it is true, the page shows the real connection error; when false, it shows a generic message.

The helper functions are important. `e()` uses `htmlspecialchars()` to escape output before printing it in HTML, which helps prevent XSS. `getRecordId()` uses `filter_var()` to make sure the ID is a positive integer. `postValue()` reads and trims POST input safely. `textLength()` uses `mb_strlen()` when available so character counting works correctly for non-English text.

This config also defines isValidDate($value), which uses DateTime::createFromFormat('Y-m-d', $value) and confirms the formatted value matches the original. This makes sure the date is real (for example, it rejects 2026-02-30).

---

## SLIDE 3 – index.php

**OPEN:** `index.php`

**HIGHLIGHT:** the SELECT query and the table loop.

```php
require_once 'config.php';

$records = $pdo->query('SELECT id, customer_name, vehicle_plate, rental_start, return_date FROM rentals ORDER BY id DESC')->fetchAll();
```

**THEN HIGHLIGHT:**

```php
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
```

**SPEAKING SCRIPT:**

Next is `index.php`. This is the main page of the system.

`require_once 'config.php';` loads the database connection and helper functions. The SQL query selects the records from the `rentals` table and orders them by `id DESC`, so the newest record appears first. `fetchAll()` retrieves all rows into the `$records` array.

The page then checks if there are records. If none exist, it shows “No records found.” Otherwise, a `foreach` loop renders each row in an HTML table.

The table displays Customer Name, Vehicle Plate, Rental Start, Return Date, plus action links for View, Edit, and Delete. Notice that every displayed value goes through `e()`, which escapes HTML characters before output.

---

## SLIDE 4 – create.php

**OPEN:** `create.php`

**HIGHLIGHT:** POST handling and validation.

```php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $values['customer_name'] = postValue('customer_name');
    if ($values['customer_name'] === '') {
        $errors[] = 'Customer Name is required.';
    } elseif (textLength($values['customer_name']) > 100) {
    // ... validation for the other fields ...
```

**THEN HIGHLIGHT:** the INSERT.

```php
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
```

**SPEAKING SCRIPT:**

The `create.php` file adds a new record.

When the request method is POST, the code reads each field using `postValue()`, which trims the input. It validates required fields and maximum lengths. The code uses a custom isValidDate() helper (defined in config.php) that builds a DateTime from the Y-m-d format and confirms it round-trips correctly. This rejects impossible dates. Then it checks that return_date is later than rental_start, so the rental period makes sense.

If there are no errors, the code prepares an `INSERT INTO rentals` statement with named placeholders. Using a prepared statement keeps the SQL structure separate from the user input. `execute()` runs the statement with the validated values, then the page redirects back to `index.php`.

The form also uses `e()` when redisplaying values, so if validation fails the user does not lose what they typed, and the output stays safe.

---

## SLIDE 5 – view.php

**OPEN:** `view.php`

**HIGHLIGHT:** ID validation, prepared SELECT, fetch.

```php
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
```

**SPEAKING SCRIPT:**

`view.php` displays the full details of one record.

It reads the ID from `$_GET['id']` and validates it with `getRecordId()`. If the ID is missing or invalid, it stops and shows “Record not found.”

It then prepares a `SELECT` statement for the `rentals` table with a `:id` placeholder, executes it, and calls `fetch()` to retrieve one row. If no row is found, it shows the same not-found message.

Otherwise it displays the record fields: Customer Name, Vehicle Plate, Rental Start, Return Date. Every value is escaped with `e()` before being printed.

---

## SLIDE 6 – edit.php

**OPEN:** `edit.php`

**HIGHLIGHT:** loading the record, then UPDATE.

```php
$isPost = $_SERVER['REQUEST_METHOD'] === 'POST';
$id = getRecordId($isPost ? ($_POST['id'] ?? 0) : ($_GET['id'] ?? 0));
...
$stmt = $pdo->prepare('SELECT ... FROM rentals WHERE id = :id');
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();
```

**THEN HIGHLIGHT:**

```php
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
```

**SPEAKING SCRIPT:**

`edit.php` updates an existing record.

First, it determines the ID from POST when the form is submitted, or from GET when the page is first opened. It loads the existing record from the database. If the record does not exist, it shows “Record not found.”

When the form is submitted, the code validates the inputs using the same rules as `create.php`. Both dates must be real YYYY-MM-DD dates and the return date must be later than the rental start.

If validation passes, it runs a prepared `UPDATE rentals ... WHERE id = :id` statement. The `WHERE id = :id` condition is critical because it limits the update to the selected record only. After a successful save, it redirects to `index.php`.

---

## SLIDE 7 – delete.php

**OPEN:** `delete.php`

**HIGHLIGHT:** confirmation and DELETE.

```php
// Delete only after the confirmation form is submitted with POST.
if ($isPost && isset($_POST['confirm'])) {
    $stmt = $pdo->prepare('DELETE FROM rentals WHERE id = :id');
    $stmt->execute(['id' => $id]);
    header('Location: index.php');
    exit;
}
```

**SPEAKING SCRIPT:**

`delete.php` removes a record safely.

It first loads the record by ID and shows a confirmation page. The confirmation page displays the key fields so the user can verify they are deleting the right record.

The actual deletion only happens when the request is POST and the `confirm` value is present. Then it prepares `DELETE FROM rentals WHERE id = :id` and executes it. After deletion, it redirects to the main list.

If the user clicks Cancel, no DELETE query runs and the record stays in the database.

---

## SLIDE 8 – database.sql

**OPEN:** `database.sql`

**HIGHLIGHT:** table structure and sample data.

```sql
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
```

**SPEAKING SCRIPT:**

`database.sql` defines the database structure for the system. The main table is `rentals`.

The `id` column is an `INT AUTO_INCREMENT PRIMARY KEY`, which gives every record a unique identifier automatically. The other columns match the system fields: `customer_name`, `vehicle_plate`, `rental_start`, `return_date`.

The file also includes `DROP TABLE IF EXISTS` so the script can be re-imported cleanly during setup. The `INSERT INTO` statements add sample records so the system can be tested immediately after import.

On hosting, the database name is `agao2450114`, so the `CREATE DATABASE` / `USE` lines are commented out. For local XAMPP setup, those lines can be uncommented to create `vehicle_rental_db`.

---

## SLIDE 9 – README.md

**OPEN:** `README.md`

**HIGHLIGHT:** Requirements, Setup, and Features.

**SPEAKING SCRIPT:**

The README explains how to run the project.

It requires a local PHP server with PDO MySQL support and a MySQL database. For local setup, the folder goes inside `htdocs`, then `database.sql` is imported through phpMyAdmin. The database credentials are set in `config.php`.

The local URL is `http://localhost/vehicle-rental-system/index.php`. The hosted version is `https://2450114.techxp.me/vehicle-rental-system/index.php`.

The README also summarizes the key feature: Create, list, view, edit, delete, and case-specific validation. Both dates must be real YYYY-MM-DD dates and the return date must be later than the rental start. Records are saved with PDO prepared statements, changes use POST, saved values are escaped before display, and invalid or missing IDs show "Record not found".

---

## SLIDE 10 – SYSTEM WORKFLOW AND CONCLUSION

**ON SCREEN:** Return to the live website and show the records table.

**SPEAKING SCRIPT:**

To summarize, my Vehicle Rental Information System demonstrates the four main CRUD operations.

Create adds a new rental record. Read displays the saved records on the main page and in the detail view. Update changes an existing record. Delete removes a record after confirmation.

The system uses PDO prepared statements for database operations, server-side validation for user input, and `htmlspecialchars()` through the `e()` helper to safely display values. It also checks IDs with `getRecordId()` and shows a “Record not found” message for invalid or missing records.

The case-specific rule for this system is: Both dates must be real YYYY-MM-DD dates and the return date must be later than the rental start.

That concludes my presentation. Thank you, and I am ready for your questions.

---

## Timing Guide

| Slide | Target time |
| --- | --- |
| Introduction | 25 seconds |
| config.php | 40 seconds |
| index.php | 35 seconds |
| create.php | 40 seconds |
| view.php | 30 seconds |
| edit.php | 35 seconds |
| delete.php | 30 seconds |
| database.sql | 35 seconds |
| README.md | 20 seconds |
| Conclusion | 30 seconds |
| **Total** | **~5 minutes 20 seconds** (trim a little as you practice) |

---

## 10 Oral-Defense Questions (with short answers)

1. **Why did you use PDO instead of mysqli?**
   - PDO gives a consistent prepared-statement API and supports named placeholders. I used prepared statements with execute() for all SQL operations to separate SQL from user input.
2. **What does `require_once 'config.php';` do?**
   - It loads config.php once so the $pdo connection and helper functions are available. `require_once` stops the script if the file is missing and prevents duplicate loading.
3. **What is the purpose of the `e()` function?**
   - It wraps `htmlspecialchars()` with `ENT_QUOTES` and UTF-8 so values from the database or user input are escaped before being printed in HTML, reducing XSS risk.
4. **How does `getRecordId()` protect the app?**
   - It uses `filter_var()` with `FILTER_VALIDATE_INT` and only accepts values greater than zero. Invalid or missing IDs become 0, so the page shows “Record not found” instead of running a bad query.
5. **Why do you use prepared statements?**
   - Prepared statements separate the SQL query from the data. The values are bound through `execute()`, which prevents SQL injection and also handles quoting safely.
6. **What is the difference between `fetch()` and `fetchAll()`?**
   - `fetch()` returns one row (used in view/edit/delete for a single record). `fetchAll()` returns all matching rows (used in index.php to list records).
7. **Why do you redirect after a successful POST?**
   - After insert/update/delete I call `header('Location: index.php')` and `exit`. This prevents duplicate submissions if the user refreshes the page (Post/Redirect/Get pattern).
8. **Why does delete use POST confirmation instead of a GET link?**
   - Deleting via GET is dangerous because links can be triggered accidentally. The form requires a POST with a confirm value, so deletion only happens on an intentional action.
9. **How do you validate the rental dates?**
   - I use `isValidDate()` which builds a DateTime with `createFromFormat('Y-m-d', ...)` and confirms it round-trips. Then I check that the return date is later than the rental start date.
10. **Why is the date comparison done as strings in this case?**
   - Because both dates are validated to strict `Y-m-d` format, lexicographic comparison (`$return_date <= $rental_start`) works correctly. The format validation guarantees consistent ordering.

---

# CASE STUDY 5 – SERVICE INFORMATION SYSTEM

**Presenter:** Geahid S. Agao  
**Course:** BS Information Technology – 3rd Year  
**Duration:** Approximately 5 minutes  
**Repo:** `CASE-STUDY-5`  
**Live reference:** [https://2450114.techxp.me/service-system/index.php](https://2450114.techxp.me/service-system/index.php)

---

## Video / Slideshow Plan

- **Slide 1 – Introduction:** Show the actual website and system title.
- **Slide 2 – `config.php`:** Highlight database connection, debug flag, and helper functions.
- **Slide 3 – `index.php`:** Highlight `require_once`, the `SELECT` query, `fetchAll()`, and the `foreach` table loop.
- **Slide 4 – `create.php`:** Highlight POST handling, `postValue()`, validation, prepared `INSERT`, and redirect.
- **Slide 5 – `view.php`:** Highlight GET id validation, prepared `SELECT`, and `fetch()`.
- **Slide 6 – `edit.php`:** Highlight loading the existing record, validation, prepared `UPDATE`, and redirect.
- **Slide 7 – `delete.php`:** Highlight the confirmation form and the prepared `DELETE`.
- **Slide 8 – `database.sql`:** Highlight `CREATE TABLE`, primary key, field types, and sample `INSERT` data.
- **Slide 9 – `README.md`:** Highlight requirements, setup, and local/hosted URLs.
- **Slide 10 – Workflow / Conclusion:** Return to the live site and summarize CRUD + validation + security.

**Editing notes:** 16:9 slides, white background, dark text, grey table borders, blue links. Use a monospaced font for code. Slow zoom on the highlighted lines. Subtitles at the bottom. Simple fades between slides.

---

## SLIDE 1 – INTRODUCTION

**ON SCREEN:** Open the live Service Information System website (https://2450114.techxp.me/service-system/index.php).

**SPEAKING SCRIPT:**

Good day, everyone. I am Geahid S. Agao, a third-year BS Information Technology student.

Today, I will present my Service Information System. This system was developed using PHP and MySQL. Its purpose is to manage service records. The main fields in this system are Service Name, Category, Fee, Available Slots.

I will explain the important PHP files, the database structure, and how the system performs create, read, update, and delete operations.

---

## SLIDE 2 – config.php

**OPEN:** `config.php`

**HIGHLIGHT:** database credentials, PDO connection, and `$debug`.

```php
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
```

**THEN HIGHLIGHT THE HELPERS:**

```php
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
```

**SPEAKING SCRIPT:**

First is `config.php`. This file connects the PHP application to the MySQL database.

The hosting settings point to the `agao2450114` database on localhost. The file also includes commented local XAMPP settings for `service_db` with the root user. This makes it easy to switch between hosting and local development.

I used PDO to connect to MySQL. `PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION` makes database errors throw exceptions, and `PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC` returns rows as associative arrays. There is also a `$debug` flag: when it is true, the page shows the real connection error; when false, it shows a generic message.

The helper functions are important. `e()` uses `htmlspecialchars()` to escape output before printing it in HTML, which helps prevent XSS. `getRecordId()` uses `filter_var()` to make sure the ID is a positive integer. `postValue()` reads and trims POST input safely. `textLength()` uses `mb_strlen()` when available so character counting works correctly for non-English text.

---

## SLIDE 3 – index.php

**OPEN:** `index.php`

**HIGHLIGHT:** the SELECT query and the table loop.

```php
require_once 'config.php';

$records = $pdo->query('SELECT id, service_name, category, fee, available_slots FROM services ORDER BY id DESC')->fetchAll();
```

**THEN HIGHLIGHT:**

```php
<?php foreach ($records as $record): ?>
    <tr>
        <td><?= e($record['id']) ?></td>
        <td><?= e($record['service_name']) ?></td>
        <td><?= e($record['category']) ?></td>
        <td><?= e($record['fee']) ?></td>
        <td><?= e($record['available_slots']) ?></td>
        <td>
            <a href="view.php?id=<?= e($record['id']) ?>">View</a> |
            <a href="edit.php?id=<?= e($record['id']) ?>">Edit</a> |
            <a href="delete.php?id=<?= e($record['id']) ?>">Delete</a>
        </td>
    </tr>
<?php endforeach; ?>
```

**SPEAKING SCRIPT:**

Next is `index.php`. This is the main page of the system.

`require_once 'config.php';` loads the database connection and helper functions. The SQL query selects the records from the `services` table and orders them by `id DESC`, so the newest record appears first. `fetchAll()` retrieves all rows into the `$records` array.

The page then checks if there are records. If none exist, it shows “No records found.” Otherwise, a `foreach` loop renders each row in an HTML table.

The table displays Service Name, Category, Fee, Available Slots, plus action links for View, Edit, and Delete. Notice that every displayed value goes through `e()`, which escapes HTML characters before output.

---

## SLIDE 4 – create.php

**OPEN:** `create.php`

**HIGHLIGHT:** POST handling and validation.

```php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $values['service_name'] = postValue('service_name');
    if ($values['service_name'] === '') {
        $errors[] = 'Service Name is required.';
    } elseif (textLength($values['service_name']) > 100) {
    // ... validation for the other fields ...
```

**THEN HIGHLIGHT:** the INSERT.

```php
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
```

**SPEAKING SCRIPT:**

The `create.php` file adds a new record.

When the request method is POST, the code reads each field using `postValue()`, which trims the input. It validates required fields and maximum lengths. The fee is validated with preg_match('/^[0-9]{1,8}(\.[0-9]{1,2})?$/', $values['fee']) which allows whole numbers or decimals with 1-2 decimal places, and caps the value at 99999999.99. Available slots uses the same whole-number pattern as other integer fields. When displaying the fee, the code uses number_format((float)$record['fee'], 2) so it always shows two decimal places.

If there are no errors, the code prepares an `INSERT INTO services` statement with named placeholders. Using a prepared statement keeps the SQL structure separate from the user input. `execute()` runs the statement with the validated values, then the page redirects back to `index.php`.

The form also uses `e()` when redisplaying values, so if validation fails the user does not lose what they typed, and the output stays safe.

---

## SLIDE 5 – view.php

**OPEN:** `view.php`

**HIGHLIGHT:** ID validation, prepared SELECT, fetch.

```php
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
```

**SPEAKING SCRIPT:**

`view.php` displays the full details of one record.

It reads the ID from `$_GET['id']` and validates it with `getRecordId()`. If the ID is missing or invalid, it stops and shows “Record not found.”

It then prepares a `SELECT` statement for the `services` table with a `:id` placeholder, executes it, and calls `fetch()` to retrieve one row. If no row is found, it shows the same not-found message.

Otherwise it displays the record fields: Service Name, Category, Fee, Available Slots. Every value is escaped with `e()` before being printed.

---

## SLIDE 6 – edit.php

**OPEN:** `edit.php`

**HIGHLIGHT:** loading the record, then UPDATE.

```php
$isPost = $_SERVER['REQUEST_METHOD'] === 'POST';
$id = getRecordId($isPost ? ($_POST['id'] ?? 0) : ($_GET['id'] ?? 0));
...
$stmt = $pdo->prepare('SELECT ... FROM services WHERE id = :id');
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();
```

**THEN HIGHLIGHT:**

```php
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
```

**SPEAKING SCRIPT:**

`edit.php` updates an existing record.

First, it determines the ID from POST when the form is submitted, or from GET when the page is first opened. It loads the existing record from the database. If the record does not exist, it shows “Record not found.”

When the form is submitted, the code validates the inputs using the same rules as `create.php`. Fee must be 0 or more with at most two decimal places; available slots must be a whole number of 0 or more.

If validation passes, it runs a prepared `UPDATE services ... WHERE id = :id` statement. The `WHERE id = :id` condition is critical because it limits the update to the selected record only. After a successful save, it redirects to `index.php`.

---

## SLIDE 7 – delete.php

**OPEN:** `delete.php`

**HIGHLIGHT:** confirmation and DELETE.

```php
// Delete only after the confirmation form is submitted with POST.
if ($isPost && isset($_POST['confirm'])) {
    $stmt = $pdo->prepare('DELETE FROM services WHERE id = :id');
    $stmt->execute(['id' => $id]);
    header('Location: index.php');
    exit;
}
```

**SPEAKING SCRIPT:**

`delete.php` removes a record safely.

It first loads the record by ID and shows a confirmation page. The confirmation page displays the key fields so the user can verify they are deleting the right record.

The actual deletion only happens when the request is POST and the `confirm` value is present. Then it prepares `DELETE FROM services WHERE id = :id` and executes it. After deletion, it redirects to the main list.

If the user clicks Cancel, no DELETE query runs and the record stays in the database.

---

## SLIDE 8 – database.sql

**OPEN:** `database.sql`

**HIGHLIGHT:** table structure and sample data.

```sql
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
```

**SPEAKING SCRIPT:**

`database.sql` defines the database structure for the system. The main table is `services`.

The `id` column is an `INT AUTO_INCREMENT PRIMARY KEY`, which gives every record a unique identifier automatically. The other columns match the system fields: `service_name`, `category`, `fee`, `available_slots`.

The file also includes `DROP TABLE IF EXISTS` so the script can be re-imported cleanly during setup. The `INSERT INTO` statements add sample records so the system can be tested immediately after import.

On hosting, the database name is `agao2450114`, so the `CREATE DATABASE` / `USE` lines are commented out. For local XAMPP setup, those lines can be uncommented to create `service_db`.

---

## SLIDE 9 – README.md

**OPEN:** `README.md`

**HIGHLIGHT:** Requirements, Setup, and Features.

**SPEAKING SCRIPT:**

The README explains how to run the project.

It requires a local PHP server with PDO MySQL support and a MySQL database. For local setup, the folder goes inside `htdocs`, then `database.sql` is imported through phpMyAdmin. The database credentials are set in `config.php`.

The local URL is `http://localhost/service-system/index.php`. The hosted version is `https://2450114.techxp.me/service-system/index.php`.

The README also summarizes the key feature: Create, list, view, edit, delete, and case-specific validation. Fee must be 0 or more with at most two decimal places and is shown with two decimals; available slots must be a whole number of 0 or more. Records are saved with PDO prepared statements, changes use POST, saved values are escaped before display, and invalid or missing IDs show "Record not found".

---

## SLIDE 10 – SYSTEM WORKFLOW AND CONCLUSION

**ON SCREEN:** Return to the live website and show the records table.

**SPEAKING SCRIPT:**

To summarize, my Service Information System demonstrates the four main CRUD operations.

Create adds a new service record. Read displays the saved records on the main page and in the detail view. Update changes an existing record. Delete removes a record after confirmation.

The system uses PDO prepared statements for database operations, server-side validation for user input, and `htmlspecialchars()` through the `e()` helper to safely display values. It also checks IDs with `getRecordId()` and shows a “Record not found” message for invalid or missing records.

The case-specific rule for this system is: Fee must be 0 or more with at most two decimal places; available slots must be a whole number of 0 or more.

That concludes my presentation. Thank you, and I am ready for your questions.

---

## Timing Guide

| Slide | Target time |
| --- | --- |
| Introduction | 25 seconds |
| config.php | 40 seconds |
| index.php | 35 seconds |
| create.php | 40 seconds |
| view.php | 30 seconds |
| edit.php | 35 seconds |
| delete.php | 30 seconds |
| database.sql | 35 seconds |
| README.md | 20 seconds |
| Conclusion | 30 seconds |
| **Total** | **~5 minutes 20 seconds** (trim a little as you practice) |

---

## 10 Oral-Defense Questions (with short answers)

1. **Why did you use PDO instead of mysqli?**
   - PDO gives a consistent prepared-statement API and supports named placeholders. I used prepared statements with execute() for all SQL operations to separate SQL from user input.
2. **What does `require_once 'config.php';` do?**
   - It loads config.php once so the $pdo connection and helper functions are available. `require_once` stops the script if the file is missing and prevents duplicate loading.
3. **What is the purpose of the `e()` function?**
   - It wraps `htmlspecialchars()` with `ENT_QUOTES` and UTF-8 so values from the database or user input are escaped before being printed in HTML, reducing XSS risk.
4. **How does `getRecordId()` protect the app?**
   - It uses `filter_var()` with `FILTER_VALIDATE_INT` and only accepts values greater than zero. Invalid or missing IDs become 0, so the page shows “Record not found” instead of running a bad query.
5. **Why do you use prepared statements?**
   - Prepared statements separate the SQL query from the data. The values are bound through `execute()`, which prevents SQL injection and also handles quoting safely.
6. **What is the difference between `fetch()` and `fetchAll()`?**
   - `fetch()` returns one row (used in view/edit/delete for a single record). `fetchAll()` returns all matching rows (used in index.php to list records).
7. **Why do you redirect after a successful POST?**
   - After insert/update/delete I call `header('Location: index.php')` and `exit`. This prevents duplicate submissions if the user refreshes the page (Post/Redirect/Get pattern).
8. **Why does delete use POST confirmation instead of a GET link?**
   - Deleting via GET is dangerous because links can be triggered accidentally. The form requires a POST with a confirm value, so deletion only happens on an intentional action.
9. **How do you validate the fee?**
   - I use `preg_match('/^[0-9]{1,8}(\.[0-9]{1,2})?$/', $values['fee'])` so the fee is a non-negative number with at most two decimal places and within a safe range.
10. **Why do you use `number_format()` when displaying the fee?**
   - The fee is stored as DECIMAL(10,2). `number_format((float)$record['fee'], 2)` ensures it is always shown with two decimal places, like 150.50 instead of 150.5.

---

# General Delivery Notes (for all 5)

- Practice once with a timer. Aim for 4:45–5:10; trim the README slide if you run long.
- Use the real live site for Slide 1 and Slide 10. Use your local code editor for Slides 2–9.
- Zoom in on the exact lines while you talk. Do not scroll fast.
- Keep the subtitle text short (one or two lines) and synchronized with your voice.
- If asked about the hosting password visible in `config.php`, answer honestly: it is the deployed hosting config in your repo; for local demo you switch to the commented XAMPP settings, and in a real production project credentials should be kept out of public source.
- If asked why `$debug` is `true` in some files, say it was useful during deployment/debugging and should be turned off after fixing issues (CS1 already has it off).
- Be ready to run the app locally: Apache + MySQL on, import `database.sql`, confirm `config.php`, open the localhost URL.