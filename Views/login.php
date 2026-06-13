<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Login ke SmartWaste Monitor - Sistem Monitoring Sampah Kota">
    <title>Login - SmartWaste Monitor</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<main id="konten-utama">
<div class="auth-wrap">
    <div class="auth-box">
        <div class="logo-text">🗑️ SMARTWASTE MONITOR</div>
        <h1 style="font-size:18px; margin-bottom:4px; color:#1a3c5e;">Masuk ke Sistem</h1>
        <p class="sub">Sistem Monitoring Sampah Kota - Smart City</p>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php endif; ?>

        <form method="POST" action="login.php">
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" placeholder="contoh@email.com" value="<?= htmlspecialchars($email ?? '') ?>" required>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <div class="input-eye">
                    <input type="password" id="password" name="password" placeholder="••••••••" required>
                    <button type="button" class="eye-btn" onclick="togglePw('password', this)">👁</button>
                </div>
            </div>
            <button type="submit" class="btn btn-primary" style="width:100%; padding: 9px;">Masuk</button>
        </form>

        <div class="auth-link">
            Belum punya akun? <a href="register.php">Daftar di sini</a>
        </div>
    </div>
</div>
</main>

<style>
.input-eye { position: relative; display: flex; align-items: center; }
.input-eye input { flex: 1; padding-right: 38px; }
.eye-btn {
    position: absolute;
    right: 8px;
    background: none;
    border: none;
    cursor: pointer;
    font-size: 15px;
    color: #888;
    padding: 0;
    line-height: 1;
}
</style>
<script>
function togglePw(id, btn) {
    var input = document.getElementById(id);
    if (input.type === 'password') {
        input.type = 'text';
        btn.textContent = '🙈';
    } else {
        input.type = 'password';
        btn.textContent = '👁';
    }
}
</script>
</body>
</html>
