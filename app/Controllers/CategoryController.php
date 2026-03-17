<?php
/**
 * Category Controller
 * Manages product categories
 */

namespace App\Controllers;

use App\Helpers\Auth;
use App\Helpers\View;
use App\Helpers\Helper;
use App\Helpers\Database;
use App\Models\Category;

class CategoryController
{
    private Category $category;

    public function __construct()
    {
        $this->category = new Category();
    }

    public function index(): void
    {
        Auth::requireLogin();

        $categories = $this->category->all('name ASC');

        View::render('categories.index', [
            'pageTitle'  => 'Categories',
            'categories' => $categories,
        ]);
    }

    public function create(): void
    {
        Auth::requireLogin();

        View::render('categories.create', [
            'pageTitle' => 'Add Category',
        ]);
    }

    public function store(): void
    {
        Auth::requireLogin();

        if (!Helper::verifyCsrf()) {
            Helper::redirect('/categories', 'Invalid request.', 'error');
        }

        $data = [
            'name'        => Helper::sanitize($_POST['name'] ?? ''),
            'type'        => Helper::sanitize($_POST['type'] ?? 'general'),
            'description' => Helper::sanitize($_POST['description'] ?? ''),
            'company_id'  => Auth::companyId(),
        ];

        if (empty($data['name'])) {
            Helper::redirect('/categories/create', 'Category name is required.', 'error');
        }

        try {
            $this->category->create($data);
            Helper::redirect('/categories', 'Category created successfully.');
        } catch (\Exception $e) {
            Helper::redirect('/categories/create', 'Error creating category: ' . $e->getMessage(), 'error');
        }
    }

    public function edit(int $id): void
    {
        Auth::requireLogin();

        $category = $this->category->find($id);
        if (!$category) {
            Helper::redirect('/categories', 'Category not found.', 'error');
        }

        View::render('categories.edit', [
            'pageTitle' => 'Edit Category',
            'category'  => $category,
        ]);
    }

    public function update(int $id): void
    {
        Auth::requireLogin();

        if (!Helper::verifyCsrf()) {
            Helper::redirect('/categories', 'Invalid request.', 'error');
        }

        $data = [
            'name'        => Helper::sanitize($_POST['name'] ?? ''),
            'type'        => Helper::sanitize($_POST['type'] ?? 'general'),
            'description' => Helper::sanitize($_POST['description'] ?? ''),
        ];

        if (empty($data['name'])) {
            Helper::redirect("/categories/$id/edit", 'Category name is required.', 'error');
        }

        try {
            $this->category->update($id, $data);
            Helper::redirect('/categories', 'Category updated successfully.');
        } catch (\Exception $e) {
            Helper::redirect("/categories/$id/edit", 'Error updating category: ' . $e->getMessage(), 'error');
        }
    }

    public function delete(int $id): void
    {
        Auth::requireLogin();

        if (!Helper::verifyCsrf()) {
            Helper::redirect('/categories', 'Invalid request.', 'error');
        }

        try {
            $this->category->delete($id);
            Helper::redirect('/categories', 'Category deleted successfully.');
        } catch (\Exception $e) {
            Helper::redirect('/categories', 'Error deleting category: ' . $e->getMessage(), 'error');
        }
    }
}
