/* ============================================================
   LUMIÈRE BEAUTY STORE — app.js
   ============================================================ */

const API = 'api/products.php';

// ─── State ───────────────────────────────────────────────────
let allProducts  = [];
let cart         = [];
let activeFilter = 'all';
let searchQuery  = '';

// ─── Helpers ─────────────────────────────────────────────────
const formatRp  = n => 'Rp ' + Number(n).toLocaleString('id-ID');
const starsHtml = r => {
  const full = Math.floor(r);
  let s = '★'.repeat(full) + (r % 1 >= .5 ? '⭑' : '');
  while (s.length < 5) s += '☆';
  return s;
};
const imgSrc = url =>
  (url && (url.startsWith('http') || url.startsWith('//') || url.startsWith('data:')))
    ? url : (url || '');

// ─── Fetch Produk ────────────────────────────────────────────
async function fetchProducts() {
  const grid = document.getElementById('productGrid');
  grid.innerHTML = `<div class="loading-state"><div class="spinner"></div><p>Memuat produk…</p></div>`;
  try {
    const res = await fetch(API);
    if (!res.ok) throw new Error('Gagal mengambil data produk.');
    allProducts = await res.json();
    renderProducts();
  } catch (err) {
    grid.innerHTML = `<div class="loading-state" style="color:var(--pink-deep)">
      <p>⚠ ${err.message}<br><small>Pastikan XAMPP &amp; database sudah aktif.</small></p></div>`;
  }
}

// ─── Render Produk ───────────────────────────────────────────
function renderProducts() {
  const grid  = document.getElementById('productGrid');
  const noRes = document.getElementById('noResults');

  const filtered = allProducts.filter(p => {
    const matchCat    = activeFilter === 'all' || p.category === activeFilter;
    const matchSearch = !searchQuery
      || p.name.toLowerCase().includes(searchQuery)
      || (p.description || '').toLowerCase().includes(searchQuery);
    return matchCat && matchSearch;
  });

  if (!filtered.length) { grid.innerHTML = ''; noRes.style.display = 'block'; return; }
  noRes.style.display = 'none';

  grid.innerHTML = filtered.map((p, i) => `
    <div class="product-card" data-id="${p.id}" style="animation-delay:${i * .05}s">
      <div class="product-img-wrap">
        ${p.badge ? `<span class="product-badge badge-${p.badge}">${p.badge === 'new' ? 'New' : 'Sale'}</span>` : ''}
        <img src="${imgSrc(p.image_url)}" alt="${p.name}" loading="lazy"
             onerror="this.onerror=null;this.src='https://placehold.co/500x500/ede1d6/b86e6c?text=${encodeURIComponent(p.name.split(' ').slice(0, 2).join('+'))}'" />
      </div>
      <div class="product-info">
        <span class="product-cat">${p.category}</span>
        <h3 class="product-name">${p.name}</h3>
        <div class="product-rating">
          <span class="stars">${starsHtml(p.rating)}</span>
          <span>${p.rating} (${p.reviews})</span>
        </div>
        <div class="product-price-row">
          <span class="product-price">${formatRp(p.price)}</span>
          ${p.old_price ? `<span class="product-price-old">${formatRp(p.old_price)}</span>` : ''}
        </div>
        <div class="product-actions">
          <button class="btn-cart"   data-id="${p.id}">+ Add to Cart</button>
          <button class="btn-detail" data-id="${p.id}">View Details</button>
        </div>
      </div>
    </div>`).join('');

  document.querySelectorAll('.btn-cart').forEach(btn =>
    btn.addEventListener('click', e => {
      e.stopPropagation();
      addToCart(allProducts.find(x => x.id == btn.dataset.id));
    })
  );
  document.querySelectorAll('.btn-detail').forEach(btn =>
    btn.addEventListener('click', e => {
      e.stopPropagation();
      openModal(allProducts.find(x => x.id == btn.dataset.id));
    })
  );
  document.querySelectorAll('.product-card').forEach(card =>
    card.addEventListener('click', () =>
      openModal(allProducts.find(x => x.id == card.dataset.id))
    )
  );
}

// ═══════════════════════════════════════════════════════════
//  CART LOGIC
// ═══════════════════════════════════════════════════════════
function addToCart(p) {
  if (!p) return;
  const existing = cart.find(x => x.id == p.id);
  if (existing) existing.qty++;
  else cart.push({ ...p, qty: 1 });
  updateCartBadge();
  renderCartSidebar();
  showToast(`🛍️ ${p.name} ditambahkan ke keranjang`);
}

function removeFromCart(id) {
  cart = cart.filter(x => x.id != id);
  updateCartBadge();
  renderCartSidebar();
}

function changeQty(id, delta) {
  const item = cart.find(x => x.id == id);
  if (!item) return;
  item.qty += delta;
  if (item.qty <= 0) removeFromCart(id);
  else { updateCartBadge(); renderCartSidebar(); }
}

function clearCart() {
  cart = [];
  updateCartBadge();
  renderCartSidebar();
}

const cartTotal    = () => cart.reduce((s, x) => s + x.price * x.qty, 0);
const cartTotalQty = () => cart.reduce((s, x) => s + x.qty, 0);

function updateCartBadge() {
  const badge = document.getElementById('cartCount');
  const total = cartTotalQty();
  badge.textContent = total;
  badge.classList.toggle('visible', total > 0);
}

// ─── Render Cart Sidebar ──────────────────────────────────────
function renderCartSidebar() {
  const body = document.getElementById('cartBody');

  if (!cart.length) {
    body.innerHTML = `
      <div class="cart-empty">
        <svg width="56" height="56" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1">
          <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/>
          <line x1="3" y1="6" x2="21" y2="6"/>
          <path d="M16 10a4 4 0 0 1-8 0"/>
        </svg>
        <p>Keranjangmu masih kosong</p>
        <small>Yuk tambahkan produk favoritmu! 🌸</small>
      </div>`;
    document.getElementById('cartFooter').style.display = 'none';
    return;
  }

  body.innerHTML = cart.map(item => `
    <div class="cart-item">
      <img src="${imgSrc(item.image_url)}" alt="${item.name}"
           onerror="this.src='https://placehold.co/60x60/ede1d6/b86e6c?text=?'" />
      <div class="cart-item-info">
        <div class="cart-item-name">${item.name}</div>
        <div class="cart-item-cat">${item.category}</div>
        <div class="cart-item-price">${formatRp(item.price)}</div>
        <div class="cart-qty-row">
          <button class="qty-btn" onclick="changeQty(${item.id}, -1)">−</button>
          <span class="qty-num">${item.qty}</span>
          <button class="qty-btn" onclick="changeQty(${item.id}, +1)">+</button>
        </div>
      </div>
      <button class="cart-item-remove" onclick="removeFromCart(${item.id})" title="Hapus">✕</button>
    </div>`).join('');

  document.getElementById('cartFooter').style.display = 'block';
  document.getElementById('cartSubtotal').textContent  = formatRp(cartTotal());
  const shipping = cartTotal() >= 300000 ? 0 : 15000;
  document.getElementById('cartShipping').textContent  = shipping === 0 ? 'GRATIS 🎉' : formatRp(shipping);
  document.getElementById('cartGrandTotal').textContent = formatRp(cartTotal() + shipping);
}

// ─── Open / Close Cart ────────────────────────────────────────
function openCart() {
  renderCartSidebar();
  document.getElementById('cartSidebar').classList.add('open');
  document.getElementById('cartOverlay').classList.add('open');
  document.body.style.overflow = 'hidden';
}
function closeCart() {
  document.getElementById('cartSidebar').classList.remove('open');
  document.getElementById('cartOverlay').classList.remove('open');
  document.body.style.overflow = '';
}

// ─── Checkout ────────────────────────────────────────────────
async function checkout() {
  if (!cart.length) return;
  const btn = document.getElementById('checkoutBtn');
  btn.textContent = 'Memproses…';
  btn.disabled = true;

  const subtotal   = cartTotal();
  const shipping   = subtotal >= 300000 ? 0 : 15000;
  const grandTotal = subtotal + shipping;

  try {
    const res  = await fetch('api/cart.php', {
      method:  'POST',
      headers: { 'Content-Type': 'application/json' },
      body:    JSON.stringify({
        items:       cart.map(({ id, name, price, qty }) => ({ id, name, price, qty })),
        total:       subtotal,
        shipping:    shipping,
        grand_total: grandTotal,
      }),
    });
    const data = await res.json();
    if (data.success) {
      showToast('✅ Pesanan berhasil dibuat! Terima kasih sudah berbelanja 🌸');
      clearCart();
      closeCart();
    } else {
      showToast('⚠ ' + (data.error || 'Gagal menyimpan order.'));
    }
  } catch {
    showToast('⚠ Gagal menghubungi server. Cek koneksi XAMPP.');
  } finally {
    btn.textContent = 'Checkout Sekarang →';
    btn.disabled    = false;
  }
}

// ─── Toast ───────────────────────────────────────────────────
let toastTimer;
function showToast(msg) {
  const t = document.getElementById('toast');
  t.textContent = msg;
  t.classList.add('show');
  clearTimeout(toastTimer);
  toastTimer = setTimeout(() => t.classList.remove('show'), 3000);
}

// ─── Modal Detail ────────────────────────────────────────────
function openModal(p) {
  if (!p) return;
  document.getElementById('modalBody').innerHTML = `
    <img src="${imgSrc(p.image_url)}" alt="${p.name}" class="modal-img"
         onerror="this.src='https://placehold.co/400x400/ede1d6/b86e6c?text=${encodeURIComponent(p.name.split(' ')[0])}'" />
    <div class="modal-info">
      <div class="modal-cat">${p.category}</div>
      <h2 class="modal-name">${p.name}</h2>
      <div class="modal-rating">${starsHtml(p.rating)} ${p.rating} · ${p.reviews} ulasan</div>
      <div class="modal-price">${formatRp(p.price)}
        ${p.old_price ? `<span style="font-size:.9rem;color:var(--text-light);text-decoration:line-through;margin-left:10px">${formatRp(p.old_price)}</span>` : ''}
      </div>
      <p class="modal-desc">${p.description || ''}</p>
      <button class="btn btn-primary btn-full" id="modalAddCart">+ Add to Cart</button>
    </div>`;
  document.getElementById('modalOverlay').classList.add('open');
  document.body.style.overflow = 'hidden';
  document.getElementById('modalAddCart').onclick = () => { addToCart(p); closeModal(); };
}
function closeModal() {
  document.getElementById('modalOverlay').classList.remove('open');
  document.body.style.overflow = '';
}
document.getElementById('modalClose').addEventListener('click', closeModal);
document.getElementById('modalOverlay').addEventListener('click', e => {
  if (e.target === e.currentTarget) closeModal();
});

// ─── Navbar ──────────────────────────────────────────────────
const navbar = document.getElementById('navbar');
window.addEventListener('scroll', () => {
  navbar.classList.toggle('scrolled', window.scrollY > 20);
  const sections = ['home', 'products', 'about', 'reviews', 'contact'];
  let current = 'home';
  sections.forEach(id => {
    const el = document.getElementById(id);
    if (el && window.scrollY >= el.offsetTop - 120) current = id;
  });
  document.querySelectorAll('.nav-link').forEach(l =>
    l.classList.toggle('active', l.dataset.page === current)
  );
});

document.getElementById('hamburger').addEventListener('click', () =>
  document.getElementById('navLinks').classList.toggle('open')
);
document.querySelectorAll('.nav-link').forEach(l =>
  l.addEventListener('click', () => document.getElementById('navLinks').classList.remove('open'))
);

// ─── Cart button ─────────────────────────────────────────────
document.getElementById('cartBtn').addEventListener('click', openCart);
document.getElementById('cartOverlay').addEventListener('click', closeCart);
document.getElementById('cartCloseBtn').addEventListener('click', closeCart);
document.getElementById('cartClearBtn').addEventListener('click', () => {
  if (cart.length && confirm('Kosongkan semua keranjang?')) clearCart();
});
document.getElementById('checkoutBtn').addEventListener('click', checkout);

// ─── Search ──────────────────────────────────────────────────
const searchBar   = document.getElementById('searchBar');
const searchInput = document.getElementById('searchInput');

document.getElementById('searchToggle').addEventListener('click', () => {
  searchBar.classList.toggle('open');
  if (searchBar.classList.contains('open')) setTimeout(() => searchInput.focus(), 150);
});
document.getElementById('searchClose').addEventListener('click', () => {
  searchBar.classList.remove('open');
  searchInput.value = ''; searchQuery = '';
  renderProducts();
});
searchInput.addEventListener('input', () => {
  searchQuery = searchInput.value.toLowerCase().trim();
  renderProducts();
});

// ─── Filter ──────────────────────────────────────────────────
document.querySelectorAll('.filter-btn').forEach(btn =>
  btn.addEventListener('click', () => {
    activeFilter = btn.dataset.filter;
    document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    renderProducts();
  })
);

// ─── Contact Form ────────────────────────────────────────────
document.getElementById('contactForm').addEventListener('submit', async e => {
  e.preventDefault();
  const submitBtn = e.target.querySelector('[type="submit"]');
  const successEl = document.getElementById('formSuccess');
  submitBtn.textContent = 'Mengirim…';
  submitBtn.disabled    = true;

  const body = {
    nama:   document.getElementById('fname').value.trim(),
    email:  document.getElementById('femail').value.trim(),
    subjek: document.getElementById('fsubject').value.trim(),
    pesan:  document.getElementById('fmessage').value.trim(),
  };

  try {
    const res  = await fetch('api/contact.php', {
      method:  'POST',
      headers: { 'Content-Type': 'application/json' },
      body:    JSON.stringify(body),
    });
    const data = await res.json();
    if (data.success) {
      successEl.style.display = 'block';
      e.target.reset();
      setTimeout(() => successEl.style.display = 'none', 5000);
    } else {
      showToast('⚠ ' + (data.error || 'Gagal mengirim pesan.'));
    }
  } catch {
    showToast('⚠ Gagal menghubungi server. Cek koneksi XAMPP.');
  } finally {
    submitBtn.textContent = 'Kirim Pesan';
    submitBtn.disabled    = false;
  }
});

// ─── Scroll Reveal ───────────────────────────────────────────
// Hero sudah pakai CSS animation, jadi skip dari observer
const revealObserver = new IntersectionObserver(entries => {
  entries.forEach(entry => {
    if (entry.isIntersecting) {
      entry.target.classList.add('visible');
      revealObserver.unobserve(entry.target);
    }
  });
}, { threshold: 0, rootMargin: '0px 0px -20px 0px' });

document.querySelectorAll('.reveal').forEach(el => {
  if (!el.closest('.hero')) revealObserver.observe(el);
});

// ─── Smooth Scroll ───────────────────────────────────────────
document.querySelectorAll('a[href^="#"]').forEach(a =>
  a.addEventListener('click', e => {
    const t = document.querySelector(a.getAttribute('href'));
    if (t) { e.preventDefault(); t.scrollIntoView({ behavior: 'smooth', block: 'start' }); }
  })
);

// ─── Init ────────────────────────────────────────────────────
fetchProducts();
