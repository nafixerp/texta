<?php
use App\Helpers\Helper;
use App\Helpers\Auth;

$user = Auth::user();
$businessType = Auth::businessType();
$isTextile = Helper::isTextileMode();
$isMobile = Helper::isMobileMode();
$flashMessage = Helper::flash('message');
$flashType = Helper::flash('message_type');
$currentUri = $_SERVER['REQUEST_URI'] ?? '/';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle ?? 'Texta ERP') ?> - Texta ERP</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
    <div class="app-wrapper">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <h1 class="app-logo">Texta ERP</h1>
            </div>
            <nav class="sidebar-nav">
                <!-- Dashboard -->
                <a href="/dashboard" class="nav-item <?= $currentUri === '/dashboard' ? 'active' : '' ?>">
                    <span class="nav-icon">&#9633;</span>
                    <span>Dashboard</span>
                </a>

                <!-- Sales -->
                <div class="nav-section">
                    <div class="nav-section-title">Sales</div>
                    <a href="/pos" class="nav-item <?= strpos($currentUri, '/pos') === 0 ? 'active' : '' ?>">
                        <span>POS</span>
                    </a>
                    <a href="/wholesale" class="nav-item <?= strpos($currentUri, '/wholesale') === 0 ? 'active' : '' ?>">
                        <span>Wholesale</span>
                    </a>
                    <a href="/sales" class="nav-item <?= $currentUri === '/sales' ? 'active' : '' ?>">
                        <span>Sales List</span>
                    </a>
                </div>

                <!-- Purchase -->
                <div class="nav-section">
                    <div class="nav-section-title">Purchase</div>
                    <a href="/purchases" class="nav-item <?= strpos($currentUri, '/purchases') === 0 ? 'active' : '' ?>">
                        <span>Purchases</span>
                    </a>
                    <a href="/suppliers" class="nav-item <?= strpos($currentUri, '/suppliers') === 0 ? 'active' : '' ?>">
                        <span>Suppliers</span>
                    </a>
                </div>

                <!-- Inventory -->
                <div class="nav-section">
                    <div class="nav-section-title">Inventory</div>
                    <a href="/inventory/stock" class="nav-item <?= strpos($currentUri, '/inventory/stock') === 0 ? 'active' : '' ?>">
                        <span>Stock</span>
                    </a>
                    <?php if ($isMobile): ?>
                    <a href="/inventory/imei" class="nav-item <?= strpos($currentUri, '/inventory/imei') === 0 ? 'active' : '' ?>">
                        <span>IMEI Stock</span>
                    </a>
                    <?php endif; ?>
                    <?php if ($isTextile): ?>
                    <a href="/inventory/variants" class="nav-item <?= strpos($currentUri, '/inventory/variants') === 0 ? 'active' : '' ?>">
                        <span>Variant Stock</span>
                    </a>
                    <?php endif; ?>
                    <a href="/inventory/adjustment" class="nav-item <?= strpos($currentUri, '/inventory/adjustment') === 0 ? 'active' : '' ?>">
                        <span>Adjustment</span>
                    </a>
                    <a href="/inventory/transfer" class="nav-item <?= strpos($currentUri, '/inventory/transfer') === 0 ? 'active' : '' ?>">
                        <span>Transfer</span>
                    </a>
                </div>

                <!-- Products -->
                <div class="nav-section">
                    <div class="nav-section-title">Products</div>
                    <a href="/products" class="nav-item <?= $currentUri === '/products' ? 'active' : '' ?>">
                        <span>Products</span>
                    </a>
                    <a href="/categories" class="nav-item <?= strpos($currentUri, '/categories') === 0 ? 'active' : '' ?>">
                        <span>Categories</span>
                    </a>
                    <a href="/brands" class="nav-item <?= strpos($currentUri, '/brands') === 0 ? 'active' : '' ?>">
                        <span>Brands</span>
                    </a>
                </div>

                <!-- Customers -->
                <a href="/customers" class="nav-item <?= strpos($currentUri, '/customers') === 0 ? 'active' : '' ?>">
                    <span class="nav-icon">&#9635;</span>
                    <span>Customers</span>
                </a>

                <!-- Accounts -->
                <div class="nav-section">
                    <div class="nav-section-title">Accounts</div>
                    <a href="/accounts/ledger" class="nav-item <?= strpos($currentUri, '/accounts/ledger') === 0 ? 'active' : '' ?>">
                        <span>Ledger</span>
                    </a>
                    <a href="/accounts/trial-balance" class="nav-item <?= strpos($currentUri, '/accounts/trial-balance') === 0 ? 'active' : '' ?>">
                        <span>Trial Balance</span>
                    </a>
                    <a href="/accounts/profit-loss" class="nav-item <?= strpos($currentUri, '/accounts/profit-loss') === 0 ? 'active' : '' ?>">
                        <span>P&amp;L</span>
                    </a>
                    <a href="/accounts/balance-sheet" class="nav-item <?= strpos($currentUri, '/accounts/balance-sheet') === 0 ? 'active' : '' ?>">
                        <span>Balance Sheet</span>
                    </a>
                    <a href="/accounts/journal" class="nav-item <?= strpos($currentUri, '/accounts/journal') === 0 ? 'active' : '' ?>">
                        <span>Journal</span>
                    </a>
                </div>

                <!-- Receipts & Payments -->
                <a href="/receipts" class="nav-item <?= strpos($currentUri, '/receipts') === 0 ? 'active' : '' ?>">
                    <span class="nav-icon">&#9636;</span>
                    <span>Receipts &amp; Payments</span>
                </a>

                <!-- Returns -->
                <div class="nav-section">
                    <div class="nav-section-title">Returns</div>
                    <a href="/returns/sales" class="nav-item <?= strpos($currentUri, '/returns/sales') === 0 ? 'active' : '' ?>">
                        <span>Sales Return</span>
                    </a>
                    <a href="/returns/purchase" class="nav-item <?= strpos($currentUri, '/returns/purchase') === 0 ? 'active' : '' ?>">
                        <span>Purchase Return</span>
                    </a>
                </div>

                <!-- Offers -->
                <a href="/offers" class="nav-item <?= strpos($currentUri, '/offers') === 0 ? 'active' : '' ?>">
                    <span class="nav-icon">&#9733;</span>
                    <span>Offers</span>
                </a>

                <!-- HRM -->
                <div class="nav-section">
                    <div class="nav-section-title">HRM</div>
                    <a href="/hrm/employees" class="nav-item <?= strpos($currentUri, '/hrm/employees') === 0 ? 'active' : '' ?>">
                        <span>Employees</span>
                    </a>
                    <a href="/hrm/attendance" class="nav-item <?= strpos($currentUri, '/hrm/attendance') === 0 ? 'active' : '' ?>">
                        <span>Attendance</span>
                    </a>
                    <a href="/hrm/payroll" class="nav-item <?= strpos($currentUri, '/hrm/payroll') === 0 ? 'active' : '' ?>">
                        <span>Payroll</span>
                    </a>
                </div>

                <!-- Branches -->
                <a href="/branches" class="nav-item <?= strpos($currentUri, '/branches') === 0 ? 'active' : '' ?>">
                    <span class="nav-icon">&#9632;</span>
                    <span>Branches</span>
                </a>

                <!-- Reports -->
                <div class="nav-section">
                    <div class="nav-section-title">Reports</div>
                    <a href="/reports/sales" class="nav-item <?= strpos($currentUri, '/reports/sales') === 0 ? 'active' : '' ?>">
                        <span>Sales</span>
                    </a>
                    <a href="/reports/purchase" class="nav-item <?= strpos($currentUri, '/reports/purchase') === 0 ? 'active' : '' ?>">
                        <span>Purchase</span>
                    </a>
                    <a href="/reports/stock" class="nav-item <?= strpos($currentUri, '/reports/stock') === 0 ? 'active' : '' ?>">
                        <span>Stock</span>
                    </a>
                    <a href="/reports/profit" class="nav-item <?= strpos($currentUri, '/reports/profit') === 0 ? 'active' : '' ?>">
                        <span>Profit</span>
                    </a>
                    <?php if ($isMobile): ?>
                    <a href="/reports/imei" class="nav-item <?= strpos($currentUri, '/reports/imei') === 0 ? 'active' : '' ?>">
                        <span>IMEI</span>
                    </a>
                    <?php endif; ?>
                </div>

                <!-- Settings -->
                <div class="nav-section">
                    <div class="nav-section-title">Settings</div>
                    <a href="/settings/general" class="nav-item <?= strpos($currentUri, '/settings/general') === 0 ? 'active' : '' ?>">
                        <span>General</span>
                    </a>
                    <a href="/settings/company" class="nav-item <?= strpos($currentUri, '/settings/company') === 0 ? 'active' : '' ?>">
                        <span>Company</span>
                    </a>
                    <a href="/settings/users" class="nav-item <?= strpos($currentUri, '/settings/users') === 0 ? 'active' : '' ?>">
                        <span>Users</span>
                    </a>
                </div>
            </nav>
        </aside>

        <!-- Main Content -->
        <div class="main-content">
            <!-- Top Header -->
            <header class="top-header">
                <h2 class="page-title"><?= htmlspecialchars($pageTitle ?? 'Dashboard') ?></h2>
                <div class="header-right">
                    <div class="user-info">
                        <span class="user-name"><?= htmlspecialchars($user['name'] ?? '') ?></span>
                        <span class="user-role"><?= htmlspecialchars(ucfirst($user['role'] ?? '')) ?></span>
                        <?php if (!empty($user['branch_name'])): ?>
                            <span class="user-branch"><?= htmlspecialchars($user['branch_name']) ?></span>
                        <?php endif; ?>
                    </div>
                    <a href="/logout" class="btn-logout">Logout</a>
                </div>
            </header>

            <!-- Flash Messages -->
            <?php if ($flashMessage): ?>
                <div class="flash-message flash-<?= htmlspecialchars($flashType ?? 'success') ?>">
                    <?= htmlspecialchars($flashMessage) ?>
                    <button class="flash-close" onclick="this.parentElement.remove()">&times;</button>
                </div>
            <?php endif; ?>

            <!-- Page Content -->
            <div class="content-area">
                <?= $content ?>
            </div>
        </div>
    </div>

    <script src="/js/app.js"></script>
</body>
</html>
