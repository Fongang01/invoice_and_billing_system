<?php
class Invoice
{
    public static function all(PDO $pdo, $userId, $search = null, $status = null)
    {
        $sql = 'SELECT invoices.*, clients.name AS client_name FROM invoices JOIN clients ON invoices.client_id = clients.id WHERE invoices.user_id = ?';
        $params = [$userId];

        if ($search) {
            $sql .= ' AND clients.name LIKE ?';
            $params[] = '%' . $search . '%';
        }
        if ($status) {
            if ($status === 'overdue') {
                $sql .= ' AND invoices.status != "paid" AND invoices.due_date < CURDATE()';
            } else {
                $sql .= ' AND invoices.status = ?';
                $params[] = $status;
            }
        }
        $sql .= ' ORDER BY invoices.issue_date DESC';
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public static function unpaid(PDO $pdo, $userId)
    {
        $stmt = $pdo->prepare('SELECT invoices.*, clients.name AS client_name FROM invoices JOIN clients ON invoices.client_id = clients.id WHERE invoices.user_id = ? AND invoices.status != "paid" ORDER BY invoices.issue_date DESC');
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    public static function find(PDO $pdo, $id, $userId)
    {
        $stmt = $pdo->prepare('SELECT invoices.*, clients.name AS client_name, clients.email AS client_email, clients.phone AS client_phone, clients.address AS client_address FROM invoices JOIN clients ON invoices.client_id = clients.id WHERE invoices.id = ? AND invoices.user_id = ? LIMIT 1');
        $stmt->execute([$id, $userId]);
        return $stmt->fetch();
    }

    public static function create(PDO $pdo, $userId, $data)
    {
        $stmt = $pdo->prepare('INSERT INTO invoices (user_id, client_id, invoice_number, status, issue_date, due_date, tax_rate, subtotal, tax_amount, total, notes, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())');
        $stmt->execute([
            $userId,
            $data['client_id'],
            $data['invoice_number'],
            $data['status'],
            $data['issue_date'],
            $data['due_date'],
            $data['tax_rate'],
            $data['subtotal'],
            $data['tax_amount'],
            $data['total'],
            $data['notes']
        ]);
        return $pdo->lastInsertId();
    }

    public static function update(PDO $pdo, $id, $userId, $data)
    {
        $stmt = $pdo->prepare('UPDATE invoices SET client_id = ?, invoice_number = ?, status = ?, issue_date = ?, due_date = ?, tax_rate = ?, subtotal = ?, tax_amount = ?, total = ?, notes = ?, updated_at = NOW() WHERE id = ? AND user_id = ?');
        return $stmt->execute([
            $data['client_id'],
            $data['invoice_number'],
            $data['status'],
            $data['issue_date'],
            $data['due_date'],
            $data['tax_rate'],
            $data['subtotal'],
            $data['tax_amount'],
            $data['total'],
            $data['notes'],
            $id,
            $userId
        ]);
    }

    public static function delete(PDO $pdo, $id, $userId)
    {
        $stmt = $pdo->prepare('DELETE FROM invoices WHERE id = ? AND user_id = ?');
        return $stmt->execute([$id, $userId]);
    }

    public static function updateStatus(PDO $pdo, $id, $userId, $status)
    {
        $stmt = $pdo->prepare('UPDATE invoices SET status = ?, updated_at = NOW() WHERE id = ? AND user_id = ?');
        return $stmt->execute([$status, $id, $userId]);
    }

    public static function totals(PDO $pdo, $userId)
    {
        $stmt = $pdo->prepare('SELECT SUM(total) AS revenue, COUNT(*) AS total_invoices, SUM(CASE WHEN status = "paid" THEN 1 ELSE 0 END) AS paid_count, SUM(CASE WHEN status != "paid" THEN 1 ELSE 0 END) AS unpaid_count FROM invoices WHERE user_id = ?');
        $stmt->execute([$userId]);
        return $stmt->fetch();
    }

    public static function monthlyRevenue(PDO $pdo, $userId)
    {
        $stmt = $pdo->prepare('SELECT DATE_FORMAT(issue_date, "%Y-%m") AS month, SUM(total) AS revenue FROM invoices WHERE user_id = ? GROUP BY month ORDER BY month DESC LIMIT 12');
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }
}
