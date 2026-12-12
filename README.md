# Order 66

claude --resume 3eee3c07-c089-4b3f-8697-cc01a3be4018

Order customized, Star Wars themed sandwiches online. This is a port of the original
`order-66` plain-PHP MVC project to Leaf MVC 5 (Blade views, Eloquent models, schema files, leafs/auth).

## Features

- Sign up with first name, name and a strong password. A Star Wars username (e.g. `vader42`) is generated for you.
- Log in / log out with the generated username (session auth via `leafs/auth`).
- Build a sandwich: bread, length (20 / 33 / 66 cm) and toppings grouped by category.
- List, edit and delete your own orders.
- Delete your account (removes all your orders too).

## Setup

Requires PHP 8.2+ and Composer.

```bash
composer install
cp .env.example .env        # if you don't have one yet
php leaf key:generate       # only for a fresh .env
php leaf db:migrate
php leaf db:seed
php leaf serve              # http://localhost:5500
```

The seed creates breads, lengths, topping categories, toppings and a demo user:
username `sithlord`, password `password`.

## Database

SQLite is used by default (`storage/app/db/database.sqlite`). To use MySQL like the original project,
set `DB_CONNECTION=mysql` and the `DB_*` keys in `.env`, then run `php leaf db:migrate` and `php leaf db:seed`.

Tables are defined as YAML files in `app/database/`:

| Table           | Purpose                                     |
|-----------------|---------------------------------------------|
| `users`         | Customers (firstname, name, username)       |
| `breads`        | Bread types                                 |
| `lengths`       | Sandwich lengths in cm                      |
| `categories`    | Topping categories                          |
| `toppings`      | Toppings, each belongs to a category        |
| `orders`        | A sandwich order (user, bread, length)      |
| `order_topping` | Pivot between orders and toppings           |

## Routes

| Method | URI                   | Action                              |
|--------|-----------------------|-------------------------------------|
| GET    | `/`                   | Start page                          |
| GET    | `/auth/login`         | Login form                          |
| POST   | `/auth/login`         | Log in                              |
| GET    | `/auth/logout`        | Log out                             |
| GET    | `/user/signup`        | Signup form                         |
| POST   | `/user/create`        | Create account                      |
| GET    | `/user`               | Account page                        |
| POST   | `/user/delete`        | Delete own account and orders       |
| GET    | `/order`              | Order form                          |
| POST   | `/order/create`       | Place order                         |
| GET    | `/order/show`         | List own orders                     |
| GET    | `/order/{id}/edit`    | Edit form                           |
| POST   | `/order/{id}/update`  | Save changes                        |
| POST   | `/order/{id}/delete`  | Delete order                        |
