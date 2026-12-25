<?php
class PengumpulanTugas
{
    private PDO $db;

    public function __construct()
    {
        $database = new Database();
        $this->db = $database->getConnection();
    }

    // ==================== METHOD PENGAJAR ====================

    public function getByPengajar(int $pengajarId, int $tugasId = 0): array
    {
        $sql = "SELECT pt.*,
                       u.nama AS nama_siswa, u.avatar AS avatar_siswa,
                       t.judul AS judul_tugas,
                       m.nama_mapel
                FROM pengumpulan_tugas pt
                INNER JOIN users u ON pt.siswa_id = u.id
                INNER JOIN tugas t ON pt.tugas_id = t.id
                INNER JOIN mapel m ON t.mapel_id = m.id
                WHERE m.pengajar_id = :pengajar_id";

        $params = ['pengajar_id' => $pengajarId];

        if ($tugasId > 0) {
            $sql .= " AND pt.tugas_id = :tugas_id";
            $params['tugas_id'] = $tugasId;
        }

        $sql .= " ORDER BY FIELD(pt.status, 'menunggu', 'dinilai'), pt.submitted_at DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function updateNilaiByPengajar(int $id, int $pengajarId, int $nilai): bool
    {
        $check = $this->db->prepare("
            SELECT pt.id
            FROM pengumpulan_tugas pt
            INNER JOIN tugas t ON pt.tugas_id = t.id
            INNER JOIN mapel m ON t.mapel_id = m.id
            WHERE pt.id = :id AND m.pengajar_id = :pengajar_id
            LIMIT 1
        ");
        $check->execute([
            'id'          => $id,
            'pengajar_id' => $pengajarId,
        ]);

        if (!$check->fetch()) {
            return false;
        }

        $sql = "UPDATE pengumpulan_tugas
                SET nilai = :nilai,
                    status = 'dinilai'
                WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'id'    => $id,
            'nilai' => $nilai,
        ]);
    }

    // ==================== METHOD SISWA ====================

    public function getBySiswa(int $siswaId): array
    {
        $sql = "SELECT pt.*,
                       t.judul AS judul_tugas,
                       m.nama_mapel, m.kode_mapel
                FROM pengumpulan_tugas pt
                INNER JOIN tugas t ON pt.tugas_id = t.id
                INNER JOIN mapel m ON t.mapel_id = m.id
                WHERE pt.siswa_id = :siswa_id
                ORDER BY pt.submitted_at DESC, pt.id DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['siswa_id' => $siswaId]);
        return $stmt->fetchAll();
    }

    public function findByTugasAndSiswa(int $tugasId, int $siswaId): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM pengumpulan_tugas WHERE tugas_id = :tugas_id AND siswa_id = :siswa_id LIMIT 1");
        $stmt->execute([
            'tugas_id' => $tugasId,
            'siswa_id' => $siswaId,
        ]);
        $result = $stmt->fetch();
        return $result ?: null;
    }

    public function submitOrUpdate(int $tugasId, int $siswaId, string $fileJawaban, ?string $catatan): bool
    {
        $existing = $this->findByTugasAndSiswa($tugasId, $siswaId);

        if ($existing) {
            $sql = "UPDATE pengumpulan_tugas
                    SET file_jawaban = :file_jawaban,
                        catatan_siswa = :catatan_siswa,
                        status = 'menunggu',
                        submitted_at = NOW()
                    WHERE id = :id";
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([
                'id'            => (int) $existing['id'],
                'file_jawaban'  => $fileJawaban,
                'catatan_siswa' => $catatan,
            ]);
        }

        $sql = "INSERT INTO pengumpulan_tugas (tugas_id, siswa_id, file_jawaban, catatan_siswa, status)
                VALUES (:tugas_id, :siswa_id, :file_jawaban, :catatan_siswa, 'menunggu')";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'tugas_id'      => $tugasId,
            'siswa_id'      => $siswaId,
            'file_jawaban'  => $fileJawaban,
            'catatan_siswa' => $catatan,
        ]);
    }
}