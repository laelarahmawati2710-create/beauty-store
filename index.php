<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Lumière — Beauty Store</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;1,300;1,400&family=Jost:wght@300;400;500&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="style.css" />
</head>
<body>

  <!-- ========== NAVBAR ========== -->
  <nav class="navbar" id="navbar">
    <div class="nav-container">
      <a href="#home" class="nav-logo">Lumière</a>
      <ul class="nav-links" id="navLinks">
        <li><a href="#home"     class="nav-link active" data-page="home">Home</a></li>
        <li><a href="#products" class="nav-link" data-page="products">Products</a></li>
        <li><a href="#about"    class="nav-link" data-page="about">About</a></li>
        <li><a href="#reviews"  class="nav-link" data-page="reviews">Reviews</a></li>
        <li><a href="#contact"  class="nav-link" data-page="contact">Contact</a></li>
        <li><a href="admin/index.php" class="nav-link" style="color:var(--pink-deep)">⚙ Admin</a></li>
      </ul>
      <div class="nav-actions">
        <button class="search-toggle" id="searchToggle" aria-label="Search">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>
        </button>
        <button class="cart-btn" id="cartBtn" aria-label="Cart">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
          <span class="cart-count" id="cartCount">0</span>
        </button>
        <button class="hamburger" id="hamburger" aria-label="Menu">
          <span></span><span></span><span></span>
        </button>
      </div>
    </div>
    <div class="search-bar" id="searchBar">
      <div class="search-inner">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>
        <input type="text" id="searchInput" placeholder="Cari produk skincare atau makeup…" autocomplete="off" />
        <button id="searchClose">✕</button>
      </div>
    </div>
  </nav>

  <!-- ========== HOME ========== -->
  <section id="home" class="hero">
    <div class="hero-content hero-animate-left">
      <span class="hero-eyebrow">New Arrivals 2026</span>
      <h1 class="hero-title">Your skin,<br /><em>redefined.</em></h1>
      <p class="hero-sub">Rangkaian skincare &amp; makeup premium yang merawat kecantikan alami Anda — dari pagi hingga malam.</p>
      <div class="hero-ctas">
        <a href="#products" class="btn btn-primary">Jelajahi Produk</a>
        <a href="#about" class="btn btn-ghost">Tentang Kami</a>
      </div>
    </div>
    <div class="hero-visual hero-animate-right">
      <div class="hero-blob"></div>
      <div class="hero-img-wrap">
        <img src="https://images.unsplash.com/photo-1596462502278-27bfdc403348?w=600&q=80" alt="Beauty products" class="hero-img" />
      </div>
      <div class="hero-badge">
        <span class="badge-num">4.9★</span>
        <span class="badge-label">Disukai 12k+ pelanggan</span>
      </div>
    </div>
    <div class="hero-scroll-hint">
      <span>scroll</span>
      <div class="scroll-line"></div>
    </div>
  </section>

  <!-- Feature Strip -->
  <div class="feature-strip reveal">
    <div class="feature-item">
      <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
      <span>Bahan Premium &amp; Tersertifikasi</span>
    </div>
    <div class="feature-item">
      <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="1" y="3" width="15" height="13"/><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>
      <span>Gratis Ongkir &gt; Rp 300.000</span>
    </div>
    <div class="feature-item">
      <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
      <span>Cruelty-Free &amp; Vegan</span>
    </div>
    <div class="feature-item">
      <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><polyline points="23 4 23 10 17 10"/><polyline points="1 20 1 14 7 14"/><path d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0 0 20.49 15"/></svg>
      <span>30-Hari Garansi Uang Kembali</span>
    </div>
  </div>

  <!-- ========== PRODUCTS ========== -->
  <section id="products" class="section">
    <div class="section-header reveal">
      <span class="section-eyebrow">Koleksi Kami</span>
      <h2 class="section-title">Temukan Produk Favoritmu</h2>
      <p class="section-sub">Dipilih dengan cermat untuk semua jenis kulit — dari hidrasi ringan hingga coverage sempurna.</p>
    </div>
    <div class="filter-bar reveal">
      <button class="filter-btn active" data-filter="all">Semua</button>
      <button class="filter-btn" data-filter="skincare">Skincare</button>
      <button class="filter-btn" data-filter="makeup">Makeup</button>
    </div>
    <div class="product-grid" id="productGrid">
      <div class="loading-state">
        <div class="spinner"></div>
        <p>Memuat produk…</p>
      </div>
    </div>
    <div class="no-results" id="noResults" style="display:none">
      <p>Produk tidak ditemukan. Coba kata kunci lain.</p>
    </div>
  </section>

  <!-- ========== ABOUT ========== -->
  <section id="about" class="section about-section">
    <div class="about-img-col reveal">
      <div class="about-img-stack">
        <img src="https://images.unsplash.com/photo-1522338242992-e1a54906a8da?w=500&q=80" alt="Serum bottles" class="about-img about-img-1" />
        <img src="https://images.unsplash.com/photo-1556228578-8c89e6adf883?w=300&q=80" alt="Skincare routine" class="about-img about-img-2" />
      </div>
    </div>
    <div class="about-text-col reveal reveal-right">
      <span class="section-eyebrow">Tentang Lumière</span>
      <h2 class="section-title">Kecantikan yang<br /><em>berpihak pada kulitmu</em></h2>
      <p>Didirikan pada 2018, Lumière lahir dari keyakinan bahwa produk kecantikan harus bekerja <em>bersama</em> kulit — bukan melawannya.</p>
      <p>Lebih dari 50.000 pelanggan setia telah merasakan perbedaannya. Kulit lebih sehat, lebih bercahaya — itu standar kami.</p>
      <div class="about-stats">
        <div class="stat"><span class="stat-num">50K+</span><span class="stat-label">Pelanggan</span></div>
        <div class="stat"><span class="stat-num">80+</span><span class="stat-label">Produk</span></div>
        <div class="stat"><span class="stat-num">7+</span><span class="stat-label">Tahun Berdiri</span></div>
      </div>
    </div>
  </section>

  <!-- ========== REVIEWS ========== -->
  <section id="reviews" class="section reviews-section">
    <div class="section-header reveal">
      <span class="section-eyebrow">Testimoni</span>
      <h2 class="section-title">Apa kata mereka?</h2>
    </div>
    <div class="reviews-grid reveal">
      <div class="review-card">
        <div class="review-stars">★★★★★</div>
        <p class="review-text">"Serum Vitamin C-nya luar biasa! Kulit saya jadi lebih cerah dalam 2 minggu."</p>
        <div class="reviewer">
          <img src="https://i.pravatar.cc/48?img=47" alt="Siti" class="reviewer-avatar" />
          <div><strong>Siti Rahayu</strong><span>Jakarta · Kulit Kombinasi</span></div>
        </div>
      </div>
      <div class="review-card review-card--featured">
        <div class="review-stars">★★★★★</div>
        <p class="review-text">"Foundation Lumière adalah yang terbaik yang pernah saya coba. Coverage-nya bertahan seharian penuh!"</p>
        <div class="reviewer">
          <img src="https://i.pravatar.cc/48?img=44" alt="Dewi" class="reviewer-avatar" />
          <div><strong>Dewi Ayu</strong><span>Surabaya · Kulit Berminyak</span></div>
        </div>
      </div>
      <div class="review-card">
        <div class="review-stars">★★★★★</div>
        <p class="review-text">"Moisturizer-nya cocok banget buat kulit kering saya. Kulit terasa plump sepanjang hari."</p>
        <div class="reviewer">
          <img src="https://i.pravatar.cc/48?img=32" alt="Rina" class="reviewer-avatar" />
          <div><strong>Rina Kusuma</strong><span>Bandung · Kulit Kering</span></div>
        </div>
      </div>
      <div class="review-card">
        <div class="review-stars">★★★★☆</div>
        <p class="review-text">"Lip Tint-nya warnanya cantik dan tahan lama. Pengiriman juga cepat, beli lagi pasti!"</p>
        <div class="reviewer">
          <img src="https://i.pravatar.cc/48?img=25" alt="Nadia" class="reviewer-avatar" />
          <div><strong>Nadia Putri</strong><span>Medan · Kulit Normal</span></div>
        </div>
      </div>
    </div>
  </section>

  <!-- ========== CONTACT ========== -->
  <section id="contact" class="section contact-section">
    <div class="contact-left reveal">
      <span class="section-eyebrow">Hubungi Kami</span>
      <h2 class="section-title">Ada pertanyaan?<br /><em>Kami siap membantu.</em></h2>
      <div class="contact-info">
        <div class="contact-item">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 12a19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 3.6 1.27h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 8.91a16 16 0 0 0 5.61 5.61l.77-.77a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
          <span>+62 21 9876 5432</span>
        </div>
        <div class="contact-item">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
          <span>hello@lumiere-beauty.id</span>
        </div>
        <div class="contact-item">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
          <span>Jl. Kemang Raya No. 45, Jakarta Selatan</span>
        </div>
      </div>
    </div>
    <div class="contact-right reveal reveal-right">
      <form class="contact-form" id="contactForm">
        <div class="form-row">
          <div class="form-group">
            <label for="fname">Nama</label>
            <input type="text" id="fname" placeholder="Nama lengkap" required />
          </div>
          <div class="form-group">
            <label for="femail">Email</label>
            <input type="email" id="femail" placeholder="email@kamu.com" required />
          </div>
        </div>
        <div class="form-group">
          <label for="fsubject">Subjek</label>
          <input type="text" id="fsubject" placeholder="Apa yang ingin kamu tanyakan?" />
        </div>
        <div class="form-group">
          <label for="fmessage">Pesan</label>
          <textarea id="fmessage" rows="4" placeholder="Tulis pesanmu di sini…" required></textarea>
        </div>
        <button type="submit" class="btn btn-primary btn-full">Kirim Pesan</button>
        <div class="form-success" id="formSuccess">Pesan terkirim! Kami akan membalas dalam 1×24 jam. 🌸</div>
      </form>
    </div>
  </section>

  <!-- ========== FOOTER ========== -->
  <footer class="footer">
    <div class="footer-inner">
      <div class="footer-brand">
        <span class="footer-logo">Lumière</span>
        <p>Kecantikan yang merawat, bukan menutupi.</p>
        <div class="footer-socials">
          <a href="#" aria-label="Instagram">IG</a>
          <a href="#" aria-label="TikTok">TT</a>
          <a href="#" aria-label="Pinterest">PT</a>
        </div>
      </div>
      <div class="footer-links"><h4>Navigasi</h4>
        <ul>
          <li><a href="#home">Home</a></li><li><a href="#products">Products</a></li>
          <li><a href="#about">About</a></li><li><a href="#reviews">Reviews</a></li>
          <li><a href="#contact">Contact</a></li>
        </ul>
      </div>
      <div class="footer-links"><h4>Kategori</h4>
        <ul><li><a href="#products">Skincare</a></li><li><a href="#products">Makeup</a></li></ul>
      </div>
      <div class="footer-links"><h4>Bantuan</h4>
        <ul><li><a href="#contact">FAQ</a></li><li><a href="#contact">Pengiriman</a></li><li><a href="#contact">Retur & Refund</a></li></ul>
      </div>
    </div>
    <div class="footer-bottom"><p>© 2025 Lumière Beauty Store. All rights reserved.</p></div>
  </footer>

  <!-- Toast -->
  <div class="toast" id="toast"></div>

  <!-- ========== CART SIDEBAR ========== -->
  <div class="cart-overlay" id="cartOverlay"></div>
  <aside class="cart-sidebar" id="cartSidebar">
    <div class="cart-header">
      <h3 class="cart-title">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
          <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/>
          <line x1="3" y1="6" x2="21" y2="6"/>
          <path d="M16 10a4 4 0 0 1-8 0"/>
        </svg>
        Keranjang Belanja
      </h3>
      <div class="cart-header-actions">
        <button class="cart-clear-btn" id="cartClearBtn" title="Kosongkan keranjang">Kosongkan</button>
        <button class="cart-close-btn" id="cartCloseBtn" aria-label="Tutup">✕</button>
      </div>
    </div>

    <div class="cart-body" id="cartBody">
      <!-- diisi JS -->
    </div>

    <div class="cart-footer" id="cartFooter" style="display:none">
      <div class="cart-summary">
        <div class="cart-summary-row">
          <span>Subtotal</span>
          <span id="cartSubtotal">Rp 0</span>
        </div>
        <div class="cart-summary-row">
          <span>Ongkos Kirim</span>
          <span id="cartShipping">Rp 15.000</span>
        </div>
        <div class="cart-summary-row cart-summary-total">
          <span>Total</span>
          <span id="cartGrandTotal">Rp 0</span>
        </div>
        <p class="cart-free-ship">Gratis ongkir untuk pembelian ≥ Rp 300.000 🎉</p>
      </div>
      <button class="btn btn-primary btn-full" id="checkoutBtn">
        Checkout Sekarang →
      </button>
    </div>
  </aside>

  <!-- Modal -->
  <div class="modal-overlay" id="modalOverlay">
    <div class="modal" id="modal">
      <button class="modal-close" id="modalClose">✕</button>
      <div class="modal-body" id="modalBody"></div>
    </div>
  </div>

  <script src="app.js"></script>
</body>
</html>