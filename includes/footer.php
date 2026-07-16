    </main>
    
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-brand">
                    <h3>✦ <?= APP_NAME ?></h3>
                    <p>Platform blogging modern dengan PHP Native. Aman, cepat, dan responsif.</p>
                </div>
                <div class="footer-links">
                    <h4>Navigasi</h4>
                    <a href="<?= $baseUrl ?>/index.php">Beranda</a>
                    <a href="<?= $baseUrl ?>/admin/">Dashboard</a>
                </div>
                <div class="footer-links">
                    <h4>Tautan</h4>
                    <a href="<?= $baseUrl ?>/auth/login.php">Login</a>
                    <a href="<?= $baseUrl ?>/auth/register.php">Daftar</a>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; <?= date('Y') ?> <?= APP_NAME ?>. Dibuat dengan PHP Native oleh <a href="https://mohdppurwadi.eu.org/" target="_blank">Mohd Purwadi</a>.</p>
            </div>
        </div>
    </footer>

    <script src="<?= $baseUrl ?>/assets/js/script.js"></script>
</body>
</html>