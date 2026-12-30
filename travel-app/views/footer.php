    <footer class="bottom" id="contact">
        <div class="wrap">
            <div class="foot-grid">
                <section>
                    <a class="brand" href="<?= $showForm ? "index.php#home" : "#home" ?>">◈ TravelGo</a>
                    <p>Tour packages in Bangladesh and abroad.</p>
                </section>

                <section>
                    <h2>Explore</h2>
                    <ul>
                        <li><a href="<?= $showForm ? "index.php#bangladesh" : "#bangladesh" ?>">Bangladesh packages</a></li>
                        <li><a href="<?= $showForm ? "index.php#international" : "#international" ?>">International packages</a></li>
                    </ul>
                </section>

                <section>
                    <h2>Contact</h2>
                    <p>Dhaka, Bangladesh</p>
                    <a href="mailto:hello@shoreline.example">hello@shoreline.example</a>
                </section>
            </div>

            <small>Booking prototype. Contact details and prices are examples.</small>

        
        </div>
    </footer>

    <?php if (empty($verificationPage)): ?>
        <script src="assets/tour.js?v=25"></script>
        <script src="assets/search.js?v=25"></script>
    <?php endif; ?>
</body>
</html>
