<?php
require_once __DIR__ . '/../db/database.php';

function getAllBooks($limit = null) {
    $db = new Database();
    $sql = 'SELECT books.*, categories.name as category_name 
            FROM books 
            LEFT JOIN categories ON books.category_id = categories.id 
            ORDER BY books.created_at DESC';
    
    if ($limit) {
        $sql .= " LIMIT $limit";
    }
    
    $db->query($sql);
    return $db->resultSet();
}

function getBookById($id) {
    $db = new Database();
    $db->query('SELECT books.*, categories.name as category_name 
                FROM books 
                LEFT JOIN categories ON books.category_id = categories.id 
                WHERE books.id = :id');
    $db->bind(':id', $id);
    return $db->single();
}

function searchBooks($keyword) {
    $db = new Database();
    $db->query('SELECT books.*, categories.name as category_name 
                FROM books 
                LEFT JOIN categories ON books.category_id = categories.id 
                WHERE books.title LIKE :keyword OR books.author LIKE :keyword 
                OR categories.name LIKE :keyword
                ORDER BY books.title');
    $db->bind(':keyword', '%' . $keyword . '%');
    return $db->resultSet();
}

function getBooksByCategory($category_id) {
    $db = new Database();
    $db->query('SELECT books.*, categories.name as category_name 
                FROM books 
                LEFT JOIN categories ON books.category_id = categories.id 
                WHERE books.category_id = :category_id
                ORDER BY books.title');
    $db->bind(':category_id', $category_id);
    return $db->resultSet();
}

function addBook($data) {
    $db = new Database();
    $db->query('INSERT INTO books (title, author, description, price, category_id, stock, image) 
                VALUES (:title, :author, :description, :price, :category_id, :stock, :image)');
    
    foreach ($data as $key => $value) {
        $db->bind(":$key", $value);
    }
    
    return $db->execute();
}

function updateBook($id, $data) {
    $db = new Database();
    $sql = 'UPDATE books SET ';
    $updates = [];
    
    foreach ($data as $key => $value) {
        $updates[] = "$key = :$key";
    }
    
    $sql .= implode(', ', $updates) . ' WHERE id = :id';
    $db->query($sql);
    
    foreach ($data as $key => $value) {
        $db->bind(":$key", $value);
    }
    $db->bind(':id', $id);
    
    return $db->execute();
}

function deleteBook($id) {
    $db = new Database();
    $db->query('DELETE FROM books WHERE id = :id');
    $db->bind(':id', $id);
    return $db->execute();
}
?>