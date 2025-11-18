<?php

require_once __DIR__ . '/../src/includes/functions.php';
session_start();

// static sample articles (extendable)
$articles = [
  [
    'id' => 1,
    'title' => 'Banjir Bandang: Pelajaran dari Wilayah X',
    'summary' => 'Analisis penyebab banjir bandang dan rekomendasi mitigasi berbasis komunitas.',
    'content' => 'Banjir bandang terjadi setelah hujan ekstrem di hulu dan longsor. Rekomendasi termasuk pemetaan bahaya, jalur evakuasi, dan peringatan dini. Studi kasus menampilkan peran relawan lokal.',
    'tags' => ['flood','bandang','mitigasi'],
    'source' => 'https://example.org/article-1'
  ],
  [
    'id' => 2,
    'title' => 'Topan & Dampaknya di Wilayah Pesisir',
    'summary' => 'Ringkasan dampak topan besar pada infrastruktur pesisir dan strategi adaptasi.',
    'content' => 'Topan membawa kombinasi angin kencang dan badai laut. Proteksi pesisir, sistem peringatan dini, dan rencana evakuasi penting untuk mengurangi korban.',
    'tags' => ['cyclone','coastal','adaptation'],
    'source' => 'https://example.org/article-2'
  ],
  [
    'id' => 3,
    'title' => 'Kebakaran Hutan & Perubahan Iklim',
    'summary' => 'Keterkaitan kebakaran hutan dengan musim kering yang diperburuk oleh perubahan iklim.',
    'content' => 'Kebakaran besar meningkatkan risiko banjir sesudahnya (runoff) akibat hilangnya vegetasi. Pengelolaan lanskap dan patroli dini dapat membantu mencegah kejadian besar.',
    'tags' => ['wildfire','climate','landscape'],
    'source' => 'https://example.org/article-3'
  ],
  // ...tambah artikel sesuai kebutuhan...
];

?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Artikel Dunia - Bencana & Mitigasi</title>
  <link rel="stylesheet" href="css/styles.css">
  <style>
    /* minimal tambahan tampilan list artikel & modal */
    .articles-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:14px;margin-top:12px}
    .article-card{padding:12px;border-radius:12px;background:linear-gradient(180deg,#fff,#fbfeff);box-shadow:var(--shadow);border:1px solid rgba(2,24,40,0.04)}
    .article-tags{display:flex;gap:6px;flex-wrap:wrap;margin-top:8px}
    .tag{background:#eef9ff;color:var(--accent);padding:6px 8px;border-radius:999px;font-size:13px}
    /* modal */
    .modal{position:fixed;left:0;top:0;width:100%;height:100%;display:none;align-items:center;justify-content:center;background:rgba(2,24,40,0.45);z-index:200}
    .modal.open{display:flex}
    .modal-card{width:min(900px,94%);max-height:86vh;overflow:auto;padding:18px;border-radius:12px;background:var(--card);box-shadow:0 24px 60px rgba(2,24,40,0.3)}
    .meta{font-size:13px;color:var(--muted)}
    .filter-row{display:flex;gap:8px;flex-wrap:wrap;margin-top:10px}
  </style>
</head>
<body>
  <?php include __DIR__ . '/partials/navbar.php'; ?>

  <div style="margin:12px 18px;">
    <a href="index.php" class="btn btn-ghost">← Kembali ke Beranda</a>
  </div>

  <main class="container">
    <section class="card">
      <h2>Artikel & Informasi Bencana Dunia</h2>
      <p class="small muted">Daftar artikel informatif, studi kasus dan sumber eksternal yang dapat ditelusuri. Gunakan pencarian/filter untuk menemukan topik.</p>

      <div style="margin-top:12px">
        <input id="article-search" class="input" placeholder="Cari judul atau isi..." style="width:100%;max-width:560px">
        <div class="filter-row" aria-hidden="false" style="margin-top:8px">
          <button class="btn btn-ghost tag-filter" data-tag="">Semua</button>
          <button class="btn btn-ghost tag-filter" data-tag="flood">Flood</button>
          <button class="btn btn-ghost tag-filter" data-tag="bandang">Banjir Bandang</button>
          <button class="btn btn-ghost tag-filter" data-tag="cyclone">Topan</button>
          <button class="btn btn-ghost tag-filter" data-tag="wildfire">Wildfire</button>
          <button class="btn btn-ghost tag-filter" data-tag="climate">Iklim</button>
        </div>
      </div>
    </section>

    <section class="articles-grid" id="articles-list" aria-live="polite">
      <?php foreach ($articles as $a): ?>
        <article class="article-card card-anim" tabindex="0"
          data-article="<?php echo htmlspecialchars(json_encode($a), ENT_QUOTES, 'UTF-8'); ?>">
          <h3><?php echo escapeHtml($a['title']); ?></h3>
          <p class="meta"><?php echo escapeHtml($a['summary']); ?></p>
          <div class="article-tags">
            <?php foreach ($a['tags'] as $t): ?>
              <span class="tag"><?php echo escapeHtml($t); ?></span>
            <?php endforeach; ?>
          </div>
          <div style="margin-top:10px;display:flex;gap:8px">
            <button class="btn btn-primary btn-read">Baca</button>
            <a class="btn btn-ghost" href="<?php echo escapeHtml($a['source']); ?>" target="_blank" rel="noopener">Sumber</a>
          </div>
        </article>
      <?php endforeach; ?>
    </section>
  </main>

  <!-- modal baca lengkap -->
  <div id="article-modal" class="modal" role="dialog" aria-hidden="true">
    <div class="modal-card">
      <div style="display:flex;justify-content:space-between;align-items:center">
        <h3 id="modal-title"></h3>
        <button id="modal-close" class="btn btn-ghost">Tutup</button>
      </div>
      <div id="modal-meta" class="meta" style="margin-top:6px"></div>
      <div id="modal-body" style="margin-top:12px;line-height:1.6"></div>
      <div style="margin-top:12px">
        <a id="modal-source" class="btn btn-ghost" href="#" target="_blank" rel="noopener">Buka sumber</a>
      </div>
    </div>
  </div>

  <footer class="site-footer"><div class="container"><small>Kontak darurat: 112 | Sumber: BNPB, BMKG</small></div></footer>

  <script src="js/app.js"></script>
  <script>
    // small inline initializer for disasters page (keamanan: JSON di data-article sudah di-escape)
    (function(){
      const search = document.getElementById('article-search');
      const list = document.getElementById('articles-list');
      const modal = document.getElementById('article-modal');
      const modalTitle = document.getElementById('modal-title');
      const modalBody = document.getElementById('modal-body');
      const modalMeta = document.getElementById('modal-meta');
      const modalSource = document.getElementById('modal-source');

      function matches(a, q, tag) {
        q = q.toLowerCase();
        if (q) {
          if ((a.title + ' ' + a.summary + ' ' + a.content).toLowerCase().indexOf(q) === -1) return false;
        }
        if (tag && tag !== '') {
          return (a.tags || []).some(t => t.toLowerCase().indexOf(tag.toLowerCase()) !== -1);
        }
        return true;
      }

      function refresh(q = '', tag = '') {
        Array.from(list.children).forEach(card => {
          const a = JSON.parse(card.getAttribute('data-article'));
          card.style.display = matches(a, q, tag) ? '' : 'none';
        });
      }

      search?.addEventListener('input', function(){
        refresh(this.value, document.querySelector('.tag-filter.active')?.dataset.tag || '');
      });

      document.querySelectorAll('.tag-filter').forEach(btn => {
        btn.addEventListener('click', function(){
          document.querySelectorAll('.tag-filter').forEach(b=>b.classList.remove('active'));
          this.classList.add('active');
          refresh(search.value, this.dataset.tag);
        });
      });

      list.addEventListener('click', function(e){
        const read = e.target.closest('.btn-read');
        const card = e.target.closest('.article-card');
        const item = card ? JSON.parse(card.getAttribute('data-article')) : null;
        if (read && item) {
          modalTitle.textContent = item.title;
          modalMeta.textContent = 'Tags: ' + (item.tags || []).join(', ');
          modalBody.textContent = item.content;
          modalSource.href = item.source || '#';
          modal.classList.add('open');
          modal.setAttribute('aria-hidden','false');
        }
      });

      document.getElementById('modal-close').addEventListener('click', function(){
        modal.classList.remove('open');
        modal.setAttribute('aria-hidden','true');
      });

      modal.addEventListener('click', function(e){
        if (e.target === modal) { modal.classList.remove('open'); modal.setAttribute('aria-hidden','true'); }
      });
    })();
  </script>
</body>
</html>