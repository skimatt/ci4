<?= $this->extend('layout/templates') ?>

<?= $this->section('title') ?>Manajemen Produk<?= $this->endSection() ?>

<?= $this->section('content') ?>
<h4 class="py-4 mb-6">Manajemen Produk</h4>

<?php if(session()->getFlashdata('success')): ?>
<div class="alert alert-success alert-dismissible" role="alert">
  <?= session()->getFlashdata('success') ?>
  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
<?php endif; ?>

<div class="card">
  <div class="card-header d-flex justify-content-between align-items-center">
    <h5 class="card-title mb-0">Daftar Produk</h5>
    <a href="<?= base_url('produk/create') ?>" class="btn btn-primary">Tambah Produk</a>
  </div>
  <div class="table-responsive text-nowrap">
    <table class="table">
      <thead>
        <tr>
          <th>No</th>
          <th>Nama Produk</th>
          <th>Harga</th>
          <th>Stok</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody class="table-border-bottom-0">
        <?php if (!empty($produk)): ?>
        <?php $no = 1; foreach ($produk as $p): ?>
        <tr>
          <td><?= $no++ ?></td>
          <td><strong><?= esc($p['nama_produk']) ?></strong></td>
          <td>Rp <?= number_format($p['harga'], 2, ',', '.') ?></td>
          <td><?= esc($p['stok']) ?></td>
          <td>
            <a href="<?= base_url('produk/edit/'.encode_id($p['id'])) ?>"
              class="btn btn-sm btn-label-primary me-1">Edit</a>
            <a href="<?= base_url('produk/delete/'.encode_id($p['id'])) ?>" class="btn btn-sm btn-label-danger"
              onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?');">Hapus</a>
          </td>
        </tr>
        <?php endforeach; ?>
        <?php else: ?>
        <tr>
          <td colspan="5" class="text-center">Belum ada data produk.</td>
        </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
<?= $this->endSection() ?>