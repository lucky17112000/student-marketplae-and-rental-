UNIHUB ADMIN | 8 FEATURES
=========================

1. Admin Registration
2. Login and Logout (Session + Remember Email Cookie)
3. View Profile
4. Update Profile
5. Change Password
6. Delete User
7. Change User Role
8. Block / Unblock User

SETUP
1. Back up campus-marketplace in phpMyAdmin (Export SQL).
2. Import database/01_common_users.sql.
   This creates the common users table if missing and adds missing
   compatibility columns in XAMPP MariaDB. It does not drop existing tables
   or records. Existing users must have the same core columns and INT PK.
3. Extract the ZIP into htdocs. Keep the existing project as a backup.
4. Start Apache and MySQL. Open:
   http://localhost/UniHub_Admin/admin/
   If extracted inside UniHub_Admin_8_Features:
   http://localhost/UniHub_Admin_8_Features/UniHub_Admin/admin/
5. Registration code: UH-159DEFA1C1 (local coursework only).
   Change it in admin/model/registration-config.php or set environment
   UNIHUB_ADMIN_CODE before sharing. Only authorized admins should have it.
   Example registration:
   Full Name: Test Manager
   Username: adm_manager8
   Email: manager8@unihub.test
   Phone: 01712345678
   Password / confirm password: N7!vQ9#kL2@x
   Accept terms and register. Login with that email and password.
   Old admin accounts are preserved, so existing credentials also work.
6. Optional: import database/02_optional_demo_users.sql for test records.
   Demo accounts have unusable passwords; only for local admin testing.

FILES
MVC model files follow the vendor example: connection.php, create.php,
login.php, profile.php, password.php, AdminProfileUpdateModel.php,
read.php, update.php and delete.php.
PHP validation, prepared statements, password hashing, session checks,
CSRF tokens, cookie, HTML/CSS/JS. Existing Admin registration UI retained.
Extra 5 features removed from code and navigation: notes, tasks,
activity history, login history and theme. Old DB tables are not deleted.

MERGE GUIDE
1. Keep a single campus-marketplace database and common users table.
   Match user_id INT AUTO_INCREMENT, email UNIQUE, username UNIQUE (nullable),
   role and status. Keep vendor fields because the supplied vendor module
   writes directly to those columns. This is intentional; admin itself
   uses only generic user columns.
2. Canonical roles: admin, member (student), vendor, moderator.
   Admin also reads legacy student role. New role selection uses member.
   Every module should INSERT its own fixed role and status='active'.
   The supplied older vendor insert omitted role; the shared SQL defaults
   role to vendor for backward compatibility. Student/moderator code MUST
   explicitly set their own roles. Existing roles are NOT rewritten.
   If upgrading an old table without role, existing rows get vendor by
   default. Verify and correct their roles manually before merge.
3. Import other modules' own tables after the common users table.
   When needed, merge_support/vendor_products.sql creates the products
   table from the supplied vendor schema. It is NOT needed by the Admin.
   The previous Moderator_Query.sql works with the common users table.
   If merging existing rows from separate databases, resolve duplicate
   IDs/emails/usernames and remap related foreign keys first. Do not import
   a dump that drops/replaces users; use one shared schema.
4. OPTIONAL VENDOR PATCH (for the attached vendor ZIP version only):
   Back up the vendor source. Copy ONLY the contents of
   merge_support/vendor/ into the existing vendor/ folder (overwrite the
   corresponding controller/model/view files). Do not replace/delete other
   vendor files or uploads. This patch uses a vendor-specific session,
   forces vendor role on registration, and checks role/status on login and
   protected routes. Re-login after patching. It does not redesign vendor.
   Admin's block, role change and deletion will then deny vendor access.
   Other modules must likewise check role and active status on EVERY
   protected request, not just login. Moderator module from our prior ZIP
   already does this. Student code not supplied here; ask team to enforce it.
5. Admin accounts are protected against deletion, blocking and role change
   through Manage Users. Non-admin user deletion is real deletion.
   If products/reports or other FK-linked rows prevent deletion, Admin
   displays an error rather than deleting related records. Block instead.
   Changing role doesn't automatically create role-specific profile data.
6. New registration uses auto-increment ID; do not type user_id in form.

TEST
Register/login, view/edit profile, change password then re-login.
In Manage Users try block/unblock, change role, delete a disposable demo
record. Dashboard counts come directly from the common users table.
Existing profile photos: copy old admin/uploads files if necessary.
JavaScript syntax and static file-reference checks performed; PHP/MySQL
runtime unavailable here. Test import and full flows in local XAMPP.
