<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2>Clients</h2>
        <p class="text-muted">Manage your customer information and billing contacts.</p>
    </div>
    <a href="#clientForm" class="btn btn-primary">Add Client</a>
</div>
<div class="row g-4">
    <div class="col-lg-5">
        <div class="card shadow-sm" id="clientForm">
            <div class="card-header">
                <h5 class="mb-0"><?= $editClient ? 'Edit Client' : 'New Client' ?></h5>
            </div>
            <div class="card-body">
                <form method="post" action="clients.php">
                    <input type="hidden" name="action" value="<?= $editClient ? 'edit_client' : 'add_client' ?>">
                    <?php if ($editClient): ?>
                        <input type="hidden" name="client_id" value="<?= $editClient['id'] ?>">
                    <?php endif; ?>
                    <div class="mb-3">
                        <label class="form-label">Client Name</label>
                        <input name="name" class="form-control" required value="<?= sanitize($editClient['name'] ?? '') ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input name="email" type="email" class="form-control" required value="<?= sanitize($editClient['email'] ?? '') ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Phone</label>
                        <input name="phone" class="form-control" value="<?= sanitize($editClient['phone'] ?? '') ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Address</label>
                        <textarea name="address" class="form-control" rows="3"><?= sanitize($editClient['address'] ?? '') ?></textarea>
                    </div>
                    <button class="btn btn-success w-100"><?= $editClient ? 'Update Client' : 'Save Client' ?></button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-7">
        <div class="card shadow-sm">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Client List</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr><th>Name</th><th>Email</th><th>Phone</th><th></th></tr>
                        </thead>
                        <tbody>
                            <?php foreach ($clients as $client): ?>
                                <tr>
                                    <td><?= sanitize($client['name']) ?></td>
                                    <td><?= sanitize($client['email']) ?></td>
                                    <td><?= sanitize($client['phone']) ?></td>
                                    <td class="text-end">
                                        <a href="clients.php?edit=<?= $client['id'] ?>" class="btn btn-sm btn-outline-primary">Edit</a>
                                        <a href="clients.php?delete=<?= $client['id'] ?>" onclick="return confirm('Delete this client?')" class="btn btn-sm btn-outline-danger">Delete</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            <?php if (empty($clients)): ?>
                                <tr><td colspan="4" class="text-center">No clients added yet.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
