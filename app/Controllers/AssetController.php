<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\AssetModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class AssetController extends BaseController
{
    protected AssetModel $assetModel;

    public function __construct()
    {
        $this->assetModel = new AssetModel();
    }

    public function index()
    {
        return view('asset/index', [
            'title'  => 'Daftar Aset',
            'assets' => $this->assetModel->orderBy('id', 'DESC')->findAll(),
        ]);
    }

    public function create()
    {
        return view('asset/create', [
            'title' => 'Tambah Aset',
        ]);
    }

    public function store()
    {
        if (! $this->validate($this->validationRules(), $this->validationMessages())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->assetModel->insert($this->assetPayload());

        return redirect()->to('/assets')->with('success', 'Data aset berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $asset = $this->findAssetOrFail($id);

        return view('asset/edit', [
            'title' => 'Edit Aset',
            'asset' => $asset,
        ]);
    }

    public function update(int $id)
    {
        $this->findAssetOrFail($id);

        if (! $this->validate($this->validationRules($id), $this->validationMessages())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->assetModel->update($id, $this->assetPayload());

        return redirect()->to('/assets')->with('success', 'Data aset berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        $this->findAssetOrFail($id);
        $this->assetModel->delete($id);

        return redirect()->to('/assets')->with('success', 'Data aset berhasil dihapus.');
    }

    private function findAssetOrFail(int $id): array
    {
        $asset = $this->assetModel->find($id);
        if (! $asset) {
            throw PageNotFoundException::forPageNotFound("Aset dengan ID {$id} tidak ditemukan.");
        }

        return $asset;
    }

    private function validationRules(?int $ignoreId = null): array
    {
        $uniqueRule = $ignoreId
            ? "is_unique[assets.kode_aset,id,{$ignoreId}]"
            : 'is_unique[assets.kode_aset]';

        return [
            'kode_aset'  => "required|max_length[50]|{$uniqueRule}",
            'nama_aset'  => 'required|max_length[255]',
            'lokasi'     => 'required|max_length[255]',
            'kondisi'    => 'required|in_list[baik,rusak]',
            'keterangan' => 'permit_empty',
        ];
    }

    private function validationMessages(): array
    {
        return [
            'kode_aset' => [
                'required'   => 'Kode aset wajib diisi.',
                'max_length' => 'Kode aset maksimal 50 karakter.',
                'is_unique'  => 'Kode aset sudah digunakan, silakan gunakan kode lain.',
            ],
            'nama_aset' => [
                'required'   => 'Nama aset wajib diisi.',
                'max_length' => 'Nama aset maksimal 255 karakter.',
            ],
            'lokasi' => [
                'required'   => 'Lokasi wajib diisi.',
                'max_length' => 'Lokasi maksimal 255 karakter.',
            ],
            'kondisi' => [
                'required' => 'Kondisi aset wajib dipilih.',
                'in_list'  => 'Kondisi aset harus bernilai baik atau rusak.',
            ],
        ];
    }

    private function assetPayload(): array
    {
        return [
            'kode_aset'  => trim((string) $this->request->getPost('kode_aset')),
            'nama_aset'  => trim((string) $this->request->getPost('nama_aset')),
            'lokasi'     => trim((string) $this->request->getPost('lokasi')),
            'kondisi'    => (string) $this->request->getPost('kondisi'),
            'keterangan' => trim((string) $this->request->getPost('keterangan')) ?: null,
        ];
    }
}
