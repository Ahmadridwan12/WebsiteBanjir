<?php
// Informasi singkat: Mitigasi, Jenis, Penanggulangan + animasi banjir & checklist
?>
<section id="mitigasi" class="card">
  <h3>Mitigasi Banjir</h3>
  <p>Mitigasi mengurangi risiko sebelum bencana: konservasi hutan, pengelolaan DAS, normalisasi sungai yang terencana, drainase yang baik, dan sistem peringatan dini.</p>
  <ul>
    <li>Reboisasi dan pengamanan daerah hulu.</li>
    <li>Pembuatan sumur resapan & peningkatan drainase kota.</li>
    <li>Pemetaan kawasan rawan dan sosialisasi evakuasi.</li>
  </ul>
</section>

<section id="jenis-banjir" class="card">
  <h3>Jenis-jenis Banjir</h3>
  <ul>
    <li><strong>Banjir Bandang</strong> — aliran cepat, berbahaya, sering di dataran tinggi.</li>
    <li><strong>Banjir Genangan</strong> — genangan di kota karena drainase buruk.</li>
    <li><strong>Banjir Rob</strong> — kenaikan muka air laut di pesisir.</li>
    <li><strong>Banjir Sungai</strong> — luapan sungai karena debit tinggi.</li>
  </ul>
</section>

<section id="penanggulangan" class="card">
  <h3>Cara Penanggulangan Saat Banjir</h3>
  <ol>
    <li>Evakuasi ke tempat lebih tinggi dan ikuti petugas.</li>
    <li>Matikan listrik/gas jika aman.</li>
    <li>Jangan melintasi arus deras; hindari mengemudi lewat genangan.</li>
    <li>Siapkan tas darurat berisi dokumen, obat, makanan, powerbank.</li>
  </ol>
  <div style="margin-top:8px">
    <a href="#report-form" class="btn btn-primary">Lapor Kondisi Sekarang</a>
  </div>
</section>

<section id="resources" class="card">
  <h3>Sumber & Kontak</h3>
  <ul>
    <li>BNPB: <a href="https://bnpb.go.id" target="_blank" rel="noopener">bnpb.go.id</a></li>
    <li>BMKG: <a href="https://bmkg.go.id" target="_blank" rel="noopener">bmkg.go.id</a></li>
    <li>Nomor darurat: 112</li>
  </ul>
</section>

<!-- New: Flood animation + actionable info -->
<section id="flood-demo" class="card">
  <div style="display:flex;align-items:center;justify-content:space-between;gap:12px">
    <h3>Demo Animasi Banjir & Tips Cepat</h3>
    <div style="display:flex;gap:8px">
      <button id="btn-flood-anim" class="btn btn-secondary">Mulai Animasi</button>
      <button id="btn-flood-reset" class="btn btn-ghost">Reset</button>
    </div>
  </div>

  <div class="water-wrapper" aria-hidden="false" style="margin-top:12px">
    <!-- moving waves (SVG) -->
    <svg class="wave wave1" viewBox="0 0 120 28" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
      <path d="M0 20 Q 20 8 40 18 T 80 18 T 120 18 V28 H0 Z" fill="rgba(3,119,189,0.18)"></path>
    </svg>
    <svg class="wave wave2" viewBox="0 0 120 28" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
      <path d="M0 18 Q 18 6 36 16 T 72 16 T 120 16 V28 H0 Z" fill="rgba(3,119,189,0.26)"></path>
    </svg>

    <!-- water layer that rises -->
    <div class="water" aria-hidden="true"></div>

    <!-- overlay content so text sits above waves -->
    <div class="water-overlay">
      <strong>Simulasi: Kenaikan permukaan air</strong>
      <p class="small muted" style="margin-top:6px">Gunakan tombol "Mulai Animasi" untuk melihat efek kenaikan air (demo visual).</p>
    </div>
  </div>

  <div style="display:flex;gap:12px;margin-top:12px;flex-wrap:wrap">
    <div class="card" style="flex:1;min-width:220px">
      <h4>Checklist Sebelum Banjir</h4>
      <ul>
        <li>Siapkan dokumen dan simpan di tempat tahan air.</li>
        <li>Siapkan alat komunikasi dan powerbank.</li>
        <li>Catat jalur evakuasi & titik kumpul terdekat.</li>
      </ul>
    </div>

    <div class="card" style="flex:1;min-width:220px">
      <h4>Aksi Komunitas</h4>
      <ul>
        <li>Koordinasi RT/RW untuk status warga rentan.</li>
        <li>Gotong royong bersihkan selokan & pintu air kecil.</li>
        <li>Buat posko info lokal untuk saling berbagi laporan.</li>
      </ul>
    </div>
  </div>
</section>