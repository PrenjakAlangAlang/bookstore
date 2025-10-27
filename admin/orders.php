<?php
require_once '../app/functions/auth_functions.php';
require_once '../app/functions/admin_functions.php';

checkAdminAuth();

$action = $_GET['action'] ?? 'list';
$id = $_GET['id'] ?? '';
$errors = [];
$success = '';

// Handle status update (check POST 'action' because form submits via POST)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && (isset($_POST['action']) && $_POST['action'] == 'update_status')) {
    // Basic sanitization/validation
    $order_id = isset($_POST['order_id']) ? intval($_POST['order_id']) : 0;
    $status = isset($_POST['status']) ? trim($_POST['status']) : '';

    $allowed_statuses = ['pending', 'processing', 'shipped', 'delivered'];
    if ($order_id <= 0) {
        $errors[] = "ID pesanan tidak valid";
    } elseif (!in_array($status, $allowed_statuses)) {
        $errors[] = "Status tidak valid";
    } else {
        if (updateOrderStatus($order_id, $status)) {
            $success = "Status pesanan berhasil diperbarui";
        } else {
            $errors[] = "Gagal memperbarui status pesanan";
        }
    }

    // After processing, show list view
    $action = 'list';
}

$orders = getAllOrders();
$current_order = $id ? getOrderById($id) : null;
$order_items = $id ? getOrderDetails($id) : [];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Pesanan - BookStore Admin</title>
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
                        <li><a href="books.php">Buku</a></li>
                        <li><a href="users.php">User</a></li>
                        <li><a href="orders.php" class="active">Pesanan</a></li>
                        <li><a href="messages.php">Pesan</a></li>
                        
                        <li><a href="../app/auth/logout.php">Logout</a></li>
                    </ul>
                </nav>
            </div>
        </div>
    </header>

    <main class="container">
        <h1>Kelola Pesanan</h1>
        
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
        
        <?php if ($action == 'view' && $current_order): ?>
            <div class="order-details-admin">
                <div class="order-header">
                    <h2>Detail Pesanan #<?php echo $current_order['id']; ?></h2>
                    <a href="orders.php" class="btn btn-secondary">Kembali</a>
                </div>
                
                <div class="order-info">
                    <h3>Informasi Pelanggan</h3>
                    <p><strong>Nama:</strong> <?php echo $current_order['user_name']; ?></p>
                    <p><strong>Email:</strong> <?php echo $current_order['user_email']; ?></p>
                    <p><strong>Alamat Pengiriman:</strong></p>
                    <p><?php echo nl2br($current_order['shipping_address']); ?></p>
                </div>
                
                <div class="order-status-form">
                    <h3>Update Status Pesanan</h3>
                    <form method="POST">
                        <input type="hidden" name="order_id" value="<?php echo $current_order['id']; ?>">
                        <input type="hidden" name="action" value="update_status">
                        
                        <div class="form-group">
                            <select name="status" required>
                                <option value="pending" <?php echo $current_order['status'] == 'pending' ? 'selected' : ''; ?>>Menunggu</option>
                                <option value="processing" <?php echo $current_order['status'] == 'processing' ? 'selected' : ''; ?>>Diproses</option>
                                <option value="shipped" <?php echo $current_order['status'] == 'shipped' ? 'selected' : ''; ?>>Dikirim</option>
                                <option value="delivered" <?php echo $current_order['status'] == 'delivered' ? 'selected' : ''; ?>>Selesai</option>
                            </select>
                        </div>
                        
                        <button type="submit" class="btn btn-primary">Update Status</button>
                    </form>
                </div>
                
                <div class="order-items-admin">
                    <h3>Item Pesanan</h3>
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Buku</th>
                                <th>Penulis</th>
                                <th>Jumlah</th>
                                <th>Harga</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($order_items as $item): ?>
                                <tr>
                                    <td><?php echo $item['title']; ?></td>
                                    <td><?php echo $item['author']; ?></td>
                                    <td><?php echo $item['quantity']; ?></td>
                                    <td>Rp <?php echo number_format($item['price'], 0, ',', '.'); ?></td>
                                    <td>Rp <?php echo number_format($item['quantity'] * $item['price'], 0, ',', '.'); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="4" style="text-align: right;"><strong>Total:</strong></td>
                                <td><strong>Rp <?php echo number_format($current_order['total_amount'], 0, ',', '.'); ?></strong></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        <?php else: ?>
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>User</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($orders as $order): ?>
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
                            <td><?php echo date('d M Y H:i', strtotime($order['created_at'])); ?></td>
                            <td>
                                <a href="orders.php?action=view&id=<?php echo $order['id']; ?>" class="btn btn-primary btn-small">Detail</a>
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