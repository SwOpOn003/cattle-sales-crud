# Cattle Sales Listings (Laravel CRUD Module)

This package mirrors the structure of your original CRUD project and provides a ready-to-drop-in module for managing **Cattle Sales Listings** with fields:
- `type` (string)
- `weight` (decimal)
- `price` (decimal)
- `seller_info` (text)

## How to install into an existing Laravel app

1. **Copy files** into your Laravel project, preserving folders:
   - `app/Models/CattleListing.php`
   - `app/Http/Controllers/CattleListingController.php`
   - `database/migrations/*create_cattle_listings_table.php`
   - `resources/views/cattle_listings/*`
   - `routes` update: add the snippet from `routes-web-snippet.php` to your `routes/web.php`

2. **Run migration**
```bash
php artisan migrate
```

3. **Visit in browser**
```
/cattle-listings
```

That's it. Uses Bootstrap 5 for simple UI just like the original.
