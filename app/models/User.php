<?php
class User
{
    private PDO $db;

    public function __construct()
    {
        $database = new Database();
        $this->db = $database->getConnection();
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE id = :id LIMIT 1");
        $stmt->execute(['id' => $id]);
        $user = $stmt->fetch();
        return $user ?: null;
    }

    public function findByEmail(string $email): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE email = :email LIMIT 1");
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch();
        return $user ?: null;
    }

    public function create(array $data): bool
    {
        $sql = "INSERT INTO users (nama, email, password, role, avatar)
                VALUES (:nama, :email, :password, :role, :avatar)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'nama'     => $data['nama'],
            'email'    => $data['email'],
            'password' => $data['password'],
            'role'     => $data['role'],
            'avatar'   => $data['avatar'],
        ]);
    }

    public function updateNama(int $id, string $nama): bool
    {
        $stmt = $this->db->prepare("UPDATE users SET nama = :nama WHERE id = :id");
        return $stmt->execute([
            'id'   => $id,
            'nama' => $nama,
        ]);
    }

    public function updatePassword(int $id, string $hashedPassword): bool
    {
        $stmt = $this->db->prepare("UPDATE users SET password = :password WHERE id = :id");
        return $stmt->execute([
            'id'       => $id,
            'password' => $hashedPassword,
        ]);
    }

    public function updateAvatar(int $id, string $avatar): bool
    {
        $stmt = $this->db->prepare("UPDATE users SET avatar = :avatar WHERE id = :id");
        return $stmt->execute([
            'id'     => $id,
            'avatar' => $avatar,
        ]);
    }
}