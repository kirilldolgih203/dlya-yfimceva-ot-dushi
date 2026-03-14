<?php
// includes/header.php
// Если файл paths.php еще не подключен, подключаем
if (!defined('BASE_URL')) {
    require_once __DIR__ . '/../config/paths.php';
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Многопользовательский блог</title>
    <!-- Используем абсолютный путь от корня сайта -->
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/style.css">
    <!-- Альтернативный вариант: динамический путь -->
    <!-- <link rel="stylesheet" href="/blog/assets/css/style.css"> -->
    <!-- Или самый надежный вариант: -->
    <!-- <link rel="stylesheet" href="http://localhost/blog/assets/css/style.css"> -->
</head>
<body>
    <header>
        <nav class="navbar">
            <div class="nav-container">
                <a href="<?php echo BASE_URL; ?>/index.php" class="logo">Блог</a>
                <button class="burger-menu" id="burgerMenu">☰</button>
                <ul class="nav-menu" id="navMenu">
                    <li><a href="<?php echo BASE_URL; ?>/index.php">Главная</a></li>
                    <?php if(isset($_SESSION['user_id'])): ?>
                        <li><a href="#">Привет, <?php echo htmlspecialchars($_SESSION['username']); ?></a></li>
                        <?php if($_SESSION['role'] == 'admin'): ?>
                            <li><a href="<?php echo BASE_URL; ?>/admin/">Админ-панель</a></li>
                        <?php endif; ?>
                        <li><a href="<?php echo BASE_URL; ?>/logout.php">Выйти</a></li>
                    <?php else: ?>
                        <li><a href="<?php echo BASE_URL; ?>/login.php">Вход</a></li>
                        <li><a href="<?php echo BASE_URL; ?>/register.php">Регистрация</a></li>
                    <?php endif; ?>
                </ul>
            </div>
        </nav>
    </header>
    <main class="container">