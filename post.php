<?php
require_once 'config/db.php';

$post_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Получаем пост
$stmt = $pdo->prepare("
    SELECT p.*, u.username 
    FROM posts p 
    JOIN users u ON p.user_id = u.id 
    WHERE p.id = ?
");
$stmt->execute([$post_id]);
$post = $stmt->fetch();

if (!$post) {
    header('HTTP/1.0 404 Not Found');
    include 'includes/header.php';
    echo '<h1>Пост не найден</h1>';
    include 'includes/footer.php';
    exit;
}

// Получаем количество лайков поста
$stmt = $pdo->prepare("SELECT COUNT(*) FROM post_likes WHERE post_id = ?");
$stmt->execute([$post_id]);
$post_likes = $stmt->fetchColumn();

// Проверяем, лайкнул ли текущий пользователь этот пост
$user_liked_post = false;
if (isset($_SESSION['user_id'])) {
    $stmt = $pdo->prepare("SELECT id FROM post_likes WHERE user_id = ? AND post_id = ?");
    $stmt->execute([$_SESSION['user_id'], $post_id]);
    $user_liked_post = $stmt->fetch() ? true : false;
}

// Получаем комментарии с количеством лайков
$stmt = $pdo->prepare("
    SELECT c.*, u.username,
           (SELECT COUNT(*) FROM comment_likes WHERE comment_id = c.id) as likes_count,
           (SELECT id FROM comment_likes WHERE user_id = ? AND comment_id = c.id) as user_liked
    FROM comments c 
    JOIN users u ON c.user_id = u.id 
    WHERE c.post_id = ? 
    ORDER BY c.created_at DESC
");
$stmt->execute([$_SESSION['user_id'] ?? 0, $post_id]);
$comments = $stmt->fetchAll();

include 'includes/header.php';
?>

<article class="full-post">
    <h1><?php echo htmlspecialchars($post['title']); ?></h1>
    
    <div class="post-meta">
        <span class="author">Автор: <?php echo htmlspecialchars($post['username']); ?></span>
        <span class="date"><?php echo date('d.m.Y H:i', strtotime($post['created_at'])); ?></span>
    </div>
    
    <?php if ($post['image']): ?>
        <img src="<?php echo htmlspecialchars($post['image']); ?>" alt="<?php echo htmlspecialchars($post['title']); ?>" class="full-post-image">
    <?php endif; ?>
    
    <div class="post-content">
        <?php echo nl2br(htmlspecialchars($post['content'])); ?>
    </div>

    <!-- Кнопка лайка для поста -->
    <div class="post-actions">
        <button class="like-btn like-post" data-type="post" data-id="<?php echo $post_id; ?>" 
                <?php echo !isset($_SESSION['user_id']) ? 'disabled' : ''; ?>>
            <span class="like-icon"><?php echo $user_liked_post ? '❤️' : '🤍'; ?></span>
            <span class="likes-count"><?php echo $post_likes; ?></span>
            <span class="like-text">Нравится</span>
        </button>
    </div>
</article>

<section class="comments-section">
    <h2>Комментарии <span class="comments-count">(<?php echo count($comments); ?>)</span></h2>
    
    <div id="comments-list" data-post-id="<?php echo $post_id; ?>">
        <?php foreach ($comments as $comment): ?>
            <div class="comment" id="comment-<?php echo $comment['id']; ?>" data-comment-id="<?php echo $comment['id']; ?>">
                <div class="comment-header">
                    <span class="comment-author"><?php echo htmlspecialchars($comment['username']); ?></span>
                    <span class="comment-date"><?php echo date('d.m.Y H:i', strtotime($comment['created_at'])); ?></span>
                </div>
                <div class="comment-content">
                    <?php echo nl2br(htmlspecialchars($comment['content'])); ?>
                </div>
                <div class="comment-actions">
                    <button class="like-btn like-comment" data-type="comment" data-id="<?php echo $comment['id']; ?>"
                            <?php echo !isset($_SESSION['user_id']) ? 'disabled' : ''; ?>>
                        <span class="like-icon"><?php echo $comment['user_liked'] ? '❤️' : '🤍'; ?></span>
                        <span class="likes-count"><?php echo $comment['likes_count']; ?></span>
                    </button>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
    
    <?php if (isset($_SESSION['user_id'])): ?>
        <form id="comment-form" class="comment-form">
            <input type="hidden" name="post_id" value="<?php echo $post_id; ?>">
            <div class="form-group">
                <label for="comment">Добавить комментарий:</label>
                <textarea id="comment" name="content" rows="3" required placeholder="Напишите ваш комментарий..."></textarea>
            </div>
            <button type="submit" class="btn">Отправить</button>
        </form>
    <?php else: ?>
        <p class="login-to-comment">Чтобы оставить комментарий, <a href="login.php">войдите</a></p>
    <?php endif; ?>
</section>

<?php include 'includes/footer.php'; ?>