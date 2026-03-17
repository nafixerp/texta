<?php
/**
 * Create Journal Entry Form
 */
use App\Helpers\Helper;

$ledgers = $ledgers ?? [];
$entry = $entry ?? [];
$pageTitle = $pageTitle ?? 'New Journal Entry';
?>
<div class="form-page">
    <div class="form-header">
        <h3>Create Journal Entry</h3>
        <a href="/accounts/journal" class="btn btn-outline">Back to Journal</a>
    </div>

    <form method="POST" action="/accounts/journal/store" class="form-card" id="journalForm">
        <input type="hidden" name="csrf_token" value="<?= Helper::csrf() ?>">

        <div class="form-row">
            <div class="form-group col-4">
                <label for="date" class="form-label">Date <span class="required">*</span></label>
                <input
                    type="date"
                    id="date"
                    name="date"
                    class="form-control"
                    value="<?= htmlspecialchars($entry['date'] ?? date('Y-m-d')) ?>"
                    required
                >
            </div>
            <div class="form-group col-4">
                <label for="voucher_type" class="form-label">Voucher Type <span class="required">*</span></label>
                <select id="voucher_type" name="voucher_type" class="form-control" required>
                    <option value="journal" <?= ($entry['voucher_type'] ?? 'journal') === 'journal' ? 'selected' : '' ?>>Journal</option>
                    <option value="payment" <?= ($entry['voucher_type'] ?? '') === 'payment' ? 'selected' : '' ?>>Payment</option>
                    <option value="receipt" <?= ($entry['voucher_type'] ?? '') === 'receipt' ? 'selected' : '' ?>>Receipt</option>
                    <option value="contra" <?= ($entry['voucher_type'] ?? '') === 'contra' ? 'selected' : '' ?>>Contra</option>
                </select>
            </div>
            <div class="form-group col-4">
                <label for="voucher_number" class="form-label">Voucher Number</label>
                <input
                    type="text"
                    id="voucher_number"
                    name="voucher_number"
                    class="form-control"
                    value="<?= htmlspecialchars($entry['voucher_number'] ?? '') ?>"
                    placeholder="Auto-generated if empty"
                >
            </div>
        </div>

        <div class="form-group">
            <label for="narration" class="form-label">Narration <span class="required">*</span></label>
            <textarea
                id="narration"
                name="narration"
                class="form-control"
                rows="2"
                required
            ><?= htmlspecialchars($entry['narration'] ?? '') ?></textarea>
        </div>

        <!-- Journal Entry Lines -->
        <div class="journal-lines">
            <h4>Entry Lines</h4>
            <table class="table" id="journalLines">
                <thead>
                    <tr>
                        <th style="width: 40%">Ledger Account</th>
                        <th style="width: 25%" class="text-right">Debit Amount</th>
                        <th style="width: 25%" class="text-right">Credit Amount</th>
                        <th style="width: 10%">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <tr class="journal-line" data-row="0">
                        <td>
                            <select name="lines[0][ledger_id]" class="form-control ledger-select" required>
                                <option value="">-- Select Ledger --</option>
                                <?php foreach ($ledgers as $ledger): ?>
                                    <option value="<?= (int)$ledger['id'] ?>">
                                        <?= htmlspecialchars($ledger['name']) ?>
                                        <?= !empty($ledger['code']) ? ' (' . htmlspecialchars($ledger['code']) . ')' : '' ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </td>
                        <td>
                            <input
                                type="number"
                                name="lines[0][debit]"
                                class="form-control text-right debit-input"
                                step="0.01"
                                min="0"
                                value="0.00"
                                onfocus="if(this.value==='0.00')this.value=''"
                                onblur="if(this.value==='')this.value='0.00';updateTotals()"
                                oninput="updateTotals()"
                            >
                        </td>
                        <td>
                            <input
                                type="number"
                                name="lines[0][credit]"
                                class="form-control text-right credit-input"
                                step="0.01"
                                min="0"
                                value="0.00"
                                onfocus="if(this.value==='0.00')this.value=''"
                                onblur="if(this.value==='')this.value='0.00';updateTotals()"
                                oninput="updateTotals()"
                            >
                        </td>
                        <td>
                            <button type="button" class="btn btn-sm btn-danger" onclick="removeLine(this)" title="Remove line">&times;</button>
                        </td>
                    </tr>
                    <tr class="journal-line" data-row="1">
                        <td>
                            <select name="lines[1][ledger_id]" class="form-control ledger-select" required>
                                <option value="">-- Select Ledger --</option>
                                <?php foreach ($ledgers as $ledger): ?>
                                    <option value="<?= (int)$ledger['id'] ?>">
                                        <?= htmlspecialchars($ledger['name']) ?>
                                        <?= !empty($ledger['code']) ? ' (' . htmlspecialchars($ledger['code']) . ')' : '' ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </td>
                        <td>
                            <input
                                type="number"
                                name="lines[1][debit]"
                                class="form-control text-right debit-input"
                                step="0.01"
                                min="0"
                                value="0.00"
                                onfocus="if(this.value==='0.00')this.value=''"
                                onblur="if(this.value==='')this.value='0.00';updateTotals()"
                                oninput="updateTotals()"
                            >
                        </td>
                        <td>
                            <input
                                type="number"
                                name="lines[1][credit]"
                                class="form-control text-right credit-input"
                                step="0.01"
                                min="0"
                                value="0.00"
                                onfocus="if(this.value==='0.00')this.value=''"
                                onblur="if(this.value==='')this.value='0.00';updateTotals()"
                                oninput="updateTotals()"
                            >
                        </td>
                        <td>
                            <button type="button" class="btn btn-sm btn-danger" onclick="removeLine(this)" title="Remove line">&times;</button>
                        </td>
                    </tr>
                </tbody>
                <tfoot>
                    <tr>
                        <td>
                            <button type="button" class="btn btn-sm btn-secondary" onclick="addLine()">+ Add Line</button>
                        </td>
                        <td class="text-right">
                            <strong>Total Debit: </strong>
                            <span id="totalDebit">0.00</span>
                        </td>
                        <td class="text-right">
                            <strong>Total Credit: </strong>
                            <span id="totalCredit">0.00</span>
                        </td>
                        <td></td>
                    </tr>
                    <tr id="balanceWarning" style="display: none;">
                        <td colspan="4" class="text-danger text-center">
                            <strong>Debit and Credit totals must be equal before submitting.</strong>
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary" id="submitBtn">Save Journal Entry</button>
            <a href="/accounts/journal" class="btn btn-outline">Cancel</a>
        </div>
    </form>
</div>

<script>
    var lineCounter = 2;

    function addLine() {
        var tbody = document.querySelector('#journalLines tbody');
        var ledgerOptions = document.querySelector('.ledger-select').innerHTML;
        var row = document.createElement('tr');
        row.className = 'journal-line';
        row.setAttribute('data-row', lineCounter);
        row.innerHTML =
            '<td><select name="lines[' + lineCounter + '][ledger_id]" class="form-control ledger-select" required>' +
            ledgerOptions + '</select></td>' +
            '<td><input type="number" name="lines[' + lineCounter + '][debit]" class="form-control text-right debit-input" ' +
            'step="0.01" min="0" value="0.00" onfocus="if(this.value===\'0.00\')this.value=\'\'" ' +
            'onblur="if(this.value===\'\')this.value=\'0.00\';updateTotals()" oninput="updateTotals()"></td>' +
            '<td><input type="number" name="lines[' + lineCounter + '][credit]" class="form-control text-right credit-input" ' +
            'step="0.01" min="0" value="0.00" onfocus="if(this.value===\'0.00\')this.value=\'\'" ' +
            'onblur="if(this.value===\'\')this.value=\'0.00\';updateTotals()" oninput="updateTotals()"></td>' +
            '<td><button type="button" class="btn btn-sm btn-danger" onclick="removeLine(this)" title="Remove line">&times;</button></td>';
        tbody.appendChild(row);
        lineCounter++;
    }

    function removeLine(btn) {
        var rows = document.querySelectorAll('.journal-line');
        if (rows.length <= 2) {
            alert('A journal entry must have at least 2 lines.');
            return;
        }
        btn.closest('tr').remove();
        updateTotals();
    }

    function updateTotals() {
        var debits = document.querySelectorAll('.debit-input');
        var credits = document.querySelectorAll('.credit-input');
        var totalDebit = 0;
        var totalCredit = 0;

        debits.forEach(function(input) {
            totalDebit += parseFloat(input.value) || 0;
        });
        credits.forEach(function(input) {
            totalCredit += parseFloat(input.value) || 0;
        });

        document.getElementById('totalDebit').textContent = totalDebit.toFixed(2);
        document.getElementById('totalCredit').textContent = totalCredit.toFixed(2);

        var warning = document.getElementById('balanceWarning');
        var submitBtn = document.getElementById('submitBtn');

        if (Math.abs(totalDebit - totalCredit) > 0.01 && (totalDebit > 0 || totalCredit > 0)) {
            warning.style.display = '';
            submitBtn.disabled = true;
        } else {
            warning.style.display = 'none';
            submitBtn.disabled = false;
        }
    }

    document.getElementById('journalForm').addEventListener('submit', function(e) {
        var totalDebit = parseFloat(document.getElementById('totalDebit').textContent) || 0;
        var totalCredit = parseFloat(document.getElementById('totalCredit').textContent) || 0;

        if (Math.abs(totalDebit - totalCredit) > 0.01) {
            e.preventDefault();
            alert('Debit and Credit totals must be equal.');
            return false;
        }

        if (totalDebit === 0 && totalCredit === 0) {
            e.preventDefault();
            alert('Please enter at least one debit and one credit amount.');
            return false;
        }
    });

    updateTotals();
</script>
