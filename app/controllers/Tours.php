<?php

require_once __DIR__ . '/../core/Controller.php';

/**
 * Tours Controller
 * 
 * Handles tour-related pages including tour listing and tour details.
 * 
 * @package Controllers
 * @author DoniTrip Development Team
 * @version 1.0.0
 */
class Tours extends Controller
{
    /**
     * Displays all tours page
     * 
     * Shows a grid/list of all available tours.
     * 
     * @return void
     */
    public function index(): void
    {
        $data['page_title'] = 'Semua Paket Wisata';
        $data['tours'] = $this->model('HomeModel')->getAllTours();
        $this->view('tours/index', $data);
    }

    /**
     * Displays tour detail page
     * 
     * Shows detailed information about a specific tour.
     * Redirects to tours list if tour not found.
     * 
     * @param int $id Tour ID
     * @return void
     */
    public function detail(int $id = 0): void
    {
        if ($id === 0) {
            header('Location: ' . BASEURL . '/tours');
            exit;
        }

        $data['tour'] = $this->model('HomeModel')->getTourById($id);

        if (!$data['tour']) {
            die('404: Wisata tidak ditemukan!');
        }

        $data['page_title'] = $data['tour']['title'];
        $this->view('tours/detail', $data);
    }
}
