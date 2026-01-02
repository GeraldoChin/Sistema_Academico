<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<style>
/* --- Estilos existentes --- */
.dash-title { margin-bottom: 25px; }
.dash-title h2 { font-size: 24px; margin-bottom: 5px; color: #1e293b; }
.dash-title p { color: #6b7280; }

.kpis { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 35px; }
.kpi { background: #fff; padding: 22px; border-radius: 10px; box-shadow: 0 6px 16px rgba(0,0,0,.08); position: relative; cursor:pointer; transition: all .3s ease; }
.kpi:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,.12); }
.kpi h4 { font-size: 14px; color: #6b7280; margin-bottom: 8px; display:flex; align-items:center; gap:5px; }
.kpi span { font-size: 28px; font-weight: bold; color: #1e293b; }

.sections { display: grid; grid-template-columns: 2fr 1fr; gap: 25px; }
.box { background: white; border-radius: 10px; padding: 22px; box-shadow: 0 6px 16px rgba(0,0,0,.08); }
.box h3 { margin-bottom: 15px; font-size: 18px; color: #1e293b; }

table { width: 100%; border-collapse: collapse; font-size: 14px; }
table th, table td { padding: 10px; border-bottom: 1px solid #e5e7eb; text-align: left; }
table th { background: #f9fafb; font-weight: 600; }
.status { padding: 4px 8px; border-radius: 5px; color: white; font-size:12px; }

.status-ativo { background: #10b981; }
.status-pendente { background: #f59e0b; }
.status-inativo { background: #ef4444; }

.quick-actions a { display: block; padding: 12px; border-radius: 6px; margin-bottom: 10px; text-decoration: none; color: #1e293b; background: #f9fafb; border: 1px solid #e5e7eb; transition: all .3s; }
.quick-actions a:hover { background: #2563eb; color: white; border-color: #2563eb; }

@media(max-width: 900px) { .sections { grid-template-columns: 1fr; } }

.chart-container { background: #fff; padding:20px; border-radius:10px; box-shadow:0 6px 16px rgba(0,0,0,.08); margin-bottom:35px; }
</style>

<div class="dash-title">
    <h2>📊 Painel Administrativo</h2>
    <p>Bem-vindo, <strong><?= esc(session()->get('nome')) ?></strong>. Aqui está a visão geral do sistema.</p>
</div>

<!-- GRÁFICO DE KPIs -->
<div class="chart-container">
    <canvas id="kpiChart" height="100"></canvas>
</div>

<div class="kpis">
    <div class="kpi" onclick="window.location='/usuarios'"><h4>👥 Total de Usuários</h4><span><?= $totalUsuarios ?></span></div>
    <div class="kpi" onclick="window.location='/usuarios'"><h4>🎓 Alunos</h4><span><?= $totalAlunos ?></span></div>
    <div class="kpi" onclick="window.location='/cursos'"><h4>📚 Cursos Ativos</h4><span><?= $totalCursos ?></span></div>
    <div class="kpi" onclick="window.location='/turmas'"><h4>🏫 Turmas</h4><span><?= $totalTurmas ?></span></div>
    <div class="kpi" onclick="window.location='/matriculas'"><h4>📝 Matrículas</h4><span><?= $totalMatriculas ?></span></div>
</div>

<div class="sections">
<div class="box">
    <h3>🕒 Últimas Atividades</h3>
    <table>
        <thead>
            <tr>
                <th>Data</th>
                <th>Usuário</th>
                <th>Ação</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php if(!empty($ultimasAtividades)): ?>
                <?php foreach($ultimasAtividades as $atividade): ?>
                    <tr>
                        <td><?= date('d/m/Y H:i', strtotime($atividade['created_at'])) ?></td>
                        <td><?= esc($atividade['usuario']) ?></td>
                        <td><?= esc($atividade['acao']) ?></td>
                        <td>
                            <?php
                                $statusClass = match($atividade['status']) {
                                    'ativo' => 'status-ativo',
                                    'pendente' => 'status-pendente',
                                    'inativo' => 'status-inativo',
                                    default => 'status-pendente'
                                };
                            ?>
                            <span class="status <?= $statusClass ?>"><?= ucfirst($atividade['status']) ?></span>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="4" style="text-align:center;">Nenhuma atividade registrada.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
    <p style="margin-top:10px; color:#6b7280; font-size:13px;">*(Logs automáticos serão adicionados futuramente)*</p>
</div>


    <div class="box">
        <h3>⚡ Ações Rápidas</h3>
        <div class="quick-actions">
            <a href="/usuarios">➕ Novo Usuário</a>
            <a href="/cursos">➕ Novo Curso</a>
            <a href="/turmas">➕ Nova Turma</a>
            <a href="/matriculas">➕ Nova Matrícula</a>
            <a href="/agenda">📅 Nova Atividade</a>
        </div>
    </div>

</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('kpiChart').getContext('2d');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: ['Usuários', 'Alunos', 'Cursos', 'Turmas', 'Matrículas'],
        datasets: [{
            label: 'Totais',
            data: [<?= $totalUsuarios ?>, <?= $totalAlunos ?>, <?= $totalCursos ?>, <?= $totalTurmas ?>, <?= $totalMatriculas ?>],
            backgroundColor: ['#2563eb','#10b981','#f59e0b','#ef4444','#8b5cf6']
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: {
            y: { beginAtZero: true }
        }
    }
});
</script>

<?= $this->endSection() ?>
