<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Admin Panel — Lumière</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,600;1,400&family=Jost:wght@300;400;500&display=swap" rel="stylesheet" />
  <style>
    /* ============================================================
       ADMIN — DESIGN TOKENS
       ────────────────────────────────────────────────────────────
       Semua warna admin terpusat di sini.
       Ubah nilai variabel → seluruh halaman admin ikut berubah.

       --pink      : warna pink muda (hover item picker gambar)
       --pink-deep : warna aksen utama (tombol, badge aktif, border fokus)
                     → ini yang paling sering diubah untuk ganti warna tema
       --cream     : background halaman & area konten
       --beige     : border input, tabel, divider
       --beige-mid : border lebih gelap, scrollbar
       --white     : background kartu, tabel, form
       --dark      : warna sidebar & teks heading utama
       --mid       : warna teks body & label form
       --light     : warna teks sekunder, placeholder
       --green     : warna badge "Skincare" & toast sukses
       --red       : warna tombol hapus & toast error

       --radius    : border-radius umum untuk kartu & modal
       --shadow    : bayangan kartu & modal
       --tr        : durasi animasi hover
       ============================================================ */
    :root {
      --pink:      #f2c4c4; /* pink muda → hover picker, highlight ringan      */
      --pink-deep: #b86e6c; /* aksen utama → tombol, border aktif, badge        */
      --cream:     #fdf6f0; /* background halaman admin                         */
      --beige:     #ede1d6; /* border tabel, input, divider                     */
      --beige-mid: #d9c9bb; /* border lebih gelap, scrollbar                   */
      --white:     #ffffff; /* background kartu, tabel, form                   */
      --dark:      #2d1f1a; /* warna sidebar & teks heading                    */
      --mid:       #6b4f48; /* teks paragraf & label                           */
      --light:     #a38880; /* teks sekunder & placeholder                     */
      --green:     #5d9b6e; /* badge skincare & notifikasi sukses              */
      --red:       #c0524f; /* tombol hapus & notifikasi error                 */
      --ff-display:'Cormorant Garamond', Georgia, serif; /* font judul          */
      --ff-body:   'Jost', system-ui, sans-serif;        /* font body & UI     */
      --radius:    12px;    /* border-radius kartu & modal                     */
      --shadow:    0 4px 24px rgba(180,120,110,.12); /* bayangan komponen      */
      --tr:        .24s ease; /* durasi semua transisi/animasi hover           */
    }
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    body { font-family: var(--ff-body); background: var(--cream); color: var(--dark); }
    a { text-decoration: none; color: inherit; }

    /* ── Layout ── */
    .admin-wrap { display: flex; min-height: 100vh; }

    /* ============================================================
       SIDEBAR ADMIN
       ────────────────────────────────────────────────────────────
       background sidebar: var(--dark) = coklat kehitaman gelap
       → Ubah var(--dark) atau ganti hex langsung untuk warna sidebar

       .sidebar-logo : logo teks "Lumière" di sidebar
         color: var(--white) → ganti untuk warna logo

       .sidebar-link.active : item menu yang sedang aktif
         color: var(--pink) → ganti untuk warna item aktif

       .back-link : link "Kembali ke Toko" di bawah sidebar
         :hover color: var(--pink) → warna saat hover
       ============================================================ */
    .sidebar {
      width: 240px; flex-shrink: 0;   /* ← lebar sidebar, ubah 240px */
      background: var(--dark);         /* ← warna background sidebar */
      padding: 32px 20px;
      display: flex; flex-direction: column; gap: 8px;
    }
    .sidebar-logo {
      font-family: var(--ff-display);
      font-size: 1.7rem; color: var(--white); /* ← warna logo di sidebar */
      margin-bottom: 8px; padding-bottom: 20px;
      border-bottom: 1px solid rgba(255,255,255,.1); /* ← garis bawah logo sidebar */
    }
    .sidebar-label {
      font-size: .65rem; font-weight: 600; letter-spacing: .15em;
      text-transform: uppercase;
      color: rgba(255,255,255,.3); /* ← warna teks label grup menu */
      padding: 12px 12px 6px;
    }
    .sidebar-link {
      display: flex; align-items: center; gap: 10px;
      padding: 10px 12px; border-radius: 8px;
      font-size: .85rem; color: rgba(255,255,255,.65); /* ← warna teks menu sidebar */
      transition: var(--tr); cursor: pointer;
    }
    .sidebar-link:hover, .sidebar-link.active {
      background: rgba(255,255,255,.08); /* ← latar menu saat hover/aktif */
      color: var(--white);
    }
    .sidebar-link.active { color: var(--pink); } /* ← warna menu yang sedang aktif */
    .sidebar-bottom { margin-top: auto; }
    .back-link {
      display: flex; align-items: center; gap: 8px;
      font-size: .8rem; color: rgba(255,255,255,.4); /* ← warna link kembali */
      padding: 10px 12px; border-radius: 8px; transition: var(--tr);
    }
    .back-link:hover { color: var(--pink); background: rgba(255,255,255,.05); }

    /* ── Main ── */
    .main { flex: 1; padding: 40px; overflow-y: auto; } /* ← padding area konten utama */

    /* ── Header halaman ── */
    .page-header {
      display: flex; align-items: center; justify-content: space-between;
      margin-bottom: 32px;
    }
    .page-header h1 { font-family: var(--ff-display); font-size: 2rem; }
    .page-header p { font-size: .85rem; color: var(--mid); margin-top: 4px; }

    /* ============================================================
       KARTU STATISTIK (Total Produk, Skincare, Makeup)
       ────────────────────────────────────────────────────────────
       .stat-card .num: angka besar di kartu statistik
         color: var(--pink-deep) → ubah untuk ganti warna angka
       ============================================================ */
    .stats-row { display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px; margin-bottom: 32px; }
    .stat-card {
      background: var(--white); border: 1px solid var(--beige);
      border-radius: var(--radius); padding: 20px 24px;
    }
    .stat-card .num { font-family: var(--ff-display); font-size: 2rem; color: var(--pink-deep); } /* ← warna angka statistik */
    .stat-card .lbl { font-size: .78rem; color: var(--light); margin-top: 2px; }

    /* ============================================================
       TOOLBAR (search & filter)
       ────────────────────────────────────────────────────────────
       input:focus → border berubah jadi --pink-deep saat diketik
       ============================================================ */
    .toolbar { display: flex; align-items: center; gap: 12px; margin-bottom: 20px; flex-wrap: wrap; }
    .toolbar input[type="text"] {
      flex: 1; min-width: 200px;
      border: 1.5px solid var(--beige); border-radius: 60px;
      padding: 9px 18px; font-family: var(--ff-body); font-size: .88rem;
      background: var(--white); color: var(--dark); outline: none;
    }
    .toolbar input:focus { border-color: var(--pink-deep); } /* ← border input fokus */
    .toolbar select {
      border: 1.5px solid var(--beige); border-radius: 60px;
      padding: 9px 16px; font-family: var(--ff-body); font-size: .85rem;
      background: var(--white); color: var(--dark); outline: none; cursor: pointer;
    }

    /* ============================================================
       TOMBOL ADMIN
       ────────────────────────────────────────────────────────────
       .btn-primary : tombol utama (+ Tambah Produk, Simpan)
         background  : var(--pink-deep) → warna tombol utama
         :hover      : var(--dark) → warna hover tombol utama

       .btn-edit    : tombol edit (abu-abu/beige)
       .btn-delete  : tombol hapus (merah transparan → merah solid saat hover)
       .btn-success : tombol sukses (hijau)
       ============================================================ */
    .btn {
      padding: 9px 22px; border-radius: 60px; border: none;
      font-family: var(--ff-body); font-size: .83rem; font-weight: 500;
      cursor: pointer; transition: var(--tr);
    }
    .btn-primary { background: var(--pink-deep); color: #fff; } /* ← warna tombol utama admin */
    .btn-primary:hover { background: var(--dark); }             /* ← hover tombol utama admin */
    .btn-sm { padding: 6px 14px; font-size: .75rem; }
    .btn-edit { background: var(--beige); color: var(--dark); }     /* ← tombol Edit */
    .btn-edit:hover { background: var(--beige-mid); }
    .btn-delete { background: rgba(192,82,79,.1); color: var(--red); } /* ← tombol Hapus */
    .btn-delete:hover { background: var(--red); color: #fff; }
    .btn-success { background: var(--green); color: #fff; }            /* ← tombol sukses */

    /* ============================================================
       TABEL PRODUK
       ────────────────────────────────────────────────────────────
       th background: var(--cream) = latar header kolom tabel
       tr:hover td  : highlight baris saat hover (rgba pink)
         → Ubah rgba() untuk warna highlight baris

       Badge kategori:
         .cat-skincare: background & color warna badge Skincare (pink)
         .cat-makeup  : background & color warna badge Makeup (hijau)
         → Ubah rgba() dan color untuk ganti warna badge masing-masing

       Badge produk tabel:
         .badge-new  : var(--pink-deep) → warna badge NEW di tabel
         .badge-sale : #c9a060 → warna badge SALE di tabel (emas)
       ============================================================ */
    .table-wrap { background: var(--white); border: 1px solid var(--beige); border-radius: var(--radius); overflow: auto; }
    table { width: 100%; border-collapse: collapse; }
    th {
      text-align: left; font-size: .72rem; font-weight: 600;
      letter-spacing: .1em; text-transform: uppercase; color: var(--light);
      padding: 14px 18px; border-bottom: 1px solid var(--beige);
      background: var(--cream); /* ← latar header tabel */
    }
    td { padding: 14px 18px; font-size: .88rem; border-bottom: 1px solid var(--beige); vertical-align: middle; }
    tr:last-child td { border-bottom: none; }
    tr:hover td { background: rgba(242,196,196,.07); } /* ← highlight baris tabel saat hover */

    .td-img { width: 52px; height: 52px; border-radius: 8px; object-fit: cover; }
    .td-name { font-weight: 500; }
    .td-cat {
      display: inline-block; padding: 3px 10px; border-radius: 40px;
      font-size: .7rem; font-weight: 600; letter-spacing: .06em; text-transform: uppercase;
    }
    .cat-skincare { background: rgba(184,110,108,.12); color: var(--pink-deep); } /* ← warna badge Skincare */
    .cat-makeup   { background: rgba(93,155,110,.12);  color: var(--green); }     /* ← warna badge Makeup  */
    .td-badge {
      display: inline-block; padding: 2px 8px; border-radius: 20px;
      font-size: .65rem; font-weight: 600; text-transform: uppercase;
    }
    .badge-new  { background: var(--pink-deep); color: #fff; } /* ← warna badge NEW di tabel */
    .badge-sale { background: #c9a060; color: #fff; }          /* ← warna badge SALE di tabel */
    .td-actions { display: flex; gap: 8px; flex-wrap: nowrap; }

    /* ── Pagination ── */
    .pagination { display: flex; gap: 6px; align-items: center; margin-top: 20px; justify-content: flex-end; }
    .page-btn {
      width: 34px; height: 34px; border-radius: 50%; border: 1.5px solid var(--beige);
      background: var(--white); font-family: var(--ff-body); font-size: .82rem;
      cursor: pointer; transition: var(--tr); display: flex; align-items: center; justify-content: center;
    }
    .page-btn:hover { border-color: var(--pink-deep); color: var(--pink-deep); }
    .page-btn.active { background: var(--pink-deep); color: #fff; border-color: var(--pink-deep); } /* ← halaman aktif pagination */

    /* ============================================================
       MODAL FORM TAMBAH/EDIT PRODUK
       ────────────────────────────────────────────────────────────
       .modal-overlay background: rgba() = warna gelap di belakang modal
         Ubah angka .45 untuk lebih/kurang gelap.

       .modal background: var(--white) = warna panel form
       .modal border-radius: 18px = sudut panel. Ubah untuk lebih kotak.

       .modal-close-btn:hover background: var(--pink) = hover tombol tutup
       .form-group input/select/textarea:focus:
         border-color: var(--pink-deep) → border saat field aktif
       ============================================================ */
    .modal-overlay {
      position: fixed; inset: 0; z-index: 1000;
      background: rgba(45,31,26,.45); /* ← warna & opasitas backdrop modal */
      backdrop-filter: blur(4px);     /* ← kekuatan blur di belakang modal */
      display: flex; align-items: center; justify-content: center; padding: 24px;
      opacity: 0; pointer-events: none; transition: var(--tr);
    }
    .modal-overlay.open { opacity: 1; pointer-events: all; }
    .modal {
      background: var(--white); /* ← warna background panel modal */
      border-radius: 18px;      /* ← sudut panel modal. 18px=membulat, 4px=kotak */
      width: 100%; max-width: 600px; max-height: 90vh; overflow-y: auto;
      padding: 36px; position: relative;
      transform: scale(.96); transition: var(--tr);
    }
    .modal-overlay.open .modal { transform: scale(1); }
    .modal h2 { font-family: var(--ff-display); font-size: 1.6rem; margin-bottom: 24px; }
    .modal-close-btn {
      position: absolute; top: 16px; right: 16px;
      background: var(--beige); /* ← warna tombol tutup modal */
      border: none; width: 34px; height: 34px;
      border-radius: 50%; cursor: pointer; font-size: .9rem; color: var(--mid);
      transition: var(--tr);
    }
    .modal-close-btn:hover { background: var(--pink); color: #fff; } /* ← hover tombol tutup */

    .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
    .form-group { display: flex; flex-direction: column; gap: 6px; }
    .form-group.full { grid-column: 1 / -1; }
    .form-group label { font-size: .72rem; font-weight: 600; letter-spacing: .07em; text-transform: uppercase; color: var(--mid); }
    .form-group input, .form-group select, .form-group textarea {
      border: 1.5px solid var(--beige); /* ← border input form default */
      border-radius: 8px;
      padding: 10px 14px; font-family: var(--ff-body); font-size: .9rem;
      color: var(--dark); background: var(--white); outline: none; transition: var(--tr);
    }
    .form-group input:focus, .form-group select:focus, .form-group textarea:focus {
      border-color: var(--pink-deep); /* ← border input form saat fokus/aktif */
    }
    .form-group textarea { resize: vertical; min-height: 80px; }
    .img-preview { width: 80px; height: 80px; border-radius: 8px; object-fit: cover; display: none; margin-top: 8px; }
    .form-actions { display: flex; gap: 12px; justify-content: flex-end; margin-top: 24px; padding-top: 20px; border-top: 1px solid var(--beige); }

    /* ============================================================
       TOAST NOTIFIKASI ADMIN
       ────────────────────────────────────────────────────────────
       .toast default : background var(--dark) = gelap (info biasa)
       .toast.success : background var(--green) = hijau (berhasil)
       .toast.error   : background var(--red)   = merah (gagal)
       → Ubah variabel warna di :root untuk ganti semua warna toast
       ============================================================ */
    .toast {
      position: fixed; bottom: 28px; right: 28px; z-index: 2000;
      background: var(--dark);            /* ← warna toast default */
      color: #fff; padding: 13px 22px;
      border-radius: 10px; font-size: .85rem; box-shadow: 0 8px 32px rgba(0,0,0,.2);
      transform: translateY(16px); opacity: 0; pointer-events: none; transition: var(--tr);
      max-width: 300px;
    }
    .toast.show { transform: none; opacity: 1; }
    .toast.success { background: var(--green); } /* ← warna toast sukses */
    .toast.error   { background: var(--red); }   /* ← warna toast error  */

    /* ============================================================
       DIALOG KONFIRMASI HAPUS
       ────────────────────────────────────────────────────────────
       .confirm-box background: var(--white) = warna kotak konfirmasi
       Backdrop sama dengan modal, ubah rgba() untuk lebih/kurang gelap.
       ============================================================ */
    .confirm-overlay {
      position: fixed; inset: 0; z-index: 1100;
      background: rgba(45,31,26,.5); /* ← warna backdrop konfirmasi hapus */
      backdrop-filter: blur(3px);
      display: flex; align-items: center; justify-content: center; padding: 24px;
      opacity: 0; pointer-events: none; transition: var(--tr);
    }
    .confirm-overlay.open { opacity: 1; pointer-events: all; }
    .confirm-box {
      background: var(--white); /* ← warna kotak konfirmasi */
      border-radius: 16px; padding: 32px;
      max-width: 380px; width: 100%; text-align: center;
      transform: scale(.96); transition: var(--tr);
    }
    .confirm-overlay.open .confirm-box { transform: scale(1); }
    .confirm-box h3 { font-family: var(--ff-display); font-size: 1.4rem; margin-bottom: 10px; }
    .confirm-box p  { font-size: .88rem; color: var(--mid); margin-bottom: 24px; }
    .confirm-actions { display: flex; gap: 12px; justify-content: center; }

    /* ============================================================
       IMAGE PICKER (Pilih Gambar Produk)
       ────────────────────────────────────────────────────────────
       .img-tab.active : tab yang sedang aktif (Lokal / URL Eksternal)
         background    : var(--pink-deep) → warna tab aktif
         → Ubah untuk ganti warna tab

       .img-pick-item.selected : gambar yang sudah dipilih di grid
         border-color  : var(--pink-deep) → border gambar terpilih
         background    : rgba() → latar gambar terpilih

       .img-pick-item:hover : hover gambar di grid picker
         border-color  : var(--pink-dark)
         background    : rgba() pink transparan

       .img-grid-picker background: var(--cream) = latar area grid gambar
       ============================================================ */
    .img-source-tabs { display: flex; gap: 8px; margin-bottom: 12px; }
    .img-tab {
      padding: 7px 18px; border-radius: 60px; border: 1.5px solid var(--beige);
      background: transparent; font-family: var(--ff-body); font-size: .78rem;
      cursor: pointer; color: var(--mid); transition: var(--tr);
    }
    .img-tab:hover { border-color: var(--pink-deep); color: var(--pink-deep); }
    .img-tab.active { background: var(--pink-deep); color: #fff; border-color: var(--pink-deep); } /* ← tab aktif */

    .img-grid-picker {
      display: grid; grid-template-columns: repeat(auto-fill, minmax(90px, 1fr));
      gap: 10px; max-height: 220px; overflow-y: auto;
      border: 1.5px solid var(--beige); border-radius: 10px; padding: 10px;
      background: var(--cream); /* ← background area grid gambar */
    }
    .img-grid-picker::-webkit-scrollbar { width: 4px; }
    .img-grid-picker::-webkit-scrollbar-thumb { background: var(--beige-mid); border-radius: 4px; }

    .img-pick-item {
      display: flex; flex-direction: column; align-items: center; gap: 5px;
      cursor: pointer; border-radius: 8px; padding: 6px;
      border: 2px solid transparent; transition: var(--tr);
    }
    .img-pick-item:hover { border-color: var(--pink-dark); background: rgba(242,196,196,.15); } /* ← hover item gambar */
    .img-pick-item.selected { border-color: var(--pink-deep); background: rgba(184,110,108,.1); } /* ← gambar terpilih */
    .img-pick-item img { width: 72px; height: 72px; object-fit: cover; border-radius: 6px; border: 1px solid var(--beige); }
    .img-pick-item span { font-size: .65rem; color: var(--mid); text-align: center; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 80px; }

    /* ── Loading / Empty ── */
    .loading-row td { text-align: center; padding: 48px; color: var(--light); }
    .spinner {
      width: 28px; height: 28px; border: 2.5px solid var(--beige);
      border-top-color: var(--pink-deep); /* ← warna spinner loading tabel */
      border-radius: 50%;
      animation: spin .8s linear infinite; display: inline-block; margin-bottom: 8px;
    }
    @keyframes spin { to { transform: rotate(360deg); } }

    /* ── Responsive Admin ── */
    @media (max-width: 768px) {
      .admin-wrap { flex-direction: column; }
      .sidebar { width: 100%; flex-direction: row; flex-wrap: wrap; padding: 16px; gap: 6px; }
      .sidebar-logo { width: 100%; margin-bottom: 0; padding-bottom: 10px; }
      .main { padding: 20px; }
      .stats-row { grid-template-columns: 1fr; }  /* ← statistik jadi 1 kolom di mobile */
      .form-grid { grid-template-columns: 1fr; }  /* ← form jadi 1 kolom di mobile */
    }
  </style>
</head>
<body>

<div class="admin-wrap">
  <!-- ── Sidebar ── -->
  <aside class="sidebar">
    <div class="sidebar-logo">Lumière</div>
    <span class="sidebar-label">Menu</span>
    <div class="sidebar-link active">
      <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M20 7H4a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2z"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg>
      Manajemen Produk
    </div>
    <div class="sidebar-bottom">
      <a href="../index.php" class="back-link">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><polyline points="15 18 9 12 15 6"/></svg>
        Kembali ke Toko
      </a>
    </div>
  </aside>

  <!-- ── Main ── -->
  <main class="main">
    <div class="page-header">
      <div>
        <h1>Manajemen Produk</h1>
        <p>Tambah, edit, dan hapus produk Lumière</p>
      </div>
      <button class="btn btn-primary" id="btnAddProduct">+ Tambah Produk</button>
    </div>

    <!-- Stats -->
    <div class="stats-row">
      <div class="stat-card">
        <div class="num" id="statTotal">—</div>
        <div class="lbl">Total Produk</div>
      </div>
      <div class="stat-card">
        <div class="num" id="statSkincare">—</div>
        <div class="lbl">Produk Skincare</div>
      </div>
      <div class="stat-card">
        <div class="num" id="statMakeup">—</div>
        <div class="lbl">Produk Makeup</div>
      </div>
    </div>

    <!-- Toolbar -->
    <div class="toolbar">
      <input type="text" id="adminSearch" placeholder="🔍  Cari nama produk…" />
      <select id="adminFilter">
        <option value="all">Semua Kategori</option>
        <option value="skincare">Skincare</option>
        <option value="makeup">Makeup</option>
      </select>
    </div>

    <!-- Table -->
    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>Foto</th>
            <th>Nama Produk</th>
            <th>Kategori</th>
            <th>Harga</th>
            <th>Rating</th>
            <th>Badge</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody id="productTable">
          <tr class="loading-row"><td colspan="7"><div class="spinner"></div><br>Memuat data…</td></tr>
        </tbody>
      </table>
    </div>
    <div class="pagination" id="pagination"></div>
  </main>
</div>

<!-- ── Modal Form ── -->
<div class="modal-overlay" id="formOverlay">
  <div class="modal">
    <button class="modal-close-btn" id="formClose">✕</button>
    <h2 id="formTitle">Tambah Produk</h2>
    <form id="productForm" autocomplete="off">
      <input type="hidden" id="fId" />
      <div class="form-grid">
        <div class="form-group full">
          <label>Nama Produk *</label>
          <input type="text" id="fName" placeholder="Contoh: Glow Serum Vitamin C" required />
        </div>
        <div class="form-group">
          <label>Kategori *</label>
          <select id="fCategory" required>
            <option value="">Pilih…</option>
            <option value="skincare">Skincare</option>
            <option value="makeup">Makeup</option>
          </select>
        </div>
        <div class="form-group">
          <label>Badge</label>
          <select id="fBadge">
            <option value="">Tidak Ada</option>
            <option value="new">New</option>
            <option value="sale">Sale</option>
          </select>
        </div>
        <div class="form-group">
          <label>Harga (Rp) *</label>
          <input type="number" id="fPrice" placeholder="285000" min="0" required />
        </div>
        <div class="form-group">
          <label>Harga Coret (Rp)</label>
          <input type="number" id="fOldPrice" placeholder="Opsional" min="0" />
        </div>
        <div class="form-group">
          <label>Rating (1–5)</label>
          <input type="number" id="fRating" placeholder="4.9" min="1" max="5" step="0.1" />
        </div>
        <div class="form-group">
          <label>Jumlah Ulasan</label>
          <input type="number" id="fReviews" placeholder="0" min="0" />
        </div>
        <div class="form-group full">
          <label>Gambar Produk *</label>
          <div class="img-source-tabs">
            <button type="button" class="img-tab active" id="tabLocal">📁 Pilih dari Lokal</button>
            <button type="button" class="img-tab" id="tabUrl">🔗 URL Eksternal</button>
          </div>
          <!-- Lokal -->
          <div id="imgLocalPanel">
            <div class="img-grid-picker" id="imgGridPicker">
              <?php
                $imgs = glob('../images/*.{jpg,jpeg,png,webp}', GLOB_BRACE);
                foreach ($imgs as $f) {
                  $name = basename($f);
                  $path = '../images/' . $name;
                  $label = ucwords(str_replace(['-','_','.jpg','.jpeg','.png','.webp'], [' ',' ','','','',''], $name));
                  echo '<div class="img-pick-item" data-src="images/' . htmlspecialchars($name) . '" title="' . htmlspecialchars($label) . '">';
                  echo '<img src="' . htmlspecialchars($path) . '" alt="' . htmlspecialchars($label) . '" />';
                  echo '<span>' . htmlspecialchars($label) . '</span>';
                  echo '</div>';
                }
              ?>
            </div>
          </div>
          <!-- URL Eksternal -->
          <div id="imgUrlPanel" style="display:none">
            <input type="url" id="fImageUrl" placeholder="https://…" />
          </div>
          <!-- Hidden field yang dikirim ke API -->
          <input type="hidden" id="fImage" required />
          <img id="imgPreview" class="img-preview" alt="Preview" />
          <small id="imgSelectedLabel" style="font-size:.75rem;color:var(--mid);margin-top:4px;display:none"></small>
        </div>
        <div class="form-group full">
          <label>Deskripsi</label>
          <textarea id="fDesc" placeholder="Deskripsi singkat produk…"></textarea>
        </div>
      </div>
      <div class="form-actions">
        <button type="button" class="btn btn-edit" id="formCancel">Batal</button>
        <button type="submit" class="btn btn-primary" id="formSubmit">Simpan Produk</button>
      </div>
    </form>
  </div>
</div>

<!-- ── Confirm Delete ── -->
<div class="confirm-overlay" id="confirmOverlay">
  <div class="confirm-box">
    <h3>Hapus Produk?</h3>
    <p id="confirmMsg">Produk ini akan dihapus permanen dari database.</p>
    <div class="confirm-actions">
      <button class="btn btn-edit" id="confirmNo">Batal</button>
      <button class="btn btn-delete" id="confirmYes">Ya, Hapus</button>
    </div>
  </div>
</div>

<!-- ── Toast ── -->
<div class="toast" id="adminToast"></div>

<script>
const API = '../api/products.php';

// ─── State ────────────────────────────────────────────────────
let products    = [];
let filtered    = [];
let currentPage = 1;
const PER_PAGE  = 8;
let deleteId    = null;
let editMode    = false;

const formatRp = n => 'Rp ' + Number(n).toLocaleString('id-ID');

// ─── Toast ────────────────────────────────────────────────────
let toastTimer;
function toast(msg, type = '') {
  const el = document.getElementById('adminToast');
  el.textContent = msg;
  el.className = 'toast show ' + type;
  clearTimeout(toastTimer);
  toastTimer = setTimeout(() => el.className = 'toast', 3000);
}

// ─── Fetch ────────────────────────────────────────────────────
async function fetchProducts() {
  const tbody = document.getElementById('productTable');
  tbody.innerHTML = '<tr class="loading-row"><td colspan="7"><div class="spinner"></div><br>Memuat data…</td></tr>';
  try {
    const res = await fetch(API);
    products  = await res.json();
    applyFilter();
    updateStats();
  } catch {
    tbody.innerHTML = '<tr class="loading-row"><td colspan="7" style="color:#c0524f">⚠ Gagal memuat data. Pastikan XAMPP aktif.</td></tr>';
  }
}

function updateStats() {
  document.getElementById('statTotal').textContent    = products.length;
  document.getElementById('statSkincare').textContent = products.filter(p => p.category === 'skincare').length;
  document.getElementById('statMakeup').textContent   = products.filter(p => p.category === 'makeup').length;
}

// ─── Filter & Render ──────────────────────────────────────────
function applyFilter() {
  const q   = document.getElementById('adminSearch').value.toLowerCase().trim();
  const cat = document.getElementById('adminFilter').value;
  filtered  = products.filter(p => {
    const matchCat  = cat === 'all' || p.category === cat;
    const matchName = !q || p.name.toLowerCase().includes(q);
    return matchCat && matchName;
  });
  currentPage = 1;
  renderTable();
}

function renderTable() {
  const tbody  = document.getElementById('productTable');
  const start  = (currentPage - 1) * PER_PAGE;
  const page   = filtered.slice(start, start + PER_PAGE);

  if (!page.length) {
    tbody.innerHTML = '<tr class="loading-row"><td colspan="7">Tidak ada produk ditemukan.</td></tr>';
    renderPagination();
    return;
  }

  tbody.innerHTML = page.map(p => {
    const imgSrc = (p.image_url && (p.image_url.startsWith('http') || p.image_url.startsWith('//')))
      ? p.image_url
      : '../' + (p.image_url || '');
    return `
    <tr>
      <td><img src="${imgSrc}" class="td-img" alt="${p.name}" onerror="this.src='https://via.placeholder.com/52x52/f2c4c4/ffffff?text=?'" /></td>
      <td class="td-name">${p.name}</td>
      <td><span class="td-cat cat-${p.category}">${p.category}</span></td>
      <td>${formatRp(p.price)}${p.old_price ? `<br><small style="color:#a38880;text-decoration:line-through">${formatRp(p.old_price)}</small>` : ''}</td>
      <td>⭑ ${p.rating} <small style="color:#a38880">(${p.reviews})</small></td>
      <td>${p.badge ? `<span class="td-badge badge-${p.badge}">${p.badge}</span>` : '—'}</td>
      <td>
        <div class="td-actions">
          <button class="btn btn-sm btn-edit"   onclick="openEdit(${p.id})">✏ Edit</button>
          <button class="btn btn-sm btn-delete" onclick="openConfirmDelete(${p.id},'${p.name.replace(/'/g,"\\'")}')">🗑 Hapus</button>
        </div>
      </td>
    </tr>`;
  }).join('');

  renderPagination();
}

function renderPagination() {
  const pg    = document.getElementById('pagination');
  const total = Math.ceil(filtered.length / PER_PAGE);
  if (total <= 1) { pg.innerHTML = ''; return; }
  pg.innerHTML = Array.from({length: total}, (_, i) =>
    `<button class="page-btn${i+1===currentPage?' active':''}" onclick="goPage(${i+1})">${i+1}</button>`
  ).join('');
}
function goPage(n) { currentPage = n; renderTable(); }

// ─── Form Modal ───────────────────────────────────────────────
function openAdd() {
  editMode = false;
  document.getElementById('formTitle').textContent = 'Tambah Produk Baru';
  document.getElementById('formSubmit').textContent = 'Simpan Produk';
  document.getElementById('productForm').reset();
  document.getElementById('fId').value = '';
  resetImgPicker();
  document.getElementById('formOverlay').classList.add('open');
}

function openEdit(id) {
  const p = products.find(x => x.id == id);
  if (!p) return;
  editMode = true;
  document.getElementById('formTitle').textContent  = 'Edit Produk';
  document.getElementById('formSubmit').textContent = 'Perbarui Produk';
  document.getElementById('fId').value       = p.id;
  document.getElementById('fName').value     = p.name;
  document.getElementById('fCategory').value = p.category;
  document.getElementById('fBadge').value    = p.badge || '';
  document.getElementById('fPrice').value    = p.price;
  document.getElementById('fOldPrice').value = p.old_price || '';
  document.getElementById('fRating').value   = p.rating;
  document.getElementById('fReviews').value  = p.reviews;
  document.getElementById('fDesc').value     = p.description || '';
  setImgPickerValue(p.image_url);
  document.getElementById('formOverlay').classList.add('open');
}

function closeForm() {
  document.getElementById('formOverlay').classList.remove('open');
  resetImgPicker();
}

document.getElementById('btnAddProduct').addEventListener('click', openAdd);
document.getElementById('formClose').addEventListener('click', closeForm);
document.getElementById('formCancel').addEventListener('click', closeForm);
document.getElementById('formOverlay').addEventListener('click', e => { if (e.target===e.currentTarget) closeForm(); });

// ─── Image Picker Tabs ────────────────────────────────────────
function setImgTab(mode) {
  document.getElementById('tabLocal').classList.toggle('active', mode === 'local');
  document.getElementById('tabUrl').classList.toggle('active', mode === 'url');
  document.getElementById('imgLocalPanel').style.display = mode === 'local' ? '' : 'none';
  document.getElementById('imgUrlPanel').style.display   = mode === 'url'   ? '' : 'none';
}

document.getElementById('tabLocal').addEventListener('click', () => setImgTab('local'));
document.getElementById('tabUrl').addEventListener('click',   () => setImgTab('url'));

// Pilih gambar dari grid lokal
document.getElementById('imgGridPicker').addEventListener('click', function(e) {
  const item = e.target.closest('.img-pick-item');
  if (!item) return;
  // Deselect all
  this.querySelectorAll('.img-pick-item').forEach(el => el.classList.remove('selected'));
  item.classList.add('selected');
  const src = item.dataset.src;
  document.getElementById('fImage').value = src;
  const prev = document.getElementById('imgPreview');
  prev.src = '../' + src;   // path relatif dari admin/
  prev.style.display = 'block';
  const lbl = document.getElementById('imgSelectedLabel');
  lbl.textContent = '✔ Dipilih: ' + src;
  lbl.style.display = 'block';
});

// URL eksternal
document.getElementById('fImageUrl').addEventListener('input', function() {
  document.getElementById('fImage').value = this.value;
  const prev = document.getElementById('imgPreview');
  if (this.value) { prev.src = this.value; prev.style.display = 'block'; }
  else prev.style.display = 'none';
  document.getElementById('imgSelectedLabel').style.display = 'none';
});

function resetImgPicker() {
  setImgTab('local');
  document.getElementById('imgGridPicker').querySelectorAll('.img-pick-item').forEach(el => el.classList.remove('selected'));
  document.getElementById('fImageUrl').value = '';
  document.getElementById('fImage').value = '';
  document.getElementById('imgPreview').style.display = 'none';
  document.getElementById('imgSelectedLabel').style.display = 'none';
}

function setImgPickerValue(imageUrl) {
  // Cek apakah gambar lokal
  const isLocal = imageUrl && !imageUrl.startsWith('http') && !imageUrl.startsWith('//');
  if (isLocal) {
    setImgTab('local');
    const picker = document.getElementById('imgGridPicker');
    picker.querySelectorAll('.img-pick-item').forEach(el => {
      el.classList.toggle('selected', el.dataset.src === imageUrl);
    });
    const prev = document.getElementById('imgPreview');
    prev.src = '../' + imageUrl;
    prev.style.display = 'block';
    const lbl = document.getElementById('imgSelectedLabel');
    lbl.textContent = '✔ Dipilih: ' + imageUrl;
    lbl.style.display = 'block';
  } else {
    setImgTab('url');
    document.getElementById('fImageUrl').value = imageUrl || '';
    const prev = document.getElementById('imgPreview');
    if (imageUrl) { prev.src = imageUrl; prev.style.display = 'block'; }
    else prev.style.display = 'none';
  }
  document.getElementById('fImage').value = imageUrl || '';
}



// ─── Submit Form (Create / Update) ───────────────────────────
document.getElementById('productForm').addEventListener('submit', async e => {
  e.preventDefault();
  const btn = document.getElementById('formSubmit');
  btn.textContent = 'Menyimpan…'; btn.disabled = true;

  const body = {
    name:        document.getElementById('fName').value.trim(),
    category:    document.getElementById('fCategory').value,
    badge:       document.getElementById('fBadge').value || null,
    price:       parseInt(document.getElementById('fPrice').value),
    old_price:   parseInt(document.getElementById('fOldPrice').value) || null,
    rating:      parseFloat(document.getElementById('fRating').value) || 5.0,
    reviews:     parseInt(document.getElementById('fReviews').value) || 0,
    image_url:   document.getElementById('fImage').value.trim(),
    description: document.getElementById('fDesc').value.trim(),
  };

  if (editMode) body.id = document.getElementById('fId').value;

  try {
    const res  = await fetch(API, {
      method:  editMode ? 'PUT' : 'POST',
      headers: { 'Content-Type': 'application/json' },
      body:    JSON.stringify(body)
    });
    const data = await res.json();
    if (data.success) {
      toast(data.message, 'success');
      closeForm();
      fetchProducts();
    } else {
      toast(data.error || 'Terjadi kesalahan.', 'error');
    }
  } catch { toast('Gagal menghubungi server.', 'error'); }
  finally { btn.textContent = editMode ? 'Perbarui Produk' : 'Simpan Produk'; btn.disabled = false; }
});

// ─── Delete ───────────────────────────────────────────────────
function openConfirmDelete(id, name) {
  deleteId = id;
  document.getElementById('confirmMsg').textContent = `"${name}" akan dihapus permanen dari database.`;
  document.getElementById('confirmOverlay').classList.add('open');
}
function closeConfirm() { document.getElementById('confirmOverlay').classList.remove('open'); deleteId = null; }

document.getElementById('confirmNo').addEventListener('click', closeConfirm);
document.getElementById('confirmOverlay').addEventListener('click', e => { if (e.target===e.currentTarget) closeConfirm(); });

document.getElementById('confirmYes').addEventListener('click', async () => {
  if (!deleteId) return;
  try {
    const res  = await fetch(`${API}?id=${deleteId}`, { method: 'DELETE' });
    const data = await res.json();
    if (data.success) { toast(data.message, 'success'); fetchProducts(); }
    else toast(data.error, 'error');
  } catch { toast('Gagal menghapus produk.', 'error'); }
  closeConfirm();
});

// ─── Filter listeners ─────────────────────────────────────────
document.getElementById('adminSearch').addEventListener('input', applyFilter);
document.getElementById('adminFilter').addEventListener('change', applyFilter);

// ─── Init ─────────────────────────────────────────────────────
fetchProducts();
</script>
</body>
</html>