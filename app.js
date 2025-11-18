// Small client script: live location, copy location, enhance UX (no external APIs)
document.addEventListener('DOMContentLoaded', function () {
  // existing live location code (assumes IDs exist)
  const liveBtn = document.getElementById('btn-live-loc');
  const coordBox = document.getElementById('live-coords');
  const lokasiInput = document.querySelector('input[name="lokasi"]');
  const copyBtn = document.getElementById('btn-copy-loc');

  function setCoords(lat, lon) {
    const text = `Lat: ${lat.toFixed(5)}, Lon: ${lon.toFixed(5)}`;
    if (coordBox) coordBox.textContent = text;
    if (lokasiInput && lokasiInput.value.trim() === '') {
      lokasiInput.value = `Koordinat (${lat.toFixed(5)}, ${lon.toFixed(5)})`;
    }
  }

  if (liveBtn) {
    liveBtn.addEventListener('click', function () {
      if (!navigator.geolocation) { alert('Geolocation tidak didukung.'); return; }
      liveBtn.disabled = true;
      liveBtn.textContent = 'Mencari lokasi...';
      navigator.geolocation.getCurrentPosition(function (pos) {
        setCoords(pos.coords.latitude, pos.coords.longitude);
        liveBtn.textContent = 'Lokasi ditemukan ✓';
        setTimeout(()=>{ liveBtn.textContent='Gunakan Lokasi'; liveBtn.disabled=false; }, 900);
      }, function (err) {
        alert('Gagal memperoleh lokasi: ' + (err.message||'unknown'));
        liveBtn.textContent = 'Gunakan Lokasi';
        liveBtn.disabled = false;
      }, { enableHighAccuracy:true, timeout:10000 });
    });
  }

  if (copyBtn && coordBox) {
    copyBtn.addEventListener('click', function () {
      const text = coordBox.textContent || '';
      if (!text) { alert('Tidak ada koordinat'); return; }
      navigator.clipboard?.writeText(text).then(()=> {
        copyBtn.textContent = 'Tersalin ✓';
        setTimeout(()=> copyBtn.textContent = 'Salin Lokasi', 900);
      }).catch(()=>alert('Gagal salin.'));
    });
  }

  // dark mode toggle
  const btnDark = document.getElementById('btn-dark-mode');
  if (btnDark) {
    const saved = localStorage.getItem('bb-dark');
    if (saved === '1') document.body.classList.add('dark-mode');
    btnDark.addEventListener('click', function () {
      document.body.classList.toggle('dark-mode');
      const on = document.body.classList.contains('dark-mode') ? '1' : '0';
      localStorage.setItem('bb-dark', on);
      btnDark.textContent = document.body.classList.contains('dark-mode') ? 'Light' : 'Dark';
    });
  }

  // smooth anchors
  document.querySelectorAll('a[href^="#"]').forEach(a => {
    a.addEventListener('click', function (e) {
      const target = document.querySelector(this.getAttribute('href'));
      if (target) { e.preventDefault(); target.scrollIntoView({behavior:'smooth'}); }
    });
  });

  // navbar toggle + smooth highlight
  const navToggle = document.getElementById('nav-toggle');
  const navLinks = document.getElementById('nav-links');

  if (navToggle && navLinks) {
    navToggle.addEventListener('click', function () {
      const show = navLinks.classList.toggle('show');
      navToggle.setAttribute('aria-expanded', show ? 'true' : 'false');
    });
  }

  // active link on scroll (simple)
  const sections = document.querySelectorAll('main section[id], footer[id]');
  const navAnchors = document.querySelectorAll('.nav-links a[href^="#"]');
  function onScroll() {
    let current = '';
    sections.forEach(sec => {
      const rect = sec.getBoundingClientRect();
      if (rect.top <= 120 && rect.bottom >= 120) current = sec.id;
    });
    navAnchors.forEach(a => {
      a.classList.toggle('active', a.getAttribute('href') === '#' + current);
    });
  }
  window.addEventListener('scroll', onScroll);
  onScroll();

  // dropdown behavior (append)
  document.addEventListener('click', function (e) {
    const toggle = e.target.closest('.dropdown-toggle');
    if (toggle) {
      const parent = toggle.closest('.has-dropdown');
      const isOpen = parent.classList.toggle('show');
      toggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
      // close other dropdowns
      document.querySelectorAll('.has-dropdown').forEach(h => {
        if (h !== parent) { h.classList.remove('show'); h.querySelector('.dropdown-toggle')?.setAttribute('aria-expanded','false'); }
      });
      return;
    }
    // click outside -> close dropdowns
    if (!e.target.closest('.has-dropdown')) {
      document.querySelectorAll('.has-dropdown').forEach(h => { h.classList.remove('show'); h.querySelector('.dropdown-toggle')?.setAttribute('aria-expanded','false'); });
    }
  });

  // Flood animation control
  const btnFlood = document.getElementById('btn-flood-anim');
  const btnReset = document.getElementById('btn-flood-reset');
  const waterEl = document.querySelector('.water');
  const wrapper = document.querySelector('.water-wrapper');

  if (btnFlood && waterEl) {
    btnFlood.addEventListener('click', function () {
      const isRising = waterEl.classList.toggle('flood-rise');
      btnFlood.textContent = isRising ? 'Hentikan Animasi' : 'Mulai Animasi';
      // optional: add subtle pulse to wrapper when rising
      wrapper.style.boxShadow = isRising ? '0 18px 40px rgba(3,119,189,0.08)' : '';
    });
  }

  if (btnReset && waterEl) {
    btnReset.addEventListener('click', function () {
      waterEl.classList.remove('flood-rise');
      if (btnFlood) btnFlood.textContent = 'Mulai Animasi';
      wrapper.style.boxShadow = '';
    });
  }

  // reveal cards on scroll (IntersectionObserver)
  const cards = document.querySelectorAll('.card-anim');
  if ('IntersectionObserver' in window) {
    const io = new IntersectionObserver((entries) => {
      entries.forEach(e => {
        if (e.isIntersecting) {
          e.target.classList.add('in-view');
          // optionally unobserve to reduce work
          io.unobserve(e.target);
        }
      });
    }, {threshold: 0.12});
    cards.forEach(c => io.observe(c));
  } else {
    // fallback
    cards.forEach(c => c.classList.add('in-view'));
  }
});
// append: behavior for disasters page and small UI
document.addEventListener('DOMContentLoaded', function () {
  // existing behaviors...

  // ensure card reveal still works for article cards
  const cards = document.querySelectorAll('.card-anim');
  if ('IntersectionObserver' in window) {
    const io = new IntersectionObserver((entries) => {
      entries.forEach(e => {
        if (e.isIntersecting) {
          e.target.classList.add('in-view');
          io.unobserve(e.target);
        }
      });
    }, {threshold: 0.12});
    cards.forEach(c => io.observe(c));
  } else {
    cards.forEach(c => c.classList.add('in-view'));
  }
});