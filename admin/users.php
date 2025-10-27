<?php
require_once '../app/functions/auth_functions.php';
require_once '../app/functions/admin_functions.php';

checkAdminAuth();

$action = $_GET['action'] ?? 'list';
$id = $_GET['id'] ?? '';
$errors = [];
$success = '';

$users = getAllUsers();

// Handle edit form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $post_action = $_POST['action'] ?? '';
    if ($post_action == 'add') {
        $name = sanitize($_POST['name'] ?? '');
        $email = sanitize($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $role = sanitize($_POST['role'] ?? 'user');

        if (empty($name)) $errors[] = 'Nama harus diisi';
        if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Email tidak valid';
        if (empty($password) || strlen($password) < 6) $errors[] = 'Password minimal 6 karakter';
        if (!in_array($role, ['user','admin'])) $errors[] = 'Role tidak valid';

        if (empty($errors)) {
            // check duplicate email
            if (getUserByEmail($email)) {
                $errors[] = 'Email sudah digunakan';
                $action = 'add';
            } else {
                $data = ['name' => $name, 'email' => $email, 'password' => $password, 'role' => $role];
                if (addUser($data)) {
                    $success = 'User berhasil ditambahkan';
                    $users = getAllUsers();
                    $action = 'list';
                } else {
                    $errors[] = 'Gagal menambahkan user';
                    $action = 'add';
                }
            }
        } else {
            $action = 'add';
        }
    }
    if ($post_action == 'edit') {
        $uid = isset($_POST['id']) ? intval($_POST['id']) : 0;
        $name = sanitize($_POST['name'] ?? '');
        $email = sanitize($_POST['email'] ?? '');
        $role = sanitize($_POST['role'] ?? 'user');

        if (empty($name)) $errors[] = 'Nama harus diisi';
        if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Email tidak valid';
        if (!in_array($role, ['user','admin'])) $errors[] = 'Role tidak valid';

        if (empty($errors)) {
            $data = ['name' => $name, 'email' => $email, 'role' => $role];
            if (updateUser($uid, $data)) {
                $success = 'User berhasil diperbarui';
                $action = 'list';
                // refresh users list
                $users = getAllUsers();
            } else {
                $errors[] = 'Gagal memperbarui user';
            }
        } else {
            // keep showing edit form with errors
            $action = 'edit';
            $id = $uid;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola User - BookStore Admin</title>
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
                        <li><a href="users.php" class="active">User</a></li>
                        <li><a href="orders.php">Pesanan</a></li>
                        <li><a href="messages.php">Pesan</a></li>
                        
                        <li><a href="../app/auth/logout.php">Logout</a></li>
                    </ul>
                </nav>
            </div>
        </div>
    </header>

    <main class="container">
        <h1>Kelola User</h1>
        <?php if (!empty($errors)): ?>
            <div class="error">
                <?php foreach ($errors as $error): ?>
                    <p><?php echo $error; ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="success"><p><?php echo $success; ?></p></div>
        <?php endif; ?>

        <?php if ($action == 'edit' && $id):
            $current_user = getUserById($id);
        ?>
            <div class="admin-form">
                <h2>Edit User #<?php echo $current_user['id']; ?></h2>
                <form method="POST">
                    <input type="hidden" name="action" value="edit">
                    <input type="hidden" name="id" value="<?php echo $current_user['id']; ?>">

                    <div class="form-group">
                        <label for="name">Nama</label>
                        <input type="text" id="name" name="name" required value="<?php echo htmlspecialchars($current_user['name']); ?>">
                    </div>

                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" required value="<?php echo htmlspecialchars($current_user['email']); ?>">
                    </div>

                    <div class="form-group">
                        <label for="role">Role</label>
                        <select id="role" name="role">
                            <option value="user" <?php echo $current_user['role'] == 'user' ? 'selected' : ''; ?>>User</option>
                            <option value="admin" <?php echo $current_user['role'] == 'admin' ? 'selected' : ''; ?>>Admin</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <a href="users.php" class="btn btn-secondary">Batal</a>
                </form>
            </div>
        <?php else: ?>
        <div class="admin-actions">
            <a href="users.php?action=add" class="btn btn-primary">Tambah User</a>
        </div>
        
        <?php if ($action == 'add'): ?>
            <div class="admin-form">
                <h2>Tambah User</h2>
                <form method="POST">
                    <input type="hidden" name="action" value="add">

                    <div class="form-group">
                        <label for="name">Nama</label>
                        <input type="text" id="name" name="name" required value="<?php echo isset($name) ? htmlspecialchars($name) : ''; ?>">
                    </div>

                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" required value="<?php echo isset($email) ? htmlspecialchars($email) : ''; ?>">
                    </div>

                    <div class="form-group">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" required>
                    </div>

                    <div class="form-group">
                        <label for="role">Role</label>
                        <select id="role" name="role">
                            <option value="user" <?php echo (isset($role) && $role=='user') ? 'selected' : ''; ?>>User</option>
                            <option value="admin" <?php echo (isset($role) && $role=='admin') ? 'selected' : ''; ?>>Admin</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary">Tambah</button>
                    <a href="users.php" class="btn btn-secondary">Batal</a>
                </form>
            </div>
        <?php endif; ?>
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Tanggal Daftar</th>
                    <th>Total Pesanan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $user): ?>
                    <tr>
                        <td><?php echo $user['id']; ?></td>
                        <td><?php echo $user['name']; ?></td>
                        <td><?php echo $user['email']; ?></td>
                        <td><?php echo date('d M Y', strtotime($user['created_at'])); ?></td>
                        <td>
                            <?php
                            $orders = getOrdersByUser($user['id']);
                            echo count($orders);
                            ?>
                        </td>
                        <td>
                            <a href="users.php?action=edit&id=<?php echo $user['id']; ?>" class="btn btn-primary btn-small">Edit</a>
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