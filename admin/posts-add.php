<?php
require_once '../config/db.php';

// Проверка прав администратора
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header('Location: ../login.php');
    exit;
}

$page_title = 'Добавить пост';
include 'header.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);
    $image = '';
    
    // Обработка загрузки изображения
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        $filename = $_FILES['image']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        $file_size = $_FILES['image']['size'];
        
        // Проверка размера файла (максимум 5MB)
        if ($file_size > 5 * 1024 * 1024) {
            $error = 'Файл слишком большой. Максимальный размер 5MB';
        } elseif (in_array($ext, $allowed)) {
            // Создаем папку uploads если её нет
            $upload_dir = '../uploads/';
            if (!file_exists($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }
            
            $new_filename = uniqid() . '.' . $ext;
            $upload_path = $upload_dir . $new_filename;
            
            if (move_uploaded_file($_FILES['image']['tmp_name'], $upload_path)) {
                $image = 'uploads/' . $new_filename;
            } else {
                $error = 'Ошибка при загрузке файла';
            }
        } else {
            $error = 'Разрешены только изображения JPG, JPEG, PNG, GIF';
        }
    }
    
    if (empty($title)) {
        $error = 'Введите заголовок поста';
    } elseif (empty($content)) {
        $error = 'Введите текст поста';
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO posts (title, content, image, user_id, created_at) VALUES (?, ?, ?, ?, NOW())");
            if ($stmt->execute([$title, $content, $image, $_SESSION['user_id']])) {
                $success = 'Пост успешно добавлен';
                // Очищаем форму
                $title = $content = '';
            } else {
                $error = 'Ошибка при добавлении поста';
            }
        } catch (PDOException $e) {
            $error = 'Ошибка базы данных: ' . $e->getMessage();
        }
    }
}
?>

<div class="admin-header">
    <h1>Добавить новый пост</h1>
    <a href="posts.php" class="btn-admin btn-admin-primary">← Назад к списку</a>
</div>

<?php if ($error): ?>
    <div style="background: #f8d7da; color: #721c24; padding: 15px; margin-bottom: 20px; border-radius: 4px; border: 1px solid #f5c6cb;">
        <?php echo htmlspecialchars($error); ?>
    </div>
<?php endif; ?>

<?php if ($success): ?>
    <div style="background: #d4edda; color: #155724; padding: 15px; margin-bottom: 20px; border-radius: 4px; border: 1px solid #c3e6cb;">
        <?php echo htmlspecialchars($success); ?>
    </div>
<?php endif; ?>

<div style="background: #fff; padding: 25px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
    <form method="POST" action="" enctype="multipart/form-data">
        <div style="margin-bottom: 20px;">
            <label for="title" style="display: block; margin-bottom: 8px; font-weight: bold; color: #333;">Заголовок:</label>
            <input type="text" id="title" name="title" value="<?php echo isset($title) ? htmlspecialchars($title) : ''; ?>" required
                   style="width: 100%; padding: 10px; border: 2px solid #e0e0e0; border-radius: 4px; font-size: 16px;">
        </div>
        
        <div style="margin-bottom: 20px;">
            <label for="content" style="display: block; margin-bottom: 8px; font-weight: bold; color: #333;">Текст:</label>
            <textarea id="content" name="content" rows="12" required
                      style="width: 100%; padding: 10px; border: 2px solid #e0e0e0; border-radius: 4px; font-size: 16px; resize: vertical;"><?php echo isset($content) ? htmlspecialchars($content) : ''; ?></textarea>
        </div>
        
        <div style="margin-bottom: 20px;">
            <label for="image" style="display: block; margin-bottom: 8px; font-weight: bold; color: #333;">Изображение (необязательно):</label>
            <input type="file" id="image" name="image" accept="image/*"
                   style="width: 100%; padding: 10px; background: #f8f9fa; border: 2px dashed #007bff; border-radius: 4px;">
            <small style="display: block; margin-top: 5px; color: #6c757d;">Допустимые форматы: JPG, JPEG, PNG, GIF. Максимальный размер: 5MB</small>
        </div>
        
        <div style="display: flex; gap: 10px;">
            <button type="submit" style="padding: 12px 25px; background: #28a745; color: #fff; border: none; border-radius: 4px; font-size: 16px; cursor: pointer;">
                Сохранить пост
            </button>
            <a href="posts.php" style="padding: 12px 25px; background: #6c757d; color: #fff; text-decoration: none; border-radius: 4px; font-size: 16px;">
                Отмена
            </a>
        </div>
    </form>
</div>

<?php include 'footer.php'; ?>