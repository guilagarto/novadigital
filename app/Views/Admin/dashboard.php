<div style="margin-bottom: 30px;">
    <h2>Bem-vindo à Central de Inteligência</h2>
    <p style="color: #64748b; font-size: 14px;">Métricas consolidadas em tempo real. Última leitura síncrona: às <?= $atualizado_em ?>.</p>
</div>

<!-- Grid de Métricas Principais puxadas do Banco via Service -->
<div class="stats-grid">
    <div class="stat-card" style="border-top: 4px solid var(--admin-azul);">
        <h4>📁 Contratos / Projetos</h4>
        <div class="value"><?= $total_projetos ?></div>
    </div>

    <div class="stat-card" style="border-top: 4px solid #10b981;">
        <h4>🎯 Leads Comerciais</h4>
        <div class="value"><?= $total_leads ?></div>
    </div>

    <div class="stat-card" style="border-top: 4px solid var(--dourado);">
        <h4>📝 Artigos Publicados</h4>
        <div class="value"><?= $total_blog ?></div>
    </div>
</div>

<!-- Espaço reservado para o CRUD ou Gráficos futuros -->
<div style="background: #fff; padding: 30px; border-radius: 8px; border: 1px solid #e2e8f0; min-height: 250px; display: flex; justify-content: center; align-items: center; color: #94a3b8;">
    <div style="text-align: center;">
        <p style="font-size: 18px; font-weight: 500; margin-bottom: 5px; color: #64748b;">Área de Trabalho Principal</p>
        <p style="font-size: 14px;">Utilize o menu lateral para gerenciar as rotas completas de listagem, criação e remoção de registros.</p>
    </div>
</div>
