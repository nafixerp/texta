<?php
/**
 * User Controller
 * Manages system users (admin only)
 */

namespace App\Controllers;

use App\Helpers\Auth;
use App\Helpers\View;
use App\Helpers\Helper;
use App\Helpers\Database;
use App\Models\User;

class UserController
{
    private User $user;

    public function __construct()
    {
        $this->user = new User();
    }

    public function index(): void
    {
        Auth::requireRole('admin');

        $db = Database::getInstance();
        $users = $db->fetchAll(
            "SELECT u.*, b.name as branch_name
             FROM users u
             LEFT JOIN branches b ON u.branch_id = b.id
             WHERE u.company_id = ?
             ORDER BY u.name ASC",
            [Auth::companyId()]
        );

        View::render('users.index', [
            'pageTitle' => 'Users',
            'users'     => $users,
        ]);
    }

    public function create(): void
    {
        Auth::requireRole('admin');

        $db = Database::getInstance();
        $branches = $db->fetchAll(
            "SELECT id, name FROM branches WHERE company_id = ? ORDER BY name ASC",
            [Auth::companyId()]
        );

        View::render('users.create', [
            'pageTitle' => 'Add User',
            'branches'  => $branches,
        ]);
    }

    public function store(): void
    {
        Auth::requireRole('admin');

        if (!Helper::verifyCsrf()) {
            Helper::redirect('/users', 'Invalid request.', 'error');
        }

        $name = Helper::sanitize($_POST['name'] ?? '');
        $email = Helper::sanitize($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $role = Helper::sanitize($_POST['role'] ?? 'cashier');

        if (empty($name) || empty($email) || empty($password)) {
            Helper::redirect('/users/create', 'Name, email, and password are required.', 'error');
        }

        $existing = $this->user->findByEmail($email);
        if ($existing) {
            Helper::redirect('/users/create', 'A user with this email already exists.', 'error');
        }

        $data = [
            'name'       => $name,
            'email'      => $email,
            'password'   => password_hash($password, PASSWORD_DEFAULT),
            'role'       => $role,
            'branch_id'  => (int) ($_POST['branch_id'] ?? 0) ?: null,
            'is_active'  => isset($_POST['is_active']) ? 1 : 1,
            'company_id' => Auth::companyId(),
        ];

        try {
            $this->user->create($data);
            Helper::redirect('/users', 'User created successfully.');
        } catch (\Exception $e) {
            Helper::redirect('/users/create', 'Error creating user: ' . $e->getMessage(), 'error');
        }
    }

    public function edit(int $id): void
    {
        Auth::requireRole('admin');

        $user = $this->user->find($id);
        if (!$user) {
            Helper::redirect('/users', 'User not found.', 'error');
        }

        $db = Database::getInstance();
        $branches = $db->fetchAll(
            "SELECT id, name FROM branches WHERE company_id = ? ORDER BY name ASC",
            [Auth::companyId()]
        );

        View::render('users.edit', [
            'pageTitle' => 'Edit User',
            'user'      => $user,
            'branches'  => $branches,
        ]);
    }

    public function update(int $id): void
    {
        Auth::requireRole('admin');

        if (!Helper::verifyCsrf()) {
            Helper::redirect('/users', 'Invalid request.', 'error');
        }

        $data = [
            'name'      => Helper::sanitize($_POST['name'] ?? ''),
            'email'     => Helper::sanitize($_POST['email'] ?? ''),
            'role'      => Helper::sanitize($_POST['role'] ?? 'cashier'),
            'branch_id' => (int) ($_POST['branch_id'] ?? 0) ?: null,
            'is_active' => isset($_POST['is_active']) ? 1 : 0,
        ];

        if (empty($data['name']) || empty($data['email'])) {
            Helper::redirect("/users/$id/edit", 'Name and email are required.', 'error');
        }

        // Update password only if provided
        $password = $_POST['password'] ?? '';
        if (!empty($password)) {
            $data['password'] = password_hash($password, PASSWORD_DEFAULT);
        }

        try {
            $this->user->update($id, $data);
            Helper::redirect('/users', 'User updated successfully.');
        } catch (\Exception $e) {
            Helper::redirect("/users/$id/edit", 'Error updating user: ' . $e->getMessage(), 'error');
        }
    }

    public function delete(int $id): void
    {
        Auth::requireRole('admin');

        if (!Helper::verifyCsrf()) {
            Helper::redirect('/users', 'Invalid request.', 'error');
        }

        if ($id === Auth::id()) {
            Helper::redirect('/users', 'You cannot delete your own account.', 'error');
        }

        try {
            $this->user->delete($id);
            Helper::redirect('/users', 'User deleted successfully.');
        } catch (\Exception $e) {
            Helper::redirect('/users', 'Error deleting user: ' . $e->getMessage(), 'error');
        }
    }
}
