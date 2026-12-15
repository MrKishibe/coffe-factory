const MENU_DATA = [
  {
    id: 'cafe-caliente',
    title: 'Café',
    items: [
      { id: 'ristretto', name: 'Ristretto', price: 2 },
      { id: 'espresso', name: 'Espresso', price: 2 },
      { id: 'lungo', name: 'Lungo', price: 2 },
      { id: 'guayoyo', name: 'Guayoyo', price: 1.5 },
      { id: 'americano', name: 'Americano', price: 2 },
      { id: 'macchiato', name: 'Macchiato', price: 2.5 },
      { id: 'latte', name: 'Latte', price: 3 },
      { id: 'latte-vainilla', name: 'Latte vainilla', price: 3.5 },
      { id: 'latte-macchiato', name: 'Latte Macchiato', price: 3 },
      { id: 'capuccino', name: 'Capuccino', price: 3 },
      { id: 'mocaccino', name: 'Mocaccino', price: 3.5 },
      { id: 'bombon', name: 'Bombon', price: 5 },
      { id: 'toddy', name: 'Toddy', price: 4 }
    ]
  },
  {
    id: 'cafe-frio',
    title: 'Café Frío',
    items: [
      { id: 'parchita-coffee', name: 'Parchita coffee', price: 4 },
      { id: 'orange-coffee', name: 'Orange coffee', price: 4 },
      { id: 'aerocano', name: 'Aerocano', price: 4 },
      { id: 'latte-vainilla-frio', name: 'Latte vainilla frío', price: 5 },
      { id: 'frapumoca', name: 'Frapumoca', price: 4 },
      { id: 'caramel-macchiato-frio', name: 'Caramel Macchiato frío', price: 5 },
      { id: 'frapucchino', name: 'Frapucchino', price: 7 },
      { id: 'frapucchino-samba', name: 'Frapucchino de Samba', price: 8 },
      { id: 'frapucchino-oreo', name: 'Frapucchino de Oreo', price: 8 },
      { id: 'toddy-frio', name: 'Toddy frío', price: 6.5 }
    ]
  },
  {
    id: 'infusiones',
    title: 'Infusiones',
    items: [
      { id: 'manzanilla', name: 'Manzanilla', price: 1.5 },
      { id: 'frutos-rojos', name: 'Frutos Rojos', price: 1.5 },
      { id: 'te-verde', name: 'Té verde', price: 1.5 },
      { id: 'te-negro', name: 'Té Negro', price: 1.5 }
    ]
  },
  {
    id: 'bebidas-frias',
    title: 'Bebidas Frías',
    items: [
      { id: 'jugo-parchita', name: 'Jugo de parchita (Batido)', price: 5 },
      { id: 'jugo-melon', name: 'Jugo de melón (Batido)', price: 5 },
      { id: 'jugo-fresa', name: 'Jugo de fresa (Batido)', price: 5 },
      { id: 'jugo-patilla', name: 'Jugo de patilla (Batido)', price: 5 },
      { id: 'jugo-lechosa', name: 'Jugo de lechosa (Batido)', price: 5 },
      { id: 'jugo-pina', name: 'Jugo de piña (Batido)', price: 5 },
      { id: 'limonada', name: 'Limonada', price: 6 },
      { id: 'merengada-pina', name: 'Merengada de piña', price: 7 },
      { id: 'merengada-fresa', name: 'Merengada de fresa', price: 7 },
      { id: 'merengada-melon', name: 'Merengada de melón', price: 7 },
      { id: 'merengada-lechosa', name: 'Merengada de lechosa', price: 7 },
      { id: 'merengada-samba', name: 'Merengada de Samba', price: 8 },
      { id: 'merengada-oreo', name: 'Merengada de Oreo', price: 8 }
    ]
  },
  {
    id: 'bubble-tea',
    title: 'Bubble Tea',
    items: [
      { id: 'bubble-tea', name: 'Bubble tea', cn: '珍珠奶茶', price: 6 },
      { id: 'bubble-tea-verde', name: 'Bubble tea de té verde', cn: '柠檬清茶', price: 6 },
      { id: 'boya-tea', name: 'Boya tea', cn: '伯牙绝弦', price: 6 },
      { id: 'guihua-tea', name: 'Guihua tea', cn: '桂馥兰香', price: 6 },
      { id: 'fusion-tea', name: 'Fusion tea', cn: '烧仙草奶茶', price: 7 },
      { id: 'super-fruta-tea', name: 'Super fruta tea', cn: '超级水果茶', price: 7 },
      { id: 'matcha', name: 'Matcha', cn: '抹茶奶茶', price: 7 },
      { id: 'fresa-tea-coco', name: 'Fresa tea con coco', cn: '草莓椰椰', price: 7 },
      { id: 'mango-tea-coco', name: 'Mango tea con coco', cn: '芒果椰椰', price: 7 },
      { id: 'yogurt-tea-fresa', name: 'Yogurt tea con fresa', cn: '草莓益生菌', price: 7 },
      { id: 'yogurt-tea-parchita', name: 'Yogurt tea con parchita', cn: '百香果益生菌', price: 7 },
      { id: 'uva-tea', name: 'Uva tea', cn: '多肉葡萄', price: 7 },
      { id: 'naranja-tea', name: 'Naranja tea', cn: '满杯香橙', price: 7 },
      { id: 'lemon-tea', name: 'Lemon tea', cn: '柠檬茶', price: 4.5 },
      { id: 'lemon-tea-parchita', name: 'Lemon tea con parchita', cn: '百香柠檬茶', price: 5 }
    ]
  },
  {
    id: 'desayunos',
    title: 'Desayunos',
    items: [
      {
        id: 'arepas',
        name: 'Arepas',
        variants: [
          { label: 'Carne Mechada', price: 3.5 },
          { label: 'Pollo', price: 3.5 },
          { label: 'Jamón y queso', price: 3 }
        ]
      },
      {
        id: 'sandwich-deli',
        name: 'Sandwich Deli',
        variants: [
          { label: 'Con huevo', price: 4 },
          { label: 'Con pollo', price: 5 }
        ]
      },
      {
        id: 'empanada',
        name: 'Empanada',
        variants: [
          { label: 'Carne mechada', price: 3 },
          { label: 'Pollo', price: 3 },
          { label: 'Jamón y queso', price: 2.5 }
        ]
      }
    ]
  },
  {
    id: 'entradas',
    title: 'Entradas',
    items: [
      {
        id: 'ensalada-cesar',
        name: 'Ensalada César',
        variants: [
          { label: 'Clásica', price: 8 },
          { label: 'Con pollo', price: 9.5 }
        ]
      },
      { id: 'tequenos', name: 'Tequeños', price: 5 },
      { id: 'tortilla', name: 'Tortilla', price: 5 },
      { id: 'club-house', name: 'Club house', price: 9 },
      { id: 'hamburguesa-crispi', name: 'Hamburguesa Crispi', price: 8 },
      {
        id: 'hamburguesa-cf',
        name: 'Hamburguesa Coffee Factory',
        desc: 'Lleva pan de molde de mantequilla con carne de 200gm, tocineta, queso amarillo, jamón y cebolla caramelizada.',
        price: 10
      },
      { id: 'hamburguesa-clasica', name: 'Hamburguesa clásica', price: 7 },
      { id: 'papas-fritas', name: 'Papas fritas', price: 5 },
      { id: 'nuggets', name: 'Nuggets', price: 12 }
    ]
  },
  {
    id: 'comida-china',
    title: 'Comida China',
    items: [
      { id: 'croquetas-pulpo', name: 'Croquetas de pulpo', price: 14 },
      { id: 'enrollado-pollo', name: 'Enrollado de pollo', price: 8 },
      { id: 'cajita-crocante', name: 'Cajita crocante', price: 9.5 },
      { id: 'cajita-mixta', name: 'Cajita mixta', price: 9.5 },
      { id: 'cajita-batata', name: 'Cajita de batata', price: 5 },
      { id: 'croquetas-curri', name: 'Croquetas curri', price: 8 },
      { id: 'maiz-guangdong', name: 'Maíz de guangdong', price: 8 },
      { id: 'liangban', name: 'Liangban', price: 9.5 },
      { id: 'liangban-pollo', name: 'Liangban de pollo', price: 8.5 },
      { id: 'sopa-wonton', name: 'Sopa wonton', price: 8 },
      { id: 'sopa-wonton-pescado', name: 'Sopa wonton de pescado', desc: 'Wonton de pescado, masa de pescado rellena de cerdo y sopa de vegetales.', price: 12 },
      { id: 'sopa-pasta-carne', name: 'Sopa de pasta con carne', desc: 'Pasta de salsa blanca de res guisada y sopa con lechuga.', price: 10 },
      { id: 'sopa-pasta', name: 'Sopa de pasta', desc: 'Pasta blanca gruesa con carne de cerdo y sopa de vegetales.', price: 10 },
      { id: 'sopa-pasta-pato', name: 'Sopa de pasta con pato', price: 12 },
      { id: 'sopa-picante', name: 'Sopa picante', desc: 'Sopa de res al curry.', price: 12 },
      { id: 'sopa-pasta-picante', name: 'Sopa de pasta picante', desc: 'Bowl de fideos picantes con cerdo, vegetales y huevo frito.', price: 12 },
      { id: 'pasta-salsa-xo', name: 'Pasta con salsa xo', price: 9.5 },
      {
        id: 'ravioli-cerdo',
        name: 'Ravioli relleno de carne/cerdo',
        desc: 'Raviolis rellenos de carne de cerdo y cebollín.',
        variants: [
          { label: 'Pequeño (P)', price: 8 },
          { label: 'Grande (G)', price: 10 }
        ]
      },
      { id: 'raviolis-maiz', name: 'Raviolis de maíz', desc: 'Dumplings rellenos de carne de cerdo con maíz y zanahoria.', price: 8 },
      { id: 'pasta-salteada', name: 'Pasta salteada', desc: 'Fideos de arroz salteados con carne de res.', price: 10 },
      { id: 'arroz-chino', name: 'Arroz chino', price: 5 },
      {
        id: 'pollo-broster',
        name: 'Pollo broster',
        variants: [
          { label: '8 piezas', price: 10 },
          { label: '12 piezas', price: 13 }
        ]
      },
      { id: 'cotufa-pollo', name: 'Cotufa de pollo', price: 7 }
    ]
  }
];

let bcvRate = null;
let bcvSourceLabel = 'Consultando API oficial...';
let bcvStatus = 'loading';
let activeCategory = 'all';
let searchQuery = '';
const selectedVariants = {};
const cart = new Map();

function formatUsd(val) {
  return '$' + Number(val).toFixed(2);
}

function formatBs(usdVal) {
  if (!bcvRate || bcvRate <= 0) return 'Bs. --';
  const bs = usdVal * bcvRate;
  return 'Bs. ' + bs.toLocaleString('es-VE', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
}

function updateBcvBadgeUI() {
  const dot = document.getElementById('bcvDot');
  const rateText = document.getElementById('bcvRateText');
  const sourceText = document.getElementById('bcvSourceText');

  dot.className = 'bcv-dot' + (bcvStatus === 'online' ? ' online' : bcvStatus === 'manual' ? ' manual' : '');

  if (bcvRate && bcvRate > 0) {
    rateText.textContent = 'Tasa BCV: Bs. ' + bcvRate.toLocaleString('es-VE', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
  } else {
    rateText.textContent = 'Tasa BCV: Sin conexión';
  }
  sourceText.textContent = bcvSourceLabel;
}

async function fetchBcvRate() {
  bcvStatus = 'loading';
  bcvSourceLabel = 'Consultando API oficial...';
  updateBcvBadgeUI();

  const endpoints = [
    {
      url: 'https://ve.dolarapi.com/v1/dolares/oficial',
      parse: (data) => ({
        rate: Number(data.promedio),
        date: data.fechaActualizacion ? new Date(data.fechaActualizacion).toLocaleDateString('es-VE') : 'Hoy'
      })
    },
    {
      url: 'https://pydolarve.org/api/v1/dollar?page=bcv',
      parse: (data) => {
        const usd = data && data.monitors && data.monitors.usd;
        return usd ? { rate: Number(usd.price), date: usd.last_update || 'BCV' } : null;
      }
    }
  ];

  for (const ep of endpoints) {
    try {
      const res = await fetch(ep.url, { cache: 'no-store' });
      if (!res.ok) continue;
      const json = await res.json();
      const parsed = ep.parse(json);
      if (parsed && parsed.rate > 0) {
        bcvRate = parsed.rate;
        bcvStatus = 'online';
        bcvSourceLabel = 'Oficial BCV • ' + parsed.date;
        localStorage.setItem('cf_last_bcv_rate', String(bcvRate));
        updateBcvBadgeUI();
        renderAll();
        return;
      }
    } catch (e) {}
  }

  const cached = Number(localStorage.getItem('cf_last_bcv_rate'));
  if (cached > 0) {
    bcvRate = cached;
    bcvStatus = 'manual';
    bcvSourceLabel = 'Última tasa guardada (toca ✎ para editar)';
  } else {
    bcvRate = null;
    bcvStatus = 'error';
    bcvSourceLabel = 'Toca ✎ para ingresar tasa manual';
  }
  updateBcvBadgeUI();
  renderAll();
}

function getCartKey(item, variantIndex) {
  return item.variants ? item.id + '__' + variantIndex : item.id;
}

function addItemToCart(item, variantIndex) {
  const key = getCartKey(item, variantIndex);
  const variant = item.variants ? item.variants[variantIndex] : null;
  const price = variant ? variant.price : item.price;

  if (cart.has(key)) {
    cart.get(key).qty += 1;
  } else {
    cart.set(key, {
      key,
      name: item.name,
      variantLabel: variant ? variant.label : null,
      price,
      qty: 1
    });
  }
  renderAll();
}

function changeCartQty(key, delta) {
  if (!cart.has(key)) return;
  const entry = cart.get(key);
  entry.qty += delta;
  if (entry.qty <= 0) {
    cart.delete(key);
  }
  renderAll();
}

function clearCart() {
  cart.clear();
  renderAll();
}

function renderCategoriesNav() {
  const nav = document.getElementById('catNav');
  const allBtn = document.createElement('button');
  allBtn.className = 'cat-pill' + (activeCategory === 'all' ? ' active' : '');
  allBtn.textContent = 'Todo el menú';
  allBtn.onclick = () => { activeCategory = 'all'; renderAll(); };

  nav.innerHTML = '';
  nav.appendChild(allBtn);

  MENU_DATA.forEach(cat => {
    const btn = document.createElement('button');
    btn.className = 'cat-pill' + (activeCategory === cat.id ? ' active' : '');
    btn.textContent = cat.title;
    btn.onclick = () => { activeCategory = cat.id; renderAll(); };
    nav.appendChild(btn);
  });
}

function renderMenu() {
  const container = document.getElementById('menuContainer');
  const summary = document.getElementById('filterSummary');
  const q = searchQuery.trim().toLowerCase();

  let visibleCount = 0;
  let html = '';

  MENU_DATA.forEach(cat => {
    if (activeCategory !== 'all' && activeCategory !== cat.id) return;

    const filteredItems = cat.items.filter(item => {
      if (!q) return true;
      const inName = item.name.toLowerCase().includes(q);
      const inDesc = item.desc && item.desc.toLowerCase().includes(q);
      const inVar = item.variants && item.variants.some(v => v.label.toLowerCase().includes(q));
      return inName || inDesc || inVar;
    });

    if (filteredItems.length === 0) return;
    visibleCount += filteredItems.length;

    html += '<div class="menu-section" id="sec-' + cat.id + '">';
    html += '<div class="section-header"><h2 class="section-title">' + cat.title + '</h2><div class="double-rule"></div></div>';
    html += '<div class="items-grid">';

    filteredItems.forEach(item => {
      const vIdx = selectedVariants[item.id] || 0;
      const currentPrice = item.variants ? item.variants[vIdx].price : item.price;
      const key = getCartKey(item, vIdx);
      const inCartEntry = cart.get(key);
      const qty = inCartEntry ? inCartEntry.qty : 0;

      html += '<article class="item-card ' + (qty > 0 ? 'in-cart' : '') + '">';
      html += '<div>';
      html += '<div class="item-top">';
      html += '<div><div class="item-name">' + item.name + '</div>';
      if (item.cn) html += '<span class="item-cn">' + item.cn + '</span>';
      if (item.desc) html += '<p class="item-desc">' + item.desc + '</p>';
      html += '</div>';
      html += '<div class="price-block"><span class="price-usd">' + formatUsd(currentPrice) + '</span><span class="price-bs">' + formatBs(currentPrice) + '</span></div>';
      html += '</div>';

      if (item.variants) {
        html += '<div class="variants-row">';
        item.variants.forEach((v, idx) => {
          html += '<button class="variant-chip ' + (idx === vIdx ? 'selected' : '') + '" data-action="variant" data-item="' + item.id + '" data-vidx="' + idx + '">' + v.label + ' • ' + formatUsd(v.price) + '</button>';
        });
        html += '</div>';
      }
      html += '</div>';

      html += '<div class="item-actions">';
      if (qty > 0) {
        html += '<span class="item-subtotal-hint">Subtotal: ' + formatUsd(currentPrice * qty) + '</span>';
        html += '<div class="qty-stepper">';
        html += '<button class="qty-btn minus" data-action="dec" data-key="' + key + '">−</button>';
        html += '<span class="qty-val">' + qty + '</span>';
        html += '<button class="qty-btn" data-action="inc" data-key="' + key + '">+</button>';
        html += '</div>';
      } else {
        html += '<span class="item-subtotal-hint">' + (item.variants ? item.variants[vIdx].label : 'Por unidad') + '</span>';
        html += '<button class="add-btn" data-action="add" data-item="' + item.id + '" data-vidx="' + vIdx + '">+ Agregar</button>';
      }
      html += '</div></article>';
    });

    html += '</div></div>';
  });

  if (visibleCount === 0) {
    container.innerHTML = '<div class="empty-search-msg">No se encontraron platillos con "<strong>' + searchQuery + '</strong>".</div>';
  } else {
    container.innerHTML = html;
  }

  summary.textContent = q
    ? 'Mostrando ' + visibleCount + ' resultado(s)'
    : activeCategory === 'all'
      ? 'Mostrando todo el menú (' + visibleCount + ' platillos)'
      : 'Categoría filtrada (' + visibleCount + ' platillos)';
}

function buildCartHTML() {
  if (cart.size === 0) {
    return '<div class="cart-empty">Aún no has seleccionado platillos.<br>Pulsa <strong>+ Agregar</strong> en cualquier opción del menú para calcular el total en USD y Bolívares.</div>';
  }

  let totalUsd = 0;
  let html = '<div class="cart-list">';

  cart.forEach(entry => {
    const subUsd = entry.price * entry.qty;
    totalUsd += subUsd;
    html += '<div class="cart-row">';
    html += '<div class="cart-row-info"><div class="cart-row-name">' + entry.name + '</div>';
    html += '<div class="cart-row-meta">' + (entry.variantLabel ? entry.variantLabel + ' • ' : '') + formatUsd(entry.price) + ' c/u</div></div>';
    html += '<div class="qty-stepper">';
    html += '<button class="qty-btn minus" data-action="dec" data-key="' + entry.key + '">−</button>';
    html += '<span class="qty-val">' + entry.qty + '</span>';
    html += '<button class="qty-btn" data-action="inc" data-key="' + entry.key + '">+</button>';
    html += '</div>';
    html += '<div class="cart-row-prices"><div class="cart-row-usd">' + formatUsd(subUsd) + '</div><div class="cart-row-bs">' + formatBs(subUsd) + '</div></div>';
    html += '</div>';
  });

  html += '</div>';
  html += '<div class="totals-box">';
  html += '<div class="total-line main-usd"><span>Total USD</span><span>' + formatUsd(totalUsd) + '</span></div>';
  html += '<div class="total-line main-bs"><span>Total Bolívares</span><span>' + formatBs(totalUsd) + '</span></div>';
  html += '<div class="total-rate-note">' + (bcvRate ? 'Calculado a tasa Bs. ' + bcvRate.toLocaleString('es-VE', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + ' / USD' : 'Configura una tasa BCV para ver el total en Bs.') + '</div>';
  html += '</div>';
  return html;
}

function renderCart() {
  const cartHtml = buildCartHTML();
  document.getElementById('desktopCartContent').innerHTML = cartHtml;
  document.getElementById('mobileCartContent').innerHTML = cartHtml;

  const hasItems = cart.size > 0;
  document.getElementById('desktopClearBtn').style.display = hasItems ? 'inline-block' : 'none';
  document.getElementById('mobileClearBtn').style.display = hasItems ? 'inline-block' : 'none';

  let totalCount = 0;
  let totalUsd = 0;
  cart.forEach(entry => {
    totalCount += entry.qty;
    totalUsd += entry.price * entry.qty;
  });

  document.getElementById('mobileCountBadge').textContent = totalCount;
  document.getElementById('mobileTotalUsd').textContent = formatUsd(totalUsd);
  document.getElementById('mobileTotalBs').textContent = formatBs(totalUsd);
  document.getElementById('mobileBarHint').textContent = totalCount > 0 ? totalCount + ' artículo(s) • Toca para ver desglose' : 'Toca los platos para sumar';
}

function renderAll() {
  renderCategoriesNav();
  renderMenu();
  renderCart();
}

function findItemById(id) {
  for (const cat of MENU_DATA) {
    const found = cat.items.find(i => i.id === id);
    if (found) return found;
  }
  return null;
}

document.addEventListener('click', (e) => {
  const target = e.target.closest('[data-action]');
  if (!target) return;

  const action = target.dataset.action;
  if (action === 'variant') {
    selectedVariants[target.dataset.item] = Number(target.dataset.vidx);
    renderMenu();
  } else if (action === 'add') {
    const item = findItemById(target.dataset.item);
    if (item) addItemToCart(item, Number(target.dataset.vidx));
  } else if (action === 'inc') {
    changeCartQty(target.dataset.key, 1);
  } else if (action === 'dec') {
    changeCartQty(target.dataset.key, -1);
  }
});

const searchInput = document.getElementById('searchInput');
const clearSearchBtn = document.getElementById('clearSearchBtn');

searchInput.addEventListener('input', (e) => {
  searchQuery = e.target.value;
  clearSearchBtn.classList.toggle('visible', searchQuery.length > 0);
  renderMenu();
});

clearSearchBtn.addEventListener('click', () => {
  searchQuery = '';
  searchInput.value = '';
  clearSearchBtn.classList.remove('visible');
  renderMenu();
});

document.getElementById('desktopClearBtn').addEventListener('click', clearCart);
document.getElementById('mobileClearBtn').addEventListener('click', clearCart);

const cartModal = document.getElementById('cartModal');
document.getElementById('mobileBar').addEventListener('click', () => cartModal.classList.add('open'));
document.getElementById('closeCartModalBtn').addEventListener('click', () => cartModal.classList.remove('open'));
cartModal.addEventListener('click', (e) => { if (e.target === cartModal) cartModal.classList.remove('open'); });

const rateModal = document.getElementById('rateModal');
const manualRateInput = document.getElementById('manualRateInput');

document.getElementById('openRateModalBtn').addEventListener('click', () => {
  manualRateInput.value = bcvRate ? bcvRate.toFixed(2) : '';
  rateModal.classList.add('open');
});
document.getElementById('closeRateModalBtn').addEventListener('click', () => rateModal.classList.remove('open'));
rateModal.addEventListener('click', (e) => { if (e.target === rateModal) rateModal.classList.remove('open'); });

document.getElementById('saveManualRateBtn').addEventListener('click', () => {
  const val = parseFloat(manualRateInput.value);
  if (val && val > 0) {
    bcvRate = val;
    bcvStatus = 'manual';
    bcvSourceLabel = 'Tasa manual aplicada';
    localStorage.setItem('cf_last_bcv_rate', String(bcvRate));
    updateBcvBadgeUI();
    renderAll();
    rateModal.classList.remove('open');
  }
});

document.getElementById('syncBcvBtn').addEventListener('click', () => {
  rateModal.classList.remove('open');
  fetchBcvRate();
});

renderAll();
fetchBcvRate();
