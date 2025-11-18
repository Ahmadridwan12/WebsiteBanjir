<?php
// simple navbar partial with dropdown "Info"
?>
<header class="site-header">
  <div class="container header-inner">
    <div class="brand" style="gap:12px">
      <div class="logo">BB</div>
      <div>
        <h1>Bencana Banjir</h1>
        <div class="subtitle">Pantau, Laporkan, Pelajari</div>
      </div>
    </div>

    <nav class="main-nav" aria-label="Main navigation">
      <button id="nav-toggle" class="btn btn-ghost" aria-expanded="false" aria-controls="nav-links">Menu</button>

      <ul id="nav-links" class="nav-links">
        <li class="nav-item has-dropdown">
          <button class="dropdown-toggle btn btn-ghost" aria-expanded="false">Info ▾</button>
          <ul class="dropdown-menu">
            <li><a href="mitigasi.php">Mitigasi</a></li>
            <li><a href="jenis.php">Jenis Banjir</a></li>
            <li><a href="penanggulangan.php">Cara Penanggulangan</a></li>
            <li><a href="resources.php">Sumber & Kontak</a></li>
            <li><a href="disasters.php">Artikel Dunia</a></li>
          </ul>
        </li>

        <li><a href="live.php" class="btn btn-ghost">Live</a></li>
        <li><a href="search.php" class="btn btn-ghost">Cari Laporan</a></li>

        <li><a href="#report-form" class="btn btn-primary">Lapor Cepat</a></li>
      </ul>
    </nav>

    <div style="display:flex;gap:8px;align-items:center">
      <button id="btn-dark-mode" class="btn btn-ghost">Dark</button>
    </div>
  </div>
</header>