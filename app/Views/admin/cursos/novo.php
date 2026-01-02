<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<style>
.form-container {
    background: #fff;
    padding: 25px;
    border-radius: 10px;
    box-shadow: 0 6px 16px rgba(0,0,0,.08);
    max-width: 600px;
    margin: auto;
    margin-top: 50px;
}

.form-container h2 {
    margin-bottom: 20px;
    color: #1e293b;
}

.form-group {
    margin-bottom: 15px;
}

.form-group label {
    display: block;
    font-weight: 500;
    margin-bottom: 6px;
}

.form-group input,
.form-group textarea,
.form-group select {
    width: 100%;
    padding: 10px 12px;
    border: 1px solid #d1d5db;
    border-radius: 6px;
    font-size: 14px;
}

.form-group input:focus,
.form-group textarea:focus,
.form-group select:focus {
    outline: none;
    border-color: #2563eb;
}

.btn-submit {
    background: #2563eb;
    color: white;
    padding: 10px 20px;
    border-radius: 6px;
    border: none;
    cursor: pointer;
    transition: 0.3s;
}

.btn-submit:hover {
    background: #1e40af;
}

.error {
    color: #ef4444;
    font-size: 13px;
    margin-top: 4px;
}
</style>

<div class="form-container">
    <h2>➕ Novo Curso</h2>

    <?php if(session()->getFlashdata('error')): ?>
        <div class="error"><?= session()->getFlashdata('error') ?></div>
    <?php endif; ?>

    <form action="/cursos/salvar" method="post">
        <?= csrf_field() ?>

        <div class="form-group">
            <label for="nome">Nome do Curso</label>
            <input type="text" name="nome" id="nome" value="<?= set_value('nome') ?>" required>
        </div>

        <div class="form-group">
            <label for="descricao">Descrição</label>
            <textarea name="descricao" id="descricao" rows="4"><?= set_value('descricao') ?></textarea>
        </div>

        <div class="form-group">
            <label for="status">Status</label>
            <select name="status" id="status">
                <option value="ativo" <?= set_value('status') == 'ativo' ? 'selected' : '' ?>>Ativo</option>
                <option value="inativo" <?= set_value('status') == 'inativo' ? 'selected' : '' ?>>Inativo</option>
            </select>
        </div>

        <button type="submit" class="btn-submit">Salvar Curso</button>
    </form>
</div>

<?= $this->endSection() ?>
