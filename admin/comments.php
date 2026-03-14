<?php
require_once '../config/db.php';

// Проверка прав администратора
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header('Location: ../login.php');
    exit;
}

$page_title = 'Управление комментариями';

// Удаление комментария
if (isset($_GET['delete'])) {
    $comment_id = (int)$_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM comments WHERE id = ?");
    $stmt->execute([$comment_id]);
    header('Location: comments.php');
    exit;
}

// Получаем все комментарии с количеством лайков
$comments = $pdo->query("
    SELECT c.*, u.username, p.title as post_title, p.id as post_id,
           (SELECT COUNT(*) FROM comment_likes WHERE comment_id = c.id) as likes_count
    FROM comments c 
    JOIN users u ON c.user_id = u.id 
    JOIN posts p ON c.post_id = p.id 
    ORDER BY c.created_at DESC
")->fetchAll();

// Подключаем header с правильным путем
include 'header.php';
?>

<div style="background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
    <h2>Все комментарии</h2>
    
    <?php if (empty($comments)): ?>
        <p>Комментариев пока нет</p>
    <?php else: ?>
        <table class="admin-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Автор</th>
                    <th>Пост</th>
                    <th>Комментарий</th>
                    <th>Лайки</th>
                    <th>Дата</th>
                    <th>Действия</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($comments as $comment): ?>
                    <tr>
                        <td><?php echo $comment['id']; ?></td>
                        <td><?php echo htmlspecialchars($comment['username']); ?></td>
                        <td>
                            <a href="../post.php?id=<?php echo $comment['post_id']; ?>" target="_blank">
                                <?php echo htmlspecialchars(substr($comment['post_title'], 0, 30)) . '...'; ?>
                            </a>
                        </td>
                        <td><?php echo htmlspecialchars(substr($comment['content'], 0, 50)) . '...'; ?></td>
                        <td>
                            <span style="color: #ff6b6b;">❤️ <?php echo $comment['likes_count']; ?></span>
                        </td>
                        <td><?php echo date('d.m.Y H:i', strtotime($comment['created_at'])); ?></td>
                        <td>
                            <a href="?delete=<?php echo $comment['id']; ?>" 
                               class="btn-admin btn-admin-danger" 
                               onclick="return confirm('Удалить комментарий?')">Удалить</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<?php
// Подключаем footer с правильным путем
include 'footer.php';
?>