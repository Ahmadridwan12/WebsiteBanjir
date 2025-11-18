<?php

require_once __DIR__ . '/../src/includes/functions.php';
session_start();
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Sumber & Kontak - Bencana Banjir</title>
  <link rel="stylesheet" href="css/styles.css">
</head>
<body>
  <?php include __DIR__ . '/partials/navbar.php'; ?>

  <!-- tombol kembali -->
  <div style="margin:12px 18px;">
    <a href="index.php" class="btn btn-ghost" aria-label="Kembali ke beranda">← Kembali ke Beranda</a>
  </div>

  <main class="container">
    <section class="card">
      <h2>Sumber & Kontak</h2>
      <ul>
        <li>BNPB: <a href="https://bnpb.go.id" target="_blank" rel="noopener">bnpb.go.id</a></li>
        <li>BMKG: <a href="https://bmkg.go.id" target="_blank" rel="noopener">bmkg.go.id</a></li>
        <li>Nomor darurat: 112</li>
      </ul>
    </section>
  </main>

  <footer class="site-footer">
    <div class="container">
      <small>Kontak darurat: 112 | Sumber: BNPB, BMKG</small>
    </div>
  </footer>

  <script src="js/app.js"></script>
</body>
</html>