<?php
require_once __DIR__ . '/../db/database.php';

function addToCart($user_id, $book_id, $quantity = 1) {
    $db = new Database();
    
    // Check if item already in cart
    $db->query('SELECT * FROM cart WHERE user_id = :user_id AND book_id = :book_id');
    $db->bind(':user_id', $user_id);
    $db->bind(':book_id', $book_id);
    $existing = $db->single();
    
    if ($existing) {
        // Update quantity
        $db->query('UPDATE cart SET quantity = quantity + :quantity 
                    WHERE user_id = :user_id AND book_id = :book_id');
        $db->bind(':quantity', $quantity);
        $db->bind(':user_id', $user_id);
        $db->bind(':book_id', $book_id);
    } else {
        // Add new item
        $db->query('INSERT INTO cart (user_id, book_id, quantity) 
                    VALUES (:user_id, :book_id, :quantity)');
        $db->bind(':user_id', $user_id);
        $db->bind(':book_id', $book_id);
        $db->bind(':quantity', $quantity);
    }
    
    return $db->execute();
}

function getCartItems($user_id) {
    $db = new Database();
    $db->query('SELECT cart.*, books.title, books.author, books.price, books.image, books.stock 
                FROM cart 
                JOIN books ON cart.book_id = books.id 
                WHERE cart.user_id = :user_id');
    $db->bind(':user_id', $user_id);
    return $db->resultSet();
}

function getCartTotal($user_id) {
    $items = getCartItems($user_id);
    $total = 0;
    foreach ($items as $item) {
        $total += $item['price'] * $item['quantity'];
    }
    return $total;
}

function updateCartItem($cart_id, $user_id, $quantity) {
    $db = new Database();
    if ($quantity <= 0) {
        return removeFromCart($cart_id, $user_id);
    }
    
    $db->query('UPDATE cart SET quantity = :quantity WHERE id = :id AND user_id = :user_id');
    $db->bind(':quantity', $quantity);
    $db->bind(':id', $cart_id);
    $db->bind(':user_id', $user_id);
    return $db->execute();
}

function removeFromCart($cart_id, $user_id) {
    $db = new Database();
    $db->query('DELETE FROM cart WHERE id = :id AND user_id = :user_id');
    $db->bind(':id', $cart_id);
    $db->bind(':user_id', $user_id);
    return $db->execute();
}

function clearCart($user_id) {
    $db = new Database();
    $db->query('DELETE FROM cart WHERE user_id = :user_id');
    $db->bind(':user_id', $user_id);
    return $db->execute();
}

function getCartItemCount($user_id) {
    $db = new Database();
    $db->query('SELECT SUM(quantity) as total FROM cart WHERE user_id = :user_id');
    $db->bind(':user_id', $user_id);
    $result = $db->single();
    return $result['total'] ?? 0;
}
?>