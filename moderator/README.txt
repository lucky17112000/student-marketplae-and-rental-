UNIHUB | MODERATOR MODULE
========================

8 FEATURES
1. Moderator registration
2. Login and logout (session + remember email cookie)
3. View and update profile
4. Change password
5. Verify student/vendor accounts
6. Approve or reject listings
7. Manage reports (resolve, reopen or escalate)
8. View personal moderation logs

STACK
HTML, CSS, JavaScript, core PHP, MySQLi, MVC. No framework.

SETUP (XAMPP)
1. Back up existing database, if any.
2. Start Apache and MySQL.
3. Import database/Moderator_Query.sql in phpMyAdmin.
   Existing database: campus-marketplace. This script creates missing tables
   without deleting data. The common users table must have the current
   admin structure (user_id, name, username, email, password, phone,
   filename, role, status). If username is missing in an older users
   table, first add it with the previous Admin 04 upgrade SQL.
4. Copy the moderator folder into D:\xampp\htdocs or C:\xampp\htdocs.
   If you already have the student marketplace project, replace only its
   old moderator folder with this one. Other module folders remain unchanged.
5. Open http://localhost/moderator/
   If placed inside your project folder, open
   http://localhost/YOUR_PROJECT_FOLDER/moderator/
6. Register using your AIUB student email and student ID.
   Local registration code: UH-MOD-2026
   Example password: Campus!5839 (8-72 characters, uppercase, lowercase, number and special character).
   The code is configurable in model/config.php or via
   UNIHUB_MODERATOR_CODE environment variable. Change it before any
   shared deployment. Only authorized people should receive this code.
7. Login with the email and password registered.
8. OPTIONAL: import database/Optional_Demo.sql to create sample student,
   vendor, listing and complaint records in a LOCAL test database.
   Demo users have no usable password. Do not import into a live/shared DB.

8 FEATURES TEST
- Register and log in; view the dashboard.
- Edit name, phone, department and student ID; view saved profile.
- Change password and test login again.
- Verify demo student/vendor; change verification to pending or rejected.
- Approve or reject demo listing; confirm saved state.
- Resolve or escalate a demo report with a resolution.
- Check moderation logs after each action.

MERGE
The shared users table uses user_id AUTO_INCREMENT and role values
admin, member (student), vendor, moderator. Admin status active/blocked
is independent from verification. Moderator checks role/status every
protected request. Blocking or deleting a moderator in the common users
table prevents further moderator access.

Moderator-specific tables: moderator_profiles, user_verifications,
product_reviews, moderation_logs. The shared products/reports tables
use the earlier UniHub SQL structure. The supplied original group ZIP
contains forms only, not live product or report controllers.

Integrate the other modules using the same common users, products and
reports tables. If their schemas differ, reconcile column names and
foreign keys before importing. For marketplace listing visibility,
vendor/student pages must read product_reviews.review_status and only
publish approved products. Missing review rows are pending. For showing
user verification, read user_verifications.verification_status.
Escalated reports stay in shared reports for admin integration; this module
does not add a report screen to the previously reduced Admin panel.

The student ID is registration information, not the database primary key.
No separate admin/vendor/student authentication tables are created.

VALIDATION
PHP and JavaScript validation, password_hash/password_verify,
prepared SQL statements, escaped HTML, CSRF token, role/session checks.
Original registration design was retained in theme and fields, with the
submit flow fixed to use PHP and min password length increased to 8.
Use HTTPS and secure secret configuration for an actual deployment.

CHECKS
JavaScript syntax and static file-reference checks completed. PHP/MySQL
runtime unavailable in the editing workspace: test import and registration
on your local XAMPP. No original group files were modified.


CODE STYLE
- Follows the vendor module's PHP controller/model/view separation.
- Uses short route comments such as // /login and // /profile.
- Uses PHP validation as the final authority and JavaScript for quick form feedback.
- Registration and profile use the same phone and student-ID formats in PHP and JavaScript.

SECURITY
- Moderator actions use prepared statements, password hashing, output escaping and CSRF tokens.
- Session cookies use HttpOnly and SameSite=Lax; Secure is enabled on HTTPS.
- Protected requests re-check moderator role and active status.
- Remember Email stores only the email address, never the password.

TEST NOTE
- PHP syntax and JavaScript syntax checks passed in the editing environment.
- A live MySQL/XAMPP integration test was not possible here. Import the SQL into a
  backed-up local database and test all eight features before deployment.
