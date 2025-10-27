<?php
require_once '../app/functions/auth_functions.php';
require_once '../app/functions/cart_functions.php';
require_once '../app/functions/admin_functions.php';

checkAuth();

$user_id = $_SESSION['user_id'];
$cart_items = getCartItems($user_id);
$cart_total = getCartTotal($user_id);

$errors = [];
$success = '';

if (empty($cart_items)) {
    $_SESSION['error'] = "Keranjang belanja Anda kosong";
    redirect('cart.php');
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $shipping_address = sanitize($_POST['shipping_address']);
    
    if (empty($shipping_address)) {
        $errors[] = "Alamat pengiriman harus diisi";
    }
    
    // Check stock availability
    foreach ($cart_items as $item) {
        if ($item['quantity'] > $item['stock']) {
            $errors[] = "Stok buku '{$item['title']}' tidak mencukupi. Stok tersedia: {$item['stock']}";
        }
    }
    
    if (empty($errors)) {
        try {
            // Prepare order items
            $order_items = [];
            foreach ($cart_items as $item) {
                $order_items[] = [
                    'book_id' => $item['book_id'],
                    'quantity' => $item['quantity'],
                    'price' => $item['price']
                ];
            }
            
            // Create order
            $order_id = createOrder($user_id, $cart_total, $shipping_address, $order_items);
            
            if ($order_id) {
                $_SESSION['success'] = "Pesanan berhasil dibuat! Nomor pesanan: #$order_id";
                redirect('orders.php');
            } else {
                $errors[] = "Gagal membuat pesanan";
            }
        } catch (Exception $e) {
            $errors[] = "Terjadi kesalahan: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - BookStore</title>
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
        <h1>Checkout</h1>
        
        <?php if (!empty($errors)): ?>
            <div class="error">
                <?php foreach ($errors as $error): ?>
                    <p><?php echo $error; ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        
        <div class="checkout-content">
            <div class="checkout-form">
                <h2>Informasi Pengiriman</h2>
                <form method="POST">
                    <div class="form-group">
                        <label for="name">Nama Penerima</label>
                        <input type="text" id="name" name="name" value="<?php echo $_SESSION['user_name']; ?>" readonly>
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" value="<?php echo $_SESSION['user_email']; ?>" readonly>
                    </div>
                    
                    <div class="form-group">
                        <label for="shipping_address">Alamat Pengiriman</label>
                        <textarea id="shipping_address" name="shipping_address" rows="4" required placeholder="Masukkan alamat lengkap pengiriman..."><?php echo isset($shipping_address) ? $shipping_address : ''; ?></textarea>
                    </div>
                    
                    <div class="payment-method">
                        <h3>Metode Pembayaran</h3>
                        <p><strong>Payment at Delivery (Bayar di Tempat)</strong></p>
                        <p>Pembayaran akan dilakukan ketika buku sudah diterima. Driver akan membawa mesin EDC untuk pembayaran kartu.</p>
                    </div>
                    
                    <button type="submit" class="btn btn-primary btn-large">Buat Pesanan</button>
                </form>
            </div>
            
            <div class="order-summary">
                <h2>Ringkasan Pesanan</h2>
                <div class="order-items">
                    <?php foreach ($cart_items as $item): ?>
                        <div class="order-item">
                            <div class="item-info">
                                <h4><?php echo $item['title']; ?></h4>
                                <p>Oleh: <?php echo $item['author']; ?></p>
                                <p><?php echo $item['quantity']; ?> x Rp <?php echo number_format($item['price'], 0, ',', '.'); ?></p>
                            </div>
                            <div class="item-total">
                                Rp <?php echo number_format($item['price'] * $item['quantity'], 0, ',', '.'); ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                
                <div class="order-totals">
                    <div class="total-row">
                        <span>Subtotal:</span>
                        <span>Rp <?php echo number_format($cart_total, 0, ',', '.'); ?></span>
                    </div>
                    <div class="total-row">
                        <span>Ongkos Kirim:</span>
                        <span>Gratis</span>
                    </div>
                    <div class="total-row grand-total">
                        <span>Total:</span>
                        <span>Rp <?php echo number_format($cart_total, 0, ',', '.'); ?></span>
                    </div>
                </div>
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