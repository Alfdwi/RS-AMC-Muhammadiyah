<?= $this->extend('layouts/app') ?>

<?= $this->section('content') ?>
<div class="mx-auto" style="max-width: 720px;">
    <div class="card shadow-sm">
        <div class="card-header bg-white py-3">
            <h1 class="h4 mb-0"><?= esc($title ?? 'Edit Aset') ?></h1>
        </div>
        <div class="card-body">
            <form action="<?= site_url('assets/update/' . $asset['id']) ?>" method="post">
                <?= $this->include('asset/_form', ['asset' => $asset, 'submitLabel' => 'Perbarui']) ?>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
