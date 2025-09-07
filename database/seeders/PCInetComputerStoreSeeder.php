<?php

namespace Database\Seeders;

use App\Business;
use App\BusinessLocation;
use App\User;
use App\Contact;
use App\Category;
use App\Brands;
use App\Product;
use App\ProductVariation;
use App\Variation;
use App\VariationLocationDetails;
use App\TaxRate;
use App\Unit;
use App\InvoiceScheme;
use App\InvoiceLayout;
use App\Currency;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Carbon\Carbon;

class PCInetComputerStoreSeeder extends Seeder
{
    private $business_id;
    private $admin_user_id;
    private $location_ids = [];
    private $category_ids = [];
    private $brand_ids = [];
    private $unit_ids = [];
    private $tax_rate_id;

    /**
     * Run the database seeds.
     * 
     * Creates complete sample data for PCInet Computer Trading and Services including:
     * - 1 Business with Philippine Peso currency and VAT settings
     * - 6 Business locations (Warehouse + 5 branches across Philippines)
     * - 38 Computer hardware products with realistic pricing
     * - 22 Computer brands (ASUS, Acer, HP, Dell, Intel, AMD, etc.)
     * - 12 Product categories (Laptops, Desktops, CPUs, RAM, Storage, etc.)
     * - 5 Admin/Manager/Cashier users with proper roles
     * - 5 Computer suppliers with Philippine addresses
     * - Philippine VAT tax rates (12%)
     * - Professional invoice layouts
     * - Stock levels across all locations
     *
     * @return void
     */
    public function run()
    {
        try {
            DB::beginTransaction();
            
            $this->command->info('Starting PCInet Computer Store seeder...');
            
            // Disable foreign key checks for seeding
            DB::statement('SET FOREIGN_KEY_CHECKS = 0');
            
            $this->createBusiness();
            $this->createTaxRates();
            $this->createInvoiceSchemes();
            $this->createInvoiceLayouts();
            $this->createBusinessLocations();
            $this->createUnits();
            $this->createAdminUser();
            $this->createRolesAndPermissions();
            $this->createUsers();
            $this->createBrands();
            $this->createCategories();
            $this->createSuppliers();
            $this->createProducts();
            
            // Re-enable foreign key checks
            DB::statement('SET FOREIGN_KEY_CHECKS = 1');
            
            DB::commit();
            
            $this->command->info('PCInet Computer Store seeder completed successfully!');
            $this->command->info('Business ID: ' . $this->business_id);
            $this->command->info('Admin Login: admin@pcinet.ph / password123');
            
        } catch (\Exception $e) {
            DB::rollback();
            $this->command->error('Seeder failed: ' . $e->getMessage());
            throw $e;
        }
    }

    private function createBusiness()
    {
        $this->command->info('Creating business...');
        
        // Get Philippines currency ID
        $php_currency = Currency::where('code', 'PHP')->first();
        if (!$php_currency) {
            throw new \Exception('Philippine Peso (PHP) currency not found. Please run CurrenciesTableSeeder first.');
        }

        $shortcuts = '{"pos":{"express_checkout":"shift+e","pay_n_ckeckout":"shift+p","draft":"shift+d","cancel":"shift+c","edit_discount":"shift+i","edit_order_tax":"shift+t","add_payment_row":"shift+r","finalize_payment":"shift+f","recent_product_quantity":"f2","add_new_product":"f4"}}';
        
        $prefixes = '{"purchase":"PO","stock_transfer":"ST","stock_adjustment":"SA","sell_return":"CN","expense":"EP","contacts":"CO","purchase_payment":"PP","sell_payment":"SP","business_location":"BL"}';

        $enabled_modules = [
            'purchases', 'add_sale', 'pos_sale', 'stock_transfers', 
            'stock_adjustment', 'expenses', 'account', 'brand', 
            'category', 'unit', 'tax', 'supplier'
        ];

        $business = Business::firstOrCreate([
            'name' => 'PCInet Computer Trading and Services'
        ], [
            'currency_id' => $php_currency->id,
            'start_date' => '2024-01-01',
            'tax_number_1' => '123-456-789-000',
            'tax_label_1' => 'TIN',
            'tax_number_2' => 'VAT-2024-001',
            'tax_label_2' => 'VAT Registration',
            'default_sales_tax' => null,
            'default_profit_percent' => '30.00',
            'time_zone' => 'Asia/Manila',
            'fy_start_month' => '1',
            'accounting_method' => 'fifo',
            'default_sales_discount' => '5.00',
            'sell_price_tax' => 'includes',
            'sku_prefix' => 'PCINET',
            'enable_product_expiry' => '0',
            'expiry_type' => 'add_expiry',
            'on_product_expiry' => 'keep_selling',
            'stop_selling_before' => '0',
            'enable_tooltip' => '1',
            'purchase_in_diff_currency' => '0',
            'p_exchange_rate' => '1.000',
            'transaction_edit_days' => '30',
            'stock_expiry_alert_days' => '30',
            'keyboard_shortcuts' => $shortcuts,
            'pos_settings' => '{"disable_pay_checkout":0,"disable_draft":0,"disable_express_checkout":0,"hide_product_suggestion":0,"hide_recent_trans":0,"disable_discount":0,"disable_order_tax":0,"is_pos_subtotal_editable":0}',
            'enable_brand' => '1',
            'enable_category' => '1',
            'enable_sub_category' => '1',
            'enable_price_tax' => '1',
            'enable_purchase_status' => '1',
            'enable_lot_number' => '0',
            'enable_racks' => '1',
            'enable_row' => '1',
            'enable_position' => '1',
            'enable_editing_product_from_purchase' => '1',
            'item_addition_method' => '1',
            'enable_inline_tax' => '1',
            'currency_symbol_placement' => 'before',
            'enabled_modules' => $enabled_modules,
            'date_format' => 'm/d/Y',
            'time_format' => '12',
            'ref_no_prefixes' => $prefixes,
            'common_settings' => '{"enable_product_warranty":"1","default_datatable_page_entries":"25"}'
        ]);

        $this->business_id = $business->id;
    }

    private function createTaxRates()
    {
        $this->command->info('Creating tax rates...');
        
        // Philippine VAT (12%)
        $vat_rate = TaxRate::firstOrCreate([
            'business_id' => $this->business_id,
            'name' => 'VAT'
        ], [
            'amount' => '12.00',
            'is_tax_group' => '0'
        ]);

        $this->tax_rate_id = $vat_rate->id;

        // Zero rate for tax-exempt items
        TaxRate::firstOrCreate([
            'business_id' => $this->business_id,
            'name' => 'Tax Exempt'
        ], [
            'amount' => '0.00',
            'is_tax_group' => '0'
        ]);
    }

    private function createInvoiceSchemes()
    {
        $this->command->info('Creating invoice schemes...');
        
        InvoiceScheme::firstOrCreate([
            'business_id' => $this->business_id,
            'name' => 'Default'
        ], [
            'scheme_type' => 'blank',
            'prefix' => 'INV',
            'start_number' => 1,
            'invoice_count' => 0,
            'total_digits' => 4,
            'is_default' => 1
        ]);
    }

    private function createInvoiceLayouts()
    {
        $this->command->info('Creating invoice layouts...');
        
        InvoiceLayout::firstOrCreate([
            'business_id' => $this->business_id,
            'name' => 'Default Layout'
        ], [
            'header_text' => 'PCInet Computer Trading and Services',
            'invoice_no_prefix' => 'Invoice No.',
            'quotation_no_prefix' => 'Quotation No.',
            'invoice_heading' => 'INVOICE',
            'sub_heading_line1' => 'Computer Hardware & Accessories',
            'sub_heading_line2' => 'Sales & Service',
            'sub_heading_line3' => null,
            'sub_heading_line4' => null,
            'sub_heading_line5' => null,
            'invoice_heading_not_paid' => 'INVOICE',
            'invoice_heading_paid' => 'INVOICE',
            'quotation_heading' => 'QUOTATION',
            'sub_total_label' => 'Subtotal',
            'discount_label' => 'Discount',
            'tax_label' => 'Tax',
            'total_label' => 'Total',
            'total_due_label' => 'Total Due',
            'paid_label' => 'Total Paid',
            'show_client_id' => 1,
            'client_id_label' => 'Customer ID',
            'client_tax_label' => 'Tax Number',
            'date_label' => 'Date',
            'show_time' => 1,
            'show_brand' => 1,
            'show_sku' => 1,
            'show_cat_code' => 1,
            'show_sale_description' => 0,
            'table_product_label' => 'Product',
            'table_qty_label' => 'Quantity',
            'table_unit_price_label' => 'Unit Price',
            'table_subtotal_label' => 'Subtotal',
            'cat_code_label' => 'Code',
            'show_logo' => 0,
            'show_business_name' => 1,
            'show_location_name' => 1,
            'show_landmark' => 1,
            'show_city' => 1,
            'show_state' => 1,
            'show_zip_code' => 1,
            'show_country' => 1,
            'show_mobile_number' => 1,
            'show_alternate_number' => 0,
            'show_email' => 1,
            'show_tax_1' => 1,
            'show_tax_2' => 0,
            'show_barcode' => 0,
            'show_payments' => 1,
            'show_customer' => 1,
            'customer_label' => 'Customer',
            'highlight_color' => '#007bff',
            'footer_text' => 'Thank you for your business!',
            'is_default' => 1,
            'design' => 'classic',
            'cn_heading' => 'Credit Note',
            'cn_no_label' => 'Credit Note No.',
            'cn_amount_label' => 'Credit Amount'
        ]);
    }

    private function createBusinessLocations()
    {
        $this->command->info('Creating business locations...');
        
        $locations = [
            [
                'name' => 'PCInet Warehouse (Main)',
                'landmark' => 'Industrial Area',
                'country' => 'Philippines',
                'state' => 'Metro Manila',
                'city' => 'Quezon City',
                'zip_code' => '1100',
                'mobile' => '+63 917 123 4567',
                'email' => 'warehouse@pcinet.ph',
                'location_id' => 'WH001'
            ],
            [
                'name' => 'PCInet Main Store',
                'landmark' => 'Gilmore IT Center',
                'country' => 'Philippines',
                'state' => 'Metro Manila',
                'city' => 'Quezon City',
                'zip_code' => '1100',
                'mobile' => '+63 917 234 5678',
                'email' => 'main@pcinet.ph',
                'location_id' => 'MS001'
            ],
            [
                'name' => 'PCInet Bambang Branch',
                'landmark' => 'Town Center',
                'country' => 'Philippines',
                'state' => 'Nueva Vizcaya',
                'city' => 'Bambang',
                'zip_code' => '3702',
                'mobile' => '+63 917 345 6789',
                'email' => 'bambang@pcinet.ph',
                'location_id' => 'BB001'
            ],
            [
                'name' => 'PCInet Santiago Branch',
                'landmark' => 'City Mall',
                'country' => 'Philippines',
                'state' => 'Isabela',
                'city' => 'Santiago',
                'zip_code' => '3311',
                'mobile' => '+63 917 456 7890',
                'email' => 'santiago@pcinet.ph',
                'location_id' => 'SB001'
            ],
            [
                'name' => 'PCInet Tuguegarao Branch',
                'landmark' => 'Regional Shopping Center',
                'country' => 'Philippines',
                'state' => 'Cagayan',
                'city' => 'Tuguegarao',
                'zip_code' => '3500',
                'mobile' => '+63 917 567 8901',
                'email' => 'tuguegarao@pcinet.ph',
                'location_id' => 'TB001'
            ],
            [
                'name' => 'PCInet Baguio Branch',
                'landmark' => 'Session Road',
                'country' => 'Philippines',
                'state' => 'Benguet',
                'city' => 'Baguio',
                'zip_code' => '2600',
                'mobile' => '+63 917 678 9012',
                'email' => 'baguio@pcinet.ph',
                'location_id' => 'BG001'
            ]
        ];

        foreach ($locations as $index => $location_data) {
            $location = BusinessLocation::firstOrCreate([
                'business_id' => $this->business_id,
                'name' => $location_data['name']
            ], array_merge($location_data, [
                'invoice_scheme_id' => 1,
                'invoice_layout_id' => 1,
                'sale_invoice_layout_id' => 1,
                'print_receipt_on_invoice' => 1,
                'receipt_printer_type' => 'browser',
                'is_active' => 1,
                'default_payment_accounts' => '{"cash":{"is_enabled":"1"},"card":{"is_enabled":"1"},"cheque":{"is_enabled":"1"},"bank_transfer":{"is_enabled":"1"},"other":{"is_enabled":"1"},"gcash":{"is_enabled":"1"},"paymaya":{"is_enabled":"1"}}'
            ]));

            $this->location_ids[] = $location->id;
        }
    }

    private function createUnits()
    {
        $this->command->info('Creating units...');
        
        $units = [
            ['actual_name' => 'Pieces', 'short_name' => 'Pcs', 'allow_decimal' => 0],
            ['actual_name' => 'Sets', 'short_name' => 'Sets', 'allow_decimal' => 0],
            ['actual_name' => 'Boxes', 'short_name' => 'Box', 'allow_decimal' => 0],
            ['actual_name' => 'Meters', 'short_name' => 'm', 'allow_decimal' => 1],
            ['actual_name' => 'Liters', 'short_name' => 'L', 'allow_decimal' => 1]
        ];

        foreach ($units as $unit_data) {
            $unit = Unit::firstOrCreate([
                'business_id' => $this->business_id,
                'actual_name' => $unit_data['actual_name']
            ], $unit_data);

            $this->unit_ids[$unit_data['short_name']] = $unit->id;
        }
    }

    private function createAdminUser()
    {
        $this->command->info('Creating admin user...');
        
        $admin = User::firstOrCreate([
            'username' => 'admin-pcinet',
            'business_id' => $this->business_id
        ], [
            'surname' => 'Mr.',
            'first_name' => 'Admin',
            'last_name' => 'PCInet',
            'email' => 'admin@pcinet.ph',
            'password' => Hash::make('password123'),
            'language' => 'en',
            'contact_no' => '+63 917 123 4567',
            'address' => 'Gilmore IT Center, Quezon City',
            'is_cmmsn_agnt' => 0,
            'cmmsn_percent' => '0.00'
        ]);

        $this->admin_user_id = $admin->id;

        // Update business owner
        Business::where('id', $this->business_id)->update(['owner_id' => $admin->id]);
    }

    private function createRolesAndPermissions()
    {
        $this->command->info('Creating roles and permissions...');
        
        // Create roles specific to the business
        $admin_role = Role::firstOrCreate(['name' => 'Admin#' . $this->business_id], ['guard_name' => 'web']);
        $manager_role = Role::firstOrCreate(['name' => 'Manager#' . $this->business_id], ['guard_name' => 'web']);
        $cashier_role = Role::firstOrCreate(['name' => 'Cashier#' . $this->business_id], ['guard_name' => 'web']);

        // Assign admin role to admin user
        $admin_user = User::find($this->admin_user_id);
        if (!$admin_user->hasRole($admin_role)) {
            $admin_user->assignRole($admin_role);
        }
    }

    private function createUsers()
    {
        $this->command->info('Creating users...');
        
        $users = [
            [
                'surname' => 'Ms.',
                'first_name' => 'Maria',
                'last_name' => 'Santos',
                'username' => 'maria.santos',
                'email' => 'maria@pcinet.ph',
                'contact_no' => '+63 917 234 5678',
                'address' => 'Bambang, Nueva Vizcaya',
                'role' => 'Manager#' . $this->business_id
            ],
            [
                'surname' => 'Mr.',
                'first_name' => 'Juan',
                'last_name' => 'Dela Cruz',
                'username' => 'juan.delacruz',
                'email' => 'juan@pcinet.ph',
                'contact_no' => '+63 917 345 6789',
                'address' => 'Santiago, Isabela',
                'role' => 'Manager#' . $this->business_id
            ],
            [
                'surname' => 'Ms.',
                'first_name' => 'Ana',
                'last_name' => 'Reyes',
                'username' => 'ana.reyes',
                'email' => 'ana@pcinet.ph',
                'contact_no' => '+63 917 456 7890',
                'address' => 'Tuguegarao, Cagayan',
                'role' => 'Cashier#' . $this->business_id
            ],
            [
                'surname' => 'Mr.',
                'first_name' => 'Pedro',
                'last_name' => 'Garcia',
                'username' => 'pedro.garcia',
                'email' => 'pedro@pcinet.ph',
                'contact_no' => '+63 917 567 8901',
                'address' => 'Baguio, Benguet',
                'role' => 'Cashier#' . $this->business_id
            ]
        ];

        foreach ($users as $user_data) {
            $role = $user_data['role'];
            unset($user_data['role']);

            $user = User::firstOrCreate([
                'username' => $user_data['username'],
                'business_id' => $this->business_id
            ], array_merge($user_data, [
                'password' => Hash::make('password123'),
                'language' => 'en',
                'is_cmmsn_agnt' => 0,
                'cmmsn_percent' => '0.00'
            ]));

            $role_obj = Role::where('name', $role)->first();
            if ($role_obj && !$user->hasRole($role_obj)) {
                $user->assignRole($role_obj);
            }
        }
    }

    private function createBrands()
    {
        $this->command->info('Creating brands...');
        
        $brands = [
            'ASUS', 'Acer', 'HP', 'Dell', 'Lenovo', 'MSI', 'Gigabyte', 
            'Intel', 'AMD', 'NVIDIA', 'Corsair', 'Kingston', 'Samsung',
            'Western Digital', 'Seagate', 'Logitech', 'Razer', 'SteelSeries',
            'EVGA', 'Cooler Master', 'Thermaltake', 'Fractal Design'
        ];

        foreach ($brands as $brand_name) {
            $brand = Brands::firstOrCreate([
                'business_id' => $this->business_id,
                'name' => $brand_name
            ], [
                'description' => 'Premium ' . $brand_name . ' products'
            ]);

            $this->brand_ids[$brand_name] = $brand->id;
        }
    }

    private function createCategories()
    {
        $this->command->info('Creating categories...');
        
        $categories = [
            ['name' => 'Laptops', 'category_type' => 'product', 'parent_id' => 0, 'short_code' => 'LP'],
            ['name' => 'Desktops', 'category_type' => 'product', 'parent_id' => 0, 'short_code' => 'DT'],
            ['name' => 'Processors', 'category_type' => 'product', 'parent_id' => 0, 'short_code' => 'CPU'],
            ['name' => 'Memory (RAM)', 'category_type' => 'product', 'parent_id' => 0, 'short_code' => 'RAM'],
            ['name' => 'Storage', 'category_type' => 'product', 'parent_id' => 0, 'short_code' => 'STG'],
            ['name' => 'Graphics Cards', 'category_type' => 'product', 'parent_id' => 0, 'short_code' => 'GPU'],
            ['name' => 'Motherboards', 'category_type' => 'product', 'parent_id' => 0, 'short_code' => 'MB'],
            ['name' => 'Power Supplies', 'category_type' => 'product', 'parent_id' => 0, 'short_code' => 'PSU'],
            ['name' => 'PC Cases', 'category_type' => 'product', 'parent_id' => 0, 'short_code' => 'CASE'],
            ['name' => 'Monitors', 'category_type' => 'product', 'parent_id' => 0, 'short_code' => 'MON'],
            ['name' => 'Peripherals', 'category_type' => 'product', 'parent_id' => 0, 'short_code' => 'PER'],
            ['name' => 'Accessories', 'category_type' => 'product', 'parent_id' => 0, 'short_code' => 'ACC']
        ];

        foreach ($categories as $category_data) {
            $category = Category::firstOrCreate([
                'business_id' => $this->business_id,
                'name' => $category_data['name']
            ], $category_data);

            $this->category_ids[$category_data['name']] = $category->id;
        }
    }

    private function createSuppliers()
    {
        $this->command->info('Creating suppliers...');
        
        $suppliers = [
            [
                'supplier_business_name' => 'TechHub Distribution Inc.',
                'name' => 'TechHub Distribution',
                'email' => 'orders@techhub.ph',
                'mobile' => '+63 917 111 2222',
                'address_line_1' => '123 Tech Street, Ortigas Center',
                'city' => 'Pasig',
                'state' => 'Metro Manila',
                'country' => 'Philippines',
                'zip_code' => '1605'
            ],
            [
                'supplier_business_name' => 'Digital Solutions Corp.',
                'name' => 'Digital Solutions',
                'email' => 'supply@digitalsol.ph',
                'mobile' => '+63 917 333 4444',
                'address_line_1' => '456 Innovation Ave, BGC',
                'city' => 'Taguig',
                'state' => 'Metro Manila',
                'country' => 'Philippines',
                'zip_code' => '1634'
            ],
            [
                'supplier_business_name' => 'Computer World Trading',
                'name' => 'Computer World',
                'email' => 'sales@compworld.ph',
                'mobile' => '+63 917 555 6666',
                'address_line_1' => '789 Hardware Blvd, Gilmore',
                'city' => 'Quezon City',
                'state' => 'Metro Manila',
                'country' => 'Philippines',
                'zip_code' => '1100'
            ],
            [
                'supplier_business_name' => 'Manila Electronics Supply',
                'name' => 'Manila Electronics',
                'email' => 'procurement@manilaelec.ph',
                'mobile' => '+63 917 777 8888',
                'address_line_1' => '321 Component Road, Binondo',
                'city' => 'Manila',
                'state' => 'Metro Manila',
                'country' => 'Philippines',
                'zip_code' => '1006'
            ],
            [
                'supplier_business_name' => 'Northern Luzon IT Supplies',
                'name' => 'Northern IT Supplies',
                'email' => 'orders@northernit.ph',
                'mobile' => '+63 917 999 0000',
                'address_line_1' => '654 IT Plaza, University Town',
                'city' => 'Baguio',
                'state' => 'Benguet',
                'country' => 'Philippines',
                'zip_code' => '2600'
            ]
        ];

        foreach ($suppliers as $supplier_data) {
            Contact::firstOrCreate([
                'business_id' => $this->business_id,
                'supplier_business_name' => $supplier_data['supplier_business_name']
            ], array_merge($supplier_data, [
                'type' => 'supplier',
                'contact_id' => 'SUP-' . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT),
                'tax_number' => rand(100000000, 999999999) . '-' . rand(100, 999),
                'pay_term_number' => 30,
                'pay_term_type' => 'days',
                'credit_limit' => 500000.00,
                'is_default' => 0
            ]));
        }
    }

    private function createProducts()
    {
        $this->command->info('Creating products...');
        
        $products = [
            // Laptops
            [
                'name' => 'ASUS ROG Strix G15 Gaming Laptop',
                'brand' => 'ASUS',
                'category' => 'Laptops',
                'sku' => 'ASUS-LP-001',
                'purchase_price' => 65000.00,
                'selling_price' => 75000.00,
                'alert_quantity' => 5,
                'description' => '15.6" FHD, AMD Ryzen 7, 16GB RAM, 512GB SSD, RTX 3060'
            ],
            [
                'name' => 'Acer Aspire 5 Slim Laptop',
                'brand' => 'Acer',
                'category' => 'Laptops',
                'sku' => 'ACER-LP-001',
                'purchase_price' => 35000.00,
                'selling_price' => 42000.00,
                'alert_quantity' => 8,
                'description' => '15.6" FHD, Intel Core i5, 8GB RAM, 512GB SSD'
            ],
            [
                'name' => 'HP Pavilion Gaming Laptop',
                'brand' => 'HP',
                'category' => 'Laptops',
                'sku' => 'HP-LP-001',
                'purchase_price' => 55000.00,
                'selling_price' => 65000.00,
                'alert_quantity' => 6,
                'description' => '15.6" FHD, Intel Core i7, 16GB RAM, 1TB SSD, GTX 1650'
            ],
            [
                'name' => 'Dell Inspiron 15 3000',
                'brand' => 'Dell',
                'category' => 'Laptops',
                'sku' => 'DELL-LP-001',
                'purchase_price' => 28000.00,
                'selling_price' => 35000.00,
                'alert_quantity' => 10,
                'description' => '15.6" HD, Intel Core i3, 8GB RAM, 256GB SSD'
            ],
            [
                'name' => 'Lenovo ThinkPad E15',
                'brand' => 'Lenovo',
                'category' => 'Laptops',
                'sku' => 'LEN-LP-001',
                'purchase_price' => 45000.00,
                'selling_price' => 55000.00,
                'alert_quantity' => 7,
                'description' => '15.6" FHD, Intel Core i5, 16GB RAM, 512GB SSD'
            ],

            // Desktops
            [
                'name' => 'ASUS ROG Strix GT15 Gaming Desktop',
                'brand' => 'ASUS',
                'category' => 'Desktops',
                'sku' => 'ASUS-DT-001',
                'purchase_price' => 75000.00,
                'selling_price' => 90000.00,
                'alert_quantity' => 3,
                'description' => 'Intel Core i7, 16GB RAM, 1TB SSD, RTX 3070'
            ],
            [
                'name' => 'HP Pavilion Desktop',
                'brand' => 'HP',
                'category' => 'Desktops',
                'sku' => 'HP-DT-001',
                'purchase_price' => 40000.00,
                'selling_price' => 50000.00,
                'alert_quantity' => 5,
                'description' => 'Intel Core i5, 12GB RAM, 512GB SSD'
            ],

            // Processors
            [
                'name' => 'Intel Core i7-12700K',
                'brand' => 'Intel',
                'category' => 'Processors',
                'sku' => 'INTEL-CPU-001',
                'purchase_price' => 18000.00,
                'selling_price' => 22000.00,
                'alert_quantity' => 10,
                'description' => '12th Gen, 12-Core, 20-Thread, 3.6GHz Base, 5.0GHz Max'
            ],
            [
                'name' => 'AMD Ryzen 7 5800X',
                'brand' => 'AMD',
                'category' => 'Processors',
                'sku' => 'AMD-CPU-001',
                'purchase_price' => 16000.00,
                'selling_price' => 20000.00,
                'alert_quantity' => 12,
                'description' => '8-Core, 16-Thread, 3.8GHz Base, 4.7GHz Max'
            ],
            [
                'name' => 'Intel Core i5-12600K',
                'brand' => 'Intel',
                'category' => 'Processors',
                'sku' => 'INTEL-CPU-002',
                'purchase_price' => 12000.00,
                'selling_price' => 15000.00,
                'alert_quantity' => 15,
                'description' => '12th Gen, 10-Core, 16-Thread, 3.7GHz Base, 4.9GHz Max'
            ],
            [
                'name' => 'AMD Ryzen 5 5600X',
                'brand' => 'AMD',
                'category' => 'Processors',
                'sku' => 'AMD-CPU-002',
                'purchase_price' => 10000.00,
                'selling_price' => 13000.00,
                'alert_quantity' => 18,
                'description' => '6-Core, 12-Thread, 3.7GHz Base, 4.6GHz Max'
            ],

            // Memory (RAM)
            [
                'name' => 'Corsair Vengeance LPX 16GB DDR4-3200',
                'brand' => 'Corsair',
                'category' => 'Memory (RAM)',
                'sku' => 'CORS-RAM-001',
                'purchase_price' => 3500.00,
                'selling_price' => 4500.00,
                'alert_quantity' => 25,
                'description' => '2x8GB Kit, DDR4-3200, C16, Black Heat Spreader'
            ],
            [
                'name' => 'Kingston Fury Beast 32GB DDR4-3200',
                'brand' => 'Kingston',
                'category' => 'Memory (RAM)',
                'sku' => 'KING-RAM-001',
                'purchase_price' => 6000.00,
                'selling_price' => 8000.00,
                'alert_quantity' => 15,
                'description' => '2x16GB Kit, DDR4-3200, C16, RGB Lightning'
            ],
            [
                'name' => 'Corsair Vengeance RGB Pro 16GB DDR4-3600',
                'brand' => 'Corsair',
                'category' => 'Memory (RAM)',
                'sku' => 'CORS-RAM-002',
                'purchase_price' => 4000.00,
                'selling_price' => 5200.00,
                'alert_quantity' => 20,
                'description' => '2x8GB Kit, DDR4-3600, C18, Dynamic RGB Lighting'
            ],

            // Storage
            [
                'name' => 'Samsung 980 PRO 1TB NVMe SSD',
                'brand' => 'Samsung',
                'category' => 'Storage',
                'sku' => 'SAMS-SSD-001',
                'purchase_price' => 6000.00,
                'selling_price' => 8000.00,
                'alert_quantity' => 20,
                'description' => '1TB NVMe M.2, PCIe 4.0, Up to 7,000MB/s Read'
            ],
            [
                'name' => 'Western Digital Blue 2TB HDD',
                'brand' => 'Western Digital',
                'category' => 'Storage',
                'sku' => 'WD-HDD-001',
                'purchase_price' => 2800.00,
                'selling_price' => 3600.00,
                'alert_quantity' => 30,
                'description' => '2TB 7200RPM, SATA 6Gb/s, 256MB Cache'
            ],
            [
                'name' => 'Kingston NV2 500GB NVMe SSD',
                'brand' => 'Kingston',
                'category' => 'Storage',
                'sku' => 'KING-SSD-001',
                'purchase_price' => 2200.00,
                'selling_price' => 3000.00,
                'alert_quantity' => 25,
                'description' => '500GB NVMe M.2, PCIe 4.0, Up to 3,500MB/s Read'
            ],

            // Graphics Cards
            [
                'name' => 'NVIDIA GeForce RTX 4070 Ti',
                'brand' => 'NVIDIA',
                'category' => 'Graphics Cards',
                'sku' => 'NVID-GPU-001',
                'purchase_price' => 42000.00,
                'selling_price' => 52000.00,
                'alert_quantity' => 5,
                'description' => '12GB GDDR6X, Ray Tracing, DLSS 3.0'
            ],
            [
                'name' => 'AMD Radeon RX 6700 XT',
                'brand' => 'AMD',
                'category' => 'Graphics Cards',
                'sku' => 'AMD-GPU-001',
                'purchase_price' => 25000.00,
                'selling_price' => 32000.00,
                'alert_quantity' => 8,
                'description' => '12GB GDDR6, Ray Accelerators, Smart Access Memory'
            ],
            [
                'name' => 'ASUS TUF Gaming RTX 4060 Ti',
                'brand' => 'ASUS',
                'category' => 'Graphics Cards',
                'sku' => 'ASUS-GPU-001',
                'purchase_price' => 22000.00,
                'selling_price' => 28000.00,
                'alert_quantity' => 10,
                'description' => '16GB GDDR6, Military-grade Components, Dual Fans'
            ],

            // Motherboards
            [
                'name' => 'ASUS ROG Strix Z790-E Gaming',
                'brand' => 'ASUS',
                'category' => 'Motherboards',
                'sku' => 'ASUS-MB-001',
                'purchase_price' => 18000.00,
                'selling_price' => 23000.00,
                'alert_quantity' => 8,
                'description' => 'LGA 1700, DDR5-5600, WiFi 6E, 4x M.2 Slots'
            ],
            [
                'name' => 'MSI MAG B550 TOMAHAWK',
                'brand' => 'MSI',
                'category' => 'Motherboards',
                'sku' => 'MSI-MB-001',
                'purchase_price' => 8000.00,
                'selling_price' => 11000.00,
                'alert_quantity' => 12,
                'description' => 'AM4, DDR4-4400, PCIe 4.0, 2x M.2 Slots'
            ],
            [
                'name' => 'Gigabyte B660M DS3H',
                'brand' => 'Gigabyte',
                'category' => 'Motherboards',
                'sku' => 'GIGA-MB-001',
                'purchase_price' => 5000.00,
                'selling_price' => 7000.00,
                'alert_quantity' => 15,
                'description' => 'LGA 1700, DDR4-3200, Micro-ATX, Budget Friendly'
            ],

            // Power Supplies
            [
                'name' => 'Corsair RM750x 750W 80+ Gold',
                'brand' => 'Corsair',
                'category' => 'Power Supplies',
                'sku' => 'CORS-PSU-001',
                'purchase_price' => 6000.00,
                'selling_price' => 8000.00,
                'alert_quantity' => 15,
                'description' => '750W, Fully Modular, 80+ Gold, Zero RPM Mode'
            ],
            [
                'name' => 'EVGA SuperNOVA 650W 80+ Gold',
                'brand' => 'EVGA',
                'category' => 'Power Supplies',
                'sku' => 'EVGA-PSU-001',
                'purchase_price' => 4500.00,
                'selling_price' => 6000.00,
                'alert_quantity' => 18,
                'description' => '650W, Fully Modular, 80+ Gold, 10 Year Warranty'
            ],

            // PC Cases
            [
                'name' => 'Fractal Design Define 7',
                'brand' => 'Fractal Design',
                'category' => 'PC Cases',
                'sku' => 'FRAC-CASE-001',
                'purchase_price' => 8000.00,
                'selling_price' => 11000.00,
                'alert_quantity' => 10,
                'description' => 'Mid-Tower, Sound Dampening, Tempered Glass'
            ],
            [
                'name' => 'Cooler Master MasterBox MB311L',
                'brand' => 'Cooler Master',
                'category' => 'PC Cases',
                'sku' => 'CM-CASE-001',
                'purchase_price' => 3000.00,
                'selling_price' => 4200.00,
                'alert_quantity' => 20,
                'description' => 'Micro-ATX, Mesh Front Panel, Budget Friendly'
            ],

            // Monitors
            [
                'name' => 'ASUS TUF Gaming VG27AQ',
                'brand' => 'ASUS',
                'category' => 'Monitors',
                'sku' => 'ASUS-MON-001',
                'purchase_price' => 15000.00,
                'selling_price' => 20000.00,
                'alert_quantity' => 12,
                'description' => '27" 1440p IPS, 165Hz, G-Sync Compatible, HDR10'
            ],
            [
                'name' => 'Acer Nitro VG240Y',
                'brand' => 'Acer',
                'category' => 'Monitors',
                'sku' => 'ACER-MON-001',
                'purchase_price' => 6000.00,
                'selling_price' => 8500.00,
                'alert_quantity' => 15,
                'description' => '24" 1080p IPS, 75Hz, AMD FreeSync, Ultra-Thin'
            ],
            [
                'name' => 'Samsung Odyssey G5',
                'brand' => 'Samsung',
                'category' => 'Monitors',
                'sku' => 'SAMS-MON-001',
                'purchase_price' => 12000.00,
                'selling_price' => 16000.00,
                'alert_quantity' => 10,
                'description' => '27" 1440p VA, 144Hz, HDR10, Curved Display'
            ],

            // Peripherals
            [
                'name' => 'Logitech MX Master 3S Mouse',
                'brand' => 'Logitech',
                'category' => 'Peripherals',
                'sku' => 'LOGI-MOU-001',
                'purchase_price' => 4000.00,
                'selling_price' => 5500.00,
                'alert_quantity' => 25,
                'description' => 'Wireless, 8K DPI, MagSpeed Scrolling, Multi-Device'
            ],
            [
                'name' => 'Razer BlackWidow V4 Keyboard',
                'brand' => 'Razer',
                'category' => 'Peripherals',
                'sku' => 'RAZ-KEY-001',
                'purchase_price' => 6500.00,
                'selling_price' => 8500.00,
                'alert_quantity' => 15,
                'description' => 'Mechanical, RGB Lighting, Green Switches, Wrist Rest'
            ],
            [
                'name' => 'SteelSeries Arctis 7P Headset',
                'brand' => 'SteelSeries',
                'category' => 'Peripherals',
                'sku' => 'SS-HEAD-001',
                'purchase_price' => 7000.00,
                'selling_price' => 9500.00,
                'alert_quantity' => 12,
                'description' => 'Wireless Gaming, 7.1 Surround, 24Hr Battery'
            ],
            [
                'name' => 'Logitech C920 HD Pro Webcam',
                'brand' => 'Logitech',
                'category' => 'Peripherals',
                'sku' => 'LOGI-CAM-001',
                'purchase_price' => 3500.00,
                'selling_price' => 4800.00,
                'alert_quantity' => 20,
                'description' => '1080p HD Video, Dual Stereo Microphones, Auto-Focus'
            ],

            // Accessories
            [
                'name' => 'Cable Management Kit',
                'brand' => 'Generic',
                'category' => 'Accessories',
                'sku' => 'GEN-ACC-001',
                'purchase_price' => 200.00,
                'selling_price' => 350.00,
                'alert_quantity' => 50,
                'description' => 'Velcro Ties, Cable Clips, Spiral Wrap, Zip Ties'
            ],
            [
                'name' => 'Thermal Paste Arctic Silver 5',
                'brand' => 'Generic',
                'category' => 'Accessories',
                'sku' => 'GEN-ACC-002',
                'purchase_price' => 350.00,
                'selling_price' => 500.00,
                'alert_quantity' => 30,
                'description' => 'High-Performance Thermal Compound, 3.5g Tube'
            ],
            [
                'name' => 'Anti-Static Wrist Strap',
                'brand' => 'Generic',
                'category' => 'Accessories',
                'sku' => 'GEN-ACC-003',
                'purchase_price' => 150.00,
                'selling_price' => 250.00,
                'alert_quantity' => 40,
                'description' => 'ESD Protection, Adjustable Strap, Ground Cord'
            ],
            [
                'name' => 'Screen Cleaning Kit',
                'brand' => 'Generic',
                'category' => 'Accessories',
                'sku' => 'GEN-ACC-004',
                'purchase_price' => 250.00,
                'selling_price' => 400.00,
                'alert_quantity' => 35,
                'description' => 'Microfiber Cloth, Cleaning Solution, Brush'
            ]
        ];

        foreach ($products as $product_data) {
            $brand = $product_data['brand'];
            $category = $product_data['category'];
            unset($product_data['brand'], $product_data['category']);

            // Extract prices and description from product data
            $purchase_price = $product_data['purchase_price'];
            $selling_price = $product_data['selling_price'];
            $description = $product_data['description'];
            unset($product_data['purchase_price'], $product_data['selling_price'], $product_data['description']);

            // Create the product
            $product = Product::firstOrCreate([
                'business_id' => $this->business_id,
                'sku' => $product_data['sku']
            ], array_merge($product_data, [
                'type' => 'single',
                'brand_id' => isset($this->brand_ids[$brand]) ? $this->brand_ids[$brand] : null,
                'category_id' => isset($this->category_ids[$category]) ? $this->category_ids[$category] : null,
                'unit_id' => $this->unit_ids['Pcs'],
                'tax' => $this->tax_rate_id,
                'tax_type' => 'inclusive',
                'enable_stock' => 1,
                'barcode_type' => 'C128',
                'weight' => 0,
                'enable_sr_no' => 0,
                'not_for_selling' => 0,
                'product_description' => $description
            ]));

            // Create product variation
            $variation = ProductVariation::firstOrCreate([
                'product_id' => $product->id,
                'variation_template_id' => null
            ], [
                'name' => 'DUMMY',
                'is_dummy' => 1
            ]);

            // Create variation detail
            $variation_detail = Variation::firstOrCreate([
                'name' => 'DUMMY',
                'product_id' => $product->id,
                'product_variation_id' => $variation->id
            ], [
                'sub_sku' => $product_data['sku'],
                'default_purchase_price' => $purchase_price,
                'dpp_inc_tax' => $purchase_price * 1.12, // Include 12% VAT
                'profit_percent' => round((($selling_price - $purchase_price) / $purchase_price) * 100, 2),
                'default_sell_price' => $selling_price,
                'sell_price_inc_tax' => $selling_price
            ]);

            // Add stock to each location
            foreach ($this->location_ids as $location_id) {
                // Vary stock levels based on location type
                $base_qty = $product_data['alert_quantity'] * 2;
                if ($location_id == $this->location_ids[0]) { // Warehouse gets more stock
                    $qty_available = $base_qty * 3;
                } elseif ($location_id == $this->location_ids[1]) { // Main store gets good stock
                    $qty_available = $base_qty * 2;
                } else { // Branch locations get normal stock
                    $qty_available = $base_qty;
                }

                VariationLocationDetails::firstOrCreate([
                    'product_id' => $product->id,
                    'product_variation_id' => $variation->id,
                    'variation_id' => $variation_detail->id,
                    'location_id' => $location_id
                ], [
                    'qty_available' => $qty_available
                ]);
            }
        }
    }
}