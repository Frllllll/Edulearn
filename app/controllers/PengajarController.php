<?php
class PengajarController extends Controller
{
    public function __construct()
    {
        $this->requireRole('pengajar');
    }

    public function dashboard(): void     { $this->view('pengajar/dashboard'); }
    public function mapel(): void         { $this->view('pengajar/mapel'); }
    public function tambahMapel(): void   { $this->view('pengajar/tambah_mapel'); }
    public function materi(): void        { $this->view('pengajar/materi'); }
    public function tambahMateri(): void  { $this->view('pengajar/tambah_materi'); }
    public function editMateri(): void    { $this->view('pengajar/edit_materi'); }
    public function tugas(): void         { $this->view('pengajar/tugas'); }
    public function tambahTugas(): void   { $this->view('pengajar/tambah_tugas'); }
    public function editTugas(): void     { $this->view('pengajar/edit_tugas'); }
    public function pengumpulan(): void   { $this->view('pengajar/pengumpulan'); }
}