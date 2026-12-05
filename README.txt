IT 110 - PHP CRUD API using PDO
================================

PROJECT FILES
-------------
config/database.php  - PDO database connection
api/students.php    - GET, POST, PUT, DELETE API endpoint
schema.sql          - Database and students table setup

1. REQUIREMENTS
---------------
- XAMPP (Apache and MySQL)
- PHP 8.0 or newer with pdo_mysql enabled
- A browser and Postman (or another REST client) for testing

2. INSTALL USING XAMPP ON WINDOWS
---------------------------------
1. Install/open XAMPP.
2. Copy the entire student-api folder into C:\xampp\htdocs\
   The resulting path should be C:\xampp\htdocs\student-api\
3. Open the XAMPP Control Panel.
4. Click Start beside Apache and MySQL.
5. Open http://localhost/phpmyadmin in your browser.
6. Click the SQL tab, open schema.sql in Notepad, copy all its SQL,
   paste it into the phpMyAdmin SQL box, and click Go.
7. Open config\database.php in Notepad.
   The sample uses username root and a blank password, which is the
   common default for a local XAMPP installation. Change these values
   if your MySQL account uses a password.
8. Open this URL in your browser:
   http://localhost/student-api/api/students.php

The browser should show JSON. The sample SQL inserts Alyssa Reyes, so
her record should appear in the data array.

3. CRUD TESTS IN POSTMAN
------------------------
Use this base URL:
http://localhost/student-api/api/students.php

A. READ ALL (GET)
Method: GET
URL: http://localhost/student-api/api/students.php
Expected: HTTP 200 and a JSON data array.

B. READ ONE (GET)
Method: GET
URL: http://localhost/student-api/api/students.php?id=1
Expected: HTTP 200 if id 1 exists; otherwise HTTP 404.

C. CREATE (POST)
Method: POST
URL: http://localhost/student-api/api/students.php
In Postman, choose Body > raw > JSON and send:
{
  "first_name": "Juan",
  "middle_initial": "D",
  "last_name": "Santos",
  "program": "BSIT",
  "year_level": 1
}
Expected: HTTP 201 and message "Student created" with the new id.

D. UPDATE (PUT)
Method: PUT
URL: http://localhost/student-api/api/students.php?id=2
Use Body > raw > JSON. Send all five editable fields:
{
  "first_name": "Juan",
  "middle_initial": "D",
  "last_name": "Santos",
  "program": "BSCS",
  "year_level": 2
}
Expected: HTTP 200 and message "Student updated" if id 2 exists.
Use the actual id returned by your POST request if it is not 2.

E. DELETE (DELETE)
Method: DELETE
URL: http://localhost/student-api/api/students.php?id=2
Expected: HTTP 200 and message "Student deleted" if the id exists.
A second delete of the same id should return HTTP 404.

4. EXERCISE D - OPTIONAL API EXTENSIONS INCLUDED
------------------------------------------------
Filter by program:
GET http://localhost/student-api/api/students.php?program=BSIT

Pagination (10 records per page):
GET http://localhost/student-api/api/students.php?limit=10&offset=0
GET http://localhost/student-api/api/students.php?limit=10&offset=10

Search first_name or last_name:
GET http://localhost/student-api/api/students.php?search=Rey

Combine them:
GET http://localhost/student-api/api/students.php?program=BSIT&search=Rey&limit=10&offset=0

5. ANSWERS / EXPECTED OBSERVATIONS FOR THE GUIDED EXERCISES
-----------------------------------------------------------
Exercise A - Build and verify
- Create database student_api and table students using schema.sql.
- The PDO connection is configured in config/database.php.
- GET collection returns HTTP 200 and {"data":[...]}; an empty table returns {"data":[]}.
- GET by an existing id returns HTTP 200 and one student object.
- GET by a missing id returns HTTP 404 with {"error":"Student not found"}.

Exercise B - Create and update
- A valid POST request creates a BSIT student in year level 1 and returns HTTP 201.
- An empty first_name is rejected with HTTP 422 and a validation error.
- PUT replaces all five editable fields. In the example, the student's program is
  changed to BSCS and year_level to 2; success returns HTTP 200.
- Prepared statements keep user input separate from SQL commands. This helps
  prevent SQL injection and safely passes values to the database.

Exercise C - Delete and edge cases
- DELETE of an existing id returns HTTP 200 and removes the record.
- Deleting the same id again returns HTTP 404 because it no longer exists.
- Malformed JSON returns HTTP 400.
- program=BSBA and year_level=5 are rejected with HTTP 422 validation errors.

Exercise D - Extend the API
- Program filtering is implemented with ?program=BSIT (or BSIS / BSCS).
- Pagination is implemented with ?limit=10&offset=0. Limit must be 1-100;
  offset must be 0 or greater.
- Search is implemented with ?search=word and searches first_name or last_name.
- Response and validation functions are kept reusable in the endpoint file;
  they can later be moved to separate include files.
- Suggested administrator access design: require a verified login or bearer token
  for protected operations; assign roles such as admin and read-only user; allow
  only admin to create, update, and delete; log administrative actions; store
  password hashes, never plain-text passwords; keep secrets outside source files.

6. IMPORTANT STATUS CODES
-------------------------
200 - Successful GET, PUT, or DELETE
201 - Student created
204 - OPTIONS preflight handled with no body
400 - Malformed JSON or invalid id / query parameter
404 - Student id not found
405 - Unsupported HTTP method
422 - JSON is valid but field values fail validation
500 - Database/server error (technical details are kept in server logs)

7. TROUBLESHOOTING
------------------
- "could not find driver": enable/install pdo_mysql in the PHP used by Apache.
- "Access denied for user": check username/password in config/database.php.
- "Unknown database": run schema.sql in phpMyAdmin.
- 404 from browser: make sure the folder is inside C:\xampp\htdocs\ and
  the URL uses the same folder/file names.
- Empty response / invalid JSON: check the Apache/PHP error log and verify
  that Apache and MySQL are running.

NOTE ABOUT THE 25-STUDENT JSON FILE
-----------------------------------
The course guide refers to students_25.json, but that JSON file was not included
with the uploaded PDF. If your instructor provided it separately, place it in
the project folder and use the one-time import process in the guide. Do not
invent the missing 25 records or run an importer repeatedly, as that can create
duplicates.
