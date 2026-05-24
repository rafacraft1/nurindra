<?php

namespace App\Models;

use CodeIgniter\Model;

class MessageModel extends Model
{
    protected $table            = 'messages';
    protected $primaryKey       = 'id';
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'name',
        'email',
        'subject',
        'content',
        'is_read'
    ];

    protected $useTimestamps    = true;
    protected $dateFormat       = 'datetime';
    protected $createdField     = 'created_at';

    // Dikosongkan karena pada tabel messages kita tidak menggunakan updated_at
    protected $updatedField     = '';
}
