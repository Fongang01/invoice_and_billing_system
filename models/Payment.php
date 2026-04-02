<?php
class Payment
{
    public static function create(PDO $pdo, $userId, $invoiceId, $amount, $paidAt)
    {
        $stmt = $pdo->prepare('INSERT INTO payments (user_id, invoice_id, amount, paid_at, created_at) VALUES (?, ?, ?, ?, NOW())');
        return $stmt->execute([$userId, $invoiceId, $amount, $paidAt]);
    }

    public static function deleteByInvoice(PDO $pdo, $invoiceId)
    {
        $stmt = $pdo->prepare('DELETE FROM payments WHERE invoice_id = ?');
        return $stmt->execute([$invoiceId]);
    }

    public static function findByInvoice(PDO $pdo, $invoiceId)
    {
        $stmt = $pdo->prepare('SELECT * FROM payments WHERE invoice_id = ? ORDER BY paid_at DESC LIMIT 1');
        $stmt->execute([$invoiceId]);
        return $stmt->fetch();
    }

    public static function all(PDO $pdo, $userId)
    {
        $stmt = $pdo->prepare('SELECT payments.*, invoices.invoice_number, clients.name AS client_name FROM payments JOIN invoices ON payments.invoice_id = invoices.id JOIN clients ON invoices.client_id = clients.id WHERE payments.user_id = ? ORDER BY payments.paid_at DESC');
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }
}
