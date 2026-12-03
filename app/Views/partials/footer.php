<footer class="site-footer" id="bantuan">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-5">
                <a class="brand d-inline-flex align-items-center gap-2 mb-3" href="<?= base_url('/') ?>">
                    <span class="brand-icon"><i class="bi bi-ticket-perforated-fill"></i></span>
                    <span>TIKETIN</span>
                </a>
                <p class="footer-text mb-0">
                    Platform pemesanan tiket online untuk seminar, konser, festival, dan kegiatan komunitas.
                </p>
            </div>

            <div class="col-6 col-lg-3">
                <h2 class="footer-title">Jelajahi</h2>
                <ul class="list-unstyled footer-links">
                    <li><a href="<?= base_url('events') ?>">Semua event</a></li>
                    <li><a href="<?= base_url('/#cara-beli') ?>">Cara beli tiket</a></li>
                    <li><a href="<?= base_url('login') ?>">Masuk</a></li>
                    <li><a href="<?= base_url('register') ?>">Daftar</a></li>
                </ul>
            </div>

            <div class="col-6 col-lg-4">
                <h2 class="footer-title">Bantuan</h2>
                <ul class="list-unstyled footer-links">
                    <li><i class="bi bi-envelope me-2"></i>bantuan@tiketin.test</li>
                    <li><i class="bi bi-clock me-2"></i>Senin sampai Jumat, 09.00 sampai 17.00 WIB</li>
                </ul>
            </div>
        </div>

        <hr class="footer-rule">
        <p class="footer-text small mb-0">&copy; <?= date('Y') ?> TIKETIN. Semua hak dilindungi.</p>
    </div>
</footer>
