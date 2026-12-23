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

    public function findByVerificationToken(string $token): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE verification_token = :token LIMIT 1");
        $stmt->execute(['token' => $token]);
        $user = $stmt->fetch();
        return $user ?: null;
    }

    public function create(array $data): bool
    {
        $isVerified = (int) ($data['is_verified'] ?? 0);
        $verifiedAt = $isVerified === 1
            ? (new DateTimeImmutable('now', new DateTimeZone('Asia/Jakarta')))->format('Y-m-d H:i:s')
            : null;

        $sql = "INSERT INTO users (
                    nama, email, password, role, avatar,
                    is_verified, verification_token, verification_expires_at, verified_at
                ) VALUES (
                    :nama, :email, :password, :role, :avatar,
                    :is_verified, :verification_token, :verification_expires_at, :verified_at
                )";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'nama'                    => $data['nama'],
            'email'                   => $data['email'],
            'password'                => $data['password'],
            'role'                    => $data['role'],
            'avatar'                  => $data['avatar'],
            'is_verified'             => $isVerified,
            'verification_token'      => $data['verification_token'] ?? null,
            'verification_expires_at' => $data['verification_expires_at'] ?? null,
            'verified_at'             => $verifiedAt,
        ]);
    }

    public function markEmailVerified(int $id): bool
    {
        $now  = (new DateTimeImmutable('now', new DateTimeZone('Asia/Jakarta')))->format('Y-m-d H:i:s');
        $stmt = $this->db->prepare(
            "UPDATE users
             SET is_verified = 1,
                 verification_token = NULL,
                 verification_expires_at = NULL,
                 verified_at = :verified_at
             WHERE id = :id"
        );
        return $stmt->execute([
            'id'          => $id,
            'verified_at' => $now,
        ]);
    }

    public function deleteUnverifiedByEmail(string $email): bool
    {
        $stmt = $this->db->prepare("DELETE FROM users WHERE email = :email AND is_verified = 0");
        return $stmt->execute(['email' => $email]);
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