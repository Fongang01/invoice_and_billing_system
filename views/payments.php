<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2>Payments</h2>
        <p class="text-muted">Track payments against invoices and customer collections.</p>
    </div>
</div>
<div class="card shadow-sm">
    <div class="card-body table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr><th>Invoice</th><th>Client</th><th>Amount</th><th>Paid At</th><th></th></tr>
            </thead>
            <tbody>
                <?php foreach ($payments as $payment): ?>
                    <tr>
                        <td><?= sanitize($payment['invoice_number']) ?></td>
                        <td><?= sanitize($payment['client_name']) ?></td>
                        <td>$<?= currency($payment['amount']) ?></td>
                        <td><?= sanitize($payment['paid_at']) ?></td>
                        <td><a href="invoice_view.php?id=<?= $payment['invoice_id'] ?>" class="btn btn-sm btn-outline-primary">View Invoice</a></td>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($payments)): ?>
                    <tr><td colspan="5" class="text-center">No payments recorded yet.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
