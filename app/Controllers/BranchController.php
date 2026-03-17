<?php
/**
 * Branch Controller
 * Manages company branches/locations
 */

namespace App\Controllers;

use App\Helpers\Auth;
use App\Helpers\View;
use App\Helpers\Helper;
use App\Helpers\Database;
use App\Models\Branch;

class BranchController
{
    private Branch $branch;

    public function __construct()
    {
        $this->branch = new Branch();
    }

    public function index(): void
    {
        Auth::requireLogin();

        $branches = $this->branch->all('name ASC');

        View::render('branches.index', [
            'pageTitle' => 'Branches',
            'branches'  => $branches,
        ]);
    }

    public function create(): void
    {
        Auth::requireLogin();

        View::render('branches.create', [
            'pageTitle' => 'Add Branch',
        ]);
    }

    public function store(): void
    {
        Auth::requireLogin();

        if (!Helper::verifyCsrf()) {
            Helper::redirect('/branches', 'Invalid request.', 'error');
        }

        $data = [
            'name'       => Helper::sanitize($_POST['name'] ?? ''),
            'phone'      => Helper::sanitize($_POST['phone'] ?? ''),
            'email'      => Helper::sanitize($_POST['email'] ?? ''),
            'address'    => Helper::sanitize($_POST['address'] ?? ''),
            'is_active'  => isset($_POST['is_active']) ? 1 : 1,
            'company_id' => Auth::companyId(),
        ];

        if (empty($data['name'])) {
            Helper::redirect('/branches/create', 'Branch name is required.', 'error');
        }

        try {
            $this->branch->create($data);
            Helper::redirect('/branches', 'Branch created successfully.');
        } catch (\Exception $e) {
            Helper::redirect('/branches/create', 'Error creating branch: ' . $e->getMessage(), 'error');
        }
    }

    public function edit(int $id): void
    {
        Auth::requireLogin();

        $branch = $this->branch->find($id);
        if (!$branch) {
            Helper::redirect('/branches', 'Branch not found.', 'error');
        }

        View::render('branches.edit', [
            'pageTitle' => 'Edit Branch',
            'branch'    => $branch,
        ]);
    }

    public function update(int $id): void
    {
        Auth::requireLogin();

        if (!Helper::verifyCsrf()) {
            Helper::redirect('/branches', 'Invalid request.', 'error');
        }

        $data = [
            'name'      => Helper::sanitize($_POST['name'] ?? ''),
            'phone'     => Helper::sanitize($_POST['phone'] ?? ''),
            'email'     => Helper::sanitize($_POST['email'] ?? ''),
            'address'   => Helper::sanitize($_POST['address'] ?? ''),
            'is_active' => isset($_POST['is_active']) ? 1 : 0,
        ];

        if (empty($data['name'])) {
            Helper::redirect("/branches/$id/edit", 'Branch name is required.', 'error');
        }

        try {
            $this->branch->update($id, $data);
            Helper::redirect('/branches', 'Branch updated successfully.');
        } catch (\Exception $e) {
            Helper::redirect("/branches/$id/edit", 'Error updating branch: ' . $e->getMessage(), 'error');
        }
    }

    public function delete(int $id): void
    {
        Auth::requireLogin();

        if (!Helper::verifyCsrf()) {
            Helper::redirect('/branches', 'Invalid request.', 'error');
        }

        try {
            $this->branch->delete($id);
            Helper::redirect('/branches', 'Branch deleted successfully.');
        } catch (\Exception $e) {
            Helper::redirect('/branches', 'Error deleting branch: ' . $e->getMessage(), 'error');
        }
    }
}
