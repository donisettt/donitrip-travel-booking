<?php

require_once __DIR__ . '/../core/Database.php';
require_once __DIR__ . '/../core/BaseModel.php';

/**
 * Cart Model
 * 
 * Handles all database operations related to shopping cart including
 * adding items, retrieving cart contents, removing items, and clearing cart.
 * 
 * @package Models
 * @author DoniTrip Development Team
 * @version 1.0.0
 */
class CartModel extends BaseModel
{
    /**
     * Table name for cart
     * 
     * @var string
     */
    protected $table = 'cart';

    /**
     * CartModel constructor
     * 
     * Initializes the database connection.
     */
    public function __construct()
    {
        $this->db = new Database();
    }

    /**
     * Adds an item to the cart
     * 
     * @param array $data Cart item data containing user_id, product_id,
     *                    product_type, product_name, price, and image_url
     * @return int Number of affected rows
     */
    public function addItem(array $data): int
    {
        $query = "INSERT INTO {$this->table} 
                  (user_id, product_id, product_type, product_name, price, image_url) 
                  VALUES 
                  (:user_id, :product_id, :product_type, :product_name, :price, :image_url)";
        
        $this->db->query($query);
        $this->db->bind('user_id', $data['user_id']);
        $this->db->bind('product_id', $data['product_id']);
        $this->db->bind('product_type', $data['product_type']);
        $this->db->bind('product_name', $data['product_name']);
        $this->db->bind('price', $data['price']);
        $this->db->bind('image_url', $data['image_url']);

        $this->db->execute();
        return $this->db->rowCount();
    }

    /**
     * Gets all cart items for a specific user
     * 
     * @param int $userId User ID
     * @return array Array of cart item records
     */
    public function getCartByUser(int $userId): array
    {
        $query = "SELECT * FROM {$this->table} 
                  WHERE user_id = :user_id 
                  ORDER BY created_at DESC";
        
        $this->db->query($query);
        $this->db->bind('user_id', $userId);
        return $this->db->resultSet();
    }

    /**
     * Deletes a cart item
     * 
     * @param int $id Cart item ID
     * @return int Number of affected rows
     */
    public function deleteItem(int $id): int
    {
        $this->db->query("DELETE FROM {$this->table} WHERE id = :id");
        $this->db->bind('id', $id);
        $this->db->execute();
        return $this->db->rowCount();
    }

    /**
     * Clears all cart items for a specific user
     * 
     * Typically called after successful checkout.
     * 
     * @param int $userId User ID
     * @return int Number of affected rows
     */
    public function clearCartByUser(int $userId): int
    {
        $this->db->query("DELETE FROM {$this->table} WHERE user_id = :user_id");
        $this->db->bind('user_id', $userId);
        $this->db->execute();
        return $this->db->rowCount();
    }

    /**
     * Gets cart item count for a user
     * 
     * @param int $userId User ID
     * @return int Number of items in cart
     */
    public function getCartItemCount(int $userId): int
    {
        $query = "SELECT COUNT(*) as total FROM {$this->table} WHERE user_id = :user_id";
        $this->db->query($query);
        $this->db->bind('user_id', $userId);
        $result = $this->db->single();
        return (int)($result['total'] ?? 0);
    }
}
