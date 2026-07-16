<?php
 $pageTitle = 'Edit Artikel';
require_once __DIR__ . '/../includes/header.php';
require_login();

 $id = (int)($_GET['id'] ?? 0);

// Ambil data post
 $stmt = $conn->prepare("SELECT * FROM posts WHERE id = ?");
 $stmt->execute([$id]);
 $post = $stmt->fetch();

if (!$post) {
    set_flash('error', 'Artikel tidak ditemukan');
    redirect('/blog-app/admin/');
}

// Cek kepemilikan
if (!is_admin() && $post['user_id'] != $_SESSION['user_id']) {
    set_flash('error', 'Anda tidak memiliki akses ke artikel ini');
    redirect('/blog-app/admin/');
}

 $errors = [];
 $old = [
    'title' => $post['title'],
    'slug' => $post['slug'],
    'excerpt' => $post['excerpt'],
    'content' => $post['content'],
    'status' => $post['status'],
    'image' => $post['image']
];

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
    }
    
    if (empty($old['slug'])) {
        $old['slug'] = createSlug($old['title']);
    } else {
        $old['slug'] = createSlug($old['slug']);
    }
    
    // Cek slug unik (kecuali post saat ini)
    $stmt = $conn->prepare("SELECT id FROM posts WHERE slug = ? AND id != ?");
    $stmt->execute([$old['slug'], $id]);
    if ($stmt->fetch()) {
        $old['slug'] = $old['slug'] . '-' . substr(uniqid(), -4);
    }
    
    if (empty($old['content'])) {
        $errors['content'] = 'Konten wajib diisi';
    }
    
    // Handle upload gambar
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $uploadResult = uploadImage($_FILES['image']);
        if ($uploadResult['success']) {
            // Hapus gambar lama
            if ($old['image']) {
                $oldPath = __DIR__ . '/../uploads/' . $old['image'];
                if (file_exists($oldPath)) unlink($oldPath);
            }
            $old['image'] = $uploadResult['filename'];
        } else {
            $errors['image'] = $uploadResult['message'];
        }
    }
    
    // Hapus gambar
    if (isset($_POST['remove_image']) && $old['image']) {
        $oldPath = __DIR__ . '/../uploads/' . $old['image'];
        if (file_exists($oldPath)) unlink($oldPath);
        $old['image'] = null;
    }
    
    if (empty($errors)) {
        $stmt = $conn->prepare("UPDATE posts SET title = ?, slug = ?, excerpt = ?, content = ?, image = ?, status = ? WHERE id = ?");
        try {
            $stmt->execute([
                $old['title'],
                $old['slug'],
                $old['excerpt'],
                $old['content'],
                $old['image'],
                $old['status'],
                $id
            ]);
            set_flash('success', 'Artikel berhasil diperbarui!');
            redirect('/blog-app/admin/');
        } catch(PDOException $e) {
            $errors['general'] = 'Terjadi kesalahan saat memperbarui artikel';
        }
    }
}
?>

<div class="container">
    <div class="form-container wide">
        <h1 class="form-title">Edit Artikel</h1>
        <p class="form-subtitle">Perbarui konten artikel Anda</p>
        
        <?php if (isset($errors['general'])): ?>
            <div class="flash-message flash-error"><?= sanitize($errors['general']) ?></div>
        <?php endif; ?>
        
        <form method="POST" action="" enctype="multipart/form-data">
            <?= csrf_field() ?>
            
            <div class="form-group">
                <label for="title">Judul Artikel *</label>
                <input type="text" id="title" name="title" class="form-control" 
                       value="<?= sanitize($old['title']) ?>" required>
                <?php if (isset($errors['title'])): ?>
                    <div class="form-error"><?= $errors['title'] ?></div>
                <?php endif; ?>
            </div>
            
            <div class="form-group">
                <label for="slug">Slug (URL)</label>
                <input type="text" id="slug" name="slug" class="form-control" 
                       value="<?= sanitize($old['slug']) ?>">
            </div>
            
            <div class="form-group">
                <label>Gambar Cover Saat Ini</label>
                <?php if ($old['image']): ?>
                    <div style="display: flex; align-items: center; gap: 16px; padding: 12px; background: var(--gray-50); border-radius: 8px;">
                        <img src="/blog-app/uploads/<?= sanitize($old['image']) ?>" alt="Current" 
                             style="width: 100px; height: 70px; object-fit: cover; border-radius: 6px;">
                        <div>
                            <label style="display: flex; align-items: center; gap: 6px; font-weight: normal; cursor: pointer;">
                                <input type="checkbox" name="remove_image" value="1"> Hapus gambar ini
                            </label>
                        </div>
                    </div>
                <?php else: ?>
                    <p style="color: var(--gray-500); font-size: 0.9rem;">Tidak ada gambar</p>
                <?php endif; ?>
            </div>
            
            <div class="form-group">
                <label for="image">Ganti Gambar Cover</label>
                <input type="file" id="image" name="image" class="form-control" accept="image/*">
                <div class="form-text">Format: JPG, PNG, WEBP. Maksimal 2MB</div>
                <?php if (isset($errors['image'])): ?>
                    <div class="form-error"><?= $errors['image'] ?></div>
                <?php endif; ?>
            </div>
            
            <div class="form-group">
                <label for="excerpt">Ringkasan (Excerpt)</label>
                <textarea id="excerpt" name="excerpt" class="form-control" rows="3"><?= sanitize($old['excerpt']) ?></textarea>
            </div>
            
            <div class="form-group">
                <label for="content">Konten Artikel *</label>
                <textarea id="content" name="content" class="form-control" rows="12" 
                          data-auto-resize required><?= sanitize($old['content']) ?></textarea>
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
                <button type="submit" class="btn btn-primary btn-lg">Update Artikel</button>
                <a href="/blog-app/admin/" class="btn btn-secondary btn-lg">Batal</a>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>