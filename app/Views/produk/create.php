<?= $this->extend('layout/templates') ?>

<?= $this->section('title') ?>Tambah Produk<?= $this->endSection() ?>

<?= $this->section('content') ?>
<h4 class="py-4 mb-6"><span class="text-muted fw-light">Produk /</span> Tambah</h4>

<div class="row">
  <div class="col-xl">
    <div class="card mb-6">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Form Tambah Produk</h5>
        <a href="<?= base_url('produk') ?>" class="text-muted">Kembali</a>
      </div>
      <div class="card-body">
        <?php $validation = \Config\Services::validation(); ?>

        <form action="<?= base_url('produk/store') ?>" method="POST">
          <?= csrf_field() ?>

          <div class="mb-6">
            <label class="form-label" for="nama_produk">Nama Produk</label>
            <input type="text" class="form-control <?= $validation->hasError('nama_produk') ? 'is-invalid' : '' ?>"
              id="nama_produk" name="nama_produk" placeholder="Masukkan nama produk"
              value="<?= old('nama_produk') ?>" />
            <?php if($validation->hasError('nama_produk')): ?>
            <div class="invalid-feedback"><?= $validation->getError('nama_produk') ?></div>
            <?php endif; ?>
          </div>

          <div class="mb-6">
            <label class="form-label" for="harga">Harga</label>
            <input type="number" class="form-control <?= $validation->hasError('harga') ? 'is-invalid' : '' ?>"
              id="harga" name="harga" placeholder="Masukkan harga" value="<?= old('harga') ?>" />
            <?php if($validation->hasError('harga')): ?>
            <div class="invalid-feedback"><?= $validation->getError('harga') ?></div>
            <?php endif; ?>
          </div>

          <div class="mb-6">
            <label class="form-label" for="stok">Stok</label>
            <input type="number" class="form-control <?= $validation->hasError('stok') ? 'is-invalid' : '' ?>" id="stok"
              name="stok" placeholder="Masukkan jumlah stok" value="<?= old('stok') ?>" />
            <?php if($validation->hasError('stok')): ?>
            <div class="invalid-feedback"><?= $validation->getError('stok') ?></div>
            <?php endif; ?>
          </div>

          <div class="mb-6">
            <label class="form-label" for="deskripsi">Deskripsi</label>
            <textarea class="form-control" id="deskripsi" name="deskripsi" rows="3"
              placeholder="Masukkan deskripsi produk"><?= old('deskripsi') ?></textarea>
          </div>

          <button type="submit" class="btn btn-primary">Simpan</button>
        </form>
      </div>
    </div>
  </div>
</div>
<?= $this->endSection() ?>