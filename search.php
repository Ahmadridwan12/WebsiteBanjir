<?php

require_once __DIR__ . '/../src/includes/functions.php';
session_start();

// load incidents demo (could be moved to shared include)
$incidents = $_SESSION['user_reports'] ?? [];
$incidents = array_merge(array_reverse($incidents), [
    ['id'=>1,'lokasi'=>'Jakarta - Jl. Sudirman','deskripsi'=>'Genangan setinggi 30 cm','severity'=>'low','hotspot'=>'Jawa','time'=>'2025-11-01 08:30'],
    ['id'=>2,'lokasi'=>'Bekasi - Perumahan A','deskripsi'=>'Air masuk rumah, butuh evakuasi ringan','severity'=>'medium','hotspot'=>'Jawa','time'=>'2025-11-03 14:10'],
    ['id'=>3,'lokasi'=>'Palembang - Bantaran Sungai','deskripsi'=>'Banjir bandang, arus deras','severity'=>'high','hotspot'=>'Sumatra','time'=>'2025-11-02 20:45'],
]);

$q = trim($_GET['q'] ?? '');
$filtered = array_filter($incidents, function($item) use ($q) {
    if ($q === '') return true;
    return stripos(($item['lokasi'] ?? '') . ' ' . ($item['deskripsi'] ?? ''), $q) !== false;
});
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Cari Laporan - Bencana Banjir</title>
  <link rel="stylesheet" href="css/styles.css">
</head>
<body>
  <?php include __DIR__ . '/partials/navbar.php'; ?>

  <div style="margin:12px 18px;">
    <a href="index.php" class="btn btn-ghost">← Kembali ke Beranda</a>
  </div>

  <main class="container">
    <section class="card">
      <h2>Telusuri Laporan</h2>
      <form method="get" action="search.php" style="display:flex;gap:8px;margin-top:8px">
        <input name="q" class="input" placeholder="Cari lokasi atau deskripsi..." value="<?php echo htmlspecialchars($q); ?>" style="flex:1">
        <button class="btn btn-primary">Cari</button>
      </form>

      <div style="margin-top:12px">
        <h4>Hasil (<?php echo count($filtered); ?>)</h4>
        <?php if (count($filtered) === 0): ?>
          <div class="muted">Tidak ada laporan ditemukan.</div>
        <?php else: ?>
          <?php foreach ($filtered as $it): ?>
            <div class="item card-anim" style="margin-top:8px;padding:12px;border-radius:10px;border:1px solid #eef6ff">
              <strong><?php echo htmlspecialchars($it['lokasi'] ?? '-'); ?></strong>
              <div class="meta"><?php echo htmlspecialchars($it['time'] ?? '-'); ?> — <span class="sev-<?php echo htmlspecialchars($it['severity'] ?? 'low'); ?>"><?php echo htmlspecialchars($it['severity'] ?? 'low'); ?></span></div>
              <p><?php echo htmlspecialchars($it['deskripsi'] ?? ''); ?></p>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </section>
  </main>

  <footer class="site-footer"><div class="container"><small>Kontak darurat: 112</small></div></footer>
  <script src="js/app.js"></script>
</body>
</html>