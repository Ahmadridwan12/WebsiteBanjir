<?php
require_once __DIR__ . '/../src/includes/functions.php';
session_start();
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Mitigasi Banjir - Bencana Banjir</title>
  <link rel="stylesheet" href="css/styles.css">
</head>
<body>
  <?php include __DIR__ . '/partials/navbar.php'; ?>

  <!-- tombol kembali -->
  <div style="margin:12px 18px;">
    <a href="index.php" class="btn btn-ghost" aria-label="Kembali ke beranda">← Kembali ke Beranda</a>
  </div>

  <main class="container">
    <section class="card card-anim">
      <h2>Mitigasi Banjir — Pendekatan & Contoh</h2>
      <p>Mitigasi dibagi menjadi 2 kategori utama: struktural (infrastruktur) dan non-struktural (peraturan, edukasi).</p>

      <div class="grid-2" style="gap:12px;margin-top:12px">
        <div class="card small">
          <h4>Struktural</h4>
          <ul>
            <li>Tanggul dan embung terencana</li>
            <li>Peningkatan kapasitas drainase</li>
            <li>Sumur resapan & permeable pavement</li>
          </ul>
        </div>

        <div class="card small">
          <h4>Non-struktural</h4>
          <ul>
            <li>Perencanaan tata ruang yang ramah air</li>
            <li>Early Warning System (EWS) dan pemodelan risiko</li>
            <li>Peningkatan kesadaran komunitas & latihan evakuasi</li>
          </ul>
        </div>
      </div>

      <h3 style="margin-top:12px">Contoh Aksi Komunitas</h3>
      <ul>
        <li>Gotong royong pembersihan saluran air secara berkala.</li>
        <li>Pemetaan warga rawan (lansia, difabel) untuk rencana evakuasi.</li>
        <li>Pembuatan pos informasi dan jalur evakuasi lokal.</li>
      </ul>
    </section>

    <!-- Animasi demo banjir -->
    <section class="card card-anim">
      <div style="display:flex;align-items:center;justify-content:space-between">
        <h3>Simulasi Kenaikan Air (Visual)</h3>
        <div style="display:flex;gap:8px">
          <button id="btn-flood-anim" class="btn btn-secondary">Mulai Animasi</button>
          <button id="btn-flood-reset" class="btn btn-ghost">Reset</button>
        </div>
      </div>

      <div class="water-wrapper" style="margin-top:12px">
        <svg class="wave wave1" viewBox="0 0 120 28" preserveAspectRatio="none">
          <path d="M0 20 Q20 8 40 18 T80 18 T120 18 V28 H0 Z" fill="rgba(3,119,189,0.18)"></path>
        </svg>
        <svg class="wave wave2" viewBox="0 0 120 28" preserveAspectRatio="none">
          <path d="M0 18 Q18 6 36 16 T72 16 T120 16 V28 H0 Z" fill="rgba(3,119,189,0.26)"></path>
        </svg>
        <div class="water"></div>
        <div class="water-overlay">
          <strong>Visual: Simulasi naiknya permukaan air</strong>
          <p class="small muted">Animasi hanya ilustrasi. Untuk kajian teknis gunakan data hidrologi dan model.</p>
        </div>
      </div>
    </section>

    <section class="card card-anim">
      <h3>Checklist Mitigasi Rumah Tangga</h3>
      <ul class="checklist">
        <li>Pasang rak tinggi untuk barang bernilai.</li>
        <li>Siapkan tas darurat: dokumen, obat, senter, powerbank.</li>
        <li>Identifikasi jalur evakuasi terdekat.</li>
        <li>Latihan evakuasi keluarga minimal 1x/tahun.</li>
      </ul>

      <h3 style="margin-top:12px">FAQ singkat</h3>
      <details class="faq">
        <summary>Apa perbedaan tanggul dan embung?</summary>
        <p>Tanggul menahan air di tepi sungai, embung menampung sementara air untuk mengurangi debit puncak.</p>
      </details>

      <details class="faq">
        <summary>Apakah normalisasi selalu solusi terbaik?</summary>
        <p>Tidak selalu. Normalisasi perlu studi lingkungan sebab bisa mengubah ekosistem dan mempercepat limpasan.</p>
      </details>
    </section>

    <section class="card card-anim">
      <h3>Belajar dari Kasus</h3>
      <div class="case-list">
        <article class="case card small">
          <h4>Kasus Kota A</h4>
          <p>Penerapan sumur resapan + ruang terbuka hijau mengurangi genangan di 4 kelurahan.</p>
        </article>
        <article class="case card small">
          <h4>Kasus Desa B</h4>
          <p>Sosialisasi evakuasi dan jalur aman menurunkan waktu respons dan korban.</p>
        </article>
      </div>
    </section>
  </main>

  <footer class="site-footer">
    <div class="container">
      <small>Kontak darurat: 112 | Sumber: BNPB, BMKG</small>
    </div>
  </footer>

  <script src="js/app.js"></script>
  <script>
    // flood animation control exists in app.js; keep safe guard if not present
    (function(){
      const btnFlood = document.getElementById('btn-flood-anim');
      const btnReset = document.getElementById('btn-flood-reset');
      const waterEl = document.querySelector('.water');
      const wrapper = document.querySelector('.water-wrapper');
      if (btnFlood && waterEl) {
        btnFlood.addEventListener('click', function(){ waterEl.classList.toggle('flood-rise'); btnFlood.textContent = waterEl.classList.contains('flood-rise') ? 'Hentikan Animasi' : 'Mulai Animasi'; });
      }
      if (btnReset && waterEl) {
        btnReset.addEventListener('click', function(){ waterEl.classList.remove('flood-rise'); if (btnFlood) btnFlood.textContent = 'Mulai Animasi'; });
      }
    })();
  </script>
</body>
</html>