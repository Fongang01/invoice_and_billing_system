<div class="row g-4">
    <div class="col-12 col-lg-8">
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card p-3 shadow-sm">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <div>
                            <h6 class="text-muted">Total Revenue</h6>
                            <h4 class="mb-0">$<?= currency($totals['revenue'] ?? 0) ?></h4>
                        </div>
                        <span class="badge bg-success">Live</span>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card p-3 shadow-sm">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <div>
                            <h6 class="text-muted">Invoices</h6>
                            <h4 class="mb-0"><?= $totals['total_invoices'] ?? 0 ?></h4>
                        </div>
                        <span class="badge bg-primary">All</span>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card p-3 shadow-sm">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <div>
                            <h6 class="text-muted">Clients</h6>
                            <h4 class="mb-0"><?= $clientCount ?></h4>
                        </div>
                        <span class="badge bg-secondary">Connected</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="card mt-4 shadow-sm">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Recent Invoices</h5>
                <a href="invoice_form.php" class="btn btn-sm btn-primary">New Invoice</a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Client</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th>Due</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach (array_slice($recentInvoices, 0, 8) as $invoice): ?>
                                <?php $status = compute_invoice_status($invoice); ?>
                                <tr>
                                    <td><?= sanitize($invoice['invoice_number']) ?></td>
                                    <td><?= sanitize($invoice['client_name']) ?></td>
                                    <td>$<?= currency($invoice['total']) ?></td>
                                    <td><span class="badge bg-<?= invoice_status_label($status) ?>"><?= sanitize(ucfirst($status)) ?></span></td>
                                    <td><?= sanitize($invoice['due_date']) ?></td>
                                    <td><a href="invoice_view.php?id=<?= $invoice['id'] ?>" class="btn btn-sm btn-outline-primary">View</a></td>
                                </tr>
                            <?php endforeach; ?>
                            <?php if (empty($recentInvoices)): ?>
                                <tr><td colspan="6" class="text-center">No invoices yet.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="col-12 col-lg-4">
        <div class="card shadow-sm">
            <div class="card-body">
                <h5 class="card-title">Paid vs Unpaid</h5>
                <canvas id="statusChart" height="240"></canvas>
            </div>
        </div>
    </div>
</div>
<script>
const statusChart = document.getElementById('statusChart');
if (statusChart) {
    new Chart(statusChart, {
        type: 'doughnut',
        data: {
            labels: ['Paid', 'Unpaid'],
            datasets: [{
                data: [<?= $totals['paid_count'] ?? 0 ?>, <?= $totals['unpaid_count'] ?? 0 ?>],
                backgroundColor: ['#198754', '#0d6efd'],
            }]
        },
        options: {plugins: {legend: {position: 'bottom'}}}
    });
}
</script>
