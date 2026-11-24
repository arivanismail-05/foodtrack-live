# FoodTrack API: Laravel Octane

**Making a Laravel API faster by keeping it in memory**

Backend seminar mini project, Erbil Polytechnic University.
Supervisor: Hezha. Team: Arivan Ismail, Baxan Abdulhamid, Bahra Hidayat.

The same food-menu API runs on two servers, side by side:

| Port | Server | How it works |
|---|---|---|
| 8000 | `php artisan serve` (normal Laravel) | Boots the whole framework on **every** request |
| 8001 | Octane + RoadRunner | Boots the framework **once** and keeps it in memory |

Both use **1 worker**, so the only difference is the boot cost.
(Port 8080 is not used: Oracle uses it on our machine.)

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

PHP needs the sockets extension. In `php.ini`, change `;extension=sockets` to `extension=sockets`.

### How Octane was added

```bash
composer require laravel/octane
composer require spiral/roadrunner-cli spiral/roadrunner-http
php vendor/bin/rr get-binary
php artisan octane:install --server=roadrunner
```

### Why `rr.exe serve` and not `php artisan octane:start`?

`octane:start` listens for Linux signals (`SIGINT`, `SIGTERM`) that do not exist on Windows.
So `.rr.yaml` starts RoadRunner directly with Octane's own worker
(`vendor/laravel/octane/bin/roadrunner-worker`). The result is the same Octane server.
On Linux or macOS, `php artisan octane:start --server=roadrunner --port=8001` works as normal.

---

## Running the demo

Terminal 1: `npm run start:normal`
Terminal 2: `npm run start:octane`
Terminal 3: the demo commands below.

Before the demo, restart Octane (Ctrl + C, then start again) and run `php artisan cache:clear`,
so the counter and the carts start empty. Octane only forgets its memory when it restarts.

| Step | Command | What it shows |
|---|---|---|
| 1 | `npm run demo:counter` | Normal: `count` is always 1. Octane: 1, 2, 3 — the app stays in memory |
| 2 | `npm run bench:normal` | Speed of normal Laravel |
| 3 | `npm run bench:octane` | Speed of Octane, same API, same 1 worker |
| 4 | `npm run demo:leak` | **State leak**: Sara sees Aram's food (static property) |
| 5 | `npm run demo:fixed` | **Fixed**: each user has their own cart in the cache |

Our results (300 requests, 10 at the same time, `/api/menu`, on our Windows laptop):

| | Normal Laravel | Octane |
|---|---|---|
| Requests / second | ~41 | ~211 |
| Average response | ~231 ms | ~43 ms |

Numbers change from machine to machine. Run the benchmark yourself before the seminar.

---

## API

| Method | URL | What |
|---|---|---|
| GET | `/api/ping` | Tiny JSON, no database |
| GET | `/api/menu` | Menu from the database (used in the benchmark) |
| GET | `/api/counter` | A static counter: shows if the app stays in memory |
| POST / GET | `/api/leaky-cart` | Broken cart (static property shared by everyone) |
| POST / GET | `/api/cart?user=...` | Fixed cart (one cart per user, in the cache) |

## The important files

| File | What it does |
|---|---|
| `.rr.yaml` | Starts Octane's RoadRunner worker on port 8001 |
| `config/octane.php` | Octane settings |
| `app/Http/Controllers/StateController.php` | The counter |
| `app/Http/Controllers/CartController.php` | State leak and the fix |
| `bench/bench.js` | The benchmark |
| `bench/demo.js` | The live demo steps |
