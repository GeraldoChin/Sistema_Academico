<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// ==============================
// ROTAS PÚBLICAS
// ==============================
$routes->get('/', 'Home::index');

// Teste de conexão com BD
$routes->get('/test-db', 'TestDB::index');


// ==============================
// AUTENTICAÇÃO
// ==============================
$routes->get('/login', 'Auth::login');
$routes->post('/login', 'Auth::authenticate');

$routes->get('/register', 'Auth::register');
$routes->post('/register', 'Auth::store');

$routes->get('/logout', 'Auth::logout');


// ==============================
// DASHBOARD
// ==============================
$routes->get('/dashboard', 'Admin::dashboard');


// ==============================
// CURSOS
// ==============================
$routes->group('cursos', function (RouteCollection $routes) {
    $routes->get('', 'Admin::cursos');                 // Listar cursos
    $routes->get('novo', 'Admin::novo');               // Formulário novo curso
    $routes->post('salvar', 'Admin::salvar');          // Salvar curso
    $routes->get('editar/(:num)', 'Admin::editar/$1'); // Editar curso
    $routes->post('atualizar/(:num)', 'Admin::atualizar/$1'); // Atualizar
    $routes->get('excluir/(:num)', 'Admin::excluir/$1'); // Excluir
});


// ==============================
// TURMAS
// ==============================
$routes->group('turmas', function (RouteCollection $routes) {
    $routes->get('', 'Admin::turmas');                     // Listar turmas
    $routes->get('novo', 'Admin::novaTurma');              // Nova turma
    $routes->post('salvar', 'Admin::salvarTurma');         // Salvar turma
    $routes->get('editar/(:num)', 'Admin::editarTurma/$1');// Editar turma
    $routes->post('atualizar/(:num)', 'Admin::atualizarTurma/$1'); // Atualizar
    $routes->get('excluir/(:num)', 'Admin::excluirTurma/$1'); // Excluir
    $routes->get('alunos/(:num)', 'Admin::alunosTurma/$1');// Alunos da turma
});


// ==============================
// USUÁRIOS
// ==============================
$routes->get('/usuarios', 'Admin::usuarios');


// ==============================
// MATRÍCULAS (TUDO NO ADMIN)
// ==============================
$routes->group('matriculas', function (RouteCollection $routes) {
    $routes->get('', 'Admin::matriculas');                     // Listar matrículas
    $routes->post('salvar', 'Admin::salvarMatricula');         // Salvar
    $routes->post('atualizar/(:num)', 'Admin::atualizarMatricula/$1'); // Atualizar
    $routes->get('cancelar/(:num)', 'Admin::cancelarMatricula/$1');   // Cancelar
    $routes->get('detalhes/(:num)', 'Admin::detalhesMatricula/$1');   // Detalhes
});


// ==============================
// AGENDA
// ==============================
$routes->get('/agenda', 'Admin::agenda');


// ==========================
// ALUNOS
// ==========================
$routes->get('/alunos', 'Admin::alunos');            // Listar alunos
$routes->post('/alunos/salvar', 'Admin::salvarAluno');      // Criar novo aluno
$routes->post('/alunos/atualizar/(:num)', 'Admin::atualizarAluno/$1'); // Atualizar aluno
$routes->get('/alunos/excluir/(:num)', 'Admin::excluirAluno/$1');      // Excluir aluno
