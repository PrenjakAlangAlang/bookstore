<?php
require_once '../app/functions/auth_functions.php';
require_once '../app/functions/admin_functions.php';

checkAuth();

$user_id = $_SESSION['user_id'];
$orders = getOrdersByUser($user_id);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan Saya - BookStore</title>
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
        <h1>Pesanan Saya</h1>
        
        <?php if (empty($orders)): ?>
            <div class="empty-orders">
                <p>Anda belum memiliki pesanan.</p>
                <a href="index.php" class="btn btn-primary">Mulai Belanja</a>
            </div>
        <?php else: ?>
            <div class="orders-list">
                <?php foreach ($orders as $order): ?>
                    <div class="order-card">
                        <div class="order-header">
                            <div class="order-info">
                                <h3>Pesanan #<?php echo $order['id']; ?></h3>
                                <p>Tanggal: <?php echo date('d M Y H:i', strtotime($order['created_at'])); ?></p>
                                <p>Total: Rp <?php echo number_format($order['total_amount'], 0, ',', '.'); ?></p>
                            </div>
                            <div class="order-status">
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
                            </div>
                        </div>
                        
                        <div class="order-details">
                            <h4>Alamat Pengiriman:</h4>
                            <p><?php echo nl2br($order['shipping_address']); ?></p>
                        </div>
                        
                        <div class="order-items">
                            <h4>Item Pesanan:</h4>
                            <?php
                            $order_items = getOrderDetails($order['id']);
                            foreach ($order_items as $item):
                            ?>
                                <div class="order-item">
                                    <div class="item-name"><?php echo $item['title']; ?></div>
                                    <div class="item-quantity"><?php echo $item['quantity']; ?> x Rp <?php echo number_format($item['price'], 0, ',', '.'); ?></div>
                                    <div class="item-total">Rp <?php echo number_format($item['quantity'] * $item['price'], 0, ',', '.'); ?></div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </main>

    <footer>
        <div class="container">
            <p>&copy; 2024 BookStore. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>