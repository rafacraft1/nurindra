<?php

namespace App\Controllers\Api;

use CodeIgniter\RESTful\ResourceController;
use App\Models\PortfolioModel;

class PortfolioController extends ResourceController
{
    protected $modelName = PortfolioModel::class;
    protected $format    = 'json';

    // Ambil semua data portofolio
    public function index()
    {
        $data = $this->model->orderBy('id', 'DESC')->findAll();
        return $this->respond([
            'status'  => 200,
            'error'   => null,
            'messages' => 'Success',
            'data'    => $data
        ]);
    }

    // Ambil satu detail portofolio berdasarkan slug
    public function show($slug = null)
    {
        $data = $this->model->where('slug', $slug)->first();

        if (!$data) {
            return $this->failNotFound('Portofolio tidak ditemukan');
        }

        return $this->respond([
            'status'  => 200,
            'error'   => null,
            'messages' => 'Success',
            'data'    => $data
        ]);
    }
}
