<?php
/**
 * Offer Controller
 * Manages promotional offers and discounts
 */

namespace App\Controllers;

use App\Helpers\Auth;
use App\Helpers\View;
use App\Helpers\Helper;
use App\Helpers\Database;

class OfferController
{
    public function index(): void
    {
        Auth::requireLogin();

        $db = Database::getInstance();
        $offers = $db->fetchAll(
            "SELECT * FROM offers WHERE company_id = ? ORDER BY id DESC",
            [Auth::companyId()]
        );

        View::render('offers.index', [
            'pageTitle' => 'Offers',
            'offers'    => $offers,
        ]);
    }

    public function create(): void
    {
        Auth::requireLogin();

        View::render('offers.create', [
            'pageTitle' => 'Add Offer',
        ]);
    }

    public function store(): void
    {
        Auth::requireLogin();

        if (!Helper::verifyCsrf()) {
            Helper::redirect('/offers', 'Invalid request.', 'error');
        }

        $data = [
            'name'            => Helper::sanitize($_POST['name'] ?? ''),
            'description'     => Helper::sanitize($_POST['description'] ?? ''),
            'discount_type'   => Helper::sanitize($_POST['discount_type'] ?? 'percentage'),
            'discount_value'  => (float) ($_POST['discount_value'] ?? 0),
            'start_date'      => Helper::sanitize($_POST['start_date'] ?? ''),
            'end_date'        => Helper::sanitize($_POST['end_date'] ?? ''),
            'min_purchase'    => (float) ($_POST['min_purchase'] ?? 0),
            'is_active'       => isset($_POST['is_active']) ? 1 : 0,
            'company_id'      => Auth::companyId(),
        ];

        if (empty($data['name'])) {
            Helper::redirect('/offers/create', 'Offer name is required.', 'error');
        }

        $db = Database::getInstance();
        try {
            $db->insert('offers', $data);
            Helper::redirect('/offers', 'Offer created successfully.');
        } catch (\Exception $e) {
            Helper::redirect('/offers/create', 'Error creating offer: ' . $e->getMessage(), 'error');
        }
    }

    public function edit(int $id): void
    {
        Auth::requireLogin();

        $db = Database::getInstance();
        $offer = $db->fetch(
            "SELECT * FROM offers WHERE id = ? AND company_id = ?",
            [$id, Auth::companyId()]
        );

        if (!$offer) {
            Helper::redirect('/offers', 'Offer not found.', 'error');
        }

        View::render('offers.edit', [
            'pageTitle' => 'Edit Offer',
            'offer'     => $offer,
        ]);
    }

    public function update(int $id): void
    {
        Auth::requireLogin();

        if (!Helper::verifyCsrf()) {
            Helper::redirect('/offers', 'Invalid request.', 'error');
        }

        $data = [
            'name'            => Helper::sanitize($_POST['name'] ?? ''),
            'description'     => Helper::sanitize($_POST['description'] ?? ''),
            'discount_type'   => Helper::sanitize($_POST['discount_type'] ?? 'percentage'),
            'discount_value'  => (float) ($_POST['discount_value'] ?? 0),
            'start_date'      => Helper::sanitize($_POST['start_date'] ?? ''),
            'end_date'        => Helper::sanitize($_POST['end_date'] ?? ''),
            'min_purchase'    => (float) ($_POST['min_purchase'] ?? 0),
            'is_active'       => isset($_POST['is_active']) ? 1 : 0,
        ];

        if (empty($data['name'])) {
            Helper::redirect("/offers/$id/edit", 'Offer name is required.', 'error');
        }

        $db = Database::getInstance();
        try {
            $db->update('offers', $data, 'id = ? AND company_id = ?', [$id, Auth::companyId()]);
            Helper::redirect('/offers', 'Offer updated successfully.');
        } catch (\Exception $e) {
            Helper::redirect("/offers/$id/edit", 'Error updating offer: ' . $e->getMessage(), 'error');
        }
    }

    public function delete(int $id): void
    {
        Auth::requireLogin();

        if (!Helper::verifyCsrf()) {
            Helper::redirect('/offers', 'Invalid request.', 'error');
        }

        $db = Database::getInstance();
        try {
            $db->delete('offers', 'id = ? AND company_id = ?', [$id, Auth::companyId()]);
            Helper::redirect('/offers', 'Offer deleted successfully.');
        } catch (\Exception $e) {
            Helper::redirect('/offers', 'Error deleting offer: ' . $e->getMessage(), 'error');
        }
    }
}
