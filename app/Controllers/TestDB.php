<?php

namespace App\Controllers;

class TestDB extends BaseController
{
    public function index()
    {
        $db = \Config\Database::connect();

        if ($db->connect_errno) {
            return 'Erro ao conectar ao banco';
        }

        return 'Conexão com o banco OK ✅';
    }
}
