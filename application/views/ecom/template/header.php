<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Ngopskuy | Kopi untuk Setiap Obrolan</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

  <style>
    :root {
      --nk-espresso: #2B1B12;
      --nk-roast:    #4A2F1E;
      --nk-gold:     #C8A24A;
      --nk-gold-dk:  #A8842F;
      --nk-cream:    #FBF6EC;
      --nk-milk:     #F3E9D8;
    }
    body { font-family: 'Poppins', sans-serif; background: var(--nk-cream); color: var(--nk-espresso); }
    h1, h2, h3, h4, .nk-serif { font-family: 'Playfair Display', serif; }

    .nk-topbar { background: var(--nk-espresso); color: var(--nk-milk); font-size: .8rem; text-align: center; padding: .45rem 1rem; letter-spacing: .3px; }
    .nk-topbar b { color: var(--nk-gold); }

    .nk-nav { background: var(--nk-cream); border-bottom: 1px solid var(--nk-milk); position: sticky; top: 0; z-index: 1030; }
    .nk-brand { display: flex; align-items: center; gap: .6rem; text-decoration: none; color: var(--nk-espresso); }
    .nk-brand-icon { width: 40px; height: 40px; border-radius: 50%; background: var(--nk-gold); color: #fff; display: grid; place-items: center; font-size: 1.2rem; }
    .nk-brand-text { font-family: 'Playfair Display', serif; font-weight: 700; font-size: 1.45rem; letter-spacing: .5px; }
    .nk-link { color: var(--nk-roast) !important; font-weight: 500; padding: .5rem 1rem !important; border-radius: 50rem; }
    .nk-link:hover { background: var(--nk-milk); color: var(--nk-espresso) !important; }

    .btn-nk { background: var(--nk-gold); border: 2px solid var(--nk-gold); color: var(--nk-espresso); font-weight: 600; border-radius: 50rem; padding: .45rem 1.3rem; }
    .btn-nk:hover { background: var(--nk-gold-dk); border-color: var(--nk-gold-dk); color: #fff; }
    .btn-nk-outline { border: 2px solid var(--nk-roast); color: var(--nk-roast); font-weight: 600; border-radius: 50rem; padding: .45rem 1.3rem; background: transparent; }
    .btn-nk-outline:hover { background: var(--nk-roast); color: #fff; }
  </style>
</head>
<body>

<div class="nk-topbar">
  <i class="bi bi-cup-hot"></i> Biji pilihan, diseduh segar setiap hari &nbsp;•&nbsp; <b>Ngopskuy</b> siap menemani obrolanmu
</div>

<nav class="navbar navbar-expand-lg nk-nav">
  <div class="container">
    <a class="nk-brand" href="<?= site_url('/') ?>">
      <span class="nk-brand-icon"><i class="bi bi-cup-hot-fill"></i></span>
      <span class="nk-brand-text">Ngopskuy</span>
    </a>

    <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#menuNk">
      <i class="bi bi-list fs-2"></i>
    </button>

    <div class="collapse navbar-collapse" id="menuNk">
      <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link nk-link" href="<?= site_url('/') ?>">Beranda</a></li>
        <li class="nav-item"><a class="nav-link nk-link" href="<?= site_url('/') ?>#menu">Menu Kopi</a></li>
        <li class="nav-item"><a class="nav-link nk-link" href="<?= site_url('/') ?>#tentang">Tentang Kami</a></li>
      </ul>

      <div class="d-flex gap-2 align-items-center">
        <a href="<?= site_url('keranjang_controller') ?>" class="btn btn-nk-outline">
          <i class="bi bi-bag"></i> Keranjang
        </a>
        <?php if ($this->session->userdata('pelanggan_login')) : ?>
          <a href="<?= site_url('pelanggan_controller/profil') ?>" class="btn btn-nk">
            <i class="bi bi-person-circle"></i> Akun
          </a>
        <?php else : ?>
          <a href="<?= site_url('pelanggan_controller/login') ?>" class="btn btn-nk">
            <i class="bi bi-box-arrow-in-right"></i> Masuk
          </a>
        <?php endif; ?>
      </div>
    </div>
  </div>
</nav>