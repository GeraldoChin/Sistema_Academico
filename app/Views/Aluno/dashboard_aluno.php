<h2>Dashboard Aluno</h2>
<p>Bem-vindo, <?= session()->get('nome') ?>!</p>
<ul>
    <li><a href="#">Meus Cursos</a></li>
    <li><a href="#">Minhas Notas</a></li>
    <li><a href="#">Agenda de Eventos</a></li>
</ul>
<p><a href="/logout">Sair</a></p>
