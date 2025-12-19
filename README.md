# Phonebill Upgrade

An upgrade to the existing phonebill system.

## Installation

1. Clone the repository `git clone github.com/strathmore-university/Phonebill_upgrade`
2. Go to the project directory `cd repository`
3. Copy `.env.example` to `.env` and modify the environment variables as needed
4. Install dependencies with `composer install`
5. Generate an app key with `php artisan key:generate`
6. Run migrations with `php artisan migrate`
7. (Optional) Seed the database with `php artisan db:seed`
