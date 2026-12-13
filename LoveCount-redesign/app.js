/* ════════════════════════════════════════════════════════════
   For Sheamir 💕 — app.js
   Vanilla JS · localStorage · IndexedDB · WebAudio
   Every button works. No fake interactions.
   ════════════════════════════════════════════════════════════ */
'use strict';

/* ─────────────── Helpers ─────────────── */
const $  = (sel, root = document) => root.querySelector(sel);
const $$ = (sel, root = document) => Array.from(root.querySelectorAll(sel));
const RM = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
const FINE_POINTER = window.matchMedia('(hover: hover) and (pointer: fine)').matches;
const MONTHS = ['January','February','March','April','May','June','July','August','September','October','November','December'];

const store = {
  get(key, fallback) {
    try {
      const raw = localStorage.getItem(key);
      return raw === null ? fallback : JSON.parse(raw);
    } catch { return fallback; }
  },
  set(key, value) {
    try { localStorage.setItem(key, JSON.stringify(value)); return true; }
    catch { return false; }
  }
};

function uid() { return Date.now().toString(36) + Math.random().toString(36).slice(2, 7); }
function todayISO() {
  const d = new Date();
  return `${d.getFullYear()}-${String(d.getMonth() + 1).padStart(2, '0')}-${String(d.getDate()).padStart(2, '0')}`;
}
function formatDate(iso) {
  if (!iso) return '';
  const [y, m, d] = iso.split('-').map(Number);
  if (!y || !m || !d) return iso;
  return `${MONTHS[m - 1]} ${d}, ${y}`;
}
function esc(s) {
  return String(s ?? '').replace(/[&<>"']/g, c =>
    ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
}
function bounce(btn) {
  if (!btn || RM) return;
  btn.classList.remove('bounce');
  void btn.offsetWidth;
  btn.classList.add('bounce');
}

/* ─────────────── Toasts ─────────────── */
const toastHost = $('#toastHost');
function toast(msg, { sub = '', ms = 3200, onClick = null, letter = false } = {}) {
  if (!toastHost) return;
  const el = document.createElement('div');
  el.className = 'toast' + (letter ? ' letter' : '');
  el.innerHTML = `${esc(msg)}${sub ? `<span class="toast-sub">${esc(sub)}</span>` : ''}`;
  if (onClick) {
    el.addEventListener('click', () => { onClick(); dismiss(); });
    el.setAttribute('role', 'button');
    el.tabIndex = 0;
    el.addEventListener('keydown', e => { if (e.key === 'Enter') { onClick(); dismiss(); } });
  }
  toastHost.appendChild(el);
  requestAnimationFrame(() => el.classList.add('show'));
  const timer = setTimeout(dismiss, ms);
  function dismiss() {
    clearTimeout(timer);
    el.classList.remove('show');
    setTimeout(() => el.remove(), 500);
  }
  return dismiss;
}

/* ─────────────── Overlay manager ─────────────── */
const overlayStack = [];
function openOverlay(el) {
  if (!el || el.classList.contains('open')) return;
  el.classList.add('open');
  el.setAttribute('aria-hidden', 'false');
  overlayStack.push(el);
  const focusable = el.querySelector('button, [href], input, select, textarea');
  if (focusable) setTimeout(() => focusable.focus({ preventScroll: true }), 60);
}
function closeOverlay(el) {
  if (!el) return;
  el.classList.remove('open');
  el.setAttribute('aria-hidden', 'true');
  const i = overlayStack.indexOf(el);
  if (i > -1) overlayStack.splice(i, 1);
}
document.addEventListener('keydown', e => {
  if (e.key === 'Escape' && overlayStack.length) closeOverlay(overlayStack[overlayStack.length - 1]);
});
$$('.overlay').forEach(ov => {
  ov.addEventListener('mousedown', e => { if (e.target === ov) closeOverlay(ov); });
});

/* Generic confirm */
let confirmAction = null;
function askConfirm(message, onYes) {
  const modal = $('#confirmModal');
  $('#confirmMsg').textContent = message;
  confirmAction = onYes;
  openOverlay(modal);
}
$('#confirmYes').addEventListener('click', () => {
  closeOverlay($('#confirmModal'));
  if (confirmAction) confirmAction();
  confirmAction = null;
});
$('#confirmNo').addEventListener('click', () => { closeOverlay($('#confirmModal')); confirmAction = null; });

/* ─────────────── Welcome / loader ─────────────── */
const loader = $('#loader');
$('#enterBtn').addEventListener('click', () => {
  loader.classList.add('hide');
  sessionStorage.setItem('sc_entered', '1');
  setTimeout(() => {
    $('#navbar').classList.add('show');
    $('#musicPanel').classList.add('show');
    startAmbient();
    /* Love-letter notification effect */
    setTimeout(() => {
      if (store.get('sc_letters', null)) {
        toast('💌 A love letter is waiting for you…', {
          sub: 'Tap to open the collection',
          ms: 5200,
          letter: true,
          onClick: () => scrollToSection('letters')
        });
      }
    }, 2200);
  }, 500);
});

/* ─────────────── Ambient: stars & petals ─────────────── */
function startAmbient() {
  const starsEl = $('#stars');
  if (starsEl && !starsEl.childElementCount) {
    for (let i = 0; i < 70; i++) {
      const s = document.createElement('div');
      s.className = 'star';
      const size = (1 + Math.random() * 2.2).toFixed(1);
      s.style.width = s.style.height = size + 'px';
      s.style.left = (Math.random() * 100) + '%';
      s.style.top = (Math.random() * 100) + '%';
      s.style.setProperty('--td', (2.2 + Math.random() * 3.5).toFixed(2) + 's');
      s.style.setProperty('--delay', (Math.random() * 5).toFixed(2) + 's');
      starsEl.appendChild(s);
    }
  }
  if (!RM && !document.querySelector('.petal')) {
    ['💕','🌹','❤️','💖','🌸','💗'].forEach(emoji => {
      for (let i = 0; i < 2; i++) {
        const p = document.createElement('div');
        p.className = 'petal';
        const flut = document.createElement('span');
        flut.className = 'flut';
        flut.textContent = emoji;
        p.appendChild(flut);
        p.style.left = (Math.random() * 100) + '%';
        p.style.fontSize = (10 + Math.random() * 11) + 'px';
        p.style.setProperty('--po', (0.5 + Math.random() * 0.45).toFixed(2));
        p.style.setProperty('--fd', (1.8 + Math.random() * 1.8).toFixed(2) + 's');
        p.style.animationDuration = (11 + Math.random() * 12) + 's';
        p.style.animationDelay = (-Math.random() * 20) + 's';
        document.body.appendChild(p);
      }
    });
  }
}

/* ─────────────── FX: hearts, sparkles, kisses ─────────────── */
const fxLayer = () => $('#fxLayer') || document.body;
function burst(x, y, { count = 12, chars = ['💕','💗','💖','❤️'], spread = 150, up = 190, size = 20 } = {}) {
  if (RM) return;
  for (let i = 0; i < count; i++) {
    const el = document.createElement('span');
    el.className = 'fx-heart';
    el.textContent = chars[Math.floor(Math.random() * chars.length)];
    el.style.left = x + 'px';
    el.style.top = y + 'px';
    el.style.fontSize = (size + Math.random() * 12) + 'px';
    el.style.setProperty('--tx', (Math.random() * spread * 2 - spread).toFixed(0) + 'px');
    el.style.setProperty('--ty', (-up - Math.random() * 130).toFixed(0) + 'px');
    el.style.setProperty('--rot', (Math.random() * 90 - 45).toFixed(0) + 'deg');
    el.style.setProperty('--fs', (0.8 + Math.random() * 0.9).toFixed(2));
    el.style.setProperty('--fd', (0.9 + Math.random() * 0.8).toFixed(2) + 's');
    fxLayer().appendChild(el);
    setTimeout(() => el.remove(), 1900);
  }
}
function sparkle(x, y, count = 8) {
  if (RM) return;
  for (let i = 0; i < count; i++) {
    const el = document.createElement('span');
    el.className = 'fx-spark';
    el.style.left = x + 'px';
    el.style.top = y + 'px';
    const a = Math.random() * Math.PI * 2;
    const d = 40 + Math.random() * 70;
    el.style.setProperty('--tx', (Math.cos(a) * d).toFixed(0) + 'px');
    el.style.setProperty('--ty', (Math.sin(a) * d).toFixed(0) + 'px');
    fxLayer().appendChild(el);
    setTimeout(() => el.remove(), 900);
  }
}
function centerOf(el) {
  const r = el.getBoundingClientRect();
  return { x: r.left + r.width / 2, y: r.top + r.height / 2 };
}

/* Floating heart cursor (desktop only) */
if (FINE_POINTER && !RM) {
  let last = 0;
  document.addEventListener('mousemove', e => {
    const now = Date.now();
    if (now - last < 140) return;
    last = now;
    const h = document.createElement('span');
    h.className = 'fx-cursor-heart';
    h.textContent = Math.random() < 0.75 ? '💗' : '✨';
    h.style.left = (e.clientX + (Math.random() * 16 - 8)) + 'px';
    h.style.top = (e.clientY + (Math.random() * 10 - 5)) + 'px';
    h.style.fontSize = (11 + Math.random() * 7) + 'px';
    fxLayer().appendChild(h);
    setTimeout(() => h.remove(), 950);
  }, { passive: true });
}

/* ─────────────── Navigation ─────────────── */
const navToggle = $('#navToggle');
const navLinks = $('#navLinks');
navToggle.addEventListener('click', () => {
  const open = navLinks.classList.toggle('open');
  navToggle.setAttribute('aria-expanded', String(open));
  navToggle.textContent = open ? '✕' : '☰';
});
function scrollToSection(id) {
  const sec = document.getElementById(id);
  if (!sec) return;
  sec.scrollIntoView({ behavior: RM ? 'auto' : 'smooth', block: 'start' });
}
$$('.nav-link').forEach(a => {
  a.addEventListener('click', e => {
    e.preventDefault();
    scrollToSection(a.getAttribute('href').slice(1));
    navLinks.classList.remove('open');
    navToggle.setAttribute('aria-expanded', 'false');
    navToggle.textContent = '☰';
  });
});
/* Active section highlight */
if ('IntersectionObserver' in window) {
  const sectionEls = $$('.section');
  const obs = new IntersectionObserver(entries => {
    entries.forEach(en => {
      if (!en.isIntersecting) return;
      $$('.nav-link').forEach(l =>
        l.classList.toggle('active', l.getAttribute('href') === '#' + en.target.id));
    });
  }, { rootMargin: '-42% 0px -50% 0px', threshold: 0 });
  sectionEls.forEach(s => obs.observe(s));
}

/* Scroll reveal */
if ('IntersectionObserver' in window && !RM) {
  const revObs = new IntersectionObserver(entries => {
    entries.forEach(en => {
      if (en.isIntersecting) { en.target.classList.add('visible'); revObs.unobserve(en.target); }
    });
  }, { threshold: 0.12 });
  $$('.reveal').forEach(el => revObs.observe(el));
} else {
  $$('.reveal').forEach(el => el.classList.add('visible'));
}

/* ─────────────── Theme toggle (day / night) ─────────────── */
const themeToggle = $('#themeToggle');
function applyTheme(theme) {
  document.documentElement.setAttribute('data-theme', theme);
  themeToggle.textContent = theme === 'night' ? '☀️' : '🌙';
  themeToggle.setAttribute('aria-label', theme === 'night' ? 'Switch to day theme' : 'Switch to night theme');
}
applyTheme(store.get('sc_theme', 'night'));
themeToggle.addEventListener('click', () => {
  const next = document.documentElement.getAttribute('data-theme') === 'night' ? 'day' : 'night';
  applyTheme(next);
  store.set('sc_theme', next);
  toast(next === 'night' ? '🌙 Night mood on — just us and the stars' : '☀️ Daylight! Our love shines in every light');
});

/* ─────────────── Live relationship counter ─────────────── */
const START = new Date('2025-05-10T00:00:00');
const pad = (n, len = 2) => String(n).padStart(len, '0');
function rawSeconds() { return Math.max(0, Math.floor((Date.now() - START) / 1000)); }
function toParts(t) {
  return [Math.floor(t / 86400), Math.floor((t % 86400) / 3600), Math.floor((t % 3600) / 60), t % 60];
}
const UNIT_NAMES = ['days', 'hours', 'minutes', 'seconds'];
const prevParts = ['','','',''];

function flip(el) {
  if (!el || !el.animate || RM) return;
  el.animate([
    { transform: 'translateY(-45%) scale(.92)', opacity: 0, filter: 'blur(3px)' },
    { transform: 'translateY(0) scale(1)', opacity: 1, filter: 'blur(0)' }
  ], { duration: 340, easing: 'cubic-bezier(.2,.85,.3,1.05)' });
}
function renderCounter(parts, live) {
  parts.forEach((val, i) => {
    const txt = pad(val, i === 0 ? 3 : 2);
    if (prevParts[i] === txt) return;
    const first = prevParts[i] === '';
    prevParts[i] = txt;
    $$(`[data-unit="${UNIT_NAMES[i]}"]`).forEach(el => {
      el.textContent = txt;
      if (live && !first) flip(el);
    });
    if (live && !first) {
      const cards = $$(`[data-unit="${UNIT_NAMES[i]}"]`).map(el => el.closest('.counter-card')).filter(Boolean);
      cards.forEach(c => {
        c.classList.remove('tick'); void c.offsetWidth; c.classList.add('tick');
        setTimeout(() => c.classList.remove('tick'), 600);
      });
      if (i === 3) {
        $$('[data-dot]').forEach(d => {
          d.classList.add('on');
          setTimeout(() => d.classList.remove('on'), 170);
        });
      }
    }
  });
}
function tickCounter(live) { renderCounter(toParts(rawSeconds()), live); }
tickCounter(false);
setInterval(() => tickCounter(true), 1000);

/* ─────────────── Big heart interaction ─────────────── */
const bigHeart = $('#bigHeart');
let heartTaps = 0;
const HEART_MESSAGES = [
  'You just made my heart beat faster 💗',
  'Tap again — it only beats for you 💕',
  'Every tap is a tiny “I love you” 💖',
  'This heart is yours, Sheamir. Always ❤️',
  'It skipped a beat — that was you ✨'
];
function heartTapped(e) {
  heartTaps++;
  const rect = bigHeart.getBoundingClientRect();
  const x = (e && e.clientX) || rect.left + rect.width / 2;
  const y = (e && e.clientY) || rect.top + rect.height / 2;
  burst(x, y, { count: 14, spread: 130, up: 160 });
  sparkle(x, y, 10);
  bigHeart.classList.remove('tapped'); void bigHeart.offsetWidth; bigHeart.classList.add('tapped');
  toast(HEART_MESSAGES[heartTaps % HEART_MESSAGES.length]);
  if (heartTaps % 10 === 0) {
    setTimeout(() => toast(`💗 You tapped my heart ${heartTaps} times — it loves every one of them!`), 700);
  }
}
bigHeart.addEventListener('click', heartTapped);
bigHeart.addEventListener('keydown', e => {
  if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); heartTapped(); }
});

/* Mouse parallax on heart */
const heartParallax = $('#heartParallax');
if (FINE_POINTER && !RM) {
  window.addEventListener('mousemove', e => {
    const x = (e.clientX / window.innerWidth - 0.5) * 2;
    const y = (e.clientY / window.innerHeight - 0.5) * 2;
    heartParallax.style.transform =
      `perspective(900px) rotateY(${(x * 7).toFixed(2)}deg) rotateX(${(-y * 7).toFixed(2)}deg) translate(${(x * 8).toFixed(1)}px, ${(y * 6).toFixed(1)}px)`;
  }, { passive: true });
}

/* ─────────────── Playful features ─────────────── */
$('#hugBtn').addEventListener('click', e => {
  bounce(e.currentTarget);
  openOverlay($('#hugOverlay'));
  const c = centerOf($('#hugOverlay'));
  burst(c.x, c.y, { count: 10, chars: ['🤗','💕','🫂'], up: 120 });
});
$('#hugClose').addEventListener('click', () => closeOverlay($('#hugOverlay')));

$('#kissBtn').addEventListener('click', e => {
  bounce(e.currentTarget);
  const r = e.currentTarget.getBoundingClientRect();
  burst(r.left + r.width / 2, r.top, { count: 9, chars: ['💋','😘','💗'], spread: 110, up: 210, size: 18 });
  toast('Mwah! 💋 A kiss flew straight to your lips.');
});

$('#missBtn').addEventListener('click', e => { bounce(e.currentTarget); openOverlay($('#missModal')); });
$('#missClose').addEventListener('click', () => closeOverlay($('#missModal')));

const LOVE_MESSAGES = [
  'If loving you were a habit, I’d never break it.',
  'You’re my favorite reason to smile.',
  'Every love song makes sense now — it’s all about you.',
  'I’d pick you in every lifetime, without thinking.',
  'Your name is my favorite word.',
  'Missing you is my full-time job, and I love it.',
  'You’re the dream I never want to wake up from.',
  'Home isn’t a place anymore — it’s you.',
  'I fall for you a little more every second.',
  'The moon is jealous — you shine brighter.',
  'You + me = my favorite math.',
  'My heart has a favorite person. It’s you.',
  'Loving you is the easiest thing I’ve ever done.',
  'You’re the plot twist I didn’t know I needed.',
  'If I had a flower for every time you made me smile, I’d have an endless garden.'
];
$('#msgBtn').addEventListener('click', e => {
  bounce(e.currentTarget);
  toast('💌 ' + LOVE_MESSAGES[Math.floor(Math.random() * LOVE_MESSAGES.length)], { ms: 4200 });
});

/* Do You Love Me? — YES / YES */
$('#loveQBtn').addEventListener('click', e => {
  bounce(e.currentTarget);
  $('#lqQuestion').textContent = 'Do you love me? 💗';
  $('#lqResponse').textContent = '';
  $('#lqButtons').style.display = '';
  openOverlay($('#loveQModal'));
});
function loveQAnswer() {
  $('#lqQuestion').textContent = 'I knew it! 💕';
  $('#lqResponse').textContent = 'She said YES — my favorite answer in the whole world. 💗';
  $('#lqButtons').style.display = 'none';
  const c = centerOf($('#loveQModal'));
  burst(c.x, c.y, { count: 18, spread: 190, up: 170 });
}
$('#lqYes1').addEventListener('click', loveQAnswer);
$('#lqYes2').addEventListener('click', loveQAnswer);
$('#lqClose').addEventListener('click', () => closeOverlay($('#loveQModal')));

/* Secret hidden heart in the footer */
const secretHeart = $('#secretHeart');
secretHeart.addEventListener('click', () => {
  const first = !store.get('sc_secret', false);
  store.set('sc_secret', true);
  secretHeart.classList.add('found');
  const r = secretHeart.getBoundingClientRect();
  burst(r.left + r.width / 2, r.top, { count: 12, spread: 90, up: 130 });
  openOverlay($('#secretModal'));
  if (first) toast('💗 Secret unlocked! You found my hidden heart.');
});
$('#secretClose').addEventListener('click', () => closeOverlay($('#secretModal')));
if (store.get('sc_secret', false)) secretHeart.classList.add('found');

/* ─────────────── LOVE LETTERS ─────────────── */
const LETTERS_KEY = 'sc_letters';
const SEED_LETTERS = [
  {
    id: 'l1', title: 'My First Love Letter', date: '2025-05-18',
    preview: 'The first words I wrote for you, with hands that would not stop shaking.',
    body: `Dear Sheamir,

I have started this letter a hundred times in my head, and every time I erased it, because no word felt big enough for what you make me feel.

It has only been a little while since May 10, 2025 — the day our story began — and already you have become my favorite thought in the morning and my softest goodnight at night. You laugh like the world is a good place, and somehow, when you're near, I believe it too.

I don't know how many letters I will write you in this life, but I promise this will not be the last. I want there to be a whole shelf of them, so that one day we can read them together and remember how it all started.

Until then, keep this one close to your heart — because that's where it was written from.

Forever yours,
The one who loves you first and always 💕`
  },
  {
    id: 'l2', title: 'Why I Choose You', date: '2025-06-02',
    preview: 'Because your voice feels like home, and home is where I always want to be.',
    body: `My dearest Sheamir,

People ask me why I choose you, as if love is a decision made once. It isn't. I choose you every morning when I wake up thinking of you, and every night when I fall asleep grateful that you exist.

I choose you because your voice feels like home — warm, safe, and exactly where I belong. I choose you because you laugh with your whole heart, because you're gentle with my silly ideas, because you remember the little things I forget I even said.

I choose you on the easy days and on the hard ones. I choose you when you're happy and when the world weighs on your shoulders. Choosing you is the only choice that has ever felt completely right.

So here is my answer, today and every day after: you, Sheamir. Always you.

With all my love 💗`
  },
  {
    id: 'l3', title: 'A Letter for Your Bad Days', date: '2025-06-21',
    preview: 'For the days when the world feels heavy — read this and breathe.',
    body: `Hey you,

If you're reading this, maybe today is one of those heavy days. Maybe nothing went right, maybe your chest feels tight, maybe you feel like crying for no reason at all.

So first: breathe with me. In… and out. Good. Now listen closely.

You are not alone. I am right here — on the other side of this screen, in every word of this letter, in every beat of that heart you tapped on the homepage. Whatever the world is telling you today, it is lying. You are stronger than it knows, braver than you feel, and more loved than you can imagine.

Storms don't last forever. And when yours passes — not if, when — I'll still be here, holding your hand, ready to dance in the rain with you if that's what it takes.

Bad days are just chapters. Our story has so many beautiful pages left.

I love you through all of it. 💕`
  },
  {
    id: 'l4', title: '10 Reasons Why I Love You', date: '2025-07-10',
    preview: 'I started counting, and I never actually stopped…',
    body: `To my Sheamir,

I tried to write down why I love you, and one reason became ten, and ten became forever. But here are the ones I could fit on one page:

1. Your smile can fix my worst days.
2. You laugh with your whole heart.
3. You are gentle with my silliest ideas.
4. Your voice is my favorite sound in any room.
5. You remember the little things I think no one notices.
6. You make ordinary days feel like celebrations.
7. Your eyes sparkle when you talk about what you love.
8. You are patient with me, even when I'm slow.
9. You believe in me when I forget how to believe in myself.
10. You are simply, beautifully, unmistakably you.

And honestly? That's just page one. The list keeps growing — kind of like my love for you.

Yours, always 💗`
  },
  {
    id: 'l5', title: 'My Promises to You', date: '2025-08-01',
    preview: 'Not the perfect kind of promises — the real, keep-them kind.',
    body: `My love,

I'm not good at perfect speeches, but I am good at meaning what I say. So here are my promises — the real kind, the keep-them kind:

I promise to listen — really listen — even when the words come out messy.

I promise to be honest with you, even when honesty is hard.

I promise to celebrate your wins like they're my own, because they are.

I promise to hold your hand through the storms and never let go first.

I promise to keep choosing you, on the loud days and the quiet ones.

I promise to make you laugh when you've forgotten how.

I promise to protect your heart as carefully as you protect mine.

And I promise to keep writing you letters — even when we're old, even when my hands shake again.

Forever and a little more,
Your person 💕`
  },
  {
    id: 'l6', title: 'When I Miss You', date: '2025-09-05',
    preview: 'For the nights your laughter is the only thing I can think about.',
    body: `Sheamir,

There are nights when missing you feels like a whole language I'm still learning.

A song comes on and I think of you. I see a couple laughing and I think of you. My phone lights up and for half a second, my heart hopes it's you — and honestly, it's always you I'm hoping for.

But here's what I've learned about missing you: it's just love with nowhere to go for a little while. And when I can't hold your hand, I send my love through the stars — and I swear, some of them twinkle back.

So wherever you are while you read this, know that someone's heart is doing the extra beat it saves only for you.

I miss you. I love you. Come back to my arms soon. 💗`
  },
  {
    id: 'l7', title: 'My Forever Person', date: '2025-10-10',
    preview: 'In every version of my future, you’re standing right there.',
    body: `To the girl who became my whole world,

I've been imagining our future lately — not the grand, movie kind, but the small kind that matters.

Us arguing over what movie to watch, then picking the same one anyway. Us cooking dinner badly and laughing about it. Us growing old, with slower steps and the same inside jokes. Us, still writing letters, still tapping hearts, still choosing each other.

You are my forever person, Sheamir. Not because forever is easy, but because with you, even the ordinary turns golden. In every version of my future I can picture, you're standing right there — and every version looks like home.

No matter how many times I live this life, I will always find my way back to you.

Forever yours,
Always and after 💕`
  }
];

function getLetters() {
  const existing = store.get(LETTERS_KEY, null);
  if (existing === null) { store.set(LETTERS_KEY, SEED_LETTERS); return SEED_LETTERS.slice(); }
  return Array.isArray(existing) ? existing : [];
}
function saveLetters(list) { store.set(LETTERS_KEY, list); }

const lettersGrid = $('#lettersGrid');
const lettersEmpty = $('#lettersEmpty');
function renderLetters() {
  const list = getLetters().slice().sort((a, b) => (b.date || '').localeCompare(a.date || ''));
  lettersGrid.innerHTML = '';
  lettersEmpty.hidden = list.length > 0;
  lettersGrid.hidden = list.length === 0;
  list.forEach((L, i) => {
    const card = document.createElement('article');
    card.className = 'letter-card reveal visible';
    card.style.animationDelay = (i * 0.07) + 's';
    card.innerHTML = `
      <div class="envelope">
        <div class="env-flap"></div>
        <span class="env-heart">💌</span>
        <h3 class="env-title">${esc(L.title)}</h3>
        <p class="env-date">${esc(formatDate(L.date))}</p>
        <p class="env-preview">${esc(L.preview || 'Tap to read the words inside…')}</p>
        <div class="env-actions">
          <button class="btn-soft read" type="button">📖 Read Letter</button>
          <button class="btn-ghost edit" type="button">✏️ Edit</button>
          <button class="btn-ghost del" type="button">🗑️</button>
        </div>
      </div>`;
    card.querySelector('.read').addEventListener('click', () => openLetter(L.id));
    card.querySelector('.edit').addEventListener('click', () => openLetterForm(L.id));
    card.querySelector('.del').addEventListener('click', () => {
      askConfirm(`Delete “${L.title}”? This can't be undone.`, () => {
        saveLetters(getLetters().filter(x => x.id !== L.id));
        renderLetters();
        toast('💌 Letter deleted.');
      });
    });
    lettersGrid.appendChild(card);
  });
}

/* Letter reader + typewriter */
const reader = $('#letterReader');
const readerBody = $('#readerBody');
let currentLetterId = null;
let typeTimer = null;
let fullText = '';
let typeGen = 0;

function typeText(text) {
  clearTimeout(typeTimer);
  fullText = text;
  readerBody.textContent = '';
  if (RM) { readerBody.textContent = text; return; }
  readerBody.classList.add('typing');
  let i = 0;
  (function step() {
    if (i >= text.length) { readerBody.classList.remove('typing'); return; }
    const chunk = text.slice(i, i + 2);
    i += 2;
    readerBody.textContent += chunk;
    const ch = chunk[0];
    const delay = ch === '\n' ? 60 : (/[.!?]/.test(ch) ? 46 : 16);
    typeTimer = setTimeout(step, delay);
  })();
}
function finishTyping() {
  typeGen++; /* cancel any pending or active typing */
  clearTimeout(typeTimer);
  readerBody.textContent = fullText;
  readerBody.classList.remove('typing');
}
function openLetter(id) {
  const L = getLetters().find(x => x.id === id);
  if (!L) return;
  currentLetterId = id;
  fullText = L.body || '';
  const gen = ++typeGen;
  clearTimeout(typeTimer);
  readerBody.textContent = '';
  readerBody.classList.remove('typing');
  $('#readerTitle').textContent = L.title;
  $('#readerDate').textContent = formatDate(L.date);
  openOverlay(reader);
  setTimeout(() => {
    if (gen !== typeGen || !reader.classList.contains('open')) return;
    typeText(fullText);
  }, 350);
}
$('#backToLetters').addEventListener('click', () => { typeGen++; clearTimeout(typeTimer); closeOverlay(reader); });
$('#skipTypingBtn').addEventListener('click', finishTyping);
$('#editLetterBtn').addEventListener('click', () => {
  if (currentLetterId) openLetterForm(currentLetterId);
});
$('#deleteLetterBtn').addEventListener('click', () => {
  const L = getLetters().find(x => x.id === currentLetterId);
  if (!L) return;
  askConfirm(`Delete “${L.title}”? This can't be undone.`, () => {
    saveLetters(getLetters().filter(x => x.id !== currentLetterId));
    closeOverlay(reader);
    renderLetters();
    toast('💌 Letter deleted.');
  });
});

/* Letter form (add / edit) */
const letterForm = $('#letterForm');
let editingLetterId = null;
function openLetterForm(id = null) {
  editingLetterId = id;
  const L = id ? getLetters().find(x => x.id === id) : null;
  $('#lfHeading').textContent = L ? 'Edit Letter' : 'Write a New Letter';
  $('#lfTitle').value = L ? L.title : '';
  $('#lfDate').value = L ? L.date : todayISO();
  $('#lfPreview').value = L ? (L.preview || '') : '';
  $('#lfBody').value = L ? (L.body || '') : '';
  openOverlay(letterForm);
  setTimeout(() => $('#lfTitle').focus({ preventScroll: true }), 80);
}
$('#addLetterBtn').addEventListener('click', () => openLetterForm());
$('#emptyWriteBtn').addEventListener('click', () => openLetterForm());
$('#lfCancel').addEventListener('click', () => closeOverlay(letterForm));
$('#letterFormEl').addEventListener('submit', e => {
  e.preventDefault();
  const data = {
    title: $('#lfTitle').value.trim(),
    date: $('#lfDate').value,
    preview: $('#lfPreview').value.trim(),
    body: $('#lfBody').value.trim()
  };
  if (!data.title || !data.body) return;
  const list = getLetters();
  if (editingLetterId) {
    const i = list.findIndex(x => x.id === editingLetterId);
    if (i > -1) list[i] = { ...list[i], ...data };
    toast('💌 Letter updated with love.');
  } else {
    list.push({ id: uid(), ...data });
    toast('💌 Your letter is saved — she’ll find it here.');
    if (Math.random() < 0.6) {
      setTimeout(() => toast('💌 A new love letter just arrived…', {
        sub: 'Tap to read it', ms: 4000, letter: true,
        onClick: () => scrollToSection('letters')
      }), 900);
    }
  }
  saveLetters(list);
  closeOverlay(letterForm);
  renderLetters();
  if (editingLetterId && currentLetterId === editingLetterId && reader.classList.contains('open')) {
    openLetter(editingLetterId);
  }
  editingLetterId = null;
});

/* ─────────────── PHOTOS (IndexedDB + fallback) ─────────────── */
const PhotoDB = (() => {
  const DB_NAME = 'sheamir_memories';
  const STORE = 'photos';
  const FALLBACK_KEY = 'sc_photos_fb';
  let dbPromise = null;
  let fallbackMode = false;

  function openDB() {
    if (dbPromise) return dbPromise;
    dbPromise = new Promise((resolve, reject) => {
      if (!window.indexedDB) { reject(new Error('IndexedDB unavailable')); return; }
      const req = indexedDB.open(DB_NAME, 1);
      req.onupgradeneeded = e => {
        const db = e.target.result;
        if (!db.objectStoreNames.contains(STORE)) db.createObjectStore(STORE, { keyPath: 'id' });
      };
      req.onsuccess = e => resolve(e.target.result);
      req.onerror = () => reject(req.error || new Error('IndexedDB open failed'));
      req.onblocked = () => reject(new Error('IndexedDB blocked'));
    }).catch(err => { dbPromise = null; throw err; });
    return dbPromise;
  }
  function reqP(request) {
    return new Promise((res, rej) => { request.onsuccess = () => res(request.result); request.onerror = () => rej(request.error); });
  }
  async function ensureMode() {
    if (fallbackMode) return 'fb';
    try { await openDB(); return 'idb'; }
    catch { fallbackMode = true; return 'fb'; }
  }
  return {
    async all() {
      const mode = await ensureMode();
      if (mode === 'fb') return store.get(FALLBACK_KEY, []);
      const db = await openDB();
      const tx = db.transaction(STORE, 'readonly');
      return reqP(tx.objectStore(STORE).getAll());
    },
    async put(photo) {
      const mode = await ensureMode();
      if (mode === 'fb') {
        const list = store.get(FALLBACK_KEY, []);
        const i = list.findIndex(p => p.id === photo.id);
        if (i > -1) list[i] = photo; else list.push(photo);
        if (!store.set(FALLBACK_KEY, list)) throw new Error('storage-full');
        return;
      }
      const db = await openDB();
      const tx = db.transaction(STORE, 'readwrite');
      tx.objectStore(STORE).put(photo);
      return new Promise((res, rej) => { tx.oncomplete = res; tx.onerror = () => rej(tx.error); });
    },
    async del(id) {
      const mode = await ensureMode();
      if (mode === 'fb') {
        store.set(FALLBACK_KEY, store.get(FALLBACK_KEY, []).filter(p => p.id !== id));
        return;
      }
      const db = await openDB();
      const tx = db.transaction(STORE, 'readwrite');
      tx.objectStore(STORE).delete(id);
      return new Promise((res, rej) => { tx.oncomplete = res; tx.onerror = () => rej(tx.error); });
    }
  };
})();

function processImageFile(file, max = 1280, quality = 0.82) {
  return new Promise((resolve, reject) => {
    if (!file || !file.type.startsWith('image/')) { reject(new Error('not-an-image')); return; }
    const reader = new FileReader();
    reader.onerror = () => reject(new Error('read-failed'));
    reader.onload = () => {
      const img = new Image();
      img.onerror = () => reject(new Error('decode-failed'));
      img.onload = () => {
        try {
          const scale = Math.min(1, max / Math.max(img.width, img.height));
          const c = document.createElement('canvas');
          c.width = Math.max(1, Math.round(img.width * scale));
          c.height = Math.max(1, Math.round(img.height * scale));
          c.getContext('2d').drawImage(img, 0, 0, c.width, c.height);
          resolve(c.toDataURL('image/jpeg', quality));
        } catch { reject(new Error('canvas-failed')); }
      };
      img.src = reader.result;
    };
    reader.readAsDataURL(file);
  });
}

const photoGrid = $('#photoGrid');
const photosEmpty = $('#photosEmpty');
let photoList = [];
let lightboxIndex = -1;

function renderPhotos() {
  photoGrid.innerHTML = '';
  photosEmpty.hidden = photoList.length > 0;
  photoGrid.hidden = photoList.length === 0;
  photoList.slice().sort((a, b) => (b.createdAt || 0) - (a.createdAt || 0)).forEach((p, i) => {
    const fig = document.createElement('figure');
    fig.className = 'photo-card reveal visible';
    fig.tabIndex = 0;
    fig.style.animationDelay = (i * 0.06) + 's';
    fig.innerHTML = `
      <span class="photo-heart">💗</span>
      <img src="${p.data}" alt="${esc(p.caption || 'Our memory')}"/>
      <figcaption>
        <strong>${esc(p.caption || 'Our memory')}</strong>
        <span>${esc(formatDate(p.date) || '')}</span>
      </figcaption>`;
    const open = () => openLightbox(p.id);
    fig.addEventListener('click', open);
    fig.addEventListener('keydown', e => { if (e.key === 'Enter') open(); });
    photoGrid.appendChild(fig);
  });
}
async function refreshPhotos() {
  try { photoList = await PhotoDB.all(); }
  catch { photoList = []; }
  renderPhotos();
}

$('#photoInput').addEventListener('change', async e => {
  const files = Array.from(e.target.files || []);
  e.target.value = '';
  if (!files.length) return;
  toast(`📷 Adding ${files.length} photo${files.length > 1 ? 's' : ''}…`);
  let added = 0;
  for (const file of files) {
    try {
      const data = await processImageFile(file);
      const photo = {
        id: uid(), data, caption: 'Our memory', date: todayISO(),
        desc: '', createdAt: Date.now()
      };
      await PhotoDB.put(photo);
      added++;
    } catch (err) {
      if (err && err.message === 'storage-full') {
        toast('💔 Browser storage is full — delete some photos first.');
        break;
      }
      toast('💔 That file could not be added — try another image.');
    }
  }
  if (added) {
    await refreshPhotos();
    toast(added === 1 ? '📸 One new memory saved!' : `📸 ${added} new memories saved!`, { sub: 'Stored safely in this browser' });
  }
});

/* Lightbox */
const lightbox = $('#lightbox');
function currentPhoto() { return photoList[lightboxIndex] || null; }
function paintLightbox() {
  const p = currentPhoto();
  if (!p) return;
  $('#lbImg').src = p.data;
  $('#lbImg').alt = p.caption || 'Our memory';
  $('#lbCaption').textContent = p.caption || 'Our memory';
  $('#lbDate').textContent = formatDate(p.date);
  $('#lbDesc').textContent = p.desc || '';
}
function openLightbox(id) {
  const sorted = photoList.slice().sort((a, b) => (b.createdAt || 0) - (a.createdAt || 0));
  photoList = sorted;
  lightboxIndex = sorted.findIndex(p => p.id === id);
  if (lightboxIndex < 0) return;
  paintLightbox();
  openOverlay(lightbox);
}
function stepLightbox(dir) {
  if (!photoList.length) return;
  lightboxIndex = (lightboxIndex + dir + photoList.length) % photoList.length;
  paintLightbox();
}
$('#lbClose').addEventListener('click', () => closeOverlay(lightbox));
$('#lbPrev').addEventListener('click', () => stepLightbox(-1));
$('#lbNext').addEventListener('click', () => stepLightbox(1));
document.addEventListener('keydown', e => {
  if (!lightbox.classList.contains('open')) return;
  if (e.key === 'ArrowLeft') stepLightbox(-1);
  if (e.key === 'ArrowRight') stepLightbox(1);
});

/* Photo details form */
const photoForm = $('#photoForm');
$('#lbEdit').addEventListener('click', () => {
  const p = currentPhoto();
  if (!p) return;
  $('#pfCaption').value = p.caption || '';
  $('#pfDate').value = p.date || '';
  $('#pfDesc').value = p.desc || '';
  openOverlay(photoForm);
  setTimeout(() => $('#pfCaption').focus({ preventScroll: true }), 80);
});
$('#pfCancel').addEventListener('click', () => closeOverlay(photoForm));
$('#photoFormEl').addEventListener('submit', async e => {
  e.preventDefault();
  const p = currentPhoto();
  if (!p) return;
  p.caption = $('#pfCaption').value.trim() || 'Our memory';
  p.date = $('#pfDate').value;
  p.desc = $('#pfDesc').value.trim();
  try {
    await PhotoDB.put(p);
    closeOverlay(photoForm);
    renderPhotos();
    paintLightbox();
    toast('📸 Photo details saved.');
  } catch {
    toast('💔 Could not save changes.');
  }
});
$('#lbDelete').addEventListener('click', () => {
  const p = currentPhoto();
  if (!p) return;
  askConfirm('Delete this photo from our album?', async () => {
    try {
      await PhotoDB.del(p.id);
      closeOverlay(lightbox);
      await refreshPhotos();
      toast('📸 Photo removed.');
    } catch { toast('💔 Could not delete the photo.'); }
  });
});

/* ─────────────── LOVE BUTTON COUNTER ─────────────── */
const LOVE_KEY = 'sc_love_clicks';
let loveCount = store.get(LOVE_KEY, 0);
const loveTotalEl = $('#loveTotal');
const loveMsgEl = $('#loveMsg');
function paintLoveCount() { loveTotalEl.textContent = String(loveCount); }
paintLoveCount();

$('#loveBtn').addEventListener('click', e => {
  loveCount++;
  if (!store.set(LOVE_KEY, loveCount)) {
    loveCount--;
    toast('💔 Browser storage is full — love is free, but storage isn’t!');
    return;
  }
  paintLoveCount();
  const btn = e.currentTarget;
  btn.classList.remove('pump'); void btn.offsetWidth; btn.classList.add('pump');
  const c = centerOf(btn);
  burst(c.x, c.y, { count: 14, spread: 170, up: 180, size: 18 });
  let msg;
  if (loveCount % 10 === 0) msg = 'Infinite love unlocked! 🎉💗';
  else msg = (loveCount % 2 === 1)
    ? 'One more reason to love you.'
    : 'My love for you keeps growing.';
  loveMsgEl.textContent = msg;
  loveMsgEl.classList.remove('pop'); void loveMsgEl.offsetWidth; loveMsgEl.classList.add('pop');
});
$('#resetLoveBtn').addEventListener('click', () => {
  askConfirm(`Reset the love counter back to 0? (It's currently ${loveCount} 💗)`, () => {
    loveCount = 0;
    store.set(LOVE_KEY, 0);
    paintLoveCount();
    loveMsgEl.textContent = 'Counter reset — but my love never resets. 💕';
    toast('❤️ Counter reset. Let’s send love all over again!');
  });
});

/* ─────────────── MEMORIES TIMELINE ─────────────── */
const MEM_KEY = 'sc_memories';
const TYPE_META = {
  beginning: { icon: '🌹', label: 'Beginning' },
  moment:    { icon: '🌷', label: 'Special moment' },
  milestone: { icon: '⭐', label: 'Milestone' },
  future:    { icon: '🌙', label: 'Future dream' }
};
const SEED_MEMORIES = [
  {
    id: 'm1', type: 'beginning', date: '2025-05-10',
    title: 'The beginning of our story',
    desc: 'The day everything changed. A simple “hello” that became my favorite word — because it was the start of us. 💕'
  },
  {
    id: 'm2', type: 'moment', date: '2025-05-18',
    title: 'My first love letter to you',
    desc: 'I wrote my heart on a page and pressed send with shaking hands. You said it made you smile all day — and I decided to make you smile like that forever.'
  },
  {
    id: 'm3', type: 'moment', date: '2025-06-21',
    title: 'Our first late-night talk',
    desc: 'We talked until the stars gave up and the sun came back. I learned the sound of your laugh — and I’ve been addicted to it since.'
  },
  {
    id: 'm4', type: 'milestone', date: '2025-07-10',
    title: '10 reasons, 1000 smiles',
    desc: 'I wrote you ten reasons why I love you. You replied with the eleventh: “because you never stop choosing me.” ⭐'
  },
  {
    id: 'm5', type: 'moment', date: '2026-01-01',
    title: 'Our first New Year together',
    desc: 'While the fireworks painted the sky, I only had eyes for you. New year, same wish: you, always.'
  },
  {
    id: 'm6', type: 'future', date: '2026-12-25',
    title: 'Our next Christmas together',
    desc: 'I’m already imagining the lights, the cold, your hands in mine, and the way you’ll laugh when I sing off-key. 🎄'
  },
  {
    id: 'm7', type: 'future', date: '2027-05-10',
    title: 'Our second anniversary — and every one after',
    desc: 'Two years, then ten, then a lifetime of May 10ths. I want to celebrate every single one with you. 🌙'
  }
];
function getMemories() {
  const existing = store.get(MEM_KEY, null);
  if (existing === null) { store.set(MEM_KEY, SEED_MEMORIES); return SEED_MEMORIES.slice(); }
  return Array.isArray(existing) ? existing : [];
}
function saveMemories(list) {
  if (!store.set(MEM_KEY, list)) {
    toast('💔 Storage is full — try a smaller photo on the memory.');
    return false;
  }
  return true;
}

const timeline = $('#timeline');
const timelineEmpty = $('#timelineEmpty');
function renderTimeline() {
  const list = getMemories().slice().sort((a, b) => (a.date || '').localeCompare(b.date || ''));
  timeline.innerHTML = '';
  timelineEmpty.hidden = list.length > 0;
  timeline.hidden = list.length === 0;
  list.forEach((m, i) => {
    const meta = TYPE_META[m.type] || TYPE_META.moment;
    const item = document.createElement('article');
    item.className = 'tl-item reveal visible';
    item.style.animationDelay = (i * 0.08) + 's';
    item.innerHTML = `
      <div class="tl-dot" aria-hidden="true">${meta.icon}</div>
      <div class="tl-card glass">
        <span class="tl-type">${meta.icon} ${meta.label}</span>
        <time datetime="${esc(m.date || '')}">${esc(formatDate(m.date))}</time>
        <h3>${esc(m.title)}</h3>
        <p>${esc(m.desc || '')}</p>
        ${m.photo ? `<img src="${m.photo}" alt="${esc(m.title)}"/>` : ''}
        <div class="tl-actions">
          <button class="btn-ghost edit" type="button">✏️ Edit</button>
          <button class="btn-ghost del" type="button">🗑️ Delete</button>
        </div>
      </div>`;
    item.querySelector('.edit').addEventListener('click', () => openMemoryForm(m.id));
    item.querySelector('.del').addEventListener('click', () => {
      askConfirm(`Delete “${m.title}” from our timeline?`, () => {
        saveMemories(getMemories().filter(x => x.id !== m.id));
        renderTimeline();
        toast('🌷 Memory removed.');
      });
    });
    timeline.appendChild(item);
  });
}

const memoryForm = $('#memoryForm');
let editingMemoryId = null;
let pendingMemoryPhoto = null;
function openMemoryForm(id = null) {
  editingMemoryId = id;
  pendingMemoryPhoto = null;
  const m = id ? getMemories().find(x => x.id === id) : null;
  $('#mfHeading').textContent = m ? 'Edit Memory' : 'Add a Memory';
  $('#mfTitle').value = m ? m.title : '';
  $('#mfDate').value = m ? m.date : todayISO();
  $('#mfType').value = m ? (m.type || 'moment') : 'moment';
  $('#mfDesc').value = m ? (m.desc || '') : '';
  $('#mfPhoto').value = '';
  $('#mfPhotoHint').textContent = m && m.photo ? 'A photo is attached — choose a new one to replace it.' : '';
  openOverlay(memoryForm);
  setTimeout(() => $('#mfTitle').focus({ preventScroll: true }), 80);
}
$('#addMemoryBtn').addEventListener('click', () => openMemoryForm());
$('#mfCancel').addEventListener('click', () => closeOverlay(memoryForm));
$('#mfPhoto').addEventListener('change', async e => {
  const file = e.target.files && e.target.files[0];
  if (!file) return;
  try {
    pendingMemoryPhoto = await processImageFile(file, 900, 0.72);
    $('#mfPhotoHint').textContent = '✓ Photo ready to be saved with this memory.';
  } catch {
    pendingMemoryPhoto = null;
    $('#mfPhotoHint').textContent = '💔 Could not read that image — try another one.';
  }
});
$('#memoryFormEl').addEventListener('submit', e => {
  e.preventDefault();
  const data = {
    title: $('#mfTitle').value.trim(),
    date: $('#mfDate').value,
    type: $('#mfType').value,
    desc: $('#mfDesc').value.trim()
  };
  if (!data.title || !data.date) return;
  const list = getMemories();
  if (editingMemoryId) {
    const i = list.findIndex(x => x.id === editingMemoryId);
    if (i > -1) {
      list[i] = { ...list[i], ...data };
      if (pendingMemoryPhoto) list[i].photo = pendingMemoryPhoto;
    }
    if (!saveMemories(list)) return;
    toast('🌷 Memory updated.');
  } else {
    const item = { id: uid(), ...data };
    if (pendingMemoryPhoto) item.photo = pendingMemoryPhoto;
    list.push(item);
    if (!saveMemories(list)) return;
    toast('🌷 New memory added to our story.');
  }
  closeOverlay(memoryForm);
  editingMemoryId = null;
  pendingMemoryPhoto = null;
  renderTimeline();
});

/* ─────────────── REASONS ─────────────── */
const REASONS = [
  'Your smile can fix my worst days.',
  'You laugh with your whole heart.',
  'You are gentle with my silliest ideas.',
  'Your voice is my favorite sound in any room.',
  'You remember the little things I forget I even said.',
  'You make ordinary days feel like celebrations.',
  'Your eyes sparkle when you talk about what you love.',
  'You are patient with me, even when I’m slow.',
  'You believe in me when I forget how to believe in myself.',
  'Your hugs feel exactly like home.',
  'You are kind to everyone around you.',
  'You dance when nobody’s watching — and it’s adorable.',
  'You turn hard moments into stories we’ll laugh about later.',
  'You listen. Really listen.',
  'Your texts make my heart jump every single time.',
  'You make me want to be a better person.',
  'You cry real tears and laugh real laughs — no masks with me.',
  'You are brave, even when you’re scared.',
  'Your voice notes are my favorite songs.',
  'You make silence comfortable.',
  'You forgave me, stayed, and chose us.',
  'You cheer the loudest for my smallest wins.',
  'You dream big, and I get a front-row seat.',
  'You make food taste better just by being there.',
  'You are my favorite notification.',
  'You teach me new ways to love, every day.',
  'You are imperfect in the most perfect ways.',
  'You are simply, beautifully you.',
  'Because forever with you still sounds too short.',
  'Because you chose me, too.',
  'Because your happiness is somehow my happiness.',
  'Because in every lifetime, I’d find you again.'
];
const SEEN_KEY = 'sc_reasons_seen';
let seenReasons = store.get(SEEN_KEY, []);
if (!Array.isArray(seenReasons)) seenReasons = [];
let lastReasonIdx = -1;

function paintProgress() {
  $('#reasonProgress').textContent = `${seenReasons.length} of ${REASONS.length} discovered`;
}
paintProgress();

$('#reasonBtn').addEventListener('click', e => {
  bounce(e.currentTarget);
  let idx;
  do { idx = Math.floor(Math.random() * REASONS.length); }
  while (REASONS.length > 1 && idx === lastReasonIdx);
  lastReasonIdx = idx;
  const text = REASONS[idx];
  const card = $('#reasonCard');
  $('#reasonText').textContent = text;
  card.classList.remove('flip'); void card.offsetWidth; card.classList.add('flip');
  if (!seenReasons.includes(idx)) {
    seenReasons.push(idx);
    store.set(SEEN_KEY, seenReasons);
    paintProgress();
    if (seenReasons.length === REASONS.length) {
      setTimeout(() => toast('💗 You discovered ALL the reasons! But the real list has no end…'), 600);
    }
  }
  const c = centerOf(card);
  sparkle(c.x, c.y, 6);
});

/* ─────────────── SURPRISE ─────────────── */
const surpriseOverlay = $('#surpriseOverlay');
$('#surpriseBtn').addEventListener('click', e => {
  const r = e.currentTarget.getBoundingClientRect();
  burst(r.left + r.width / 2, r.top + r.height / 2, { count: 20, spread: 220, up: 220, size: 22 });
  openOverlay(surpriseOverlay);
  /* Rain hearts + petals inside the surprise */
  if (!RM) {
    const rain = setInterval(() => {
      if (!surpriseOverlay.classList.contains('open')) { clearInterval(rain); return; }
      const x = Math.random() * window.innerWidth;
      burst(x, -20, { count: 2, chars: ['💕','🌹','💗','✨','❤️'], spread: 40, up: -40, size: 18 });
    }, 320);
    setTimeout(() => clearInterval(rain), 9000);
  }
});
$('#closeSurprise').addEventListener('click', () => closeOverlay(surpriseOverlay));

/* ─────────────── MUSIC (WebAudio ambient — never autoplays) ─────────────── */
const Music = (() => {
  const AC = window.AudioContext || window.webkitAudioContext;
  const state = {
    ctx: null, master: null, playing: false, muted: false,
    volume: store.get('sc_vol', 55) / 100,
    chordTimer: null, melodyTimer: null, chordIdx: 0
  };
  /* Soft romantic progression: Cmaj7 → Am7 → Fmaj7 → G6 */
  const CHORDS = [
    [261.63, 329.63, 392.00, 493.88],
    [220.00, 261.63, 329.63, 392.00],
    [174.61, 220.00, 261.63, 329.63],
    [196.00, 246.94, 293.66, 392.00]
  ];
  const MELODY = [523.25, 587.33, 659.25, 783.99, 880.00, 659.25, 587.33];

  function ensure() {
    if (!AC) return false;
    if (!state.ctx) {
      state.ctx = new AC();
      state.master = state.ctx.createGain();
      state.master.gain.value = state.muted ? 0 : state.volume * 0.22;
      state.master.connect(state.ctx.destination);
    }
    return true;
  }
  function playChord() {
    const ctx = state.ctx;
    const chord = CHORDS[state.chordIdx % CHORDS.length];
    state.chordIdx++;
    const now = ctx.currentTime;
    chord.forEach((freq, i) => {
      const osc = ctx.createOscillator();
      const g = ctx.createGain();
      osc.type = i % 2 ? 'sine' : 'triangle';
      osc.frequency.value = freq;
      const peak = 0.05 / (i * 0.4 + 1);
      g.gain.setValueAtTime(0.0001, now);
      g.gain.exponentialRampToValueAtTime(peak, now + 1.4);
      g.gain.exponentialRampToValueAtTime(0.0001, now + 4.6);
      osc.connect(g); g.connect(state.master);
      osc.start(now); osc.stop(now + 4.8);
    });
  }
  function playNote() {
    const ctx = state.ctx;
    const freq = MELODY[Math.floor(Math.random() * MELODY.length)];
    const now = ctx.currentTime;
    const osc = ctx.createOscillator();
    const g = ctx.createGain();
    osc.type = 'sine';
    osc.frequency.value = freq;
    g.gain.setValueAtTime(0.0001, now);
    g.gain.exponentialRampToValueAtTime(0.05, now + 0.03);
    g.gain.exponentialRampToValueAtTime(0.0001, now + 1.6);
    osc.connect(g); g.connect(state.master);
    osc.start(now); osc.stop(now + 1.7);
  }
  return {
    available: !!AC,
    get playing() { return state.playing; },
    get muted() { return state.muted; },
    get volume() { return state.volume; },
    start() {
      if (!ensure()) return false;
      if (state.ctx.state === 'suspended') state.ctx.resume();
      if (state.playing) return true;
      state.playing = true;
      playChord();
      state.chordTimer = setInterval(playChord, 4600);
      state.melodyTimer = setInterval(() => { if (Math.random() < 0.75) playNote(); }, 1900);
      return true;
    },
    stop() {
      state.playing = false;
      clearInterval(state.chordTimer);
      clearInterval(state.melodyTimer);
      if (state.ctx) state.ctx.suspend();
    },
    setVolume(v) {
      state.volume = v;
      store.set('sc_vol', Math.round(v * 100));
      if (state.master && !state.muted) {
        state.master.gain.setTargetAtTime(v * 0.22, state.ctx.currentTime, 0.1);
      }
    },
    toggleMute() {
      state.muted = !state.muted;
      store.set('sc_mute', state.muted);
      if (state.master) {
        state.master.gain.setTargetAtTime(state.muted ? 0 : state.volume * 0.22, state.ctx.currentTime, 0.08);
      }
      return state.muted;
    },
    initMuted() {
      state.muted = !!store.get('sc_mute', false);
      if (state.master) state.master.gain.value = state.muted ? 0 : state.volume * 0.22;
    }
  };
})();

const musicPlay = $('#musicPlay');
const musicMute = $('#musicMute');
const musicVolume = $('#musicVolume');
musicVolume.value = String(store.get('sc_vol', 55));

if (!Music.available) {
  $('#musicPanel').style.display = 'none';
  $('#musicToggle').style.display = 'none';
} else {
  Music.initMuted();
  musicMute.textContent = store.get('sc_mute', false) ? '🔇' : '🔊';
  musicPlay.addEventListener('click', () => {
    if (Music.playing) {
      Music.stop();
      musicPlay.textContent = '▶';
      musicPlay.setAttribute('aria-label', 'Play music');
      toast('🎵 Music paused — the quiet is ours too.');
    } else {
      if (Music.start()) {
        musicPlay.textContent = '⏸';
        musicPlay.setAttribute('aria-label', 'Pause music');
        toast('🎵 Soft ambient love notes, just for us 🎵');
      }
    }
  });
  musicMute.addEventListener('click', () => {
    const muted = Music.toggleMute();
    musicMute.textContent = muted ? '🔇' : '🔊';
    musicMute.setAttribute('aria-label', muted ? 'Unmute music' : 'Mute music');
  });
  musicVolume.addEventListener('input', e => Music.setVolume(Number(e.target.value) / 100));
}
$('#musicToggle').addEventListener('click', () => {
  const panel = $('#musicPanel');
  panel.classList.toggle('show');
  if (panel.classList.contains('show')) musicPlay.focus({ preventScroll: true });
});

/* ─────────────── Init ─────────────── */
renderLetters();
renderTimeline();
refreshPhotos();

/* Keep the heart parallax subtle when scrolling on mobile */
window.addEventListener('resize', () => {
  if (!FINE_POINTER) heartParallax.style.transform = '';
}, { passive: true });
