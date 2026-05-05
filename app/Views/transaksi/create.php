<?= $this->extend('layout/templates') ?>

<?= $this->section('title') ?>Buat Transaksi<?= $this->endSection() ?>

<?= $this->section('content') ?>
<h4 class="py-4 mb-6"><span class="text-muted fw-light">Transaksi /</span> Buat</h4>

<div class="row">
  <div class="col-xl">
    <div class="card mb-6">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Form Pembuatan Transaksi</h5>
        <a href="<?= base_url('transaksi') ?>" class="text-muted">Kembali</a>
      </div>
      <div class="card-body">

        <?php if(session()->getFlashdata('error')): ?>
        <div class="alert alert-danger mb-4"><?= session()->getFlashdata('error') ?></div>
        <?php endif; ?>

        <?php $validation = \Config\Services::validation(); ?>

        <form action="<?= base_url('transaksi/store') ?>" method="POST">
          <?= csrf_field() ?>

          <div class="mb-6">
            <label class="form-label" for="user_id">Pilih Pengguna</label>
            <select class="form-select <?= $validation->hasError('user_id') ? 'is-invalid' : '' ?>" id="user_id"
              name="user_id">
              <option value="">Pilih Pengguna</option>
              <?php foreach($users as $u): ?>
              <option value="<?= $u['id'] ?>" <?= old('user_id') == $u['id'] ? 'selected' : '' ?>>
                <?= esc($u['username']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="mb-6">
            <label class="form-label" for="produk_id">Pilih Produk</label>
            <select class="form-select <?= $validation->hasError('produk_id') ? 'is-invalid' : '' ?>" id="produk_id"
              name="produk_id">
              <option value="">Pilih Produk</option>
              <?php foreach($produk as $p): ?>
              <option value="<?= $p['id'] ?>" <?= old('produk_id') == $p['id'] ? 'selected' : '' ?>>
                <?= esc($p['nama_produk']) ?> (Stok: <?= $p['stok'] ?>) - Rp
                <?= number_format($p['harga'], 0, ',', '.') ?>
              </option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="mb-6">
            <label class="form-label" for="jumlah">Jumlah Kuantitas</label>
            <input type="number" class="form-control <?= $validation->hasError('jumlah') ? 'is-invalid' : '' ?>"
              id="jumlah" name="jumlah" value="<?= old('jumlah', 1) ?>" min="1" placeholder="1" />
            <?php if($validation->hasError('jumlah')): ?>
            <div class="invalid-feedback"><?= $validation->getError('jumlah') ?></div>
            <?php endif; ?>
          </div>

          <button type="submit" class="btn btn-primary">Simpan Transaksi</button>
        </form>
      </div>
    </div>
  </div>
</div>
<?= $this->endSection() ?>