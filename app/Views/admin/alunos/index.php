<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<h1><?= $title ?></h1>

<a href="javascript:void(0)" class="btn btn-primary" onclick="openModal('novo')">➕ Novo Aluno</a>

<table>
    <thead>
        <tr>
            <th>#</th>
            <th>Nome</th>
            <th>Email</th>
            <th>Telefone</th>
            <th>Status</th>
            <th>Ações</th>
        </tr>
    </thead>
    <tbody>
        <?php if(!empty($alunos)): ?>
            <?php foreach($alunos as $aluno): ?>
                <tr data-id="<?= $aluno['id'] ?>"
                    data-nome="<?= esc($aluno['nome']) ?>"
                    data-email="<?= esc($aluno['email']) ?>"
                    data-telefone="<?= isset($aluno['telefone']) ? esc($aluno['telefone']) : '' ?>"
                    data-status="<?= isset($aluno['status']) ? $aluno['status'] : 'ativo' ?>">
                    <td><?= $aluno['id'] ?></td>
                    <td><?= esc($aluno['nome']) ?></td>
                    <td><?= esc($aluno['email']) ?></td>
                    <td><?= isset($aluno['telefone']) ? esc($aluno['telefone']) : '-' ?></td>
                    <td><?= isset($aluno['status']) ? ucfirst($aluno['status']) : 'Ativo' ?></td>
                    <td>
                        <a href="javascript:void(0)" onclick="openModal('editar', this.closest('tr'))">Editar</a> |
                        <a href="/alunos/excluir/<?= $aluno['id'] ?>" onclick="return confirm('Deseja excluir este aluno?')">Excluir</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="6">Nenhum aluno encontrado.</td></tr>
        <?php endif; ?>
    </tbody>
</table>

<!-- Modal -->
<div id="modal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeModal()">&times;</span>
        <h2 id="modalTitle">Novo Aluno</h2>
        <form id="formAluno" method="post" action="/alunos/salvar">
            <input type="hidden" name="id" id="alunoId">

            <label>Nome</label>
            <input type="text" name="nome" id="alunoNome" required>

            <label>Email</label>
            <input type="email" name="email" id="alunoEmail" required>

            <label>Telefone</label>
            <input type="text" name="telefone" id="alunoTelefone">

            <label>Status</label>
            <select name="status" id="alunoStatus" required>
                <option value="ativo">Ativo</option>
                <option value="inativo">Inativo</option>
            </select>

            <button type="submit">Salvar</button>
        </form>
    </div>
</div>

<script>
const modal = document.getElementById('modal');
const form = document.getElementById('formAluno');
const modalTitle = document.getElementById('modalTitle');

function openModal(type='novo', row=null) {
    modal.style.display = 'block';

    if(type === 'novo') {
        modalTitle.textContent = '➕ Novo Aluno';
        form.action = '/alunos/salvar';
        form.reset();
        document.getElementById('alunoId').value = '';
    } else if(type === 'editar' && row) {
        modalTitle.textContent = '✏️ Editar Aluno';
        form.action = '/alunos/atualizar/' + row.dataset.id;
        document.getElementById('alunoId').value = row.dataset.id;
        document.getElementById('alunoNome').value = row.dataset.nome;
        document.getElementById('alunoEmail').value = row.dataset.email;
        document.getElementById('alunoTelefone').value = row.dataset.telefone || '';
        document.getElementById('alunoStatus').value = row.dataset.status || 'ativo';
    }
}

function closeModal() {
    modal.style.display = 'none';
}

window.onclick = function(event) {
    if(event.target === modal) closeModal();
}
</script>

<style>
/* Botão principal */
.btn-primary {
    background: #2563eb;
    color: white;
    padding: 10px 18px;
    border-radius: 6px;
    text-decoration: none;
    margin-bottom: 15px;
    display: inline-block;
    font-weight: 500;
    transition: background 0.3s;
}
.btn-primary:hover {
    background: #1e40af;
}

/* Tabela */
table { width: 100%; border-collapse: collapse; margin-top: 10px; font-family: Arial, sans-serif; }
th, td { border: 1px solid #ddd; padding: 10px; text-align: left; font-size: 14px; }
th { background: #f3f4f6; font-weight: 600; }
tr:nth-child(even) { background: #f9fafb; }
tr:hover { background: #e0f2fe; }

/* Modal overlay */
.modal {
    display: none;
    position: fixed;
    z-index: 1000;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.6);
    backdrop-filter: blur(2px);
    transition: opacity 0.3s ease;
}

/* Modal content */
.modal-content {
    background: #ffffff;
    margin: 8% auto;
    padding: 25px 30px;
    border-radius: 12px;
    width: 420px;
    max-width: 90%;
    position: relative;
    box-shadow: 0 10px 25px rgba(0,0,0,0.2);
    animation: slideIn 0.3s ease-out;
}

/* Close button */
.close {
    position: absolute;
    top: 12px;
    right: 15px;
    font-size: 28px;
    font-weight: 700;
    color: #374151;
    cursor: pointer;
    transition: color 0.3s;
}
.close:hover {
    color: #ef4444;
}

/* Inputs */
input[type="text"], input[type="email"], select {
    width: 100%;
    padding: 10px 12px;
    margin: 8px 0 16px 0;
    display: inline-block;
    border: 1px solid #d1d5db;
    border-radius: 8px;
    box-sizing: border-box;
    font-size: 14px;
    transition: border-color 0.3s;
}
input[type="text"]:focus, input[type="email"]:focus, select:focus {
    border-color: #2563eb;
    outline: none;
}

/* Submit button */
form button[type="submit"] {
    background: #2563eb;
    color: white;
    padding: 10px 18px;
    border: none;
    border-radius: 8px;
    font-size: 15px;
    font-weight: 500;
    cursor: pointer;
    transition: background 0.3s;
}
form button[type="submit"]:hover {
    background: #1e40af;
}

/* Modal slide-in animation */
@keyframes slideIn {
    from { transform: translateY(-50px); opacity: 0; }
    to { transform: translateY(0); opacity: 1; }
}
</style>

<?= $this->endSection() ?>
