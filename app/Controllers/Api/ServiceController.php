<?php

namespace App\Controllers\Api;

use CodeIgniter\RESTful\ResourceController;
use App\Models\ServiceModel;

class ServiceController extends ResourceController
{
    protected $modelName = ServiceModel::class;
    protected $format    = 'json';

    // Ambil semua data layanan
    public function index()
    {
        $data = $this->model->findAll();
        return $this->respond([
            'status'  => 200,
            'error'   => null,
            'messages' => 'Success',
            'data'    => $data
        ]);
    }
}
