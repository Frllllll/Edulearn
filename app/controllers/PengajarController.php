<?php
class PengajarController extends Controller
{
    public function __construct()
    {
        $this->requireRole('pengajar');
    }

    public function dashboard(): void
    {
        $pengajarId = (int) $_SESSION['user']['id'];
        $mapelModel = new Mapel();

        $stats = $mapelModel->getDashboardStats($pengajarId);
        $recentSubmissions = $mapelModel->getRecentSubmissions($pengajarId, 4);
        $upcomingDeadlines = $mapelModel->getUpcomingDeadlines($pengajarId, 4);

        $this->view('pengajar/dashboard', [
            'stats'             => $stats,
            'recentSubmissions' => $recentSubmissions,
            'upcomingDeadlines' => $upcomingDeadlines,
        ]);
    }

    public function mapel(): void
    {
        $pengajarId = (int) $_SESSION['user']['id'];
        $mapelModel = new Mapel();

        $mapelList = $mapelModel->getByPengajar($pengajarId);
        $flash = $this->getFlash();

        $this->view('pengajar/mapel', [
            'mapelList' => $mapelList,
            'flash'     => $flash,
        ]);
    }

    public function tambahMapel(): void
    {
        $flash = $this->getFlash();
        $this->view('pengajar/tambah_mapel', [
            'flash' => $flash,
        ]);
    }

    public function prosesTambahMapel(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('pengajar/mapel');
        }

        $pengajarId = (int) $_SESSION['user']['id'];
        $kodeMapel  = strtoupper(trim($_POST['kode_mapel'] ?? ''));
        $tingkat    = trim($_POST['kelas'] ?? '');
        $namaMapel  = trim($_POST['nama_mapel'] ?? '');
        $kodeKelas  = strtoupper(trim($_POST['kode_kelas'] ?? ''));
        $deskripsi  = trim($_POST['deskripsi'] ?? '');

        if ($kodeMapel === '' || $tingkat === '' || $namaMapel === '' || $kodeKelas === '') {
            $this->setFlash('error', 'Kode mapel, tingkat/kelas, nama mapel, dan kode kelas wajib diisi.');
            session_write_close();
            $this->redirect('pengajar/tambah_mapel');
        }

        $mapelModel = new Mapel();

        if ($mapelModel->existsKodeKelas($kodeKelas)) {
            $kodeKelas = substr(str_shuffle('ABCDEFGHIJKLMNOPQRSTUVWXYZ'), 0, 3)
                       . '-'
                       . substr(str_shuffle('ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789'), 0, 4);
        }

        $kategori  = 'web';
        $thumbnail = 'course-web.png';
        if (str_starts_with($kodeMapel, 'DB')) {
            $kategori  = 'db';
            $thumbnail = 'course-db.png';
        } elseif (str_starts_with($kodeMapel, 'NET')) {
            $kategori  = 'net';
            $thumbnail = 'course-net.png';
        } elseif (str_starts_with($kodeMapel, 'UIX') || str_starts_with($kodeMapel, 'DES')) {
            $kategori  = 'uiux';
            $thumbnail = 'course-uiux.png';
        }

        if (isset($_FILES['cover_mapel']) && $_FILES['cover_mapel']['error'] === UPLOAD_ERR_OK) {
            $file = $_FILES['cover_mapel'];
            $maxSize = 2 * 1024 * 1024;
            $allowedExt = ['jpg', 'jpeg', 'png', 'webp'];
            $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

            if ($file['size'] > $maxSize) {
                $this->setFlash('error', 'Ukuran gambar sampul maksimal 2MB.');
                session_write_close();
                $this->redirect('pengajar/tambah_mapel');
            }

            if (!in_array($ext, $allowedExt, true) || @getimagesize($file['tmp_name']) === false) {
                $this->setFlash('error', 'Format gambar sampul harus JPG, PNG, atau WEBP.');
                session_write_close();
                $this->redirect('pengajar/tambah_mapel');
            }

            $newFileName = 'mapel_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
            $uploadDir = __DIR__ . '/../../public/assets/img/';
            if (move_uploaded_file($file['tmp_name'], $uploadDir . $newFileName)) {
                $thumbnail = $newFileName;
            }
        }

        $saved = $mapelModel->create([
            'pengajar_id' => $pengajarId,
            'kode_mapel'  => $kodeMapel,
            'kode_kelas'  => $kodeKelas,
            'nama_mapel'  => $namaMapel,
            'kategori'    => $kategori,
            'tingkat'     => $tingkat,
            'deskripsi'   => $deskripsi !== '' ? $deskripsi : null,
            'thumbnail'   => $thumbnail,
        ]);

        if ($saved) {
            $this->setFlash('success', 'Mata pelajaran "' . $namaMapel . '" berhasil ditambahkan.');
        } else {
            $this->setFlash('error', 'Gagal menyimpan mata pelajaran ke database.');
        }

        session_write_close();
        $this->redirect('pengajar/mapel');
    }

    // ==================== MODUL MATERI ====================

    public function materi(): void
    {
        $pengajarId = (int) $_SESSION['user']['id'];
        $materiModel = new Materi();
        $mapelModel  = new Mapel();

        $materiList = $materiModel->getByPengajar($pengajarId);
        $mapelList  = $mapelModel->getByPengajar($pengajarId);
        $selectedMapelId = isset($_GET['mapel_id']) ? (int) $_GET['mapel_id'] : 0;
        $flash = $this->getFlash();

        $this->view('pengajar/materi', [
            'materiList'      => $materiList,
            'mapelList'       => $mapelList,
            'selectedMapelId' => $selectedMapelId,
            'flash'           => $flash,
        ]);
    }

    public function tambahMateri(): void
    {
        $pengajarId = (int) $_SESSION['user']['id'];
        $mapelModel = new Mapel();

        $mapelList = $mapelModel->getByPengajar($pengajarId);
        $selectedMapelId = isset($_GET['mapel_id']) ? (int) $_GET['mapel_id'] : 0;
        $flash = $this->getFlash();

        $this->view('pengajar/tambah_materi', [
            'mapelList'       => $mapelList,
            'selectedMapelId' => $selectedMapelId,
            'flash'           => $flash,
        ]);
    }

    public function prosesTambahMateri(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('pengajar/materi');
        }

        $pengajarId = (int) $_SESSION['user']['id'];
        $mapelId    = (int) ($_POST['id_mapel'] ?? 0);
        $judul      = trim($_POST['judul_materi'] ?? '');
        $tautan     = trim($_POST['tautan_materi'] ?? '');
        $konten     = trim($_POST['deskripsi_materi'] ?? '');

        if ($mapelId <= 0 || $judul === '') {
            $this->setFlash('error', 'Mata pelajaran dan judul materi wajib diisi.');
            session_write_close();
            $this->redirect('pengajar/tambah_materi');
        }

        $mapelModel = new Mapel();
        $ownedMapelIds = array_column($mapelModel->getByPengajar($pengajarId), 'id');
        if (!in_array($mapelId, array_map('intval', $ownedMapelIds), true)) {
            $this->setFlash('error', 'Mata pelajaran tidak valid.');
            session_write_close();
            $this->redirect('pengajar/materi');
        }

        $tipe = 'dokumen';
        $fileAtauUrl = $tautan !== '' ? $tautan : null;
        if ($tautan !== '') {
            $tipe = 'tautan';
        }

        if (isset($_FILES['file_materi']) && $_FILES['file_materi']['error'] === UPLOAD_ERR_OK) {
            $file = $_FILES['file_materi'];
            $allowedExt = ['pdf', 'doc', 'docx', 'ppt', 'pptx', 'xls', 'xlsx', 'txt', 'zip', 'jpg', 'jpeg', 'png', 'mp4', 'webm'];
            $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

            if (!in_array($ext, $allowedExt, true)) {
                $this->setFlash('error', 'Format file lampiran tidak didukung.');
                session_write_close();
                $this->redirect('pengajar/tambah_materi');
            }

            $uploadDir = __DIR__ . '/../../public/uploads/materi/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }

            $newFileName = 'materi_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
            if (move_uploaded_file($file['tmp_name'], $uploadDir . $newFileName)) {
                $fileAtauUrl = 'uploads/materi/' . $newFileName;
                $tipe = in_array($ext, ['mp4', 'webm'], true) ? 'video' : 'dokumen';
            }
        }

        $materiModel = new Materi();
        $saved = $materiModel->create([
            'mapel_id'      => $mapelId,
            'judul'         => $judul,
            'tipe'          => $tipe,
            'konten'        => $konten !== '' ? $konten : null,
            'file_atau_url' => $fileAtauUrl,
            'durasi'        => '15 Menit',
        ]);

        if ($saved) {
            $this->setFlash('success', 'Materi "' . $judul . '" berhasil dipublikasikan.');
        } else {
            $this->setFlash('error', 'Gagal menyimpan materi ke database.');
        }

        session_write_close();
        $this->redirect('pengajar/materi');
    }

    public function editMateri(): void
    {
        $pengajarId = (int) $_SESSION['user']['id'];
        $id = (int) ($_GET['id'] ?? 0);

        $materiModel = new Materi();
        $materi = $materiModel->getByIdAndPengajar($id, $pengajarId);

        if (!$materi) {
            $this->setFlash('error', 'Data materi tidak ditemukan.');
            session_write_close();
            $this->redirect('pengajar/materi');
        }

        $mapelModel = new Mapel();
        $mapelList = $mapelModel->getByPengajar($pengajarId);
        $flash = $this->getFlash();

        $this->view('pengajar/edit_materi', [
            'materi'    => $materi,
            'mapelList' => $mapelList,
            'flash'     => $flash,
        ]);
    }

    public function prosesEditMateri(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('pengajar/materi');
        }

        $pengajarId = (int) $_SESSION['user']['id'];
        $id         = (int) ($_POST['id'] ?? 0);
        $mapelId    = (int) ($_POST['id_mapel'] ?? 0);
        $judul      = trim($_POST['judul_materi'] ?? '');
        $tautan     = trim($_POST['tautan_materi'] ?? '');
        $konten     = trim($_POST['deskripsi_materi'] ?? '');

        $materiModel = new Materi();
        $existing = $materiModel->getByIdAndPengajar($id, $pengajarId);

        if (!$existing) {
            $this->setFlash('error', 'Data materi tidak ditemukan.');
            session_write_close();
            $this->redirect('pengajar/materi');
        }

        if ($mapelId <= 0 || $judul === '') {
            $this->setFlash('error', 'Mata pelajaran dan judul materi wajib diisi.');
            session_write_close();
            $this->redirect('pengajar/edit_materi&id=' . $id);
        }

        $mapelModel = new Mapel();
        $ownedMapelIds = array_column($mapelModel->getByPengajar($pengajarId), 'id');
        if (!in_array($mapelId, array_map('intval', $ownedMapelIds), true)) {
            $this->setFlash('error', 'Mata pelajaran tidak valid.');
            session_write_close();
            $this->redirect('pengajar/edit_materi&id=' . $id);
        }

        $tipe = $existing['tipe'];
        $fileAtauUrl = $existing['file_atau_url'];

        if (isset($_FILES['file_materi']) && $_FILES['file_materi']['error'] === UPLOAD_ERR_OK) {
            $file = $_FILES['file_materi'];
            $allowedExt = ['pdf', 'doc', 'docx', 'ppt', 'pptx', 'xls', 'xlsx', 'txt', 'zip', 'jpg', 'jpeg', 'png', 'mp4', 'webm'];
            $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

            if (!in_array($ext, $allowedExt, true)) {
                $this->setFlash('error', 'Format file lampiran tidak didukung.');
                session_write_close();
                $this->redirect('pengajar/edit_materi&id=' . $id);
            }

            $uploadDir = __DIR__ . '/../../public/uploads/materi/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }

            $newFileName = 'materi_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
            if (move_uploaded_file($file['tmp_name'], $uploadDir . $newFileName)) {
                if (!empty($existing['file_atau_url']) && str_starts_with($existing['file_atau_url'], 'uploads/materi/')) {
                    $oldPath = __DIR__ . '/../../public/' . $existing['file_atau_url'];
                    if (is_file($oldPath)) {
                        @unlink($oldPath);
                    }
                }
                $fileAtauUrl = 'uploads/materi/' . $newFileName;
                $tipe = in_array($ext, ['mp4', 'webm'], true) ? 'video' : 'dokumen';
            }
        } elseif ($tautan !== '') {
            $fileAtauUrl = $tautan;
            $tipe = 'tautan';
        }

        $updated = $materiModel->update($id, [
            'mapel_id'      => $mapelId,
            'judul'         => $judul,
            'tipe'          => $tipe,
            'konten'        => $konten !== '' ? $konten : null,
            'file_atau_url' => $fileAtauUrl,
        ]);

        if ($updated) {
            $this->setFlash('success', 'Perubahan materi "' . $judul . '" berhasil disimpan.');
        } else {
            $this->setFlash('error', 'Gagal memperbarui materi.');
        }

        session_write_close();
        $this->redirect('pengajar/materi');
    }

    public function hapusMateri(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('pengajar/materi');
        }

        $pengajarId = (int) $_SESSION['user']['id'];
        $id = (int) ($_POST['id'] ?? 0);

        $materiModel = new Materi();
        $existing = $materiModel->getByIdAndPengajar($id, $pengajarId);

        if ($existing) {
            if (!empty($existing['file_atau_url']) && str_starts_with($existing['file_atau_url'], 'uploads/materi/')) {
                $filePath = __DIR__ . '/../../public/' . $existing['file_atau_url'];
                if (is_file($filePath)) {
                    @unlink($filePath);
                }
            }
            $materiModel->delete($id);
            $this->setFlash('success', 'Materi "' . $existing['judul'] . '" berhasil dihapus.');
        } else {
            $this->setFlash('error', 'Materi tidak ditemukan.');
        }

        session_write_close();
        $this->redirect('pengajar/materi');
    }

    // ==================== MODUL TUGAS & PENILAIAN ====================

    public function tugas(): void
    {
        $pengajarId = (int) $_SESSION['user']['id'];
        $tugasModel = new Tugas();
        $mapelModel = new Mapel();

        $tugasList = $tugasModel->getByPengajar($pengajarId);
        $mapelList = $mapelModel->getByPengajar($pengajarId);
        $selectedMapelId = isset($_GET['mapel_id']) ? (int) $_GET['mapel_id'] : 0;
        $flash = $this->getFlash();

        $this->view('pengajar/tugas', [
            'tugasList'       => $tugasList,
            'mapelList'       => $mapelList,
            'selectedMapelId' => $selectedMapelId,
            'flash'           => $flash,
        ]);
    }

    public function tambahTugas(): void
    {
        $pengajarId = (int) $_SESSION['user']['id'];
        $mapelModel = new Mapel();

        $mapelList = $mapelModel->getByPengajar($pengajarId);
        $selectedMapelId = isset($_GET['mapel_id']) ? (int) $_GET['mapel_id'] : 0;
        $flash = $this->getFlash();

        $this->view('pengajar/tambah_tugas', [
            'mapelList'       => $mapelList,
            'selectedMapelId' => $selectedMapelId,
            'flash'           => $flash,
        ]);
    }

    public function prosesTambahTugas(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('pengajar/tugas');
        }

        $pengajarId  = (int) $_SESSION['user']['id'];
        $mapelId     = (int) ($_POST['id_mapel'] ?? 0);
        $judul       = trim($_POST['judul_tugas'] ?? '');
        $instruksi   = trim($_POST['instruksi'] ?? '');
        $deadlineRaw = trim($_POST['deadline'] ?? '');

        if ($mapelId <= 0 || $judul === '' || $instruksi === '' || $deadlineRaw === '') {
            $this->setFlash('error', 'Mata pelajaran, judul, instruksi, dan tenggat waktu wajib diisi.');
            session_write_close();
            $this->redirect('pengajar/tambah_tugas');
        }

        $deadlineTs = strtotime($deadlineRaw);
        if ($deadlineTs === false) {
            $this->setFlash('error', 'Format tenggat waktu tidak valid.');
            session_write_close();
            $this->redirect('pengajar/tambah_tugas');
        }
        $deadline = date('Y-m-d H:i:s', $deadlineTs);

        $mapelModel = new Mapel();
        $ownedMapelIds = array_column($mapelModel->getByPengajar($pengajarId), 'id');
        if (!in_array($mapelId, array_map('intval', $ownedMapelIds), true)) {
            $this->setFlash('error', 'Mata pelajaran tidak valid.');
            session_write_close();
            $this->redirect('pengajar/tugas');
        }

        $fileLampiran = null;
        if (isset($_FILES['file_soal']) && $_FILES['file_soal']['error'] === UPLOAD_ERR_OK) {
            $file = $_FILES['file_soal'];
            $allowedExt = ['pdf', 'doc', 'docx', 'ppt', 'pptx', 'xls', 'xlsx', 'txt', 'zip', 'jpg', 'jpeg', 'png'];
            $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

            if (!in_array($ext, $allowedExt, true)) {
                $this->setFlash('error', 'Format file soal tidak didukung.');
                session_write_close();
                $this->redirect('pengajar/tambah_tugas');
            }

            $uploadDir = __DIR__ . '/../../public/uploads/tugas/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }

            $newFileName = 'tugas_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
            if (move_uploaded_file($file['tmp_name'], $uploadDir . $newFileName)) {
                $fileLampiran = 'uploads/tugas/' . $newFileName;
            }
        }

        $tugasModel = new Tugas();
        $saved = $tugasModel->create([
            'mapel_id'      => $mapelId,
            'judul'         => $judul,
            'deskripsi'     => $instruksi,
            'file_lampiran' => $fileLampiran,
            'deadline'      => $deadline,
        ]);

        if ($saved) {
            $this->setFlash('success', 'Tugas "' . $judul . '" berhasil diterbitkan.');
        } else {
            $this->setFlash('error', 'Gagal menyimpan tugas ke database.');
        }

        session_write_close();
        $this->redirect('pengajar/tugas');
    }

    public function editTugas(): void
    {
        $pengajarId = (int) $_SESSION['user']['id'];
        $id = (int) ($_GET['id'] ?? 0);

        $tugasModel = new Tugas();
        $tugas = $tugasModel->getByIdAndPengajar($id, $pengajarId);

        if (!$tugas) {
            $this->setFlash('error', 'Data tugas tidak ditemukan.');
            session_write_close();
            $this->redirect('pengajar/tugas');
        }

        $mapelModel = new Mapel();
        $mapelList = $mapelModel->getByPengajar($pengajarId);
        $flash = $this->getFlash();

        $this->view('pengajar/edit_tugas', [
            'tugas'     => $tugas,
            'mapelList' => $mapelList,
            'flash'     => $flash,
        ]);
    }

    public function prosesEditTugas(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('pengajar/tugas');
        }

        $pengajarId  = (int) $_SESSION['user']['id'];
        $id          = (int) ($_POST['id'] ?? 0);
        $mapelId     = (int) ($_POST['id_mapel'] ?? 0);
        $judul       = trim($_POST['judul_tugas'] ?? '');
        $instruksi   = trim($_POST['instruksi'] ?? '');
        $deadlineRaw = trim($_POST['deadline'] ?? '');

        $tugasModel = new Tugas();
        $existing = $tugasModel->getByIdAndPengajar($id, $pengajarId);

        if (!$existing) {
            $this->setFlash('error', 'Data tugas tidak ditemukan.');
            session_write_close();
            $this->redirect('pengajar/tugas');
        }

        if ($mapelId <= 0 || $judul === '' || $instruksi === '' || $deadlineRaw === '') {
            $this->setFlash('error', 'Semua kolom wajib diisi.');
            session_write_close();
            $this->redirect('pengajar/edit_tugas&id=' . $id);
        }

        $deadlineTs = strtotime($deadlineRaw);
        if ($deadlineTs === false) {
            $this->setFlash('error', 'Format tenggat waktu tidak valid.');
            session_write_close();
            $this->redirect('pengajar/edit_tugas&id=' . $id);
        }
        $deadline = date('Y-m-d H:i:s', $deadlineTs);

        $mapelModel = new Mapel();
        $ownedMapelIds = array_column($mapelModel->getByPengajar($pengajarId), 'id');
        if (!in_array($mapelId, array_map('intval', $ownedMapelIds), true)) {
            $this->setFlash('error', 'Mata pelajaran tidak valid.');
            session_write_close();
            $this->redirect('pengajar/edit_tugas&id=' . $id);
        }

        $fileLampiran = $existing['file_lampiran'];
        if (isset($_FILES['file_soal']) && $_FILES['file_soal']['error'] === UPLOAD_ERR_OK) {
            $file = $_FILES['file_soal'];
            $allowedExt = ['pdf', 'doc', 'docx', 'ppt', 'pptx', 'xls', 'xlsx', 'txt', 'zip', 'jpg', 'jpeg', 'png'];
            $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

            if (!in_array($ext, $allowedExt, true)) {
                $this->setFlash('error', 'Format file soal tidak didukung.');
                session_write_close();
                $this->redirect('pengajar/edit_tugas&id=' . $id);
            }

            $uploadDir = __DIR__ . '/../../public/uploads/tugas/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }

            $newFileName = 'tugas_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
            if (move_uploaded_file($file['tmp_name'], $uploadDir . $newFileName)) {
                if (!empty($existing['file_lampiran']) && str_starts_with($existing['file_lampiran'], 'uploads/tugas/')) {
                    $oldPath = __DIR__ . '/../../public/' . $existing['file_lampiran'];
                    if (is_file($oldPath)) {
                        @unlink($oldPath);
                    }
                }
                $fileLampiran = 'uploads/tugas/' . $newFileName;
            }
        }

        $updated = $tugasModel->update($id, [
            'mapel_id'      => $mapelId,
            'judul'         => $judul,
            'deskripsi'     => $instruksi,
            'file_lampiran' => $fileLampiran,
            'deadline'      => $deadline,
        ]);

        if ($updated) {
            $this->setFlash('success', 'Perubahan tugas "' . $judul . '" berhasil disimpan.');
        } else {
            $this->setFlash('error', 'Gagal memperbarui tugas.');
        }

        session_write_close();
        $this->redirect('pengajar/tugas');
    }

    public function hapusTugas(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('pengajar/tugas');
        }

        $pengajarId = (int) $_SESSION['user']['id'];
        $id = (int) ($_POST['id'] ?? 0);

        $tugasModel = new Tugas();
        $existing = $tugasModel->getByIdAndPengajar($id, $pengajarId);

        if ($existing) {
            if (!empty($existing['file_lampiran']) && str_starts_with($existing['file_lampiran'], 'uploads/tugas/')) {
                $filePath = __DIR__ . '/../../public/' . $existing['file_lampiran'];
                if (is_file($filePath)) {
                    @unlink($filePath);
                }
            }
            $tugasModel->delete($id);
            $this->setFlash('success', 'Tugas "' . $existing['judul'] . '" berhasil dihapus.');
        } else {
            $this->setFlash('error', 'Tugas tidak ditemukan.');
        }

        session_write_close();
        $this->redirect('pengajar/tugas');
    }

    public function pengumpulan(): void
    {
        $pengajarId = (int) $_SESSION['user']['id'];
        $tugasId = isset($_GET['tugas_id']) ? (int) $_GET['tugas_id'] : 0;

        $pengumpulanModel = new PengumpulanTugas();
        $submissions = $pengumpulanModel->getByPengajar($pengajarId, $tugasId);
        $flash = $this->getFlash();

        $this->view('pengajar/pengumpulan', [
            'submissions'     => $submissions,
            'selectedTugasId' => $tugasId,
            'flash'           => $flash,
        ]);
    }

    public function prosesNilai(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('pengajar/pengumpulan');
        }

        $pengajarId = (int) $_SESSION['user']['id'];
        $id         = (int) ($_POST['id'] ?? 0);
        $tugasId    = (int) ($_POST['tugas_id'] ?? 0);
        $nilaiRaw   = $_POST['nilai'] ?? '';

        $redirectTarget = $tugasId > 0
            ? 'pengajar/pengumpulan&tugas_id=' . $tugasId
            : 'pengajar/pengumpulan';

        if (!is_numeric($nilaiRaw) || (int) $nilaiRaw < 0 || (int) $nilaiRaw > 100) {
            $this->setFlash('error', 'Nilai harus berupa angka antara 0 sampai 100.');
            session_write_close();
            $this->redirect($redirectTarget);
        }

        $pengumpulanModel = new PengumpulanTugas();
        $updated = $pengumpulanModel->updateNilaiByPengajar($id, $pengajarId, (int) $nilaiRaw);

        if ($updated) {
            $this->setFlash('success', 'Nilai (' . (int) $nilaiRaw . ') berhasil disimpan.');
        } else {
            $this->setFlash('error', 'Gagal menyimpan nilai.');
        }

        session_write_close();
        $this->redirect($redirectTarget);
    }
}