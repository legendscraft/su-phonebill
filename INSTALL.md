**Installation and Setup Guide**

1. Pull the repository and checkout the latest tag
2. Duplicate the .env.example file as .env, and update the configurations as needed.
3. Run Docker Installation 
  docker compose build
  docker compose up -d
4. Enter into the app container and install dependencies
   docker compose exec -u dev app bash
   composer install
   php artisan key:generate
   php artisan migrate:fresh # for fresh installations

