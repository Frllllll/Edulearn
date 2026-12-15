<?php
class HomeController extends Controller
{
    public function index(): void
    {
        $mapelModel  = new Mapel();
        $overview    = $mapelModel->getPublicOverview();
        $currentUser = $_SESSION['user'] ?? null;

        $this->view('home/index', [
            'overview'    => $overview,
            'currentUser' => $currentUser,
        ]);
    }
}