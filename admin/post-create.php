<?php
 $pageTitle = 'Tulis Artikel';
require_once __DIR__ . '/../includes/header.php';
require_login();

 $errors = [];
 $old = ['title' => '', 'slug' => '', 'excerpt' => '', 'content' => '', 'status' => 'published'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf($_POST['csrf_token'] ?? '');
    
    $old['title'] = trim($_POST['title'] ?? '');
    $old['slug'] = trim($_POST['slug'] ?? '');
    $old['excerpt'] = trim($_POST['excerpt'] ?? '');
    $old['content'] = trim($_POST['content'] ?? '');
    $old['status'] = $_POST['status'] ?? 'published';
    
    // Validasi
    if (empty($old['title'])) {
        $errors['title'] = 'Judul wajib diisi';
    } elseif (strlen($old['title']) > 255) {
        $errors['title'] = 'Judul maksimal 255 karakter';
    }
    
    if (empty($old['slug'])) {
        $old['slug'] = createSlug($old['title']);
    } else {
        $old['slug'] = createSlug($old['slug']);
    }
    
    // Cek slug unik
    $stmt = $conn->prepare("SELECT id FROM posts WHERE slug = ?");
    $stmt->execute([$old['slug']]);
    if ($stmt->fetch()) {
        $old['slug'] = $old['slug'] . '-' . substr(uniqid(), -4);
    }
    
    if (empty($old['content'])) {
        $errors['content'] = 'Konten wajib diisi';
    } elseif (strlen($old['content']) < 50) {
        $errors['content'] = 'Konten minimal 50 karakter';
    }
    
    if (!in_array($old['status'], ['draft', 'published'])) {
        $old['status'] = 'published';
    }
    
    // Handle upload gambar
    $imageName = null;
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $uploadResult = uploadImage($_FILES['image']);
        if ($uploadResult['success']) {
            $imageName = $uploadResult['filename'];
        } else {
            $errors['image'] = $uploadResult['message'];
        }
    }
    
    if (empty($errors)) {
        $stmt = $conn->prepare("INSERT INTO posts (user_id, title, slug, excerpt, content, image, status) 
                                VALUES (?, ?, ?, ?, ?, ?, ?)");
        try {
            $stmt->execute([
                $_SESSION['user_id'],
                $old['title'],
                $old['slug'],
                $old['excerpt'],
                $old['content'],
                $imageName,
                $old['status']
            ]);
            set_flash('success', 'Artikel berhasil dibuat!');
            redirect('/blog-app/admin/');
        } catch(PDOException $e) {
            $errors['general'] = 'Terjadi kesalahan saat menyimpan artikel';
        }
    }
}
?>

<div class="container">
    <div class="form-container wide">
        <h1 class="form-title">Tulis Artikel Baru</h1>
        <p class="form-subtitle">Bagikan ide dan cerita Anda</p>
        
        <?php if (isset($errors['general'])): ?>
            <div class="flash-message flash-error"><?= sanitize($errors['general']) ?></div>
        <?php endif; ?>
        
        <form method="POST" action="" enctype="multipart/form-data">
            <?= csrf_field() ?>
            
            <div class="form-group">
                <label for="title">Judul Artikel *</label>
                <input type="text" id="title" name="title" class="form-control" 
                       value="<?= sanitize($old['title']) ?>" required autofocus>
                <?php if (isset($errors['title'])): ?>
                    <div class="form-error"><?= $errors['title'] ?></div>
                <?php endif; ?>
            </div>
            
            <div class="form-group">
                <label for="slug">Slug (URL)</label>
                <input type="text" id="slug" name="slug" class="form-control" 
                       value="<?= sanitize($old['slug']) ?>" placeholder="otomatis-dari-judul">
                <div class="form-text">Kosongkan untuk generate otomatis dari judul</div>
            </div>
            
            <div class="form-group">
                <label for="image">Gambar Cover</label>
                <input type="file" id="image" name="image" class="form-control" accept="image/*">
                <div class="form-text">Format: JPG, PNG, WEBP. Maksimal 2MB</div>
                <?php if (isset($errors['image'])): ?>
                    <div class="form-error"><?= $errors['image'] ?></div>
                <?php endif; ?>
            </div>
            
            <div class="form-group">
                <label for="excerpt">Ringkasan (Excerpt)</label>
                <textarea id="excerpt" name="excerpt" class="form-control" rows="3" 
                          placeholder="Ringkasan singkat artikel (opsional)"><?= sanitize($old['excerpt']) ?></textarea>
            </div>
            
            <div class="form-group">
                <label for="content">Konten Artikel *</label>
                <textarea id="content" name="content" class="form-control" rows="12" 
                          data-auto-resize required placeholder="Tulis konten artikel di sini..."><?= sanitize($old['content']) ?></textarea>
                <?php if (isset($errors['content'])): ?>
                    <div class="form-error"><?= $errors['content'] ?></div>
                <?php endif; ?>
            </div>
            
            <div class="form-group">
                <label for="status">Status</label>
                <select id="status" name="status" class="form-control">
                    <option value="published" <?= $old['status'] === 'published' ? 'selected' : '' ?>>Published</option>
                    <option value="draft" <?= $old['status'] === 'draft' ? 'selected' : '' ?>>Draft</option>
                </select>
            </div>
            
            <div style="display: flex; gap: 12px; margin-top: 30px;">
                <button type="submit" class="btn btn-primary btn-lg">Simpan Artikel</button>
                <a href="/blog-app/admin/" class="btn btn-secondary btn-lg">Batal</a>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>