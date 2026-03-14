<?php
// admin/footer.php
?>
        </main>
    </div>
    
    <footer>
        <div class="container">
            <p>&copy; <?php echo date('Y'); ?> Многопользовательский блог. Админ-панель.</p>
        </div>
    </footer>
    
    <script src="../assets/js/comments.js"></script>
    <script>
        // Бургер-меню для мобильных устройств
        document.getElementById('burgerMenu')?.addEventListener('click', function() {
            document.getElementById('navMenu').classList.toggle('active');
        });
    </script>
</body>
</html>