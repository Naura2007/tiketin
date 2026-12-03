<?php $isHome = uri_string() === ''; ?>
<header class="site-header">
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand brand" href="<?= base_url('/') ?>">
                <span class="brand-icon"><i class="bi bi-ticket-perforated-fill"></i></span>
                <span>TIKETIN</span>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                    data-bs-target="#mainNav" aria-controls="mainNav"
                    aria-expanded="false" aria-label="Buka menu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav mx-lg-auto gap-lg-1">
                    <li class="nav-item">
                        <a class="nav-link <?= $isHome ? 'active' : '' ?>" href="<?= base_url('/') ?>">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= base_url('events') ?>">Event</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button"
                           data-bs-toggle="dropdown" aria-expanded="false">Kategori</a>
                        <ul class="dropdown-menu">
                            <?php foreach (($categories ?? []) as $key => $label): ?>
                                <li>
                                    <a class="dropdown-item" href="<?= base_url('events?category=' . $key) ?>">
                                        <?= esc($label) ?>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= base_url('/#cara-beli') ?>">Cara Beli</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= base_url('/#bantuan') ?>">Bantuan</a>
                    </li>
                </ul>

                <div class="d-flex gap-2 mt-3 mt-lg-0">
                    <a href="<?= base_url('login') ?>" class="btn btn-outline-light btn-sm px-3">Masuk</a>
                    <a href="<?= base_url('register') ?>" class="btn btn-accent btn-sm px-3">Daftar</a>
                </div>
            </div>
        </div>
    </nav>
</header>
