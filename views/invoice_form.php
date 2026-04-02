<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2><?= $invoice ? 'Edit Invoice' : 'New Invoice' ?></h2>
        <p class="text-muted">Create or update an itemized invoice with real billing logic.</p>
    </div>
    <a href="invoices.php" class="btn btn-secondary">Back to list</a>
</div>
<div class="card shadow-sm">
    <div class="card-body">
        <form method="post" action="invoice_form.php">
            <input type="hidden" name="action" value="<?= $invoice ? 'update_invoice' : 'create_invoice' ?>">
            <?php if ($invoice): ?>
                <input type="hidden" name="invoice_id" value="<?= $invoice['id'] ?>">
            <?php endif; ?>
            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <label class="form-label">Invoice Number</label>
                    <input type="text" name="invoice_number" class="form-control" required value="<?= sanitize($invoice['invoice_number'] ?? 'INV-' . date('YmdHis')) ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Client</label>
                    <select name="client_id" class="form-select" required>
                        <option value="">Select a client</option>
                        <?php foreach ($clients as $client): ?>
                            <option value="<?= $client['id'] ?>" <?= isset($invoice['client_id']) && $invoice['client_id'] == $client['id'] ? 'selected' : '' ?>><?= sanitize($client['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select" required>
                        <?php foreach (['draft','sent','paid','overdue'] as $statusOption): ?>
                            <option value="<?= $statusOption ?>" <?= (isset($invoice['status']) && $invoice['status'] === $statusOption) ? 'selected' : (!isset($invoice['status']) && $statusOption === 'draft' ? 'selected' : '') ?>><?= ucfirst($statusOption) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="row g-3 mb-4">
                <div class="col-md-3">
                    <label class="form-label">Issue Date</label>
                    <input type="date" name="issue_date" class="form-control" required value="<?= sanitize($invoice['issue_date'] ?? date('Y-m-d')) ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Due Date</label>
                    <input type="date" name="due_date" class="form-control" required value="<?= sanitize($invoice['due_date'] ?? date('Y-m-d', strtotime('+15 days'))) ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Tax Rate (%)</label>
                    <input type="number" step="0.01" name="tax_rate" class="form-control" value="<?= sanitize($invoice['tax_rate'] ?? 10) ?>">
                </div>
            </div>
            <div class="mb-3">
                <h5>Line Items</h5>
                <div class="table-responsive">
                    <table class="table table-bordered align-middle" id="itemsTable">
                        <thead>
                            <tr>
                                <th>Description</th>
                                <th style="width: 120px;">Qty</th>
                                <th style="width: 150px;">Unit Price</th>
                                <th style="width: 150px;">Total</th>
                                <th style="width: 80px;"></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($items) > 0): ?>
                                <?php foreach ($items as $row): ?>
                                    <tr>
                                        <td><input name="item_description[]" class="form-control" value="<?= sanitize($row['description']) ?>"></td>
                                        <td><input type="number" min="0" step="1" name="item_quantity[]" class="form-control item-quantity" value="<?= sanitize($row['quantity']) ?>"></td>
                                        <td><input type="number" min="0" step="0.01" name="item_price[]" class="form-control item-price" value="<?= sanitize($row['unit_price']) ?>"></td>
                                        <td><input type="text" class="form-control item-total" value="$<?= currency($row['total']) ?>" readonly></td>
                                        <td><button type="button" class="btn btn-sm btn-outline-danger remove-row">×</button></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td><input name="item_description[]" class="form-control"></td>
                                    <td><input type="number" min="0" step="1" name="item_quantity[]" class="form-control item-quantity" value="1"></td>
                                    <td><input type="number" min="0" step="0.01" name="item_price[]" class="form-control item-price" value="0.00"></td>
                                    <td><input type="text" class="form-control item-total" readonly value="$0.00"></td>
                                    <td><button type="button" class="btn btn-sm btn-outline-danger remove-row">×</button></td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                <button type="button" class="btn btn-outline-primary btn-sm" id="addItem">Add Item</button>
            </div>
            <div class="row g-3 mt-4">
                <div class="col-md-6">
                    <label class="form-label">Notes</label>
                    <textarea name="notes" class="form-control" rows="4"><?= sanitize($invoice['notes'] ?? '') ?></textarea>
                </div>
                <div class="col-md-6">
                    <div class="card p-3">
                        <div class="d-flex justify-content-between mb-2"><span>Subtotal</span><strong id="subtotalValue">$<?= currency($invoice['subtotal'] ?? 0) ?></strong></div>
                        <div class="d-flex justify-content-between mb-2"><span>Tax</span><strong id="taxValue">$<?= currency($invoice['tax_amount'] ?? 0) ?></strong></div>
                        <div class="d-flex justify-content-between fs-5"><span>Total</span><strong id="totalValue">$<?= currency($invoice['total'] ?? 0) ?></strong></div>
                    </div>
                </div>
            </div>
            <button class="btn btn-primary mt-4">Save Invoice</button>
        </form>
    </div>
</div>
<script>
const itemsTable = document.querySelector('#itemsTable tbody');
const addItemButton = document.querySelector('#addItem');
const subtotalValue = document.getElementById('subtotalValue');
const taxValue = document.getElementById('taxValue');
const totalValue = document.getElementById('totalValue');
const taxRateInput = document.querySelector('input[name="tax_rate"]');

function updateLineTotals() {
    let subtotal = 0;
    document.querySelectorAll('#itemsTable tbody tr').forEach(row => {
        const qty = parseFloat(row.querySelector('.item-quantity').value) || 0;
        const price = parseFloat(row.querySelector('.item-price').value) || 0;
        const total = qty * price;
        row.querySelector('.item-total').value = '$' + total.toFixed(2);
        subtotal += total;
    });
    const taxRate = parseFloat(taxRateInput.value) || 0;
    const tax = subtotal * (taxRate / 100);
    subtotalValue.innerText = '$' + subtotal.toFixed(2);
    taxValue.innerText = '$' + tax.toFixed(2);
    totalValue.innerText = '$' + (subtotal + tax).toFixed(2);
}

function bindRowEvents(row) {
    row.querySelectorAll('.item-quantity, .item-price').forEach(input => {
        input.addEventListener('input', updateLineTotals);
    });
    row.querySelector('.remove-row').addEventListener('click', () => {
        if (itemsTable.rows.length > 1) {
            row.remove();
            updateLineTotals();
        }
    });
}

addItemButton.addEventListener('click', () => {
    const newRow = document.createElement('tr');
    newRow.innerHTML = `
        <td><input name="item_description[]" class="form-control"></td>
        <td><input type="number" min="0" step="1" name="item_quantity[]" class="form-control item-quantity" value="1"></td>
        <td><input type="number" min="0" step="0.01" name="item_price[]" class="form-control item-price" value="0.00"></td>
        <td><input type="text" class="form-control item-total" readonly value="$0.00"></td>
        <td><button type="button" class="btn btn-sm btn-outline-danger remove-row">×</button></td>`;
    itemsTable.appendChild(newRow);
    bindRowEvents(newRow);
});

document.querySelectorAll('#itemsTable tbody tr').forEach(bindRowEvents);
taxRateInput.addEventListener('input', updateLineTotals);
updateLineTotals();
</script>
