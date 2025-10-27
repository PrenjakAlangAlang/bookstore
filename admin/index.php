<?php
require_once '../app/functions/auth_functions.php';
require_once '../app/functions/admin_functions.php';
require_once '../app/functions/book_functions.php';
require_once '../app/functions/category_functions.php';

checkAdminAuth();

// Get statistics
$db = new Database();
$stats = [];

// Total books
$db->query('SELECT COUNT(*) as total FROM books');
$stats['total_books'] = $db->single()['total'];

// Total users
$db->query('SELECT COUNT(*) as total FROM users WHERE role = "user"');
$stats['total_users'] = $db->single()['total'];

// Total orders
$db->query('SELECT COUNT(*) as total FROM orders');
$stats['total_orders'] = $db->single()['total'];

// Total categories
$db->query('SELECT COUNT(*) as total FROM categories');
$stats['total_categories'] = $db->single()['total'];

// Recent orders
$recent_orders = getAllOrders();
$recent_orders = array_slice($recent_orders, 0, 5);

// Low stock books
$db->query('SELECT * FROM books WHERE stock < 10 ORDER BY stock ASC LIMIT 5');
$low_stock_books = $db->resultSet();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - BookStore</title>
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
                        <li><a href="index.php" class="active">Dashboard</a></li>
                        <li><a href="categories.php">Kategori</a></li>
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
        <h1>Dashboard Admin</h1>
        
        <div class="stats-grid">
            <div class="stat-card">
                <h3>Total Buku</h3>
                <p class="stat-number"><?php echo $stats['total_books']; ?></p>
            </div>
            <div class="stat-card">
                <h3>Total User</h3>
                <p class="stat-number"><?php echo $stats['total_users']; ?></p>
            </div>
            <div class="stat-card">
                <h3>Total Pesanan</h3>
                <p class="stat-number"><?php echo $stats['total_orders']; ?></p>
            </div>
            <div class="stat-card">
                <h3>Total Kategori</h3>
                <p class="stat-number"><?php echo $stats['total_categories']; ?></p>
            </div>
        </div>
        
        <div class="admin-content">
            <div class="recent-orders">
                <h2>Pesanan Terbaru</h2>
                <?php if (empty($recent_orders)): ?>
                    <p>Belum ada pesanan.</p>
                <?php else: ?>
                    <table class="table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>User</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Tanggal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recent_orders as $order): ?>
                                <tr>
                                    <td>#<?php echo $order['id']; ?></td>
                                    <td><?php echo $order['user_name']; ?></td>
                                    <td>Rp <?php echo number_format($order['total_amount'], 0, ',', '.'); ?></td>
                                    <td>
                                        <span class="status-badge status-<?php echo $order['status']; ?>">
                                            <?php 
                                            $status_labels = [
                                                'pending' => 'Menunggu',
                                                'processing' => 'Diproses',
                                                'shipped' => 'Dikirim',
                                                'delivered' => 'Selesai'
                                            ];
                                            echo $status_labels[$order['status']]; 
                                            ?>
                                        </span>
                                    </td>
                                    <td><?php echo date('d M Y', strtotime($order['created_at'])); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    <a href="orders.php" class="btn btn-secondary">Lihat Semua Pesanan</a>
                <?php endif; ?>
            </div>
            
            <div class="low-stock">
                <h2>Buku Stok Rendah</h2>
                <?php if (empty($low_stock_books)): ?>
                    <p>Tidak ada buku dengan stok rendah.</p>
                <?php else: ?>
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Judul</th>
                                <th>Stok</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($low_stock_books as $book): ?>
                                <tr>
                                    <td><?php echo $book['title']; ?></td>
                                    <td class="<?php echo $book['stock'] == 0 ? 'out-of-stock' : 'low-stock'; ?>">
                                        <?php echo $book['stock']; ?>
                                    </td>
                                    <td>
                                        <a href="books.php?action=edit&id=<?php echo $book['id']; ?>" class="btn btn-primary btn-small">Edit</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        </div>
    </main>

    <footer>
        <div class="container">
            <p>&copy; 2024 BookStore. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>