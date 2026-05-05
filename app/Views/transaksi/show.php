<?= $this->extend('layout/templates') ?>

<?= $this->section('title') ?>Detail Transaksi<?= $this->endSection() ?>

<?= $this->section('content') ?>
<h4 class="py-4 mb-6"><span class="text-muted fw-light">Transaksi /</span> Detail</h4>

<div class="row">
  <div class="col-xl-4 col-lg-4">
    <div class="card mb-6">
      <div class="card-header">
        <h5 class="card-title mb-0">Informasi Pemesan</h5>
      </div>
      <div class="card-body">
        <ul class="list-unstyled mb-0">
          <li class="d-flex justify-content-between mb-3">
            <span class="text-muted">Username:</span>
            <strong><?= esc($transaksi['username']) ?></strong>
          </li>
          <li class="d-flex justify-content-between mb-3">
            <span class="text-muted">Email:</span>
            <span class="text-truncate" style="max-width: 150px;"><?= esc($transaksi['email']) ?></span>
          </li>
          <li class="d-flex justify-content-between">
            <span class="text-muted">Status:</span>
            <span class="badge bg-label-success"><?= ucfirst($transaksi['status']) ?></span>
          </li>
        </ul>
      </div>
    </div>
  </div>

  <div class="col-xl-8 col-lg-8">
    <div class="card mb-6">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="card-title mb-0">Invoice #<?= esc($transaksi['kode_transaksi']) ?></h5>
        <a href="<?= base_url('transaksi') ?>" class="text-muted">Kembali</a>
      </div>
      <div class="card-body">
        <div class="table-responsive">
          <table class="table border-top">
            <thead>
              <tr>
                <th>Produk</th>
                <th>Jumlah</th>
                <th>Harga Satuan</th>
                <th>Subtotal</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach($detail as $item): ?>
              <tr>
                <td><?= esc($item['nama_produk']) ?></td>
                <td><?= esc($item['jumlah']) ?></td>
                <td>Rp <?= number_format($item['harga_satuan'], 2, ',', '.') ?></td>
                <td>Rp <?= number_format($item['subtotal'], 2, ',', '.') ?></td>
              </tr>
              <?php endforeach; ?>
            </tbody>
            <tfoot>
              <tr>
                <td colspan="3" class="text-end fw-medium pt-4">Total Pembayaran:</td>
                <td class="fw-bold text-primary pt-4">Rp <?= number_format($transaksi['total_harga'], 2, ',', '.') ?>
                </td>
              </tr>
            </tfoot>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
<?= $this->endSection() ?>