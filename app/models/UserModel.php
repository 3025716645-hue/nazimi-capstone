<?php
/**
 * Customer and staff accounts. Passwords are stored with password_hash() and
 * checked with password_verify(); nothing is compared in clear text.
 */

declare(strict_types=1);

final class UserModel
{
    public static function findCustomerByEmail(string $email): ?array
    {
        $stmt = db()->prepare('SELECT id, name, email, phone, password_hash FROM users WHERE email = :email');
        $stmt->execute([':email' => $email]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function verifyCustomer(string $email, string $password): ?array
    {
        $row = self::findCustomerByEmail($email);
        if ($row === null || !password_verify($password, $row['password_hash'])) {
            return null;
        }
        unset($row['password_hash']);
        return $row;
    }

    public static function verifyStaff(string $email, string $password): ?array
    {
        $stmt = db()->prepare('SELECT id, name, email, role, password_hash FROM staff WHERE email = :email');
        $stmt->execute([':email' => $email]);
        $row = $stmt->fetch();
        if ($row === null || !password_verify($password, $row['password_hash'])) {
            return null;
        }
        unset($row['password_hash']);
        return $row;
    }
}
