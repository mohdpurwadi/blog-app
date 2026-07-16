<?php
 $pageTitle = 'Daftar';
require_once __DIR__ . '/../includes/header.php';

if (is_logged_in()) {
    redirect('/blog-app/index.php');
}

 $errors = [];
 $old = ['name' => '', 'email' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf($_POST['csrf_token'] ?? '');
    
    $old['name'] = trim($_POST['name'] ?? '');
    $old['email'] = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $passwordConfirm = $_POST['password_confirm'] ?? '';
    
    // Validasi
    if (empty($old['name'])) {
        $errors['name'] = 'Nama wajib diisi';
    } elseif (strlen($old['name']) < 3) {
        $errors['name'] = 'Nama minimal 3 karakter';
    }
    
    if (empty($old['email'])) {
        $errors['email'] = 'Email wajib diisi';
    } elseif (!filter_var($old['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Format email tidak valid';
    } else {
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$old['email']]);
        if ($stmt->fetch()) {
            $errors['email'] = 'Email sudah terdaftar';
        }
    }
    
    if (empty($password)) {
        $errors['password'] = 'Password wajib diisi';
    } elseif (strlen($password) < 6) {
        $errors['password'] = 'Password minimal 6 karakter';
    }
    
    if ($password !== $passwordConfirm) {
        $errors['password_confirm'] = 'Konfirmasi password tidak cocok';
    }
    
    if (empty($errors)) {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
        
        try {
            $stmt->execute([$old['name'], $old['email'], $hashedPassword]);
            set_flash('success', 'Akun berhasil dibuat! Silakan login.');
            redirect('/blog-app/auth/login.php');
        } catch(PDOException $e) {
            $errors['general'] = 'Terjadi kesalahan. Coba lagi.';
        }
    }
}
?>

<div class="form-container">
    <h1 class="form-title">Buat Akun Baru</h1>
    <p class="form-subtitle">Daftar untuk mulai berbagi tulisan Anda</p>
    
    <?php if (isset($errors['general'])): ?>
        <div class="flash-message flash-error"><?= sanitize($errors['general']) ?></div>
    <?php endif; ?>
    
    <form method="POST" action="">
        <?= csrf_field() ?>
        
        <div class="form-group">
            <label for="name">Nama Lengkap</label>
            <input type="text" id="name" name="name" class="form-control" 
                   value="<?= sanitize($old['name']) ?>" required autofocus>
            <?php if (isset($errors['name'])): ?>
                <div class="form-error"><?= $errors['name'] ?></div>
            <?php endif; ?>
        </div>
        
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" class="form-control" 
                   value="<?= sanitize($old['email']) ?>" required>
            <?php if (isset($errors['email'])): ?>
                <div class="form-error"><?= $errors['email'] ?></div>
            <?php endif; ?>
        </div>
        
        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" class="form-control" required>
            <div class="form-text">Minimal 6 karakter</div>
            <?php if (isset($errors['password'])): ?>
                <div class="form-error"><?= $errors['password'] ?></div>
            <?php endif; ?>
        </div>
        
        <div class="form-group">
            <label for="password_confirm">Konfirmasi Password</label>
            <input type="password" id="password_confirm" name="password_confirm" class="form-control" required>
            <?php if (isset($errors['password_confirm'])): ?>
                <div class="form-error"><?= $errors['password_confirm'] ?></div>
            <?php endif; ?>
        </div>
        
        <button type="submit" class="btn btn-primary btn-block btn-lg">Daftar Sekarang</button>
    </form>
    
    <div class="form-footer">
        Sudah punya akun? <a href="/blog-app/auth/login.php">Login di sini</a>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>