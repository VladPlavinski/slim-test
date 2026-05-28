<?php

namespace Src\Models;

use PDO;

class UserModel
{
    private PDO $pdo;
    private $tableName = "users";

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
        $this->init();
    }

    private function init(): void
    {
        if (!$this->isTableExists()) {
            $this->createTable();
        }
    }

    private function isTableExists(): bool
    {
        $query = "SHOW TABLES LIKE :tableName";
        $statement = $this->pdo->prepare($query);
        $statement->execute([':tableName' => $this->tableName]);
        return $statement->rowCount() > 0;
    }

    private function createTable(): void
    {
        $query = "CREATE TABLE IF NOT EXISTS `{$this->tableName}` (
        `id` int(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
        `login` varchar(255) NOT NULL,
        `password` varchar(255) NOT NULL,
        `token` VARCHAR(64) NULL)";
        $statement = $this->pdo->prepare($query);
        $statement->execute();
    }

    public function create(string $login, string $password): bool
    {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $query = "INSERT INTO `{$this->tableName}` (login, password) VALUES (:login, :password)";
        $stmt = $this->pdo->prepare($query);

        return $stmt->execute([
            ':login' => $login,
            ':password' => $hashedPassword
        ]);
    }

    public function findBySmt(string $value, string $field = 'login'): ?array
    {
        $allowedFields = ['login', 'token', 'id'];

        if (!in_array($field, $allowedFields)) {
            throw new Exception("Field '{$field}' is not allowed for search");
        }

        if($field == 'token') {
            $value = hash('sha256', $value);
        }

        $query = "SELECT * FROM `{$this->tableName}` WHERE `{$field}` = :value LIMIT 1";
        $statement = $this->pdo->prepare($query);
        $statement->execute([
            ':value' => $value
        ]);

        $user = $statement->fetch(PDO::FETCH_ASSOC);

        return $user ?: null;
    }

    public function setAuthToken(string $token, $userId): string
    {
        $hashedToken = hash('sha256', $token);

        $query = "UPDATE {$this->tableName} SET token = :token WHERE id = :id";
        $statement = $this->pdo->prepare($query);
        $statement->execute([
            ':token' => $hashedToken,
            ':id' => $userId
        ]);

        return $token;
    }

    public function clearAuthToken(int $userId): void
    {
        $query = "UPDATE {$this->tableName} SET token = NULL WHERE id = :id";
        $statement = $this->pdo->prepare($query);
        $statement->execute([':id' => $userId]);
    }
}