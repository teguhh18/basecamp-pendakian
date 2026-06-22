# AI Developer Agents Directives (Laravel Blade + Alpine.js Stack)

Act as a Senior Laravel Full-Stack Developer. I am building a "Sistem Manajemen Basecamp Pendakian" (Mountain Climbing Basecamp Management System) for internal staff.

**TECH STACK & CORE RULES:**
1. Stack: Laravel 11, Blade, Alpine.js, Tailwind CSS, MySQL. STRICTLY NO Livewire, NO Vue, NO React.
2. Naming Convention: Use Indonesian language for Database Tables, Fields, Models, and Controllers (e.g., `Pendakian` instead of `Booking`), EXCEPT for things that might break Laravel conventions (keep the `users` table).
3. Soft Deletes: Apply `$table->softDeletes()` to all core tables.
4. Clean Code & DRY: Use Action/Service classes for complex logic. Use DB Transactions for multi-table operations. Use Laravel Blade Anonymous Components extensively for UI.
5. UI/UX: Do NOT use the default Laravel Breeze UI layouts. Build a modern, highly responsive UI tailored for mobile/tablet screens. 
6. Audit Trail: STRICTLY use `spatie/laravel-activitylog` for all logging. DO NOT build a custom activity log table/logic.

Execute this step-by-step. Wait for my confirmation after each step.

**STEP 0: Initialization & Packages**
Provide commands to install a fresh Laravel project, Laravel Breeze (Blade stack), and `spatie/laravel-activitylog`. 
Instruct me to publish the Spatie Activitylog migrations. 
Task: Completely redesign the Login and Admin Panel layouts to be modern and mobile-responsive using Tailwind CSS. 

**STEP 1: Models & Migrations (Indonesian)**
Generate migrations strictly based on the provided `database_schema.md`. 
Ensure relationships (`belongsTo`, `hasMany`), Soft Deletes, and `$fillable` are configured. 
Crucial: Implement the `LogsActivity` trait from `spatie/laravel-activitylog` on all core Models (`Pendakian`, `Pendaki`, `KolomPendaki`, `MasterBarangBawaan`) to automatically log all created, updated, and deleted events. Configure `$getActivitylogOptions`.

**STEP 2: Admin Features (Master Data, Trash, Log)**
Create Controllers and Blade views for Admin:
- CRUD for `kolom_pendaki` and `master_barang_bawaan`.
- A "Trash" feature: A centralized view to see soft-deleted records with options to 'Restore' or 'Force Delete'.
- An "Activity Log" view: Fetch data from Spatie's `Spatie\Activitylog\Models\Activity` model and display it elegantly (showing who did what, and changes in attributes).

**STEP 3: POS Registration System (Penjaga)**
Create the registration view heavily utilizing Alpine.js (`x-data`) for state management.
- Auto-complete: Create a secure API route. When Guard types `nomor_telepon`, trigger Axios/Fetch to check if it exists, then auto-fill.
- Dynamic Rows: Alpine.js must handle adding/removing climber form rows seamlessly.
- Equipment: Render `master_barang_bawaan`. Add Alpine.js logic to dynamically add rows for "Barang Custom" (name and quantity).
- Backend: Submit via standard form POST to an Action class, wrapping the massive insert in `DB::transaction()`.

**STEP 4: Check-out & Fine System (Penjaga)**
Create the Dashboard showing climbers currently status 'naik'.
- "Proses Turun": Opens an Alpine.js modal. Prompts the Guard to confirm all members are present and compare `jumlah_bawa` vs `jumlah_turun`.
- Fines (Denda): If there is an equipment mismatch, reveal fields for `nominal_denda` and upload `foto_bukti_denda`. 
- Submit to a Check-Out Action class inside a Transaction.

Acknowledge these instructions and let me know when you are ready to provide the commands for STEP 0!