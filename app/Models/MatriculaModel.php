<?php

namespace App\Models;

use CodeIgniter\Model;

class MatriculaModel extends Model
{
    protected $table      = 'matriculas';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'aluno_id',   // usuarios.id (perfil aluno)
        'turma_id',
        'data_matricula',
        'status'
    ];

    protected $useTimestamps = true;

    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    protected $returnType = 'array';
}
