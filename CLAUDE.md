# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Development Commands

### Core Laravel Commands
- `php artisan serve` - Start local development server
- `php artisan migrate` - Run database migrations
- `php artisan db:seed` - Seed database with sample data
- `php artisan config:cache` - Cache configuration files
- `php artisan route:cache` - Cache application routes
- `php artisan view:cache` - Cache Blade templates
- `php artisan cache:clear` - Clear application cache

### Testing
- `vendor/bin/phpunit` - Run all PHPUnit tests
- `vendor/bin/phpunit tests/Unit` - Run unit tests only
- `vendor/bin/phpunit tests/Feature` - Run feature tests only

### Code Quality
- `vendor/bin/php-cs-fixer fix` - Fix PHP code style (PSR-2)
- `composer install` - Install PHP dependencies
- `composer dump-autoload` - Regenerate autoload files

## Application Architecture

### Core Structure
This is a multi-tenant Laravel 9 POS application with modular architecture:

- **Base Application**: Standard Laravel MVC with extensive business logic
- **Modular System**: Uses `nwidart/laravel-modules` for feature modules
- **Active Modules**: 20+ modules including Accounting, CRM, Ecommerce, Manufacturing, Repair, etc.
- **License System**: Built-in license validation and verification system

### Key Directories
- `app/` - Core application models, controllers, and business logic
- `app/Http/helpers.php` - Global helper functions (auto-loaded)
- `resources/views/` - Blade templates
- `public/` - Web-accessible files and compiled assets
- `config/modules.php` - Module system configuration
- `modules_statuses.json` - Active/inactive module states

### Database & Models
- Uses MySQL with extensive relationships between POS entities
- Core models: Business, Transaction, Product, Contact, User
- Multi-location and multi-business support
- Complex inventory and accounting relationships

### Authentication & Permissions
- Laravel Passport for API authentication
- Spatie Laravel Permission for role-based access
- Multi-business user access control via UserContactAccess

### Payment Integrations
Multiple payment gateways configured:
- Stripe, PayPal, Razorpay, Paystack
- Regional gateways: MyFatoorah, Pesapal
- Cash register and denomination tracking

### Asset Management
- Laravel Mix for asset compilation (see `public/mix-manifest.json`)
- TinyMCE editor integration
- Barcode generation and printing capabilities
- PDF generation using DOMPDF and mPDF

### Key Configuration Files
- `.env.example` - Environment configuration template with POS-specific settings
- `config/constants.php` - Application-wide constants
- `config/modules.php` - Module system settings
- `.php_cs` - PHP CS Fixer configuration (PSR-2 standards)

### Development Notes
- Business logic heavily concentrated in models and controllers
- Extensive use of Laravel relationships and scopes
- Multi-language support via `lang/` directory
- Activity logging via Spatie ActivityLog
- Background job processing available via Laravel Queue

## Recent Feature Implementations

### VAT Tax Default Settings (2025-09-05)
**Location**: Product creation forms
**Files Modified**:
- `app/Http/Controllers/ProductController.php` - Added VAT tax lookup in `create()` and `quickAdd()` methods
- `resources/views/product/create.blade.php` - Updated tax defaults
- `resources/views/product/partials/quick_add_product.blade.php` - Updated tax defaults

**Feature Details**:
- Automatically selects VAT tax rate as default when creating products
- Sets "Inclusive" as default for Selling Price Tax Type (instead of "Exclusive")
- Applies to both "Add New Product" regular form and "Quick Add Product" modal
- Dynamic VAT lookup: `TaxRate::where('business_id', $business_id)->where('name', 'like', '%VAT%')->first()?->id`

**Implementation Pattern**:
1. Controller passes `$vat_tax_id` to view
2. Form uses `$vat_tax_id` as default selected value for tax dropdown
3. Form uses `'inclusive'` as default for tax_type dropdown
4. Maintains backward compatibility with duplicate product functionality