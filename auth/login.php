<?php
 $pageTitle = 'Login';
require_once __DIR__ . '/../includes/header.php';

if (is_logged_in()) {
    redirect('/blog-app/index.php');
}

 $errors = [];
 $old = ['email' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf($_POST['csrf_token'] ?? '');
    
    $old['email'] = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (empty($old['email'])) {
        $errors['email'] = 'Email wajib diisi';
    }
    
    if (empty($password)) {
        $errors['password'] = 'Password wajib diisi';
    }
    
    if (empty($errors)) {
        $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$old['email']]);
        $user = $stmt->fetch();
        
        if ($user && password_verify($password, $user['password'])) {
            login_user($user);
            set_flash('success', 'Selamat datang kembali, ' . $user['name'] . '!');
            redirect('/blog-app/admin/');
        } else {
            $errors['general'] = 'Email atau password salah';
        }
    }
}
?>

<div class="form-container">
    <h1 class="form-title">Selamat Datang Kembali</h1>
    <p class="form-subtitle">Login untuk melanjutkan ke akun Anda</p>
    
    <?php if (isset($errors['general'])): ?>
        <div class="flash-message flash-error"><?= sanitize($errors['general']) ?></div>
    <?php endif; ?>
    
    <form method="POST" action="">
        <?= csrf_field() ?>
        
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" class="form-control" 
                   value="<?= sanitize($old['email']) ?>" required autofocus>
            <?php if (isset($errors['email'])): ?>
                <div class="form-error"><?= $errors['email'] ?></div>
            <?php endif; ?>
        </div>
        
        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" class="form-control" required>
            <?php if (isset($errors['password'])): ?>
                <div class="form-error"><?= $errors['password'] ?></div>
            <?php endif; ?>
        </div>
        
        <button type="submit" class="btn btn-primary btn-block btn-lg">Login</button>
    </form>
    
    <div class="form-footer">
        Belum punya akun? <a href="/blog-app/auth/register.php">Daftar di sini</a>
    </div>
    
    <div style="margin-top: 20px; padding: 14px; background: var(--gray-50); border-radius: 8px; font-size: 0.85rem; color: var(--gray-500);">
        <strong>Demo Admin:</strong><br>
        Email: admin@blog.com<br>
        Password: admin123
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>