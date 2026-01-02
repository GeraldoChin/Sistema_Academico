<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<style>
/* Container centralizado */
.form-container {
    max-width: 500px;
    margin: 50px auto;
    padding: 30px;
    background-color: #ffffff;
    border-radius: 12px;
    box-shadow: 0 6px 18px rgba(0,0,0,0.1);
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

/* Título do formulário */
.form-container h2 {
    font-size: 24px;
    font-weight: 700;
    margin-bottom: 25px;
    color: #333333;
    display: flex;
    align-items: center;
    gap: 8px;
}

/* Mensagem de erro */
.error {
    background-color: #fde2e2;
    color: #b71c1c;
    padding: 12px;
    border-radius: 6px;
    margin-bottom: 20px;
    border: 1px solid #f5c2c2;
}

/* Form groups */
.form-group {
    display: flex;
    flex-direction: column;
    margin-bottom: 20px;
}

/* Labels */
.form-group label {
    margin-bottom: 6px;
    font-weight: 600;
    color: #555555;
}

/* Inputs, textarea e select */
.form-group input,
.form-group textarea,
.form-group select {
    padding: 10px 15px;
    border: 1px solid #cccccc;
    border-radius: 8px;
    font-size: 16px;
    transition: all 0.3s ease;
}

/* Focus nos inputs */
.form-group input:focus,
.form-group textarea:focus,
.form-group select:focus {
    outline: none;
    border-color: #3b82f6;
    box-shadow: 0 0 0 2px rgba(59, 130, 246, 0.2);
}

/* Botão de submit */
.btn-submit {
    width: 100%;
    padding: 12px;
    background-color: #3b82f6;
    color: #ffffff;
    font-weight: 600;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    font-size: 16px;
    transition: all 0.3s ease;
}

/* Hover do botão */
.btn-submit:hover {
    background-color: #2563eb;
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
}

/* Responsividade */
@media (max-width: 600px) {
    .form-container {
        padding: 20px;
        margin: 30px auto;
    }
}
</style>

<div class="form-container">
    <h2>✏️ Editar Curso</h2>

    <?php if(session()->getFlashdata('error')): ?>
        <div class="error"><?= session()->getFlashdata('error') ?></div>
    <?php endif; ?>

    <form action="/cursos/atualizar/<?= $curso['id'] ?>" method="post">
        <?= csrf_field() ?>

        <div class="form-group">
            <label for="nome">Nome do Curso</label>
            <input type="text" name="nome" id="nome" value="<?= isset($curso['nome']) ? esc($curso['nome']) : '' ?>" required>
        </div>

        <div class="form-group">
            <label for="descricao">Descrição</label>
            <textarea name="descricao" id="descricao" rows="4"><?= isset($curso['descricao']) ? esc($curso['descricao']) : '' ?></textarea>
        </div>

        <div class="form-group">
            <label for="status">Status</label>
            <select name="status" id="status">
                <option value="ativo" <?= (isset($curso['status']) && $curso['status'] == 'ativo') ? 'selected' : '' ?>>Ativo</option>
                <option value="inativo" <?= (isset($curso['status']) && $curso['status'] == 'inativo') ? 'selected' : '' ?>>Inativo</option>
            </select>
        </div>

        <button type="submit" class="btn-submit">Atualizar Curso</button>
    </form>
</div>

<?= $this->endSection() ?>
