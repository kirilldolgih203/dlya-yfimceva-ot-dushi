<?php
require_once '../config/db.php';

// Проверка прав администратора
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header('Location: ../login.php');
    exit;
}

$post_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Получаем информацию о посте для удаления изображения
$stmt = $pdo->prepare("SELECT image FROM posts WHERE id = ?");
$stmt->execute([$post_id]);
$post = $stmt->fetch();

if ($post) {
    // Удаляем изображение если оно есть
    if ($post['image'] && file_exists('../' . $post['image'])) {
        unlink('../' . $post['image']);
    }
    
    // Удаляем пост (комментарии удалятся автоматически благодаря CASCADE)
    $stmt = $pdo->prepare("DELETE FROM posts WHERE id = ?");
    $stmt->execute([$post_id]);
}

header('Location: posts.php');
exit;
?>