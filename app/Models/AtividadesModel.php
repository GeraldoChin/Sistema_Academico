<?php

namespace App\Models;

use CodeIgniter\Model;

class AtividadesModel extends Model
{
    protected $table = 'atividades';
    protected $primaryKey = 'id';
    protected $allowedFields = ['usuario', 'acao', 'status', 'created_at'];
    protected $useTimestamps = true; // atualiza created_at automaticamente
    protected $createdField  = 'created_at';
    protected $updatedField  = '';
}
