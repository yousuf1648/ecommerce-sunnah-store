# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Stack

Laravel 5.8 on PHP ^7.1.3 (old — avoid newer PHP/Laravel syntax and APIs). Blade views in `resources/views`; frontend assets via Laravel Mix 4 (`webpack.mix.js`, Bootstrap 4, Vue 2). Models live flat in `app/` (e.g. `app/Product.php`), not `app/Models`.

## Commands

- Setup: `composer install`, copy `.env.example` to `.env`, `php artisan key:generate`, `php artisan migrate`
- Serve: `php artisan serve`
- Assets: `npm run dev` / `npm run watch` / `npm run prod`
- Tests: `vendor/bin/phpunit`; single test: `vendor/bin/phpunit --filter testName` (or pass a file path). Only the default example tests exist.

## Architecture

Single-store e-commerce site (Bangladesh market: bKash and SSLCommerz payments, SMS notifications). Routing is all in `routes/web.php`, split by role via middleware groups, each with its own controller namespace:

- Public storefront: root-level controllers (`HomeController`, `PageController`, `FilterController`, `CartController`, `CheckoutURLController`, `RegistrationController`, `SitemapController`).
- `admin.` prefix `/admin` — `Admin\*` controllers, middleware `auth,admin` (products, pricing, orders, coupons, affiliates, banners, policies, etc.).
- `user.` prefix `/user` — `User\*`, middleware `auth,user` (checkout, wishlist, settings).
- `editor.` and `affiliate.` — role-specific dashboards (`Editor\*`, `Affiliate\*`), with matching `*Middleware` classes in `app/Http/Middleware`.
- `routes/api.php` has a single endpoint, `/api/software-sale-confirm`, used by an external accounting/inventory software to mark orders synced (`Api\ApiController`).

Key points that span files:

- **Business logic lives in `app/Helpers/helpers.php`**, autoloaded globally via composer `files` (run `composer dump-autoload` after adding new files, not after editing this one). It holds product pricing (`price`), variant/unit lookups (`units`, `product_unit`, `variant`), coupon discounts (`coupon_discount`), shipping (`shipping_charge`, `citys`), affiliate commission/balance (`affi_*`), and `sms_send`. Views call these helpers directly, so check there before changing pricing, shipping or coupon behavior.
- **Product variants** are modelled with `Unit` / `UnitValue` (e.g. size, color), `ProductUnit` (units a product uses) and `ProductPrice` (price per variant combination, identified by a variant code).
- **Orders**: `Order` + `OrderProduct`, with status pages in `Admin\OrderController` (pending → confirmed → processing → delivered → successed, plus refund/canceled). Checkout POST routes use obscure suffixed URLs (e.g. `checkout-post-sdklfjei6sd5f9e`); keep route names/URLs consistent when editing.
- **Payments**: bKash checkout-URL flow in `CheckoutURLController` (callback, refund, refund-status); SSLCommerz in `SslCommerzPaymentController` with the client in `app/Library/SslCommerz`.
- **Affiliate system**: affiliates earn commissions per order; admin manages payments (`Admin\AffiliateController`, `Admin\PaymentController`), affiliates view via `Affiliate\*`.
- Sessions use the `file` driver with a very long lifetime; queue is `sync`.

## Gotchas

- `app/Helpers/helpers.php` contains hardcoded SMS API credentials and endpoint; do not copy or expand this pattern — prefer config/env for new integrations.
- `help.txt` is a scratch snippet (pushing categories to an external accounts API), not documentation.
