# Campus Management Portal (Laravel 13 + Filament 5)

A Campus Management Portal built with **Laravel 13** and **Filament v5.12** featuring a full administrative dashboard, four interconnected Filament resources (including the `users` table), seven distinct form input types, seven visible-by-default table columns per resource, and live Eloquent relationships with RelationManagers.

## Quick Start

From the `campus-portal` directory:

```bash
npm install && npm run build
php artisan migrate:fresh --seed
php artisan serve
```

Open `http://127.0.0.1:8000` (automatically redirects to `/admin/login`) and sign in with the seeded administrator account:

- **Email:** `admin@campus.test`
- **Password:** `password`

## Requirements Coverage

- **Filament 5:** `filament/filament` `v5.12.7` with Livewire `v4.4.13`
- **4 Filament Resources (including `users`):**
  1. `UserResource` (`users` table) — Admins, Instructors, and Students
  2. `DepartmentResource` (`departments` table)
  3. `CourseResource` (`courses` table)
  4. `EnrollmentResource` (`enrollments` table)
- **7 Distinct Form Input Types:**
  - `TextInput` (text, email, revealable password, tel, numeric/integer)
  - `Select` (searchable/preloaded relationship selects & option lists)
  - `DatePicker`
  - `Toggle`
  - `Textarea`
  - `ToggleButtons`
  - `ColorPicker`
- **7 Visible-by-Default Columns per Table** (exceeding the minimum of 5 on every resource)
- **Relationships Across Resources & 5 RelationManagers:**
  - `Department` `hasMany` `Course` & `User` (`CoursesRelationManager`, `UsersRelationManager`)
  - `Course` `belongsTo` `Department` & `User` (instructor), `hasMany` `Enrollment` (`EnrollmentsRelationManager`)
  - `User` `belongsTo` `Department`, `hasMany` `Enrollment` & `taughtCourses` (`EnrollmentsRelationManager`, `TaughtCoursesRelationManager`)
  - `Enrollment` `belongsTo` `User` (student) & `Course` (with composite unique validation on `(user_id, course_id, semester)`)
- **5 Dashboard Widgets:** `CampusWelcomeWidget`, `CampusStatsOverview`, `EnrollmentsByDepartmentChart`, `EnrollmentStatusChart`, and `LatestEnrollmentsWidget`

## Verification

```bash
php artisan test
php vendor/bin/pint --test
```
