# FoodTrack Live

**Real-time food order tracking with Laravel Reverb**

A backend mini project for the Backend seminar at Erbil Polytechnic University.
Supervisor: Hezha.
Team: Arivan Ismail, Baxan Abdulhamid, Bahra Hidayat.

When the restaurant changes an order status, the customer sees it at once, with no refresh and no polling.
Laravel sends the event to **Reverb** (a WebSocket server), and Reverb pushes it to the connected clients.
The clients are small Node.js console scripts that use **Laravel Echo**, so there is no HTML page.

```
Kitchen  --HTTP-->  Laravel API  --event-->  Reverb (ws://localhost:8096)  --WebSocket-->  Customer / Drivers
```

---

## What it shows

| Channel | Type | Who can listen | Event |
|---|---|---|---|
| `orders.{id}` | Private | Only the customer who owns the order | `OrderStatusUpdated` |
| `menu` | Public | Everyone | `MenuItemSoldOut` |
| `drivers` | Presence | Drivers and the restaurant | Who is online (here, joining, leaving) |

Order statuses: `placed` → `cooking` → `on_the_way` → `delivered`

---

## Requirements

- PHP 8.3 or newer, Composer
- Node.js 20.12 or newer, npm
- SQLite (built into PHP, nothing to install)

Ports: Laravel uses **8000**, Reverb uses **8096**.
Port 8080 (the Reverb default) is not used because Oracle uses it on our machine.

---

## Installation

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan install:broadcasting --reverb   # only if REVERB_* keys are missing in .env
php artisan migrate:fresh --seed
```

Make sure `.env` has:

```
BROADCAST_CONNECTION=reverb
REVERB_HOST="localhost"
REVERB_PORT=8096
REVERB_SERVER_PORT=8096
REVERB_SCHEME=http
```

### How the project was built

```bash
composer create-project laravel/laravel foodtrack-live
php artisan install:api                       # Sanctum: tokens for the console clients
php artisan install:broadcasting --reverb     # Reverb + routes/channels.php
npm install --save-dev laravel-echo pusher-js # Echo for the Node console clients
```

---

## Running the demo

Terminal 1 starts Laravel and Reverb together:

```bash
npm run demo:reset
npm start
```

Then open one terminal for each client:

| Terminal | Command | Shows |
|---|---|---|
| 2 | `npm run aram` | Aram's order updates (private) and sold-out alerts (public) |
| 3 | `npm run sara:spy` | Sara tries to listen to Aram's order and is refused |
| 4 | `npm run karwan` | Who is online in the drivers channel (presence) |

Live steps (terminal 5):

| Step | Command | What the audience sees |
|---|---|---|
| 1 | `npm run dilan` | Karwan's terminal: `➕ Dilan is online` |
| 2 | `npm run kitchen:cooking` | Aram's terminal: `📦 Order #1 (Kebab) is now: cooking` |
| 3 | `npm run kitchen:on-the-way` | Aram's terminal: `on_the_way` |
| 4 | `npm run kitchen:sold-out` | Aram's **and** Sara's terminals: `📢 Pizza is sold out` |
| 5 | `npm run kitchen:delivered` | Aram's terminal: `delivered` |
| 6 | `Ctrl + C` in Dilan's terminal | Karwan's terminal: `➖ Dilan went offline` |

Sara never sees Aram's order updates. The private channel protects them.

Demo accounts (password: `password`): `kitchen`, `aram`, `sara`, `karwan`, `dilan` (all `@foodtrack.test`).

---

## API

| Method | URL | Who | What |
|---|---|---|---|
| POST | `/api/login` | Anyone | Returns a Sanctum token |
| GET | `/api/menu` | Anyone | The menu |
| GET | `/api/orders` | Logged in | Your own orders |
| PATCH | `/api/orders/{order}/status` | Restaurant | Change status, broadcasts `OrderStatusUpdated` |
| PATCH | `/api/menu/{menuItem}/sold-out` | Restaurant | Sold out, broadcasts `MenuItemSoldOut` |
| POST | `/api/broadcasting/auth` | Logged in | Echo calls it to join private and presence channels |

---

## The important files

| File | What it does |
|---|---|
| `app/Events/OrderStatusUpdated.php` | Event sent on the private channel |
| `app/Events/MenuItemSoldOut.php` | Event sent on the public channel |
| `routes/channels.php` | Who is allowed to listen to which channel |
| `app/Http/Controllers/OrderController.php` | Changes the status and dispatches the event |
| `bootstrap/app.php` | Broadcasting auth with Sanctum tokens |
| `console/echo.js` | Connects the Node clients to Reverb with Echo |
