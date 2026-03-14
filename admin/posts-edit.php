<?php
require_once '../config/db.php';

// Проверка прав администратора
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header('Location: ../login.php');
    exit;
}

$page_title = 'Редактировать пост';
include 'header.php';

$error = '';
$success = '';
$post_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Получаем данные поста
$stmt = $pdo->prepare("SELECT * FROM posts WHERE id = ?");
$stmt->execute([$post_id]);
$post = $stmt->fetch();

if (!$post) {
    header('Location: posts.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);
    $image = $post['image'];
    
    // Обработка загрузки нового изображения
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        $filename = $_FILES['image']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        
        if (in_array($ext, $allowed)) {
            if (!file_exists('../uploads')) {
                mkdir('../uploads', 0777, true);
            }
            
            $new_filename = uniqid() . '.' . $ext;
            $upload_path = '../uploads/' . $new_filename;
            
            if (move_uploaded_file($_FILES['image']['tmp_name'], $upload_path)) {
                // Удаляем старое изображение
                if ($post['image'] && file_exists('../' . $post['image'])) {
                    unlink('../' . $post['image']);
                }
                $image = 'uploads/' . $new_filename;
            }
        } else {
            $error = 'Разрешены только изображения JPG, JPEG, PNG, GIF';
        }
    }
    
    if (empty($title) || empty($content)) {
        $error = 'Заполните все поля';
    } else if (empty($error)) {
        $stmt = $pdo->prepare("UPDATE posts SET title = ?, content = ?, image = ? WHERE id = ?");
        if ($stmt->execute([$title, $content, $image, $post_id])) {
            $success = 'Пост успешно обновлен';
            // Обновляем данные поста
            $stmt = $pdo->prepare("SELECT * FROM posts WHERE id = ?");
            $stmt->execute([$post_id]);
            $post = $stmt->fetch();
        } else {
            $error = 'Ошибка при обновлении поста';
        }
    }
}
?>

<div style="background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
    <?php if ($error): ?>
        <div style="background: #f8d7da; color: #721c24; padding: 10px; margin-bottom: 20px; border-radius: 4px;">
            <?php echo htmlspecialchars($error); ?>
        </div>
    <?php endif; ?>
    
    <?php if ($success): ?>
        <div style="background: #d4edda; color: #155724; padding: 10px; margin-bottom: 20px; border-radius: 4px;">
            <?php echo htmlspecialchars($success); ?>
        </div>
    <?php endif; ?>
    
    <form method="POST" action="" enctype="multipart/form-data">
        <div class="form-group">
            <label for="title">Заголовок:</label>
            <input type="text" id="title" name="title" value="<?php echo htmlspecialchars($post['title']); ?>" required>
        </div>
        
        <div class="form-group">
            <label for="content">Текст:</label>
            <textarea id="content" name="content" rows="10" required><?php echo htmlspecialchars($post['content']); ?></textarea>
        </div>
        
        <div class="form-group">
            <label for="image">Изображение:</label>
            <?php if ($post['image']): ?>
                <div class="current-image">
                    <p>Текущее изображение:</p>
                    <img src="../<?php echo htmlspecialchars($post['image']); ?>" alt="Current">
                </div>
            <?php endif; ?>
            <input type="file" id="image" name="image" accept="image/*">
            <small>Оставьте пустым, чтобы не менять изображение</small>
        </div>
        
        <button type="submit" class="btn-admin btn-admin-success">Сохранить изменения</button>
        <a href="posts.php" class="btn-admin">Отмена</a>
    </form>
</div>

<?php include 'footer.php'; ?>