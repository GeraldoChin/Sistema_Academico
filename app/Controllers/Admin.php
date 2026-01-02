<?php

namespace App\Controllers;

use App\Models\UsuarioModel;
use App\Models\CursoModel;
use App\Models\TurmaModel;
use App\Models\MatriculaModel;
use App\Models\AlunoModel;
use App\Models\AtividadesModel;

class Admin extends BaseController
{
    protected function render(string $view, array $data = [])
    {
        return view($view, $data);
    }

    // ==========================
    // DASHBOARD
    // ==========================
    public function dashboard()
    {
        $usuarioModel    = new UsuarioModel();
        $cursoModel      = new CursoModel();
        $turmaModel      = new TurmaModel();
        $matriculaModel  = new MatriculaModel();
        $atividadesModel = new AtividadesModel();

        return $this->render('admin/dashboard', [
            'title'             => 'Dashboard Admin',
            'totalUsuarios'     => $usuarioModel->countAllResults(),
            'totalAlunos'       => $usuarioModel->where('perfil', 'aluno')->countAllResults(),
            'totalCursos'       => $cursoModel->countAllResults(),
            'totalTurmas'       => $turmaModel->countAllResults(),
            'totalMatriculas'   => $matriculaModel->countAllResults(),
            'ultimasAtividades' => $atividadesModel
                ->orderBy('created_at', 'DESC')
                ->limit(5)
                ->findAll(),
        ]);
    }

    // ==========================
    // CURSOS
    // ==========================
    public function cursos()
    {
        return $this->render('admin/cursos/index', [
            'title'  => 'Cursos',
            'cursos' => (new CursoModel())->findAll(),
        ]);
    }

    public function salvarCurso()
    {
        $data = [
            'nome'      => $this->request->getPost('nome'),
            'descricao' => $this->request->getPost('descricao'),
            'status'    => $this->request->getPost('status'),
        ];

        (new CursoModel())->insert($data);

        return redirect()->to('/cursos')->with('success', 'Curso criado com sucesso!');
    }

    public function atualizarCurso($id)
    {
        $data = [
            'nome'      => $this->request->getPost('nome'),
            'descricao' => $this->request->getPost('descricao'),
            'status'    => $this->request->getPost('status'),
        ];

        (new CursoModel())->update($id, $data);

        return redirect()->to('/cursos')->with('success', 'Curso atualizado com sucesso!');
    }

    public function excluirCurso($id)
    {
        (new CursoModel())->delete($id);
        return redirect()->to('/cursos')->with('success', 'Curso excluído!');
    }

    // ==========================
    // TURMAS
    // ==========================
    public function turmas()
    {
        $turmaModel = new TurmaModel();

        $turmas = $turmaModel
            ->asArray()
            ->select('
                turmas.*,
                COALESCE(cursos.nome, "—") AS curso_nome
            ')
            ->join('cursos', 'cursos.id = turmas.curso_id', 'left')
            ->orderBy('turmas.id', 'DESC')
            ->findAll();

        return $this->render('admin/turmas/index', [
            'title'  => 'Turmas',
            'turmas' => $turmas,
            'cursos' => (new CursoModel())->findAll(),
        ]);
    }

    public function salvarTurma()
    {
        $data = [
            'nome'     => $this->request->getPost('nome'),
            'curso_id' => $this->request->getPost('curso_id'),
            'inicio'   => $this->request->getPost('inicio'),
            'termino'  => $this->request->getPost('termino'),
            'status'   => $this->request->getPost('status'),
        ];

        (new TurmaModel())->insert($data);

        return redirect()->to('/turmas')->with('success', 'Turma criada!');
    }

    public function atualizarTurma($id)
    {
        $data = [
            'nome'     => $this->request->getPost('nome'),
            'curso_id' => $this->request->getPost('curso_id'),
            'inicio'   => $this->request->getPost('inicio'),
            'termino'  => $this->request->getPost('termino'),
            'status'   => $this->request->getPost('status'),
        ];

        (new TurmaModel())->update($id, $data);

        return redirect()->to('/turmas')->with('success', 'Turma atualizada!');
    }

    public function excluirTurma($id)
    {
        (new TurmaModel())->delete($id);
        return redirect()->to('/turmas')->with('success', 'Turma excluída!');
    }

    // ==========================
    // MATRÍCULAS
    // ==========================
    public function matriculas()
    {
        $matriculaModel = new MatriculaModel();
        $turmaModel     = new TurmaModel();
        $cursoModel     = new CursoModel();
        $alunoModel     = new AlunoModel(); // <- Adicionado

        $matriculas = $matriculaModel
            ->select('
                matriculas.*,
                alunos.nome AS aluno_nome,
                turmas.nome AS turma_nome,
                cursos.nome AS curso_nome
            ')
            ->join('alunos', 'alunos.id = matriculas.aluno_id', 'left')
            ->join('turmas', 'turmas.id = matriculas.turma_id', 'left')
            ->join('cursos', 'cursos.id = turmas.curso_id', 'left')
            ->orderBy('matriculas.id', 'DESC')
            ->findAll();

        return $this->render('admin/matriculas/index', [
            'title'      => 'Matrículas',
            'matriculas' => $matriculas,
            'turmas'     => $turmaModel->findAll(),
            'cursos'     => $cursoModel->findAll(),
            'alunos'     => $alunoModel->orderBy('nome', 'ASC')->findAll(), // <- Passa para view
        ]);
    }

    public function salvarMatricula()
    {
        $data = [
            'aluno_id'       => $this->request->getPost('aluno_id'),
            'turma_id'       => $this->request->getPost('turma_id'),
            'data_matricula' => $this->request->getPost('data_matricula') ?? date('Y-m-d'),
            'status'         => 'ativo',
        ];

        (new MatriculaModel())->insert($data);

        return redirect()->to('/matriculas')->with('success', 'Matrícula criada!');
    }

    public function atualizarMatricula($id)
    {
        $data = [
            'aluno_id'       => $this->request->getPost('aluno_id'),
            'turma_id'       => $this->request->getPost('turma_id'),
            'data_matricula' => $this->request->getPost('data_matricula'),
            'status'         => $this->request->getPost('status'),
        ];

        (new MatriculaModel())->update($id, $data);

        return redirect()->to('/matriculas')->with('success', 'Matrícula atualizada!');
    }

    public function cancelarMatricula($id)
    {
        (new MatriculaModel())->update($id, ['status' => 'cancelada']);
        return redirect()->to('/matriculas')->with('success', 'Matrícula cancelada!');
    }

    // ==========================
    // USUÁRIOS
    // ==========================
    public function usuarios()
    {
        return $this->render('admin/usuarios/index', [
            'title'    => 'Usuários',
            'usuarios' => (new UsuarioModel())->findAll(),
        ]);
    }

    // ==========================
// ALUNOS
// ==========================
public function alunos()
{
    $alunoModel = new \App\Models\AlunoModel();

    return $this->render('admin/alunos/index', [
        'title'  => 'Alunos',
        'alunos' => $alunoModel->getAlunos(),
    ]);
}

public function salvarAluno()
{
    $alunoModel = new \App\Models\AlunoModel();

    $data = [
        'nome'    => $this->request->getPost('nome'),
        'email'   => $this->request->getPost('email'),
        'telefone'=> $this->request->getPost('telefone'),
        'perfil'  => 'aluno',
        'status'  => $this->request->getPost('status'),
    ];

    $alunoModel->insert($data);

    return redirect()->to('/alunos')->with('success', 'Aluno criado com sucesso!');
}

public function atualizarAluno($id)
{
    $alunoModel = new \App\Models\AlunoModel();

    $data = [
        'nome'     => $this->request->getPost('nome'),
        'email'    => $this->request->getPost('email'),
        'telefone' => $this->request->getPost('telefone'),
        'status'   => $this->request->getPost('status'),
    ];

    $alunoModel->update($id, $data);

    return redirect()->to('/alunos')->with('success', 'Aluno atualizado com sucesso!');
}

public function excluirAluno($id)
{
    $alunoModel = new \App\Models\AlunoModel();
    $alunoModel->delete($id);

    return redirect()->to('/alunos')->with('success', 'Aluno excluído com sucesso!');
}

}
