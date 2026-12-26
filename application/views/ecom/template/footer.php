<footer style="background:#1B110B;color:#CDBA9C;margin-top:0;">
  <div style="height:4px;background:linear-gradient(90deg,#C8A24A,#E8CF8A,#C8A24A);"></div>
  <div class="container py-5">
    <div class="row g-4">
      <div class="col-lg-5">
        <div class="d-flex align-items-center gap-2 mb-3">
          <span class="nk-brand-icon"><i class="bi bi-cup-hot-fill"></i></span>
          <span class="nk-brand-text text-white">Ngopskuy</span>
        </div>
        <p style="max-width:26rem;font-weight:300;">
          Toko kopi untuk semua pecinta kopi. Biji pilihan, racikan segar,
          dan pelayanan yang bikin betah.
        </p>
      </div>

      <div class="col-6 col-lg-3">
        <h6 class="text-white mb-3">Jelajahi</h6>
        <ul class="list-unstyled mb-0">
          <li class="mb-2"><a href="<?= site_url('/') ?>" class="text-decoration-none" style="color:#CDBA9C;">Beranda</a></li>
          <li class="mb-2"><a href="<?= site_url('/') ?>#menu" class="text-decoration-none" style="color:#CDBA9C;">Menu Kopi</a></li>
          <li class="mb-2"><a href="<?= site_url('/') ?>#tentang" class="text-decoration-none" style="color:#CDBA9C;">Tentang Kami</a></li>
        </ul>
      </div>

      <div class="col-6 col-lg-4">
        <h6 class="text-white mb-3">Hubungi Kami</h6>
        <ul class="list-unstyled mb-0">
          <li class="mb-2"><i class="bi bi-geo-alt" style="color:#C8A24A;"></i> Jl. Kopi Mana aja No. 1</li>
          <li class="mb-2"><i class="bi bi-telephone" style="color:#C8A24A;"></i> 083863293196</li>
          <li class="mb-2"><i class="bi bi-instagram" style="color:#C8A24A;"></i> @ngopskuy</li>
        </ul>
      </div>
    </div>
    <hr style="border-color:rgba(255,255,255,.12);">
    <p class="text-center small mb-0">
      &copy; <?= date('Y') ?> Ngopskuy. Dibuat oleh Kelompok Pegawai Mas Wowok.
    </p>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>