# Nazimi capstone - build notes

ICTWEB513 Capstone · Zhang Li (Even) 243190835

Source: https://github.com/3025716645-hue/nazimi-capstone

## What exists after milestone 1

```
capstone/
  public/                     <- the only folder Apache should serve
    index.php                 front controller (?route=...)
    api/menu.php              JSON feed, prepared statement
    staff_login.php           standalone staff gate (+ ?denied=1)
    css/style.css
    assets/images/*.jpg       10 photos, reused across 15 dishes
  app/
    config.php                DB path: /data/home/<SID>/db on the host, ./data locally
    db.php                    one PDO connection + e()/money()/url() helpers
    view.php                  render() / partial()
    models/MenuModel.php      arrayMenu() (PHP array) and dbMenu() (SQLite)
    models/UserModel.php      customer + staff password_verify
    controllers/              HomeController, MenuController, AuthController
    views/                    layout, home, menu, login, not-found, staff/*
    lib/PHPMailer/            PHPMailer 6.9.1 bundled (LGPL), see NOTICE.txt
  database/
    schema.sql                7 tables with CHECK constraints and indexes
    erd.png                   entity relationship diagram (7 tables, 3 foreign keys)
    seed.php                  rebuilds the database from schema.sql + demo data
  data/capstone.sqlite3       local database (never inside public/)
```

## Routes built so far

| route | file | note |
|---|---|---|
| (none) / `home` | HomeController | hero + three featured dishes |
| `menu` | MenuController::fromArray | PHP array in the model, no database |
| `menu-db` | MenuController::fromDatabase | SQLite via prepared statement, customer login required |
| `login` / `login-submit` / `logout` | AuthController | password_verify, session_regenerate_id |
| `api/menu.php` | api/menu.php | JSON, `?category=sushi` filter |
| `staff_login.php` | standalone | wrong login 401, `?denied=1` shows access denied |

Milestone 2 (built and live): cart, checkout, confirmation, payment, thankyou,
status, lookup, reorder, send_email/index.php.

| route | note |
|---|---|
| `cart` / `cart-add` / `cart-update` / `cart-remove` | session cart, sold-out refused, qty capped by stock |
| `checkout` / `checkout-submit` | name, phone, pickup or delivery, address required for delivery |
| `confirmation&id` | order written and stock decremented in one transaction, NZ-10xx number |
| `payment&id` / `payment-submit` | simulated card, sets payment_status paid, card never stored |
| `thankyou&id` | receipt |
| `status&id` | 6-step timeline, items, totals, order again |
| `lookup` / `lookup-submit` | order number plus last 4 digits of the phone |
| `reorder&id` | rebuilds the cart at today's prices, skips sold out |
| `send_email/index.php` | 4-field form, validation, support_tickets, two SMTP emails |

Milestone 3 (built and live): staff gate plus four staff screens.

| route | note |
|---|---|
| `staff/overview` | served total, open orders, oldest wait, sold-out count, 7-day table, top 5, latest 10 |
| `staff/inventory` / `staff/inventory-update` | stock edit, 0 marks the dish sold out, negative refused server-side |
| `staff/kitchen` | oldest first, LATE at 10 minutes unacknowledged, one-step button |
| `staff/orders` / `staff/orders/detail` | status filter, advance one step, cancel before ready and restock |
| `staff/logout` | clears the staff session |

Remaining: Documentation.pdf, ERD, the submission ZIP, the 5-8 slide deck and the video.

## Seed data

- 5 categories, 15 dishes, **1 sold out** (`Chicken karaage bento`, is_available = 0)
- 6 orders across `received, preparing, ready, picked_up, completed, cancelled`
- 1 customer (`demo@nazimi.example` / `Nazimi2026!`)
- 3 staff (`manager@`, `kitchen@`, `counter@nazimi.example` / `Kitchen2026!`)
- 1 support ticket

## Live on the teaching host (milestone 1)

```
https://learn599.asuscomm.com:4040/~s243190835/513/capstone/public/index.php
https://learn599.asuscomm.com:4040/~s243190835/513/capstone/public/index.php?route=menu
https://learn599.asuscomm.com:4040/~s243190835/513/capstone/public/index.php?route=menu-db
https://learn599.asuscomm.com:4040/~s243190835/513/capstone/public/api/menu.php
https://learn599.asuscomm.com:4040/~s243190835/513/capstone/public/staff_login.php
```

Database on the host: /data/home/s243190835/db/capstone.sqlite3 (outside public_html).
Uploaded one file at a time with deploy.py; a one-time setup.php copied the database
and was then deleted together with public/data/, so no .sqlite3 file is downloadable.

## Run locally

```
/Applications/XAMPP/xamppfiles/bin/php database/seed.php
cd public && /Applications/XAMPP/xamppfiles/bin/php -S 127.0.0.1:5391
open http://127.0.0.1:5391/
```

## Verified so far

- home, menu, login, menu-db, api all return 200; bad password returns 401
- menu (array) 15 cards, menu (SQLite) 15 cards after login, category filter works
- grid is 3 / 2 / 1 columns at 1440 / 768 / 375 with no horizontal scroll
- sold out dish shows the badge and a disabled button
- 0 console errors; every image resolves
- every query uses a bound parameter; all output passes through `e()`
