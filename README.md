# TradingPlatform

Plateforme de trading Laravel : cours des cryptomonnaies en temps réel (Binance) et actions de la Bourse de Casablanca,
authentification, portefeuille personnel (Wallet) et ordres d'achat / vente.

Projet réalisé par **Ahmed Bouhtit** dans le cadre du Contrôle Continu N°2 (PHP, AJAX et MySQL), à partir du dépôt
[HatimOA/TradingPlatform](https://github.com/HatimOA/TradingPlatform).

## Installation en local (MySQL / phpMyAdmin)

Prérequis : PHP 8.2 à 8.4, Composer, MySQL (XAMPP ou autre).

```bash
git clone https://github.com/Ahmedbht/TradingPlatform.git
cd TradingPlatform
composer install
cp .env.example .env          # Windows : copy .env.example .env
php artisan key:generate
```

Créer la base `trading_platform` dans phpMyAdmin (interclassement `utf8mb4_unicode_ci`), puis dans `.env` :

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=trading_platform
DB_USERNAME=root
DB_PASSWORD=
```

```bash
php artisan migrate --seed        # crée les 13 tables + les 10 actifs (6 Casablanca, 4 Binance)
php artisan market:sync-binance   # récupère les cours BTC, ETH, BNB, SOL depuis Binance
php artisan serve                 # http://127.0.0.1:8000
```

Le script SQL équivalent (structure + actifs) est dans [`database/sql/trading_platform.sql`](database/sql/trading_platform.sql) :
on peut aussi l'importer directement dans phpMyAdmin (onglet *Importer*).

### Base de données

| Table | Clés | Relation |
|---|---|---|
| `users` | PK `id`, `email` UNIQUE | |
| `wallets` | PK `id`, FK `user_id` UNIQUE → `users.id` | users 1 — 1 wallets |
| `assets` | PK `id`, `symbol` UNIQUE | |
| `market_prices` | PK `id`, FK `asset_id` → `assets.id` | assets 1 — N market_prices |
| `orders` | PK `id`, FK `user_id` → `users.id`, FK `asset_id` → `assets.id` | users 1 — N orders, assets 1 — N orders |

### Modifications apportées au projet d'origine

- Les migrations `create_assets_table`, `create_market_prices_table` et `create_orders_table` n'avaient pas de date :
  elles étaient exécutées après la migration qui modifie `market_prices`, donc `php artisan migrate` échouait sur une base vide.
  Elles sont maintenant datées et s'exécutent dans le bon ordre.
- Ajout des migrations des tables `sessions`, `password_reset_tokens`, `cache`, `cache_locks`, `jobs`, `job_batches`
  et `failed_jobs` (le `.env` utilise les drivers `database` pour les sessions, le cache et la file d'attente).
- Ajout de `AssetSeeder` : 6 actions de la Bourse de Casablanca (IAM, ATW, BCP, CIH, CDM, CMA) et 4 cryptomonnaies Binance.
- Ajout du script SQL `database/sql/trading_platform.sql`.

---

<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework. You can also check out [Laravel Learn](https://laravel.com/learn), where you will be guided through building a modern Laravel application.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Redberry](https://redberry.international/laravel-development)**
- **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

## Run with Docker

Docker Desktop is required. The Compose setup runs the Laravel app, its scheduled
market-data task, and a private MySQL database.

If you do not already have a local `.env`, create one and generate the app key:

```powershell
Copy-Item .env.example .env
php artisan key:generate
```

Then build and start the containers, apply database migrations, and open the app:

```powershell
docker compose up --build -d
docker compose exec app php artisan migrate --force
```

Open [http://localhost:8000](http://localhost:8000). Compose uses its own MySQL
container and persistent volumes; it does not connect to a MySQL server running
on the host. Do not use the example database passwords for a public deployment.
Set `APP_KEY`, database credentials, and other secrets through the hosting
provider's environment settings, and set `APP_ENV=production` and
`APP_DEBUG=false`. Back up the database volume before removing it.

Build just the deployable application image with:

```powershell
docker build -t trading-platform .
```

## Deploy to Vercel

Vercel serves this Laravel application as a container, not as a static Vite
site. The Vercel-specific `Dockerfile.vercel` builds the frontend assets and
runs Laravel with FrankenPHP; `vercel.json` routes requests to that container.
The regular `Dockerfile` remains available for the Docker Compose setup above.

When importing the repository, use its root as the Vercel project root and
select the **Container** framework preset if it is not detected automatically.
Do not configure `dist` as the output directory; this application is not a
static-site build.

Set these environment variables in Vercel for each deployment environment:

- `APP_KEY`: generate once with `php artisan key:generate --show` and keep the
  value stable for that environment.
- `APP_URL`: the deployed application URL.
- `DB_CONNECTION=mysql`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`,
  and `DB_PASSWORD`: credentials for an externally hosted MySQL database.
- `APP_ENV=production` and `APP_DEBUG=false`.

The container uses cookie-backed sessions and in-memory cache by default so it
does not depend on instance-local persistent files. Laravel's local filesystem
is also ephemeral on Vercel; use external storage for any files that must
persist. Run database migrations as a separate deployment step after setting
the database environment variables in the release/CI environment:

```powershell
php artisan migrate --force
```

Vercel does not keep a Laravel scheduler or queue worker running in the
background. Configure scheduled work with Vercel Cron and use a separate
worker/queue service if the application needs asynchronous jobs.
