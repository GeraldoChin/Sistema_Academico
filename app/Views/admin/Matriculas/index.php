<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<style>
/* ===== Container e Título ===== */
.page-header {
    margin-top: 40px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
}

.page-header h2 {
    font-size: 24px;
    color: #1e293b;
    font-weight: bold;
}

.btn-primary {
    background: #2563eb;
    color: white;
    padding: 10px 18px;
    border-radius: 6px;
    text-decoration: none;
    font-weight: 500;
    transition: 0.3s;
}

.btn-primary:hover {
    background: #1e40af;
}

/* ===== Indicadores ===== */
.indicators {
    display: flex;
    gap: 20px;
    margin-bottom: 20px;
    flex-wrap: wrap;
}

.indicator-card {
    background: #fff;
    padding: 15px;
    border-radius: 10px;
    box-shadow: 0 6px 16px rgba(0,0,0,0.08);
    flex: 1 1 150px;
    text-align: center;
}

.indicator-card h4 {
    margin-bottom: 10px;
    font-size: 16px;
    color: #374151;
}

.indicator-card span {
    font-size: 24px;
    font-weight: bold;
    color: #111827;
}

/* ===== Tabela ===== */
table {
    width: 100%;
    border-collapse: collapse;
    background: white;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 6px 16px rgba(0,0,0,0.08);
}

table th, table td {
    padding: 12px 15px;
    text-align: left;
    max-width: 200px;
    word-wrap: break-word;
}

table th {
    background: #f3f4f6;
    font-weight: 600;
}

table tr:nth-child(even) {
    background: #f9fafb;
}

table tr:hover {
    background: #e0f2fe;
}

/* ===== Tooltip ===== */
.tooltip {
    position: relative;
    display: inline-block;
    cursor: pointer;
}

.tooltip .tooltiptext {
    visibility: hidden;
    width: max-content;
    max-width: 400px;
    background-color: #1e293b;
    color: #fff;
    text-align: left;
    padding: 5px 10px;
    border-radius: 6px;
    position: absolute;
    z-index: 1;
    top: 100%;
    left: 0;
    opacity: 0;
    transition: opacity 0.3s;
    font-size: 12px;
}

.tooltip:hover .tooltiptext {
    visibility: visible;
    opacity: 1;
}

/* ===== Ações ===== */
.action-btn {
    padding: 6px 10px;
    border-radius: 5px;
    text-decoration: none;
    color: white;
    font-size: 13px;
    margin-right: 5px;
}

.action-edit { background: #10b981; }
.action-edit:hover { background: #059669; }

.action-delete { background: #ef4444; }
.action-delete:hover { background: #b91c1c; }

.action-view { background: #3b82f6; }
.action-view:hover { background: #1e40af; }

/* ===== Status ===== */
.status {
    padding: 4px 8px;
    border-radius: 5px;
    font-size: 12px;
    color: white;
}

.status-ativo { background: #10b981; }
.status-inativo { background: #ef4444; }
.status-cancelada { background: #f97316; }

/* ===== Filtros ===== */
.filters {
    display: flex;
    gap: 10px;
    margin-bottom: 15px;
    flex-wrap: wrap;
}

.filters input, .filters select {
    padding: 6px 10px;
    border-radius: 5px;
    border: 1px solid #cbd5e1;
    font-size: 14px;
}

/* ===== Modal ===== */
.modal {
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,0.5);
    display: none;
    align-items: center;
    justify-content: center;
    z-index: 50;
}

.modal-content {
    background: #fff;
    padding: 20px;
    border-radius: 10px;
    width: 100%;
    max-width: 450px;
    position: relative;
}

.modal-content h3 {
    font-size: 20px;
    margin-bottom: 15px;
}

.modal-close {
    position: absolute;
    top: 10px;
    right: 15px;
    font-size: 22px;
    cursor: pointer;
    color: #374151;
}

.modal-content input, 
.modal-content select {
    width: 100%;
    padding: 8px 10px;
    margin-bottom: 10px;
    border-radius: 5px;
    border: 1px solid #cbd5e1;
    font-size: 14px;
}

.modal-content button {
    padding: 8px 16px;
    border-radius: 6px;
    border: none;
    cursor: pointer;
}

.modal-content .btn-save {
    background: #2563eb;
    color: #fff;
}

.modal-content .btn-save:hover {
    background: #1e40af;
}

.modal-content .btn-cancel {
    background: #e5e7eb;
    color: #111827;
    margin-right: 10px;
}

.modal-content .btn-cancel:hover {
    background: #d1d5db;
}

/* ===== Responsividade ===== */
@media(max-width: 900px) {
    table th, table td { padding: 8px 10px; font-size: 13px; }
    .btn-primary { padding: 8px 14px; font-size: 14px; }
    .filters { flex-direction: column; gap: 10px; }
}
</style>

<div class="page-header">
    <h2>📝 Matrículas</h2>
    <a href="javascript:void(0)" class="btn-primary" onclick="openModal('novo')">➕ Nova Matrícula</a>
</div>

<!-- Indicadores -->
<div class="indicators">
    <div class="indicator-card">
        <h4>Total de Matrículas</h4>
        <span><?= count($matriculas) ?></span>
    </div>
    <div class="indicator-card">
        <h4>Matrículas Ativas</h4>
        <span><?= count(array_filter($matriculas, fn($m) => $m['status']=='ativo')) ?></span>
    </div>
    <div class="indicator-card">
        <h4>Matrículas Canceladas</h4>
        <span><?= count(array_filter($matriculas, fn($m) => $m['status']=='cancelada')) ?></span>
    </div>
</div>

<!-- Filtros -->
<div class="filters">
    <input type="text" id="searchAluno" placeholder="🔍 Buscar por aluno...">
    <select id="filterStatus">
        <option value="">Todos os status</option>
        <option value="ativo">Ativo</option>
        <option value="inativo">Inativo</option>
        <option value="cancelada">Cancelada</option>
    </select>
    <select id="filterCurso">
        <option value="">Todos os cursos</option>
        <?php foreach($cursos as $curso): ?>
        <option value="<?= esc($curso['nome']) ?>"><?= esc($curso['nome']) ?></option>
        <?php endforeach; ?>
    </select>
</div>

<!-- Tabela de Matrículas -->
<table id="matriculasTable">
    <thead>
        <tr>
            <th>ID</th>
            <th>Aluno</th>
            <th>Turma</th>
            <th>Curso</th>
            <th>Data</th>
            <th>Status</th>
            <th>Ações</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach($matriculas as $matricula): ?>
        <tr 
            data-id="<?= $matricula['id'] ?>"
            data-aluno="<?= esc($matricula['aluno_nome']) ?>"
            data-turma="<?= esc($matricula['turma_nome']) ?>"
            data-curso="<?= esc($matricula['curso_nome']) ?>"
            data-status="<?= $matricula['status'] ?>"
        >
            <td><?= $matricula['id'] ?></td>
            <td><?= $matricula['aluno_nome'] ?? '—' ?></td>
            <td><?= $matricula['turma_nome'] ?? '—' ?></td>
            <td><?= $matricula['curso_nome'] ?? '—' ?></td>
            <td><?= !empty($matricula['data_matricula']) ? date('d/m/Y', strtotime($matricula['data_matricula'])) : '-' ?></td>
            <td>
                <span class="status <?= $matricula['status']=='ativo' ? 'status-ativo' : ($matricula['status']=='cancelada' ? 'status-cancelada' : 'status-inativo') ?>">
                    <?= ucfirst($matricula['status']) ?>
                </span>
            </td>
            <td>
                <a href="javascript:void(0)" class="action-btn action-edit" onclick="openModal('editar', this.closest('tr'))">Editar</a>
                <a href="/admin/matriculas/cancelar/<?= $matricula['id'] ?>" class="action-btn action-delete" onclick="return confirm('Deseja cancelar esta matrícula?')">Cancelar</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<!-- Modal Nova/Editar Matrícula -->
<div id="modalMatricula" class="modal">
    <div class="modal-content">
        <span class="modal-close" onclick="closeModal()">&times;</span>
        <h3 id="modalTitle">➕ Nova Matrícula</h3>
        <form id="formMatricula" method="post" action="/admin/matriculas/salvar">
            <input type="hidden" name="id" id="matriculaId">

            <label for="aluno_id">Aluno</label>
            <select name="aluno_id" id="aluno_id" required>
                <option value="">Selecione o aluno</option>
                <?php foreach($alunos as $aluno): ?>
                    <option value="<?= $aluno['id'] ?>"><?= esc($aluno['nome']) ?></option>
                <?php endforeach; ?>
            </select>

            <label for="turma_id">Turma</label>
            <select name="turma_id" id="turma_id" required>
                <option value="">Selecione a turma</option>
                <?php foreach($turmas as $turma): ?>
                    <option value="<?= $turma['id'] ?>"><?= esc($turma['nome']) ?> (<?= esc($turma['curso_id']) ?>)</option>
                <?php endforeach; ?>
            </select>

            <label for="status">Status</label>
            <select name="status" id="status" required>
                <option value="ativo">Ativo</option>
                <option value="inativo">Inativo</option>
                <option value="cancelada">Cancelada</option>
            </select>

            <div style="text-align: right;">
                <button type="button" class="btn-cancel" onclick="closeModal()">Cancelar</button>
                <button type="submit" class="btn-save">Salvar</button>
            </div>
        </form>
    </div>
</div>

<script>
// ===== Filtros =====
const searchInput = document.getElementById('searchAluno');
const statusFilter = document.getElementById('filterStatus');
const cursoFilter = document.getElementById('filterCurso');
const table = document.getElementById('matriculasTable').getElementsByTagName('tbody')[0];

function filterTable() {
    const search = searchInput.value.toLowerCase();
    const status = statusFilter.value.toLowerCase();
    const curso = cursoFilter.value.toLowerCase();

    for (let row of table.rows) {
        const aluno = row.dataset.aluno.toLowerCase();
        const statusRow = row.dataset.status.toLowerCase();
        const cursoRow = row.dataset.curso.toLowerCase();

        row.style.display = (
            (aluno.includes(search) || search === '') &&
            (statusRow.includes(status) || status === '') &&
            (cursoRow.includes(curso) || curso === '')
        ) ? '' : 'none';
    }
}

searchInput.addEventListener('input', filterTable);
statusFilter.addEventListener('change', filterTable);
cursoFilter.addEventListener('change', filterTable);

// ===== Modal =====
const modal = document.getElementById('modalMatricula');
const form = document.getElementById('formMatricula');
const modalTitle = document.getElementById('modalTitle');

function openModal(type = 'novo', row = null) {
    modal.style.display = 'flex';

    if(type === 'novo') {
        modalTitle.textContent = '➕ Nova Matrícula';
        form.action = '/admin/matriculas/salvar';
        form.reset();
        document.getElementById('matriculaId').value = '';
    } else if(type === 'editar' && row) {
        modalTitle.textContent = '✏️ Editar Matrícula';
        form.action = '/admin/matriculas/atualizar/' + row.dataset.id;
        document.getElementById('matriculaId').value = row.dataset.id;
        document.getElementById('aluno_id').value = row.dataset.aluno;
        document.getElementById('turma_id').value = row.dataset.turma;
        document.getElementById('status').value = row.dataset.status;
    }
}

function closeModal() {
    modal.style.display = 'none';
}

// Fecha modal clicando fora
window.onclick = function(event) {
    if(event.target == modal) closeModal();
}
</script>

<?= $this->endSection() ?>
