<?php

require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../middleware/AuthMiddleware.php';
require_once __DIR__ . '/../services/TransactionService.php';

/**
 * Checkout Controller
 * 
 * Handles checkout process including displaying checkout form
 * and processing transaction creation.
 * 
 * @package Controllers
 * @author DoniTrip Development Team
 * @version 1.0.0
 */
class Checkout extends Controller
{
    /**
     * Transaction service instance
     * 
     * @var TransactionService
     */
    private $transactionService;

    /**
     * Checkout constructor
     * 
     * Initializes services and checks authentication.
     */
    public function __construct()
    {
        AuthMiddleware::requireAuth();
        $this->transactionService = new TransactionService();
    }

    /**
     * Displays checkout page
     * 
     * Shows checkout form with user information and cart items.
     * Redirects to cart if cart is empty.
     * 
     * @return void
     */
    public function index(): void
    {
        $userId = AuthMiddleware::getUserId();
        
        $data = [
            'user' => $this->model('UserModel')->getUserById($userId),
            'cart_items' => $this->model('CartModel')->getCartByUser($userId)
        ];

        if (empty($data['cart_items'])) {
            header('Location: ' . BASEURL . '/cart');
            exit;
        }

        $this->view('checkout/index', $data);
    }

    /**
     * Processes checkout
     * 
     * Creates transaction from cart items and clears the cart.
     * 
     * @return void
     */
    public function process(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASEURL . '/checkout');
            exit;
        }

        $userId = AuthMiddleware::getUserId();

        $customerData = [
            'customer_name' => $_POST['customer_name'] ?? '',
            'customer_email' => $_POST['customer_email'] ?? '',
            'customer_phone' => $_POST['customer_phone'] ?? '',
            'payment_method' => $_POST['payment_method'] ?? ''
        ];

        $result = $this->transactionService->createTransactionFromCart($userId, $customerData);

        if ($result['success']) {
            $orderId = $result['order_id'];
            echo "<script>alert('Pemesanan Berhasil! Kode Booking Anda: {$orderId}'); window.location.href='" . BASEURL . "/home';</script>";
        } else {
            echo "<script>alert('Gagal memproses pemesanan: {$result['message']}'); window.location.href='" . BASEURL . "/checkout';</script>";
        }
        exit;
    }
}
