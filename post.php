<?php
require_once __DIR__ . '/includes/header.php';

 $slug = trim($_GET['slug'] ?? '');

if (empty($slug)) {
    set_flash('error', 'Artikel tidak ditemukan');
    redirect('/blog-app/index.php');
}

 $stmt = $conn->prepare("SELECT p.*, u.name as author_name, u.email as author_email 
                        FROM posts p 
                        JOIN users u ON p.user_id = u.id 
                        WHERE p.slug = ? AND p.status = 'published'");
 $stmt->execute([$slug]);
 $post = $stmt->fetch();

if (!$post) {
    set_flash('error', 'Artikel tidak ditemukan');
    redirect('/blog-app/index.php');
}

// Increment views
 $conn->prepare("UPDATE posts SET views = views + 1 WHERE id = ?")->execute([$post['id']]);

 $pageTitle = $post['title'];
?>

<article class="single-post container">
    <div class="post-header">
        <div class="post-meta" style="justify-content: center;">
            <span class="post-category">Blog</span>
            <span><?= formatDate($post['created_at']) ?></span>
            <span>• <?= readingTime($post['content']) ?> menit baca</span>
            <span>• <?= $post['views'] ?> views</span>
        </div>
        <h1><?= sanitize($post['title']) ?></h1>
        <div class="post-author" style="justify-content: center; margin-top: 16px;">
            <div class="author-avatar" style="width: 48px; height: 48px; font-size: 1.2rem;">
                <?= strtoupper(substr($post['author_name'], 0, 1)) ?>
            </div>
            <div class="author-info">
                <strong style="font-size: 1rem;"><?= sanitize($post['author_name']) ?></strong>
                <span>Penulis</span>
            </div>
        </div>
    </div>
    
    <?php if ($post['image']): ?>
        <img src="/blog-app/uploads/<?= sanitize($post['image']) ?>" alt="<?= sanitize($post['title']) ?>" class="single-post-image">
    <?php endif; ?>
    
    <?php if ($post['excerpt']): ?>
        <p style="font-size: 1.2rem; color: var(--gray-500); font-style: italic; margin-bottom: 32px; border-left: 4px solid var(--primary); padding-left: 20px;">
            <?= sanitize($post['excerpt']) ?>
        </p>
    <?php endif; ?>
    
    <div class="post-content-body">
        <?php 
        // Konversi line breaks ke paragraf
        $content = nl2br(sanitize($post['content']));
        echo $content; 
        ?>
    </div>
    
    <div style="margin-top: 40px; padding-top: 32px; border-top: 1px solid var(--border); display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px;">
        <a href="/blog-app/index.php" class="btn btn-outline">← Kembali ke Beranda</a>
        <?php if (is_logged_in() && ($_SESSION['user_id'] == $post['user_id'] || is_admin())): ?>
            <a href="/blog-app/admin/post-edit.php?id=<?= $post['id'] ?>" class="btn btn-primary">Edit Artikel</a>
        <?php endif; ?>
    </div>
</article>

<?php require_once __DIR__ . '/includes/footer.php'; ?>