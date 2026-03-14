<?php
// like.php
require_once 'config/db.php';

header('Content-Type: application/json');

// Проверка авторизации
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'error' => 'Не авторизован']);
    exit;
}

$user_id = $_SESSION['user_id'];
$type = isset($_POST['type']) ? $_POST['type'] : '';
$item_id = isset($_POST['item_id']) ? (int)$_POST['item_id'] : 0;

if (!$item_id || !in_array($type, ['post', 'comment'])) {
    echo json_encode(['success' => false, 'error' => 'Неверные параметры']);
    exit;
}

try {
    $pdo->beginTransaction();

    if ($type === 'post') {
        // Проверяем, ставил ли пользователь лайк этому посту
        $stmt = $pdo->prepare("SELECT id FROM post_likes WHERE user_id = ? AND post_id = ?");
        $stmt->execute([$user_id, $item_id]);
        $exists = $stmt->fetch();

        if ($exists) {
            // Если лайк уже есть - удаляем (дизлайк)
            $stmt = $pdo->prepare("DELETE FROM post_likes WHERE user_id = ? AND post_id = ?");
            $stmt->execute([$user_id, $item_id]);
            $action = 'unliked';
        } else {
            // Если лайка нет - добавляем
            $stmt = $pdo->prepare("INSERT INTO post_likes (user_id, post_id) VALUES (?, ?)");
            $stmt->execute([$user_id, $item_id]);
            $action = 'liked';
        }

        // Получаем общее количество лайков для поста
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM post_likes WHERE post_id = ?");
        $stmt->execute([$item_id]);
        $likes_count = $stmt->fetchColumn();

    } else { // comment
        // Проверяем, ставил ли пользователь лайк этому комментарию
        $stmt = $pdo->prepare("SELECT id FROM comment_likes WHERE user_id = ? AND comment_id = ?");
        $stmt->execute([$user_id, $item_id]);
        $exists = $stmt->fetch();

        if ($exists) {
            // Если лайк уже есть - удаляем
            $stmt = $pdo->prepare("DELETE FROM comment_likes WHERE user_id = ? AND comment_id = ?");
            $stmt->execute([$user_id, $item_id]);
            $action = 'unliked';
        } else {
            // Если лайка нет - добавляем
            $stmt = $pdo->prepare("INSERT INTO comment_likes (user_id, comment_id) VALUES (?, ?)");
            $stmt->execute([$user_id, $item_id]);
            $action = 'liked';
        }

        // Получаем общее количество лайков для комментария
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM comment_likes WHERE comment_id = ?");
        $stmt->execute([$item_id]);
        $likes_count = $stmt->fetchColumn();
    }

    $pdo->commit();

    echo json_encode([
        'success' => true,
        'action' => $action,
        'likes' => $likes_count,
        'liked' => $action === 'liked'
    ]);

} catch (Exception $e) {
    $pdo->rollBack();
    echo json_encode(['success' => false, 'error' => 'Ошибка базы данных']);
}
?>