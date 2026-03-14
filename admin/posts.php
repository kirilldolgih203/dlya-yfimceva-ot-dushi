<?php
require_once '../config/db.php';

// Проверка прав администратора
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header('Location: ../login.php');
    exit;
}

$page_title = 'Управление постами';
include 'header.php';

// Получаем все посты
$posts = $pdo->query("
    SELECT p.*, u.username, 
           (SELECT COUNT(*) FROM comments WHERE post_id = p.id) as comments_count 
    FROM posts p 
    JOIN users u ON p.user_id = u.id 
    ORDER BY p.created_at DESC
")->fetchAll();
?>

<div style="margin-bottom: 20px;">
    <a href="posts-add.php" class="btn-admin btn-admin-success">➕ Добавить новый пост</a>
</div>

<?php if (empty($posts)): ?>
    <p>Постов пока нет</p>
<?php else: ?>
    <table class="admin-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Заголовок</th>
                <th>Автор</th>
                <th>Комментариев</th>
                <th>Дата</th>
                <th>Изображение</th>
                <th>Действия</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($posts as $post): ?>
                <tr>
                    <td><?php echo $post['id']; ?></td>
                    <td>
                        <a href="../post.php?id=<?php echo $post['id']; ?>" target="_blank">
                            <?php echo htmlspecialchars($post['title']); ?>
                        </a>
                    </td>
                    <td><?php echo htmlspecialchars($post['username']); ?></td>
                    <td><?php echo $post['comments_count']; ?></td>
                    <td><?php echo date('d.m.Y', strtotime($post['created_at'])); ?></td>
                    <td>
                        <?php if ($post['image']): ?>
                            <img src="../<?php echo htmlspecialchars($post['image']); ?>" alt="" style="max-width: 50px; max-height: 50px;">
                        <?php else: ?>
                            Нет
                        <?php endif; ?>
                    </td>
                    <td>
                        <a href="posts-edit.php?id=<?php echo $post['id']; ?>" class="btn-admin">✏️ Ред.</a>
                        <a href="posts-delete.php?id=<?php echo $post['id']; ?>" class="btn-admin btn-admin-danger" onclick="return confirm('Удалить пост?')">🗑️ Удал.</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

<?php include 'footer.php'; ?>