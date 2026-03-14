<?php
require_once '../config/db.php';

// Проверка прав администратора
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header('Location: ../login.php');
    exit;
}

$page_title = 'Главная';
include 'header.php';

// Получаем статистику
$posts_count = $pdo->query("SELECT COUNT(*) FROM posts")->fetchColumn();
$comments_count = $pdo->query("SELECT COUNT(*) FROM comments")->fetchColumn();
$users_count = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();

// Последние комментарии
$latest_comments = $pdo->query("
    SELECT c.*, u.username, p.title as post_title 
    FROM comments c 
    JOIN users u ON c.user_id = u.id 
    JOIN posts p ON c.post_id = p.id 
    ORDER BY c.created_at DESC 
    LIMIT 5
")->fetchAll();
?>

<div class="dashboard-stats" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-bottom: 30px;">
    <div style="background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
        <h3 style="margin: 0 0 10px 0; color: #666;">Всего постов</h3>
        <p style="font-size: 36px; font-weight: bold; margin: 0; color: #007bff;"><?php echo $posts_count; ?></p>
    </div>
    <div style="background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
        <h3 style="margin: 0 0 10px 0; color: #666;">Всего комментариев</h3>
        <p style="font-size: 36px; font-weight: bold; margin: 0; color: #28a745;"><?php echo $comments_count; ?></p>
    </div>
    <div style="background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
        <h3 style="margin: 0 0 10px 0; color: #666;">Пользователей</h3>
        <p style="font-size: 36px; font-weight: bold; margin: 0; color: #ffc107;"><?php echo $users_count; ?></p>
    </div>
</div>

<div style="background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
    <h2 style="margin-top: 0;">Последние комментарии</h2>
    <?php if (empty($latest_comments)): ?>
        <p>Комментариев пока нет</p>
    <?php else: ?>
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Автор</th>
                    <th>Пост</th>
                    <th>Комментарий</th>
                    <th>Дата</th>
                    <th>Действия</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($latest_comments as $comment): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($comment['username']); ?></td>
                        <td><?php echo htmlspecialchars(substr($comment['post_title'], 0, 30)) . '...'; ?></td>
                        <td><?php echo htmlspecialchars(substr($comment['content'], 0, 50)) . '...'; ?></td>
                        <td><?php echo date('d.m.Y H:i', strtotime($comment['created_at'])); ?></td>
                        <td>
                            <a href="comments.php?delete=<?php echo $comment['id']; ?>" 
                               class="btn-admin btn-admin-danger" 
                               onclick="return confirm('Удалить комментарий?')">Удалить</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<?php include 'footer.php'; ?>