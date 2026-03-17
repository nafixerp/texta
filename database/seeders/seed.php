<?php
/**
 * Database Seeder
 * Run: php database/seeders/seed.php
 */

require_once __DIR__ . '/../../app/Helpers/Database.php';

// Manual DB connection for seeding (no session needed)
$config = require __DIR__ . '/../../config/database.php';
$dsn = sprintf('%s:host=%s;port=%s;dbname=%s;charset=%s',
    $config['driver'], $config['host'], $config['port'], $config['database'], $config['charset']);
$pdo = new PDO($dsn, $config['username'], $config['password'], [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);

echo "Seeding database...\n";

// Countries
$pdo->exec("INSERT IGNORE INTO countries (name, code, currency_code, currency_symbol, tax_type, phone_code) VALUES
    ('India', 'IN', 'INR', '₹', 'GST', '+91'),
    ('United Arab Emirates', 'AE', 'AED', 'د.إ', 'VAT', '+971'),
    ('United Kingdom', 'GB', 'GBP', '£', 'VAT', '+44'),
    ('United States', 'US', 'USD', '\$', 'Sales Tax', '+1'),
    ('Saudi Arabia', 'SA', 'SAR', '﷼', 'VAT', '+966')
");
echo "  Countries seeded.\n";

// Currencies
$pdo->exec("INSERT IGNORE INTO currencies (code, name, symbol) VALUES
    ('INR', 'Indian Rupee', '₹'),
    ('USD', 'US Dollar', '\$'),
    ('AED', 'UAE Dirham', 'د.إ'),
    ('GBP', 'British Pound', '£'),
    ('EUR', 'Euro', '€'),
    ('SAR', 'Saudi Riyal', '﷼')
");
echo "  Currencies seeded.\n";

// Company
$pdo->exec("INSERT IGNORE INTO companies (id, name, business_type, country_id, default_currency, tax_profile, address, phone, email)
    VALUES (1, 'Texta Demo Store', 'hybrid', 1, 'INR', 'india_gst', '123 Main Street, City', '+91 9876543210', 'admin@texta.demo')
");
echo "  Company seeded.\n";

// Branch
$pdo->exec("INSERT IGNORE INTO branches (id, company_id, name, code, address, phone, is_warehouse)
    VALUES (1, 1, 'Main Branch', 'MB01', '123 Main Street', '+91 9876543210', 0),
           (2, 1, 'Warehouse', 'WH01', '456 Industrial Area', '+91 9876543211', 1)
");
echo "  Branches seeded.\n";

// Admin User (password: admin123)
$password = password_hash('admin123', PASSWORD_DEFAULT);
$pdo->exec("INSERT IGNORE INTO users (id, company_id, branch_id, name, email, password, phone, role)
    VALUES (1, 1, 1, 'Admin User', 'admin@texta.demo', '$password', '+91 9876543210', 'admin')
");
echo "  Admin user seeded (admin@texta.demo / admin123).\n";

// Account Groups
$pdo->exec("INSERT IGNORE INTO account_groups (id, company_id, name, parent_id, nature, is_system) VALUES
    (1, 1, 'Assets', NULL, 'asset', 1),
    (2, 1, 'Liabilities', NULL, 'liability', 1),
    (3, 1, 'Income', NULL, 'income', 1),
    (4, 1, 'Expenses', NULL, 'expense', 1),
    (5, 1, 'Equity', NULL, 'equity', 1),
    (6, 1, 'Current Assets', 1, 'asset', 1),
    (7, 1, 'Fixed Assets', 1, 'asset', 1),
    (8, 1, 'Current Liabilities', 2, 'liability', 1),
    (9, 1, 'Direct Income', 3, 'income', 1),
    (10, 1, 'Indirect Income', 3, 'income', 1),
    (11, 1, 'Direct Expenses', 4, 'expense', 1),
    (12, 1, 'Indirect Expenses', 4, 'expense', 1)
");
echo "  Account groups seeded.\n";

// Ledger Accounts
$pdo->exec("INSERT IGNORE INTO ledger_accounts (id, company_id, account_group_id, name, code, opening_balance, balance_type, is_system) VALUES
    (1, 1, 6, 'Cash', 'CASH', 0, 'debit', 1),
    (2, 1, 6, 'Bank Account', 'BANK', 0, 'debit', 1),
    (3, 1, 6, 'Accounts Receivable', 'AR', 0, 'debit', 1),
    (4, 1, 8, 'Accounts Payable', 'AP', 0, 'credit', 1),
    (5, 1, 9, 'Sales Revenue', 'SALES', 0, 'credit', 1),
    (6, 1, 11, 'Purchase Account', 'PURCHASE', 0, 'debit', 1),
    (7, 1, 11, 'Cost of Goods Sold', 'COGS', 0, 'debit', 1),
    (8, 1, 6, 'Stock / Inventory', 'STOCK', 0, 'debit', 1),
    (9, 1, 12, 'Salary Expense', 'SALARY', 0, 'debit', 1),
    (10, 1, 12, 'Rent Expense', 'RENT', 0, 'debit', 1),
    (11, 1, 12, 'Utilities Expense', 'UTILITY', 0, 'debit', 1),
    (12, 1, 8, 'GST Payable', 'GST_PAY', 0, 'credit', 1),
    (13, 1, 6, 'GST Receivable', 'GST_REC', 0, 'debit', 1),
    (14, 1, 10, 'Discount Received', 'DISC_REC', 0, 'credit', 1),
    (15, 1, 12, 'Discount Given', 'DISC_GIV', 0, 'debit', 1),
    (16, 1, 5, 'Capital Account', 'CAPITAL', 0, 'credit', 1),
    (17, 1, 9, 'Sales Return', 'SALES_RET', 0, 'debit', 1),
    (18, 1, 11, 'Purchase Return', 'PUR_RET', 0, 'credit', 1)
");
echo "  Ledger accounts seeded.\n";

// Tax Profiles
$pdo->exec("INSERT IGNORE INTO tax_profiles (id, country_id, name, tax_type, rate, components) VALUES
    (1, 1, 'GST 5%', 'GST', 5.00, '{\"cgst\": 2.5, \"sgst\": 2.5}'),
    (2, 1, 'GST 12%', 'GST', 12.00, '{\"cgst\": 6, \"sgst\": 6}'),
    (3, 1, 'GST 18%', 'GST', 18.00, '{\"cgst\": 9, \"sgst\": 9}'),
    (4, 1, 'GST 28%', 'GST', 28.00, '{\"cgst\": 14, \"sgst\": 14}'),
    (5, 2, 'UAE VAT 5%', 'VAT', 5.00, NULL),
    (6, 3, 'UK VAT 20%', 'VAT', 20.00, NULL),
    (7, 3, 'UK VAT Reduced 5%', 'VAT', 5.00, NULL),
    (8, 1, 'GST Exempt', 'GST', 0.00, NULL)
");
echo "  Tax profiles seeded.\n";

// Units
$pdo->exec("INSERT IGNORE INTO units (id, company_id, name, short_name) VALUES
    (1, 1, 'Piece', 'Pcs'),
    (2, 1, 'Meter', 'Mtr'),
    (3, 1, 'Box', 'Box'),
    (4, 1, 'Packet', 'Pkt'),
    (5, 1, 'Yard', 'Yrd'),
    (6, 1, 'Set', 'Set'),
    (7, 1, 'Dozen', 'Dzn')
");
echo "  Units seeded.\n";

// Categories
$pdo->exec("INSERT IGNORE INTO categories (id, company_id, name, parent_id, type) VALUES
    (1, 1, 'Saree', NULL, 'textile'),
    (2, 1, 'Shirt', NULL, 'textile'),
    (3, 1, 'Pants', NULL, 'textile'),
    (4, 1, 'Kids Wear', NULL, 'textile'),
    (5, 1, 'Fabric', NULL, 'textile'),
    (6, 1, 'Smartphones', NULL, 'mobile'),
    (7, 1, 'Feature Phones', NULL, 'mobile'),
    (8, 1, 'Charger', NULL, 'accessory'),
    (9, 1, 'Cable', NULL, 'accessory'),
    (10, 1, 'Headphones', NULL, 'accessory'),
    (11, 1, 'Mobile Cover', NULL, 'accessory'),
    (12, 1, 'Kurta', NULL, 'textile'),
    (13, 1, 'Dupatta', NULL, 'textile')
");
echo "  Categories seeded.\n";

// Brands
$pdo->exec("INSERT IGNORE INTO brands (id, company_id, name, type) VALUES
    (1, 1, 'Samsung', 'mobile'),
    (2, 1, 'Apple', 'mobile'),
    (3, 1, 'Xiaomi', 'mobile'),
    (4, 1, 'Vivo', 'mobile'),
    (5, 1, 'Oppo', 'mobile'),
    (6, 1, 'Raymond', 'textile'),
    (7, 1, 'Peter England', 'textile'),
    (8, 1, 'Allen Solly', 'textile'),
    (9, 1, 'Van Heusen', 'textile'),
    (10, 1, 'Local Brand', 'both'),
    (11, 1, 'Realme', 'mobile'),
    (12, 1, 'OnePlus', 'mobile')
");
echo "  Brands seeded.\n";

// Sample Products - Textile
$pdo->exec("INSERT IGNORE INTO products (id, company_id, product_code, barcode, name, category_id, brand_id, unit_id, type, purchase_price, selling_price, mrp, wholesale_price, tax_rate, has_variants, stock, min_stock, hsn_code) VALUES
    (1, 1, 'TXT001', '2001234567890', 'Cotton Shirt - Formal', 2, 7, 1, 'textile', 450.00, 899.00, 999.00, 750.00, 5.00, 1, 0, 10, '6205'),
    (2, 1, 'TXT002', '2001234567891', 'Silk Saree - Designer', 1, 10, 1, 'textile', 1200.00, 2499.00, 2999.00, 2000.00, 5.00, 1, 0, 5, '5007'),
    (3, 1, 'TXT003', '2001234567892', 'Cotton Pants - Casual', 3, 8, 1, 'textile', 550.00, 1199.00, 1499.00, 900.00, 5.00, 1, 0, 10, '6203'),
    (4, 1, 'TXT004', '2001234567893', 'Kids T-Shirt', 4, 10, 1, 'textile', 150.00, 399.00, 499.00, 300.00, 5.00, 1, 0, 15, '6109'),
    (5, 1, 'FAB001', '2001234567894', 'Cotton Fabric - Premium', 5, 6, 2, 'textile', 250.00, 450.00, 500.00, 380.00, 5.00, 0, 500, 50, '5208')
");

// Sample Products - Mobile
$pdo->exec("INSERT IGNORE INTO products (id, company_id, product_code, barcode, name, category_id, brand_id, unit_id, type, purchase_price, selling_price, mrp, wholesale_price, tax_rate, has_variants, has_imei, warranty_months, stock, min_stock, hsn_code) VALUES
    (6, 1, 'MOB001', '2001234567895', 'Samsung Galaxy A54', 6, 1, 1, 'mobile', 22000.00, 27999.00, 29999.00, 25000.00, 18.00, 1, 1, 12, 0, 5, '8517'),
    (7, 1, 'MOB002', '2001234567896', 'iPhone 15', 6, 2, 1, 'mobile', 65000.00, 79900.00, 79900.00, 72000.00, 18.00, 1, 1, 12, 0, 3, '8517'),
    (8, 1, 'MOB003', '2001234567897', 'Xiaomi Redmi Note 13', 6, 3, 1, 'mobile', 12000.00, 17999.00, 18999.00, 15000.00, 18.00, 1, 1, 12, 0, 5, '8517'),
    (9, 1, 'ACC001', '2001234567898', 'USB-C Charger 25W', 8, 1, 1, 'accessory', 400.00, 899.00, 999.00, 700.00, 18.00, 0, 0, 6, 50, 10, '8504'),
    (10, 1, 'ACC002', '2001234567899', 'Wireless Earbuds', 10, 3, 1, 'accessory', 600.00, 1499.00, 1999.00, 1100.00, 18.00, 0, 0, 6, 30, 10, '8518')
");
echo "  Products seeded.\n";

// Variants for textile products
$pdo->exec("INSERT IGNORE INTO product_variants (id, product_id, sku, barcode, size, color, purchase_price, selling_price, mrp, stock) VALUES
    (1, 1, 'TXT001-S-WHT', '2001234500001', 'S', 'White', 450, 899, 999, 10),
    (2, 1, 'TXT001-M-WHT', '2001234500002', 'M', 'White', 450, 899, 999, 15),
    (3, 1, 'TXT001-L-WHT', '2001234500003', 'L', 'White', 450, 899, 999, 12),
    (4, 1, 'TXT001-XL-WHT', '2001234500004', 'XL', 'White', 450, 899, 999, 8),
    (5, 1, 'TXT001-M-BLU', '2001234500005', 'M', 'Blue', 450, 899, 999, 10),
    (6, 1, 'TXT001-L-BLU', '2001234500006', 'L', 'Blue', 450, 899, 999, 10),
    (7, 2, 'TXT002-FS-RED', '2001234500007', 'Free Size', 'Red', 1200, 2499, 2999, 5),
    (8, 2, 'TXT002-FS-GLD', '2001234500008', 'Free Size', 'Gold', 1200, 2499, 2999, 3),
    (9, 2, 'TXT002-FS-GRN', '2001234500009', 'Free Size', 'Green', 1200, 2499, 2999, 4),
    (10, 3, 'TXT003-30-BLK', '2001234500010', '30', 'Black', 550, 1199, 1499, 10),
    (11, 3, 'TXT003-32-BLK', '2001234500011', '32', 'Black', 550, 1199, 1499, 12),
    (12, 3, 'TXT003-34-NVY', '2001234500012', '34', 'Navy', 550, 1199, 1499, 8)
");

// Variants for mobile products
$pdo->exec("INSERT IGNORE INTO product_variants (id, product_id, sku, barcode, size, color, storage, purchase_price, selling_price, mrp, stock) VALUES
    (13, 6, 'MOB001-128-BLK', '2001234500013', NULL, 'Black', '128GB', 22000, 27999, 29999, 0),
    (14, 6, 'MOB001-256-BLK', '2001234500014', NULL, 'Black', '256GB', 25000, 31999, 33999, 0),
    (15, 6, 'MOB001-128-WHT', '2001234500015', NULL, 'White', '128GB', 22000, 27999, 29999, 0),
    (16, 7, 'MOB002-128-BLK', '2001234500016', NULL, 'Black', '128GB', 65000, 79900, 79900, 0),
    (17, 7, 'MOB002-256-BLK', '2001234500017', NULL, 'Black', '256GB', 72000, 89900, 89900, 0),
    (18, 8, 'MOB003-128-BLU', '2001234500018', NULL, 'Blue', '128GB', 12000, 17999, 18999, 0),
    (19, 8, 'MOB003-256-GRN', '2001234500019', NULL, 'Green', '256GB', 14000, 20999, 21999, 0)
");
echo "  Variants seeded.\n";

// Sample Customers
$pdo->exec("INSERT IGNORE INTO customers (id, company_id, name, email, phone, address, city, customer_type, credit_limit) VALUES
    (1, 1, 'Rajesh Kumar', 'rajesh@email.com', '9876543201', '45 Market Road', 'Mumbai', 'retail', 10000),
    (2, 1, 'Priya Sharma', 'priya@email.com', '9876543202', '78 MG Road', 'Delhi', 'retail', 5000),
    (3, 1, 'Global Textiles Pvt Ltd', 'info@globaltex.com', '9876543203', '12 Industrial Estate', 'Surat', 'wholesale', 500000),
    (4, 1, 'Mobile World Distributors', 'sales@mobileworld.com', '9876543204', '56 Electronic City', 'Bangalore', 'wholesale', 1000000),
    (5, 1, 'Arun Mehta', 'arun@email.com', '9876543205', '23 Park Street', 'Kolkata', 'both', 25000)
");
echo "  Customers seeded.\n";

// Sample Suppliers
$pdo->exec("INSERT IGNORE INTO suppliers (id, company_id, name, contact_person, email, phone, address, city, gst_number) VALUES
    (1, 1, 'Textile Hub Manufacturers', 'Suresh Patel', 'suresh@textilehub.com', '9876543301', '100 GIDC Industrial Area', 'Ahmedabad', '24AABCT1234F1Z5'),
    (2, 1, 'Samsung India Distributor', 'Amit Shah', 'amit@samsungdist.com', '9876543302', '200 Electronic Zone', 'Noida', '09AABCS5678G1Z8'),
    (3, 1, 'Apple Authorized Distributor', 'Neha Gupta', 'neha@appledist.com', '9876543303', '300 IT Park', 'Pune', '27AABCA9012H1Z2'),
    (4, 1, 'Fabric Weavers Co-op', 'Ramesh Joshi', 'ramesh@fabricweaver.com', '9876543304', '50 Weaving Colony', 'Varanasi', '09AABCF3456J1Z6')
");
echo "  Suppliers seeded.\n";

// Sample Employees
$pdo->exec("INSERT IGNORE INTO employees (id, company_id, branch_id, employee_code, name, email, phone, date_of_joining, designation, department, basic_salary, status) VALUES
    (1, 1, 1, 'EMP001', 'Admin User', 'admin@texta.demo', '9876543210', '2024-01-01', 'Manager', 'Administration', 50000, 'active'),
    (2, 1, 1, 'EMP002', 'Rahul Verma', 'rahul@texta.demo', '9876543211', '2024-03-15', 'Cashier', 'Sales', 18000, 'active'),
    (3, 1, 1, 'EMP003', 'Sneha Patel', 'sneha@texta.demo', '9876543212', '2024-06-01', 'Sales Executive', 'Sales', 22000, 'active'),
    (4, 1, 2, 'EMP004', 'Vijay Singh', 'vijay@texta.demo', '9876543213', '2024-02-01', 'Store Keeper', 'Warehouse', 15000, 'active')
");
echo "  Employees seeded.\n";

// Exchange Rates
$pdo->exec("INSERT IGNORE INTO exchange_rates (from_currency, to_currency, rate, effective_date) VALUES
    ('USD', 'INR', 83.50, '2025-01-01'),
    ('AED', 'INR', 22.75, '2025-01-01'),
    ('GBP', 'INR', 106.20, '2025-01-01'),
    ('EUR', 'INR', 91.30, '2025-01-01'),
    ('SAR', 'INR', 22.26, '2025-01-01')
");
echo "  Exchange rates seeded.\n";

// Settings
$pdo->exec("INSERT IGNORE INTO settings (company_id, setting_key, setting_value, setting_group) VALUES
    (1, 'invoice_prefix', 'INV', 'sales'),
    (1, 'purchase_prefix', 'PUR', 'purchase'),
    (1, 'receipt_prefix', 'RCT', 'accounts'),
    (1, 'payment_prefix', 'PAY', 'accounts'),
    (1, 'barcode_type', 'EAN13', 'barcode'),
    (1, 'thermal_printer', '1', 'barcode'),
    (1, 'enable_loyalty', '1', 'customer'),
    (1, 'loyalty_points_per_100', '1', 'customer'),
    (1, 'low_stock_alert', '10', 'inventory'),
    (1, 'enable_whatsapp', '1', 'general'),
    (1, 'financial_year_start', '04', 'accounts')
");
echo "  Settings seeded.\n";

echo "\nSeeding complete! Login with: admin@texta.demo / admin123\n";
