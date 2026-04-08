# Interactive Checklist Web App — Implementation Plan

## Context
Build a checklist app on top of the existing Laravel 13 + Livewire 4 + Flux UI starter kit. Users log in, complete a predefined checklist, save progress, mark it complete, and download a PDF report. Auth is already working.

---

## Phase 1: Data Model (migrations, models, factories, seeder)

### Create
- `app/Enums/AnswerStatus.php` — string-backed enum: `Yes = 'yes'`, `Partially = 'partially'`, `No = 'no'`
- **Models** (via `php artisan make:model -mf --no-interaction`):
  - `Checklist` — hasMany sections, belongsToMany users (pivot: `checklist_user` with `completed_at`)
  - `Section` — belongsTo checklist, hasMany items, ordered by `sort_order`
  - `Item` — belongsTo section, hasMany answers
  - `Answer` — belongsTo user/item/checklist, casts `answer` to AnswerStatus enum
- **Migrations**:
  - `checklists`: id, title, description (text), timestamps
  - `sections`: id, checklist_id (FK cascade), title, sort_order, timestamps
  - `items`: id, section_id (FK cascade), title, description (text), example (text nullable), sort_order, timestamps
  - `checklist_user`: id, user_id (FK), checklist_id (FK), completed_at (nullable), timestamps, unique(user_id, checklist_id)
  - `answers`: id, user_id (FK), item_id (FK), checklist_id (FK), answer (string), note (text nullable), timestamps, unique(user_id, item_id, checklist_id)
- **Factories** for all 4 models
- `database/seeders/ChecklistSeeder.php` — "Website Readiness Assessment" with 3 sections, 9 items (from spec)

### Modify
- `app/Models/User.php` — add `checklists()` and `answers()` relationships
- `database/seeders/DatabaseSeeder.php` — call ChecklistSeeder

### Tests
- `tests/Feature/Models/ChecklistTest.php` — relationships, seeder verification

### Verify
- `php artisan migrate && php artisan db:seed` succeeds
- Tests pass

---

## Phase 2: Checklist UI (Livewire components)

### Create
- `app/Livewire/ChecklistList.php` — full-page component replacing dashboard, shows checklists with progress
- `resources/views/livewire/checklist-list.blade.php` — flux:card per checklist, progress bar, Start/Continue button
- `app/Livewire/ChecklistShow.php` — full-page component for filling a checklist
  - Route model binding for `Checklist`
  - Loads answers into array keyed by item_id
  - `saveAnswer(itemId, answer)` — upserts Answer with updateOrCreate
  - `saveNote(itemId)` — saves note on existing answer
  - Computed progress percentage
- `resources/views/livewire/checklist-show.blade.php` — sections, items, Yes/Partially/No buttons (flux:button), note textarea

### Modify
- `routes/web.php` — change dashboard from `Route::view` to `Route::livewire` pointing to ChecklistList, add `checklists/{checklist}` route
- `resources/views/layouts/app/sidebar.blade.php` — add "Checklists" nav item under Platform group

### Tests
- `tests/Feature/Livewire/ChecklistListTest.php` — auth guard, sees checklists, progress display
- `tests/Feature/Livewire/ChecklistShowTest.php` — auth guard, save answer, update answer, save note, progress

### Verify
- Log in, see checklist on dashboard, click in, answer items, refresh — answers persist

---

## Phase 3: Completion Flow

### Modify
- `app/Livewire/ChecklistShow.php` — add `markComplete()` method (validates all answered, sets `completed_at`), guard writes with `isCompleted` check
- `resources/views/livewire/checklist-show.blade.php` — completion button (when all answered), read-only state when completed, "Completed" badge
- `resources/views/livewire/checklist-list.blade.php` — show completion status badge

### Tests
- `tests/Feature/Livewire/ChecklistCompletionTest.php` — can't complete with unanswered items, can complete, answers locked after completion

### Verify
- Answer all items, mark complete, UI locks, dashboard shows completed

---

## Phase 4: PDF Generation

### Install
- `composer require barryvdh/laravel-dompdf` (needs user approval)

### Create
- `app/Http/Controllers/ChecklistPdfController.php` — invokable controller, loads checklist+answers, generates PDF download
- `resources/views/pdf/checklist.blade.php` — self-contained HTML with inline CSS (no Tailwind), sections/items/answers table

### Modify
- `routes/web.php` — add `checklists/{checklist}/pdf` GET route
- `resources/views/livewire/checklist-show.blade.php` — add "Download PDF" button (visible when completed)

### Tests
- `tests/Feature/Http/ChecklistPdfTest.php` — auth guard, 403 for incomplete, 200 for completed with correct content-type

### Verify
- Complete checklist, click Download PDF, file downloads with correct content

---

## Per-Phase Checklist
After each phase: run `vendor/bin/pint --dirty --format agent`, then `php artisan test --compact`.

## Dependency Approval Needed
- Phase 4: `barryvdh/laravel-dompdf` package install
