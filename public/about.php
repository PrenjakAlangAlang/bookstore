<?php
require_once '../app/functions/auth_functions.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tentang Kami - BookStore</title>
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
        <h1>Tentang BookStore</h1>
        
        <div class="about-content">
            <section>
                <h2>Visi Kami</h2>
                <p>BookStore hadir untuk memudahkan masyarakat dalam menemukan dan membeli buku-buku berkualitas. Kami percaya bahwa buku adalah jendela dunia, dan setiap orang berhak mendapatkan akses terhadap pengetahuan dan hiburan melalui membaca.</p>
            </section>
            
            <section>
                <h2>Misi Kami</h2>
                <ul>
                    <li>Menyediakan berbagai macam buku dari berbagai genre dan kategori</li>
                    <li>Memberikan pengalaman berbelanja buku yang mudah dan menyenangkan</li>
                    <li>Mendukung penulis dan penerbit lokal</li>
                    <li>Menyebarkan minat baca di kalangan masyarakat</li>
                </ul>
            </section>
            
            <section>
                <h2>Layanan Kami</h2>
                <div class="services-grid">
                    <div class="service-card">
                        <h3>Berkualitas</h3>
                        <p>Kami hanya menjual buku-buku berkualitas dari penerbit terpercaya</p>
                    </div>
                    <div class="service-card">
                        <h3>Mudah</h3>
                        <p>Proses pemesanan yang sederhana dan pembayaran yang aman</p>
                    </div>
                    <div class="service-card">
                        <h3>Cepat</h3>
                        <p>Pengiriman cepat ke seluruh Indonesia</p>
                    </div>
                    <div class="service-card">
                        <h3>Aman</h3>
                        <p>Transaksi aman dengan sistem pembayaran yang terpercaya</p>
                    </div>
                </div>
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