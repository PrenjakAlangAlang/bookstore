<?php
require_once __DIR__ . '/../db/database.php';

function getAllCategories() {
    $db = new Database();
    $db->query('SELECT * FROM categories ORDER BY name');
    return $db->resultSet();
}

function getCategoryById($id) {
    $db = new Database();
    $db->query('SELECT * FROM categories WHERE id = :id');
    $db->bind(':id', $id);
    return $db->single();
}

function addCategory($name, $description = '') {
    $db = new Database();
    $db->query('INSERT INTO categories (name, description) VALUES (:name, :description)');
    $db->bind(':name', $name);
    $db->bind(':description', $description);
    return $db->execute();
}

function updateCategory($id, $name, $description = '') {
    $db = new Database();
    $db->query('UPDATE categories SET name = :name, description = :description WHERE id = :id');
    $db->bind(':name', $name);
    $db->bind(':description', $description);
    $db->bind(':id', $id);
    return $db->execute();
}

function deleteCategory($id) {
    $db = new Database();
    $db->query('DELETE FROM categories WHERE id = :id');
    $db->bind(':id', $id);
    return $db->execute();
}

function getCategoryBookCount($category_id) {
    $db = new Database();
    $db->query('SELECT COUNT(*) as count FROM books WHERE category_id = :category_id');
    $db->bind(':category_id', $category_id);
    $result = $db->single();
    return $result['count'];
}
?>