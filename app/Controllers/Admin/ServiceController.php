<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ServiceModel;

class ServiceController extends BaseController
{
    protected ServiceModel $serviceModel;

    public function __construct()
    {
        $this->serviceModel = new ServiceModel();
    }

    public function index()
    {
        $data = [
            'title'    => 'Manajemen Layanan | DevPanel',
            'services' => $this->serviceModel->orderBy('id', 'DESC')->findAll()
        ];
        return view('admin/service/index', $data);
    }

    public function create()
    {
        return view('admin/service/create', ['title' => 'Tambah Layanan | DevPanel']);
    }

    public function store()
    {
        $title = $this->request->getPost('title');
        $this->serviceModel->save([
            'title'       => $title,
            'slug'        => url_title($title, '-', true),
            'description' => $this->request->getPost('description'),
            'icon'        => $this->request->getPost('icon')
        ]);
        return redirect()->to('/admin/service');
    }

    public function edit(int $id)
    {
        $data = [
            'title'   => 'Edit Layanan | DevPanel',
            'service' => $this->serviceModel->find($id)
        ];
        return view('admin/service/edit', $data);
    }

    public function update(int $id)
    {
        $title = $this->request->getPost('title');
        $this->serviceModel->update($id, [
            'title'       => $title,
            'slug'        => url_title($title, '-', true),
            'description' => $this->request->getPost('description'),
            'icon'        => $this->request->getPost('icon')
        ]);
        return redirect()->to('/admin/service');
    }

    public function delete(int $id)
    {
        $this->serviceModel->delete($id);
        return redirect()->to('/admin/service');
    }
}
