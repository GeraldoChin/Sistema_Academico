<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title><?= $title ?? 'Admin Dashboard' ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: Arial, sans-serif; }
        html, body { height: 100%; background: #f4f6f9; }

        /* FLEX PARA EMPURRAR FOOTER */
        body {
            display: flex;
            flex-direction: column;
        }

        .page-wrapper {
            display: flex;
            flex: 1; /* ocupa todo o espaço entre header e footer */
        }

        /* HEADER FIXO */
        .header {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 60px;
            background: #1e293b;
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 20px;
            z-index: 1000;
        }

        /* SIDEBAR FIXO */
        .sidebar {
            position: fixed;
            top: 60px; /* abaixo do header */
            left: 0;
            width: 240px;
            height: calc(100vh - 60px);
            background: #111827;
            color: white;
            overflow-y: auto;
        }

        .sidebar a {
            display: block;
            padding: 12px 20px;
            color: #d1d5db;
            text-decoration: none;
        }

        .sidebar a:hover {
            background: #1f2937;
            color: white;
        }

        /* CONTEÚDO PRINCIPAL */
        .content {
            margin-left: 240px; /* espaço para sidebar */
            padding: 25px;
            width: calc(100% - 240px);
        }

        /* FOOTER SEMPRE NO FINAL */
        .footer {
            background: #e5e7eb;
            padding: 10px;
            text-align: center;
            font-size: 13px;
        }

        /* SCROLLBARS MAIS BONITAS OPCIONAL */
        .sidebar::-webkit-scrollbar {
            width: 6px;
        }
        .sidebar::-webkit-scrollbar-thumb {
            background: #4b5563;
            border-radius: 3px;
        }
    </style>
</head>
<body>

<!-- HEADER -->
<div class="header">
    <strong>Sistema de Gestão Acadêmica</strong>
    <div>
        <?= session()->get('nome') ?> | Admin |
        <a href="/logout" style="color:#93c5fd;">Sair</a>
    </div>
</div>

<!-- FLEX WRAPPER PARA CONTEÚDO + SIDEBAR -->
<div class="page-wrapper">

    <!-- SIDEBAR -->
    <div class="sidebar">
        <a href="/dashboard">Dashboard</a>
        <a href="/usuarios">Usuários</a>
        <a href="/cursos">Cursos</a>
        <a href="/turmas">Turmas</a>
        <a href="/matriculas">Matrículas</a>
        <a href="/agenda">Agenda</a>
        <a href="/alunos">Alunos</a>
        <a href="3">Professores</a>
    </div>

    <!-- MAIN CONTENT -->
    <div class="content">
        <?= $this->renderSection('content') ?>
    </div>

</div>

<!-- FOOTER -->
<div class="footer">
    © <?= date('Y') ?> Sistema de Gestão Acadêmica
</div>

</body>
</html>
