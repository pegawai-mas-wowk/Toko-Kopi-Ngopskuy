<style>
    .nk-auth-wrap {
        padding: 4rem 0;
        background: linear-gradient(180deg, var(--nk-milk) 0%, #fff 100%);
        min-height: 75vh;
        display: flex;
        align-items: center;
    }
    .nk-auth-card {
    background: #fff;
    border-radius: 1.2rem;
    overflow: hidden;
    box-shadow: 0 12px 32px rgba(74, 47, 30, .12);
    border: 1px solid rgba(200, 162, 74, .2);
    }
    .nk-auth-side {
        background: var(--nk-espresso);
        color: var(--nk-milk);
        padding: 2.5rem;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }
    .nk-auth-side small {
        color: var(--nk-gold);
        letter-spacing: 2px;
        text-transform: uppercase;
        font-weight: 600;
    }
    .nk-auth-side h2 {
        font-family: 'Playfair Display', serif;
        color: #fff;
        margin-top: .5rem;
    }
    .nk-auth-body {
        padding: 2.5rem;
    }
    .nk-auth-body h3 {
        font-family: 'Playfair Display', serif;
        color: var(--nk-espresso);
        margin-bottom: .3rem;
    }
    .nk-auth-breadcrumb {
        font-size: .85rem;
        color: #7a6552;
        margin-bottom: 1.5rem;
    }
    .nk-auth-breadcrumb a {
        color: var(--nk-gold-dk);
        text-decoration: none;
        font-weight: 500;
    }
    .nk-auth-card .form-control {
        border-radius: .8rem;
        border: 1px solid #dfd3c3;
        padding: .75rem 1rem;
    }
    .nk-auth-card .form-control:focus {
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
<section class= "nk-auth-wrap">
    <div class= "container">
        <div class= "row justify-content-center">
            <div class= "col-lg-9">
                <div class= "nk-auth-card">
                    <div class= "row g-0">
                        <!-- sebelah kiri tema kopi -->
                         <div class= "col-md-5 nk-auth-side d-none d-md-flex">
                            <small>Selamat datang kembali</small>
                            <h2>Sudah Ngopskuyyy kah Kamu hari ini?</h2>
                            <p class="mt-3 mb-0" style="color: #D9C9AC; font-size: .92rem;">
                                Masuk ke akun Ngopskuy untuk melanjutkan transaksi kamu
                            </p>
                            <div class= "mt-4">
                                <i class= "bi bi-cup-hot" style= "font-size: 3rem; color: var(--nk-gold);"></i>
                            </div>
                         </div>

                         <!-- Sebelah kanan form login-->
                         <div class= col-md-7 nk-auth-body>
                            <h3>Masukkan Akun Kamu</h3>
                            <div class= "nk-auth-breadcrumb">
                                <a href="<?= base_url() ?>">Home</a> / Login
                            </div>
                         
                         
                         <?php if ($this->session->flashdata('message')) : ?>
                            <div class="mb-3">
                                <?= $this->session->flashdata('message') ?>
                            </div>
                        <?php endif; ?>

                        <form id="form_login" method="POST">
                            <div class="form-floating md-3">
                                <input type="email" class="form-control" id="email" name="email" placeholder="nama@contoh.com" required>
                                <label for="email">Alamat Email</label>
                            </div>

                            <div class="form-floating md-3">
                                <input type="password" class="form-control" id="password" name="password" placeholder="password" required>
                                <label for="password">Password</label>
                            </div>

                            <div class="form-check mb-4">
                                <input class="form-check-input" type="checkbox" value= "remember-me" id="rememberMe">
                                <label class="form-check-label text-muted" for="rememberMe" style="font-size: .9rem;">Remember Me</label>
                            </div>

                            <button form="form_login" class="w-100 btn btn-nk-gold mb-3" type="submit">
                                <i class="bi bi-box-arrow-in-right me-1"></i> Login
                            </button>

                            <div class="text-center my-2 text-muted" style="font-size: .85rem;">
                                Belum punya akun?
                            </div>

                            <a href="<?= base_url('register') ?>" class="w-100 btn btn-nk-outline">
                            Daftar Sekarang
                            </a>
                        </div>

                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
</section>