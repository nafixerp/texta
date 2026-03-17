<?php
/**
 * Employee Create/Edit Form
 */
use App\Helpers\Helper;

$employee = $employee ?? [];
$branches = $branches ?? [];
$isEdit = !empty($employee['id']);
$pageTitle = $pageTitle ?? ($isEdit ? 'Edit Employee' : 'Add Employee');
?>
<div class="form-page">
    <div class="form-header">
        <h3><?= $isEdit ? 'Edit Employee' : 'Add New Employee' ?></h3>
        <a href="/hrm" class="btn btn-outline">Back to List</a>
    </div>

    <form method="POST" action="<?= $isEdit ? '/hrm/' . (int)$employee['id'] . '/update' : '/hrm/store' ?>" class="form-card">
        <input type="hidden" name="csrf_token" value="<?= Helper::csrf() ?>">

        <h4 class="form-section-title">Basic Information</h4>

        <div class="form-row">
            <div class="form-group col-4">
                <label for="employee_code" class="form-label">Employee Code <span class="required">*</span></label>
                <input
                    type="text"
                    id="employee_code"
                    name="employee_code"
                    class="form-control"
                    value="<?= htmlspecialchars($employee['employee_code'] ?? '') ?>"
                    required
                >
            </div>
            <div class="form-group col-4">
                <label for="name" class="form-label">Full Name <span class="required">*</span></label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    class="form-control"
                    value="<?= htmlspecialchars($employee['name'] ?? '') ?>"
                    required
                >
            </div>
            <div class="form-group col-4">
                <label for="status" class="form-label">Status</label>
                <select id="status" name="status" class="form-control">
                    <option value="active" <?= ($employee['status'] ?? 'active') === 'active' ? 'selected' : '' ?>>Active</option>
                    <option value="resigned" <?= ($employee['status'] ?? '') === 'resigned' ? 'selected' : '' ?>>Resigned</option>
                    <option value="terminated" <?= ($employee['status'] ?? '') === 'terminated' ? 'selected' : '' ?>>Terminated</option>
                </select>
            </div>
        </div>

        <div class="form-row">
            <div class="form-group col-6">
                <label for="email" class="form-label">Email</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    class="form-control"
                    value="<?= htmlspecialchars($employee['email'] ?? '') ?>"
                >
            </div>
            <div class="form-group col-6">
                <label for="phone" class="form-label">Phone</label>
                <input
                    type="text"
                    id="phone"
                    name="phone"
                    class="form-control"
                    value="<?= htmlspecialchars($employee['phone'] ?? '') ?>"
                >
            </div>
        </div>

        <div class="form-group">
            <label for="address" class="form-label">Address</label>
            <textarea
                id="address"
                name="address"
                class="form-control"
                rows="3"
            ><?= htmlspecialchars($employee['address'] ?? '') ?></textarea>
        </div>

        <div class="form-row">
            <div class="form-group col-6">
                <label for="date_of_birth" class="form-label">Date of Birth</label>
                <input
                    type="date"
                    id="date_of_birth"
                    name="date_of_birth"
                    class="form-control"
                    value="<?= htmlspecialchars($employee['date_of_birth'] ?? '') ?>"
                >
            </div>
            <div class="form-group col-6">
                <label for="date_of_joining" class="form-label">Date of Joining <span class="required">*</span></label>
                <input
                    type="date"
                    id="date_of_joining"
                    name="date_of_joining"
                    class="form-control"
                    value="<?= htmlspecialchars($employee['date_of_joining'] ?? '') ?>"
                    required
                >
            </div>
        </div>

        <h4 class="form-section-title">Work Details</h4>

        <div class="form-row">
            <div class="form-group col-4">
                <label for="designation" class="form-label">Designation</label>
                <input
                    type="text"
                    id="designation"
                    name="designation"
                    class="form-control"
                    value="<?= htmlspecialchars($employee['designation'] ?? '') ?>"
                >
            </div>
            <div class="form-group col-4">
                <label for="department" class="form-label">Department</label>
                <input
                    type="text"
                    id="department"
                    name="department"
                    class="form-control"
                    value="<?= htmlspecialchars($employee['department'] ?? '') ?>"
                >
            </div>
            <div class="form-group col-4">
                <label for="branch_id" class="form-label">Branch</label>
                <select id="branch_id" name="branch_id" class="form-control">
                    <option value="">-- Select Branch --</option>
                    <?php foreach ($branches as $branch): ?>
                        <option value="<?= (int)$branch['id'] ?>" <?= ((int)($employee['branch_id'] ?? 0)) === (int)$branch['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($branch['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div class="form-group">
            <label for="basic_salary" class="form-label">Basic Salary <span class="required">*</span></label>
            <input
                type="number"
                id="basic_salary"
                name="basic_salary"
                class="form-control"
                step="0.01"
                min="0"
                value="<?= htmlspecialchars($employee['basic_salary'] ?? '0.00') ?>"
                required
            >
        </div>

        <h4 class="form-section-title">Bank Details</h4>

        <div class="form-row">
            <div class="form-group col-4">
                <label for="bank_name" class="form-label">Bank Name</label>
                <input
                    type="text"
                    id="bank_name"
                    name="bank_name"
                    class="form-control"
                    value="<?= htmlspecialchars($employee['bank_name'] ?? '') ?>"
                >
            </div>
            <div class="form-group col-4">
                <label for="bank_account" class="form-label">Account Number</label>
                <input
                    type="text"
                    id="bank_account"
                    name="bank_account"
                    class="form-control"
                    value="<?= htmlspecialchars($employee['bank_account'] ?? '') ?>"
                >
            </div>
            <div class="form-group col-4">
                <label for="bank_ifsc" class="form-label">IFSC Code</label>
                <input
                    type="text"
                    id="bank_ifsc"
                    name="bank_ifsc"
                    class="form-control"
                    value="<?= htmlspecialchars($employee['bank_ifsc'] ?? '') ?>"
                >
            </div>
        </div>

        <h4 class="form-section-title">Identity & Emergency</h4>

        <div class="form-row">
            <div class="form-group col-4">
                <label for="pan_number" class="form-label">PAN Number</label>
                <input
                    type="text"
                    id="pan_number"
                    name="pan_number"
                    class="form-control"
                    value="<?= htmlspecialchars($employee['pan_number'] ?? '') ?>"
                    placeholder="e.g. ABCDE1234F"
                >
            </div>
            <div class="form-group col-4">
                <label for="aadhar_number" class="form-label">Aadhar Number</label>
                <input
                    type="text"
                    id="aadhar_number"
                    name="aadhar_number"
                    class="form-control"
                    value="<?= htmlspecialchars($employee['aadhar_number'] ?? '') ?>"
                    placeholder="e.g. 1234 5678 9012"
                >
            </div>
            <div class="form-group col-4">
                <label for="emergency_contact" class="form-label">Emergency Contact</label>
                <input
                    type="text"
                    id="emergency_contact"
                    name="emergency_contact"
                    class="form-control"
                    value="<?= htmlspecialchars($employee['emergency_contact'] ?? '') ?>"
                >
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary"><?= $isEdit ? 'Update Employee' : 'Create Employee' ?></button>
            <a href="/hrm" class="btn btn-outline">Cancel</a>
        </div>
    </form>
</div>
