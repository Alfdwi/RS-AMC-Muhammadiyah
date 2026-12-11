<?= $this->extend('layouts/app') ?>

<?= $this->section('styles') ?>
<link href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="card shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
        <h1 class="h4 mb-0"><?= esc($title ?? 'Daftar Aset') ?></h1>
        <a href="<?= site_url('assets/create') ?>" class="btn btn-primary btn-sm">
            + Tambah Aset
        </a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table id="assetsTable" class="table table-bordered table-hover align-middle mb-0 w-100">
                <thead class="table-light">
                    <tr>
                        <th style="width: 60px;">No</th>
                        <th>Kode Aset</th>
                        <th>Nama Aset</th>
                        <th>Lokasi</th>
                        <th>Kondisi</th>
                        <th>Keterangan</th>
                        <th style="width: 150px;" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($assets as $index => $asset): ?>
                        <tr>
                            <td><?= $index + 1 ?></td>
                            <td><code><?= esc($asset['kode_aset']) ?></code></td>
                            <td><?= esc($asset['nama_aset']) ?></td>
                            <td><?= esc($asset['lokasi']) ?></td>
                            <td>
                                <?php $isRusak = $asset['kondisi'] === 'rusak'; ?>
                                <span class="badge <?= $isRusak ? 'text-bg-danger' : 'text-bg-success' ?> text-capitalize">
                                    <?= esc($isRusak ? 'rusak' : 'baik') ?>
                                </span>
                            </td>
                            <td><?= esc($asset['keterangan'] ?: '-') ?></td>
                            <td class="text-center">
                                <a href="<?= site_url('assets/edit/' . $asset['id']) ?>" class="btn btn-warning btn-sm">
                                    Edit
                                </a>
                                <form action="<?= site_url('assets/delete/' . $asset['id']) ?>" method="post" class="d-inline form-delete" data-nama="<?= esc($asset['nama_aset']) ?>">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
<script>
    $(document).ready(function () {
        $('#assetsTable').DataTable({
            columnDefs: [
                { orderable: false, searchable: false, targets: 6 }
            ],
            language: {
                search: 'Cari:',
                lengthMenu: 'Tampilkan _MENU_ data',
                info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ data',
                infoEmpty: 'Menampilkan 0 data',
                infoFiltered: '(difilter dari _MAX_ total data)',
                zeroRecords: 'Data tidak ditemukan',
                emptyTable: 'Belum ada data aset.',
                paginate: {
                    first: 'Pertama',
                    last: 'Terakhir',
                    next: 'Berikutnya',
                    previous: 'Sebelumnya'
                }
            }
        });
    });

    document.addEventListener('submit', function (e) {
        const form = e.target.closest('.form-delete');
        if (!form) {
            return;
        }

        e.preventDefault();
        const namaAset = form.dataset.nama || 'aset ini';

        Swal.fire({
            title: 'Hapus Aset?',
            text: `Yakin ingin menghapus "${namaAset}"?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                form.submit();
            }
        });
    });
</script>
<?= $this->endSection() ?>
