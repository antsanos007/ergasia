    </main>

    <footer class="site-footer">
        <div class="container">
            <div class="columns">
                <div class="column">
                    <p class="footer-title">Δημοτική Βιβλιοθήκη</p>
                    <p>Πλατεία Πλατάνου, 145 62 Κηφισιά</p>
                    <p>Τηλ. 210 000 0000</p>
                </div>
                <div class="column">
                    <p class="footer-title">Ωράριο</p>
                    <p>Δευτέρα – Παρασκευή: 08:30 – 20:00</p>
                    <p>Σάββατο: 09:00 – 14:00</p>
                </div>
                <div class="column">
                    <p class="footer-title">Λογαριασμός</p>
                    <?php if (is_logged_in()): ?>
                        <p><a href="/prototype/dashboard.php">Dashboard</a></p>
                        <p><a href="/prototype/logout.php">Αποσύνδεση</a></p>
                    <?php else: ?>
                        <p><a href="/prototype/login.php">Σύνδεση</a></p>
                        <p><a href="/prototype/user.php">Εγγραφή μέλους</a></p>
                    <?php endif; ?>
                </div>
            </div>
            <p class="copyright">© <?= date('Y') ?> Δημοτική Βιβλιοθήκη</p>
        </div>
    </footer>

    <?php if (!empty($withMap)): ?>
        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <?php endif; ?>
    <script src="/prototype/assets/js/main.js"></script>
</body>

</html>
