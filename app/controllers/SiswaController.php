<?php
class SiswaController extends Controller
{
    public function __construct()
    {
        $this->requireRole('siswa');
    }

    public function dashboard(): void       { $this->view('siswa/dashboard'); }
    public function mapel(): void           { $this->view('siswa/mapel'); }
    public function materi(): void          { $this->view('siswa/materi'); }
    public function detailMateri(): void    { $this->view('siswa/detail_materi'); }
    public function tugas(): voidp{ $this->view('siswa/tugas'); }
    public function detailTugas(): void     { $this->view('siswa/detail_tugas'); }
    public function kumpulkanTugas(): void  { $this->view('siswa/kumpulkan_tugas'); }
    public function riwayatTugas(): void    { $this->view('siswa/riwayat_tugas'); }
}