<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<style>
/* ===== Estilos Gerais ===== */
body {
    font-family: 'Inter', sans-serif;
    color: #1e293b;
}

/* Container e título */
.page-header {
    margin-top: 40px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
}

.page-header h2 {
    font-size: 24px;
    font-weight: 600;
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
.btn-primary:hover { background: #1e40af; }

/* ===== Indicadores ===== */
.indicators {
    display: flex;
    gap: 20px;
    margin-bottom: 20px;
}
.indicator-card {
    background: #fff;
    padding: 15px;
    border-radius: 10px;
    box-shadow: 0 6px 16px rgba(0,0,0,0.08);
    flex: 1;
    display: flex;
    align-items: center;
    gap: 15px;
}
.indicator-card i { font-size: 28px; }
.indicator-total { color: #2563eb; }
.indicator-ativo { color: #10b981; }
.indicator-inativo { color: #ef4444; }
.indicator-card span { font-size: 24px; font-weight: bold; }

/* ===== Busca e Filtro ===== */
.filters {
    display: flex;
    gap: 15px;
    margin-bottom: 20px;
}
.filters input, .filters select {
    padding: 8px 12px;
    border-radius: 6px;
    border: 1px solid #d1d5db;
    font-size: 14px;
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
    transition: 0.3s;
}
table th { background: #f3f4f6; font-weight: 600; cursor: pointer; }
table tr:nth-child(even) { background: #f9fafb; }
table tr:hover { background: #e0f2fe; }

/* Ações */
.action-btn { padding: 6px 10px; border-radius: 5px; text-decoration: none; color: white; font-size: 13px; margin-right: 5px; transition: 0.3s; }
.action-edit { background: #10b981; } .action-edit:hover { background: #059669; }
.action-delete { background: #ef4444; } .action-delete:hover { background: #b91c1c; }

/* Status */
.status { padding: 4px 8px; border-radius: 5px; font-size: 12px; color: white; cursor: pointer; user-select: none; }
.status-ativo { background: #10b981; }
.status-inativo { background: #ef4444; }

/* Tooltip descrição */
.description {
    max-width: 250px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.description:hover::after {
    content: attr(data-full);
    position: absolute;
    background: #1e293b;
    color: #fff;
    padding: 5px 8px;
    border-radius: 6px;
    font-size: 13px;
    white-space: normal;
    z-index: 10;
}

/* ===== Modal ===== */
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
}
.modal-content {
    background: #fff;
    margin: 6% auto;
    padding: 25px 30px;
    border-radius: 12px;
    width: 450px;
    max-width: 90%;
    position: relative;
    box-shadow: 0 10px 25px rgba(0,0,0,0.2);
    animation: slideIn 0.3s ease-out;
}
.close {
    position: absolute;
    top: 12px;
    right: 15px;
    font-size: 28px;
    font-weight: 700;
    color: #374151;
    cursor: pointer;
}
.close:hover { color: #ef4444; }

.modal-content input, .modal-content textarea, .modal-content select {
    width: 100%;
    padding: 10px 12px;
    margin: 8px 0 16px 0;
    border: 1px solid #d1d5db;
    border-radius: 8px;
    font-size: 14px;
}
.modal-content button[type="submit"] {
    background: #2563eb;
    color: white;
    padding: 10px 18px;
    border: none;
    border-radius: 8px;
    font-size: 15px;
    font-weight: 500;
    cursor: pointer;
}
.modal-content button[type="submit"]:hover { background: #1e40af; }

@keyframes slideIn { from { transform: translateY(-50px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }

/* Responsividade */
@media(max-width:900px){
    table th, table td { padding: 8px 10px; font-size: 13px; }
    .btn-primary { padding: 8px 14px; font-size: 14px; }
}
</style>

<!-- ===== Cabeçalho ===== -->
<div class="page-header">
    <h2>📚 Cursos</h2>
    <a href="javascript:void(0)" class="btn-primary" onclick="openModal('novo')">➕ Novo Curso</a>
</div>

<!-- ===== Indicadores ===== -->
<div class="indicators">
    <div class="indicator-card"><i class="indicator-total">📖</i><div>Total de Cursos: <span><?= count($cursos) ?></span></div></div>
    <div class="indicator-card"><i class="indicator-ativo">✅</i><div>Cursos Ativos: <span><?= count(array_filter($cursos, fn($c) => $c['status'] == 'ativo')) ?></span></div></div>
    <div class="indicator-card"><i class="indicator-inativo">⛔</i><div>Cursos Inativos: <span><?= count(array_filter($cursos, fn($c) => $c['status'] == 'inativo')) ?></span></div></div>
</div>

<!-- ===== Filtros ===== -->
<div class="filters">
    <input type="text" id="searchInput" placeholder="🔍 Buscar por nome...">
    <select id="statusFilter">
        <option value="todos">Todos</option>
        <option value="ativo">Ativos</option>
        <option value="inativo">Inativos</option>
    </select>
</div>

<!-- ===== Tabela de Cursos ===== -->
<table id="cursosTable">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>Descrição</th>
            <th>Duração (h)</th>
            <th>Data Criação</th>
            <th>Status</th>
            <th>Ações</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach($cursos as $curso): ?>
        <tr data-id="<?= $curso['id'] ?>"
            data-nome="<?= esc($curso['nome']) ?>"
            data-descricao="<?= esc($curso['descricao']) ?>"
            data-duracao="<?= $curso['duracao'] ?>"
            data-status="<?= $curso['status'] ?>">
            <td><?= $curso['id'] ?></td>
            <td><?= esc($curso['nome']) ?></td>
            <td class="description" data-full="<?= esc($curso['descricao']) ?>"><?= strlen($curso['descricao'])>50?substr($curso['descricao'],0,50).'...':esc($curso['descricao']) ?></td>
            <td><?= $curso['duracao'] ?></td>
            <td><?= date('d/m/Y', strtotime($curso['created_at'])) ?></td>
            <td><span class="status <?= $curso['status']=='ativo'?'status-ativo':'status-inativo'?>"><?= ucfirst($curso['status']) ?></span></td>
            <td>
                <a href="javascript:void(0)" class="action-btn action-edit" onclick="openModal('editar', this.closest('tr'))">Editar</a>
                <a href="/cursos/excluir/<?= $curso['id'] ?>" class="action-btn action-delete" onclick="return confirm('Tem certeza que deseja excluir?')">Excluir</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<!-- ===== Modal ===== -->
<div id="modal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeModal()">&times;</span>
        <h2 id="modalTitle">Novo Curso</h2>
        <form id="formCurso" method="post" action="/cursos/salvar">
            <input type="hidden" name="id" id="cursoId">
            <label>Nome</label>
            <input type="text" name="nome" id="cursoNome" required>
            <label>Descrição</label>
            <textarea name="descricao" id="cursoDescricao" rows="3" required></textarea>
            <label>Duração (horas)</label>
            <input type="number" name="duracao" id="cursoDuracao" min="1" required>
            <label>Status</label>
            <select name="status" id="cursoStatus" required>
                <option value="ativo">Ativo</option>
                <option value="inativo">Inativo</option>
            </select>
            <button type="submit">Salvar</button>
        </form>
    </div>
</div>

<script>
// ===== Modal =====
const modal = document.getElementById('modal');
const form = document.getElementById('formCurso');
const modalTitle = document.getElementById('modalTitle');

function openModal(type='novo', row=null){
    modal.style.display='block';
    if(type==='novo'){
        modalTitle.textContent='➕ Novo Curso';
        form.action='/cursos/salvar';
        form.reset();
        document.getElementById('cursoId').value='';
    }else if(type==='editar' && row){
        modalTitle.textContent='✏️ Editar Curso';
        form.action='/cursos/atualizar/'+row.dataset.id;
        document.getElementById('cursoId').value=row.dataset.id;
        document.getElementById('cursoNome').value=row.dataset.nome;
        document.getElementById('cursoDescricao').value=row.dataset.descricao;
        document.getElementById('cursoDuracao').value=row.dataset.duracao;
        document.getElementById('cursoStatus').value=row.dataset.status;
    }
}
function closeModal(){ modal.style.display='none'; }
window.onclick = function(event){ if(event.target===modal) closeModal(); }

// ===== Filtros Tabela =====
const searchInput = document.getElementById('searchInput');
const statusFilter = document.getElementById('statusFilter');
const rows = document.querySelectorAll('#cursosTable tbody tr');

function filterTable(){
    const search = searchInput.value.toLowerCase();
    const status = statusFilter.value;
    rows.forEach(row=>{
        const nome=row.cells[1].textContent.toLowerCase();
        const rowStatus=row.cells[5].textContent.toLowerCase();
        row.style.display = (nome.includes(search) && (status==='todos'||status===rowStatus)) ? '' : 'none';
    });
}
searchInput.addEventListener('input', filterTable);
statusFilter.addEventListener('change', filterTable);
</script>

<?= $this->endSection() ?>
