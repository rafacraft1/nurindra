<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\SiteSettingModel;

class SettingController extends BaseController
{
    protected SiteSettingModel $settingModel;

    public function __construct()
    {
        $this->settingModel = new SiteSettingModel();
    }

    public function index()
    {
        $data = [
            'title'    => 'Pengaturan Situs | DevPanel',
            'settings' => $this->settingModel->findAll()
        ];
        return view('admin/setting/index', $data);
    }

    public function update()
    {
        $postData = $this->request->getPost();

        // Ambil semua data existing untuk komparasi (Hanya 1 Query)
        $existingSettings = $this->settingModel->findAll();
        $existingKeys     = array_column($existingSettings, 'key');

        $toUpdate = [];
        $toInsert = [];

        foreach ($postData as $key => $value) {
            // Hindari memproses token keamanan CSRF bawaan CI4 jika aktif
            if ($key === 'csrf_test_name') {
                continue;
            }

            if (in_array($key, $existingKeys)) {
                $toUpdate[] = [
                    'key'   => $key,
                    'value' => $value
                ];
            } else {
                $toInsert[] = [
                    'key'   => $key,
                    'value' => $value
                ];
            }
        }

        // Eksekusi Update & Insert dalam format Batch (Sangat Cepat & Efisien)
        if (!empty($toUpdate)) {
            $this->settingModel->updateBatch($toUpdate, 'key');
        }

        if (!empty($toInsert)) {
            $this->settingModel->insertBatch($toInsert);
        }

        session()->setFlashdata('success', 'Pengaturan berhasil diperbarui secara instan.');
        return redirect()->to('/admin/setting');
    }
}
