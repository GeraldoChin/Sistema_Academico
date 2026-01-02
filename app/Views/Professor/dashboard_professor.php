<h2>Dashboard Professor</h2>
<p>Bem-vindo, <?= session()->get('nome') ?>!</p>
<ul>
    <li><a href="#">Meus Cursos</a></li>
    <li><a href="#">Minhas Turmas</a></li>
    <li><a href="#">Lançar Notas</a></li>
</ul>
<p><a href="/logout">Sair</a></p>
