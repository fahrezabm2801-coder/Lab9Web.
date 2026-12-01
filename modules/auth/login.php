<?php
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!cekCsrf()) {
        $error = 'Permintaan tidak valid.';
    } else {
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';
        // Login demo tambahan untuk latihan session; tidak memakai tabel users.
        if ($username === 'admin' && $password === 'admin123') {
            session_regenerate_id(true);
            $_SESSION['is_login'] = true;
            $_SESSION['username'] = $username;
            setFlash('Login demo berhasil.');
            header('Location: index.php?page=dashboard');
            exit;
        }
        $error = 'Username atau password demo salah.';
    }
}
?>
<section class="panel narrow">
<h2>Login Demo</h2>
<p>Fitur login ini tambahan untuk contoh session, bukan syarat inti CRUD Praktikum 8.</p>
<?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
<form method="post">
<input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
<label>Username</label><input name="username" required>
<label>Password</label><input type="password" name="password" required>
<button type="submit">Login</button>
</form>
<p class="note">Akun demo: <strong>admin</strong> / <strong>admin123</strong></p>
</section>
