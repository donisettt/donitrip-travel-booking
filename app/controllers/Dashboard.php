<?php

require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../middleware/AuthMiddleware.php';

/**
 * Dashboard Controller
 * 
 * Handles user dashboard displaying transaction history.
 * 
 * @package Controllers
 * @author DoniTrip Development Team
 * @version 1.0.0
 */
class Dashboard extends Controller
{
    /**
     * Dashboard constructor
     * 
     * Checks authentication before allowing access.
     */
    public function __construct()
    {
        AuthMiddleware::requireAuth();
    }

    /**
     * Displays user dashboard
     * 
     * Shows transaction history for the logged-in user.
     * 
     * @return void
     */
    public function index(): void
    {
        $userId = AuthMiddleware::getUserId();
        
        $data = [
            'transactions' => $this->model('TransactionModel')->getTransactionsByUserId($userId),
            'page_title' => "Riwayat Pesanan Saya"
        ];

        $this->view('dashboard/index', $data);
    }

    /**
     * Displays transaction detail
     * 
     * Shows detailed information about a specific transaction including
     * transaction details and QR code for invoice verification.
     * 
     * @param int $id Transaction ID
     * @return void
     */
    public function detail(int $id): void
    {
        $userId = AuthMiddleware::getUserId();
        $transactionModel = $this->model('TransactionModel');
        
        $transaction = $transactionModel->getTransactionById($id);
        
        if (!$transaction || $transaction['user_id'] != $userId) {
            header('Location: ' . BASEURL . '/dashboard');
            exit;
        }

        $data = [
            'transaction' => $transaction,
            'details' => $transactionModel->getTransactionDetails($id),
            'page_title' => "Detail Transaksi - " . $transaction['order_id']
        ];

        $this->view('dashboard/detail', $data);
    }
}
