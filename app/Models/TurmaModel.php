<?php

namespace App\Models;

use CodeIgniter\Model;

class TurmaModel extends Model
{
    protected $table      = 'turmas';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'curso_id',
        'nome',
        'ano',
        'turno',
        'status'
    ];

    protected $useTimestamps = true;

    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    protected $returnType = 'array';
}
