<?php

namespace App\Models;

use CodeIgniter\Model;

class AlunoModel extends Model
{
    protected $table      = 'usuarios'; // tabela de usuários
    protected $primaryKey = 'id';
    protected $allowedFields = ['nome', 'email', 'telefone', 'perfil', 'status'];

    // Retorna apenas os alunos
    public function getAlunos()
    {
        return $this->where('perfil', 'aluno')->findAll();
    }
}
