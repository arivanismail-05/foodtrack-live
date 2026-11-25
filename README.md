# FoodTrack API: Laravel Octane

**A food ordering API that runs faster by staying in memory**

Backend seminar mini project, Erbil Polytechnic University.
Supervisor: Hezha. Team: Arivan Ismail, Baxan Abdulhamid, Bahra Hidayat.

Octane is one of Laravel's official packages. It serves the app with a high-performance
application server that **boots Laravel once and keeps it in memory**, instead of booting it on every request.

The same API runs on two servers, side by side:

| Port | Server | How it works |
|---|---|---|
| 8000 | `php artisan serve` (normal Laravel) | Boots the whole framework on **every** request |
| 8001 | Octane + RoadRunner | Boots the framework **once**, then reuses it |

Port 8080 is not used: Oracle uses it on our machine.

---

## What the project does

| Part | Endpoints |
|---|---|
| Food ordering API | `POST /api/login` (Sanctum token), `GET /api/menu`, `GET/POST /api/orders` |
| Worker stats | `GET /api/stats`: worker id, requests handled by that worker, memory |
| Octane mistake 1: static property | `/api/leaky-cart` (broken), `/api/cart?user=` (fixed) |
| Octane mistake 2: request inside a singleton | `/api/greeting?name=` (broken), `/api/greeting-fixed?name=` (fixed) |

Both mistakes come from the official Octane documentation
("Managing Memory Leaks" and "Request Injection").

---

## Installation

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php vendor/bin/rr get-binary          # downloads rr.exe (RoadRunner)
```

PHP needs the sockets extension: in `php.ini`, change `;extension=sockets` to `extension=sockets`.

### How the project was built

```bash
composer create-project laravel/laravel foodtrack-live
composer require laravel/octane
composer require spiral/roadrunner-cli spiral/roadrunner-http
php vendor/bin/rr get-binary
php artisan octane:install --server=roadrunner
composer require laravel/sanctum       # login tokens for the orders API
```

### Why `rr.exe serve` and not `php artisan octane:start`?

`octane:start` listens for Linux signals (`SIGINT`, `SIGTERM`) that do not exist on Windows.
`.rr.yaml` starts RoadRunner directly with Octane's own worker
(`vendor/laravel/octane/bin/roadrunner-worker`), which is what `octane:start` does underneath.
FrankenPHP and Swoole do not run natively on Windows, so RoadRunner is the only choice without Docker or WSL.
On Linux or macOS: `php artisan octane:start --server=roadrunner --port=8001`.

---

## Running the demo

Terminal 1: `npm run start:normal`
Terminal 2: `npm run start:octane`
Terminal 3: the demo steps.

Before the demo: restart Octane and run `php artisan migrate:fresh --seed` and `php artisan cache:clear`.
Octane only forgets its memory when it restarts.

| Step | Command | What the audience sees |
|---|---|---|
| 1 | `npm run demo:stats` | Normal: `requests_handled` is always 1. Octane: 1, 2, 3 (the worker stays alive) |
| 2 | `npm run demo:order` | The real API works on Octane: login, order, list orders |
| 3 | `npm run bench:normal` | Speed of normal Laravel |
| 4 | `npm run bench:octane` | Speed of Octane, same API, 1 worker |
| 5 | Restart with `npm run start:octane-4`, then `npm run demo:workers` and `npm run bench:octane` | 4 workers share the requests, and it gets faster again |
| 6 | `npm run demo:leak` then `npm run demo:fixed` | Mistake 1: Sara sees Aram's cart. Fix: one cart per user |
| 7 | `npm run demo:greeting` then `npm run demo:greeting-fixed` | Mistake 2: names are lost. Fix: pass the name to the method |

Our results (300 requests, 10 at the same time, `/api/menu`, our Windows laptop):

| | Normal Laravel | Octane, 1 worker | Octane, 4 workers |
|---|---|---|---|
| Requests / second | ~18 to 41 | ~180 to 211 | ~308 |
| Average response | ~230 to 535 ms | ~43 to 52 ms | ~29 ms |

Numbers change from run to run and machine to machine. Run the benchmark on the seminar laptop the day before.

---

## The important files

| File | What it does |
|---|---|
| `.rr.yaml` | Starts Octane's RoadRunner worker on port 8001 |
| `config/octane.php` | Octane settings (`warm` list includes the GreetingService demo) |
| `app/Http/Controllers/StatsController.php` | Worker id, requests handled, memory |
| `app/Http/Controllers/CartController.php` | Mistake 1 and its fix |
| `app/Services/GreetingService.php` | Mistake 2 and its fix |
| `app/Providers/AppServiceProvider.php` | Registers GreetingService as a singleton |
| `app/Http/Controllers/OrderController.php` | The orders API |
| `bench/bench.js` | The benchmark |
| `bench/demo.js` | The live demo steps |

Demo accounts: `aram@foodtrack.test` and `sara@foodtrack.test`, password `password`.
