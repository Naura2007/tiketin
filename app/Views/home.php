<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<!-- ============ HERO ============ -->
<section class="hero">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <h1 class="hero-title">
                    Temukan, Pesan, dan Nikmati Berbagai
                    <span class="text-accent">Event</span> Favoritmu
                </h1>
                <p class="hero-lead">
                    Konser, seminar, workshop, festival, olahraga, dan berbagai acara menarik lainnya.
                    Lebih mudah, aman, dan 100% online di TIKETIN.
                </p>

                <div class="d-flex flex-wrap gap-3 mb-4">
                    <a href="<?= base_url('events') ?>" class="btn btn-accent btn-lg px-4">
                        <i class="bi bi-search me-2"></i>Cari Event Sekarang
                    </a>
                    <a href="#cara-beli" class="btn btn-outline-light btn-lg px-4">Cara Beli Tiket</a>
                </div>
            </div>

            <div class="col-lg-6">
                <?php if (is_file(FCPATH . 'assets/img/hero.png')): ?>
                    <img src="<?= base_url('assets/img/hero.png') ?>" alt="Pengguna TIKETIN memegang e-ticket"
                         class="img-fluid hero-photo">
                <?php else: ?>
                    <!-- Ilustrasi CSS. Taruh gambar di public/assets/img/hero.png untuk menggantinya. -->
                    <div class="hero-visual" aria-hidden="true">
                        <div class="glow"></div>
                        <div class="ticket-card ticket-left">
                            <span class="tc-label">Music Fest</span>
                            <strong>2026</strong>
                            <i class="bi bi-music-note-beamed"></i>
                        </div>
                        <div class="phone">
                            <div class="phone-top"></div>
                            <div class="phone-body">
                                <small>E-Ticket</small>
                                <i class="bi bi-qr-code"></i>
                                <span class="phone-code">TIX-8F2A91C4D7</span>
                            </div>
                        </div>
                        <div class="ticket-card ticket-right">
                            <span class="tc-label">Tech Conf</span>
                            <strong>2026</strong>
                            <i class="bi bi-cpu"></i>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="feature-strip">
            <?php foreach ($features as $f): ?>
                <div class="feature-item">
                    <span class="feature-icon"><i class="bi <?= esc($f['icon'], 'attr') ?>"></i></span>
                    <div>
                        <strong><?= esc($f['title']) ?></strong>
                        <small><?= esc($f['text']) ?></small>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ============ EVENT POPULER ============ -->
<section class="section" id="event-populer">
    <div class="container">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
            <h2 class="section-title mb-0">Event Populer</h2>
            <a href="<?= base_url('events') ?>" class="link-more">Lihat Semua Event <i class="bi bi-arrow-right"></i></a>
        </div>

        <div class="chip-row" role="tablist" aria-label="Filter kategori event">
            <button type="button" class="chip active" data-filter="all">Semua Event</button>
            <?php foreach ($categories as $key => $label): ?>
                <button type="button" class="chip" data-filter="<?= esc($key, 'attr') ?>"><?= esc($label) ?></button>
            <?php endforeach; ?>
        </div>

        <div class="row g-4" id="eventGrid">
            <?php foreach ($events as $e): ?>
                <?php
                    $img = $e['image'] && is_file(FCPATH . 'assets/img/events/' . $e['image'])
                        ? base_url('assets/img/events/' . $e['image']) : null;
                ?>
                <div class="col-sm-6 col-lg-3 event-col" data-cat="<?= esc($e['cat'], 'attr') ?>">
                    <article class="event-card">
                        <div class="poster poster-<?= esc($e['theme'], 'attr') ?>"
                             <?= $img ? 'style="background-image:url(' . esc($img, 'attr') . ')"' : '' ?>>
                            <?php if ($e['badge']): ?>
                                <span class="poster-badge"><?= esc($e['badge']) ?></span>
                            <?php endif; ?>
                            <?php if (! $img): ?>
                                <i class="bi <?= esc($e['icon'], 'attr') ?> poster-icon"></i>
                            <?php endif; ?>
                        </div>

                        <div class="event-body">
                            <h3 class="event-name"><?= esc($e['name']) ?></h3>
                            <p class="event-meta"><i class="bi bi-calendar-event"></i><?= esc($e['date']) ?></p>
                            <p class="event-meta"><i class="bi bi-geo-alt"></i><?= esc($e['venue']) ?></p>

                            <div class="event-foot">
                                <div>
                                    <small class="text-muted d-block">Mulai dari</small>
                                    <span class="event-price">Rp <?= number_format($e['price'], 0, ',', '.') ?></span>
                                </div>
                                <a href="<?= base_url('events') ?>" class="btn btn-primary btn-sm px-3">Beli Tiket</a>
                            </div>
                        </div>
                    </article>
                </div>
            <?php endforeach; ?>
        </div>

        <p class="empty-state d-none" id="emptyState">
            Belum ada event di kategori ini. Coba pilih kategori lain.
        </p>
    </div>
</section>

<!-- ============ CARA BELI ============ -->
<section class="section section-white" id="cara-beli">
    <div class="container">
        <h2 class="section-title text-center mb-1">Cara Beli Tiket</h2>
        <p class="text-center text-muted mb-5">Empat langkah dari mencari acara sampai masuk ke venue.</p>

        <div class="row g-4">
            <?php foreach ($steps as $i => $s): ?>
                <div class="col-sm-6 col-lg-3">
                    <div class="step">
                        <span class="step-icon"><i class="bi <?= esc($s['icon'], 'attr') ?>"></i></span>
                        <h3 class="step-title"><?= $i + 1 ?>. <?= esc($s['title']) ?></h3>
                        <p class="mb-0 text-muted"><?= esc($s['text']) ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?= $this->endSection() ?>
