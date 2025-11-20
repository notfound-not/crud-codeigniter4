<?= $this->extend('layouts/main'); ?>

<?= $this->section('content'); ?>
<div class="my-3 p-3 bg-body rounded shadow-sm">
    <div class="d-flex justify-content-between border-bottom py-2">
        <h3 class="pb-2 mb-0">Edit Data pegawai</h3>
        <a href="/pegawai" class="btn btn-dark">Kembali</a>
    </div>
    <div class="pt-3">
        <form action="/pegawai/update/<?= $pegawai->id; ?>" method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <div class="class-mb3">
                <label for="" class="form-label">Nama pegawai :</label>
                <input type="text" class="form-control <?= isset(session('errors')['nama_pegawai']) ? 'is-invalid' : ''; ?>" name="nama_pegawai" value="<?= $pegawai->nama_pegawai; ?>">
                <div class="invalid-feedback">
                    <?= session('errors.nama_pegawai') ?? ''; ?>
                </div>
            </div>
            <div class="class-mb3">
                <label for="" class="form-label">Alamat pegawai :</label>
                <input type="text" class="form-control <?= isset(session('errors')['alamat']) ? 'is-invalid' : ''; ?>" name="alamat" value="<?= $pegawai->alamat; ?>">
                <div class="invalid-feedback">
                    <?= session('errors.alamat') ?? ''; ?>
                </div>
            </div>
            <div class="class-mb3">
                <label for="" class="form-label">No. Telepon :</label>
                <input type="text" class="form-control <?= isset(session('errors')['telepon']) ? 'is-invalid' : ''; ?>" name="telepon" value="<?= $pegawai->telepon; ?>">
                <div class="invalid-feedback">
                    <?= session('errors.nama_jabatan') ?? ''; ?>
                </div>
            </div>
            <div class="mb-3">
                <label for="form-label">Jabatan</label>
                <select name="jabatan_id" id="" class="form-control <?= isset(session('errors')['jabatan_id']) ? 'is-invalid' : ''; ?>">
                    <?php foreach ($jabatan as $j) {  ?>
                        <option value="<?= $j->id; ?>" <?= ($j->id == old('jabatan_id')) ? 'selected' : ''; ?>><?= $j->nama_jabatan; ?></option>
                    <?php } ?>
                </select>
                <div class="invalid-feedback">
                    <?= session('errors.jabatan_id') ?? ''; ?>
                </div>
            </div>
            <div class="mb-3">
                <label for="" class="form-label">Foto Pegawai</label>
                <?php if ($pegawai->foto_pegawai): ?>
                    <div class="mb-2">
                        <img src="<?= site_url(); ?>/uploads/<?= $pegawai->foto_pegawai; ?>" class="img-thumbnail" width="90" alt="">
                    </div>
                <?php endif ?>
                <input type="file" name="file_foto" id="" class="form-control <?= isset(session('errors')['file_foto']) ? 'is-invalid' : ''; ?>">
                <div class="invalid-feedback">
                    <?= session('errors.file_foto') ?? ''; ?>
                </div>
            </div>
            <input type="hidden" name="foto_lama" value="<?= $pegawai->foto_pegawai; ?>">
            <button type="submit" class="btn btn-dark">Update</button>
        </form>
    </div>
</div>
<?= $this->endSection(); ?>