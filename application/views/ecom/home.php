<style>
  .nk-section { padding: 4rem 0; }
  .nk-title { text-align: center; margin-bottom: 2.5rem; }
  .nk-title small { color: var(--nk-gold-dk); letter-spacing: 2px; text-transform: uppercase; font-weight: 600; }
  .nk-title h2 { font-size: 2.2rem; margin-top: .3rem; }

  .nk-feature { background: #fff; border: 1px solid var(--nk-milk); border-radius: 1.2rem; padding: 1.8rem; height: 100%; text-align: center; }
  .nk-feature .ico { width: 62px; height: 62px; margin: 0 auto 1rem; border-radius: 50%; background: var(--nk-milk); color: var(--nk-gold-dk); display: grid; place-items: center; font-size: 1.6rem; }
  .nk-feature h5 { font-family: 'Playfair Display', serif; }
  .nk-feature p { color: #7a6552; font-size: .9rem; margin: 0; }

  .nk-card { background: #fff; border: 0; border-radius: 1.2rem; overflow: hidden; height: 100%; box-shadow: 0 6px 18px rgba(74,47,30,.08); transition: transform .2s, box-shadow .2s; display: flex; flex-direction: column; }
  .nk-card:hover { transform: translateY(-6px); box-shadow: 0 14px 28px rgba(74,47,30,.16); }
  .nk-card-top { background: linear-gradient(135deg, var(--nk-milk), #E9D6B4); height: 150px; display:flex; align-items: center; position: relative; justify-content: center; overflow: hidden; }
  .nk-card-top img { width: 100%; height: 100%; object-fit: cover; display: block; }
  .nk-cat { position: absolute; top: 12px; left: 12px; z-index: 2;  background: var(--nk-espresso); color: var(--nk-gold); font-size: .7rem; letter-spacing: .5px; padding: .25rem .8rem; border-radius: 50rem; }
  .nk-card-body { padding: 1.2rem 1.3rem 1.4rem; display: flex; flex-direction: column; flex: 1; }
  .nk-card-body h5 { font-family: 'Playfair Display', serif; font-size: 1.15rem; margin-bottom: .3rem; }
  .nk-desc { color: #7a6552; font-size: .85rem; flex: 1; }
  .nk-price { font-weight: 700; font-size: 1.15rem; color: var(--nk-gold-dk); }
  .nk-stok { font-size: .75rem; }

  .nk-about { background: var(--nk-espresso); color: var(--nk-milk); }
  .nk-about h2 { color: #fff; }
  .nk-about .box { border: 1px solid rgba(200,162,74,.4); border-radius: 1.2rem; padding: 2rem; }
  .nk-about .box h4 { color: var(--nk-gold); }
</style>

<!-- Keunggulan -->
<section class="nk-section">
  <div class="container">
    <div class="row g-4">
      <div class="col-md-4">
        <div class="nk-feature">
          <div class="ico"><i class="bi bi-cup-straw"></i></div>
          <h5>Racikan Andalan</h5>
          <p>Resep minuman kopi yang diracik dengan takaran pas di setiap cangkir.</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="nk-feature">
          <div class="ico"><i class="bi bi-flower1"></i></div>
          <h5>Biji Pilihan</h5>
          <p>Biji kopi dipilih langsung dari petani lokal supaya rasanya khas dan segar.</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="nk-feature">
          <div class="ico"><i class="bi bi-bag-check"></i></div>
          <h5>Pesan Mudah</h5>
          <p>Pilih menu, masukkan keranjang, bayar. Tanpa antre dan tanpa ribet.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Menu kopi -->
<section class="nk-section pt-0" id="menu">
  <div class="container">
    <div class="nk-title">
      <small>Menu kami</small>
      <h2>Pilih Kopi Favoritmu</h2>
    </div>

    <?php if (empty($list_produk)) : ?>
      <div class="text-center py-5 text-muted">
        <i class="bi bi-cup fs-1"></i>
        <p class="mt-2">Menu belum tersedia. Silakan kembali lagi nanti.</p>
      </div>
    <?php else : ?>
      <div class="row g-4">
        <?php foreach ($list_produk as $value) :
          $id    = $value['id_produk'] ?? ($value['id'] ?? 0);
          $nama  = $value['pd_nama'] ?? ($value['nama'] ?? 'Menu Kopi');
          $kat   = $value['kt_nama'] ?? 'Kopi';
          $harga = (float) ($value['harga'] ?? 0);
          $stok  = (int) ($value['stok'] ?? 0);
          $desk  = strip_tags($value['deskripsi'] ?? '');
          if (strlen($desk) > 70) { $desk = substr($desk, 0, 70) . '...'; }
        ?>
          <div class="col-6 col-md-4 col-lg-3">
            <div class="nk-card">
                <?php
                  $gambar = isset($gambar_model) ? $gambar_model->get_by_produk_id($id) : [];
                  $foto   = !empty($gambar[0]['nama_gambar']) ? $gambar[0]['nama_gambar'] : '';
                ?>
              <div class="nk-card-top">
                <span class="nk-cat"><?= htmlspecialchars($kat) ?></span>
                <?php if ($foto) : ?>
                  <img src="<?= base_url('uploads/produk/' . $foto) ?>" alt="<?= htmlspecialchars($nama) ?>" class="nk-card-img">
                <?php else : ?>
                  <i class="bi bi-cup-hot"></i>
                <?php endif; ?>
              </div>
              <div class="nk-card-body">
                <h5><?= htmlspecialchars($nama) ?></h5>
                <div class="nk-desc"><?= htmlspecialchars($desk) ?></div>
                <div class="d-flex justify-content-between align-items-center mt-3">
                  <span class="nk-price">Rp <?= number_format($harga, 0, ',', '.') ?></span>
                  <?php if ($stok > 0) : ?>
                    <span class="nk-stok text-success"><i class="bi bi-check-circle"></i> Tersedia</span>
                  <?php else : ?>
                    <span class="nk-stok text-danger"><i class="bi bi-x-circle"></i> Habis</span>
                  <?php endif; ?>
                </div>
                <a href="<?= site_url('produk_controller/detail/' . $id) ?>" class="btn btn-nk w-100 mt-3">
                  Lihat Detail
                </a>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>

<!-- Tentang -->
<section class="nk-section nk-about" id="tentang">
  <div class="container">
    <div class="row g-4 align-items-center">
      <div class="col-lg-6">
        <small style="color:var(--nk-gold);letter-spacing:2px;text-transform:uppercase;">Tentang Ngopskuy</small>
        <h2 class="mt-2">Dari satu cangkir, lahir seribu obrolan.</h2>
        <p style="color:#D9C9AC;font-weight:300;">
          Ngopskuy adalah toko kopi untuk siapa saja yang suka kopi. Kami percaya
          secangkir kopi yang enak bisa membuat pagi lebih semangat, tugas lebih lancar,
          dan obrolan lebih hangat.
        </p>
      </div>
      <div class="col-lg-6">
        <div class="box">
          <h4 class="nk-serif">Kenapa pilih kami?</h4>
          <ul class="list-unstyled mb-0 mt-3" style="color:#E6D8C0;">
            <li class="mb-2"><i class="bi bi-check2-circle text-warning"></i> Harga bersahabat untuk semua kalangan</li>
            <li class="mb-2"><i class="bi bi-check2-circle text-warning"></i> Bahan segar dan diracik setiap hari</li>
            <li><i class="bi bi-check2-circle text-warning"></i> Pesan online, ambil atau antar</li>
          </ul>
        </div>
      </div>
    </div>
  </div>
</section>