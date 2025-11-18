<?php

require_once __DIR__ . '/../src/includes/functions.php';
session_start();
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Live Location - Bencana Banjir</title>
  <link rel="stylesheet" href="css/styles.css">
</head>
<body>
  <?php include __DIR__ . '/partials/navbar.php'; ?>

  <div style="margin:12px 18px;">
    <a href="index.php" class="btn btn-ghost">← Kembali ke Beranda</a>
  </div>

  <main class="container">
    <section class="card">
      <h2>Live Location</h2>
      <p>Gunakan fitur ini untuk mengisi lokasi laporan dengan koordinat perangkat Anda (demo — izin browser diperlukan).</p>

      <div class="live-box" style="margin-top:10px">
        <div>
          <div class="live-label">Koordinat</div>
          <div id="live-coords" class="live-coords">Belum ada koordinat</div>
        </div>
        <div style="margin-left:auto;display:flex;gap:8px;align-items:center">
          <button id="btn-live-loc" type="button" class="btn btn-primary">Gunakan Lokasi</button>
          <button id="btn-copy-loc" type="button" class="btn btn-ghost">Salin Lokasi</button>
        </div>
      </div>

      <div id="map-placeholder" style="margin-top:12px" class="card">Peta placeholder — integrasi Leaflet tersedia jika diperlukan.</div>

      <div style="margin-top:12px">
        <p class="small muted">Catatan: koordinat hanya untuk demo, tidak dikirim otomatis kecuali Anda mengisi form di halaman Lapor.</p>
      </div>
    </section>
  </main>

  <footer class="site-footer"><div class="container"><small>Kontak darurat: 112</small></div></footer>
  <script src="js/app.js"></script>
</body>
</html>