<?php
// admin/header.php
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Админ-панель - Многопользовательский блог</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <header>
        <nav class="navbar">
            <div class="nav-container">
                <a href="../index.php" class="logo">Блог</a>
                <button class="burger-menu" id="burgerMenu">☰</button>
                <ul class="nav-menu" id="navMenu">
                    <li><a href="../index.php">На сайт</a></li>
                    <li><a href="#">Привет, <?php echo htmlspecialchars($_SESSION['username']); ?></a></li>
                    <li><a href="../logout.php">Выйти</a></li>
                </ul>
            </div>
        </nav>
    </header>

    <div class="admin-container">
        <!-- Панель навигации по разделам -->
        <div class="admin-sections">
            <a href="index.php" class="admin-section-btn <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>">
                📊 Главная
            </a>
            <a href="posts.php" class="admin-section-btn <?php echo strpos($_SERVER['PHP_SELF'], 'posts') !== false ? 'active' : ''; ?>">
                📝 Посты
            </a>
            <a href="comments.php" class="admin-section-btn <?php echo basename($_SERVER['PHP_SELF']) == 'comments.php' ? 'active' : ''; ?>">
                💬 Комментарии
            </a>
        </div>
        
        <main class="admin-main">