# Video Scripts & AI Prompts — Case Studies 1–5

**Student:** Geahid S. Agao  
**Course:** BS Information Technology – 3rd Year  
**Goal:** 5-minute code-defense video per case study, with subtitles.

Use this with an AI video tool (HeyGen, Synthesia, D-ID, InVideo AI, CapCut, Canva, or similar). Each case study has its own script — **do not reuse the same script for all case studies**.

---

## How to use this

### Option A — Best result (screen-record, closest to your teacher's format)
1. Open the slide deck for the case study (from the `slides/` folder or the live link).
2. Press **F** for fullscreen. The subtitle/caption is already on each slide.
3. Record your screen + voice with OBS / CapCut / Windows Game Bar.
4. Read the script below for that case study. Press **→** to go to the next slide.
5. Export as MP4 (1080p, 16:9).

### Option B — AI avatar/presenter video (HeyGen / Synthesia / D-ID)
1. Create a new video project (16:9, 1920x1080).
2. Upload the slide images or use the slide deck as background (or screen-record the slides as a silent video).
3. Paste the **full narration script** for that case study as the voiceover script.
4. Turn on subtitles/captions. Use the per-slide subtitle lines below.
5. Choose a clear English voice (neutral/professional). Pace: calm, ~130 words/min.
6. Export as MP4.

### Option C — AI video editor (InVideo AI / CapCut AI / VEED)
1. Start a new project from script.
2. Paste the master prompt + the case-study script below.
3. Upload your slide screenshots / screen recording as media.
4. Enable auto-subtitles.
5. Export as MP4.

---

## Master Prompt (copy/paste into an AI video tool)

```text
Create a 5-minute educational code-defense presentation video (16:9, 1080p).

Presenter/topic: A BS Information Technology 3rd-year student named Geahid S. Agao presenting a PHP + MySQL CRUD case study project.
Tone: clear, professional, student code-defense style. Not cinematic. No dramatic music.
Visual style: clean white background slides with dark text, grey table borders, blue links, and readable monospace code blocks. Looks like a real programming defense.
Audio: clear narration, calm pace, neutral English voice.
Subtitles: ON. Show accurate subtitles at the bottom of the screen (large, readable, white text with dark background).
Structure: 10 slides in order — Introduction, config.php, index.php, create.php, view.php, edit.php, delete.php, database.sql, README.md, Conclusion.
Important: Show the actual code snippets and highlight the lines being explained. Do not invent code. Do not use generic stock footage. Keep the focus on the code and the website.
```

---

# CASE STUDY 1 — EQUIPMENT INFORMATION SYSTEM

**Repo:** `CASE-STUDY-1`  
**Live site:** https://2450114.techxp.me/equipment-system/index.php  
**Slide deck file:** `slides/case-study-1-equipment-system.html`

## Case-specific AI prompt (paste this for Case Study 1)

```text
Make a 5-minute code-defense presentation video for: Case Study 1 — Equipment Information System.
Student presenter name: Geahid S. Agao (BSIT 3rd Year).
Project: Equipment Information System (PHP + MySQL CRUD system).
Live website to show in intro/conclusion: https://2450114.techxp.me/equipment-system/index.php

Video format:
- 16:9, 1080p, 5 minutes
- Clean white slide background, dark text, grey borders, blue links
- Monospace code blocks
- Bottom subtitles ON (large readable captions)
- Calm professional narration voice
- No stock footage, no dramatic effects

Slides (in order):
1. Slide 1 — Introduction (show live website)
2. Slide 2 — config.php (database connection & helpers)
3. Slide 3 — index.php (list records / READ)
4. Slide 4 — create.php (add record / CREATE)
5. Slide 5 — view.php (view one record / READ)
6. Slide 6 — edit.php (update record / UPDATE)
7. Slide 7 — delete.php (delete record / DELETE)
8. Slide 8 — database.sql (schema & sample data)
9. Slide 9 — README.md (setup & documentation)
10. Slide 10 — Workflow & Conclusion

Use the following narration script exactly (case-study-specific). Do not mix it with other case studies.
```

## Full narration script (Case Study 1)

```text
[Slide 1 — Introduction (show live website)]
Good day, everyone. I am Geahid S. Agao, a third-year BS Information Technology student. Today I will present my Equipment Information System, a PHP and MySQL project for managing equipment records such as equipment name, brand, storage location, and quantity. I will walk through the actual code and explain how each file handles CRUD operations.

[Slide 2 — config.php (database connection & helpers)]
This is config.php. It connects the system to MySQL using PDO. For hosting it uses the agao2450114 database on localhost, and the local XAMPP settings for equipment_db are commented below for easy switching. I set PDO to throw exceptions and return associative arrays. The debug flag controls whether real connection errors are shown. The helper functions are: e() to escape HTML output, getRecordId() to accept only positive integer IDs, postValue() to trim POST input, and textLength() to count characters safely.

[Slide 3 — index.php (list records / READ)]
This is index.php, the main equipment list page. It loads config.php, then runs a SELECT query on the equipment table ordered by id DESC so the newest equipment record appears first. fetchAll() gets all rows. The foreach loop renders each record in a table showing ID, Equipment Name, Brand, Storage Location, and Quantity, plus View, Edit, and Delete links. Every value is printed through e() to prevent unsafe HTML output.

[Slide 4 — create.php (add record / CREATE)]
This is create.php, which adds a new equipment record. When the form is submitted with POST, postValue() reads and trims the equipment name, brand, storage location, and quantity. The code checks required fields and maximum lengths. For quantity, it uses preg_match to allow only whole numbers 0 or more, and it rejects values that are too large for an INT. If validation passes, it runs a prepared INSERT into the equipment table and redirects back to index.php.

[Slide 5 — view.php (view one record / READ)]
This is view.php. It reads the equipment ID from the URL using GET, then validates it with getRecordId(). If the ID is missing or invalid, it shows “Record not found.” It prepares a SELECT query for one equipment row, executes it, and uses fetch() to get that single record. If found, it displays the equipment name, brand, storage location, and quantity safely using e().

[Slide 6 — edit.php (update record / UPDATE)]
This is edit.php. It loads the selected equipment record first, using the ID from GET on page load or from POST on submit. The existing values are placed in the form. After submission, it applies the same validation rules as create.php, including the whole-number quantity check. If everything is valid, it runs a prepared UPDATE on the equipment table with WHERE id = :id so only that one equipment record is changed, then redirects to index.php.

[Slide 7 — delete.php (delete record / DELETE)]
This is delete.php. It first loads the selected equipment record and shows a confirmation page with the equipment name and storage location. The record is only deleted when the form is submitted by POST and the confirm button is pressed. Then it runs a prepared DELETE FROM equipment WHERE id = :id. If the user clicks Cancel, no delete query runs.

[Slide 8 — database.sql (schema & sample data)]
This is database.sql for the Equipment Information System. It creates the equipment table with id as an INT AUTO_INCREMENT PRIMARY KEY. The fields are equipment_name, brand, storage_location, and quantity. DROP TABLE IF EXISTS makes re-importing clean. The sample data inserts three items: a Digital Multimeter, an Oscilloscope, and a Soldering Station. On hosting the agao2450114 database is used; the CREATE DATABASE lines are for local XAMPP setup.

[Slide 9 — README.md (setup & documentation)]
This is README.md. It explains how to run the Equipment Information System: place the folder in htdocs, start Apache and MySQL, import database.sql in phpMyAdmin, and check config.php credentials. The local URL is localhost/equipment-system/index.php and the hosted URL is 2450114.techxp.me/equipment-system. The key feature note is that quantity must be a whole number of 0 or more and invalid IDs show Record not found.

[Slide 10 — Workflow & Conclusion]
To conclude, the Equipment Information System completes CRUD for equipment records: Create adds equipment, Read lists and views it, Update edits it, and Delete removes it after confirmation. It uses PDO prepared statements, server-side validation, htmlspecialchars through e(), and ID validation through getRecordId(). The case rule is that quantity must be a whole number zero or more. Thank you, I am ready for questions.

```

## Per-slide subtitles (copy/paste into subtitle editor)

**Slide 1 — Introduction (show live website)**

> Good day, everyone. I am Geahid S. Agao, a third-year BS Information Technology student. Today I will present my Equipment Information System, a PHP and MySQL project for managing equipment records such as equipment name, brand, storage location, and quantity. I will walk through the actual code and explain how each file handles CRUD operations.

**Slide 2 — config.php (database connection & helpers)**

> This is config.php. It connects the system to MySQL using PDO. For hosting it uses the agao2450114 database on localhost, and the local XAMPP settings for equipment_db are commented below for easy switching. I set PDO to throw exceptions and return associative arrays. The debug flag controls whether real connection errors are shown. The helper functions are: e() to escape HTML output, getRecordId() to accept only positive integer IDs, postValue() to trim POST input, and textLength() to count characters safely.

**Slide 3 — index.php (list records / READ)**

> This is index.php, the main equipment list page. It loads config.php, then runs a SELECT query on the equipment table ordered by id DESC so the newest equipment record appears first. fetchAll() gets all rows. The foreach loop renders each record in a table showing ID, Equipment Name, Brand, Storage Location, and Quantity, plus View, Edit, and Delete links. Every value is printed through e() to prevent unsafe HTML output.

**Slide 4 — create.php (add record / CREATE)**

> This is create.php, which adds a new equipment record. When the form is submitted with POST, postValue() reads and trims the equipment name, brand, storage location, and quantity. The code checks required fields and maximum lengths. For quantity, it uses preg_match to allow only whole numbers 0 or more, and it rejects values that are too large for an INT. If validation passes, it runs a prepared INSERT into the equipment table and redirects back to index.php.

**Slide 5 — view.php (view one record / READ)**

> This is view.php. It reads the equipment ID from the URL using GET, then validates it with getRecordId(). If the ID is missing or invalid, it shows “Record not found.” It prepares a SELECT query for one equipment row, executes it, and uses fetch() to get that single record. If found, it displays the equipment name, brand, storage location, and quantity safely using e().

**Slide 6 — edit.php (update record / UPDATE)**

> This is edit.php. It loads the selected equipment record first, using the ID from GET on page load or from POST on submit. The existing values are placed in the form. After submission, it applies the same validation rules as create.php, including the whole-number quantity check. If everything is valid, it runs a prepared UPDATE on the equipment table with WHERE id = :id so only that one equipment record is changed, then redirects to index.php.

**Slide 7 — delete.php (delete record / DELETE)**

> This is delete.php. It first loads the selected equipment record and shows a confirmation page with the equipment name and storage location. The record is only deleted when the form is submitted by POST and the confirm button is pressed. Then it runs a prepared DELETE FROM equipment WHERE id = :id. If the user clicks Cancel, no delete query runs.

**Slide 8 — database.sql (schema & sample data)**

> This is database.sql for the Equipment Information System. It creates the equipment table with id as an INT AUTO_INCREMENT PRIMARY KEY. The fields are equipment_name, brand, storage_location, and quantity. DROP TABLE IF EXISTS makes re-importing clean. The sample data inserts three items: a Digital Multimeter, an Oscilloscope, and a Soldering Station. On hosting the agao2450114 database is used; the CREATE DATABASE lines are for local XAMPP setup.

**Slide 9 — README.md (setup & documentation)**

> This is README.md. It explains how to run the Equipment Information System: place the folder in htdocs, start Apache and MySQL, import database.sql in phpMyAdmin, and check config.php credentials. The local URL is localhost/equipment-system/index.php and the hosted URL is 2450114.techxp.me/equipment-system. The key feature note is that quantity must be a whole number of 0 or more and invalid IDs show Record not found.

**Slide 10 — Workflow & Conclusion**

> To conclude, the Equipment Information System completes CRUD for equipment records: Create adds equipment, Read lists and views it, Update edits it, and Delete removes it after confirmation. It uses PDO prepared statements, server-side validation, htmlspecialchars through e(), and ID validation through getRecordId(). The case rule is that quantity must be a whole number zero or more. Thank you, I am ready for questions.

---

# CASE STUDY 2 — ACTIVITY REGISTRATION INFORMATION SYSTEM

**Repo:** `CASE-STUDY-2`  
**Live site:** https://2450114.techxp.me/activity-registration-system/index.php  
**Slide deck file:** `slides/case-study-2-activity-registration-system.html`

## Case-specific AI prompt (paste this for Case Study 2)

```text
Make a 5-minute code-defense presentation video for: Case Study 2 — Activity Registration Information System.
Student presenter name: Geahid S. Agao (BSIT 3rd Year).
Project: Activity Registration Information System (PHP + MySQL CRUD system).
Live website to show in intro/conclusion: https://2450114.techxp.me/activity-registration-system/index.php

Video format:
- 16:9, 1080p, 5 minutes
- Clean white slide background, dark text, grey borders, blue links
- Monospace code blocks
- Bottom subtitles ON (large readable captions)
- Calm professional narration voice
- No stock footage, no dramatic effects

Slides (in order):
1. Slide 1 — Introduction (show live website)
2. Slide 2 — config.php (database connection & helpers)
3. Slide 3 — index.php (list records / READ)
4. Slide 4 — create.php (add record / CREATE)
5. Slide 5 — view.php (view one record / READ)
6. Slide 6 — edit.php (update record / UPDATE)
7. Slide 7 — delete.php (delete record / DELETE)
8. Slide 8 — database.sql (schema & sample data)
9. Slide 9 — README.md (setup & documentation)
10. Slide 10 — Workflow & Conclusion

Use the following narration script exactly (case-study-specific). Do not mix it with other case studies.
```

## Full narration script (Case Study 2)

```text
[Slide 1 — Introduction (show live website)]
Good day, everyone. I am Geahid S. Agao, a third-year BS Information Technology student. Today I will present my Activity Registration Information System, a PHP and MySQL project for managing registration records. Each record stores a registration number, participant name, activity name, event period, and status. I will explain how the code performs CRUD operations.

[Slide 2 — config.php (database connection & helpers)]
This is config.php. It creates the PDO connection to MySQL. The hosting setup uses the agao2450114 database, while the local XAMPP option for activity_registration_db is commented out. PDO is configured with ERRMODE_EXCEPTION and FETCH_ASSOC. The debug flag controls error visibility. The helpers are e() for safe HTML output, getRecordId() for positive integer IDs, postValue() for trimmed POST values, and textLength() for proper character length checks.

[Slide 3 — index.php (list records / READ)]
This is index.php, the main registration list. It includes config.php and selects all rows from the registrations table ordered by id DESC. fetchAll() returns the records, and foreach displays them in a table. The columns are Registration Number, Participant Name, Activity Name, Event Period, and Status. Each row has View, Edit, and Delete links, and all displayed values use e().

[Slide 4 — create.php (add record / CREATE)]
This is create.php. It handles new activity registration records. On POST, it reads and validates registration number, participant name, activity name, event period, and status. Required fields and max lengths are checked. The important case rule is status: it must be either Registered or Withdrawn, validated with in_array. If valid, the code inserts the record into registrations using a prepared statement and redirects to index.php.

[Slide 5 — view.php (view one record / READ)]
This is view.php. It gets the registration ID from GET and validates it with getRecordId(). If the ID is bad or the record does not exist, it shows Record not found. If found, it fetches one registration row with a prepared SELECT and displays the registration number, participant name, activity name, event period, and status using e().

[Slide 6 — edit.php (update record / UPDATE)]
This is edit.php. It loads the existing registration record, then shows it in the form. When submitted, it validates the same fields as create.php. The status rule still applies: only Registered or Withdrawn are accepted. This means withdrawing changes the status but keeps the registration record. After validation, it runs a prepared UPDATE with WHERE id = :id and redirects to index.php.

[Slide 7 — delete.php (delete record / DELETE)]
This is delete.php. It loads the selected registration and asks for confirmation, showing the participant name and activity name. Deletion happens only on a POST request with confirm. It then executes a prepared DELETE from registrations by ID. Cancel leaves the record untouched.

[Slide 8 — database.sql (schema & sample data)]
This is database.sql for the Activity Registration Information System. The registrations table uses an AUTO_INCREMENT primary key id and stores registration_number, participant_name, activity_name, event_period, and status. The sample records include Casey Ramos, Morgan Lee, and Taylor Cruz, with one Withdrawn example to show the status rule. DROP TABLE IF EXISTS supports clean re-import.

[Slide 9 — README.md (setup & documentation)]
This is README.md. It gives the setup steps for XAMPP and phpMyAdmin, the local and hosted URLs, and the feature summary. The important feature is that status must be Registered or Withdrawn, and withdrawing changes status while keeping the record. It also notes prepared statements, POST changes, escaped output, and Record not found for invalid IDs.

[Slide 10 — Workflow & Conclusion]
To conclude, the Activity Registration Information System manages registration records with full CRUD. Create adds a registration, Read lists and views it, Update can change details or withdraw it, and Delete removes it only after confirmation. The case-specific rule is the status field: Registered or Withdrawn only. Thank you, I am ready for questions.

```

## Per-slide subtitles (copy/paste into subtitle editor)

**Slide 1 — Introduction (show live website)**

> Good day, everyone. I am Geahid S. Agao, a third-year BS Information Technology student. Today I will present my Activity Registration Information System, a PHP and MySQL project for managing registration records. Each record stores a registration number, participant name, activity name, event period, and status. I will explain how the code performs CRUD operations.

**Slide 2 — config.php (database connection & helpers)**

> This is config.php. It creates the PDO connection to MySQL. The hosting setup uses the agao2450114 database, while the local XAMPP option for activity_registration_db is commented out. PDO is configured with ERRMODE_EXCEPTION and FETCH_ASSOC. The debug flag controls error visibility. The helpers are e() for safe HTML output, getRecordId() for positive integer IDs, postValue() for trimmed POST values, and textLength() for proper character length checks.

**Slide 3 — index.php (list records / READ)**

> This is index.php, the main registration list. It includes config.php and selects all rows from the registrations table ordered by id DESC. fetchAll() returns the records, and foreach displays them in a table. The columns are Registration Number, Participant Name, Activity Name, Event Period, and Status. Each row has View, Edit, and Delete links, and all displayed values use e().

**Slide 4 — create.php (add record / CREATE)**

> This is create.php. It handles new activity registration records. On POST, it reads and validates registration number, participant name, activity name, event period, and status. Required fields and max lengths are checked. The important case rule is status: it must be either Registered or Withdrawn, validated with in_array. If valid, the code inserts the record into registrations using a prepared statement and redirects to index.php.

**Slide 5 — view.php (view one record / READ)**

> This is view.php. It gets the registration ID from GET and validates it with getRecordId(). If the ID is bad or the record does not exist, it shows Record not found. If found, it fetches one registration row with a prepared SELECT and displays the registration number, participant name, activity name, event period, and status using e().

**Slide 6 — edit.php (update record / UPDATE)**

> This is edit.php. It loads the existing registration record, then shows it in the form. When submitted, it validates the same fields as create.php. The status rule still applies: only Registered or Withdrawn are accepted. This means withdrawing changes the status but keeps the registration record. After validation, it runs a prepared UPDATE with WHERE id = :id and redirects to index.php.

**Slide 7 — delete.php (delete record / DELETE)**

> This is delete.php. It loads the selected registration and asks for confirmation, showing the participant name and activity name. Deletion happens only on a POST request with confirm. It then executes a prepared DELETE from registrations by ID. Cancel leaves the record untouched.

**Slide 8 — database.sql (schema & sample data)**

> This is database.sql for the Activity Registration Information System. The registrations table uses an AUTO_INCREMENT primary key id and stores registration_number, participant_name, activity_name, event_period, and status. The sample records include Casey Ramos, Morgan Lee, and Taylor Cruz, with one Withdrawn example to show the status rule. DROP TABLE IF EXISTS supports clean re-import.

**Slide 9 — README.md (setup & documentation)**

> This is README.md. It gives the setup steps for XAMPP and phpMyAdmin, the local and hosted URLs, and the feature summary. The important feature is that status must be Registered or Withdrawn, and withdrawing changes status while keeping the record. It also notes prepared statements, POST changes, escaped output, and Record not found for invalid IDs.

**Slide 10 — Workflow & Conclusion**

> To conclude, the Activity Registration Information System manages registration records with full CRUD. Create adds a registration, Read lists and views it, Update can change details or withdraw it, and Delete removes it only after confirmation. The case-specific rule is the status field: Registered or Withdrawn only. Thank you, I am ready for questions.

---

# CASE STUDY 3 — EMPLOYEE INFORMATION SYSTEM

**Repo:** `CASE-STUDY-3`  
**Live site:** https://2450114.techxp.me/employee-system/index.php  
**Slide deck file:** `slides/case-study-3-employee-system.html`

## Case-specific AI prompt (paste this for Case Study 3)

```text
Make a 5-minute code-defense presentation video for: Case Study 3 — Employee Information System.
Student presenter name: Geahid S. Agao (BSIT 3rd Year).
Project: Employee Information System (PHP + MySQL CRUD system).
Live website to show in intro/conclusion: https://2450114.techxp.me/employee-system/index.php

Video format:
- 16:9, 1080p, 5 minutes
- Clean white slide background, dark text, grey borders, blue links
- Monospace code blocks
- Bottom subtitles ON (large readable captions)
- Calm professional narration voice
- No stock footage, no dramatic effects

Slides (in order):
1. Slide 1 — Introduction (show live website)
2. Slide 2 — config.php (database connection & helpers)
3. Slide 3 — index.php (list records / READ)
4. Slide 4 — create.php (add record / CREATE)
5. Slide 5 — view.php (view one record / READ)
6. Slide 6 — edit.php (update record / UPDATE)
7. Slide 7 — delete.php (delete record / DELETE)
8. Slide 8 — database.sql (schema & sample data)
9. Slide 9 — README.md (setup & documentation)
10. Slide 10 — Workflow & Conclusion

Use the following narration script exactly (case-study-specific). Do not mix it with other case studies.
```

## Full narration script (Case Study 3)

```text
[Slide 1 — Introduction (show live website)]
Good day, everyone. I am Geahid S. Agao, a third-year BS Information Technology student. Today I will present my Employee Information System, built with PHP and MySQL. It manages employee records containing employee number, full name, email, department, and shift number. I will explain how the code implements CRUD and validation.

[Slide 2 — config.php (database connection & helpers)]
This is config.php. It connects to MySQL through PDO using the hosting database agao2450114, with local XAMPP employee_db settings commented for local use. PDO is set to throw exceptions and fetch associative arrays. The debug flag controls error detail. Helper functions include e() for escaping HTML output, getRecordId() for validating IDs, postValue() for trimming POST data, and textLength() for character length checks.

[Slide 3 — index.php (list records / READ)]
This is index.php. It loads config.php and queries the employees table, ordering records by id DESC. fetchAll() retrieves the rows and foreach displays them in the HTML table. The table shows Employee Number, Full Name, Email, Department, and Shift Number, with View, Edit, and Delete actions. All output is escaped with e().

[Slide 4 — create.php (add record / CREATE)]
This is create.php. It adds a new employee record. On POST, it validates employee number, full name, email, department, and shift number. The case-specific checks are important here: email is validated with filter_var using FILTER_VALIDATE_EMAIL, and shift number must be one of 1, 2, 3, or 4 using in_array. If valid, it inserts into the employees table with a prepared statement and redirects to index.php.

[Slide 5 — view.php (view one record / READ)]
This is view.php. It validates the employee ID from GET using getRecordId(). If the ID is invalid or no record exists, it returns Record not found. Otherwise it prepares a SELECT for one employee, fetches the row, and displays the employee number, full name, email, department, and shift number safely with e().

[Slide 6 — edit.php (update record / UPDATE)]
This is edit.php. It loads the existing employee record by ID, then repopulates the form. On submit, it validates all fields again. The email must pass FILTER_VALIDATE_EMAIL, and the shift number must stay within 1 to 4. The shift field uses a select dropdown in the form. After successful validation, it runs a prepared UPDATE on employees with WHERE id = :id and redirects to index.php.

[Slide 7 — delete.php (delete record / DELETE)]
This is delete.php. It shows a confirmation page for the selected employee, displaying employee number and full name. The delete only happens after a POST confirm action. It then executes a prepared DELETE FROM employees WHERE id = :id. Cancel keeps the employee record.

[Slide 8 — database.sql (schema & sample data)]
This is database.sql for the Employee Information System. The employees table has an AUTO_INCREMENT primary key and columns for employee_number, full_name, email, department, and shift_number. Sample data includes Jordan Garcia, Riley Santos, and Alex Morgan. The SQL also includes DROP TABLE IF EXISTS for clean setup and notes for hosting versus local XAMPP import.

[Slide 9 — README.md (setup & documentation)]
This is README.md. It documents requirements, setup, local URL, hosted URL, and features. The key feature is the case validation: email is checked with filter_var(FILTER_VALIDATE_EMAIL) and shift number must be 1, 2, 3, or 4. It also mentions prepared statements, POST changes, escaped output, and Record not found handling.

[Slide 10 — Workflow & Conclusion]
To conclude, the Employee Information System demonstrates CRUD for employee records. Create adds employees, Read lists and shows details, Update edits records, and Delete removes them after confirmation. The case-specific rules are valid email format and shift numbers limited to 1 through 4. Thank you, I am ready for questions.

```

## Per-slide subtitles (copy/paste into subtitle editor)

**Slide 1 — Introduction (show live website)**

> Good day, everyone. I am Geahid S. Agao, a third-year BS Information Technology student. Today I will present my Employee Information System, built with PHP and MySQL. It manages employee records containing employee number, full name, email, department, and shift number. I will explain how the code implements CRUD and validation.

**Slide 2 — config.php (database connection & helpers)**

> This is config.php. It connects to MySQL through PDO using the hosting database agao2450114, with local XAMPP employee_db settings commented for local use. PDO is set to throw exceptions and fetch associative arrays. The debug flag controls error detail. Helper functions include e() for escaping HTML output, getRecordId() for validating IDs, postValue() for trimming POST data, and textLength() for character length checks.

**Slide 3 — index.php (list records / READ)**

> This is index.php. It loads config.php and queries the employees table, ordering records by id DESC. fetchAll() retrieves the rows and foreach displays them in the HTML table. The table shows Employee Number, Full Name, Email, Department, and Shift Number, with View, Edit, and Delete actions. All output is escaped with e().

**Slide 4 — create.php (add record / CREATE)**

> This is create.php. It adds a new employee record. On POST, it validates employee number, full name, email, department, and shift number. The case-specific checks are important here: email is validated with filter_var using FILTER_VALIDATE_EMAIL, and shift number must be one of 1, 2, 3, or 4 using in_array. If valid, it inserts into the employees table with a prepared statement and redirects to index.php.

**Slide 5 — view.php (view one record / READ)**

> This is view.php. It validates the employee ID from GET using getRecordId(). If the ID is invalid or no record exists, it returns Record not found. Otherwise it prepares a SELECT for one employee, fetches the row, and displays the employee number, full name, email, department, and shift number safely with e().

**Slide 6 — edit.php (update record / UPDATE)**

> This is edit.php. It loads the existing employee record by ID, then repopulates the form. On submit, it validates all fields again. The email must pass FILTER_VALIDATE_EMAIL, and the shift number must stay within 1 to 4. The shift field uses a select dropdown in the form. After successful validation, it runs a prepared UPDATE on employees with WHERE id = :id and redirects to index.php.

**Slide 7 — delete.php (delete record / DELETE)**

> This is delete.php. It shows a confirmation page for the selected employee, displaying employee number and full name. The delete only happens after a POST confirm action. It then executes a prepared DELETE FROM employees WHERE id = :id. Cancel keeps the employee record.

**Slide 8 — database.sql (schema & sample data)**

> This is database.sql for the Employee Information System. The employees table has an AUTO_INCREMENT primary key and columns for employee_number, full_name, email, department, and shift_number. Sample data includes Jordan Garcia, Riley Santos, and Alex Morgan. The SQL also includes DROP TABLE IF EXISTS for clean setup and notes for hosting versus local XAMPP import.

**Slide 9 — README.md (setup & documentation)**

> This is README.md. It documents requirements, setup, local URL, hosted URL, and features. The key feature is the case validation: email is checked with filter_var(FILTER_VALIDATE_EMAIL) and shift number must be 1, 2, 3, or 4. It also mentions prepared statements, POST changes, escaped output, and Record not found handling.

**Slide 10 — Workflow & Conclusion**

> To conclude, the Employee Information System demonstrates CRUD for employee records. Create adds employees, Read lists and shows details, Update edits records, and Delete removes them after confirmation. The case-specific rules are valid email format and shift numbers limited to 1 through 4. Thank you, I am ready for questions.

---

# CASE STUDY 4 — VEHICLE RENTAL INFORMATION SYSTEM

**Repo:** `CASE-STUDY-4`  
**Live site:** https://2450114.techxp.me/vehicle-rental-system/index.php  
**Slide deck file:** `slides/case-study-4-vehicle-rental-system.html`

## Case-specific AI prompt (paste this for Case Study 4)

```text
Make a 5-minute code-defense presentation video for: Case Study 4 — Vehicle Rental Information System.
Student presenter name: Geahid S. Agao (BSIT 3rd Year).
Project: Vehicle Rental Information System (PHP + MySQL CRUD system).
Live website to show in intro/conclusion: https://2450114.techxp.me/vehicle-rental-system/index.php

Video format:
- 16:9, 1080p, 5 minutes
- Clean white slide background, dark text, grey borders, blue links
- Monospace code blocks
- Bottom subtitles ON (large readable captions)
- Calm professional narration voice
- No stock footage, no dramatic effects

Slides (in order):
1. Slide 1 — Introduction (show live website)
2. Slide 2 — config.php (database connection & helpers)
3. Slide 3 — index.php (list records / READ)
4. Slide 4 — create.php (add record / CREATE)
5. Slide 5 — view.php (view one record / READ)
6. Slide 6 — edit.php (update record / UPDATE)
7. Slide 7 — delete.php (delete record / DELETE)
8. Slide 8 — database.sql (schema & sample data)
9. Slide 9 — README.md (setup & documentation)
10. Slide 10 — Workflow & Conclusion

Use the following narration script exactly (case-study-specific). Do not mix it with other case studies.
```

## Full narration script (Case Study 4)

```text
[Slide 1 — Introduction (show live website)]
Good day, everyone. I am Geahid S. Agao, a third-year BS Information Technology student. Today I will present my Vehicle Rental Information System, built with PHP and MySQL. It manages rental records including customer name, vehicle plate, rental start date, and return date. I will explain the actual code and how it performs CRUD operations.

[Slide 2 — config.php (database connection & helpers)]
This is config.php. It connects the app to MySQL using PDO. The hosting config uses the agao2450114 database, and the local XAMPP vehicle_rental_db settings are commented below. PDO uses ERRMODE_EXCEPTION and FETCH_ASSOC. The helper functions are e() for safe output, getRecordId() for valid positive IDs, postValue() for trimmed POST input, and textLength() for length checks. This case also adds isValidDate(), which checks that a date is a real YYYY-MM-DD value.

[Slide 3 — index.php (list records / READ)]
This is index.php, the rental list page. It loads config.php and selects all rentals ordered by id DESC so the newest rental appears first. fetchAll() gets the rows and foreach displays them in the table. The columns are Customer Name, Vehicle Plate, Rental Start, Return Date, and Actions. Each row has View, Edit, and Delete links. Values are escaped with e() before output.

[Slide 4 — create.php (add record / CREATE)]
This is create.php. It adds a new vehicle rental record. On POST, it validates customer name, vehicle plate, rental start, and return date. The case-specific rule is date validation: both dates must be real YYYY-MM-DD dates using isValidDate(), and the return date must be later than the rental start date. If valid, it inserts the rental into the rentals table with a prepared statement and redirects to index.php.

[Slide 5 — view.php (view one record / READ)]
This is view.php. It takes the rental ID from GET and validates it with getRecordId(). If the ID is invalid or the record is missing, it shows Record not found. Otherwise it prepares a SELECT for one rental, fetches it, and displays customer name, vehicle plate, rental start, and return date. All values are escaped with e().

[Slide 6 — edit.php (update record / UPDATE)]
This is edit.php. It loads the existing rental record first, then allows updates. On POST, it validates the same fields as create.php. It checks that rental_start and return_date are real dates and that return_date is later than rental_start. If the data is valid, it runs a prepared UPDATE on rentals with WHERE id = :id so only the selected rental is changed, then redirects to index.php.

[Slide 7 — delete.php (delete record / DELETE)]
This is delete.php. It loads the selected rental and shows a confirmation page with the customer name, vehicle plate, rental start, and return date. Deletion happens only after a POST confirm action. Then it runs a prepared DELETE FROM rentals WHERE id = :id. Cancel leaves the rental record in the database.

[Slide 8 — database.sql (schema & sample data)]
This is database.sql for the Vehicle Rental Information System. The rentals table has an AUTO_INCREMENT primary key and four fields: customer_name, vehicle_plate, rental_start, and return_date. The date columns use the DATE type. Sample records include Avery Tan, Sam Reyes, and Jamie Cruz. DROP TABLE IF EXISTS makes the script safe to re-import.

[Slide 9 — README.md (setup & documentation)]
This is README.md. It explains the local XAMPP setup, phpMyAdmin import, config.php credentials, and the local and hosted URLs. The hosted URL is 2450114.techxp.me/vehicle-rental-system. The feature note highlights the case rule: both dates must be real YYYY-MM-DD dates and the return date must be later than the rental start.

[Slide 10 — Workflow & Conclusion]
To conclude, the Vehicle Rental Information System demonstrates CRUD for rental records. Create adds a rental, Read lists and shows details, Update changes a rental, and Delete removes it after confirmation. It uses PDO prepared statements, safe output with e(), ID checks with getRecordId(), and case-specific date validation with isValidDate(). Thank you, I am ready for questions.

```

## Per-slide subtitles (copy/paste into subtitle editor)

**Slide 1 — Introduction (show live website)**

> Good day, everyone. I am Geahid S. Agao, a third-year BS Information Technology student. Today I will present my Vehicle Rental Information System, built with PHP and MySQL. It manages rental records including customer name, vehicle plate, rental start date, and return date. I will explain the actual code and how it performs CRUD operations.

**Slide 2 — config.php (database connection & helpers)**

> This is config.php. It connects the app to MySQL using PDO. The hosting config uses the agao2450114 database, and the local XAMPP vehicle_rental_db settings are commented below. PDO uses ERRMODE_EXCEPTION and FETCH_ASSOC. The helper functions are e() for safe output, getRecordId() for valid positive IDs, postValue() for trimmed POST input, and textLength() for length checks. This case also adds isValidDate(), which checks that a date is a real YYYY-MM-DD value.

**Slide 3 — index.php (list records / READ)**

> This is index.php, the rental list page. It loads config.php and selects all rentals ordered by id DESC so the newest rental appears first. fetchAll() gets the rows and foreach displays them in the table. The columns are Customer Name, Vehicle Plate, Rental Start, Return Date, and Actions. Each row has View, Edit, and Delete links. Values are escaped with e() before output.

**Slide 4 — create.php (add record / CREATE)**

> This is create.php. It adds a new vehicle rental record. On POST, it validates customer name, vehicle plate, rental start, and return date. The case-specific rule is date validation: both dates must be real YYYY-MM-DD dates using isValidDate(), and the return date must be later than the rental start date. If valid, it inserts the rental into the rentals table with a prepared statement and redirects to index.php.

**Slide 5 — view.php (view one record / READ)**

> This is view.php. It takes the rental ID from GET and validates it with getRecordId(). If the ID is invalid or the record is missing, it shows Record not found. Otherwise it prepares a SELECT for one rental, fetches it, and displays customer name, vehicle plate, rental start, and return date. All values are escaped with e().

**Slide 6 — edit.php (update record / UPDATE)**

> This is edit.php. It loads the existing rental record first, then allows updates. On POST, it validates the same fields as create.php. It checks that rental_start and return_date are real dates and that return_date is later than rental_start. If the data is valid, it runs a prepared UPDATE on rentals with WHERE id = :id so only the selected rental is changed, then redirects to index.php.

**Slide 7 — delete.php (delete record / DELETE)**

> This is delete.php. It loads the selected rental and shows a confirmation page with the customer name, vehicle plate, rental start, and return date. Deletion happens only after a POST confirm action. Then it runs a prepared DELETE FROM rentals WHERE id = :id. Cancel leaves the rental record in the database.

**Slide 8 — database.sql (schema & sample data)**

> This is database.sql for the Vehicle Rental Information System. The rentals table has an AUTO_INCREMENT primary key and four fields: customer_name, vehicle_plate, rental_start, and return_date. The date columns use the DATE type. Sample records include Avery Tan, Sam Reyes, and Jamie Cruz. DROP TABLE IF EXISTS makes the script safe to re-import.

**Slide 9 — README.md (setup & documentation)**

> This is README.md. It explains the local XAMPP setup, phpMyAdmin import, config.php credentials, and the local and hosted URLs. The hosted URL is 2450114.techxp.me/vehicle-rental-system. The feature note highlights the case rule: both dates must be real YYYY-MM-DD dates and the return date must be later than the rental start.

**Slide 10 — Workflow & Conclusion**

> To conclude, the Vehicle Rental Information System demonstrates CRUD for rental records. Create adds a rental, Read lists and shows details, Update changes a rental, and Delete removes it after confirmation. It uses PDO prepared statements, safe output with e(), ID checks with getRecordId(), and case-specific date validation with isValidDate(). Thank you, I am ready for questions.

---

# CASE STUDY 5 — SERVICE INFORMATION SYSTEM

**Repo:** `CASE-STUDY-5`  
**Live site:** https://2450114.techxp.me/service-system/index.php  
**Slide deck file:** `slides/case-study-5-service-system.html`

## Case-specific AI prompt (paste this for Case Study 5)

```text
Make a 5-minute code-defense presentation video for: Case Study 5 — Service Information System.
Student presenter name: Geahid S. Agao (BSIT 3rd Year).
Project: Service Information System (PHP + MySQL CRUD system).
Live website to show in intro/conclusion: https://2450114.techxp.me/service-system/index.php

Video format:
- 16:9, 1080p, 5 minutes
- Clean white slide background, dark text, grey borders, blue links
- Monospace code blocks
- Bottom subtitles ON (large readable captions)
- Calm professional narration voice
- No stock footage, no dramatic effects

Slides (in order):
1. Slide 1 — Introduction (show live website)
2. Slide 2 — config.php (database connection & helpers)
3. Slide 3 — index.php (list records / READ)
4. Slide 4 — create.php (add record / CREATE)
5. Slide 5 — view.php (view one record / READ)
6. Slide 6 — edit.php (update record / UPDATE)
7. Slide 7 — delete.php (delete record / DELETE)
8. Slide 8 — database.sql (schema & sample data)
9. Slide 9 — README.md (setup & documentation)
10. Slide 10 — Workflow & Conclusion

Use the following narration script exactly (case-study-specific). Do not mix it with other case studies.
```

## Full narration script (Case Study 5)

```text
[Slide 1 — Introduction (show live website)]
Good day, everyone. I am Geahid S. Agao, a third-year BS Information Technology student. Today I will present my Service Information System, a PHP and MySQL project for managing service records. Each record stores a service name, category, fee, and available slots. I will explain how the code handles CRUD and validation.

[Slide 2 — config.php (database connection & helpers)]
This is config.php. It connects to MySQL with PDO. The hosting database is agao2450114, and the local XAMPP service_db settings are commented for local setup. PDO is configured with ERRMODE_EXCEPTION and FETCH_ASSOC. The helpers are e() for escaping output, getRecordId() for validating positive IDs, postValue() for trimming POST input, and textLength() for checking character length.

[Slide 3 — index.php (list records / READ)]
This is index.php. It loads config.php and selects all services ordered by id DESC. fetchAll() returns the service records. The foreach loop displays Service Name, Category, Fee, and Available Slots in a table with View, Edit, and Delete actions. The fee is displayed using number_format to always show two decimal places, and all output uses e().

[Slide 4 — create.php (add record / CREATE)]
This is create.php. It adds a new service record. On POST, it validates service name, category, fee, and available slots. The case-specific rules are: fee must be a number from 0 up to 99999999.99 with at most two decimal places, checked with preg_match; available slots must be a whole number 0 or more. If valid, it inserts into the services table with a prepared statement and redirects to index.php.

[Slide 5 — view.php (view one record / READ)]
This is view.php. It validates the service ID from GET. If the ID is invalid or the record is missing, it shows Record not found. Otherwise it fetches one service record with a prepared SELECT and displays service name, category, fee, and available slots. The fee is formatted to two decimals and output is escaped with e().

[Slide 6 — edit.php (update record / UPDATE)]
This is edit.php. It loads the selected service record and fills the form with existing values. On submit, it validates the same rules as create.php. The fee must match the decimal format and available slots must be a whole number. If valid, it runs a prepared UPDATE on services with WHERE id = :id so only the selected service is changed, then redirects to index.php.

[Slide 7 — delete.php (delete record / DELETE)]
This is delete.php. It loads the selected service and shows a confirmation page with the service name and category. The delete only happens on POST with confirm. It then executes a prepared DELETE FROM services WHERE id = :id. Cancel leaves the service record unchanged.

[Slide 8 — database.sql (schema & sample data)]
This is database.sql for the Service Information System. The services table has an AUTO_INCREMENT primary key id, service_name, category, fee as DECIMAL(10,2), and available_slots as INT. Sample data includes Basic Haircut, Manicure, and Hair Coloring. DROP TABLE IF EXISTS supports clean re-import, and the CREATE DATABASE lines are commented for hosting use.

[Slide 9 — README.md (setup & documentation)]
This is README.md. It gives setup steps, local and hosted URLs, and the feature summary. The case-specific feature is that fee must be 0 or more with at most two decimal places and is shown with two decimals, while available slots must be a whole number 0 or more. It also lists the standard safety features: prepared statements, POST changes, escaped output, and Record not found.

[Slide 10 — Workflow & Conclusion]
To conclude, the Service Information System demonstrates CRUD for service records. Create adds a service, Read lists and shows details, Update edits a service, and Delete removes it after confirmation. The case-specific rules are decimal fee validation with two-decimal display and whole-number available slots. Thank you, I am ready for questions.

```

## Per-slide subtitles (copy/paste into subtitle editor)

**Slide 1 — Introduction (show live website)**

> Good day, everyone. I am Geahid S. Agao, a third-year BS Information Technology student. Today I will present my Service Information System, a PHP and MySQL project for managing service records. Each record stores a service name, category, fee, and available slots. I will explain how the code handles CRUD and validation.

**Slide 2 — config.php (database connection & helpers)**

> This is config.php. It connects to MySQL with PDO. The hosting database is agao2450114, and the local XAMPP service_db settings are commented for local setup. PDO is configured with ERRMODE_EXCEPTION and FETCH_ASSOC. The helpers are e() for escaping output, getRecordId() for validating positive IDs, postValue() for trimming POST input, and textLength() for checking character length.

**Slide 3 — index.php (list records / READ)**

> This is index.php. It loads config.php and selects all services ordered by id DESC. fetchAll() returns the service records. The foreach loop displays Service Name, Category, Fee, and Available Slots in a table with View, Edit, and Delete actions. The fee is displayed using number_format to always show two decimal places, and all output uses e().

**Slide 4 — create.php (add record / CREATE)**

> This is create.php. It adds a new service record. On POST, it validates service name, category, fee, and available slots. The case-specific rules are: fee must be a number from 0 up to 99999999.99 with at most two decimal places, checked with preg_match; available slots must be a whole number 0 or more. If valid, it inserts into the services table with a prepared statement and redirects to index.php.

**Slide 5 — view.php (view one record / READ)**

> This is view.php. It validates the service ID from GET. If the ID is invalid or the record is missing, it shows Record not found. Otherwise it fetches one service record with a prepared SELECT and displays service name, category, fee, and available slots. The fee is formatted to two decimals and output is escaped with e().

**Slide 6 — edit.php (update record / UPDATE)**

> This is edit.php. It loads the selected service record and fills the form with existing values. On submit, it validates the same rules as create.php. The fee must match the decimal format and available slots must be a whole number. If valid, it runs a prepared UPDATE on services with WHERE id = :id so only the selected service is changed, then redirects to index.php.

**Slide 7 — delete.php (delete record / DELETE)**

> This is delete.php. It loads the selected service and shows a confirmation page with the service name and category. The delete only happens on POST with confirm. It then executes a prepared DELETE FROM services WHERE id = :id. Cancel leaves the service record unchanged.

**Slide 8 — database.sql (schema & sample data)**

> This is database.sql for the Service Information System. The services table has an AUTO_INCREMENT primary key id, service_name, category, fee as DECIMAL(10,2), and available_slots as INT. Sample data includes Basic Haircut, Manicure, and Hair Coloring. DROP TABLE IF EXISTS supports clean re-import, and the CREATE DATABASE lines are commented for hosting use.

**Slide 9 — README.md (setup & documentation)**

> This is README.md. It gives setup steps, local and hosted URLs, and the feature summary. The case-specific feature is that fee must be 0 or more with at most two decimal places and is shown with two decimals, while available slots must be a whole number 0 or more. It also lists the standard safety features: prepared statements, POST changes, escaped output, and Record not found.

**Slide 10 — Workflow & Conclusion**

> To conclude, the Service Information System demonstrates CRUD for service records. Create adds a service, Read lists and shows details, Update edits a service, and Delete removes it after confirmation. The case-specific rules are decimal fee validation with two-decimal display and whole-number available slots. Thank you, I am ready for questions.

---

## Quick CapCut/Canva edit recipe (if you record manually)

1. Record the slide deck in fullscreen (F) with subtitles visible.
2. Import the recording into CapCut/Canva.
3. Add title text: `Case Study X – <System Name> | Geahid S. Agao`.
4. Cut pauses and keep total around 5:00.
5. Add subtle zoom on code slides (Slides 2–8).
6. If you want cleaner captions, replace with the per-slide subtitles above.
7. Export 1080p MP4.
