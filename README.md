# Grace Assemblies of God, Anhwiaso — Church Portal (Phase 1)

A member registration and contributions-tracking system: public registration
form, church office login, member register with filters, per-member giving
history (Tithe, Welfare Offering, Special Offering, Other Contribution), and
annual giving reports.

This has been built and **tested end-to-end** on a live PHP + MySQL server
(registration, login, filtering, recording/deleting contributions, status
updates, and reports were all verified) before being handed to you.

## What's included

- Public landing page
- Public member registration form (with optional photo)
- Church office login (super admin — full access)
- **Department login accounts** — a department head can request their own
  login from the public site; a super admin approves or rejects the request
  before they can log in
- Admin (super admin): member register with search/filter by name,
  department, status, gender
- Admin (super admin): member profile page — edit department/status, record
  contributions, view/delete contribution history, see this year's giving
  summary, and see programs attended
- Admin (super admin): reports page — annual totals per contribution type,
  top givers, members-per-department breakdown
- **Department admin** (once approved): their own dashboard showing only
  their department's members, with search/filter; can view member profiles
  and record contributions for their own members only — cannot see other
  departments, cannot change a member's department/status, cannot delete a
  contribution once recorded (that stays with the super admin, for an
  audit trail)
- **Programs / events + attendance** — the church office creates programs
  (e.g. Sunday Service, Harvest, Revival); both super admins and department
  admins can mark which members attended. Department admins only ever see
  and affect their own members' attendance, even on a church-wide program.
  A member's profile shows their full attendance history.
- **Department management** — the super admin can add, rename, or delete
  departments right from the site (no editing the database by hand). New
  departments immediately show up as options on the registration form and
  the department-login-request form.
- **Site Settings** — the super admin can upload a church logo (shown in the
  site's top nav) and set a "Theme for the Year" (shown on the homepage)
- **Announcements** — the super admin can post general announcements that
  appear on the public homepage, most recent first, and delete them when
  they're no longer relevant
- Every admin (super or department) can change their own password from
  inside the site

## What's next (Phase 3 — whenever you're ready)

- Printable/exportable statements per member (giving history, attendance)
- Attendance summary reports (e.g. who hasn't attended in N weeks)
- Letting department admins request an edit/correction rather than deleting
  a contribution outright (if you'd like more flexibility there)

## Folder structure

```
church-portal/
├── database.sql              ← run this first
├── config/db.php              ← your MySQL credentials go here
├── includes/                  ← shared header/footer + auth guards
│   ├── auth.php               ← any logged-in admin (super or department)
│   └── auth_super.php         ← super-admin-only pages
├── assets/css/style.css       ← styling
├── assets/uploads/            ← member photos are saved here
├── index.php                  ← public landing page
├── register.php / save_member.php            ← public member registration
├── department_login_request.php / _action.php ← public: request a dept login
├── login.php / login_action.php / admin/logout.php  ← login (both roles)
└── admin/                     ← protected area (requires login)
    ├── dashboard.php          ← [super admin] member register + filters
    ├── fetch_members.php      ← [super admin] AJAX filter endpoint
    ├── department_dashboard.php    ← [department admin] their own members
    ├── fetch_department_members.php ← [department admin] AJAX filter endpoint
    ├── department_requests.php     ← [super admin] approve/reject requests
    ├── handle_department_request.php
    ├── member_view.php        ← member profile + contributions + attendance
    ├── add_contribution.php   ← both roles (department-scoped for dept admins)
    ├── delete_contribution.php ← [super admin only]
    ├── update_member.php      ← [super admin only]
    ├── change_password.php / change_password_action.php  ← both roles
    ├── reports.php            ← [super admin only]
    ├── departments.php / add_department.php / update_department.php / delete_department.php  ← [super admin] manage departments
    ├── programs.php / add_program.php   ← [super admin] create programs
    ├── department_programs.php          ← [department admin] view programs
    ├── program_attendance.php           ← both roles (member list scoped)
    ├── save_attendance.php              ← both roles (save scoped by role)
    ├── settings.php / update_settings.php    ← [super admin] logo + theme for the year
    └── announcements.php / add_announcement.php / delete_announcement.php  ← [super admin]
```

## 1. Set up the database

Using phpMyAdmin (or MySQL Workbench, whichever you used for the Student
Portal project): import `database.sql`. This creates:
- the `church_portal` database
- all tables (admins, departments, members, contribution_types, contributions)
- a starter list of your actual departments — **Welfare, Youth, Women, Men,
  The Wise, Children** — you can rename, delete, or add more any time from
  **Departments** in the admin nav (see section 5)
- **one default admin login**:
  - **Username:** `admin`
  - **Password:** `ChangeMe123!`

## 2. Set your database credentials

Open `config/db.php` and set it the same way you did for the Student Portal:
```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'church_portal');
define('DB_USER', 'root');
define('DB_PASS', '');   // your MySQL password
```

## 3. Place it in AMPPS and run it

Copy the whole `church-portal` folder into your AMPPS `www` folder (same as
before), start Apache + MySQL, then visit:
```
http://localhost/church-portal/index.php
```

## 4. First login

Go to **Church Office Login** in the top navigation, and log in with:
- Username: `admin`
- Password: `ChangeMe123!`

**Change this password before putting this live anywhere public.** The
simplest way for now: open MySQL Workbench, run:
```sql
UPDATE admins SET password_hash = '<new_bcrypt_hash>' WHERE username = 'admin';
```
(I can generate you a fresh hash for a password of your choice any time —
just tell me the password you'd like.)

## 5. How department logins work

1. A department head goes to **Department Head? Request a login →** (on the
   home page or login page), fills in their name, phone, which department
   they lead, and chooses a username/password.
2. Their request sits as **Pending** — they cannot log in yet.
3. You (super admin) go to **Department Requests** in the top nav, and click
   **Approve** or **Reject**.
4. Once approved, they can log in and see their own **department dashboard**
   — only their department's members, with the ability to view profiles and
   record contributions for those members. They cannot see or touch any
   other department's data, and cannot change a member's department/status
   or delete a contribution (those stay with you, for accountability).

## 5b. Managing departments

Go to **Departments** in the admin nav (super admin only) to add a new
department, rename one, or delete one — no need to touch the database.
Any department you add immediately appears as an option on the member
registration form and the department-login-request form.

You cannot delete a department that still has an approved department login
tied to it — reassign or remove that login first, so nobody's account is
left pointing at nothing.

**Important:** a member only ever needs to be registered once. Whoever
registers them (the church office, or the member themself) picks their
department right there on the form, and they immediately show up in that
department's list — a department head never needs to re-enter someone who's
already registered.

## 6. How programs and attendance work

1. The super admin creates a program under **Programs** (name, date, optional
   description) — e.g. "Sunday Service," "Harvest Thanksgiving."
2. From the programs list, click **Mark Attendance** on any program.
3. You'll see a checklist of members — check the box for everyone who
   attended, then **Save Attendance**. You can come back and update it any
   time (e.g. add latecomers).
4. **Department admins** see the same "Programs" list and can mark
   attendance too — but their checklist only ever shows their own
   department's members, and saving only affects those members, even
   though the program itself is church-wide.
5. Each member's profile page shows their full attendance history at the
   bottom.

## 7. How the money-tracking works

- Every contribution is recorded against **one member**, with a **type**
  (Tithe / Welfare Offering / Special Offering / Other Contribution), an
  **amount**, and a **date**.
- The member's profile page shows a running total for the current year, per
  type, plus the full history of individual contributions (with the option
  to delete a mistaken entry).
- The **Reports** page (admin area) totals everything up per year — total per
  type, a top-givers list, and members-per-department — so you can see the
  church-wide picture, not just one member at a time.

## 8. Notes on security

- All admin pages require login (`includes/auth.php`); super-admin-only
  pages additionally require `includes/auth_super.php`.
- Department admin accounts require explicit super-admin approval before
  they can log in at all, and every server-side action (viewing a member,
  recording a contribution) re-checks that the member actually belongs to
  that department admin's department — not just the page display.
- Passwords are stored hashed (bcrypt via PHP's `password_hash`), never in
  plain text.
- All database queries use prepared statements.
- All output is escaped to prevent XSS.
- Only super admins can change a member's department/status, or delete a
  contribution — department admins can add contributions for their own
  members but not remove them, which keeps a clean audit trail.

## 9. If something doesn't connect

Same troubleshooting as the Student Portal: confirm MySQL is running, confirm
`database.sql` was imported, and confirm the credentials in `config/db.php`
match what you use in Workbench/phpMyAdmin.
