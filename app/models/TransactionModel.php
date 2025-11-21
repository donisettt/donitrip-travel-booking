<?php

require_once __DIR__ . '/../core/Database.php';
require_once __DIR__ . '/../core/BaseModel.php';

/**
 * Transaction Model
 * 
 * Handles all database operations related to transactions including
 * creating transactions, managing transaction details, updating payment
 * status, and retrieving transaction statistics.
 * 
 * @package Models
 * @author DoniTrip Development Team
 * @version 1.0.0
 */
class TransactionModel extends BaseModel
{
    /**
     * TransactionModel constructor
     * 
     * Initializes the database connection.
     */
    public function __construct()
    {
        $this->db = new Database();
    }

    /**
     * Creates a new transaction
     * 
     * Inserts a new transaction record with pending payment status.
     * 
     * @param array $data Transaction data containing order_id, user_id,
     *                    customer_name, customer_email, customer_phone,
     *                    total_amount, and payment_method
     * @return string ID of the newly created transaction
     */
    public function createTransaction(array $data): string
    {
        $query = "INSERT INTO transactions 
                  (order_id, user_id, customer_name, customer_email, customer_phone, 
                   total_amount, payment_method, payment_status)
                  VALUES 
                  (:order_id, :user_id, :customer_name, :customer_email, :customer_phone, 
                   :total_amount, :payment_method, 'pending')";
        
        $this->db->query($query);
        $this->db->bind('order_id', $data['order_id']);
        $this->db->bind('user_id', $data['user_id']);
        $this->db->bind('customer_name', $data['customer_name']);
        $this->db->bind('customer_email', $data['customer_email']);
        $this->db->bind('customer_phone', $data['customer_phone']);
        $this->db->bind('total_amount', $data['total_amount']);
        $this->db->bind('payment_method', $data['payment_method']);
        
        $this->db->execute();
        return $this->db->lastInsertId();
    }

    /**
     * Adds a transaction detail item
     * 
     * Inserts a product/item detail for a specific transaction.
     * 
     * @param array $data Detail data containing transaction_id, product_id,
     *                    product_type, product_name, price, quantity, and subtotal
     * @return int Number of affected rows
     */
    public function addTransactionDetail(array $data): int
    {
        $query = "INSERT INTO transaction_details 
                  (transaction_id, product_id, product_type, product_name, price, quantity, subtotal)
                  VALUES 
                  (:transaction_id, :product_id, :product_type, :product_name, :price, :quantity, :subtotal)";
        
        $this->db->query($query);
        $this->db->bind('transaction_id', $data['transaction_id']);
        $this->db->bind('product_id', $data['product_id']);
        $this->db->bind('product_type', $data['product_type']);
        $this->db->bind('product_name', $data['product_name']);
        $this->db->bind('price', $data['price']);
        $this->db->bind('quantity', $data['quantity']);
        $this->db->bind('subtotal', $data['subtotal']);
        
        $this->db->execute();
        return $this->db->rowCount();
    }

    /**
     * Gets all transactions for a specific user
     * 
     * @param int $userId User ID
     * @return array Array of transaction records
     */
    public function getTransactionsByUserId(int $userId): array
    {
        $query = "SELECT * FROM transactions 
                  WHERE user_id = :user_id 
                  ORDER BY transaction_date DESC";
                  
        $this->db->query($query);
        $this->db->bind('user_id', $userId);
        return $this->db->resultSet();
    }

    /**
     * Gets all transactions (for admin)
     * 
     * Includes user information via JOIN with users table.
     * 
     * @return array Array of transaction records with user names
     */
    public function getAllTransactions(): array
    {
        $query = "SELECT transactions.*, users.name AS user_name 
                  FROM transactions 
                  JOIN users ON transactions.user_id = users.id 
                  ORDER BY transaction_date DESC";
                  
        $this->db->query($query);
        return $this->db->resultSet();
    }

    /**
     * Gets a transaction by ID
     * 
     * @param int $id Transaction ID
     * @return array|false Transaction data or false if not found
     */
    public function getTransactionById(int $id)
    {
        $this->db->query("SELECT * FROM transactions WHERE id = :id");
        $this->db->bind('id', $id);
        return $this->db->single();
    }

    /**
     * Gets transaction details by transaction ID
     * 
     * Retrieves all items/products in a transaction.
     * 
     * @param int $transactionId Transaction ID
     * @return array Array of transaction detail records
     */
    public function getTransactionDetails(int $transactionId): array
    {
        $query = "SELECT * FROM transaction_details 
                  WHERE transaction_id = :transaction_id 
                  ORDER BY id ASC";
        
        $this->db->query($query);
        $this->db->bind('transaction_id', $transactionId);
        return $this->db->resultSet();
    }

    /**
     * Updates payment status of a transaction
     * 
     * @param int $id Transaction ID
     * @param string $status New payment status (paid, pending, failed, cancelled)
     * @return int Number of affected rows
     */
    public function updatePaymentStatus(int $id, string $status): int
    {
        $query = "UPDATE transactions 
                  SET payment_status = :status 
                  WHERE id = :id";
        
        $this->db->query($query);
        $this->db->bind('id', $id);
        $this->db->bind('status', $status);
        $this->db->execute();
        
        return $this->db->rowCount();
    }

    /**
     * Gets total number of transactions
     * 
     * @return int Total transaction count
     */
    public function getTotalTransactions(): int
    {
        $this->db->query("SELECT COUNT(*) as total FROM transactions");
        $result = $this->db->single();
        return (int)($result['total'] ?? 0);
    }

    /**
     * Gets total revenue from paid transactions
     * 
     * @return float Total revenue amount
     */
    public function getTotalRevenue(): float
    {
        $this->db->query("SELECT COALESCE(SUM(total_amount), 0) as total 
                         FROM transactions 
                         WHERE payment_status = 'paid'");
        $result = $this->db->single();
        return (float)($result['total'] ?? 0);
    }

    /**
     * Gets count of pending transactions
     * 
     * @return int Number of pending transactions
     */
    public function getPendingTransactions(): int
    {
        $this->db->query("SELECT COUNT(*) as total 
                         FROM transactions 
                         WHERE payment_status = 'pending'");
        $result = $this->db->single();
        return (int)($result['total'] ?? 0);
    }

    /**
     * Gets count of paid transactions
     * 
     * @return int Number of paid transactions
     */
    public function getPaidTransactions(): int
    {
        $this->db->query("SELECT COUNT(*) as total 
                         FROM transactions 
                         WHERE payment_status = 'paid'");
        $result = $this->db->single();
        return (int)($result['total'] ?? 0);
    }

    /**
     * Gets monthly revenue for current month
     * 
     * @return float Monthly revenue amount
     */
    public function getMonthlyRevenue(): float
    {
        $query = "SELECT COALESCE(SUM(total_amount), 0) as total 
                 FROM transactions 
                 WHERE payment_status = 'paid' 
                 AND MONTH(transaction_date) = MONTH(CURRENT_DATE()) 
                 AND YEAR(transaction_date) = YEAR(CURRENT_DATE())";
        
        $this->db->query($query);
        $result = $this->db->single();
        return (float)($result['total'] ?? 0);
    }

    /**
     * Gets revenue data grouped by month
     * 
     * Retrieves revenue statistics for the specified number of months.
     * 
     * @param int $months Number of months to retrieve (default: 6)
     * @return array Array of revenue data with month and revenue amount
     */
    public function getRevenueByMonth(int $months = 6): array
    {
        $months = max(1, (int)$months);
        
        $query = "SELECT 
                    DATE_FORMAT(transaction_date, '%Y-%m') as month,
                    COALESCE(SUM(total_amount), 0) as revenue
                  FROM transactions 
                  WHERE payment_status = 'paid' 
                  AND transaction_date >= DATE_SUB(CURRENT_DATE(), INTERVAL :months MONTH)
                  GROUP BY DATE_FORMAT(transaction_date, '%Y-%m')
                  ORDER BY month ASC";
        
        $this->db->query($query);
        $this->db->bind('months', $months);
        return $this->db->resultSet();
    }

    /**
     * Gets recent transactions
     * 
     * Retrieves the most recent transactions with user information.
     * 
     * @param int $limit Number of records to retrieve (default: 5)
     * @return array Array of recent transaction records
     */
    public function getRecentTransactions(int $limit = 5): array
    {
        $limit = max(1, (int)$limit);
        
        $query = "SELECT transactions.*, users.name AS user_name 
                  FROM transactions 
                  JOIN users ON transactions.user_id = users.id 
                  ORDER BY transaction_date DESC 
                  LIMIT :limit";
        
        $this->db->query($query);
        $this->db->bind('limit', $limit, PDO::PARAM_INT);
        return $this->db->resultSet();
    }
}
