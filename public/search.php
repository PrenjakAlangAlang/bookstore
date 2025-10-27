<?php
require_once '../app/functions/auth_functions.php';
require_once '../app/functions/book_functions.php';
require_once '../app/functions/category_functions.php';

$books = [];
$search_query = '';
$category_id = '';

if (isset($_GET['q']) && !empty($_GET['q'])) {
    $search_query = sanitize($_GET['q']);
    $books = searchBooks($search_query);
} elseif (isset($_GET['category']) && !empty($_GET['category'])) {
    $category_id = sanitize($_GET['category']);
    $books = getBooksByCategory($category_id);
    $category = getCategoryById($category_id);
}

$categories = getAllCategories();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pencarian Buku - BookStore</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <header>
        <div class="container">
            <div class="header-content">
                <div class="logo">
                    <a href="index.php">BookStore</a>
                </div>
                <nav>
                    <ul>
                        <li><a href="index.php">Beranda</a></li>
                        <li><a href="about.php">Tentang Kami</a></li>
                        <li><a href="contact.php">Kontak</a></li>
                        <?php if (isLoggedIn()): ?>
                            <li><a href="cart.php">Keranjang (<?php echo getCartItemCount($_SESSION['user_id']); ?>)</a></li>
                            <li><a href="orders.php">Pesanan Saya</a></li>
                            <li><a href="../app/auth/logout.php">Logout (<?php echo $_SESSION['user_name']; ?>)</a></li>
                        <?php else: ?>
                            <li><a href="../app/auth/login.php">Login</a></li>
                            <li><a href="../app/auth/register.php">Daftar</a></li>
                        <?php endif; ?>
                    </ul>
                </nav>
            </div>
        </div>
    </header>

    <main class="container">
        <h1>
            <?php if ($search_query): ?>
                Hasil Pencarian: "<?php echo $search_query; ?>"
            <?php elseif ($category_id): ?>
                Kategori: <?php echo $category['name']; ?>
            <?php else: ?>
                Semua Buku
            <?php endif; ?>
        </h1>
        
        <div class="search-content">
            <aside class="search-sidebar">
                <h3>Kategori Buku</h3>
                <ul class="category-list">
                    <li><a href="search.php">Semua Kategori</a></li>
                    <?php foreach ($categories as $cat): ?>
                        <li>
                            <a href="search.php?category=<?php echo $cat['id']; ?>" 
                               class="<?php echo ($category_id == $cat['id']) ? 'active' : ''; ?>">
                                <?php echo $cat['name']; ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </aside>
            
            <section class="search-results">
                <form action="search.php" method="GET" class="search-form">
                    <input type="text" name="q" placeholder="Cari buku..." value="<?php echo $search_query; ?>">
                    <button type="submit">Cari</button>
                </form>
                
                <?php if (empty($books)): ?>
                    <p class="no-results">
                        <?php if ($search_query): ?>
                            Tidak ditemukan buku dengan kata kunci "<?php echo $search_query; ?>"
                        <?php elseif ($category_id): ?>
                            Tidak ada buku dalam kategori ini
                        <?php else: ?>
                            Belum ada buku yang tersedia
                        <?php endif; ?>
                    </p>
                <?php else: ?>
                    <p class="results-count">Ditemukan <?php echo count($books); ?> buku</p>
                    
                    <div class="books-grid">
                        <?php foreach ($books as $book): ?>
                            <div class="book-card">
                                <div class="book-image">
                                    <?php if ($book['image']): ?>
                                        <img src="../app/uploads/<?php echo $book['image']; ?>" alt="<?php echo $book['title']; ?>">
                                    <?php else: ?>
                                        <img src="../assets/images/default-book.jpg" alt="Default Book">
                                    <?php endif; ?>
                                </div>
                                
                                <div class="book-info">
                                    <h3 class="book-title"><?php echo $book['title']; ?></h3>
                                    <p class="book-author">Oleh: <?php echo $book['author']; ?></p>
                                    <p class="book-category">Kategori: <?php echo $book['category_name'] ?? 'Tidak ada kategori'; ?></p>
                                    <p class="book-stock">Stok: <?php echo $book['stock']; ?></p>
                                    <p class="book-price">Rp <?php echo number_format($book['price'], 0, ',', '.'); ?></p>
                                    
                                    <?php if (isLoggedIn()): ?>
                                        <form action="cart.php" method="POST" class="add-to-cart-form">
                                            <input type="hidden" name="book_id" value="<?php echo $book['id']; ?>">
                                            <input type="hidden" name="action" value="add">
                                            <button type="submit" class="btn btn-primary btn-small" <?php echo $book['stock'] == 0 ? 'disabled' : ''; ?>>
                                                <?php echo $book['stock'] == 0 ? 'Stok Habis' : 'Tambah ke Keranjang'; ?>
                                            </button>
                                        </form>
                                    <?php else: ?>
                                        <a href="../app/auth/login.php" class="btn btn-primary btn-small">Login untuk Beli</a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </section>
        </div>
    </main>

    <footer>
        <div class="container">
            <p>&copy; 2024 BookStore. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>