<?php

namespace App\Models;

use CodeIgniter\Model;

class SiteSettingModel extends Model
{
    protected $table            = 'site_settings';
    protected $primaryKey       = 'id';
    protected $returnType       = 'array';

    // Mendefinisikan fields secara eksplisit menghentikan CI4 melakukan auto-scan struktur tabel
    protected $allowedFields    = ['key', 'value'];

    protected $useTimestamps    = true;
}
