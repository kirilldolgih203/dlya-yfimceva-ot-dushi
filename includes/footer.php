<?php
// includes/footer.php
?>
    </main>
    <footer>
        <div class="container">
            <p>&copy; <?php echo date('Y'); ?> Многопользовательский блог</p>
        </div>
    </footer>
    <script src="assets/js/comments.js"></script>
    <script>
        // Бургер-меню для мобильных устройств
        document.getElementById('burgerMenu')?.addEventListener('click', function() {
            document.getElementById('navMenu').classList.toggle('active');
        });
    </script>
</body>
</html>