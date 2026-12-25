<?php
class Mapel
{
    private PDO $db;

    public function __construct()
    {
        $database = new Database();
        $this->db =$database->getConnection();
    }

    // ==================== METHOD PENGAJAR ====================

    public function getByPengajar(int $pengajarId): array
    {
        $sql = "SELECT m.*,
                       (SELECT COUNT(*) FROM kelas_siswa ks WHERE ks.mapel_id = m.id) AS total_siswa,
                       (SELECT COUNT(*) FROM materi mt WHERE mt.mapel_id = m.id) AS total_materi,
                       (SELECT COUNT(*) FROM tugas t WHERE t.mapel_id = m.id) AS total_tugas
                FROM mapel m
                WHERE m.pengajar_id = :pengajar_id
                ORDER BY m.created_at DESC, m.id DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['pengajar_id' =>$pengajarId]);
        return $stmt->fetchAll();
    }

    public function existsKodeKelas(string $kodeKelas): bool
    {
        $stmt =$this->db->prepare("SELECT id FROM mapel WHERE kode_kelas = :kode_kelas LIMIT 1");
        $stmt->execute(['kode_kelas' =>$kodeKelas]);
        return (bool) $stmt->fetch();
    }

    public function create(array $data): bool
    {
        $sql = "INSERT INTO mapel (pengajar_id, kode_mapel, kode_kelas, nama_mapel, kategori, tingkat, deskripsi, thumbnail)
                VALUES (:pengajar_id, :kode_mapel, :kode_kelas, :nama_mapel, :kategori, :tingkat, :deskripsi, :thumbnail)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'pengajar_id' => $data['pengajar_id'],
            'kode_mapel'  => $data['kode_mapel'],
            'kode_kelas'  => $data['kode_kelas'],
            'nama_mapel'  => $data['nama_mapel'],
            'kategori'    => $data['kategori'],
            'tingkat'     => $data['tingkat'],
            'deskripsi'   => $data['deskripsi'],
            'thumbnail'   => $data['thumbnail'],
        ]);
    }

    public function getDashboardStats(int $pengajarId): array
    {
        $stmtMapel =$this->db->prepare("SELECT COUNT(*) FROM mapel WHERE pengajar_id = :id");
        $stmtMapel->execute(['id' =>$pengajarId]);
        $totalMapel = (int)$stmtMapel->fetchColumn();

        $stmtSiswa =$this->db->prepare("
            SELECT COUNT(DISTINCT ks.siswa_id)
            FROM kelas_siswa ks
            INNER JOIN mapel m ON ks.mapel_id = m.id
            WHERE m.pengajar_id = :id
        ");
        $stmtSiswa->execute(['id' =>$pengajarId]);
        $totalSiswa = (int)$stmtSiswa->fetchColumn();

        $stmtMateri =$this->db->prepare("
            SELECT COUNT(*)
            FROM materi mt
            INNER JOIN mapel m ON mt.mapel_id = m.id
            WHERE m.pengajar_id = :id
        ");
        $stmtMateri->execute(['id' =>$pengajarId]);
        $totalMateri = (int)$stmtMateri->fetchColumn();

        $stmtTugas =$this->db->prepare("
            SELECT COUNT(*)
            FROM tugas t
            INNER JOIN mapel m ON t.mapel_id = m.id
            WHERE m.pengajar_id = :id
        ");
        $stmtTugas->execute(['id' =>$pengajarId]);
        $totalTugas = (int)$stmtTugas->fetchColumn();

        $stmtPending =$this->db->prepare("
            SELECT COUNT(*)
            FROM pengumpulan_tugas pt
            INNER JOIN tugas t ON pt.tugas_id = t.id
            INNER JOIN mapel m ON t.mapel_id = m.id
            WHERE m.pengajar_id = :id AND pt.status = 'menunggu'
        ");
        $stmtPending->execute(['id' =>$pengajarId]);
        $perluDinilai = (int)$stmtPending->fetchColumn();

        return [
            'total_mapel'        => $totalMapel,
            'total_siswa'        => $totalSiswa,
            'total_materi'       => $totalMateri,
            'total_tugas'        => $totalTugas,
            'perlu_dinilai'      => $perluDinilai,
            'menunggu_penilaian' => $perluDinilai,
        ];
    }

    public function getRecentSubmissions(int $pengajarId, int$limit = 4): array
    {
        $sql = "SELECT pt.id, pt.submitted_at, pt.status, pt.nilai,
                       u.nama AS nama_siswa, u.avatar AS avatar_siswa,
                       t.judul AS judul_tugas, m.nama_mapel
                FROM pengumpulan_tugas pt
                INNER JOIN users u ON pt.siswa_id = u.id
                INNER JOIN tugas t ON pt.tugas_id = t.id
                INNER JOIN mapel m ON t.mapel_id = m.id
                WHERE m.pengajar_id = :pengajar_id
                ORDER BY pt.submitted_at DESC
                LIMIT " . (int) $limit;
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['pengajar_id' =>$pengajarId]);
        return $stmt->fetchAll();
    }

    public function getUpcomingDeadlines(int $pengajarId, int$limit = 4): array
    {
        $sql = "SELECT t.id, t.judul, t.deadline, m.nama_mapel,
                       (SELECT COUNT(*) FROM pengumpulan_tugas pt WHERE pt.tugas_id = t.id) AS total_kumpul,
                       (SELECT COUNT(*) FROM kelas_siswa ks WHERE ks.mapel_id = m.id) AS total_siswa
                FROM tugas t
                INNER JOIN mapel m ON t.mapel_id = m.id
                WHERE m.pengajar_id = :pengajar_id
                ORDER BY t.deadline ASC
                LIMIT " . (int) $limit;
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['pengajar_id' =>$pengajarId]);
        return $stmt->fetchAll();
    }

    // ==================== METHOD SISWA ====================

    public function findByKodeKelas(string $kodeKelas): ?array
    {
        $sql = "SELECT m.*, u.nama AS nama_pengajar
                FROM mapel m
                INNER JOIN users u ON m.pengajar_id = u.id
                WHERE UPPER(m.kode_kelas) = UPPER(:kode_kelas)
                LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['kode_kelas' =>$kodeKelas]);
        $result =$stmt->fetch();
        return $result ?: null;
    }

    public function isSiswaEnrolled(int $siswaId, int$mapelId): bool
    {
        $stmt =$this->db->prepare("SELECT id FROM kelas_siswa WHERE siswa_id = :siswa_id AND mapel_id = :mapel_id LIMIT 1");
        $stmt->execute([
            'siswa_id' => $siswaId,
            'mapel_id' => $mapelId,
        ]);
        return (bool) $stmt->fetch();
    }

    public function enrollSiswa(int $siswaId, int$mapelId): bool
    {
        $stmt =$this->db->prepare("INSERT INTO kelas_siswa (siswa_id, mapel_id) VALUES (:siswa_id, :mapel_id)");
        return $stmt->execute([
            'siswa_id' => $siswaId,
            'mapel_id' => $mapelId,
        ]);
    }

    public function getBySiswa(int $siswaId): array
    {
        $sql = "SELECT m.*,
                       u.nama AS nama_pengajar,
                       u.avatar AS avatar_pengajar,
                       (SELECT COUNT(*) FROM materi mt WHERE mt.mapel_id = m.id) AS total_materi,
                       (SELECT COUNT(*) FROM tugas t WHERE t.mapel_id = m.id) AS total_tugas,
                       (SELECT COUNT(*)
                        FROM pengumpulan_tugas pt
                        INNER JOIN tugas t2 ON pt.tugas_id = t2.id
                        WHERE t2.mapel_id = m.id AND pt.siswa_id = :siswa_id_sub) AS tugas_selesai
                FROM kelas_siswa ks
                INNER JOIN mapel m ON ks.mapel_id = m.id
                INNER JOIN users u ON m.pengajar_id = u.id
                WHERE ks.siswa_id = :siswa_id
                ORDER BY ks.id DESC";
        $stmt =$this->db->prepare($sql);$stmt->execute([
            'siswa_id_sub' => $siswaId,
            'siswa_id'     => $siswaId,
        ]);
        return $stmt->fetchAll();
    }

    public function getSiswaDashboardStats(int $siswaId): array
    {
        $stmtKelas =$this->db->prepare("SELECT COUNT(*) FROM kelas_siswa WHERE siswa_id = :siswa_id");
        $stmtKelas->execute(['siswa_id' =>$siswaId]);
        $totalKelas = (int)$stmtKelas->fetchColumn();

        $stmtMateri =$this->db->prepare("
            SELECT COUNT(*)
            FROM materi mt
            INNER JOIN kelas_siswa ks ON mt.mapel_id = ks.mapel_id
            WHERE ks.siswa_id = :siswa_id
        ");
        $stmtMateri->execute(['siswa_id' =>$siswaId]);
        $totalMateri = (int)$stmtMateri->fetchColumn();

        $stmtAktif =$this->db->prepare("
            SELECT COUNT(*)
            FROM tugas t
            INNER JOIN kelas_siswa ks ON t.mapel_id = ks.mapel_id
            LEFT JOIN pengumpulan_tugas pt ON pt.tugas_id = t.id AND pt.siswa_id = :siswa_id_pt
            WHERE ks.siswa_id = :siswa_id_ks AND pt.id IS NULL
        ");
        $stmtAktif->execute([
            'siswa_id_pt' => $siswaId,
            'siswa_id_ks' => $siswaId,
        ]);
        $tugasAktif = (int)$stmtAktif->fetchColumn();

        $stmtNilai =$this->db->prepare("
            SELECT COUNT(*) AS total_kumpul,
                   SUM(CASE WHEN status = 'dinilai' THEN 1 ELSE 0 END) AS total_dinilai,
                   AVG(CASE WHEN status = 'dinilai' THEN nilai ELSE NULL END) AS rata_nilai
            FROM pengumpulan_tugas
            WHERE siswa_id = :siswa_id
        ");
        $stmtNilai->execute(['siswa_id' =>$siswaId]);
        $nilaiRow =$stmtNilai->fetch();

        return [
            'total_kelas'   => $totalKelas,
            'total_materi'  => $totalMateri,
            'tugas_aktif'   => $tugasAktif,
            'total_kumpul'  => (int) ($nilaiRow['total_kumpul'] ?? 0), 'total_dinilai' => (int) ($nilaiRow['total_dinilai'] ?? 0),
            'rata_nilai'    => $nilaiRow['rata_nilai'] !== null ? round((float) $nilaiRow['rata_nilai'], 1) : null,
        ];
    }
    
    // ==================== METHOD BERANDA PUBLIK ====================

    public function getPublicOverview(): array
    {
        $totalMateri = (int)$this->db->query("SELECT COUNT(*) FROM materi")->fetchColumn();
        $totalMapel  = (int)$this->db->query("SELECT COUNT(*) FROM mapel")->fetchColumn();
        $totalUsers  = (int)$this->db->query("SELECT COUNT(*) FROM users")->fetchColumn();

        $sqlMapel = "SELECT m.*, u.nama AS nama_pengajar, u.avatar AS avatar_pengajar,
                            (SELECT COUNT(*) FROM materi mt WHERE mt.mapel_id = m.id) AS total_materi,
                            (SELECT COUNT(*) FROM kelas_siswa ks WHERE ks.mapel_id = m.id) AS total_siswa
                     FROM mapel m
                     INNER JOIN users u ON m.pengajar_id = u.id
                     ORDER BY m.created_at DESC
                     LIMIT 6";
        $katalogMapel = $this->db->query($sqlMapel)->fetchAll();

        return [
            'total_materi'  => $totalMateri,
            'total_mapel'   => $totalMapel,
            'total_users'   => $totalUsers,
            'katalog_mapel' => $katalogMapel,
        ];
    }
}