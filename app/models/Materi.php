<?php
class Materi
{
    private PDO $db;

    public function __construct()
    {
        $database = new Database();
        $this->db = $database->getConnection();
    }

    // ==================== METHOD PENGAJAR ====================

    public function getByPengajar(int $pengajarId): array
    {
        $sql = "SELECT mt.*, m.nama_mapel, m.kode_mapel
                FROM materi mt
                INNER JOIN mapel m ON mt.mapel_id = m.id
                WHERE m.pengajar_id = :pengajar_id
                ORDER BY mt.created_at DESC, mt.id DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['pengajar_id' => $pengajarId]);
        return $stmt->fetchAll();
    }

    public function getByIdAndPengajar(int $id, int $pengajarId): ?array
    {
        $sql = "SELECT mt.*, m.nama_mapel, m.pengajar_id
                FROM materi mt
                INNER JOIN mapel m ON mt.mapel_id = m.id
                WHERE mt.id = :id AND m.pengajar_id = :pengajar_id
                LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'id'          => $id,
            'pengajar_id' => $pengajarId,
        ]);
        $result = $stmt->fetch();
        return $result ?: null;
    }

    public function create(array $data): bool
    {
        $sql = "INSERT INTO materi (mapel_id, judul, tipe, konten, file_atau_url, durasi)
                VALUES (:mapel_id, :judul, :tipe, :konten, :file_atau_url, :durasi)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'mapel_id'      => $data['mapel_id'],
            'judul'         => $data['judul'],
            'tipe'          => $data['tipe'],
            'konten'        => $data['konten'],
            'file_atau_url' => $data['file_atau_url'],
            'durasi'        => $data['durasi'] ?? '15 Menit',
        ]);
    }

    public function update(int $id, array $data): bool
    {
        $sql = "UPDATE materi
                SET mapel_id = :mapel_id,
                    judul = :judul,
                    tipe = :tipe,
                    konten = :konten,
                    file_atau_url = :file_atau_url
                WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'id'            => $id,
            'mapel_id'      => $data['mapel_id'],
            'judul'         => $data['judul'],
            'tipe'          => $data['tipe'],
            'konten'        => $data['konten'],
            'file_atau_url' => $data['file_atau_url'],
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM materi WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }

    // ==================== METHOD SISWA ====================

    public function getBySiswa(int $siswaId, int $limit = 0): array
    {
        $sql = "SELECT mt.*,
                       m.nama_mapel, m.kode_mapel, m.thumbnail,
                       u.nama AS nama_pengajar, u.avatar AS avatar_pengajar
                FROM materi mt
                INNER JOIN mapel m ON mt.mapel_id = m.id
                INNER JOIN kelas_siswa ks ON ks.mapel_id = m.id
                INNER JOIN users u ON m.pengajar_id = u.id
                WHERE ks.siswa_id = :siswa_id
                ORDER BY mt.created_at DESC, mt.id DESC";
        if ($limit > 0) {
            $sql .= " LIMIT " . (int) $limit;
        }
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['siswa_id' => $siswaId]);
        return $stmt->fetchAll();
    }

    public function getByIdForSiswa(int $id, int $siswaId): ?array
    {
        $sql = "SELECT mt.*,
                       m.nama_mapel, m.kode_mapel, m.thumbnail,
                       u.nama AS nama_pengajar, u.avatar AS avatar_pengajar
                FROM materi mt
                INNER JOIN mapel m ON mt.mapel_id = m.id
                INNER JOIN kelas_siswa ks ON ks.mapel_id = m.id
                INNER JOIN users u ON m.pengajar_id = u.id
                WHERE mt.id = :id AND ks.siswa_id = :siswa_id
                LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'id'       => $id,
            'siswa_id' => $siswaId,
        ]);
        $result = $stmt->fetch();
        return $result ?: null;
    }

    public function getByMapel(int $mapelId): array
    {
        $sql = "SELECT id, judul, tipe, durasi, created_at
                FROM materi
                WHERE mapel_id = :mapel_id
                ORDER BY id ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['mapel_id' => $mapelId]);
        return $stmt->fetchAll();
    }
}