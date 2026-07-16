<?php
require_once __DIR__ . '/../includes/header.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'GET' || !isset($_GET['id'])) {
    redirect('/blog-app/admin/');
}

// Verify CSRF via referer or use POST method ideally
 $id = (int)$_GET['id'];

 $stmt = $conn->prepare("SELECT * FROM posts WHERE id = ?");
 $stmt->execute([$id]);
 $post = $stmt->fetch();

if (!$post) {
    set_flash('error', 'Artikel tidak ditemukan');
    redirect('/blog-app/admin/');
}

// Cek kepemilikan
if (!is_admin() && $post['user_id'] != $_SESSION['user_id']) {
    set_flash('error', 'Anda tidak memiliki akses');
    redirect('/blog-app/admin/');
}

// Hapus gambar jika ada
if ($post['image']) {
    $imagePath = __DIR__ . '/../uploads/' . $post['image'];
    if (file_exists($imagePath)) {
        unlink($imagePath);
    }
}

// Hapus post
 $stmt = $conn->prepare("DELETE FROM posts WHERE id = ?");
 $stmt->execute([$id]);

set_flash('success', 'Artikel berhasil dihapus!');
redirect('/blog-app/admin/');