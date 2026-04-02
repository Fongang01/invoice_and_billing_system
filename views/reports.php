<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2>Reports</h2>
        <p class="text-muted">Review revenue trends, invoice performance, and payment status insights.</p>
    </div>
</div>
<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="card shadow-sm p-3">
            <h6 class="text-muted">Total Revenue</h6>
            <h3>$<?= currency($totals['revenue'] ?? 0) ?></h3>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card shadow-sm p-3">
            <h6 class="text-muted">Paid Invoices</h6>
            <h3><?= count($paidInvoices) ?></h3>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card shadow-sm p-3">
            <h6 class="text-muted">Unpaid Invoices</h6>
            <h3><?= count($unpaidInvoices) ?></h3>
        </div>
    </div>
</div>
<div class="row g-4">
    <div class="col-xl-6">
        <div class="card shadow-sm">
            <div class="card-body">
                <h5>Monthly Revenue</h5>
                <canvas id="revenueChart" height="280"></canvas>
            </div>
        </div>
    </div>
    <div class="col-xl-6">
        <div class="card shadow-sm">
            <div class="card-body">
                <h5>Invoice Status Breakdown</h5>
                <p class="text-muted">Paid vs Unpaid invoices currently stored.</p>
                <div class="mb-3">
                    <span class="badge bg-success me-2">Paid</span><strong><?= count($paidInvoices) ?></strong>
                </div>
                <div>
                    <span class="badge bg-warning text-dark me-2">Unpaid</span><strong><?= count($unpaidInvoices) ?></strong>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
const revenueCtx = document.getElementById('revenueChart');
if (revenueCtx) {
    new Chart(revenueCtx, {
        type: 'line',
        data: {
            labels: [<?= implode(',', array_map(fn($row) => '"' . sanitize($row['month']) . '"', array_reverse($monthlyData))) ?>],
            datasets: [{
                label: 'Revenue',
                data: [<?= implode(',', array_map(fn($row) => sprintf('%.2f', $row['revenue']), array_reverse($monthlyData))) ?>],
                borderColor: '#0d6efd',
                backgroundColor: 'rgba(13, 110, 253, 0.15)',
                fill: true,
                tension: 0.3
            }]
        },
        options: {plugins: {legend: {display: false}}, scales: {y: {beginAtZero: true}}}
    });
}
</script>
