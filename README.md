# Fleet Vehicle Maintenance and Fuel Management System

A small fleet manager built with Laravel 13 and MySQL: vehicles, drivers, assignments (runs) and
maintenance services, with the business rules enforced by the database itself.

The application is the Laravel layer over `schema/dbaProject.sql`. Everything that must stay true —
one driver per vehicle, one running run per driver, totals, dates, statuses — is a constraint, trigger
or stored procedure in that file. The PHP code only reads, writes and explains those rules.

## Setup

```sh
# 1. database
mysql -uroot -p -e "CREATE DATABASE IF NOT EXISTS dbaProject"
mysql -uroot -p dbaProject < schema/dbaProject.sql

# 2. application
cp .env.example .env          # then set DB_PASSWORD (and DB_DATABASE if you renamed it)
composer install
php artisan key:generate
npm install && npm run build

# 3. run
php artisan serve
```

The schema file is re-runnable: it drops and recreates every table, then reloads 50 drivers,
50 vehicles, 50 assignments, 50 services and 4 maintenance types. Re-running it resets the data.

No `php artisan migrate` is needed — the tables come from the SQL file, not from migrations.

## What the schema enforces

| Rule | Where |
|---|---|
| A driver has at most one vehicle | `uq_vehicle_driver UNIQUE (Driver_id)` |
| A vehicle may be unassigned | `Vehicle.Driver_id` is `NULL`-able |
| A vehicle's driver can't change while it has open runs | `trg_vehicle_bu` |
| A non-Active driver can't be given or keep a running run | `trg_assignment_bi/bu`, `trg_driver_bu` |
| One running run per driver/vehicle | `trg_assignment_bi/bu` |
| Vehicle totals follow completed runs and services | `trg_assignment_a*`, `trg_service_a*` |
| Status/date/cost rules | `chk_*` CHECK constraints |
| Start and finish a run, finish a service | `sp_start_assignment`, `sp_complete_assignment`, `sp_complete_service` |
| Cost per vehicle, overdue services | `vw_vehicle_cost_summary`, `vw_overdue_services` |

`SIGNAL SQLSTATE '45000'` messages are shown to the user exactly as written. Other MySQL errors are
translated in one place, `app/Support/DatabaseErrors.php`, and rendered by the handler in
`bootstrap/app.php`, so no controller needs a `try/catch` around a save or a delete.

## Layout

```
app/Http/Controllers/     one controller per entity (index, create, store, edit, update, destroy)
app/Http/Requests/        validation rules and friendly field names
app/Models/               Eloquent models, search scopes, next-ID helper
app/Support/              database error -> message translation
resources/views/fleet/    one page per screen (list, add, edit)
resources/views/template/ layout, navbar, alerts, status badge
schema/dbaProject.sql     tables, seeds, triggers, procedures, views
```
