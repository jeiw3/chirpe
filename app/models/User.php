<?php

class User
{
    public function create(PDO $pdo, string $name, string $email): string
    {
        if (trim($name) === '' || trim($email) === '') {
            throw new Exception('Empty field name or email');
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new Exception("Email is invalid");
        }

        $query = "INSERT INTO users (name, email) VALUES (:name, :email)";
        $stmt = $pdo->prepare($query);

        $stmt->execute([
            'name' => $name,
            'email' => $email
        ]);

        return 'Usuario creado';
    }

    public function getAll(PDO $pdo): array
    {
        $stmt = $pdo->prepare("SELECT id, name, email FROM users");
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function find(PDO $pdo, int $id)
    {
        $query = "SELECT id, name, email FROM users WHERE id = :id";
        $stmt = $pdo->prepare($query);

        $stmt->execute([
            'id' => $id
        ]);

        $result = $stmt->fetch();

        return $result ?: null;
    }

    public function updateUser(PDO $pdo, string $name, string $email, int $id): void
    {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new Exception("Email inválido");
        }

        $query = "UPDATE users SET name = :name, email = :email WHERE id = :id";
        $stmt = $pdo->prepare($query);

        $stmt->execute([
            'name' => $name,
            'email' => $email,
            'id' => $id
        ]);
    }

    public function delete(PDO $pdo, int $id): void
    {
        $query = "DELETE FROM users WHERE id = :id";
        $stmt = $pdo->prepare($query);

        $stmt->execute([
            'id' => $id
        ]);
    }
}