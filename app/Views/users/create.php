<?= $this->extend('layout/templates') ?>

<?= $this->section('title') ?>Tambah Pengguna<?= $this->endSection() ?>

<?= $this->section('content') ?>
<h4 class="py-4 mb-6"><span class="text-muted fw-light">Pengguna /</span> Tambah</h4>

<div class="row">
  <div class="col-xl">
    <div class="card mb-6">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Form Tambah Pengguna</h5>
        <a href="<?= base_url('users') ?>" class="text-muted">Kembali</a>
      </div>
      <div class="card-body">

        <?php $validation = \Config\Services::validation(); ?>

        <form action="<?= base_url('users/store') ?>" method="POST">
          <?= csrf_field() ?>

          <div class="mb-6">
            <label class="form-label" for="username">Username</label>
            <input type="text" class="form-control <?= $validation->hasError('username') ? 'is-invalid' : '' ?>"
              id="username" name="username" placeholder="johndoe" value="<?= old('username') ?>" />
            <?php if($validation->hasError('username')): ?>
            <div class="invalid-feedback"><?= $validation->getError('username') ?></div>
            <?php endif; ?>
          </div>

          <div class="mb-6">
            <label class="form-label" for="email">Email</label>
            <input type="email" class="form-control <?= $validation->hasError('email') ? 'is-invalid' : '' ?>"
              id="email" name="email" placeholder="john.doe@example.com" value="<?= old('email') ?>" />
            <?php if($validation->hasError('email')): ?>
            <div class="invalid-feedback"><?= $validation->getError('email') ?></div>
            <?php endif; ?>
          </div>

          <div class="mb-6">
            <label class="form-label" for="password">Password</label>
            <input type="password" class="form-control <?= $validation->hasError('password') ? 'is-invalid' : '' ?>"
              id="password" name="password" placeholder="········" />
            <?php if($validation->hasError('password')): ?>
            <div class="invalid-feedback"><?= $validation->getError('password') ?></div>
            <?php endif; ?>
          </div>

          <div class="mb-6">
            <label class="form-label" for="role">Role / Akses</label>
            <select id="role" name="role" class="form-select <?= $validation->hasError('role') ? 'is-invalid' : '' ?>">
              <option value="">Pilih Role</option>
              <option value="admin" <?= old('role') == 'admin' ? 'selected' : '' ?>>Admin</option>
              <option value="staff" <?= old('role') == 'staff' ? 'selected' : '' ?>>Staff</option>
              <option value="customer" <?= old('role') == 'customer' ? 'selected' : '' ?>>Customer</option>
            </select>
            <?php if($validation->hasError('role')): ?>
            <div class="invalid-feedback"><?= $validation->getError('role') ?></div>
            <?php endif; ?>
          </div>

          <div class="mb-6">
            <label class="switch switch-primary">
              <input type="checkbox" class="switch-input" name="is_active" value="1" checked />
              <span class="switch-toggle-slider">
                <span class="switch-on"></span>
                <span class="switch-off"></span>
              </span>
              <span class="switch-label">Status Pengguna Aktif</span>
            </label>
          </div>

          <button type="submit" class="btn btn-primary">Simpan</button>
        </form>
      </div>
    </div>
  </div>
</div>
<?= $this->endSection() ?>