<?php
 $pageTitle = 'Beranda';
require_once __DIR__ . '/includes/header.php';

// Search
 $search = trim($_GET['search'] ?? '');
 $searchTerm = '%' . $search . '%';

// Pagination
 $page = max(1, (int)($_GET['page'] ?? 1));
 $perPage = 6;
 $offset = ($page - 1) * $perPage;

if ($search) {
    $countStmt = $conn->prepare("SELECT COUNT(*) FROM posts WHERE status = 'published' AND (title LIKE ? OR content LIKE ?)");
    $countStmt->execute([$searchTerm, $searchTerm]);
    $total = $countStmt->fetchColumn();
    
    $stmt = $conn->prepare("SELECT p.*, u.name as author_name 
                            FROM posts p 
                            JOIN users u ON p.user_id = u.id 
                            WHERE p.status = 'published' AND (p.title LIKE ? OR p.content LIKE ?)
                            ORDER BY p.created_at DESC 
                            LIMIT $perPage OFFSET $offset");
    $stmt->execute([$searchTerm, $searchTerm]);
} else {
    $countStmt = $conn->query("SELECT COUNT(*) FROM posts WHERE status = 'published'");
    $total = $countStmt->fetchColumn();
    
    $stmt = $conn->prepare("SELECT p.*, u.name as author_name 
                            FROM posts p 
                            JOIN users u ON p.user_id = u.id 
                            WHERE p.status = 'published'
                            ORDER BY p.created_at DESC 
                            LIMIT $perPage OFFSET $offset");
    $stmt->execute();
}

 $posts = $stmt->fetchAll();
 $totalPages = ceil($total / $perPage);
?>

<?php if (!is_logged_in()): ?>
<section class="container">
    <div class="hero">
        <div class="hero-content">
            <h1>Bagikan Cerita Anda dengan Dunia</h1>
            <p>Platform blogging modern tempat ide bertemu kata-kata. Mulai menulis hari ini dan jangkau ribuan pembaca.</p>
            <div class="hero-actions">
                <a href="/blog-app/auth/register.php" class="btn btn-primary btn-lg">Mulai Gratis</a>
                <a href="/blog-app/auth/login.php" class="btn btn-outline btn-lg">Login</a>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<section class="container">
    <div class="section-header">
        <div>
            <h2 class="section-title">Artikel Terbaru</h2>
            <p class="section-subtitle">Temukan inspirasi dari tulisan terbaru komunitas</p>
        </div>
        <form method="GET" action="" style="display: flex; gap: 8px;">
            <input type="text" name="search" class="form-control" placeholder="Cari artikel..." 
                   value="<?= sanitize($search) ?>" style="width: 250px;">
            <button type="submit" class="btn btn-primary">Cari</button>
        </form>
    </div>
    
    <?php if (empty($posts)): ?>
        <div class="empty-state">
            <div class="empty-icon">📝</div>
            <h3>Belum ada artikel</h3>
            <p><?= $search ? 'Tidak ditemukan artikel untuk "' . sanitize($search) . '"' : 'Jadilah yang pertama menulis!' ?></p>
        </div>
    <?php else: ?>
        <div class="posts-grid">
            <?php foreach ($posts as $post): ?>
                <article class="post-card">
                    <?php if ($post['image']): ?>
                        <img src="/blog-app/uploads/<?= sanitize($post['image']) ?>" alt="<?= sanitize($post['title']) ?>" class="post-image">
                    <?php else: ?>
                        <div class="post-image-placeholder">✦</div>
                    <?php endif; ?>
                    
                    <div class="post-content">
                        <div class="post-meta">
                            <span class="post-category"><?= $post['status'] === 'published' ? 'Published' : 'Draft' ?></span>
                            <span><?= formatDateShort($post['created_at']) ?></span>
                            <span>• <?= readingTime($post['content']) ?> min baca</span>
                        </div>
                        
                        <h3><a href="/blog-app/post.php?slug=<?= sanitize($post['slug']) ?>"><?= sanitize($post['title']) ?></a></h3>
                        
                        <p class="post-excerpt"><?= sanitize(excerpt($post['excerpt'] ?: $post['content'], 120)) ?></p>
                        
                        <div class="post-footer">
                            <div class="post-author">
                                <div class="author-avatar"><?= strtoupper(substr($post['author_name'], 0, 1)) ?></div>
                                <div class="author-info">
                                    <strong><?= sanitize($post['author_name']) ?></strong>
                                    <span><?= formatDateShort($post['created_at']) ?></span>
                                </div>
                            </div>
                            <a href="/blog-app/post.php?slug=<?= sanitize($post['slug']) ?>" class="read-more">Baca →</a>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
        
        <?php if ($totalPages > 1): ?>
            <div style="display: flex; justify-content: center; gap: 8px; margin-top: 40px;">
                <?php if ($page > 1): ?>
                    <a href="?page=<?= $page - 1 ?><?= $search ? '&search=' . urlencode($search) : '' ?>" class="btn btn-outline">← Sebelumnya</a>
                <?php endif; ?>
                
                <span style="display: flex; align-items: center; padding: 0 16px; font-weight: 600; color: var(--gray-700);">
                    Halaman <?= $page ?> dari <?= $totalPages ?>
                </span>
                
                <?php if ($page < $totalPages): ?>
                    <a href="?page=<?= $page + 1 ?><?= $search ? '&search=' . urlencode($search) : '' ?>" class="btn btn-outline">Berikutnya →</a>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>