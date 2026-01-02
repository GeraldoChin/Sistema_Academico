<?php

namespace App\Controllers;

use App\Models\UsuarioModel;

class Auth extends BaseController
{
    public function login()
    {
        return view('auth/login');
    }

    public function authenticate()
    {
        $email    = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        $model = new UsuarioModel();
        $user  = $model->where('email', $email)->first();

        if (!$user || !password_verify($password, $user['password'])) {
            return redirect()->back()->with('error', 'Email ou senha inválidos');
        }

        session()->set([
            'user_id' => $user['id'],
            'nome'    => $user['nome'],
            'perfil'  => $user['perfil'],
            'logged'  => true
        ]);

        return redirect()->to('/dashboard');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }

    // Formulário de registro
    public function register()
    {
        return view('auth/register');
    }

    // Criar novo usuário
    public function store()
    {
        $post = $this->request->getPost();

        // Verifica se o email já existe
        $model = new UsuarioModel();
        if ($model->where('email', $post['email'])->first()) {
            return redirect()->back()->with('error', 'Email já cadastrado');
        }

        $post['password'] = password_hash($post['password'], PASSWORD_DEFAULT);
        $post['perfil']   = 'aluno'; // padrão: aluno
        $model->save($post);

        return redirect()->to('/login')->with('success', 'Conta criada com sucesso! Faça login.');
    }
}
