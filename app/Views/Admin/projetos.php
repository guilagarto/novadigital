<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
    <div>
        <h2>📁 Gestão de Contratos e Projetos</h2>
        <p style="color: #64748b; font-size: 14px;">Acompanhamento financeiro de contratos corporativos e performance de BI por conta.</p>
    </div>
    <a href="<?= $url_base ?>admin/projetos/criar" style="background: var(--admin-azul); color: white; text-decoration: none; padding: 10px 20px; border-radius: 4px; font-weight: bold; font-size: 14px;">+ Novo Contrato</a>
</div>

<!-- 🔥 SEÇÃO CENTRAL DE FILTRO DE PERFORMANCE GRÁFICA -->
<div style="background: #fff; padding: 20px; border-radius: 8px; border: 1px solid #e2e8f0; margin-bottom: 30px; box-shadow: 0 4px 6px rgba(0,0,0,0.01);">
    <form method="GET" action="<?= $url_base ?>admin/projetos" style="display: flex; align-items: center; gap: 15px;">
        <label style="font-weight: 600; font-size: 14px; color: var(--admin-texto);">Filtrar Gráficos por Projeto:</label>
        <select name="projeto_id" onchange="this.form.submit()" style="padding: 8px 15px; border: 1px solid #cbd5e1; border-radius: 4px; min-width: 250px; background: #fff; font-size: 14px;">
            <option value="">-- Nenhum projeto selecionado --</option>
            <?php foreach ($projetos as $p): ?>
                <option value="<?= $p['id'] ?>" <?= $projeto_selecionado == $p['id'] ? 'selected' : '' ?>><?= htmlspecialchars($p['nome']) ?> (<?= htmlspecialchars($p['cliente']) ?>)</option>
            <?php endforeach; ?>
        </select>
        <?php if ($projeto_selecionado): ?>
            <a href="<?= $url_base ?>admin/projetos" style="font-size: 13px; color: #ef4444; text-decoration: none;">Limpar Filtro</a>
        <?php endif; ?>
    </form>

    <!-- Exibição do Gráfico Filtrado Único -->
    <?php if ($projeto_selecionado && !empty($metricas_filtradas)): ?>
        <div style="margin-top: 25px; border-top: 1px solid #f1f5f9; padding-top: 20px;">
            <h4 style="color: var(--azul-metalico); margin-bottom: 15px;">Evolução Histórica de ROI e Faturamento Comercial</h4>
            <div style="position: relative; width: 100%; height: 280px;">
                <canvas id="chartProjetoExclusivo"></canvas>
            </div>
        </div>
    <?php elseif ($projeto_selecionado): ?>
        <p style="margin-top: 20px; color: #94a3b8; font-size: 13px; text-align: center;">Este projeto ainda não possui histórico de métricas operacionais lançadas para gerar gráficos.</p>
    <?php endif; ?>
</div>

<!-- TABELA DE CONTRATOS REAIS DO BANCO -->
<div style="background: #fff; border-radius: 8px; border: 1px solid #e2e8f0; overflow: hidden; box-shadow: 0 4px 6px rgba(0,0,0,0.02);">
    <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 14px;">
        <thead>
            <tr style="background: #f8fafc; border-bottom: 2px solid #e2e8f0; color: #475569;">
                <th style="padding: 15px;">Nome do Projeto</th>
                <th style="padding: 15px;">Cliente</th>
                <th style="padding: 15px; text-align: right;">Valor Contrato</th>
                <th style="padding: 15px; text-align: right;">Valor Recebido</th>
                <th style="padding: 15px; text-align: center;">Parcelas</th>
                <th style="padding: 15px; text-align: center;">Status</th>
                <th style="padding: 15px; text-align: center;">Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($projetos)): ?>
                <tr>
                    <td colspan="7" style="padding: 30px; text-align: center; color: #94a3b8;">Nenhum contrato cadastrado no banco de dados.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($projetos as $proj): ?>
                    <tr style="border-bottom: 1px solid #f1f5f9; transition: background 0.2s;" onmouseover="this.style.background='#f8fafc'" onmouseout="this.style.background='transparent'">
                        <td style="padding: 15px; font-weight: 600; color: #1e293b;"><?= htmlspecialchars($proj['nome']) ?></td>
                        <td style="padding: 15px; color: #64748b;"><?= htmlspecialchars($proj['cliente']) ?></td>
                        <td style="padding: 15px; text-align: right; font-weight: 500; color: #334155;">R$ <?= number_format($proj['valor_contrato'], 2, ',', '.') ?></td>
                        <td style="padding: 15px; text-align: right; color: #16a34a; font-weight: 500;">R$ <?= number_format($proj['valor_recebido'], 2, ',', '.') ?></td>
                        <td style="padding: 15px; text-align: center; color: #64748b;"><?= $proj['parcelas'] ?>x</td>
                        <td style="padding: 15px; text-align: center;">
                            <span style="padding: 3px 8px; border-radius: 4px; font-size: 12px; font-weight: bold; background: <?= $proj['status'] === 'Em Desenvolvimento' ? '#dcfce7' : '#fef9c3' ?>; color: <?= $proj['status'] === 'Em Desenvolvimento' ? '#15803d' : '#a16207' ?>;">
                                <?= htmlspecialchars($proj['status']) ?>
                            </span>
                        </td>
                        <td style="padding: 15px; text-align: center;">
                            <a href="<?= $url_base ?>admin/projetos/editar?id=<?= $proj['id'] ?>" style="color: var(--admin-azul); text-decoration: none; font-weight: bold; margin-right: 10px; font-size: 13px;">Editar</a>
                            <a href="<?= $url_base ?>admin/projetos/excluir?id=<?= $proj['id'] ?>" onclick="return confirm('Deseja realmente excluir este contrato?')" style="color: #ef4444; text-decoration: none; font-weight: bold; font-size: 13px;">Excluir</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<!-- Script ChartJS para o Gráfico Filtrado por Demanda -->
<!-- 📦 CARREGAMENTO DA CDN IMPEDINDO TRAVAMENTO DE ELEMENTOS -->
<script src="https://cloudflare.com"></script>
<script>
document.addEventListener("DOMContentLoaded", function() {
    <?php if ($projeto_selecionado && !empty($metricas_filtradas)): 
        $labelsProj = []; $faturamentoProj = []; $roiProj = [];
        foreach ($metricas_filtradas as $mf) {
            $labelsProj[] = date('d/m/Y', strtotime($mf['data_registro']));
            $faturamentoProj[] = (float)$mf['faturamento'];
            $roiProj[] = (float)$mf['roi'];
        }
    ?>
        var ctxProjeto = document.getElementById('chartProjetoExclusivo');
        if (ctxProjeto) {
            new Chart(ctxProjeto, {
                type: 'line',
                data: {
                    labels: <?= json_encode($labelsProj) ?>,
                    datasets: [
                        { 
                            label: 'Faturamento Histórico (R$)', 
                            data: <?= json_encode($faturamentoProj) ?>, 
                            borderColor: '#10b981', 
                            backgroundColor: 'rgba(16, 185, 129, 0.05)', 
                            fill: true, 
                            yAxisID: 'y',
                            tension: 0.2
                        },
                        { 
                            label: 'Desempenho ROI (%)', 
                            data: <?= json_encode($roiProj) ?>, 
                            borderColor: '#d4af37', 
                            fill: false, 
                            yAxisID: 'y1',
                            tension: 0.2
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: { 
                            type: 'linear', 
                            display: true, 
                            position: 'left', 
                            title: { display: true, text: 'Faturamento (R$)' } 
                        },
                        y1: { 
                            type: 'linear', 
                            display: true, 
                            position: 'right', 
                            title: { display: true, text: 'ROI (%)' }, 
                            grid: { drawOnChartArea: false } 
                        }
                    }
                }
            });
        }
    <?php endif; ?>
});
</script>
