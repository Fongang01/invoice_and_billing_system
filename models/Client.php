<?php
class Client
{
    public static function all(PDO $pdo, $userId)
    {
        $stmt = $pdo->prepare('SELECT * FROM clients WHERE user_id = ? ORDER BY created_at DESC');
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    public static function find(PDO $pdo, $id, $userId)
    {
        $stmt = $pdo->prepare('SELECT * FROM clients WHERE id = ? AND user_id = ? LIMIT 1');
        $stmt->execute([$id, $userId]);
        return $stmt->fetch();
    }

    public static function create(PDO $pdo, $userId, $name, $email, $phone, $address)
    {
        $stmt = $pdo->prepare('INSERT INTO clients (user_id, name, email, phone, address, created_at) VALUES (?, ?, ?, ?, ?, NOW())');
        $stmt->execute([$userId, $name, $email, $phone, $address]);
        return $pdo->lastInsertId();
    }

    public static function update(PDO $pdo, $id, $userId, $name, $email, $phone, $address)
    {
        $stmt = $pdo->prepare('UPDATE clients SET name = ?, email = ?, phone = ?, address = ? WHERE id = ? AND user_id = ?');
        return $stmt->execute([$name, $email, $phone, $address, $id, $userId]);
    }

    public static function delete(PDO $pdo, $id, $userId)
    {
        $stmt = $pdo->prepare('DELETE FROM clients WHERE id = ? AND user_id = ?');
        return $stmt->execute([$id, $userId]);
    }
}
