<?php
require_once __DIR__ . '/../src/includes/functions.php';
session_start();
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Cara Penanggulangan - Bencana Banjir</title>
  <link rel="stylesheet" href="css/styles.css">
  <style>
    /* gaya timeline langkah */
    .timeline{position:relative;padding-left:18px;border-left:3px dashed rgba(2,24,40,0.06);margin-top:12px}
    .step{position:relative;padding:12px 12px 12px 18px;margin-bottom:12px;background:linear-gradient(180deg,#fff,#fbfeff);border-radius:10px;box-shadow:var(--shadow)}
    .step::before{content:'';position:absolute;left:-10px;top:18px;width:16px;height:16px;border-radius:50%;background:linear-gradient(90deg,#00c4ff,#0077b6);box-shadow:0 6px 18px rgba(2,24,40,0.08)}
    .step h4{margin:0}
    .step .hint{font-size:13px;color:var(--muted);margin-top:6px}
    .progress-bar{height:8px;background:#eef6ff;border-radius:999px;overflow:hidden;margin-top:8px}
    .progress-bar > i{display:block;height:100%;background:linear-gradient(90deg,#00c4ff,#00a3d1);width:0;transition:width 1.2s ease}
    .action-row{display:flex;gap:8px;margin-top:12px;flex-wrap:wrap}
    .printable{display:flex;gap:8px;align-items:center}
  </style>
</head>
<body>
  <?php include __DIR__ . '/partials/navbar.php'; ?>

  <div style="margin:12px 18px;">
    <a href="index.php" class="btn btn-ghost" aria-label="Kembali ke beranda">← Kembali ke Beranda</a>
  </div>

  <main class="container">
    <section class="card">
      <h2>Langkah Penanggulangan Saat Banjir</h2>
      <p>Langkah terstruktur: sebelum, saat, dan sesudah banjir. Ikuti prioritas keselamatan.</p>

      <div class="timeline" aria-hidden="false">
        <div class="step" data-step="1">
          <h4>1. Persiapan Sebelum Banjir</h4>
          <div class="hint">Siapkan tas darurat, dokumen, obat, radio, powerbank, dan rute evakuasi.</div>
          <div class="progress-bar"><i style="width:20%"></i></div>
        </div>

        <div class="step" data-step="2">
          <h4>2. Peringatan Dini & Evakuasi</h4>
          <div class="hint">Ikuti peringatan resmi. Evakuasi ke titik aman jika diminta.</div>
          <div class="progress-bar"><i style="width:50%"></i></div>
        </div>

        <div class="step" data-step="3">
          <h4>3. Saat Air Naik</h4>
          <div class="hint">Jangan berenang melawan arus. Matikan listrik bila aman. Jaga anak & lansia.</div>
          <div class="progress-bar"><i style="width:80%"></i></div>
        </div>

        <div class="step" data-step="4">
          <h4>4. Evakuasi & Bantuan</h4>
          <div class="hint">Ikuti petunjuk petugas, catat lokasi pengungsian, dan laporkan kondisi via saluran resmi.</div>
          <div class="progress-bar"><i style="width:100%"></i></div>
        </div>
      </div>

      <div class="action-row">
        <button id="btn-start-steps" class="btn btn-primary">Mulai Animasi Langkah</button>
        <button id="btn-reset-steps" class="btn btn-ghost">Reset</button>
        <div class="printable">
          <a class="btn btn-secondary" href="resources.php">Cetak Checklist</a>
        </div>
      </div>
    </section>

    <section class="card" style="margin-top:12px">
      <h3>Tips Tambahan & Checklist Ringkas</h3>
      <ul>
        <li>Pastikan nomor darurat & tetangga terdaftar.</li>
        <li>Siapkan titik kumpul aman dan jalur alternatif.</li>
        <li>Jangan menyentuh peralatan listrik saat basah.</li>
      </ul>
    </section>
  </main>

  <footer class="site-footer"><div class="container"><small>Kontak darurat: 112 | Sumber: BNPB, BMKG</small></div></footer>

  <script src="js/app.js"></script>
  <script>
    // Simple step animation: progress bars fill sequentially
    document.addEventListener('DOMContentLoaded', function(){
      const btn = document.getElementById('btn-start-steps');
      const reset = document.getElementById('btn-reset-steps');
      const bars = document.querySelectorAll('.progress-bar > i');

      btn && btn.addEventListener('click', function(){
        bars.forEach((b,i)=>{
          b.style.width = '0';
          setTimeout(()=> b.style.width = ['20%','50%','80%','100%'][i] || '100%', i*800);
        });
      });

      reset && reset.addEventListener('click', function(){
        bars.forEach(b=> b.style.width = '0');
      });
    });
  </script>
</body>
</html>