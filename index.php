<?php
require_once 'config/db.php';

// Пагинация
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 5;
$offset = ($page - 1) * $limit;

// Получаем общее количество постов
$total_posts = $pdo->query("SELECT COUNT(*) FROM posts")->fetchColumn();
$total_pages = ceil($total_posts / $limit);

// Получаем посты с количеством лайков
$stmt = $pdo->prepare("
    SELECT p.*, u.username, 
           LEFT(p.content, 200) as preview,
           (SELECT COUNT(*) FROM post_likes WHERE post_id = p.id) as likes_count
    FROM posts p 
    JOIN users u ON p.user_id = u.id 
    ORDER BY p.created_at DESC 
    LIMIT ? OFFSET ?
");
$stmt->execute([$limit, $offset]);
$posts = $stmt->fetchAll();

include 'includes/header.php';
?>

<h1>Последние посты</h1>

<div class="posts-grid">
    <?php foreach ($posts as $post): ?>
        <article class="post-card">
            <h2><a href="post.php?id=<?php echo $post['id']; ?>"><?php echo htmlspecialchars($post['title']); ?></a></h2>
            
            <?php if ($post['image']): ?>
                <img src="<?php echo htmlspecialchars($post['image']); ?>" alt="<?php echo htmlspecialchars($post['title']); ?>" class="post-image">
            <?php endif; ?>
            
            <div class="post-meta">
                <span class="author">Автор: <?php echo htmlspecialchars($post['username']); ?></span>
                <span class="date"><?php echo date('d.m.Y', strtotime($post['created_at'])); ?></span>
                <span class="likes">❤️ <?php echo $post['likes_count']; ?></span>
            </div>
            
            <div class="post-preview">
                <?php echo nl2br(htmlspecialchars($post['preview'])); ?>...
            </div>
            
            <a href="post.php?id=<?php echo $post['id']; ?>" class="read-more">Читать далее</a>
        </article>
    <?php endforeach; ?>
</div>


<?php if ($total_pages > 1): ?>
    <div class="pagination">
        <?php if ($page > 1): ?>
            <a href="?page=<?php echo $page - 1; ?>" class="prev">← Предыдущая</a>
        <?php endif; ?>
        
        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
            <a href="?page=<?php echo $i; ?>" class="<?php echo $i == $page ? 'active' : ''; ?>"><?php echo $i; ?></a>
        <?php endfor; ?>
        
        <?php if ($page < $total_pages): ?>
            <a href="?page=<?php echo $page + 1; ?>" class="next">Следующая →</a>
        <?php endif; ?>
    </div>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>