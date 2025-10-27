<?php
require_once '../app/functions/auth_functions.php';
require_once '../app/functions/admin_functions.php';

checkAdminAuth();

$action = $_GET['action'] ?? 'list';
$id = $_GET['id'] ?? '';

$messages = getAllMessages();
$current_message = $id ? getMessageById($id) : null;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesan dari User - BookStore Admin</title>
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
                        <li><a href="orders.php">Pesanan</a></li>
                        <li><a href="messages.php" class="active">Pesan</a></li>
                        
                        <li><a href="../app/auth/logout.php">Logout</a></li>
                    </ul>
                </nav>
            </div>
        </div>
    </header>

    <main class="container">
        <h1>Pesan dari User</h1>
        
        <?php if ($action == 'view' && $current_message): ?>
            <div class="message-details">
                <div class="message-header">
                    <h2><?php echo $current_message['subject']; ?></h2>
                    <a href="messages.php" class="btn btn-secondary">Kembali</a>
                </div>
                
                <div class="message-info">
                    <p><strong>Dari:</strong> <?php echo $current_message['user_name']; ?> (<?php echo $current_message['user_email']; ?>)</p>
                    <p><strong>Tanggal:</strong> <?php echo date('d M Y H:i', strtotime($current_message['created_at'])); ?></p>
                </div>
                
                <div class="message-content">
                    <h3>Isi Pesan:</h3>
                    <div class="message-text">
                        <?php echo nl2br($current_message['message']); ?>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <?php if (empty($messages)): ?>
                <p>Belum ada pesan dari user.</p>
            <?php else: ?>
                <table class="table">
                    <thead>
                        <tr>
                            <th>User</th>
                            <th>Subjek</th>
                            <th>Tanggal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($messages as $message): ?>
                            <tr>
                                <td><?php echo $message['user_name']; ?></td>
                                <td><?php echo $message['subject']; ?></td>
                                <td><?php echo date('d M Y H:i', strtotime($message['created_at'])); ?></td>
                                <td>
                                    <a href="messages.php?action=view&id=<?php echo $message['id']; ?>" class="btn btn-primary btn-small">Baca</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        <?php endif; ?>
    </main>

    <footer>
        <div class="container">
            <p>&copy; 2024 BookStore. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>