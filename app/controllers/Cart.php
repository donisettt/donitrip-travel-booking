<?php

require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../middleware/AuthMiddleware.php';
require_once __DIR__ . '/../services/CartService.php';

/**
 * Cart Controller
 * 
 * Handles shopping cart operations including viewing cart,
 * adding items, and removing items.
 * 
 * @package Controllers
 * @author DoniTrip Development Team
 * @version 1.0.0
 */
class Cart extends Controller
{
    /**
     * Cart service instance
     * 
     * @var CartService
     */
    private $cartService;

    /**
     * Cart constructor
     * 
     * Initializes services and checks authentication.
     */
    public function __construct()
    {
        AuthMiddleware::requireAuth();
        $this->cartService = new CartService();
    }

    /**
     * Displays cart page
     * 
     * Shows all items in the user's shopping cart.
     * 
     * @return void
     */
    public function index(): void
    {
        $userId = AuthMiddleware::getUserId();
        $data['cart_items'] = $this->model('CartModel')->getCartByUser($userId);
        $this->view('cart/index', $data);
    }

    /**
     * Adds a product to cart
     * 
     * Adds a product (tour, hotel, or car) to the user's cart.
     * 
     * @param string $type Product type (tour, hotel, car)
     * @param int $id Product ID
     * @return void
     */
    public function add(string $type, int $id): void
    {
        $userId = AuthMiddleware::getUserId();
        $result = $this->cartService->addToCart($userId, $type, $id);

        if ($result['success']) {
            header('Location: ' . BASEURL . '/cart');
        } else {
            echo $result['message'];
        }
        exit;
    }

    /**
     * Removes an item from cart
     * 
     * Deletes a cart item by ID.
     * 
     * @param int $id Cart item ID
     * @return void
     */
    public function delete(int $id): void
    {
        $cartModel = $this->model('CartModel');
        if ($cartModel->deleteItem($id) > 0) {
            header('Location: ' . BASEURL . '/cart');
        } else {
            echo "Gagal menghapus item dari keranjang.";
        }
        exit;
    }
}
