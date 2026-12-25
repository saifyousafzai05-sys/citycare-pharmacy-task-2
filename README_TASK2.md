# CityCare Hospital Pharmacy Store — Task 2

This folder contains the individual Laravel code for **Task 2: Responsive storefront with search, category filter and cart**.

## Included features

- Responsive product grid and product detail page
- Product search by name and description
- Category filter
- Pagination that keeps search/filter query values
- Session-based cart: add, update quantity and remove
- Cart survives page reloads through Laravel sessions
- Running total and empty-cart state
- Mobile-friendly CSS

## Laravel version

Written for a standard Laravel 10/11/12 application using Blade and Eloquent.

## Important: expected Task 1 database structure

This code expects these existing models and fields from Task 1:

### `Product` model/table
- `id`
- `category_id`
- `name`
- `description` (nullable)
- `price`
- `image` (nullable; image path stored under `storage/app/public`, or a full HTTP(S) URL)

### `Category` model/table
- `id`
- `name`

The `Product` model must have this relationship:

```php
public function category()
{
    return $this->belongsTo(Category::class);
}
```

If your Task 1 database uses different column names, update the controller and Blade references to match your actual schema. Do not create duplicate migrations if these tables already exist.

## Installation

1. Extract this ZIP into your Laravel project.
2. Copy the `app`, `resources`, `routes`, and `public` folders into the Laravel project. Merge folders and keep your existing unrelated files.
3. Add the `category()` relationship to `app/Models/Product.php` if it is missing.
4. Make sure `Product` and `Category` models exist and the database has sample products/categories.
5. If using locally stored product images, run:

```bash
php artisan storage:link
```

6. Clear cached routes/views:

```bash
php artisan optimize:clear
```

7. Start Laravel:

```bash
php artisan serve
```

Open `http://127.0.0.1:8000`.

## Cart storage note

Cart item IDs and quantities are stored in Laravel's session under the `cart` key. Product details and prices are loaded from the database when the cart page is displayed. The cart therefore remains available across page reloads while the same browser session is active. Laravel's session driver must be configured correctly in `.env` (the default `file` driver is suitable for local development).

## Routes

| Method | URL | Purpose |
|---|---|---|
| GET | `/` | Storefront, search, category filter and pagination |
| GET | `/products/{product}` | Product detail |
| GET | `/cart` | View cart and total |
| POST | `/cart/{product}` | Add product to cart |
| PATCH | `/cart/{product}` | Update quantity |
| DELETE | `/cart/{product}` | Remove product |

## Test checklist

- Search for a product by its name.
- Search for a word in a product description.
- Filter by category and combine the filter with search.
- Move between product listing pages; filters should remain selected.
- Open a product detail page and add it to cart.
- Add the same product again and check its quantity increases.
- Update quantity and confirm the total changes.
- Remove an item and confirm it disappears.
- Reload the cart page and confirm items remain.
- Empty the cart and confirm the empty-cart message appears.
- Test at a phone-width viewport.

## Scope note

This is Task 2 only. Pickup checkout, order creation, staff login, roles, order management, automated tests and deployment belong to later tasks in the supplied project brief. No online payment is implemented here.
