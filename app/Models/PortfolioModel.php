<?php

namespace App\Models;

use CodeIgniter\Model;

class PortfolioModel extends Model
{
    protected $table            = 'portfolios';
    protected $primaryKey       = 'id';
    protected $returnType       = 'array';

    // Kembali tanpa tipe 'array' karena BaseModel CI4 tidak mendefinisikan tipenya
    protected $allowedFields = [
        'title',
        'slug',
        'description',
        'cover_image',
        'platform',
        'project_url',
        'tech_stack',
        'gallery'
    ];

    protected $useTimestamps    = true;

    // Tetap menggunakan tipe 'array' sesuai syarat dari BaseModel CI4
    protected array $casts = [
        'tech_stack' => 'json-array',
        'gallery'    => 'json-array',
    ];
}
