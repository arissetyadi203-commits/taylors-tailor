// Load right after the Tailwind CDN <script> so the config applies.
tailwind.config = { theme: { extend: { fontFamily: {
  display: ['"Playfair Display"', 'serif'],
  sans: ['"DM Sans"', 'Inter', 'system-ui', 'sans-serif']
} } } };

const TT = {
  KEY: 'tt_cart',
  SHIPPING: 35000, // synced from api/config.php on TT.ready
  demoMode: true,
  appEnv: 'development',
  esc: s => String(s ?? '').replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c])),
  idr: n => 'Rp ' + Math.round(Number(n) || 0).toLocaleString('id-ID'),
  products: [
    { id: 1, name: 'Setelan Dua Potong', englishName: 'Bespoke Two-Piece Suit', fabric: 'Wol Italia · charcoal', price: 6500000, lead_days: 7, category: 'Setelan', image: 'assets/media/product-suit.jpg', description: 'Siluet klasik dengan konstruksi yang mengikuti bentuk tubuh.' },
    { id: 2, name: 'Kemeja Batik Slim', englishName: 'Batik Slim Shirt', fabric: 'Katun cap · motif pilihan', price: 1250000, lead_days: 3, category: 'Kemeja', image: 'assets/media/product-batik.jpg', description: 'Batik berkarakter dengan potongan rapi untuk dipakai sehari-hari.' },
    { id: 3, name: 'Celana Tapered', englishName: 'Tapered Trousers', fabric: 'Gabardine stretch · hitam', price: 1450000, lead_days: 4, category: 'Celana', image: 'assets/media/product-trousers.jpg', description: 'Potongan tapered yang nyaman, dibuat pas hingga panjangnya.' }
  ],
  productLoadError: '',
  unavailableItems: [],
  ready: null,
  load() {
    try {
      const c = JSON.parse(localStorage.getItem(this.KEY));
      if (Array.isArray(c)) {
        this.unavailableItems = c.filter(i => !this.products.some(p => p.id === Number(i.id)));
        return c.filter(i => this.products.some(p => p.id === Number(i.id))).map(i => {
          const product = this.products.find(p => p.id === Number(i.id));
          return { ...i, name: product.name, englishName: product.englishName || product.name, fabric: product.fabric, price: product.price, image: product.image || '' };
        });
      }
    } catch (e) {}
    return [];
  },
  showCatalogError() {
    const message = document.createElement('p');
    message.setAttribute('role', 'alert');
    message.className = 'mx-auto my-6 max-w-6xl rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800';
    message.textContent = 'Katalog belum dapat dimuat. Muat ulang halaman atau coba lagi nanti.';
    (document.querySelector('main') || document.body).prepend(message);
  },
  showUnavailableCart() {
    const message = document.createElement('p');
    message.setAttribute('role', 'alert');
    message.className = 'mx-auto my-6 max-w-6xl rounded-xl border border-amber-300 bg-amber-50 p-4 text-sm text-amber-900';
    message.append('Ada produk di keranjang yang sudah tidak tersedia. Periksa dan perbarui keranjang sebelum melanjutkan. ');
    const link = document.createElement('a');
    link.href = 'cart.html';
    link.className = 'font-bold underline';
    link.textContent = 'Buka keranjang';
    message.append(link);
    (document.querySelector('main') || document.body).prepend(message);
  },
  removeUnavailable() {
    const cart = this.load();
    this.save(cart);
    this.unavailableItems = [];
  },
  save(c) { try { localStorage.setItem(this.KEY, JSON.stringify(c)); } catch (e) {} },
  add(id, qty = 1) {
    const product = this.products.find(p => p.id === Number(id));
    if (!product) return null;
    const cart = this.load(), item = cart.find(i => Number(i.id) === product.id);
    if (item) item.qty = Math.min(Number(item.qty) + Number(qty), 10);
    else cart.push({ id: product.id, name: product.name, englishName: product.englishName || product.name, fabric: product.fabric, price: product.price, qty: Math.min(Math.max(1, Number(qty)), 10) });
    this.save(cart);
    this.updateCartBadges();
    return product;
  },
  totals(c) {
    const subtotal = c.reduce((a, i) => a + i.price * i.qty, 0);
    const shipping = c.length ? this.SHIPPING : 0;
    return { subtotal, shipping, total: subtotal + shipping };
  },
  updateCartBadges() {
    const count = this.load().reduce((n, i) => n + Number(i.qty), 0);
    document.querySelectorAll('#cart-count, [data-tt-cart-count]').forEach(el => {
      el.textContent = count ? `(${count})` : '';
    });
    const badge = document.getElementById('tt-drawer-count');
    if (badge) badge.textContent = count ? `${count}` : '0';
  },
  header(step) {
    const S = [
      { label: 'Keranjang', href: 'cart.html' },
      { label: 'Kontak', href: 'checkout.html' },
      { label: 'Pengiriman', href: 'shipping.html' },
      { label: 'Pembayaran', href: 'payment.html' },
      { label: 'Selesai', href: 'confirmation.html' }
    ];
    const canBack = step < 5;
    document.getElementById('hdr').innerHTML =
      `<div class="flex flex-wrap items-center justify-between gap-4 mb-8 md:mb-10 border-b border-stone-200/90 pb-5">
        <a href="index.html" class="font-display font-bold tracking-tight text-xl md:text-2xl text-[#242821]">Taylor's <span class="text-amber-700">Tailor</span></a>
        <ol aria-label="Progres pemesanan" class="flex items-center gap-1.5 sm:gap-2.5 text-xs font-semibold order-3 md:order-2 w-full md:w-auto justify-between md:justify-center pt-2 md:pt-0 border-t border-stone-200/60 md:border-0">${S.map((s, i) => {
          const num = i + 1;
          const active = num === step;
          const done = num < step;
          const badge = `<span class="w-6 h-6 sm:w-7 sm:h-7 rounded-full grid place-items-center shrink-0 text-[11px] transition-colors ${active ? 'bg-amber-500 text-gray-900 ring-4 ring-amber-100' : done ? 'bg-gray-900 text-white' : 'bg-stone-200/70 text-stone-500'}">${done ? '✓' : num}</span>`;
          const text = `<span class="${active ? 'text-gray-900' : done ? 'hidden sm:inline text-stone-700' : 'hidden sm:inline text-stone-400'}">${s.label}</span>`;
          const inner = `${badge}${text}`;
          const cls = `flex items-center gap-1.5 sm:gap-2 ${done && canBack ? 'hover:text-amber-800' : ''}`;
          return `<li class="flex items-center gap-1.5 sm:gap-2.5">${done && canBack ? `<a href="${s.href}" class="${cls}">${inner}</a>` : `<span class="${cls}">${inner}</span>`}${num < S.length ? `<span aria-hidden="true" class="hidden lg:block w-5 h-px ${done ? 'bg-gray-900' : 'bg-stone-300'}"></span>` : ''}</li>`;
        }).join('')}</ol>
        <div data-tt-lang-mount class="order-2 md:order-3 flex items-center"></div>
      </div>`;
    if (window.TTi18nMount) window.TTi18nMount();
  },
  siteHeader(active = 'home') {
    const el = document.getElementById('site-header');
    if (!el) return;
    const linkCls = key => key === active
      ? 'text-[#242821] font-semibold relative after:content-[""] after:absolute after:left-0 after:right-0 after:-bottom-1 after:h-[1.5px] after:bg-amber-700'
      : 'text-stone-600 hover:text-[#242821] font-medium';
    el.className = 'tt-sticky-header sticky top-0 z-40 bg-[#f8f7f3]/90 backdrop-blur-md border-b border-stone-200/80 transition-shadow';
    el.innerHTML = `
      <div class="max-w-7xl mx-auto px-5 md:px-10 h-16 md:h-[72px] flex items-center justify-between gap-4">
        <a href="index.html" class="font-display text-xl md:text-2xl font-bold tracking-tight text-[#242821] shrink-0">Taylor's <span class="text-amber-700">Tailor</span></a>
        <nav aria-label="Navigasi utama" class="hidden md:flex items-center gap-8 text-sm">
          <a href="index.html#koleksi" class="${linkCls('home')}">Koleksi</a>
          <a href="measurements.html" class="${linkCls('measurements')}">Isi ukuran</a>
          <a href="track.html" class="${linkCls('track')}">Lacak pesanan</a>
        </nav>
        <div class="flex items-center gap-2 sm:gap-3">
          <div data-tt-lang-mount class="flex items-center"></div>
          <button type="button" id="tt-cart-trigger" aria-label="Buka keranjang" class="inline-flex items-center gap-2 rounded-full bg-white border border-stone-300/90 px-3.5 sm:px-4 py-2 text-xs sm:text-sm font-semibold text-[#242821] hover:border-gray-900 shadow-xs cursor-pointer">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/><path d="M3 6h18"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
            <span class="hidden sm:inline">Keranjang</span>
            <span id="cart-count" class="text-amber-800 font-bold tabular-nums"></span>
          </button>
          <button type="button" id="tt-menu-trigger" aria-label="Buka menu navigasi" aria-expanded="false" class="md:hidden inline-flex items-center justify-center w-9 h-9 rounded-full bg-white border border-stone-300/90 text-[#242821] hover:border-gray-900 cursor-pointer">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
          </button>
        </div>
      </div>`;
    this._ensureDrawers();
    this.updateCartBadges();
    if (window.TTi18nMount) window.TTi18nMount();
  },
  _ensureDrawers() {
    if (!document.getElementById('tt-mobile-drawer')) {
      const m = document.createElement('div');
      m.id = 'tt-mobile-drawer';
      m.className = 'tt-drawer-root fixed inset-0 z-50 hidden';
      m.setAttribute('aria-hidden', 'true');
      m.innerHTML = `
        <div class="tt-drawer-backdrop fixed inset-0 bg-[#1a1d18]/45 backdrop-blur-xs" data-tt-close-menu></div>
        <aside role="dialog" aria-modal="true" aria-label="Menu navigasi" class="tt-drawer-panel fixed inset-y-0 right-0 w-[min(20rem,88vw)] bg-[#f8f7f3] border-l border-stone-200 shadow-2xl flex flex-col">
          <div class="flex items-center justify-between px-6 h-16 border-b border-stone-200">
            <span class="font-display text-lg font-bold">Taylor's <span class="text-amber-700">Tailor</span></span>
            <button type="button" data-tt-close-menu aria-label="Tutup menu" class="w-9 h-9 rounded-full grid place-items-center text-stone-600 hover:bg-stone-200/70 text-xl">×</button>
          </div>
          <nav class="flex-1 px-6 py-6 flex flex-col gap-1 text-base font-medium">
            <a href="index.html#koleksi" data-tt-close-menu class="rounded-xl px-3 py-3 hover:bg-white">Koleksi</a>
            <a href="measurements.html" class="rounded-xl px-3 py-3 hover:bg-white">Isi ukuran</a>
            <a href="track.html" class="rounded-xl px-3 py-3 hover:bg-white">Lacak pesanan</a>
            <a href="cart.html" class="rounded-xl px-3 py-3 hover:bg-white">Keranjang</a>
            <div class="my-3 border-t border-stone-200"></div>
            <a href="admin/" class="rounded-xl px-3 py-3 text-sm text-stone-500 hover:bg-white hover:text-[#242821]">Studio staf</a>
          </nav>
          <p class="px-6 py-4 border-t border-stone-200 text-xs text-stone-500">Made-to-Measure Atelier · Jakarta</p>
        </aside>`;
      document.body.appendChild(m);
    }
    if (!document.getElementById('tt-cart-drawer')) {
      const c = document.createElement('div');
      c.id = 'tt-cart-drawer';
      c.className = 'tt-drawer-root fixed inset-0 z-50 hidden';
      c.setAttribute('aria-hidden', 'true');
      c.innerHTML = `
        <div class="tt-drawer-backdrop fixed inset-0 bg-[#1a1d18]/45 backdrop-blur-xs" data-tt-close-cart></div>
        <aside role="dialog" aria-modal="true" aria-label="Keranjang Anda" class="tt-drawer-panel fixed inset-y-0 right-0 w-[min(27rem,94vw)] bg-[#f8f7f3] border-l border-stone-200 shadow-2xl flex flex-col">
          <div class="flex items-center justify-between px-6 py-5 border-b border-stone-200 bg-white/80">
            <div>
              <p class="text-[11px] font-bold uppercase tracking-[.18em] text-amber-800">Sebelum dijahit</p>
              <h2 class="font-display text-2xl font-bold leading-tight mt-0.5">Keranjang Anda <span class="text-sm font-sans font-semibold text-stone-500">(<span id="tt-drawer-count">0</span>)</span></h2>
            </div>
            <button type="button" data-tt-close-cart aria-label="Tutup keranjang" class="w-9 h-9 rounded-full grid place-items-center text-stone-600 hover:bg-stone-100 text-xl cursor-pointer">×</button>
          </div>
          <div id="tt-drawer-body" class="flex-1 overflow-y-auto px-6 py-5 space-y-3.5"></div>
          <div id="tt-drawer-footer" class="border-t border-stone-200 bg-white px-6 py-5"></div>
        </aside>`;
      document.body.appendChild(c);

      c.addEventListener('click', e => {
        if (e.target.closest('[data-tt-close-cart]')) { this.closeCartDrawer(); return; }
        const btn = e.target.closest('[data-drawer-act]');
        if (!btn) return;
        let cart = this.load();
        const id = Number(btn.dataset.id);
        const item = cart.find(x => Number(x.id) === id);
        if (!item) return;
        if (btn.dataset.drawerAct === 'inc') item.qty = Math.min(item.qty + 1, 10);
        if (btn.dataset.drawerAct === 'dec') item.qty = Math.max(item.qty - 1, 1);
        if (btn.dataset.drawerAct === 'del') cart = cart.filter(x => Number(x.id) !== id);
        this.save(cart);
        this.updateCartBadges();
        this.renderCartDrawer();
      });
    }
    if (!this._globalBound) {
      this._globalBound = true;
      document.addEventListener('click', e => {
        if (e.target.closest('#tt-cart-trigger')) { e.preventDefault(); this.openCartDrawer(); }
        if (e.target.closest('#tt-menu-trigger')) { this.openMenuDrawer(); }
        if (e.target.closest('[data-tt-close-menu]')) { this.closeMenuDrawer(); }
      });
      document.addEventListener('keydown', e => {
        if (e.key === 'Escape') {
          this.closeCartDrawer();
          this.closeMenuDrawer();
        }
      });
    }
  },
  openMenuDrawer() {
    const root = document.getElementById('tt-mobile-drawer');
    if (!root) return;
    root.classList.remove('hidden');
    requestAnimationFrame(() => root.classList.add('is-open'));
    root.setAttribute('aria-hidden', 'false');
    document.body.style.overflow = 'hidden';
    const trigger = document.getElementById('tt-menu-trigger');
    if (trigger) trigger.setAttribute('aria-expanded', 'true');
  },
  closeMenuDrawer() {
    const root = document.getElementById('tt-mobile-drawer');
    if (!root || root.classList.contains('hidden')) return;
    root.classList.remove('is-open');
    root.setAttribute('aria-hidden', 'true');
    document.body.style.overflow = '';
    const trigger = document.getElementById('tt-menu-trigger');
    if (trigger) trigger.setAttribute('aria-expanded', 'false');
    setTimeout(() => root.classList.add('hidden'), 260);
  },
  openCartDrawer() {
    this._ensureDrawers();
    this.renderCartDrawer();
    const root = document.getElementById('tt-cart-drawer');
    if (!root) return;
    root.classList.remove('hidden');
    requestAnimationFrame(() => root.classList.add('is-open'));
    root.setAttribute('aria-hidden', 'false');
    document.body.style.overflow = 'hidden';
  },
  closeCartDrawer() {
    const root = document.getElementById('tt-cart-drawer');
    if (!root || root.classList.contains('hidden')) return;
    root.classList.remove('is-open');
    root.setAttribute('aria-hidden', 'true');
    document.body.style.overflow = '';
    setTimeout(() => root.classList.add('hidden'), 260);
  },
  renderCartDrawer() {
    const body = document.getElementById('tt-drawer-body');
    const footer = document.getElementById('tt-drawer-footer');
    if (!body || !footer) return;
    const cart = this.load();
    this.updateCartBadges();
    if (!cart.length) {
      body.innerHTML = `<div class="rounded-2xl border border-dashed border-stone-300 bg-white/80 p-8 text-center mt-6">
        <p class="font-display text-2xl text-[#242821]">Belum ada busana di keranjang.</p>
        <p class="text-sm text-stone-600 mt-2 leading-relaxed">Lihat koleksi dan pilih busana yang ingin dibuat khusus untuk Anda.</p>
      </div>`;
      footer.innerHTML = `<a href="index.html#koleksi" data-tt-close-cart class="block text-center bg-gray-900 hover:bg-amber-800 text-white rounded-xl py-3.5 text-sm font-bold">Jelajahi koleksi</a>`;
      return;
    }
    const t = this.totals(cart);
    body.innerHTML = cart.map(it => {
      const p = this.products.find(x => x.id === Number(it.id));
      const img = p ? p.image : (it.image || '');
      const name = p ? p.name : it.name;
      return `<article class="bg-white rounded-2xl border border-stone-200/90 p-3.5 flex gap-3.5 shadow-xs">
        <img src="${this.esc(img)}" alt="${this.esc(name)}" class="w-20 h-24 rounded-xl object-cover object-top bg-stone-100 shrink-0">
        <div class="flex-1 min-w-0 flex flex-col">
          <div class="flex items-start justify-between gap-2">
            <h3 class="font-display font-semibold text-base leading-snug text-[#242821] truncate">${this.esc(name)}</h3>
            <button type="button" data-drawer-act="del" data-id="${it.id}" class="text-xs text-stone-400 hover:text-red-700 shrink-0 cursor-pointer">Hapus</button>
          </div>
          <p class="text-xs text-stone-500 mt-0.5 truncate">${this.esc(it.fabric)}</p>
          <div class="mt-auto pt-3 flex items-center justify-between gap-2">
            <div class="inline-flex items-center rounded-lg border border-stone-200 bg-stone-50 p-0.5">
              <button type="button" data-drawer-act="dec" data-id="${it.id}" aria-label="Kurangi jumlah" class="w-7 h-7 rounded-md hover:bg-white text-sm font-bold cursor-pointer">−</button>
              <span class="w-6 text-center text-xs font-semibold tabular-nums">${it.qty}</span>
              <button type="button" data-drawer-act="inc" data-id="${it.id}" aria-label="Tambah jumlah" class="w-7 h-7 rounded-md hover:bg-white text-sm font-bold cursor-pointer">+</button>
            </div>
            <b class="text-sm font-bold tabular-nums">${this.idr(it.price * it.qty)}</b>
          </div>
        </div>
      </article>`;
    }).join('');
    footer.innerHTML = `
      <dl class="space-y-2 text-sm">
        <div class="flex justify-between text-stone-600"><dt>Subtotal</dt><dd class="font-medium text-[#242821] tabular-nums">${this.idr(t.subtotal)}</dd></div>
        <div class="flex justify-between text-stone-600"><dt>Estimasi ongkir</dt><dd class="font-medium text-[#242821] tabular-nums">${this.idr(t.shipping)}</dd></div>
      </dl>
      <div class="border-t border-stone-200 mt-3 pt-3 flex justify-between items-baseline">
        <span class="font-semibold text-sm">Total</span>
        <strong class="font-display text-2xl tabular-nums">${this.idr(t.total)}</strong>
      </div>
      <a href="checkout.html" class="block mt-4 text-center bg-gray-900 hover:bg-amber-800 text-white rounded-xl py-3.5 text-sm font-bold">Lanjut checkout</a>
      <a href="cart.html" class="block mt-2.5 text-center text-xs font-semibold text-stone-600 hover:text-[#242821] underline underline-offset-4">Lihat halaman keranjang</a>
      <p class="text-[11px] text-stone-500 mt-3 text-center">Checkout tanpa akun · ukuran dilengkapi setelah pesanan dibuat.</p>`;
  }
};

TT.ready = Promise.all([
  fetch('api/products.php', { headers: { Accept: 'application/json' } })
    .then(async response => {
      const data = await response.json();
      if (!response.ok || !Array.isArray(data.products)) throw new Error(data.error || 'Katalog belum dapat dimuat.');
      TT.products = data.products;
    }),
  fetch('api/config.php', { headers: { Accept: 'application/json' } })
    .then(async response => {
      if (!response.ok) return;
      const cfg = await response.json();
      if (typeof cfg.shipping_fee === 'number' && cfg.shipping_fee >= 0) TT.SHIPPING = cfg.shipping_fee;
      if (typeof cfg.demo_mode === 'boolean') TT.demoMode = cfg.demo_mode;
      if (typeof cfg.app_env === 'string' && cfg.app_env) TT.appEnv = cfg.app_env;
    })
    .catch(() => {})
]).catch(error => {
  TT.productLoadError = error.message || 'Katalog belum dapat dimuat dari database.';
  TT.products = [];
});

const globalStyle = document.createElement('style');
globalStyle.textContent = `
  :root{color-scheme:light;--tt-ease:cubic-bezier(0.16,1,0.3,1)}
  html{scroll-behavior:smooth}
  body{background:#f8f7f3!important;color:#242821!important;font-family:'DM Sans',Inter,system-ui,sans-serif;text-rendering:optimizeLegibility;-webkit-font-smoothing:antialiased}
  ::selection{background:#fde68a;color:#242821}
  .tabular-nums{font-variant-numeric:tabular-nums}
  a,button,input,select,textarea{transition:color .2s ease,background-color .2s ease,border-color .2s ease,box-shadow .2s ease,transform .2s var(--tt-ease)}
  button:focus-visible,a:focus-visible,input:focus-visible,select:focus-visible,textarea:focus-visible,[role=radio]:focus-visible{outline:2.5px solid #b7791f;outline-offset:3px}
  button:disabled{cursor:not-allowed}
  .rounded-3xl{border-radius:1.15rem!important}
  .tt-field{width:100%;margin-top:.375rem;border:1px solid #d6d3d1;border-radius:.75rem;background:#fff;padding:.75rem .95rem;font-size:.9375rem;color:#242821;outline:none}
  .tt-field:focus{border-color:#b7791f;box-shadow:0 0 0 3px #fef3c7}
  .tt-field.is-valid{border-color:#15803d}
  .tt-field.is-invalid{border-color:#b91c1c;background:#fef2f2}
  .tt-card{background:#fff;border:1px solid #e7e5e0;border-radius:1.15rem;box-shadow:0 1px 2px rgba(36,40,33,.04)}
  .tt-drawer-root .tt-drawer-backdrop{opacity:0;transition:opacity .28s ease}
  .tt-drawer-root .tt-drawer-panel{transform:translateX(100%);transition:transform .34s var(--tt-ease)}
  .tt-drawer-root.is-open .tt-drawer-backdrop{opacity:1}
  .tt-drawer-root.is-open .tt-drawer-panel{transform:translateX(0)}
  .tt-modal-root .tt-modal-backdrop{opacity:0;transition:opacity .25s ease}
  .tt-modal-root .tt-modal-card{opacity:0;transform:translateY(14px) scale(.985);transition:opacity .28s var(--tt-ease),transform .32s var(--tt-ease)}
  .tt-modal-root.is-open .tt-modal-backdrop{opacity:1}
  .tt-modal-root.is-open .tt-modal-card{opacity:1;transform:translateY(0) scale(1)}
  .tt-sticky-header.is-scrolled{box-shadow:0 6px 24px -14px rgba(36,40,33,.18)}
  @media(prefers-reduced-motion:reduce){html{scroll-behavior:auto}*,*::before,*::after{animation-duration:.01ms!important;animation-iteration-count:1!important;transition-duration:.01ms!important}}
`;
document.head.appendChild(globalStyle);
