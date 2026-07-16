<?php
 $pageTitle = 'Dashboard';
require_once __DIR__ . '/../includes/header.php';
require_login();

 $userId = $_SESSION['user_id'];
 $isAdmin = is_admin();

// Stats
if ($isAdmin) {
    $totalPosts = $conn->query("SELECT COUNT(*) FROM posts")->fetchColumn();
    $publishedPosts = $conn->query("SELECT COUNT(*) FROM posts WHERE status = 'published'")->fetchColumn();
    $totalViews = $conn->query("SELECT COALESCE(SUM(views), 0) FROM posts")->fetchColumn();
    $totalUsers = $conn->query("SELECT COUNT(*) FROM users")->fetchColumn();
} else {
    $stmt = $conn->prepare("SELECT COUNT(*) FROM posts WHERE user_id = ?");
    $stmt->execute([$userId]);
    $totalPosts = $stmt->fetchColumn();
    
    $stmt = $conn->prepare("SELECT COUNT(*) FROM posts WHERE user_id = ? AND status = 'published'");
    $stmt->execute([$userId]);
    $publishedPosts = $stmt->fetchColumn();
    
    $stmt = $conn->prepare("SELECT COALESCE(SUM(views), 0) FROM posts WHERE user_id = ?");
    $stmt->execute([$userId]);
    $totalViews = $stmt->fetchColumn();
    
    $totalUsers = 1;
}

// Recent posts
if ($isAdmin) {
    $stmt = $conn->prepare("SELECT p.*, u.name as author_name 
                            FROM posts p JOIN users u ON p.user_id = u.id 
                            ORDER BY p.created_at DESC LIMIT 5");
    $stmt->execute();
} else {
    $stmt = $conn->prepare("SELECT p.*, u.name as author_name 
                            FROM posts p JOIN users u ON p.user_id = u.id 
                            WHERE p.user_id = ? 
                            ORDER BY p.created_at DESC LIMIT 5");
    $stmt->execute([$userId]);
}
 $recentPosts = $stmt->fetchAll();
?>

<div class="container">
    <div class="dashboard-header">
        <h1 style="font-size: 1.8rem; font-weight: 800;">Halo, <?= sanitize($_SESSION['user_name']) ?>! 👋</h1>
        <p style="color: var(--gray-500); margin-top: 4px;">
            <?= $isAdmin ? 'Anda masuk sebagai Administrator' : 'Selamat datang di dashboard Anda' ?>
        </p>
    </div>
    
    <div class="dashboard-stats">
        <div class="stat-card">
            <div class="stat-icon" style="background: var(--primary-light); color: var(--primary);">📝</div>
            <div class="stat-value"><?= $totalPosts ?></div>
            <div class="stat-label">Total Artikel</div>
        </div>
        <div class="stat-card">
            <div class="stat-icon" style="background: #d1fae5; color: #065f46;">✓</div>
            <div class="stat-value"><?= $publishedPosts ?></div>
            <div class="stat-label">Artikel Published</div>
        </div>
        <div class="stat-card">
            <div class="stat-icon" style="background: #fef3c7; color: #92400e;">👁</div>
            <div class="stat-value"><?= number_format($totalViews) ?></div>
            <div class="stat-label">Total Views</div>
        </div>
        <?php if ($isAdmin): ?>
        <div class="stat-card">
            <div class="stat-icon" style="background: #f3e8ff; color: #7c3aed;">👥</div>
            <div class="stat-value"><?= $totalUsers ?></div>
            <div class="stat-label">Total User</div>
        </div>
        <?php endif; ?>
    </div>
    
    <div class="section-header">
        <div>
            <h2 class="section-title">Artikel Terbaru</h2>
            <p class="section-subtitle">Kelola artikel Anda di sini</p>
        </div>
        <a href="/blog-app/admin/post-create.php" class="btn btn-primary">+ Tulis Artikel Baru</a>
    </div>
    
    <?php if (empty($recentPosts)): ?>
        <div class="empty-state">
            <div class="empty-icon">📝</div>
            <h3>Belum ada artikel</h3>
            <p>Mulai tulis artikel pertama Anda sekarang!</p>
            <a href="/blog-app/admin/post-create.php" class="btn btn-primary" style="margin-top: 16px;">+ Tulis Artikel</a>
        </div>
    <?php else: ?>
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Judul</th>
                        <th>Penulis</th>
                        <th>Status</th>
                        <th>Views</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recentPosts as $p): ?>
                        <tr>
                            <td>
                                <strong><?= sanitize($p['title']) ?></strong>
                            </td>
                            <td><?= sanitize($p['author_name']) ?></td>
                            <td>
                                <span class="badge <?= $p['status'] === 'published' ? 'badge-success' : 'badge-warning' ?>">
                                    <?= ucfirst($p['status']) ?>
                                </span>
                            </td>
                            <td><?= number_format($p['views']) ?></td>
                            <td><?= formatDateShort($p['created_at']) ?></td>
                            <td>
                                <div class="action-buttons">
                                    <a href="/blog-app/post.php?slug=<?= sanitize($p['slug']) ?>" class="action-edit">Lihat</a>
                                    <a href="/blog-app/admin/post-edit.php?id=<?= $p['id'] ?>" class="action-edit">Edit</a>
                                    <a href="/blog-app/admin/post-delete.php?id=<?= $p['id'] ?>" class="action-delete delete-btn" 
                                       data-name="<?= sanitize($p['title']) ?>">Hapus</a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        
        <div style="text-align: center; margin-top: 24px;">
            <a href="/blog-app/admin/posts.php" class="btn btn-outline">Lihat Semua Artikel →</a>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>