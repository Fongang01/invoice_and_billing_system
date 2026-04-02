<?php
class InvoiceItem
{
    public static function all(PDO $pdo, $invoiceId)
    {
        $stmt = $pdo->prepare('SELECT * FROM invoice_items WHERE invoice_id = ? ORDER BY id ASC');
        $stmt->execute([$invoiceId]);
        return $stmt->fetchAll();
    }

    public static function createMany(PDO $pdo, $invoiceId, $items)
    {
        $stmt = $pdo->prepare('INSERT INTO invoice_items (invoice_id, description, quantity, unit_price, total) VALUES (?, ?, ?, ?, ?)');
        foreach ($items as $item) {
            if (trim($item['description']) === '') {
                continue;
            }
            $stmt->execute([
                $invoiceId,
                $item['description'],
                $item['quantity'],
                $item['unit_price'],
                $item['total'],
            ]);
        }
    }

    public static function deleteByInvoice(PDO $pdo, $invoiceId)
    {
        $stmt = $pdo->prepare('DELETE FROM invoice_items WHERE invoice_id = ?');
        return $stmt->execute([$invoiceId]);
    }
}
