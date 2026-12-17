<?php
require_once 'config.php';

if (!empty($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$pesan = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $pesan = "Username dan password wajib diisi!";
    } else {
        $sql = "SELECT id, nama, username, password FROM users WHERE username = ? LIMIT 1";
        $query = $koneksi->prepare($sql);
        $query->execute([$username]);
        $user = $query->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['nama'] = $user['nama'];
            $_SESSION['username'] = $user['username'];

            header("Location: index.php");
            exit;
        } else {
            $pesan = "Username atau password salah!";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Perpustakaan</title>
</head>
<body>

    <h2>LOGIN PERPUSTAKAAN</h2>

    <?php if ($pesan !== ""): ?>
        <p><?= aman($pesan) ?></p>
    <?php endif; ?>

    <form method="POST">
        <label for="username">Username</label><br>
        <input type="text" id="username" name="username" value="<?= aman($_POST['username'] ?? '') ?>" required><br><br>

        <label for="password">Password</label><br>
        <input type="password" id="password" name="password" required><br><br>

        <button type="submit" name="login">Login</button>
    </form>

    <p>Belum punya akun?
        <a href="register.php">Register di sini</a>
    </p>

</body>
</html>
