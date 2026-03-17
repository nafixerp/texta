<?php
/**
 * Web Routes
 * Textile & Mobile Shop ERP System
 */

use App\Helpers\Router;

// Auth
Router::get('/login', 'AuthController@loginForm');
Router::post('/login', 'AuthController@login');
Router::get('/logout', 'AuthController@logout');

// Dashboard
Router::get('/', 'DashboardController@index');
Router::get('/dashboard', 'DashboardController@index');

// Products
Router::get('/products', 'ProductController@index');
Router::get('/products/create', 'ProductController@create');
Router::post('/products/store', 'ProductController@store');
Router::get('/products/edit/{id}', 'ProductController@edit');
Router::post('/products/update/{id}', 'ProductController@update');
Router::post('/products/delete/{id}', 'ProductController@delete');

// Categories
Router::get('/categories', 'CategoryController@index');
Router::get('/categories/create', 'CategoryController@create');
Router::post('/categories/store', 'CategoryController@store');
Router::get('/categories/edit/{id}', 'CategoryController@edit');
Router::post('/categories/update/{id}', 'CategoryController@update');
Router::post('/categories/delete/{id}', 'CategoryController@delete');

// Brands
Router::get('/brands', 'BrandController@index');
Router::get('/brands/create', 'BrandController@create');
Router::post('/brands/store', 'BrandController@store');
Router::get('/brands/edit/{id}', 'BrandController@edit');
Router::post('/brands/update/{id}', 'BrandController@update');
Router::post('/brands/delete/{id}', 'BrandController@delete');

// Customers
Router::get('/customers', 'CustomerController@index');
Router::get('/customers/create', 'CustomerController@create');
Router::post('/customers/store', 'CustomerController@store');
Router::get('/customers/edit/{id}', 'CustomerController@edit');
Router::post('/customers/update/{id}', 'CustomerController@update');
Router::post('/customers/delete/{id}', 'CustomerController@delete');
Router::get('/customers/statement/{id}', 'CustomerController@statement');

// Suppliers
Router::get('/suppliers', 'SupplierController@index');
Router::get('/suppliers/create', 'SupplierController@create');
Router::post('/suppliers/store', 'SupplierController@store');
Router::get('/suppliers/edit/{id}', 'SupplierController@edit');
Router::post('/suppliers/update/{id}', 'SupplierController@update');
Router::post('/suppliers/delete/{id}', 'SupplierController@delete');
Router::get('/suppliers/statement/{id}', 'SupplierController@statement');

// Purchases
Router::get('/purchases', 'PurchaseController@index');
Router::get('/purchases/create', 'PurchaseController@create');
Router::post('/purchases/store', 'PurchaseController@store');
Router::get('/purchases/show/{id}', 'PurchaseController@show');
Router::post('/purchases/receive/{id}', 'PurchaseController@receive');

// Sales - Retail POS
Router::get('/pos', 'SaleController@pos');
Router::post('/sales/store', 'SaleController@store');
Router::get('/sales', 'SaleController@index');
Router::get('/sales/show/{id}', 'SaleController@show');

// Sales - Wholesale
Router::get('/wholesale', 'SaleController@wholesale');
Router::post('/wholesale/store', 'SaleController@storeWholesale');

// Inventory
Router::get('/inventory', 'InventoryController@index');
Router::get('/inventory/imei', 'InventoryController@imeiStock');
Router::get('/inventory/variants', 'InventoryController@variantStock');
Router::get('/inventory/adjustment', 'InventoryController@adjustment');
Router::post('/inventory/adjustment', 'InventoryController@storeAdjustment');
Router::get('/inventory/transfer', 'InventoryController@transfer');
Router::post('/inventory/transfer', 'InventoryController@storeTransfer');

// Barcodes
Router::get('/barcodes/generate/{id}', 'BarcodeController@generate');
Router::get('/barcodes/print', 'BarcodeController@printLabels');
Router::get('/barcodes/scan', 'BarcodeController@scan');

// IMEI
Router::get('/imei', 'ImeiController@index');
Router::post('/imei/store', 'ImeiController@store');
Router::get('/imei/warranty/{id}', 'ImeiController@warranty');

// Accounts
Router::get('/accounts', 'AccountController@index');
Router::get('/accounts/ledger/{id}', 'AccountController@ledger');
Router::get('/accounts/trial-balance', 'AccountController@trialBalance');
Router::get('/accounts/profit-loss', 'AccountController@profitLoss');
Router::get('/accounts/balance-sheet', 'AccountController@balanceSheet');
Router::get('/accounts/journal', 'AccountController@journal');
Router::get('/accounts/journal/create', 'AccountController@createJournal');
Router::post('/accounts/journal/store', 'AccountController@storeJournal');

// Receipts & Payments
Router::get('/receipts', 'ReceiptController@index');
Router::get('/receipts/create', 'ReceiptController@create');
Router::post('/receipts/store', 'ReceiptController@store');
Router::get('/payments', 'PaymentController@index');
Router::get('/payments/create', 'PaymentController@create');
Router::post('/payments/store', 'PaymentController@store');

// Returns
Router::get('/returns/sales', 'ReturnController@salesReturn');
Router::post('/returns/sales', 'ReturnController@storeSalesReturn');
Router::get('/returns/purchase', 'ReturnController@purchaseReturn');
Router::post('/returns/purchase', 'ReturnController@storePurchaseReturn');

// Offers
Router::get('/offers', 'OfferController@index');
Router::get('/offers/create', 'OfferController@create');
Router::post('/offers/store', 'OfferController@store');
Router::get('/offers/edit/{id}', 'OfferController@edit');
Router::post('/offers/update/{id}', 'OfferController@update');
Router::post('/offers/delete/{id}', 'OfferController@delete');

// HRM
Router::get('/employees', 'EmployeeController@index');
Router::get('/employees/create', 'EmployeeController@create');
Router::post('/employees/store', 'EmployeeController@store');
Router::get('/employees/edit/{id}', 'EmployeeController@edit');
Router::post('/employees/update/{id}', 'EmployeeController@update');
Router::post('/employees/delete/{id}', 'EmployeeController@delete');

// Attendance
Router::get('/attendance', 'AttendanceController@index');
Router::post('/attendance/store', 'AttendanceController@store');

// Payroll
Router::get('/payroll', 'PayrollController@index');
Router::post('/payroll/generate', 'PayrollController@generate');
Router::get('/payroll/payslip/{id}', 'PayrollController@payslip');
Router::post('/payroll/pay/{id}', 'PayrollController@markPaid');

// Branches
Router::get('/branches', 'BranchController@index');
Router::get('/branches/create', 'BranchController@create');
Router::post('/branches/store', 'BranchController@store');
Router::get('/branches/edit/{id}', 'BranchController@edit');
Router::post('/branches/update/{id}', 'BranchController@update');

// Reports
Router::get('/reports/sales', 'ReportController@sales');
Router::get('/reports/purchase', 'ReportController@purchase');
Router::get('/reports/stock', 'ReportController@stock');
Router::get('/reports/profit', 'ReportController@profit');
Router::get('/reports/imei', 'ReportController@imei');

// Users
Router::get('/users', 'UserController@index');
Router::get('/users/create', 'UserController@create');
Router::post('/users/store', 'UserController@store');
Router::get('/users/edit/{id}', 'UserController@edit');
Router::post('/users/update/{id}', 'UserController@update');
Router::post('/users/delete/{id}', 'UserController@delete');

// Settings
Router::get('/settings', 'SettingController@index');
Router::post('/settings/update', 'SettingController@update');
Router::get('/settings/company', 'SettingController@company');
Router::post('/settings/company/update', 'SettingController@updateCompany');
