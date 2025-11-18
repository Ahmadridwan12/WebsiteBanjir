<?php
require_once __DIR__ . '/../src/includes/functions.php';
require_once __DIR__ . '/../src/controllers/HomeController.php';

session_start();

$floodInfo = getFloodInfoIndonesia();

// sample incidents (demo) - tetap ada tapi tidak ditampilkan di index
$sampleIncidents = [
    ['id'=>1,'lokasi'=>'Jakarta - Jl. Sudirman','deskripsi'=>'Genangan setinggi 30 cm','severity'=>'low','hotspot'=>'Jawa','time'=>'2025-11-01 08:30'],
    ['id'=>2,'lokasi'=>'Bekasi - Perumahan A','deskripsi'=>'Air masuk rumah, butuh evakuasi ringan','severity'=>'medium','hotspot'=>'Jawa','time'=>'2025-11-03 14:10'],
    ['id'=>3,'lokasi'=>'Palembang - Bantaran Sungai','deskripsi'=>'Banjir bandang, arus deras','severity'=>'high','hotspot'=>'Sumatra','time'=>'2025-11-02 20:45'],
];
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Bencana Banjir - Info Utama</title>
  <link rel="stylesheet" href="css/styles.css">
</head>
<body>
  <?php include __DIR__ . '/partials/navbar.php'; ?>

  <main class="container">
    <?php echo renderFloodInfoIndonesia($floodInfo); ?>

    <!-- Informasi dikemas dalam banyak card yang rapi -->
    <section class="cards-grid">
      <article class="info-card card-anim">
        <h3>Penyebab Umum Banjir</h3>
        <ul>
          <li>Curah hujan ekstrem / badai.</li>
          <li>Alih fungsi lahan dan deforestasi.</li>
          <li>Pendangkalan sungai & drainase tersumbat.</li>
          <li>Pembangunan di daerah resapan.</li>
        </ul>
        <p class="small muted">Pelajari penyebab agar mitigasi tepat sasaran.</p>
      </article>

      <article class="info-card card-anim">
        <h3>Musim & Pola</h3>
        <p>Secara umum puncak musim hujan berbeda per wilayah. Di banyak tempat puncak November–Maret, namun pola lokal dapat berbeda akibat iklim.</p>
        <p class="small muted">Pantau BMKG untuk peringatan curah hujan.</p>
      </article>

      <article class="info-card card-anim">
        <h3>Daerah Rawan (Contoh)</h3>
        <ul>
          <?php foreach ($floodInfo['major_hotspots'] as $hs): ?>
            <li><?php echo htmlspecialchars($hs); ?></li>
          <?php endforeach; ?>
        </ul>
      </article>

      <article class="info-card card-anim">
        <h3>Tips Keselamatan Cepat</h3>
        <ol>
          <li>Segera naik ke tempat lebih tinggi jika air naik.</li>
          <li>Jangan menyentuh panel listrik saat basah.</li>
          <li>Siapkan tas darurat dengan dokumen & obat.</li>
        </ol>
      </article>

      <article class="info-card card-anim">
        <h3>Checklist Rumah Tangga</h3>
        <ul>
          <li>Letakkan barang berharga di rak tinggi.</li>
          <li>Siapkan kantong plastik & pelindung dokumen.</li>
          <li>Siapkan sumber cahaya & baterai cadangan.</li>
        </ul>
      </article>

      <article class="info-card card-anim">
        <h3>Peran Komunitas</h3>
        <p>Koordinasi RT/RW, pemetaan warga rentan, dan posko informasi lokal membantu mengurangi dampak.</p>
      </article>

      <article class="info-card card-anim">
        <h3>FAQ Singkat</h3>
        <p><strong>Q:</strong> Bolehkah menyalakan genset saat banjir?<br><strong>A:</strong> Hanya bila aman, genset harus di tempat kering dan terjaga jarak dari air.</p>
      </article>

      <article class="info-card card-anim">
        <h3>Pelajari Lebih Lanjut</h3>
        <p>Halaman khusus:</p>
        <div class="quick-links">
          <a class="btn btn-ghost" href="mitigasi.php">Mitigasi</a>
          <a class="btn btn-ghost" href="jenis.php">Jenis Banjir</a>
          <a class="btn btn-ghost" href="penanggulangan.php">Penanggulangan</a>
          <a class="btn btn-primary" href="resources.php">Sumber & Kontak</a>
        </div>
      </article>
    </section>
  </main>

  <footer class="site-footer">
    <div class="container">
      <small>Kontak darurat: 112 | Sumber: BNPB, BMKG (contoh)</small>
    </div>
  </footer>

  <script src="js/app.js"></script>
</body>
</html>