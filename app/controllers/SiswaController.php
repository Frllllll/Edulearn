<?php
class SiswaController extends Controller
{
    public function __construct()
    {
        $this->requireRole('siswa');
    }

    public function dashboard(): void
    {
        $siswaId = (int) $_SESSION['user']['id'];
        $mapelModel  = new Mapel();
        $materiModel = new Materi();
        $tugasModel  = new Tugas();

        $stats        = $mapelModel->getSiswaDashboardStats($siswaId);
        $mapelList    = $mapelModel->getBySiswa($siswaId);
        $tugasList    = $tugasModel->getBySiswa($siswaId, 3);
        $materiTerbaru = $materiModel->getBySiswa($siswaId, 3);

        $this->view('siswa/dashboard', [
            'stats'         => $stats,
            'mapelList'     => $mapelList,
            'tugasList'     => $tugasList,
            'materiTerbaru' => $materiTerbaru,
        ]);
    }

    public function mapel(): void
    {
        $siswaId = (int) $_SESSION['user']['id'];
        $mapelModel = new Mapel();

        $mapelList = $mapelModel->getBySiswa($siswaId);
        $flash = $this->getFlash();

        $this->view('siswa/mapel', [
            'mapelList' => $mapelList,
            'flash'     => $flash,
        ]);
    }

    public function gabungKelas(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('siswa/mapel');
        }

        $siswaId   = (int) $_SESSION['user']['id'];
        $kodeKelas = strtoupper(trim($_POST['kode_kelas'] ?? ''));

        if ($kodeKelas === '') {
            $this->setFlash('error', 'Masukkan kode kelas terlebih dahulu.');
            session_write_close();
            $this->redirect('siswa/mapel');
        }

        $mapelModel = new Mapel();
        $mapel = $mapelModel->findByKodeKelas($kodeKelas);

        if (!$mapel) {
            $this->setFlash('error', 'Kode kelas "' . $kodeKelas . '" tidak ditemukan. Periksa kembali kode dari pengajar.');
            session_write_close();
            $this->redirect('siswa/mapel');
        }

        if ($mapelModel->isSiswaEnrolled($siswaId, (int) $mapel['id'])) {
            $this->setFlash('error', 'Anda sudah terdaftar di kelas "' . $mapel['nama_mapel'] . '".');
            session_write_close();
            $this->redirect('siswa/mapel');
        }

        if ($mapelModel->enrollSiswa($siswaId, (int) $mapel['id'])) {
            $this->setFlash('success', 'Berhasil bergabung ke kelas "' . $mapel['nama_mapel'] . '"!');
        } else {
            $this->setFlash('error', 'Gagal memproses pendaftaran kelas.');
        }

        session_write_close();
        $this->redirect('siswa/mapel');
    }

    public function materi(): void
    {
        $siswaId = (int) $_SESSION['user']['id'];
        $materiModel = new Materi();
        $mapelModel  = new Mapel();

        $materiList      = $materiModel->getBySiswa($siswaId);
        $mapelList       = $mapelModel->getBySiswa($siswaId);
        $selectedMapelId = isset($_GET['mapel_id']) ? (int) $_GET['mapel_id'] : 0;

        $this->view('siswa/materi', [
            'materiList'      => $materiList,
            'mapelList'       => $mapelList,
            'selectedMapelId' => $selectedMapelId,
        ]);
    }

    public function detailMateri(): void
    {
        $siswaId = (int) $_SESSION['user']['id'];
        $id = (int) ($_GET['id'] ?? 0);

        $materiModel = new Materi();
        $materi = $materiModel->getByIdForSiswa($id, $siswaId);

        if (!$materi) {
            $this->redirect('siswa/materi');
        }

        $playlist = $materiModel->getByMapel((int) $materi['mapel_id']);

        $this->view('siswa/detail_materi', [
            'materi'   => $materi,
            'playlist' => $playlist,
        ]);
    }

    public function tugas(): void
    {
        $siswaId = (int) $_SESSION['user']['id'];
        $tugasModel = new Tugas();

        $tugasList       = $tugasModel->getBySiswa($siswaId);
        $selectedMapelId = isset($_GET['mapel_id']) ? (int) $_GET['mapel_id'] : 0;

        if ($selectedMapelId > 0) {
            $tugasList = array_filter($tugasList, static fn(array $t): bool => (int) $t['mapel_id'] === $selectedMapelId);
        }

        $this->view('siswa/tugas', [
            'tugasList'       => $tugasList,
            'selectedMapelId' => $selectedMapelId,
        ]);
    }

    public function detailTugas(): void
    {
        $siswaId = (int) $_SESSION['user']['id'];
        $id = (int) ($_GET['id'] ?? 0);

        $tugasModel = new Tugas();
        $tugas = $tugasModel->getByIdForSiswa($id, $siswaId);

        if (!$tugas) {
            $this->redirect('siswa/tugas');
        }

        $this->view('siswa/detail_tugas', [
            'tugas' => $tugas,
        ]);
    }

    public function kumpulkanTugas(): void
    {
        $siswaId = (int) $_SESSION['user']['id'];
        $id = (int) ($_GET['id'] ?? 0);

        $tugasModel = new Tugas();
        $tugas = $tugasModel->getByIdForSiswa($id, $siswaId);

        if (!$tugas) {
            $this->redirect('siswa/tugas');
        }

        if (($tugas['submission_status'] ?? '') === 'dinilai') {
            $this->setFlash('error', 'Tugas ini sudah dinilai oleh pengajar sehingga tidak dapat diubah.');
            session_write_close();
            $this->redirect('siswa/riwayat_tugas');
        }

        $flash = $this->getFlash();

        $this->view('siswa/kumpulkan_tugas', [
            'tugas' => $tugas,
            'flash' => $flash,
        ]);
    }

    public function prosesKumpulkanTugas(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('siswa/tugas');
        }

        $siswaId = (int) $_SESSION['user']['id'];
        $tugasId = (int) ($_POST['tugas_id'] ?? 0);
        $catatan = trim($_POST['catatan'] ?? '');

        $tugasModel = new Tugas();
        $tugas = $tugasModel->getByIdForSiswa($tugasId, $siswaId);

        if (!$tugas) {
            $this->redirect('siswa/tugas');
        }

        if (($tugas['submission_status'] ?? '') === 'dinilai') {
            $this->setFlash('error', 'Tugas ini sudah dinilai dan tidak dapat diubah.');
            session_write_close();
            $this->redirect('siswa/riwayat_tugas');
        }

        if (!isset($_FILES['file_jawaban']) || $_FILES['file_jawaban']['error'] !== UPLOAD_ERR_OK) {
            $this->setFlash('error', 'Silakan pilih file jawaban terlebih dahulu.');
            session_write_close();
            $this->redirect('siswa/kumpulkan_tugas&id=' . $tugasId);
        }

        $file = $_FILES['file_jawaban'];
        $maxSize = 10 * 1024 * 1024;
        $allowedExt = ['pdf', 'doc', 'docx', 'zip', 'rar', 'sql', 'txt', 'ppt', 'pptx', 'xls', 'xlsx', 'jpg', 'jpeg', 'png'];
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

        if ($file['size'] > $maxSize) {
            $this->setFlash('error', 'Ukuran file jawaban maksimal 10MB.');
            session_write_close();
            $this->redirect('siswa/kumpulkan_tugas&id=' . $tugasId);
        }

        if (!in_array($ext, $allowedExt, true)) {
            $this->setFlash('error', 'Format file jawaban tidak didukung.');
            session_write_close();
            $this->redirect('siswa/kumpulkan_tugas&id=' . $tugasId);
        }

        $uploadDir = __DIR__ . '/../../public/uploads/jawaban/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $newFileName = 'jawaban_' . $siswaId . '_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
        if (!move_uploaded_file($file['tmp_name'], $uploadDir . $newFileName)) {
            $this->setFlash('error', 'Gagal mengunggah file jawaban ke server.');
            session_write_close();
            $this->redirect('siswa/kumpulkan_tugas&id=' . $tugasId);
        }

        $pengumpulanModel = new PengumpulanTugas();
        $saved = $pengumpulanModel->submitOrUpdate(
            $tugasId,
            $siswaId,
            'uploads/jawaban/' . $newFileName,
            $catatan !== '' ? $catatan : null
        );

        if ($saved) {
            // Hapus file jawaban lama jika siswa memperbarui jawaban sebelum dinilai
            if (!empty($tugas['file_jawaban']) && str_starts_with($tugas['file_jawaban'], 'uploads/jawaban/')) {
                $oldPath = __DIR__ . '/../../public/' . $tugas['file_jawaban'];
                if (is_file($oldPath)) {
                    @unlink($oldPath);
                }
            }
            $this->setFlash('success', 'Jawaban untuk tugas "' . $tugas['judul'] . '" berhasil dikumpulkan!');
            session_write_close();
            $this->redirect('siswa/riwayat_tugas');
        }

        if (is_file($uploadDir . $newFileName)) {
            @unlink($uploadDir . $newFileName);
        }

        $this->setFlash('error', 'Gagal menyimpan data pengumpulan ke database.');
        session_write_close();
        $this->redirect('siswa/kumpulkan_tugas&id=' . $tugasId);
    }

    public function riwayatTugas(): void
    {
        $siswaId = (int) $_SESSION['user']['id'];
        $pengumpulanModel = new PengumpulanTugas();

        $riwayatList = $pengumpulanModel->getBySiswa($siswaId);
        $flash = $this->getFlash();

        $this->view('siswa/riwayat_tugas', [
            'riwayatList' => $riwayatList,
            'flash'       => $flash,
        ]);
    }
}