# CityCare Hospital Pharmacy Store — Task 1

This package contains the Task 1 database migrations and generated sample data for a Laravel application.

## Included files

- `database/migrations/...create_categories_table.php` — pharmacy categories.
- `database/migrations/...create_products_table.php` — catalogue products and stock.
- `database/migrations/...create_orders_table.php` — pickup order and customer contact fields.
- `database/migrations/...create_order_items_table.php` — products and quantities belonging to each order.
- `database/seeders/DatabaseSeeder.php` — 5 categories, 40 generated sample products, and 3 sample orders.

All people, contact details, products and orders are fictional demonstration data.

## Install into your Laravel project

Copy the `database` folder from this package into the root of your Laravel project. Configure `.env` with your SQLite or MySQL database connection.

For SQLite, create the database file if it does not exist:

```bash
touch database/database.sqlite
```

Set the `.env` values:

```env
DB_CONNECTION=sqlite
DB_DATABASE=/absolute/path/to/your-project/database/database.sqlite
```

For MySQL, use your database name, username and password in the normal Laravel `.env` settings.

## Run

```bash
php artisan migrate:fresh --seed
```

This drops and rebuilds the tables, then inserts the sample catalogue and orders. Do not run `migrate:fresh` on a database containing data you need to keep.

## Schema summary

| Table | Purpose |
|---|---|
| `categories` | Unique category names and slugs |
| `products` | Category, name, price, stock, image placeholder and active flag |
| `orders` | Customer contact, pickup method, order status and totals |
| `order_items` | Product snapshot, quantity, unit price and line total |

Order statuses used in the sample data: `pending`, `confirmed`, and `ready_for_pickup`.

## Verify

Open the database in DB Browser for SQLite or phpMyAdmin. Confirm that there are 5 rows in `categories`, 40 rows in `products`, 3 rows in `orders`, and 6 rows in `order_items`.
