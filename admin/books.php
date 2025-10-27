<?php
require_once '../app/functions/auth_functions.php';
require_once '../app/functions/book_functions.php';
require_once '../app/functions/category_functions.php';

checkAdminAuth();

$action = $_GET['action'] ?? 'list';
$id = $_GET['id'] ?? '';
$errors = [];
$success = '';

$categories = getAllCategories();

// Handle form actions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = sanitize($_POST['title']);
    $author = sanitize($_POST['author']);
    $description = sanitize($_POST['description']);
    $price = $_POST['price'];
    $category_id = $_POST['category_id'];
    $stock = $_POST['stock'];
    
    // Validation
    if (empty($title)) $errors[] = "Judul harus diisi";
    if (empty($author)) $errors[] = "Penulis harus diisi";
    if (empty($price) || $price < 0) $errors[] = "Harga harus diisi dan tidak boleh negatif";
    if (empty($stock) || $stock < 0) $errors[] = "Stok harus diisi dan tidak boleh negatif";
    
    // Handle file upload
    $image = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $allowed_types = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
        $file_type = $_FILES['image']['type'];
        
        if (in_array($file_type, $allowed_types)) {
            $file_extension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $image = uniqid() . '.' . $file_extension;

            // Determine upload directory. Prefer UPLOAD_PATH if defined.
            if (defined('UPLOAD_PATH') && UPLOAD_PATH) {
                // normalize trailing separator
                $upload_dir = rtrim(UPLOAD_PATH, '/\\') . DIRECTORY_SEPARATOR;
            } else {
                $upload_dir = __DIR__ . DIRECTORY_SEPARATOR . '..' . DIRECTORY_SEPARATOR . 'app' . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR;
            }

            // Ensure the upload directory exists
            if (!is_dir($upload_dir)) {
                if (!mkdir($upload_dir, 0755, true)) {
                    $errors[] = "Folder upload tidak dapat dibuat: $upload_dir";
                }
            }

            // Check directory is writable
            if (empty($errors) && !is_writable($upload_dir)) {
                $errors[] = "Folder upload tidak dapat ditulisi: $upload_dir";
            }

            // Build full path and move uploaded file
            if (empty($errors)) {
                $upload_path = $upload_dir . $image;
                if (!move_uploaded_file($_FILES['image']['tmp_name'], $upload_path)) {
                    $errors[] = "Gagal mengupload gambar ke tujuan: $upload_path. Pastikan folder ada dan dapat ditulisi oleh server.";
                }
            }
        } else {
            $errors[] = "Format file tidak didukung. Gunakan JPG, PNG, atau GIF";
        }
    }
    
    if (empty($errors)) {
        $data = [
            'title' => $title,
            'author' => $author,
            'description' => $description,
            'price' => $price,
            'category_id' => $category_id ?: null,
            'stock' => $stock
        ];
        
        if ($image) {
            $data['image'] = $image;
        }
        
        if ($_POST['action'] == 'add') {
            if (addBook($data)) {
                $success = "Buku berhasil ditambahkan";
                $action = 'list';
            } else {
                $errors[] = "Gagal menambahkan buku";
            }
        } elseif ($_POST['action'] == 'edit') {
            $id = $_POST['id'];
            if (updateBook($id, $data)) {
                $success = "Buku berhasil diperbarui";
                $action = 'list';
            } else {
                $errors[] = "Gagal memperbarui buku";
            }
        }
    }
}

// Handle delete action
if ($action == 'delete' && $id) {
    if (deleteBook($id)) {
        $success = "Buku berhasil dihapus";
    } else {
        $errors[] = "Gagal menghapus buku";
    }
    $action = 'list';
}

$books = getAllBooks();
$current_book = $id ? getBookById($id) : null;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Buku - BookStore Admin</title>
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
                        <li><a href="categories.php">Kategori</a></li>
                        <li><a href="books.php" class="active">Buku</a></li>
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
        <h1>Kelola Buku</h1>
        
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
                <h2><?php echo $action == 'add' ? 'Tambah' : 'Edit'; ?> Buku</h2>
                
                <form method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="action" value="<?php echo $action; ?>">
                    <?php if ($action == 'edit'): ?>
                        <input type="hidden" name="id" value="<?php echo $current_book['id']; ?>">
                    <?php endif; ?>
                    
                    <div class="form-group">
                        <label for="title">Judul Buku</label>
                        <input type="text" id="title" name="title" required 
                               value="<?php echo $current_book['title'] ?? ''; ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="author">Penulis</label>
                        <input type="text" id="author" name="author" required 
                               value="<?php echo $current_book['author'] ?? ''; ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="description">Deskripsi</label>
                        <textarea id="description" name="description" rows="4"><?php echo $current_book['description'] ?? ''; ?></textarea>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="price">Harga (Rp)</label>
                            <input type="number" id="price" name="price" required min="0" step="0.01"
                                   value="<?php echo $current_book['price'] ?? ''; ?>">
                        </div>
                        
                        <div class="form-group">
                            <label for="stock">Stok</label>
                            <input type="number" id="stock" name="stock" required min="0"
                                   value="<?php echo $current_book['stock'] ?? ''; ?>">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="category_id">Kategori</label>
                        <select id="category_id" name="category_id">
                            <option value="">Pilih Kategori</option>
                            <?php foreach ($categories as $category): ?>
                                <option value="<?php echo $category['id']; ?>" 
                                    <?php echo ($current_book['category_id'] ?? '') == $category['id'] ? 'selected' : ''; ?>>
                                    <?php echo $category['name']; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="image">Gambar Buku</label>
                        <input type="file" id="image" name="image" accept="image/*">
                        <?php if ($action == 'edit' && $current_book['image']): ?>
                            <p>Gambar saat ini: 
                                <a href="../app/uploads/<?php echo $current_book['image']; ?>" target="_blank">
                                    <?php echo $current_book['image']; ?>
                                </a>
                            </p>
                        <?php endif; ?>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <a href="books.php" class="btn btn-secondary">Batal</a>
                </form>
            </div>
        <?php else: ?>
            <div class="admin-actions">
                <a href="books.php?action=add" class="btn btn-primary">Tambah Buku</a>
            </div>
            
            <table class="table">
                <thead>
                    <tr>
                        <th>Gambar</th>
                        <th>Judul</th>
                        <th>Penulis</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($books as $book): ?>
                        <tr>
                            <td>
                                <?php if ($book['image']): ?>
                                    <img src="../app/uploads/<?php echo $book['image']; ?>" alt="<?php echo $book['title']; ?>" style="width: 50px; height: 60px; object-fit: cover;">
                                <?php else: ?>
                                    <img src="../assets/images/default-book.jpg" alt="Default" style="width: 50px; height: 60px; object-fit: cover;">
                                <?php endif; ?>
                            </td>
                            <td><?php echo $book['title']; ?></td>
                            <td><?php echo $book['author']; ?></td>
                            <td><?php echo $book['category_name'] ?? '-'; ?></td>
                            <td>Rp <?php echo number_format($book['price'], 0, ',', '.'); ?></td>
                            <td class="<?php echo $book['stock'] == 0 ? 'out-of-stock' : ($book['stock'] < 10 ? 'low-stock' : ''); ?>">
                                <?php echo $book['stock']; ?>
                            </td>
                            <td>
                                <a href="books.php?action=edit&id=<?php echo $book['id']; ?>" class="btn btn-primary btn-small">Edit</a>
                                <a href="books.php?action=delete&id=<?php echo $book['id']; ?>" 
                                   class="btn btn-danger btn-small" 
                                   onclick="return confirm('Yakin ingin menghapus buku ini?')">Hapus</a>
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