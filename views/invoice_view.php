<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2>Invoice <?= sanitize($invoice['invoice_number']) ?></h2>
        <p class="text-muted">Client: <?= sanitize($invoice['client_name']) ?> | Status: <span class="badge bg-<?= invoice_status_label(compute_invoice_status($invoice)) ?>"><?= sanitize(ucfirst(compute_invoice_status($invoice))) ?></span></p>
    </div>
    <div class="btn-group">
        <a href="export_pdf.php?id=<?= $invoice['id'] ?>" class="btn btn-outline-secondary">Export PDF</a>
        <a href="invoice_form.php?edit=<?= $invoice['id'] ?>" class="btn btn-outline-primary">Edit</a>
        <a href="invoices.php" class="btn btn-secondary">Back</a>
    </div>
</div>
<div class="row g-4">
    <div class="col-lg-8">
        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h5>Bill To</h5>
                        <p class="mb-1"><strong><?= sanitize($invoice['client_name']) ?></strong></p>
                        <p class="mb-1"><?= sanitize($invoice['client_email']) ?></p>
                        <p class="mb-1"><?= sanitize($invoice['client_phone']) ?></p>
                        <p class="mb-0"><?= nl2br(sanitize($invoice['client_address'])) ?></p>
                    </div>
                    <div class="col-md-6 text-md-end">
                        <p class="mb-1"><strong>Issue Date:</strong> <?= sanitize($invoice['issue_date']) ?></p>
                        <p class="mb-1"><strong>Due Date:</strong> <?= sanitize($invoice['due_date']) ?></p>
                        <?php if ($payment): ?>
                            <p class="mb-1"><strong>Paid:</strong> <?= sanitize($payment['paid_at']) ?></p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        <div class="card shadow-sm mb-4">
            <div class="card-body table-responsive">
                <table class="table">
                    <thead>
                        <tr><th>Description</th><th class="text-end">Qty</th><th class="text-end">Unit Price</th><th class="text-end">Total</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($items as $item): ?>
                            <tr>
                                <td><?= sanitize($item['description']) ?></td>
                                <td class="text-end"><?= sanitize($item['quantity']) ?></td>
                                <td class="text-end">$<?= currency($item['unit_price']) ?></td>
                                <td class="text-end">$<?= currency($item['total']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <div class="d-flex justify-content-between mb-2"><span>Subtotal</span><strong>$<?= currency($invoice['subtotal']) ?></strong></div>
                <div class="d-flex justify-content-between mb-2"><span>Tax (<?= currency($invoice['tax_rate']) ?>%)</span><strong>$<?= currency($invoice['tax_amount']) ?></strong></div>
                <div class="d-flex justify-content-between fs-5"><span>Total</span><strong>$<?= currency($invoice['total']) ?></strong></div>
            </div>
        </div>
        <div class="card shadow-sm">
            <div class="card-body">
                <h5 class="mb-3">Actions</h5>
                <?php if ($invoice['status'] !== 'paid'): ?>
                    <form method="post" action="invoice_view.php?id=<?= $invoice['id'] ?>">
                        <input type="hidden" name="action" value="mark_paid">
                        <input type="hidden" name="invoice_id" value="<?= $invoice['id'] ?>">
                        <button class="btn btn-success w-100 mb-2">Mark as Paid</button>
                    </form>
                <?php else: ?>
                    <form method="post" action="invoice_view.php?id=<?= $invoice['id'] ?>">
                        <input type="hidden" name="action" value="mark_unpaid">
                        <input type="hidden" name="invoice_id" value="<?= $invoice['id'] ?>">
                        <button class="btn btn-outline-warning w-100 mb-2">Mark as Unpaid</button>
                    </form>
                <?php endif; ?>
                <p class="text-muted mb-0">Status is updated in the invoice record and payments table.</p>
            </div>
        </div>
    </div>
</div>
