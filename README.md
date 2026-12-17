# Jokes API — Laravel + Filament

Laravel backend ar Filament administratora paneli joku pārvaldībai un API maršrutu React priekšgalam.

## Tehnoloģijas

- Laravel 11/12
- PHP 8.4
- MySQL
- Filament v4 (administratora panelis)

## Funkcionalitāte

- Filament administrācijas panelis `/admin`
- Joku CRUD: izveide, rediģēšana, dzēšana
- API maršruts `GET /api/jokes` React priekšgalam
- MySQL datubāze `jokes`

## Administratora pieeja (lokālā vide)

Pēc `php artisan make:filament-user` izveidošanas:

- **E-pasts:** `admin@example.com`
- **Parole:** `jauna_parole_123`


DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=jokes
DB_USERNAME=root
DB_PASSWORD=