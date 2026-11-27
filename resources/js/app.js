import Alpine from 'alpinejs';
import collapse from '@alpinejs/collapse';
import i18n, { LANGUAGES, formatCurrency, formatCompact, formatDate, fromNow } from './i18n.js';
import './pwa.js';

window.Alpine = Alpine;

// ─── Magics do Alpine expostos como globais ─────────────────────────────────
// As fábricas de página (dashboardPage(), ordersPage(), …) são funções
// declaradas num <script>, fora do escopo de expressão do Alpine — que é onde
// o with(scope) coloca os magics. O Alpine injeta os magics no OBJETO DE DADOS
// (injectMagics), não no window, então um `$store` ou `$t` nu dentro dessas
// funções seria ReferenceError. Espelhamos os magics em window para que elas
// continuem legíveis. Alpine.store() devolve o mesmo proxy reativo do magic,
// então os getters que leem daqui continuam reativos.
window.$store = new Proxy(
  {},
  { get: (_target, name) => (typeof name === 'string' ? Alpine.store(name) : undefined) }
);
const registerMagic = Alpine.magic.bind(Alpine);
Alpine.magic = (name, callback) => {
  registerMagic(name, callback);
  Object.defineProperty(window, `$${name}`, { configurable: true, get: () => callback() });
};

Alpine.plugin(collapse);

// ─── localStorage helpers (mirror zustand persist) ──────────────────────────
function load(key, fallback) {
  try {
    const raw = localStorage.getItem(key);
    if (!raw) return fallback;
    const parsed = JSON.parse(raw);
    // zustand persist wraps state in { state, version }
    return parsed && parsed.state ? parsed.state : parsed;
  } catch (_) {
    return fallback;
  }
}
function save(key, state) {
  try {
    localStorage.setItem(key, JSON.stringify({ state, version: 0 }));
  } catch (_) {}
}

const FD = window.FD || {};

// Short locale-aware time (mirror foodtruck/react src/lib/format.ts formatTime)
const LOCALE_MAP = { 'pt-BR': 'pt-BR', en: 'en-US', es: 'es-ES' };
function formatTime(iso, lang) {
  const locale = LOCALE_MAP[lang] || LOCALE_MAP['pt-BR'];
  return new Intl.DateTimeFormat(locale, { hour: '2-digit', minute: '2-digit' }).format(new Date(iso));
}

// ─── i18n magics ─────────────────────────────────────────────────────────────
// Touch the reactive `ui.lang` inside each magic so x-text/x-bind re-run when
// the language changes (keeps the whole UI reactive to language switching).
Alpine.magic('t', () => (key, params) => {
  if (Alpine.store('ui')) Alpine.store('ui').lang;
  return i18n.t(key, params);
});
Alpine.magic('price', () => (value) => {
  if (Alpine.store('ui')) Alpine.store('ui').lang;
  return formatCurrency(value, i18n.lang);
});
Alpine.magic('currency', () => (value) => {
  if (Alpine.store('ui')) Alpine.store('ui').lang;
  return formatCurrency(value, i18n.lang);
});
Alpine.magic('compact', () => (value) => {
  if (Alpine.store('ui')) Alpine.store('ui').lang;
  return formatCompact(value, i18n.lang);
});
Alpine.magic('date', () => (iso) => {
  if (Alpine.store('ui')) Alpine.store('ui').lang;
  return formatDate(iso, i18n.lang);
});
Alpine.magic('time', () => (iso) => {
  if (Alpine.store('ui')) Alpine.store('ui').lang;
  return formatTime(iso, i18n.lang);
});
Alpine.magic('fromNow', () => (iso) => {
  if (Alpine.store('ui')) Alpine.store('ui').lang;
  return fromNow(iso, i18n.lang);
});
Alpine.magic('lang', () => {
  if (Alpine.store('ui')) Alpine.store('ui').lang;
  return i18n.lang;
});

// ─── UI store — key: fd-ui (theme, sidebar, cart drawer, toasts, cookies) ────
let toastId = 0;
const savedUi = load('fd-ui', {});
Alpine.store('ui', {
  darkMode: savedUi.darkMode ?? false,
  sidebarCollapsed: savedUi.sidebarCollapsed ?? false,
  sidebarMobileOpen: false,
  cartDrawerOpen: false,
  toasts: [],
  cookiesAccepted: savedUi.cookiesAccepted ?? false,
  showCookieBanner: false,
  lang: i18n.lang,

  init() {
    this.applyTheme();
    Alpine.effect(() => {
      this.darkMode;
      this.applyTheme();
      save('fd-ui', {
        darkMode: this.darkMode,
        sidebarCollapsed: this.sidebarCollapsed,
        cookiesAccepted: this.cookiesAccepted,
      });
    });
    document.addEventListener('i18n:changed', (e) => {
      this.lang = e.detail.lang;
    });
    if (!this.cookiesAccepted) {
      setTimeout(() => this.openCookieBanner(), 800);
    }
  },
  applyTheme() {
    const root = document.documentElement;
    if (this.darkMode) root.classList.add('dark');
    else root.classList.remove('dark');
  },
  toggleDarkMode() {
    this.darkMode = !this.darkMode;
  },
  setDarkMode(v) {
    this.darkMode = v;
  },
  toggleSidebar() {
    this.sidebarCollapsed = !this.sidebarCollapsed;
  },
  toggleSidebarMobile(v) {
    this.sidebarMobileOpen = v !== undefined ? v : !this.sidebarMobileOpen;
  },
  openCartDrawer() {
    this.cartDrawerOpen = true;
  },
  closeCartDrawer() {
    this.cartDrawerOpen = false;
  },
  setLang(lang) {
    i18n.setLang(lang);
    this.lang = lang;
  },
  get languages() {
    return LANGUAGES;
  },
  get currentLanguage() {
    return LANGUAGES.find((l) => l.code === this.lang) || LANGUAGES[0];
  },

  notify(message, type = 'info', duration = 3500) {
    const id = ++toastId;
    this.toasts.push({ id, message, type, duration });
    setTimeout(() => this.dismissToast(id), duration);
  },
  notifySuccess(m) {
    this.notify(m, 'success');
  },
  notifyError(m) {
    this.notify(m, 'error');
  },
  notifyWarning(m) {
    this.notify(m, 'warning');
  },
  dismissToast(id) {
    const i = this.toasts.findIndex((t) => t.id === id);
    if (i !== -1) this.toasts.splice(i, 1);
  },
  acceptCookies() {
    this.cookiesAccepted = true;
    this.showCookieBanner = false;
  },
  declineCookies() {
    this.cookiesAccepted = false;
    this.showCookieBanner = false;
  },
  openCookieBanner() {
    this.showCookieBanner = true;
  },
  closeCookieBanner() {
    this.showCookieBanner = false;
  },
});

// ─── Auth store — key: fd-auth (mirror foodtruck/react stores/auth.ts) ───────
export const DEMO_CREDENTIALS = { email: 'dono@foodtruck.com', password: 'demo123' };

Alpine.store('auth', {
  user: load('fd-auth', { user: null }).user ?? null,

  init() {
    if (FD.user && !this.user) {
      this.user = FD.user;
    }
    Alpine.effect(() => {
      this.user;
      save('fd-auth', { user: this.user });
    });
  },
  get isAuthenticated() {
    return this.user !== null;
  },
  setUser(user) {
    this.user = user;
  },
  logout() {
    this.user = null;
  },
  updateProfile(patch) {
    if (!this.user) return;
    this.user = { ...this.user, ...patch };
  },
});

// ─── Shop data store — key: fd-shop (mirror foodtruck/react stores/shop.ts) ──
const MENU = () => FD.menu || [];
const getItem = (slug) => MENU().find((i) => i.slug === slug);
const getItemById = (id) => MENU().find((i) => i.id === id);
const ORDER_FLOW = ['recebido', 'preparando', 'pronto', 'entregue'];

function nextStatus(status) {
  const i = ORDER_FLOW.indexOf(status);
  if (i < 0 || i >= ORDER_FLOW.length - 1) return null;
  return ORDER_FLOW[i + 1];
}

// Curated Unsplash set — food truck / street food (IDs verificados).
const _FD_IMG = {
  food: ['1550547660-d9450f859349', '1542574271-7f3b92e6c821', '1571091718767-18b5b1457add', '1550317138-10000687a72b', '1606131731446-5568d87113aa', '1414235077428-338989a2e8c0', '1546069901-ba9599a7e63c', '1484980972926-edee96e0960d', '1482049016688-2d3e1b311543', '1513104890138-7c749659a591'],
  people: ['1500648767791-00dcc994a43e', '1494790108377-be9c29b29330', '1507003211169-0a1dd7228f2d', '1438761681033-6461ffad8d80', '1633332755192-727a05c4013d', '1573496359142-b8d87734a5a2'],
};
function _fdImgHash(s) { s = String(s); let h = 0; for (let i = 0; i < s.length; i++) h = (h * 31 + s.charCodeAt(i)) >>> 0; return h; }
function _fdImgCat(seed) { const s = String(seed).toLowerCase(); return /agent|client|user|person|team|member|author|testi|review|avatar|profile|staff/.test(s) ? 'people' : 'food'; }
const img = (seed) => { const ids = _FD_IMG[_fdImgCat(seed)]; return `https://images.unsplash.com/photo-${ids[_fdImgHash(seed + '-0') % ids.length]}?w=640&h=480&fit=crop&q=70&auto=format`; };
let itemSeq = 1000;
let orderSeq = 151;
let senhaSeq = 44;

const savedShop = load('fd-shop', {});
Alpine.store('shop', {
  items: savedShop.items ?? (FD.menu || []),
  orders: savedShop.orders ?? (FD.orders || []),
  stops: savedShop.stops ?? (FD.stops || []),

  init() {
    Alpine.effect(() => {
      this.items.length;
      this.orders.length;
      this.stops.length;
      save('fd-shop', { items: this.items, orders: this.orders, stops: this.stops });
    });
  },

  // ── Menu management ──
  addItem(data) {
    const id = ++itemSeq;
    const item = {
      ...data,
      id,
      image: img(data.slug || `item${id}`),
      soldOut: false,
      addOns: [],
    };
    this.items.unshift(item);
    return item;
  },
  updateItem(id, patch) {
    const i = this.items.find((x) => x.id === id);
    if (i) Object.assign(i, patch);
  },
  toggleAvailable(id) {
    const i = this.items.find((x) => x.id === id);
    if (i) i.available = !i.available;
  },
  toggleSoldOut(id) {
    const i = this.items.find((x) => x.id === id);
    if (i) i.soldOut = !i.soldOut;
  },
  removeItem(id) {
    const idx = this.items.findIndex((i) => i.id === id);
    if (idx !== -1) this.items.splice(idx, 1);
  },

  // ── Orders / queue (KDS) ──
  advanceOrderStatus(code) {
    const o = this.orders.find((x) => x.code === code);
    if (!o) return;
    const next = nextStatus(o.status);
    if (next) o.status = next;
  },
  placeOrder(input) {
    const code = `FD-${++orderSeq}`;
    const senha = ++senhaSeq;
    const order = {
      code,
      senha,
      type: input.type,
      status: 'recebido',
      customer: input.customer || 'Cliente',
      lines: input.lines.map((l) => ({
        itemId: l.itemId,
        nameKey: l.nameKey,
        qty: l.qty,
        unitPrice: l.unitPrice,
        addOns: l.addOns,
        note: l.note,
      })),
      total: input.total,
      createdAt: new Date().toISOString(),
      etaMinutes: input.type === 'retirada' ? 18 : 12,
    };
    this.orders.unshift(order);
    return order;
  },

  // ── Location / schedule ──
  updateStop(id, patch) {
    const s = this.stops.find((x) => x.id === id);
    if (s) Object.assign(s, patch);
  },
});

// ─── Cart store — key: fd-cart (mirror foodtruck/react stores/cart.ts) ───────
/** Unit price for a configured item: base + selected add-on prices. */
export function computeUnitPrice(item, addOns) {
  let price = item.price;
  for (const id of addOns) {
    const add = (item.addOns || []).find((a) => a.id === id);
    if (add) price += add.price;
  }
  return price;
}

/** Stable key so identical configurations stack into one line. */
function lineKey(itemId, addOns, note) {
  const add = [...addOns].sort().join(',');
  return [itemId, add, note.trim().toLowerCase()].join('|');
}

const savedCart = load('fd-cart', {});
Alpine.store('cart', {
  items: savedCart.items ?? [],
  orderType: savedCart.orderType ?? 'balcao',
  lastOrderCode: savedCart.lastOrderCode ?? null,

  init() {
    Alpine.effect(() => {
      this.items.length;
      this.orderType;
      this.lastOrderCode;
      // touch nested qty so persistence catches quantity changes
      this.items.forEach((i) => i.qty);
      save('fd-cart', { items: this.items, orderType: this.orderType, lastOrderCode: this.lastOrderCode });
    });
  },

  addConfigured({ item, addOns, note, qty }) {
    const unitPrice = computeUnitPrice(item, addOns);
    const id = lineKey(item.id, addOns, note);
    const existing = this.items.find((i) => i.id === id);
    if (existing) {
      existing.qty += qty;
    } else {
      this.items.push({
        id,
        itemId: item.id,
        slug: item.slug,
        nameKey: item.slug,
        image: item.image,
        basePrice: item.price,
        addOns,
        note,
        qty,
        unitPrice,
      });
    }
  },
  removeItem(id) {
    const i = this.items.findIndex((x) => x.id === id);
    if (i !== -1) this.items.splice(i, 1);
  },
  setQty(id, qty) {
    const i = this.items.find((x) => x.id === id);
    if (i) i.qty = Math.max(1, qty);
  },
  increment(id) {
    const i = this.items.find((x) => x.id === id);
    if (i) this.setQty(id, i.qty + 1);
  },
  decrement(id) {
    const i = this.items.find((x) => x.id === id);
    if (i) this.setQty(id, i.qty - 1);
  },
  clear() {
    this.items = [];
  },
  setOrderType(type) {
    this.orderType = type;
  },
  setLastOrderCode(code) {
    this.lastOrderCode = code;
  },

  get count() {
    return this.items.reduce((s, i) => s + i.qty, 0);
  },
  get subtotal() {
    return this.items.reduce((s, i) => s + i.unitPrice * i.qty, 0);
  },
  get total() {
    return this.subtotal;
  },
});

// ─── Shared helpers exposed to Alpine x-data components ──────────────────────
const TAGS = ['veg', 'picante', 'novo'];
const DAY_ORDER = ['dom', 'seg', 'ter', 'qua', 'qui', 'sex', 'sab'];

window.fdHelpers = {
  categories: () => FD.categories || [],
  statusMeta: () => FD.statusMeta || {},
  orderFlow: () => ORDER_FLOW,
  tags: () => TAGS,
  getItem,
  getItemById,
  nextStatus,
  computeUnitPrice,
  // Build a localized "+ bacon · cheddar" string (mirror lib/cartLabels.ts)
  describeConfig(addOns) {
    return (addOns || []).map((id) => i18n.t(`menu.addons.${id}`)).join(' · ');
  },
  filterMenu(items, f, names = {}) {
    let out = items;
    if (f.category && f.category !== 'all') out = out.filter((i) => i.category === f.category);
    if (f.veg) out = out.filter((i) => (i.tags || []).includes('veg'));
    if (f.query) {
      const q = f.query.trim().toLowerCase();
      out = out.filter(
        (i) => i.slug.toLowerCase().includes(q) || (names[i.slug] || '').toLowerCase().includes(q)
      );
    }
    return out;
  },
  // Popular items — first N available, not sold out (mock proxy).
  popularItems(items, limit = 6) {
    return items.filter((i) => i.available && !i.soldOut).slice(0, limit);
  },
  filterOrders(orders, f) {
    let out = orders;
    if (f.status && f.status !== 'all') out = out.filter((o) => o.status === f.status);
    if (f.type && f.type !== 'all') out = out.filter((o) => o.type === f.type);
    if (f.query) {
      const q = f.query.trim().toLowerCase();
      out = out.filter(
        (o) => o.code.toLowerCase().includes(q) || o.customer.toLowerCase().includes(q) || String(o.senha) === q
      );
    }
    return out;
  },
  ordersByStatus(orders) {
    return {
      recebido: orders.filter((o) => o.status === 'recebido'),
      preparando: orders.filter((o) => o.status === 'preparando'),
      pronto: orders.filter((o) => o.status === 'pronto'),
      entregue: orders.filter((o) => o.status === 'entregue'),
    };
  },
  paginate(items, page, perPage) {
    const totalPages = Math.max(1, Math.ceil(items.length / perPage));
    const safe = Math.min(Math.max(1, page), totalPages);
    const start = (safe - 1) * perPage;
    return { rows: items.slice(start, start + perPage), totalPages };
  },
  computeMetrics(orders) {
    const today = new Date().toDateString();
    const todayOrders = orders.filter((o) => new Date(o.createdAt).toDateString() === today);
    const salesToday = todayOrders.reduce((s, o) => s + o.total, 0);
    const queue = orders.filter((o) => o.status !== 'entregue').length;
    return {
      salesToday,
      ordersToday: todayOrders.length,
      avgTicket: todayOrders.length ? salesToday / todayOrders.length : 0,
      queue,
    };
  },
  bestSellers: () => FD.topItems || [],
  salesByHour: () => FD.hourSeries || { hours: [], sales: [], orders: [] },
  todayLocation(stops) {
    const list = stops || FD.stops || [];
    const today = DAY_ORDER[new Date().getDay()];
    return list.find((s) => s.day === today) || list[0];
  },
  formatPrice: (v) => formatCurrency(v, i18n.lang),
  formatCompact: (v) => formatCompact(v, i18n.lang),
  formatTime: (iso) => formatTime(iso, i18n.lang),
};

// Apply static DOM translations once Alpine is up (for any [data-i18n] nodes).
document.addEventListener('alpine:initialized', () => i18n.applyDom(document));

Alpine.start();
