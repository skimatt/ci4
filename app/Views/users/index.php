<?= $this->extend('layout/templates') ?>

<?= $this->section('title') ?>Manajemen Pengguna<?= $this->endSection() ?>

<?= $this->section('content') ?>
<h4 class="py-4 mb-6">Manajemen Pengguna</h4>

<?php if(session()->getFlashdata('success')): ?>
<div class="alert alert-success alert-dismissible" role="alert">
  <?= session()->getFlashdata('success') ?>
  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
<?php endif; ?>

<div class="card">
  <div class="card-header flex justify-between items-center">
    <h5 class="card-title mb-0">Daftar Pengguna</h5>
    <a href="<?= base_url('users/create') ?>" class="btn btn-primary">Tambah Pengguna</a>
  </div>
  <div class="table-responsive text-nowrap">
    <table class="table">
      <thead>
        <tr>
          <th>No</th>
          <th>Username</th>
          <th>Email</th>
          <th>Role</th>
          <th>Status</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody class="table-border-bottom-0">
        <?php if (!empty($users)): ?>
        <?php $no = 1; foreach ($users as $user): ?>
        <tr>
          <td><?= $no++ ?></td>
          <td><strong><?= esc($user['username']) ?></strong></td>
          <td><?= esc($user['email']) ?></td>
          <td>
            <span
              class="badge bg-label-<?= $user['role'] == 'admin' ? 'danger' : ($user['role'] == 'staff' ? 'warning' : 'info') ?> me-1">
              <?= ucfirst($user['role']) ?>
            </span>
          </td>
          <td>
            <?php if ($user['is_active'] == 1): ?>
            <span class="badge bg-label-success">Aktif</span>
            <?php else: ?>
            <span class="badge bg-label-secondary">Nonaktif</span>
            <?php endif; ?>
          </td>
          <td>
            <a href="<?= base_url('users/edit/'.encode_id($user['id'])) ?>"
              class="btn btn-sm btn-label-primary">Edit</a>
            <a href="<?= base_url('users/delete/'.encode_id($user['id'])) ?>" class="btn btn-sm btn-label-danger"
              onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?');">Hapus</a>
          </td>
        </tr>
        <?php endforeach; ?>
        <?php else: ?>
        <tr>
          <td colspan="6" class="text-center">Belum ada data pengguna.</td>
        </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?= $this->endSection() ?>