<?php
/**
 * Brand Controller
 * Manages product brands
 */

namespace App\Controllers;

use App\Helpers\Auth;
use App\Helpers\View;
use App\Helpers\Helper;
use App\Helpers\Database;
use App\Models\Brand;

class BrandController
{
    private Brand $brand;

    public function __construct()
    {
        $this->brand = new Brand();
    }

    public function index(): void
    {
        Auth::requireLogin();

        $brands = $this->brand->all('name ASC');

        View::render('brands.index', [
            'pageTitle' => 'Brands',
            'brands'    => $brands,
        ]);
    }

    public function create(): void
    {
        Auth::requireLogin();

        View::render('brands.create', [
            'pageTitle' => 'Add Brand',
        ]);
    }

    public function store(): void
    {
        Auth::requireLogin();

        if (!Helper::verifyCsrf()) {
            Helper::redirect('/brands', 'Invalid request.', 'error');
        }

        $data = [
            'name'        => Helper::sanitize($_POST['name'] ?? ''),
            'description' => Helper::sanitize($_POST['description'] ?? ''),
            'company_id'  => Auth::companyId(),
        ];

        if (empty($data['name'])) {
            Helper::redirect('/brands/create', 'Brand name is required.', 'error');
        }

        try {
            $this->brand->create($data);
            Helper::redirect('/brands', 'Brand created successfully.');
        } catch (\Exception $e) {
            Helper::redirect('/brands/create', 'Error creating brand: ' . $e->getMessage(), 'error');
        }
    }

    public function edit(int $id): void
    {
        Auth::requireLogin();

        $brand = $this->brand->find($id);
        if (!$brand) {
            Helper::redirect('/brands', 'Brand not found.', 'error');
        }

        View::render('brands.edit', [
            'pageTitle' => 'Edit Brand',
            'brand'     => $brand,
        ]);
    }

    public function update(int $id): void
    {
        Auth::requireLogin();

        if (!Helper::verifyCsrf()) {
            Helper::redirect('/brands', 'Invalid request.', 'error');
        }

        $data = [
            'name'        => Helper::sanitize($_POST['name'] ?? ''),
            'description' => Helper::sanitize($_POST['description'] ?? ''),
        ];

        if (empty($data['name'])) {
            Helper::redirect("/brands/$id/edit", 'Brand name is required.', 'error');
        }

        try {
            $this->brand->update($id, $data);
            Helper::redirect('/brands', 'Brand updated successfully.');
        } catch (\Exception $e) {
            Helper::redirect("/brands/$id/edit", 'Error updating brand: ' . $e->getMessage(), 'error');
        }
    }

    public function delete(int $id): void
    {
        Auth::requireLogin();

        if (!Helper::verifyCsrf()) {
            Helper::redirect('/brands', 'Invalid request.', 'error');
        }

        try {
            $this->brand->delete($id);
            Helper::redirect('/brands', 'Brand deleted successfully.');
        } catch (\Exception $e) {
            Helper::redirect('/brands', 'Error deleting brand: ' . $e->getMessage(), 'error');
        }
    }
}
