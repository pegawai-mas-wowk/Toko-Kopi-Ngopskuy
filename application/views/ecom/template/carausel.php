<style>
  .nk-hero {
    background: radial-gradient(circle at 80% 20%, #6B4429 0%, #2B1B12 60%);
    color: var(--nk-milk);
    padding: 4.5rem 0 5rem;
    position: relative;
    overflow: hidden;
  }
  .nk-hero::after {
    content: ""; position: absolute; left: 0; right: 0; bottom: 0; height: 6px;
    background: linear-gradient(90deg, var(--nk-gold), #E8CF8A, var(--nk-gold));
  }
  .nk-badge {
    display: inline-block; background: rgba(200,162,74,.18); color: var(--nk-gold);
    border: 1px solid rgba(200,162,74,.5); border-radius: 50rem;
    padding: .3rem 1rem; font-size: .8rem; letter-spacing: 1px; text-transform: uppercase;
  }
  .nk-hero h1 { font-size: clamp(2.2rem, 5vw, 3.6rem); line-height: 1.15; color: #fff; margin: 1.2rem 0; }
  .nk-hero h1 span { color: var(--nk-gold); font-style: italic; }
  .nk-hero p.lead { color: #E6D8C0; max-width: 34rem; font-weight: 300; }

  .nk-stats { display: flex; gap: 2rem; margin-top: 2.2rem; flex-wrap: wrap; }
  .nk-stats b { display: block; font-family: 'Playfair Display', serif; font-size: 1.5rem; color: var(--nk-gold); }
  .nk-stats small { color: #CDBA9C; }

  .nk-cup-wrap { position: relative; width: 300px; height: 300px; margin: 0 auto; }
  .nk-cup-circle {
    width: 100%; height: 100%; border-radius: 50%;
    background: conic-gradient(from 200deg, #C8A24A, #8A5A2B, #C8A24A);
    display: grid; place-items: center;
    box-shadow: 0 0 0 14px rgba(200,162,74,.12), 0 0 0 30px rgba(200,162,74,.06);
  }
  .nk-cup-circle i { font-size: 8rem; color: var(--nk-espresso); }
  .nk-chip {
    position: absolute; background: var(--nk-cream); color: var(--nk-espresso);
    border-radius: 50rem; padding: .45rem 1rem; font-size: .8rem; font-weight: 600;
    box-shadow: 0 8px 20px rgba(0,0,0,.25);
  }
  .nk-chip i { color: var(--nk-gold-dk); }
  .nk-chip.c1 { top: 10px; left: -30px; }
  .nk-chip.c2 { bottom: 30px; right: -40px; }
</style>

<section class="nk-hero">
  <div class="container">
    <div class="row align-items-center g-5">
      <div class="col-lg-7">
        <span class="nk-badge"><i class="bi bi-cup-hot"></i> Toko kopi</span>
        <h1>Ngopi dulu, <span>biar nggak ngantuk.</span></h1>
        <p class="lead">
          Di Ngopskuy ada kopi panas, kopi dingin, sama biji kopi buat diseduh di rumah.
          Pilih aja yang kamu suka, pesan, beres.
        </p>
        <div class="d-flex flex-wrap gap-3 mt-4">
          <a href="#menu" class="btn btn-nk btn-lg">Lihat Menu</a>
          <a href="#tentang" class="btn btn-outline-light btn-lg rounded-pill px-4">Tentang Kami</a>
        </div>
        <div class="nk-stats">
          <div><b>Mulai 12rb</b><small>Harga pas di kantong</small></div>
          <div><b>Panas / Dingin</b><small>Bebas pilih</small></div>
          <div><b>Pesan online</b><small>Dari rumah juga bisa</small></div>
        </div>
      </div>

      <div class="col-lg-5 d-none d-lg-block">
        <div class="nk-cup-wrap">
          <div class="nk-cup-circle"><i class="bi bi-cup-hot-fill"></i></div>
          <span class="nk-chip c1"><i class="bi bi-geo-alt-fill"></i> Kopi lokal</span>
          <span class="nk-chip c2"><i class="bi bi-star-fill"></i> Paling laris</span>
        </div>
      </div>
    </div>
  </div>
</section>