<?php
require_once '../app/functions/auth_functions.php';
require_once '../app/functions/admin_functions.php';

$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isLoggedIn()) {
    $subject = sanitize($_POST['subject']);
    $message = sanitize($_POST['message']);
    
    if (empty($subject)) $errors[] = "Subjek harus diisi";
    if (empty($message)) $errors[] = "Pesan harus diisi";
    
    if (empty($errors)) {
        if (sendMessage($_SESSION['user_id'], $subject, $message)) {
            $success = "Pesan berhasil dikirim! Kami akan membalas melalui email Anda.";
        } else {
            $errors[] = "Terjadi kesalahan saat mengirim pesan";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kontak - BookStore</title>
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
        <h1>Hubungi Kami</h1>
        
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
        
        <div class="contact-content">
            <div class="contact-info">
                <h2>Informasi Kontak</h2>
                <div class="contact-details">
                    <div class="contact-item">
                        <h3>Alamat</h3>
                        <p>Jl. Buku No. 123, Jakarta Pusat<br>DKI Jakarta, 10110</p>
                    </div>
                    <div class="contact-item">
                        <h3>Telepon</h3>
                        <p>(021) 1234-5678</p>
                    </div>
                    <div class="contact-item">
                        <h3>Email</h3>
                        <p>info@bookstore.com</p>
                    </div>
                    <div class="contact-item">
                        <h3>Jam Operasional</h3>
                        <p>Senin - Jumat: 09:00 - 17:00<br>Sabtu: 09:00 - 15:00</p>
                    </div>
                </div>
            </div>
            
            <?php if (isLoggedIn()): ?>
                <div class="contact-form">
                    <h2>Kirim Pesan ke Admin</h2>
                    <form method="POST">
                        <div class="form-group">
                            <label for="subject">Subjek</label>
                            <input type="text" id="subject" name="subject" required value="<?php echo isset($subject) ? $subject : ''; ?>">
                        </div>
                        
                        <div class="form-group">
                            <label for="message">Pesan</label>
                            <textarea id="message" name="message" rows="6" required><?php echo isset($message) ? $message : ''; ?></textarea>
                        </div>
                        
                        <button type="submit" class="btn btn-primary">Kirim Pesan</button>
                    </form>
                </div>
            <?php else: ?>
                <div class="login-prompt">
                    <p>Silakan <a href="../app/auth/login.php">login</a> untuk mengirim pesan kepada admin.</p>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <footer>
        <div class="container">
            <p>&copy; 2024 BookStore. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>