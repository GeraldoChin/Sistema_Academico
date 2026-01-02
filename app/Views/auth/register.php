<h2>Registrar Nova Conta</h2>

<?php if (session()->getFlashdata('error')): ?>
    <p style="color:red"><?= session()->getFlashdata('error') ?></p>
<?php endif; ?>

<form method="post" action="/register">
    <label>Nome</label><br>
    <input type="text" name="nome" required><br><br>

    <label>Email</label><br>
    <input type="email" name="email" required><br><br>

    <label>Senha</label><br>
    <input type="password" name="password" required><br><br>

    <button type="submit">Registrar</button>
</form>

<p>Já tem uma conta? <a href="/login">Login</a></p>
