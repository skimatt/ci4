<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <title>Laporan Statistik Metrik Sistem</title>
  <style>
  @page {
    size: A4 portrait;
    margin: 15mm 15mm 20mm 15mm;
    background-color: #ffffff;
  }

  body {
    font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
    color: #1e293b;
    line-height: 1.3;
    margin: 0;
    padding: 0;
    font-size: 8.5pt;
  }

  .header-table {
    width: 100%;
    border-bottom: 2.5px solid #1e3a8a;
    padding-bottom: 10px;
    margin-bottom: 15px;
  }

  .header-table td {
    vertical-align: middle;
  }

  .logo-area {
    width: 14%;
    text-align: center;
  }

  .logo-placeholder {
    width: 48px;
    height: 48px;
    background-color: #eff6ff;
    color: #1e3a8a;
    border-radius: 50%;
    display: inline-block;
    line-height: 48px;
    font-weight: bold;
    font-size: 13pt;
    border: 1px solid #bfdbfe;
    text-align: center;
  }

  .company-info {
    width: 86%;
    padding-left: 12px;
  }

  .company-name {
    font-size: 12pt;
    font-weight: bold;
    color: #1e3a8a;
    margin-bottom: 2px;
    text-transform: uppercase;
  }

  .company-address {
    font-size: 7.5pt;
    color: #475569;
    line-height: 1.3;
  }

  .report-title {
    text-align: center;
    margin: 12px 0 10px 0;
  }

  .report-title h2 {
    font-size: 11pt;
    color: #1e3a8a;
    margin: 0 0 2px 0;
    text-transform: uppercase;
    letter-spacing: 0.4px;
  }

  .report-title p {
    font-size: 7.5pt;
    color: #64748b;
    margin: 0;
  }

  .summary-table {
    width: 100%;
    margin-bottom: 15px;
    border-collapse: separate;
    border-spacing: 5px 0;
    margin-left: -5px;
    margin-right: -5px;
  }

  .summary-card {
    background-color: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 4px;
    padding: 8px 10px;
    width: 25%;
    box-sizing: border-box;
    vertical-align: top;
  }

  .summary-card p {
    margin: 0 0 2px 0;
    color: #64748b;
    font-size: 7pt;
    text-transform: uppercase;
    letter-spacing: 0.3px;
  }

  .summary-card h3 {
    margin: 0;
    color: #0f172a;
    font-size: 10.5pt;
    font-weight: bold;
  }

  .summary-card small {
    display: block;
    margin-top: 2px;
    color: #059669;
    font-size: 6.5pt;
  }

  .data-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 8px;
    font-size: 7.5pt;
  }

  .data-table th {
    background-color: #1e3a8a;
    color: #ffffff;
    font-weight: 600;
    text-align: left;
    padding: 5px 6px;
    border: 1px solid #1e3a8a;
    text-transform: uppercase;
    font-size: 7pt;
    letter-spacing: 0.2px;
  }

  .data-table td {
    padding: 4.5px 6px;
    border: 1px solid #cbd5e1;
    color: #334155;
  }

  .data-table tr:nth-child(even) {
    background-color: #f8fafc;
  }

  .text-right {
    text-align: right;
  }

  .text-center {
    text-align: center;
  }

  .footer-note {
    margin-top: 20px;
    font-size: 7pt;
    color: #64748b;
    text-align: center;
    border-top: 1px solid #e2e8f0;
    padding-top: 6px;
  }
  </style>
</head>

<body>

  <table class="header-table">
    <tr>
      <td class="logo-area">
        <div class="logo-placeholder">A</div>
      </td>
      <td class="company-info">
        <div class="company-name">Universitas Almuslim - International Office</div>
        <div class="company-address">
          Jl. Almuslim, Matang Glumpang Dua, Bireuen, Aceh, Indonesia 24351<br>
          Email: info@umuslim.ac.id | Telp: (0644) 432112 | Web: kui.umuslim.ac.id
        </div>
      </td>
    </tr>
  </table>

  <div class="report-title">
    <h2>Laporan Statistik Metrik Sistem</h2>
    <p>Dicetak secara otomatis pada tanggal <?= date('d F Y, H:i') ?> | Bagian Sistem Informasi Akademik</p>
  </div>

  <table class="summary-table">
    <tr>
      <td class="summary-card">
        <p>Total Pengguna</p>
        <h3><?= number_format($total_pengguna, 0, ',', '.') ?></h3>
        <small style="color: #059669;">+ 4.2% dari bulan lalu</small>
      </td>
      <td class="summary-card">
        <p>Total Produk</p>
        <h3><?= number_format($total_produk, 0, ',', '.') ?></h3>
        <small style="color: #059669;">+ 12.5% dari bulan lalu</small>
      </td>
      <td class="summary-card">
        <p>Total Transaksi</p>
        <h3><?= number_format($total_transaksi, 0, ',', '.') ?></h3>
        <small style="color: #d97706;">+ 5.8% dari bulan lalu</small>
      </td>
      <td class="summary-card">
        <p>Pendapatan Kotor</p>
        <h3>Rp <?= number_format($total_pendapatan, 0, ',', '.') ?></h3>
        <small style="color: #059669;">+ 8.8% dari bulan lalu</small>
      </td>
    </tr>
  </table>

  <table class="data-table">
    <thead>
      <tr>
        <th style="width: 5%;" class="text-center">No</th>
        <th style="width: 18%;">Tanggal</th>
        <th style="width: 18%;">Total Pengguna</th>
        <th style="width: 18%;">Total Produk</th>
        <th style="width: 18%;">Total Transaksi</th>
        <th style="width: 23%;">Pendapatan</th>
      </tr>
    </thead>
    <tbody>
      <?php if (!empty($statistik)): ?>
      <?php $no = 1; foreach ($statistik as $s): ?>
      <tr>
        <td class="text-center"><?= $no++ ?></td>
        <td><?= esc($s['tanggal']) ?></td>
        <td><?= number_format($s['total_pengguna'], 0, ',', '.') ?></td>
        <td><?= number_format($s['total_produk'], 0, ',', '.') ?></td>
        <td><?= number_format($s['total_transaksi'], 0, ',', '.') ?></td>
        <td><strong>Rp <?= number_format($s['total_pendapatan'], 0, ',', '.') ?></strong></td>
      </tr>
      <?php endforeach; ?>
      <?php else: ?>
      <tr>
        <td colspan="6" class="text-center">Belum ada data metrik harian.</td>
      </tr>
      <?php endif; ?>
    </tbody>
  </table>

  <div class="footer-note">
    &copy; <?= date('Y') ?> Universitas Almuslim. Dokumen resmi ini dihasilkan dari sistem informasi manajemen dan valid
    secara digital.
  </div>

</body>

</html>