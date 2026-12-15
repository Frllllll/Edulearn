<?php
class Tugas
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
        $sql = "SELECT t.*, m.nama_mapel, m.kode_mapel,
                       (SELECT COUNT(*) FROM pengumpulan_tugas pt WHERE pt.tugas_id = t.id) AS total_kumpul,
                       (SELECT COUNT(*) FROM kelas_siswa ks WHERE ks.mapel_id = m.id) AS total_siswa
                FROM tugas t
                INNER JOIN mapel m ON t.mapel_id = m.id
                WHERE m.pengajar_id = :pengajar_id
                ORDER BY t.deadline ASC, t.id DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['pengajar_id' => $pengajarId]);
        return $stmt->fetchAll();
    }

    public function getByIdAndPengajar(int $id, int $pengajarId): ?array
    {
        $sql = "SELECT t.*, m.nama_mapel, m.pengajar_id
                FROM tugas t
                INNER JOIN mapel m ON t.mapel_id = m.id
                WHERE t.id = :id AND m.pengajar_id = :pengajar_id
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
        $sql = "INSERT INTO tugas (mapel_id, judul, deskripsi, file_lampiran, deadline)
                VALUES (:mapel_id, :judul, :deskripsi, :file_lampiran, :deadline)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'mapel_id'      => $data['mapel_id'],
            'judul'         => $data['judul'],
            'deskripsi'     => $data['deskripsi'],
            'file_lampiran' => $data['file_lampiran'],
            'deadline'      => $data['deadline'],
        ]);
    }

    public function update(int $id, array $data): bool
    {
        $sql = "UPDATE tugas
                SET mapel_id = :mapel_id,
                    judul = :judul,
                    deskripsi = :deskripsi,
                    file_lampiran = :file_lampiran,
                    deadline = :deadline
                WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'id'            => $id,
            'mapel_id'      => $data['mapel_id'],
            'judul'         => $data['judul'],
            'deskripsi'     => $data['deskripsi'],
            'file_lampiran' => $data['file_lampiran'],
            'deadline'      => $data['deadline'],
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM tugas WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }

    // ==================== METHOD SISWA ====================

    public function getBySiswa(int $siswaId, int $limit = 0): array
    {
        $sql = "SELECT t.*,
                       m.nama_mapel, m.kode_mapel,
                       pt.id AS submission_id,
                       pt.status AS submission_status,
                       pt.nilai AS submission_nilai,
                       pt.submitted_at
                FROM tugas t
                INNER JOIN mapel m ON t.mapel_id = m.id
                INNER JOIN kelas_siswa ks ON ks.mapel_id = m.id
                LEFT JOIN pengumpulan_tugas pt ON pt.tugas_id = t.id AND pt.siswa_id = :siswa_id_pt
                WHERE ks.siswa_id = :siswa_id_ks
                ORDER BY (pt.id IS NULL) DESC, t.deadline ASC";
        if ($limit > 0) {
            $sql .= " LIMIT " . (int) $limit;
        }
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'siswa_id_pt' => $siswaId,
            'siswa_id_ks' => $siswaId,
        ]);
        return $stmt->fetchAll();
    }

    public function getByIdForSiswa(int $id, int $siswaId): ?array
    {
        $sql = "SELECT t.*,
                       m.nama_mapel, m.kode_mapel,
                       u.nama AS nama_pengajar,
                       pt.id AS submission_id,
                       pt.file_jawaban,
                       pt.catatan_siswa,
                       pt.status AS submission_status,
                       pt.nilai AS submission_nilai,
                       pt.submitted_at
                FROM tugas t
                INNER JOIN mapel m ON t.mapel_id = m.id
                INNER JOIN kelas_siswa ks ON ks.mapel_id = m.id
                INNER JOIN users u ON m.pengajar_id = u.id
                LEFT JOIN pengumpulan_tugas pt ON pt.tugas_id = t.id AND pt.siswa_id = :siswa_id_pt
                WHERE t.id = :id AND ks.siswa_id = :siswa_id_ks
                LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'siswa_id_pt' => $siswaId,
            'id'          => $id,
            'siswa_id_ks' => $siswaId,
        ]);
        $result = $stmt->fetch();
        return $result ?: null;
    }
}