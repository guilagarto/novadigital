<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title ?? 'Painel Admin | 80u80'); ?></title>
    <style>
        :root {
            --admin-topo: #0f172a;
            --admin-sidebar: #1e293b;
            --admin-bg: #f1f5f9;
            --admin-azul: #3b82f6;
            --admin-texto: #334155;
            --dourado: #d4af37;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', sans-serif; }
        body { background: var(--admin-bg); color: var(--admin-texto); display: flex; min-height: 100vh; }
        
        /* Sidebar Lateral */
        .sidebar { width: 260px; background: var(--admin-sidebar); color: #fff; display: flex; flex-direction: column; }
        .sidebar-brand { padding: 24px; font-size: 22px; font-weight: bold; border-bottom: 1px solid #334155; text-align: center; }
        .sidebar-brand span { color: var(--dourado); }
        .sidebar-menu { list-style: none; padding: 20px 0; flex: 1; }
        .sidebar-menu a { display: block; padding: 12px 24px; color: #94a3b8; text-decoration: none; font-size: 15px; transition: all 0.3s; }
        .sidebar-menu a:hover, .sidebar-menu a.active { background: #334155; color: #fff; border-left: 4px solid var(--dourado); }
        
        /* Conteúdo Principal */
        .main-content { flex: 1; display: flex; flex-direction: column; }
        .top-navbar { background: var(--admin-topo); color: #fff; height: 70px; display: flex; justify-content: space-between; align-items: center; padding: 0 30px; box-shadow: 0 2px 4px rgba(0,0,0,0.05); }
        .user-info { font-size: 14px; display: flex; align-items: center; gap: 15px; }
        .btn-logout { background: #ef4444; color: white; text-decoration: none; padding: 5px 12px; border-radius: 4px; font-weight: bold; font-size: 13px; }
        
        /* Área das Views Internas */
        .page-body { padding: 40px; max-width: 1300px; width: 100%; margin: 0 auto; }
        
        /* Componentes de Estatísticas */
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 25px; margin-bottom: 40px; }
        .stat-card { background: #fff; border: 1px solid #e2e8f0; padding: 25px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.02); }
        .stat-card h4 { color: #64748b; font-size: 14px; text-transform: uppercase; margin-bottom: 10px; }
        .stat-card .value { font-size: 28px; font-weight: bold; color: var(--admin-topo); }
    </style>
</head>
<body>

    <!-- Menu Lateral Privado -->
    <aside class="sidebar">
        <div class="sidebar-brand">80u80<span>.</span>Admin</div>
        <ul class="sidebar-menu">
            <li><a href="<?= $url_base ?>admin" class="active">📊 Dashboard</a></li>
            <li><a href="<?= $url_base ?>admin/projetos">📁 Gerir Projetos</a></li>
            <li><a href="<?= $url_base ?>admin/metricas">📈 Métricas</a></li>
            <li><a href="<?= $url_base ?>admin/leads">🎯 CRM Leads</a></li>
            <li><a href="<?= $url_base ?>admin/blog">📝 Postagens</a></li>
        </ul>
    </aside>

    <!-- Estrutura de Topo e Corpo Dinâmico -->
    <div class="main-content">
        <nav class="top-navbar">
            <h3>Painel de Controle</h3>
            <div class="user-info">
                <span>Olá, <strong><?= htmlspecialchars($_SESSION['user_name'] ?? 'Gestor') ?></strong></span>
                <a href="<?= $url_base ?>logout" class="btn-logout">Sair</a>
            </div>
        </nav>

        <main class="page-body">
            <!-- 🎛️ Injeta o arquivo HTML específico enviado pelo Controller -->
            <?php if (isset($content)) { require_once $content; } ?>
        </main>
    </div>

</body>
</html>
