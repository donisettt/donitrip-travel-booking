<?php

require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../middleware/AuthMiddleware.php';
require_once __DIR__ . '/../services/TransactionService.php';

/**
 * Admin Controller
 * 
 * Handles all admin-related operations including dashboard,
 * transaction management, tour management, and profile management.
 * 
 * @package Controllers
 * @author DoniTrip Development Team
 * @version 1.0.0
 */
class Admin extends Controller
{
    /**
     * Transaction service instance
     * 
     * @var TransactionService
     */
    private $transactionService;

    /**
     * Admin constructor
     * 
     * Initializes services and checks admin authentication.
     */
    public function __construct()
    {
        AuthMiddleware::requireAdmin();
        $this->transactionService = new TransactionService();
    }

    /**
     * Displays admin dashboard
     * 
     * Shows statistics, charts, and recent transactions.
     * 
     * @return void
     */
    public function index(): void
    {
        $data['page_title'] = "Admin Dashboard";
        $data['stats'] = $this->transactionService->getDashboardStats();
        
        $homeModel = $this->model('HomeModel');
        $data['stats']['total_tours'] = count($homeModel->getAllTours());
        
        $this->view('admin/index', $data);
    }

    /**
     * Displays all transactions
     * 
     * Shows a list of all transactions for admin management.
     * 
     * @return void
     */
    public function transactions(): void
    {
        $data['page_title'] = "Kelola Transaksi";
        $data['transactions'] = $this->model('TransactionModel')->getAllTransactions();
        $this->view('admin/transactions', $data);
    }

    /**
     * Displays transaction edit form
     * 
     * Shows form to update transaction payment status.
     * 
     * @param int $id Transaction ID
     * @return void
     */
    public function edit(int $id): void
    {
        $data['page_title'] = "Update Status Transaksi";
        $data['tx'] = $this->model('TransactionModel')->getTransactionById($id);
        
        if (!$data['tx']) {
            header('Location: ' . BASEURL . '/admin/transactions');
            exit;
        }
        
        $this->view('admin/edit', $data);
    }

    /**
     * Updates transaction payment status
     * 
     * Processes status update form submission.
     * 
     * @return void
     */
    public function updateStatus(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASEURL . '/admin/transactions');
            exit;
        }

        $id = (int)($_POST['id'] ?? 0);
        $status = $_POST['status'] ?? '';

        if ($id > 0 && !empty($status)) {
            $transactionModel = $this->model('TransactionModel');
            if ($transactionModel->updatePaymentStatus($id, $status) > 0) {
                header('Location: ' . BASEURL . '/admin/transactions');
                exit;
            }
        }

        echo "Gagal mengupdate status.";
    }

    /**
     * Displays tour management page
     * 
     * Shows list of all tours for admin management.
     * 
     * @return void
     */
    public function tours(): void
    {
        $data['page_title'] = "Kelola Paket Wisata";
        $data['tours'] = $this->model('HomeModel')->getAllTours();
        $this->view('admin/tours/index', $data);
    }

    /**
     * Displays tour creation form
     * 
     * Shows form to add a new tour.
     * 
     * @return void
     */
    public function createTour(): void
    {
        $data['page_title'] = "Tambah Wisata Baru";
        $this->view('admin/tours/create', $data);
    }

    /**
     * Processes tour creation
     * 
     * Handles form submission to create a new tour.
     * 
     * @return void
     */
    public function storeTour(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASEURL . '/admin/tours');
            exit;
        }

        $homeModel = $this->model('HomeModel');
        if ($homeModel->addTour($_POST) > 0) {
            header('Location: ' . BASEURL . '/admin/tours');
            exit;
        }

        echo "Gagal menambahkan wisata.";
    }

    /**
     * Deletes a tour
     * 
     * Removes a tour from the database.
     * 
     * @param int $id Tour ID
     * @return void
     */
    public function deleteTour(int $id): void
    {
        $homeModel = $this->model('HomeModel');
        if ($homeModel->deleteTour($id) > 0) {
            header('Location: ' . BASEURL . '/admin/tours');
            exit;
        }

        echo "Gagal menghapus wisata.";
    }

    /**
     * Displays tour edit form
     * 
     * Shows form to edit an existing tour.
     * 
     * @param int $id Tour ID
     * @return void
     */
    public function editTour(int $id): void
    {
        $data['page_title'] = "Edit Wisata";
        $data['tour'] = $this->model('HomeModel')->getTourById($id);
        
        if (!$data['tour']) {
            header('Location: ' . BASEURL . '/admin/tours');
            exit;
        }
        
        $this->view('admin/tours/edit', $data);
    }

    /**
     * Processes tour update
     * 
     * Handles form submission to update an existing tour.
     * 
     * @return void
     */
    public function updateTour(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASEURL . '/admin/tours');
            exit;
        }

        $homeModel = $this->model('HomeModel');
        if ($homeModel->updateTour($_POST) > 0) {
            header('Location: ' . BASEURL . '/admin/tours');
            exit;
        }

        echo "Gagal mengupdate wisata.";
    }

    /**
     * Displays admin profile page
     * 
     * Shows admin profile information and edit forms.
     * 
     * @return void
     */
    public function profile(): void
    {
        $data['page_title'] = "Profil Saya";
        $userModel = $this->model('UserModel');
        $data['user'] = $userModel->getUserById(AuthMiddleware::getUserId());
        $this->view('admin/profile', $data);
    }

    /**
     * Updates admin profile
     * 
     * Processes profile update form submission.
     * 
     * @return void
     */
    public function updateProfile(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASEURL . '/admin/profile');
            exit;
        }

        $userModel = $this->model('UserModel');
        $id = AuthMiddleware::getUserId();
        $name = $_POST['name'] ?? '';
        $email = $_POST['email'] ?? '';

        if ($userModel->updateProfile($id, $name, $email) > 0) {
            $_SESSION['user_name'] = $name;
            $_SESSION['user_email'] = $email;
            header('Location: ' . BASEURL . '/admin/profile?success=1');
        } else {
            header('Location: ' . BASEURL . '/admin/profile?error=1');
        }
        exit;
    }

    /**
     * Updates admin password
     * 
     * Processes password update form submission.
     * 
     * @return void
     */
    public function updatePassword(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASEURL . '/admin/profile');
            exit;
        }

        $userModel = $this->model('UserModel');
        $id = AuthMiddleware::getUserId();
        $currentPassword = $_POST['current_password'] ?? '';
        $newPassword = $_POST['new_password'] ?? '';

        if (!$userModel->verifyPassword($id, $currentPassword)) {
            header('Location: ' . BASEURL . '/admin/profile?error=2');
            exit;
        }

        if ($userModel->updatePassword($id, $newPassword) > 0) {
            header('Location: ' . BASEURL . '/admin/profile?success=2');
        } else {
            header('Location: ' . BASEURL . '/admin/profile?error=3');
        }
        exit;
    }
}
