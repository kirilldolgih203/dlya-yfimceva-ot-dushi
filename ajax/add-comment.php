<?php
require_once '../config/db.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'error' => 'Не авторизован']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $post_id = isset($_POST['post_id']) ? (int)$_POST['post_id'] : 0;
    $content = trim($_POST['content'] ?? '');
    
    if (empty($content)) {
        echo json_encode(['success' => false, 'error' => 'Комментарий не может быть пустым']);
        exit;
    }
    
    // Добавляем комментарий
    $stmt = $pdo->prepare("INSERT INTO comments (content, user_id, post_id) VALUES (?, ?, ?)");
    if ($stmt->execute([$content, $_SESSION['user_id'], $post_id])) {
        $comment_id = $pdo->lastInsertId();
        
        // Получаем информацию о комментарии
        $stmt = $pdo->prepare("
            SELECT c.*, u.username 
            FROM comments c 
            JOIN users u ON c.user_id = u.id 
            WHERE c.id = ?
        ");
        $stmt->execute([$comment_id]);
        $comment = $stmt->fetch();
        
        echo json_encode([
            'success' => true,
            'comment' => [
                'id' => $comment['id'],
                'username' => htmlspecialchars($comment['username']),
                'content' => htmlspecialchars($comment['content']),
                'date' => date('d.m.Y H:i', strtotime($comment['created_at']))
            ]
        ]);
        exit;
    }
    
    echo json_encode(['success' => false, 'error' => 'Ошибка при добавлении комментария']);
    exit;
}

echo json_encode(['success' => false, 'error' => 'Неверный запрос']);
?>