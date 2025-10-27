<?php
require_once __DIR__ . '/../db/database.php';

function getAllUsers() {
    $db = new Database();
    $db->query('SELECT * FROM users WHERE role = "user" ORDER BY created_at DESC');
    return $db->resultSet();
}

function getUserById($id) {
    $db = new Database();
    $db->query('SELECT * FROM users WHERE id = :id');
    $db->bind(':id', $id);
    return $db->single();
}

function getUserByEmail($email) {
    $db = new Database();
    $db->query('SELECT * FROM users WHERE email = :email');
    $db->bind(':email', $email);
    return $db->single();
}

function addUser($data) {
    $db = new Database();

    // Check duplicate email
    $existing = getUserByEmail($data['email']);
    if ($existing) {
        return false;
    }

    $hashed = password_hash($data['password'], PASSWORD_DEFAULT);
    $db->query('INSERT INTO users (name, email, password, role, created_at) VALUES (:name, :email, :password, :role, NOW())');
    $db->bind(':name', $data['name']);
    $db->bind(':email', $data['email']);
    $db->bind(':password', $hashed);
    $db->bind(':role', $data['role']);
    return $db->execute();
}

function updateUser($id, $data) {
    $db = new Database();
    $db->query('UPDATE users SET name = :name, email = :email, role = :role WHERE id = :id');
    $db->bind(':name', $data['name']);
    $db->bind(':email', $data['email']);
    $db->bind(':role', $data['role']);
    $db->bind(':id', $id);
    return $db->execute();
}

function getAllOrders() {
    $db = new Database();
    $db->query('SELECT orders.*, users.name as user_name 
                FROM orders 
                JOIN users ON orders.user_id = users.id 
                ORDER BY orders.created_at DESC');
    return $db->resultSet();
}

function getOrdersByUser($user_id) {
    $db = new Database();
    $db->query('SELECT * FROM orders WHERE user_id = :user_id ORDER BY created_at DESC');
    $db->bind(':user_id', $user_id);
    return $db->resultSet();
}

function getOrderById($order_id) {
    $db = new Database();
    $db->query('SELECT orders.*, users.name as user_name, users.email as user_email 
                FROM orders 
                JOIN users ON orders.user_id = users.id 
                WHERE orders.id = :order_id');
    $db->bind(':order_id', $order_id);
    return $db->single();
}

function getOrderDetails($order_id) {
    $db = new Database();
    $db->query('SELECT order_items.*, books.title, books.author 
                FROM order_items 
                JOIN books ON order_items.book_id = books.id 
                WHERE order_items.order_id = :order_id');
    $db->bind(':order_id', $order_id);
    return $db->resultSet();
}

function updateOrderStatus($order_id, $status) {
    $db = new Database();
    $db->query('UPDATE orders SET status = :status WHERE id = :order_id');
    $db->bind(':status', $status);
    $db->bind(':order_id', $order_id);
    return $db->execute();
}

function getAllMessages() {
    $db = new Database();
    $db->query('SELECT messages.*, users.name as user_name 
                FROM messages 
                JOIN users ON messages.user_id = users.id 
                ORDER BY messages.created_at DESC');
    return $db->resultSet();
}

function sendMessage($user_id, $subject, $message) {
    $db = new Database();
    $db->query('INSERT INTO messages (user_id, subject, message) VALUES (:user_id, :subject, :message)');
    $db->bind(':user_id', $user_id);
    $db->bind(':subject', $subject);
    $db->bind(':message', $message);
    return $db->execute();
}

function getMessageById($id) {
    $db = new Database();
    $db->query('SELECT messages.*, users.name as user_name, users.email as user_email 
                FROM messages 
                JOIN users ON messages.user_id = users.id 
                WHERE messages.id = :id');
    $db->bind(':id', $id);
    return $db->single();
}

function createOrder($user_id, $total_amount, $shipping_address, $items) {
    $db = new Database();
    
    try {
        $db->query('START TRANSACTION');
        
        // Create order
        $db->query('INSERT INTO orders (user_id, total_amount, shipping_address) 
                    VALUES (:user_id, :total_amount, :shipping_address)');
        $db->bind(':user_id', $user_id);
        $db->bind(':total_amount', $total_amount);
        $db->bind(':shipping_address', $shipping_address);
        $db->execute();
        
        $order_id = $db->lastInsertId();
        
        // Add order items (prepare/execute per item to avoid binding conflicts)
        foreach ($items as $item) {
            // Insert order item
            $db->query('INSERT INTO order_items (order_id, book_id, quantity, price) 
                        VALUES (:order_id, :book_id, :quantity, :price)');
            $db->bind(':order_id', $order_id);
            $db->bind(':book_id', $item['book_id']);
            $db->bind(':quantity', $item['quantity']);
            $db->bind(':price', $item['price']);
            $db->execute();

            // Update book stock
            $db->query('UPDATE books SET stock = stock - :quantity WHERE id = :book_id');
            $db->bind(':quantity', $item['quantity']);
            $db->bind(':book_id', $item['book_id']);
            $db->execute();
        }
        
        // Clear cart
        $db->query('DELETE FROM cart WHERE user_id = :user_id');
        $db->bind(':user_id', $user_id);
        $db->execute();
        
        $db->query('COMMIT');
        return $order_id;
        
    } catch (Exception $e) {
        $db->query('ROLLBACK');
        throw $e;
    }
}
?>