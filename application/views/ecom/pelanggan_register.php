<style>
    .nk-reg-wrap {
        padding: 4rem 0;
        background: linear-gradient(180deg, var(--nk-milk) 0%, #fff 100%);
        min-height: 75vh;
        display: flex;
        align-items: center;
    }
    .nk-reg-card {
    background: #fff;
    border-radius: 1.2rem;
    overflow: hidden;
    box-shadow: 0 12px 32px rgba(74, 47, 30, .12);
    border: 1px solid rgba(200, 162, 74, .2);
    }
    .nk-reg-side {
        background: var(--nk-espresso);
        color: var(--nk-milk);
        padding: 2.5rem;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }
    .nk-reg-side small {
        color: var(--nk-gold);
        letter-spacing: 2px;
        text-transform: uppercase;
        font-weight: 600;
    }
    .nk-reg-side h2 {
        font-family: 'Playfair Display', serif;
        color: #fff;
        margin-top: .5rem;
    }
    .nk-reg-body {
        padding: 2.5rem;
    }
    .nk-reg-body h3 {
        font-family: 'Playfair Display', serif;
        color: var(--nk-espresso);
        margin-bottom: .3rem;
    }
    .nk-reg-breadcrumb {
        font-size: .85rem;
        color: #7a6552;
        margin-bottom: 1.5rem;
    }
    .nk-reg-breadcrumb a {
        color: var(--nk-gold-dk);
        text-decoration: none;
        font-weight: 500;
    }
    .nk-reg-card .form-control {
        border-radius: .8rem;
        border: 1px solid #dfd3c3;
        padding: .75rem 1rem;
    }
    .nk-reg-card .form-control:focus {
        border-color: var(--nk-gold);
        box-shadow: 0 0 0 .2rem rgba(200, 162, 74, .2);
    }
    .btn-nk-gold {
        background: var(--nk-gold);
        color: var(--nk-espresso);
        font-weight: 600;
        border: none;
        border-radius: .8rem;
        padding: .75rem 1.2rem;
        transition: all .2s;
    }
    .btn-nk-gold:hover {
        background: var(--nk-gold-dk);
        color: #fff;
    }
    .btn-nk-outline {
        background: transparent;
        color: var(--nk-espresso);
        border: 1.5px solid var(--nk-espresso);
        font-weight: 600;
        border-radius: .8rem;
        padding: .75rem 1.2rem;
        transition: all .2s;
    }
    .btn-nk-outline:hover {
        background: var(--nk-espresso);
        color: var(--nk-milk);
    }
</style>
<section class="nk-reg-wrap">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-10">
        <div class="nk-reg-card">
          <!-- Header -->
          <div class="nk-reg-header">
            <small>Bergabung Bersama Kami</small>
            <h2>Buat Akun Ngopskuy</h2>
            <div class="nk-reg-breadcrumb">
              <a href="<?= base_url() ?>">Home</a> / Register
            </div>
          </div>

          <!-- Body -->
          <div class="nk-reg-body">
            <?php if ($this->session->flashdata('message')) : ?>
              <div class="mb-4">
                <?= $this->session->flashdata('message') ?>
              </div>
            <?php endif; ?>

            <form action="" method="POST" id="formReg">
              <div class="row g-4">
                <!-- Kolom Kiri -->
                <div class="col-md-6">
                  <div class="nk-section-label">
                    <i class="bi bi-person me-1"></i> Data Diri & Kontak
                  </div>
                  <div class="form-floating mb-3">
                    <input type="text" name="nama" class="form-control" id="nama" placeholder="Nama Lengkap" required>
                    <label for="nama">Nama Lengkap</label>
                  </div>
                  <div class="form-floating mb-3">
                    <input type="number" name="nopon" class="form-control" id="nopon" placeholder="No Telpon" required>
                    <label for="nopon">No Telepon</label>
                  </div>
                  <div class="form-floating mb-3">
                    <input type="text" name="alamat" class="form-control" id="alamat" placeholder="Alamat Jalan" required>
                    <label for="alamat">Alamat Jalan</label>
                  </div>
                  <div class="form-floating">
                    <input type="text" name="kota" class="form-control" id="kota" placeholder="Kota" required>
                    <label for="kota">Kota</label>
                  </div>
                </div>

                <!-- Kolom Kanan -->
                <div class="col-md-6">
                  <div class="nk-section-label">
                    <i class="bi bi-shield-lock me-1"></i> Wilayah & Akun Login
                  </div>
                  <div class="form-floating mb-3">
                    <input type="number" name="kodepos" class="form-control" id="kodepos" placeholder="Kode Pos" required>
                    <label for="kodepos">Kode Pos</label>
                  </div>
                  <div class="form-floating mb-3">
                    <input type="text" name="provinsi" class="form-control" id="provinsi" placeholder="Provinsi" required>
                    <label for="provinsi">Provinsi</label>
                  </div>
                  <div class="form-floating mb-3">
                    <input type="email" name="email" class="form-control" id="email" placeholder="nama@email.com" required>
                    <label for="email">Alamat Email</label>
                  </div>
                  <div class="form-floating">
                    <input type="password" name="password" class="form-control" id="password" placeholder="Password" required>
                    <label for="password">Password</label>
                  </div>
                </div>
              </div>

              <div class="row g-3 mt-4 pt-3 border-top">
                <div class="col-md-6">
                  <button class="w-100 btn btn-nk-gold" type="submit">
                    <i class="bi bi-person-plus me-1"></i> Daftar Akun
                  </button>
                </div>
                <div class="col-md-6">
                  <a href="<?= base_url('login') ?>" class="w-100 btn btn-nk-outline">
                    Sudah punya akun? Login
                  </a>
                </div>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>