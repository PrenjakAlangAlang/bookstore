<?php
require_once '../app/functions/auth_functions.php';
require_once '../app/functions/category_functions.php';
require_once '../app/functions/book_functions.php';

checkAdminAuth();

$action = $_GET['action'] ?? 'list';
$id = $_GET['id'] ?? '';
$errors = [];
$success = '';

// Handle form actions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = sanitize($_POST['name']);
    $description = sanitize($_POST['description']);
    
    if (empty($name)) {
        $errors[] = "Nama kategori harus diisi";
    }
    
    if (empty($errors)) {
        if ($_POST['action'] == 'add') {
            if (addCategory($name, $description)) {
                $success = "Kategori berhasil ditambahkan";
                $action = 'list';
            } else {
                $errors[] = "Gagal menambahkan kategori";
            }
        } elseif ($_POST['action'] == 'edit') {
            $id = $_POST['id'];
            if (updateCategory($id, $name, $description)) {
                $success = "Kategori berhasil diperbarui";
                $action = 'list';
            } else {
                $errors[] = "Gagal memperbarui kategori";
            }
        }
    }
}

// Handle delete action
if ($action == 'delete' && $id) {
    $book_count = getCategoryBookCount($id);
    if ($book_count > 0) {
        $errors[] = "Tidak dapat menghapus kategori yang masih memiliki buku";
    } else {
        if (deleteCategory($id)) {
            $success = "Kategori berhasil dihapus";
        } else {
            $errors[] = "Gagal menghapus kategori";
        }
    }
    $action = 'list';
}

$categories = getAllCategories();
$current_category = $id ? getCategoryById($id) : null;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Kategori - BookStore Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <header class="admin-header">
        <div class="container">
            <div class="header-content">
                <div class="logo">
                    <a href="index.php">BookStore Admin</a>
                </div>
                <nav>
                    <ul>
                        <li><a href="index.php">Dashboard</a></li>
                        <li><a href="categories.php" class="active">Kategori</a></li>
                        <li><a href="books.php">Buku</a></li>
                        <li><a href="users.php">User</a></li>
                        <li><a href="orders.php">Pesanan</a></li>
                        <li><a href="messages.php">Pesan</a></li>
                        
                        <li><a href="../app/auth/logout.php">Logout</a></li>
                    </ul>
                </nav>
            </div>
        </div>
    </header>

    <main class="container">
        <h1>Kelola Kategori Buku</h1>
        
        <?php if (!empty($errors)): ?>
            <div class="error">
                <?php foreach ($errors as $error): ?>
                    <p><?php echo $error; ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="success">
                <p><?php echo $success; ?></p>
            </div>
        <?php endif; ?>
        
        <?php if ($action == 'add' || $action == 'edit'): ?>
            <div class="admin-form">
                <h2><?php echo $action == 'add' ? 'Tambah' : 'Edit'; ?> Kategori</h2>
                
                <form method="POST">
                    <input type="hidden" name="action" value="<?php echo $action; ?>">
                    <?php if ($action == 'edit'): ?>
                        <input type="hidden" name="id" value="<?php echo $current_category['id']; ?>">
                    <?php endif; ?>
                    
                    <div class="form-group">
                        <label for="name">Nama Kategori</label>
                        <input type="text" id="name" name="name" required 
                               value="<?php echo $current_category['name'] ?? ''; ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="description">Deskripsi</label>
                        <textarea id="description" name="description" rows="4"><?php echo $current_category['description'] ?? ''; ?></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <a href="categories.php" class="btn btn-secondary">Batal</a>
                </form>
            </div>
        <?php else: ?>
            <div class="admin-actions">
                <a href="categories.php?action=add" class="btn btn-primary">Tambah Kategori</a>
            </div>
            
            <table class="table">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Deskripsi</th>
                        <th>Jumlah Buku</th>
                        <th>Tanggal Dibuat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($categories as $category): ?>
                        <tr>
                            <td><?php echo $category['name']; ?></td>
                            <td><?php echo $category['description'] ?: '-'; ?></td>
                            <td><?php echo getCategoryBookCount($category['id']); ?></td>
                            <td><?php echo date('d M Y', strtotime($category['created_at'])); ?></td>
                            <td>
                                <a href="categories.php?action=edit&id=<?php echo $category['id']; ?>" class="btn btn-primary btn-small">Edit</a>
                                <a href="categories.php?action=delete&id=<?php echo $category['id']; ?>" 
                                   class="btn btn-danger btn-small" 
                                   onclick="return confirm('Yakin ingin menghapus kategori ini?')">Hapus</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </main>

    <footer>
        <div class="container">
            <p>&copy; 2024 BookStore. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>