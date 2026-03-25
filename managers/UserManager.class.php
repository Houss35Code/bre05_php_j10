<?php
require_once __DIR__ . '/../models/User.class.php';

class UserManager {
    private array $users = [];
    private PDO $db;

    public function __construct() {
        $this->db = new PDO(
            'mysql:host=localhost;dbname=houssounihalifa_userbase_poo;charset=utf8',
            'root',
            '',
            [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
            ]
        );
    }

    public function getUsers(): array { return $this->users; }
    public function setUsers(array $users): void { $this->users = $users; }

    public function loadUsers(): void {
        $stmt = $this->db->query('SELECT * FROM users');
        $rows = $stmt->fetchAll();
        $users = [];

        foreach ($rows as $row) {
            $user = new User($row['username'], $row['email'], $row['password'], $row['role']);
            $user->setId($row['id']);
            $users[] = $user;
        }

        $this->setUsers($users);
    }

    public function saveUser(User $user): void {
        $stmt = $this->db->prepare('
            INSERT INTO users (username, email, password, role, created_at)
            VALUES (:username, :email, :password, :role, NOW())
        ');
        $stmt->execute([
            ':username' => $user->getUsername(),
            ':email'    => $user->getEmail(),
            ':password' => password_hash($user->getPassword(), PASSWORD_BCRYPT),
            ':role'     => $user->getRole()
        ]);

        $user->setId((int) $this->db->lastInsertId());
    }

    public function deleteUser(User $user): void {
        $stmt = $this->db->prepare('DELETE FROM users WHERE id = :id');
        $stmt->execute([':id' => $user->getId()]);
    }
}