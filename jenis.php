<?php
require_once __DIR__ . '/../src/includes/functions.php';
session_start();
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Jenis Banjir - Bencana Banjir</title>
  <link rel="stylesheet" href="css/styles.css">
  <style>
    /* halaman jenis - animasi & gaya singkat */
    .type-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:14px;margin-top:12px}
    .type-card{padding:14px;border-radius:12px;background:linear-gradient(180deg,#fff,#fbfeff);box-shadow:var(--shadow);border:1px solid rgba(2,24,40,0.04)}
    .type-illustration{width:100%;height:120px;display:flex;align-items:center;justify-content:center;overflow:hidden}
    .wave-svg{width:100%;height:100%}
    .severity-pill{display:inline-block;padding:6px 10px;border-radius:999px;font-weight:700;margin-top:8px}
    .sev-low{background:#e6f9ef;color:#1b5e20}
    .sev-medium{background:#fff4e6;color:#b45309}
    .sev-high{background:#fff0f0;color:#9b1c1c}

    /* small bounce for icon */
    .icon-bounce{display:inline-block;animation:bounce .9s ease infinite;transform-origin:center bottom}
    @keyframes bounce{0%{transform:translateY(0)}50%{transform:translateY(-6px)}100%{transform:translateY(0)}}

    /* accordion */
    .accordion{margin-top:12px}
    .acc-item{border-radius:10px;overflow:hidden;border:1px solid rgba(2,24,40,0.04);margin-bottom:8px}
    .acc-head{background:linear-gradient(90deg,#fbfeff,#f2fbff);padding:10px;cursor:pointer;display:flex;justify-content:space-between;align-items:center}
    .acc-body{padding:10px;display:none;background:#fff}

    /* responsive */
    @media(max-width:560px){ .type-illustration{height:90px} }
  </style>
</head>
<body>
  <?php include __DIR__ . '/partials/navbar.php'; ?>

  <div style="margin:12px 18px;">
    <a href="index.php" class="btn btn-ghost" aria-label="Kembali ke beranda">← Kembali ke Beranda</a>
  </div>

  <main class="container">
    <header class="card">
      <h2>Jenis-jenis Banjir</h2>
      <p>Kenali tipe banjir supaya respons dan mitigasi lebih tepat.</p>
    </header>

    <section class="type-grid">
      <div class="type-card">
        <div style="display:flex;justify-content:space-between;align-items:center">
          <h3>Banjir Bandang</h3>
          <span class="severity-pill sev-high">Berisiko Tinggi</span>
        </div>
        <div class="type-illustration" aria-hidden="true">
          <!-- simple moving stream (SVG + CSS animation) -->
          <svg class="wave-svg" viewBox="0 0 200 40" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
            <g>
              <path id="bandang" d="M0 28 Q40 10 80 26 T160 26 T240 26 V40 H0 Z" fill="rgba(198, 33, 33, 0.18)"></path>
              <path d="M0 32 Q40 12 80 28 T160 28 T240 28 V40 H0 Z" fill="rgba(198, 33, 33, 0.10)"></path>
            </g>
          </svg>
        </div>
        <p>Aliran cepat dan deras, sering dipicu hujan lokal intens di hulu atau longsoran.</p>
        <ul>
          <li>Resiko tinggi terhadap pengendapan dan kerusakan infrastruktur.</li>
          <li>Evakuasi segera bila di lembah atau aliran kecil yang curam.</li>
        </ul>
        <div class="accordion">
          <div class="acc-item">
            <div class="acc-head">Tanda-tanda awalan <span>▸</span></div>
            <div class="acc-body">Suara gemuruh di hulu, air sungai tiba-tiba naik dan menjadi kotor berisi material padat.</div>
          </div>
        </div>
      </div>

      <div class="type-card">
        <div style="display:flex;justify-content:space-between;align-items:center">
          <h3>Banjir Genangan</h3>
          <span class="severity-pill sev-medium">Sedang</span>
        </div>
        <div class="type-illustration">
          <svg width="120" height="80" viewBox="0 0 120 80" xmlns="http://www.w3.org/2000/svg">
            <rect x="10" y="20" width="40" height="20" rx="4" fill="#e6f7ff"/>
            <rect x="70" y="30" width="36" height="14" rx="4" fill="#e9f8ff"/>
            <g class="icon-bounce"><circle cx="100" cy="16" r="6" fill="#00a3d1"/></g>
          </svg>
        </div>
        <p>Terjadi di area perkotaan saat drainase tak mampu menampung limpasan.</p>
        <ul>
          <li>Penyebab utama: selokan tersumbat, pembangunan di daerah resapan.</li>
        </ul>
        <div class="accordion">
          <div class="acc-item">
            <div class="acc-head">Langkah cepat <span>▸</span></div>
            <div class="acc-body">Matikan peralatan listrik di lantai dasar, pindahkan barang bernilai ke tempat tinggi.</div>
          </div>
        </div>
      </div>

      <div class="type-card">
        <div style="display:flex;justify-content:space-between;align-items:center">
          <h3>Banjir Rob</h3>
          <span class="severity-pill sev-medium">Pesisir</span>
        </div>
        <div class="type-illustration">
          <svg width="140" height="80" viewBox="0 0 140 80" xmlns="http://www.w3.org/2000/svg">
            <rect x="8" y="34" width="124" height="26" rx="6" fill="#dff6ff"/>
            <g><circle cx="24" cy="26" r="8" fill="#ffcc80"/></g>
          </svg>
        </div>
        <p>Kenaikan muka air laut (pasang tinggi, badai). Umumnya di zona pesisir.</p>
        <ul>
          <li>Perhatikan jadwal pasang-surut dan peringatan gelombang.</li>
        </ul>
        <div class="accordion">
          <div class="acc-item">
            <div class="acc-head">Mitigasi lokal <span>▸</span></div>
            <div class="acc-body">Buat penghalang sementara, pindahkan kendaraan ke lokasi aman, simpan dokumen kering di tempat tinggi.</div>
          </div>
        </div>
      </div>

      <div class="type-card">
        <div style="display:flex;justify-content:space-between;align-items:center">
          <h3>Banjir Sungai</h3>
          <span class="severity-pill sev-high">Hulu & Hilir</span>
        </div>
        <div class="type-illustration">
          <svg width="140" height="80" viewBox="0 0 140 80" xmlns="http://www.w3.org/2000/svg">
            <path d="M0 44 Q40 28 80 44 T160 44 V80 H0 Z" fill="#cfefff"/>
          </svg>
        </div>
        <p>Volume air sungai melampaui kapasitas; dapat menimbulkan luapan panjang.</p>
        <ul>
          <li>Pemantauan debit dan koordinasi waduk/sistem hulu penting.</li>
        </ul>
        <div class="accordion">
          <div class="acc-item">
            <div class="acc-head">Perhatian khusus <span>▸</span></div>
            <div class="acc-body">Ketahui jalur evakuasi di sepanjang sungai, hindari pemukiman di bantaran tanpa mitigasi.</div>
          </div>
        </div>
      </div>
    </section>

    <section class="card" style="margin-top:14px">
      <h3>Pertanyaan Umum</h3>
      <div class="accordion">
        <div class="acc-item">
          <div class="acc-head">Apakah banjir selalu berbahaya? <span>▸</span></div>
          <div class="acc-body">Tingkat bahaya bergantung pada jenis, kecepatan arus, ketinggian air, serta kesiapan warga dan evakuasi.</div>
        </div>
        <div class="acc-item">
          <div class="acc-head">Bagaimana membedakan banjir bandang dan sungai? <span>▸</span></div>
          <div class="acc-body">Banjir bandang sifatnya cepat dan tiba-tiba, biasanya di daerah lereng; banjir sungai lebih bertahap mengikuti debit sungai.</div>
        </div>
      </div>
    </section>

  </main>

  <footer class="site-footer"><div class="container"><small>Kontak darurat: 112 | Sumber: BNPB, BMKG</small></div></footer>

  <script src="js/app.js"></script>
  <script>
    // interactions: accordion + simple bandang SVG animation
    document.addEventListener('DOMContentLoaded', function(){
      document.querySelectorAll('.acc-head').forEach(h=>{
        h.addEventListener('click', ()=>{
          const body = h.nextElementSibling;
          const open = body.style.display === 'block';
          document.querySelectorAll('.acc-body').forEach(b=>b.style.display='none');
          if(!open) body.style.display = 'block';
        });
      });

      // animate bandang path horizontally (simple)
      const bandang = document.getElementById('bandang');
      if(bandang){
        bandang.animate([{transform:'translateX(0)'},{transform:'translateX(-40px)'}],{duration:2500,iterations:Infinity});
      }
    });
  </script>
</body>
</html>