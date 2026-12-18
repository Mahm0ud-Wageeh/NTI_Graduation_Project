# IronPulse Gym

IronPulse is a Laravel 12 gym management app. Members can compare plans, subscribe, browse classes and cancel their bookings. Staff screens cover trainers, class schedules, plans and subscriptions. The booking controller checks for duplicate reservations and full classes.

![IronPulse showing the three sample membership plans in EGP](docs/membership-plans.png)

## Run locally

Use PHP 8.2 or later with PDO SQLite, plus Composer. From a fresh checkout in PowerShell, run the following commands. Keep any existing environment file and database if you already have a setup.

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
New-Item -ItemType File database/database.sqlite
php artisan migrate --seed
php artisan serve
```

The example environment selects SQLite. Use a fresh local database for the demo. The [seeder](database/seeders/DatabaseSeeder.php) inserts sample accounts, trainers, classes and plans with predictable test data. Keep these accounts out of production.

## Try a booking

1. Open [Membership Plans](http://127.0.0.1:8000/plans) and compare the monthly, quarterly and yearly options.
2. Register a member, sign in and open [Browse classes](http://127.0.0.1:8000/browse-classes).
3. Book a class with available seats. Check [My bookings](http://127.0.0.1:8000/my-bookings), cancel the reservation and confirm it disappears.

## Verification

Run `php artisan test`. The included tests cover the home page response and a basic unit assertion. Use the booking walkthrough above to exercise the member flow manually.
