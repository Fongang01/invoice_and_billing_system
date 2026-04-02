<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2>Invoices</h2>
        <p class="text-muted">Search, filter, and manage your invoices.</p>
    </div>
    <a href="invoice_form.php" class="btn btn-primary">Create Invoice</a>
</div>
<div class="card shadow-sm mb-4">
    <div class="card-body">
        <form class="row g-3" method="get" action="invoices.php">
            <div class="col-md-5">
                <input type="text" name="search" value="<?= sanitize($search) ?>" class="form-control" placeholder="Search by client name">
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select">
                    <option value="">All statuses</option>
                    <option value="draft" <?= $status === 'draft' ? 'selected' : '' ?>>Draft</option>
                    <option value="sent" <?= $status === 'sent' ? 'selected' : '' ?>>Sent</option>
                    <option value="paid" <?= $status === 'paid' ? 'selected' : '' ?>>Paid</option>
                    <option value="overdue" <?= $status === 'overdue' ? 'selected' : '' ?>>Overdue</option>
                </select>
            </div>
            <div class="col-md-2">
                <button class="btn btn-outline-secondary w-100">Filter</button>
            </div>
        </form>
    </div>
</div>
<div class="card shadow-sm">
    <div class="card-body table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>Invoice</th>
                    <th>Client</th>
                    <th>Issue</th>
                    <th>Due</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($invoices as $invoice): ?>
                    <?php $statusLabel = compute_invoice_status($invoice); ?>
                    <tr>
                        <td><?= sanitize($invoice['invoice_number']) ?></td>
                        <td><?= sanitize($invoice['client_name']) ?></td>
                        <td><?= sanitize($invoice['issue_date']) ?></td>
                        <td><?= sanitize($invoice['due_date']) ?></td>
                        <td>$<?= currency($invoice['total']) ?></td>
                        <td><span class="badge bg-<?= invoice_status_label($statusLabel) ?>"><?= sanitize(ucfirst($statusLabel)) ?></span></td>
                        <td class="text-end">
                            <a href="invoice_view.php?id=<?= $invoice['id'] ?>" class="btn btn-sm btn-outline-primary">View</a>
                            <a href="invoice_form.php?edit=<?= $invoice['id'] ?>" class="btn btn-sm btn-outline-secondary">Edit</a>
                            <a href="invoices.php?delete=<?= $invoice['id'] ?>" onclick="return confirm('Delete invoice?')" class="btn btn-sm btn-outline-danger">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($invoices)): ?>
                    <tr><td colspan="7" class="text-center">No invoices found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
