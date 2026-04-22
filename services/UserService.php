<?php
require_once __DIR__. '/../config/Database.php';
require_once __DIR__.'/../app/models/User.php';

class UserService
{
    private Database $conn;

    public function __construct(Database $conn)
    {
        $this->conn = $conn;
    }

    public function createUser(User $user, string $name, string $email): string
    {
        $pdo = $this->conn->connect();

        try {
            $pdo->beginTransaction();

            $userCreate = $user->create($pdo, $name, $email);

            $pdo->commit();
            return $userCreate;

        } catch (\PDOException $e) {
            $pdo->rollBack();
            throw new \Exception("Error al insertar: " . $e->getMessage());
        }
    }

    public function getAllUsers(User $user): array
    {
        $pdo = $this->conn->connect();
        return $user->getAll($pdo);
    }

    public function findUserId(User $user, int $id)
    {
        $pdo = $this->conn->connect();

        $user = $user->find($pdo, $id);

        if (!$user) {
            throw new \Exception('No existe ningun registro con este Id');
        }

        return $user;
    }

    public function updateInfoUser(User $user, int $id, array $data): string
    {
        $pdo = $this->conn->connect();

        $oldUser = $this->findUserId($user, $id);

        $name = $data['name'] ?? $oldUser['name'];
        $email = $data['email'] ?? $oldUser['email'];

        try {
            $pdo->beginTransaction();

            $user->updateUser($pdo, $name, $email, $id);

            $pdo->commit();

            return "Usuario actualizado correctamente";

        } catch (\PDOException $e) {
            $pdo->rollBack();
            throw new \Exception("Error al actualizar: " . $e->getMessage());
        }
    }

    public function deleteUser(User $user, int $id): string
    {
        $pdo = $this->conn->connect();

        $user->delete($pdo, $id);

        return "Usuario eliminado correctamente";
    }
}