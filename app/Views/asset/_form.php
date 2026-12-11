<?php $errors = session('errors') ?? []; ?>

<?= csrf_field() ?>

<div class="mb-3">
    <label for="kode_aset" class="form-label">Kode Aset <span class="text-danger">*</span></label>
    <input
        type="text"
        id="kode_aset"
        name="kode_aset"
        class="form-control <?= isset($errors['kode_aset']) ? 'is-invalid' : '' ?>"
        value="<?= esc(old('kode_aset', $asset['kode_aset'] ?? '')) ?>"
        required
        maxlength="50"
    >
    <?php if (isset($errors['kode_aset'])): ?>
        <div class="invalid-feedback"><?= esc($errors['kode_aset']) ?></div>
    <?php endif; ?>
</div>

<div class="mb-3">
    <label for="nama_aset" class="form-label">Nama Aset <span class="text-danger">*</span></label>
    <input
        type="text"
        id="nama_aset"
        name="nama_aset"
        class="form-control <?= isset($errors['nama_aset']) ? 'is-invalid' : '' ?>"
        value="<?= esc(old('nama_aset', $asset['nama_aset'] ?? '')) ?>"
        required
        maxlength="255"
    >
    <?php if (isset($errors['nama_aset'])): ?>
        <div class="invalid-feedback"><?= esc($errors['nama_aset']) ?></div>
    <?php endif; ?>
</div>

<div class="mb-3">
    <label for="lokasi" class="form-label">Lokasi <span class="text-danger">*</span></label>
    <input
        type="text"
        id="lokasi"
        name="lokasi"
        class="form-control <?= isset($errors['lokasi']) ? 'is-invalid' : '' ?>"
        value="<?= esc(old('lokasi', $asset['lokasi'] ?? '')) ?>"
        required
        maxlength="255"
    >
    <?php if (isset($errors['lokasi'])): ?>
        <div class="invalid-feedback"><?= esc($errors['lokasi']) ?></div>
    <?php endif; ?>
</div>

<div class="mb-3">
    <label for="kondisi" class="form-label">Kondisi <span class="text-danger">*</span></label>
    <?php $selectedKondisi = old('kondisi', $asset['kondisi'] ?? 'baik'); ?>
    <select
        id="kondisi"
        name="kondisi"
        class="form-select <?= isset($errors['kondisi']) ? 'is-invalid' : '' ?>"
        required
    >
        <option value="baik" <?= $selectedKondisi === 'baik' ? 'selected' : '' ?>>Baik</option>
        <option value="rusak" <?= $selectedKondisi === 'rusak' ? 'selected' : '' ?>>Rusak</option>
    </select>
    <?php if (isset($errors['kondisi'])): ?>
        <div class="invalid-feedback"><?= esc($errors['kondisi']) ?></div>
    <?php endif; ?>
</div>

<div class="mb-3">
    <label for="keterangan" class="form-label">Keterangan</label>
    <textarea
        id="keterangan"
        name="keterangan"
        rows="3"
        class="form-control <?= isset($errors['keterangan']) ? 'is-invalid' : '' ?>"
    ><?= esc(old('keterangan', $asset['keterangan'] ?? '')) ?></textarea>
    <?php if (isset($errors['keterangan'])): ?>
        <div class="invalid-feedback"><?= esc($errors['keterangan']) ?></div>
    <?php endif; ?>
</div>

<div class="d-flex justify-content-end gap-2">
    <a href="<?= site_url('assets') ?>" class="btn btn-secondary">Batal</a>
    <button type="submit" class="btn btn-primary"><?= esc($submitLabel ?? 'Simpan') ?></button>
</div>
