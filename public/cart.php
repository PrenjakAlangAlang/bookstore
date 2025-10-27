<?php
require_once '../app/functions/auth_functions.php';
require_once '../app/functions/cart_functions.php';
require_once '../app/functions/book_functions.php';

checkAuth();

$user_id = $_SESSION['user_id'];
$errors = [];
$success = '';

// Handle cart actions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'] ?? '';
    $book_id = $_POST['book_id'] ?? '';
    $cart_id = $_POST['cart_id'] ?? '';
    $quantity = $_POST['quantity'] ?? 1;
    
    switch ($action) {
        case 'add':
            if (addToCart($user_id, $book_id, $quantity)) {
                $success = "Buku berhasil ditambahkan ke keranjang";
            } else {
                $errors[] = "Gagal menambahkan buku ke keranjang";
            }
            break;
            
        case 'update':
            if (updateCartItem($cart_id, $user_id, $quantity)) {
                $success = "Keranjang berhasil diperbarui";
            } else {
                $errors[] = "Gagal memperbarui keranjang";
            }
            break;
            
        case 'remove':
            if (removeFromCart($cart_id, $user_id)) {
                $success = "Buku berhasil dihapus dari keranjang";
            } else {
                $errors[] = "Gagal menghapus buku dari keranjang";
            }
            break;
    }
}

$cart_items = getCartItems($user_id);
$cart_total = getCartTotal($user_id);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang Belanja - BookStore</title>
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
        <h1>Keranjang Belanja</h1>
        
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
        
        <?php if (empty($cart_items)): ?>
            <div class="empty-cart">
                <p>Keranjang belanja Anda kosong.</p>
                <a href="index.php" class="btn btn-primary">Mulai Belanja</a>
            </div>
        <?php else: ?>
            <div class="cart-content">
                <div class="cart-items">
                    <?php foreach ($cart_items as $item): ?>
                        <div class="cart-item">
                            <div class="cart-item-image">
                                <?php if ($item['image']): ?>
                                    <img src="../app/uploads/<?php echo $item['image']; ?>" alt="<?php echo $item['title']; ?>">
                                <?php else: ?>
                                    <img src="../assets/images/default-book.jpg" alt="Default Book">
                                <?php endif; ?>
                            </div>
                            
                            <div class="cart-item-details">
                                <h3 class="cart-item-title"><?php echo $item['title']; ?></h3>
                                <p class="cart-item-author">Oleh: <?php echo $item['author']; ?></p>
                                <p class="cart-item-price">Rp <?php echo number_format($item['price'], 0, ',', '.'); ?></p>
                                <p class="cart-item-stock">Stok tersedia: <?php echo $item['stock']; ?></p>
                            </div>
                            
                            <div class="cart-item-actions">
                                <form method="POST" class="quantity-form">
                                    <input type="hidden" name="cart_id" value="<?php echo $item['id']; ?>">
                                    <input type="hidden" name="action" value="update">
                                    <label for="quantity-<?php echo $item['id']; ?>">Jumlah:</label>
                                    <input type="number" id="quantity-<?php echo $item['id']; ?>" name="quantity" 
                                           value="<?php echo $item['quantity']; ?>" min="1" max="<?php echo $item['stock']; ?>">
                                    <button type="submit" class="btn btn-secondary btn-small">Update</button>
                                </form>
                                
                                <form method="POST" class="remove-form">
                                    <input type="hidden" name="cart_id" value="<?php echo $item['id']; ?>">
                                    <input type="hidden" name="action" value="remove">
                                    <button type="submit" class="btn btn-danger btn-small">Hapus</button>
                                </form>
                            </div>
                            
                            <div class="cart-item-total">
                                <p>Subtotal: Rp <?php echo number_format($item['price'] * $item['quantity'], 0, ',', '.'); ?></p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                
                <div class="cart-summary">
                    <h2>Ringkasan Belanja</h2>
                    <div class="summary-details">
                        <p class="cart-total">Total: Rp <?php echo number_format($cart_total, 0, ',', '.'); ?></p>
                        <p class="shipping-info">Gratis ongkos kirim untuk pembelian di atas Rp 200.000</p>
                        
                        <a href="checkout.php" class="btn btn-primary btn-large">Lanjut ke Checkout</a>
                        <a href="index.php" class="btn btn-secondary">Lanjut Belanja</a>
                    </div>
                </div>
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