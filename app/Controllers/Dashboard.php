<?php

namespace App\Controllers;

class Dashboard extends BaseController
{
    public function index()
    {
        // Verifica se está logado
        if (!session()->get('logged')) {
            return redirect()->to('/login');
        }

        // Pega o perfil do usuário
        $perfil = session()->get('perfil');

  switch ($perfil) {
    case 'admin':
        return view('layouts/admin'); // view específica para admin
    case 'professor':
        return view('Professor/dashboard_professor'); // view para professor

    case 'secretaria':
        return view('dashboard_secretaria'); // view para secretaria

    case 'aluno':
        return view('Aluno/dashboard_aluno'); // view para aluno

    default:
        // Caso o perfil não seja reconhecido, redireciona para login
        session()->destroy();
        return redirect()->to('/login');
}

    }
}
