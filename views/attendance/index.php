<?php
/**
 * Attendance View
 */
use App\Helpers\Helper;

$employees = $employees ?? [];
$attendance = $attendance ?? [];
$date = $date ?? date('Y-m-d');
$pageTitle = $pageTitle ?? 'Attendance';
?>
<div class="page-header">
    <div class="page-header-left">
        <h3>Attendance - <?= htmlspecialchars(date('d M Y', strtotime($date))) ?></h3>
    </div>
    <div class="page-header-right">
        <form method="GET" action="/attendance" class="search-form">
            <input
                type="date"
                name="date"
                class="form-control"
                value="<?= htmlspecialchars($date) ?>"
                onchange="this.form.submit()"
            >
            <button type="submit" class="btn btn-secondary">Load</button>
        </form>
    </div>
</div>

<?php if ($message = Helper::flash('message')): ?>
    <div class="alert alert-<?= Helper::flash('message_type') ?: 'success' ?>">
        <?= htmlspecialchars($message) ?>
    </div>
<?php endif; ?>

<form method="POST" action="/attendance/save" class="form-card">
    <input type="hidden" name="csrf_token" value="<?= Helper::csrf() ?>">
    <input type="hidden" name="date" value="<?= htmlspecialchars($date) ?>">

    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Code</th>
                    <th>Employee Name</th>
                    <th class="text-center">Present</th>
                    <th class="text-center">Absent</th>
                    <th class="text-center">Half Day</th>
                    <th class="text-center">Leave</th>
                    <th>Check In</th>
                    <th>Check Out</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($employees)): ?>
                    <tr>
                        <td colspan="8" class="text-center">No active employees found.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($employees as $i => $employee): ?>
                        <?php
                            $empId = (int)$employee['id'];
                            $record = $attendance[$empId] ?? [];
                            $currentStatus = $record['status'] ?? 'present';
                            $checkIn = $record['check_in'] ?? '';
                            $checkOut = $record['check_out'] ?? '';
                        ?>
                        <tr>
                            <td><?= htmlspecialchars($employee['employee_code'] ?? '') ?></td>
                            <td><?= htmlspecialchars($employee['name'] ?? '') ?></td>
                            <td class="text-center">
                                <input type="radio" name="attendance[<?= $empId ?>][status]" value="present" <?= $currentStatus === 'present' ? 'checked' : '' ?>>
                            </td>
                            <td class="text-center">
                                <input type="radio" name="attendance[<?= $empId ?>][status]" value="absent" <?= $currentStatus === 'absent' ? 'checked' : '' ?>>
                            </td>
                            <td class="text-center">
                                <input type="radio" name="attendance[<?= $empId ?>][status]" value="half_day" <?= $currentStatus === 'half_day' ? 'checked' : '' ?>>
                            </td>
                            <td class="text-center">
                                <input type="radio" name="attendance[<?= $empId ?>][status]" value="leave" <?= $currentStatus === 'leave' ? 'checked' : '' ?>>
                            </td>
                            <td>
                                <input
                                    type="time"
                                    name="attendance[<?= $empId ?>][check_in]"
                                    class="form-control"
                                    value="<?= htmlspecialchars($checkIn) ?>"
                                >
                            </td>
                            <td>
                                <input
                                    type="time"
                                    name="attendance[<?= $empId ?>][check_out]"
                                    class="form-control"
                                    value="<?= htmlspecialchars($checkOut) ?>"
                                >
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <?php if (!empty($employees)): ?>
        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Save Attendance</button>
        </div>
    <?php endif; ?>
</form>
