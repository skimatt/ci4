<?= $this->extend('layout/templates') ?>

<?= $this->section('title') ?>Manajemen Transaksi<?= $this->endSection() ?>

<?= $this->section('content') ?>
<h4 class="py-4 mb-6">Manajemen Transaksi</h4>

<?php if(session()->getFlashdata('success')): ?>
<div class="alert alert-success alert-dismissible" role="alert">
  <?= session()->getFlashdata('success') ?>
  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
<?php endif; ?>

<?php if(session()->getFlashdata('error')): ?>
<div class="alert alert-danger alert-dismissible" role="alert">
  <?= session()->getFlashdata('error') ?>
  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
<?php endif; ?>

<div class="card">
  <div class="card-header d-flex justify-content-between align-items-center">
    <h5 class="card-title mb-0">Daftar Transaksi</h5>
    <a href="<?= base_url('transaksi/create') ?>" class="btn btn-primary">Buat Transaksi</a>
  </div>
  <div class="table-responsive text-nowrap">
    <table class="table">
      <thead>
        <tr>
          <th>No</th>
          <th>Kode Transaksi</th>
          <th>User</th>
          <th>Total Harga</th>
          <th>Status</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody class="table-border-bottom-0">
        <?php if (!empty($transaksi)): ?>
        <?php $no = 1; foreach ($transaksi as $t): ?>
        <tr>
          <td><?= $no++ ?></td>
          <td><strong><?= esc($t['kode_transaksi']) ?></strong></td>
          <td><?= esc($t['username']) ?></td>
          <td>Rp <?= number_format($t['total_harga'], 2, ',', '.') ?></td>
          <td>
            <span
              class="badge bg-label-<?= $t['status'] == 'success' ? 'success' : ($t['status'] == 'pending' ? 'warning' : 'danger') ?>">
              <?= ucfirst($t['status']) ?>
            </span>
          </td>
          <td>
            <a href="<?= base_url('transaksi/detail/'.encode_id($t['id'])) ?>"
              class="btn btn-sm btn-label-info me-1">Detail</a>
            <a href="<?= base_url('transaksi/delete/'.encode_id($t['id'])) ?>" class="btn btn-sm btn-label-danger"
              onclick="return confirm('Apakah Anda yakin ingin menghapus transaksi ini?');">Hapus</a>
          </td>
        </tr>
        <?php endforeach; ?>
        <?php else: ?>
        <tr>
          <td colspan="6" class="text-center">Belum ada data transaksi.</td>
        </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
<?= $this->endSection() ?>