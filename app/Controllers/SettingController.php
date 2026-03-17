<?php
/**
 * Setting Controller
 * Manages application and company settings
 */

namespace App\Controllers;

use App\Helpers\Auth;
use App\Helpers\View;
use App\Helpers\Helper;
use App\Helpers\Database;

class SettingController
{
    public function index(): void
    {
        Auth::requireRole('admin');

        $db = Database::getInstance();
        $companyId = Auth::companyId();

        $settings = $db->fetchAll(
            "SELECT * FROM settings WHERE company_id = ? ORDER BY setting_key ASC",
            [$companyId]
        );

        $settingsMap = [];
        foreach ($settings as $s) {
            $settingsMap[$s['setting_key']] = $s['setting_value'];
        }

        View::render('settings.index', [
            'pageTitle' => 'Settings',
            'settings'  => $settingsMap,
        ]);
    }

    public function update(): void
    {
        Auth::requireRole('admin');

        if (!Helper::verifyCsrf()) {
            Helper::redirect('/settings', 'Invalid request.', 'error');
        }

        $db = Database::getInstance();
        $companyId = Auth::companyId();

        try {
            $db->beginTransaction();

            if (!empty($_POST['settings']) && is_array($_POST['settings'])) {
                foreach ($_POST['settings'] as $key => $value) {
                    $key = Helper::sanitize($key);
                    $value = Helper::sanitize($value);

                    $existing = $db->fetch(
                        "SELECT id FROM settings WHERE company_id = ? AND setting_key = ?",
                        [$companyId, $key]
                    );

                    if ($existing) {
                        $db->update('settings', ['setting_value' => $value], 'id = ?', [$existing['id']]);
                    } else {
                        $db->insert('settings', [
                            'company_id'    => $companyId,
                            'setting_key'   => $key,
                            'setting_value' => $value,
                        ]);
                    }
                }
            }

            $db->commit();
            Helper::redirect('/settings', 'Settings updated successfully.');
        } catch (\Exception $e) {
            $db->rollback();
            Helper::redirect('/settings', 'Error updating settings: ' . $e->getMessage(), 'error');
        }
    }

    public function company(): void
    {
        Auth::requireRole('admin');

        $db = Database::getInstance();
        $company = $db->fetch(
            "SELECT * FROM companies WHERE id = ?",
            [Auth::companyId()]
        );

        View::render('settings.company', [
            'pageTitle' => 'Company Settings',
            'company'   => $company,
        ]);
    }

    public function updateCompany(): void
    {
        Auth::requireRole('admin');

        if (!Helper::verifyCsrf()) {
            Helper::redirect('/settings/company', 'Invalid request.', 'error');
        }

        $db = Database::getInstance();
        $companyId = Auth::companyId();

        $data = [
            'name'          => Helper::sanitize($_POST['name'] ?? ''),
            'phone'         => Helper::sanitize($_POST['phone'] ?? ''),
            'email'         => Helper::sanitize($_POST['email'] ?? ''),
            'address'       => Helper::sanitize($_POST['address'] ?? ''),
            'gst_number'    => Helper::sanitize($_POST['gst_number'] ?? ''),
            'business_type' => Helper::sanitize($_POST['business_type'] ?? 'hybrid'),
            'currency'      => Helper::sanitize($_POST['currency'] ?? 'INR'),
        ];

        if (empty($data['name'])) {
            Helper::redirect('/settings/company', 'Company name is required.', 'error');
        }

        try {
            $db->update('companies', $data, 'id = ?', [$companyId]);
            Helper::redirect('/settings/company', 'Company settings updated successfully.');
        } catch (\Exception $e) {
            Helper::redirect('/settings/company', 'Error updating company settings: ' . $e->getMessage(), 'error');
        }
    }
}
