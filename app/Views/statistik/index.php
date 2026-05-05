<?= $this->extend('layout/templates') ?>

<?= $this->section('title') ?>Statistik<?= $this->endSection() ?>

<?= $this->section('content') ?>
<h4 class="py-4 mb-6">Manajemen Statistik & Metrik</h4>

<div class="row g-6 mb-6">
  <div class="col-sm-6 col-xl-3">
    <div class="card">
      <div class="card-body">
        <div class="d-flex align-items-start justify-content-between">
          <div class="content-left">
            <span class="text-secondary">Total Pengguna</span>
            <div class="d-flex align-items-center my-1">
              <h4 class="mb-0 me-2"><?= number_format($total_pengguna, 0, ',', '.') ?></h4>
            </div>
            <small class="text-success">+ 4.2% dari bulan lalu</small>
          </div>
          <span class="badge bg-label-primary rounded p-2">
            <i class="ti ti-users ti-28px"></i>
          </span>
        </div>
      </div>
    </div>
  </div>
  <div class="col-sm-6 col-xl-3">
    <div class="card">
      <div class="card-body">
        <div class="d-flex align-items-start justify-content-between">
          <div class="content-left">
            <span class="text-secondary">Total Produk</span>
            <div class="d-flex align-items-center my-1">
              <h4 class="mb-0 me-2"><?= number_format($total_produk, 0, ',', '.') ?></h4>
            </div>
            <small class="text-success">+ 12.5% dari bulan lalu</small>
          </div>
          <span class="badge bg-label-success rounded p-2">
            <i class="ti ti-shopping-bag ti-28px"></i>
          </span>
        </div>
      </div>
    </div>
  </div>
  <div class="col-sm-6 col-xl-3">
    <div class="card">
      <div class="card-body">
        <div class="d-flex align-items-start justify-content-between">
          <div class="content-left">
            <span class="text-secondary">Total Transaksi</span>
            <div class="d-flex align-items-center my-1">
              <h4 class="mb-0 me-2"><?= number_format($total_transaksi, 0, ',', '.') ?></h4>
            </div>
            <small class="text-warning">+ 5.8% dari bulan lalu</small>
          </div>
          <span class="badge bg-label-warning rounded p-2">
            <i class="ti ti-file-dollar ti-28px"></i>
          </span>
        </div>
      </div>
    </div>
  </div>
  <div class="col-sm-6 col-xl-3">
    <div class="card">
      <div class="card-body">
        <div class="d-flex align-items-start justify-content-between">
          <div class="content-left">
            <span class="text-secondary">Pendapatan Kotor</span>
            <div class="d-flex align-items-center my-1">
              <h4 class="mb-0 me-2">Rp <?= number_format($total_pendapatan, 0, ',', '.') ?></h4>
            </div>
            <small class="text-info">+ 8.8% dari bulan lalu</small>
          </div>
          <span class="badge bg-label-danger rounded p-2">
            <i class="ti ti-currency-dollar ti-28px"></i>
          </span>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="card">
  <div class="card-header d-flex justify-content-between align-items-center">
    <h5 class="card-title mb-0">Riwayat Metrik Harian</h5>
    <a href="<?= base_url('statistik/pdf') ?>" target="_blank" class="btn btn-danger">
      <i class="ti ti-file-type-pdf me-1"></i> Cetak Laporan PDF
    </a>
  </div>
  <div class="table-responsive text-nowrap">
    <table class="table">
      <thead>
        <tr>
          <th>No</th>
          <th>Tanggal</th>
          <th>Total Pengguna</th>
          <th>Total Produk</th>
          <th>Total Transaksi</th>
          <th>Pendapatan</th>
        </tr>
      </thead>
      <tbody class="table-border-bottom-0">
        <?php if (!empty($statistik)): ?>
        <?php $no = 1; foreach ($statistik as $s): ?>
        <tr>
          <td><?= $no++ ?></td>
          <td><?= esc($s['tanggal']) ?></td>
          <td><?= number_format($s['total_pengguna'], 0, ',', '.') ?></td>
          <td><?= number_format($s['total_produk'], 0, ',', '.') ?></td>
          <td><?= number_format($s['total_transaksi'], 0, ',', '.') ?></td>
          <td class="fw-medium text-success">Rp <?= number_format($s['total_pendapatan'], 0, ',', '.') ?></td>
        </tr>
        <?php endforeach; ?>
        <?php else: ?>
        <tr>
          <td colspan="6" class="text-center">Belum ada data metrik harian.</td>
        </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
<?= $this->endSection() ?>