// ============ Assistant (ong) ============
document.addEventListener('DOMContentLoaded', () => {
  const wrap   = document.getElementById('assistant');
  if (!wrap) return; // nếu trang không có ong thì thôi

  const btn    = document.getElementById('assistantBtn');
  const bubble = document.getElementById('assistantBubble');
  const close  = document.getElementById('assistantClose');
  const text   = document.getElementById('assistantText');

  // trạng thái đăng nhập (nếu có gắn data-logged="1|0")
  const isLogged = (wrap.dataset.logged === '1' || wrap.dataset.logged === 'true');

  // message mặc định
  const msg = isLogged
    ? (wrap.dataset.msgUser  || 'Xin chào! Mình có thể giúp gì cho bạn?')
    : (wrap.dataset.msgGuest || 'Bạn chưa đăng nhập. Nhấn vào biểu tượng tài khoản nhé!');

  if (text) text.textContent = msg;

  let autoTimer;
  const openBubble = () => {
    if (!bubble) return;
    bubble.classList.add('open');
    clearTimeout(autoTimer);
    autoTimer = setTimeout(() => bubble.classList.remove('open'), 4000);
  };
  const closeBubble = () => bubble && bubble.classList.remove('open');

  // mở nhẹ sau khi tải trang
  setTimeout(openBubble, 800);

  btn   && btn.addEventListener('click',  () => wrap.classList.toggle('assistant--open'));
  close && close.addEventListener('click', closeBubble);
  bubble && bubble.addEventListener('mouseenter', () => clearTimeout(autoTimer));
});

// ============ Toast auto close ============
document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('.toast').forEach(t => {
    const close = t.querySelector('.toast-close');
    const remove = () => t.remove();
    close && close.addEventListener('click', remove);
    setTimeout(remove, 3000);
  });
});

// Helper to create toast from JS (type: success | error | info)
window.createToast = function(type, text) {
  try {
    let wrap = document.querySelector('.toast-wrap');
    if (!wrap) {
      wrap = document.createElement('div');
      wrap.className = 'toast-wrap';
      document.body.appendChild(wrap);
    }
    const div = document.createElement('div');
    div.className = 'toast ' + (type || 'info');
    div.innerHTML = `<span>${(text||'')}</span><button class="toast-close" aria-label="Đóng">×</button>`;
    wrap.appendChild(div);
    const close = div.querySelector('.toast-close');
    const remove = () => div.remove();
    close && close.addEventListener('click', remove);
    setTimeout(remove, 3000);
    return div;
  } catch (e) { console.error('createToast error', e); }
};

// ============ Login guard (chưa đăng nhập) ============
// Không gắn ?next=..., chỉ đẩy về ?r=login để tránh rối router.
document.addEventListener('DOMContentLoaded', () => {
  let logged = false;
  const asst = document.getElementById('assistant');
  if (asst && 'logged' in asst.dataset) {
    logged = (asst.dataset.logged === '1' || asst.dataset.logged === 'true');
  }
  if (logged) return;

  const goLogin = (e) => { e && e.preventDefault(); location.href = '?r=login'; };

  // Icon tài khoản
  document.querySelectorAll('a[title="Tài khoản"], a[href*="?r=account"]').forEach(a => {
    a.addEventListener('click', goLogin);
    a.setAttribute('href', '?r=login');
  });

  // Thêm giỏ hàng
  document.querySelectorAll('form[action*="cart/add"]').forEach(f => f.addEventListener('submit', goLogin));
  document.querySelectorAll('a[href*="cart/add"]').forEach(a => {
    a.addEventListener('click', goLogin);
    a.setAttribute('href', '?r=login');
  });
});
// ========== Hero slider (Home) ==========
document.addEventListener('DOMContentLoaded', () => {
  const hero = document.querySelector('.hero');
  if (!hero) return;

  const slides = [...hero.querySelectorAll('.hero-slide')];
  const dots   = [...hero.querySelectorAll('.hero-dot')];
  const prev   = hero.querySelector('.hero-nav.prev');
  const next   = hero.querySelector('.hero-nav.next');

  let idx = slides.findIndex(s => s.classList.contains('is-active'));
  if (idx < 0) idx = 0;
  let timer;

  const show = (i) => {
    slides.forEach(s => s.classList.remove('is-active'));
    dots.forEach(d => d.classList.remove('is-active'));
    slides[i].classList.add('is-active');
    dots[i].classList.add('is-active');
    idx = i;
  };

  const go = (dir) => {
    const n = (idx + dir + slides.length) % slides.length;
    show(n);
  };

  const start = () => { stop(); timer = setInterval(() => go(1), 4500); };
  const stop  = () => timer && clearInterval(timer);

  prev && prev.addEventListener('click', () => { go(-1); start(); });
  next && next.addEventListener('click', () => { go(1); start(); });
  dots.forEach((d, i) => d.addEventListener('click', () => { show(i); start(); }));

  hero.addEventListener('mouseenter', stop);
  hero.addEventListener('mouseleave', start);

  start();
});
