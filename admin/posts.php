<?php
 $pageTitle = 'Semua Artikel';
require_once __DIR__ . '/../includes/header.php';
require_login();

 $userId = $_SESSION['user_id'];
 $isAdmin = is_admin();

if ($isAdmin) {
    $stmt = $conn->prepare("SELECT p.*, u.name as author_name 
                            FROM posts p JOIN users u ON p.user_id = u.id 
                            ORDER BY p.created_at DESC");
    $stmt->execute();
} else {
    $stmt = $conn->prepare("SELECT p.*, u.name as author_name 
                            FROM posts p JOIN users u ON p.user_id = u.id 
                            WHERE p.user_id = ? 
                            ORDER BY p.created_at DESC");
    $stmt->execute([$userId]);
}
 $posts = $stmt->fetchAll();
?>

<div class="container">
    <div class="section-header">
        <div>
            <h2 class="section-title">Semua Artikel</h2>
            <p class="section-subtitle"><?= count($posts) ?> artikel ditemukan</p>
        </div>
        <a href="/blog-app/admin/post-create.php" class="btn btn-primary">+ Tulis Artikel Baru</a>
    </div>
    
    <?php if (empty($posts)): ?>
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
                        <th>#</th>
                        <th>Judul</th>
                        <th>Penulis</th>
                        <th>Status</th>
                        <th>Views</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($posts as $i => $p): ?>
                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td>
                                <strong><?= sanitize($p['title']) ?></strong>
                                <br><small style="color: var(--gray-500);">/<?= sanitize($p['slug']) ?></small>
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
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>