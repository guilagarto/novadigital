<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
    <div>
        <h2>📊 Métricas Operacionais e BI</h2>
        <p style="color: #64748b; font-size: 14px;">Monitoramento de performance de tráfego, conversões e retorno financeiro.</p>
    </div>
    <a href="<?= $url_base ?>admin/metricas/criar" style="background: var(--admin-azul); color: white; text-decoration: none; padding: 10px 20px; border-radius: 4px; font-weight: bold; font-size: 14px;">+ Inserir Métricas</a>
</div>

<!-- 🔥 SEÇÃO DE GRÁFICOS DINÂMICOS -->
<?php if (!empty($metricas)): ?>
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 25px; margin-bottom: 40px;">
        <div style="background: #fff; padding: 20px; border-radius: 8px; border: 1px solid #e2e8f0; box-shadow: 0 4px 6px rgba(0,0,0,0.02);">
            <h4 style="color: #475569; margin-bottom: 15px;">Faturamento vs. Investimento em Anúncios</h4>
            <div style="position: relative; width: 100%; height: 250px;">
                <canvas id="chartFinanceiro"></canvas>
            </div>
        </div>
        <div style="background: #fff; padding: 20px; border-radius: 8px; border: 1px solid #e2e8f0; box-shadow: 0 4px 6px rgba(0,0,0,0.02);">
            <h4 style="color: #475569; margin-bottom: 15px;">Volume de Tráfego e Geração de Leads</h4>
            <div style="position: relative; width: 100%; height: 250px;">
                <canvas id="chartFunil"></canvas>
            </div>
        </div>
    </div>
<?php endif; ?>

<!-- Tabela de BI responsiva -->
<div style="background: #fff; border-radius: 8px; border: 1px solid #e2e8f0; overflow: hidden; box-shadow: 0 4px 6px rgba(0,0,0,0.02);">
    <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 14px;">
        <thead>
            <tr style="background: #f8fafc; border-bottom: 2px solid #e2e8f0; color: #475569;">
                <th style="padding: 15px;">Projeto</th>
                <th style="padding: 15px;">Data Registro</th>
                <th style="padding: 15px; text-align: right;">Visitantes</th>
                <th style="padding: 15px; text-align: right;">Leads (Conv.)</th>
                <th style="padding: 15px; text-align: right;">Clientes</th>
                <th style="padding: 15px; text-align: right;">Investido</th>
                <th style="padding: 15px; text-align: right;">Faturamento</th>
                <th style="padding: 15px; text-align: right;">Lucro Líquido</th>
                <th style="padding: 15px; text-align: center;">ROI</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($metricas)): ?>
                <tr>
                    <td colspan="9" style="padding: 30px; text-align: center; color: #94a3b8;">Nenhum registro de métrica encontrado no banco de dados.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($metricas as $item): ?>
                    <tr style="border-bottom: 1px solid #f1f5f9; transition: background 0.2s;" onmouseover="this.style.background='#f8fafc'" onmouseout="this.style.background='transparent'">
                        <td style="padding: 15px; font-weight: 600; color: #1e293b;"><?= htmlspecialchars($item['projeto_nome']) ?></td>
                        <td style="padding: 15px; color: #64748b;"><?= date('d/m/Y', strtotime($item['data_registro'])) ?></td>
                        <td style="padding: 15px; text-align: right; font-weight: 500;"><?= number_format($item['visitantes'], 0, ',', '.') ?></td>
                        <td style="padding: 15px; text-align: right; color: #334155;">
                            <?= $item['leads'] ?> 
                            <span style="font-size: 11px; color: #64748b; display: block;">(<?= number_format($item['taxa_conversao'], 1, ',', '.') ?>%)</span>
                        </td>
                        <td style="padding: 15px; text-align: right; font-weight: 500;"><?= $item['clientes'] ?></td>
                        <td style="padding: 15px; text-align: right; color: #94a3b8;">R$ <?= number_format($item['investido_anuncios'], 2, ',', '.') ?></td>
                        <td style="padding: 15px; text-align: right; color: #10b981; font-weight: 600;">R$ <?= number_format($item['faturamento'], 2, ',', '.') ?></td>
                        <td style="padding: 15px; text-align: right; font-weight: 600; color: <?= $item['lucro_liquido'] >= 0 ? '#16a34a' : '#dc2626' ?>;">
                            R$ <?= number_format($item['lucro_liquido'], 2, ',', '.') ?>
                        </td>
                        <td style="padding: 15px; text-align: center;">
                            <span style="padding: 4px 8px; border-radius: 4px; font-size: 12px; font-weight: bold; background: <?= $item['roi'] >= 0 ? '#dcfce7' : '#fee2e2' ?>; color: <?= $item['roi'] >= 0 ? '#15803d' : '#991b1b' ?>;">
                                <?= number_format($item['roi'], 0, ',', '.') ?>%
                            </span>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<!-- 📦 CDN ALTERNATIVA DA CLOUDFLARE -->
<script src="https://cloudflare.com"></script>
<script>
document.addEventListener("DOMContentLoaded", function() {
    <?php if (!empty($metricas)): 
        $cronologico = array_reverse($metricas);
        $labels = []; $faturamentos = []; $investimentos = []; $visitantes = []; $leads = [];
        foreach ($cronologico as $c) {
            $labels[] = date('d/m', strtotime($c['data_registro'])) . ' (' . mb_substr($c['projeto_nome'], 0, 8) . '...)';
            $faturamentos[] = (float)$c['faturamento'];
            $investimentos[] = (float)$c['investido_anuncios'];
            $visitantes[] = (int)$c['visitantes'];
            $leads[] = (int)$c['leads'];
        }
    ?>
        var ctxFinanceiro = document.getElementById('chartFinanceiro');
        if (ctxFinanceiro) {
            new Chart(ctxFinanceiro, {
                type: 'bar',
                data: {
                    labels: <?= json_encode($labels) ?>,
                    datasets: [
                        { label: 'Faturamento (R$)', data: <?= json_encode($faturamentos) ?>, backgroundColor: '#10b981' },
                        { label: 'Investimento (R$)', data: <?= json_encode($investimentos) ?>, backgroundColor: '#ef4444' }
                    ]
                },
                options: { responsive: true, maintainAspectRatio: false, scales: { y: { beginAtZero: true } } }
            });
        }

        var ctxFunil = document.getElementById('chartFunil');
        if (ctxFunil) {
            new Chart(ctxFunil, {
                type: 'line',
                data: {
                    labels: <?= json_encode($labels) ?>,
                    datasets: [
                        { label: 'Visitantes', data: <?= json_encode($visitantes) ?>, borderColor: '#3b82f6', backgroundColor: 'transparent', tension: 0.2 },
                        { label: 'Leads', data: <?= json_encode($leads) ?>, borderColor: '#f59e0b', backgroundColor: 'transparent', tension: 0.2 }
                    ]
                },
                options: { responsive: true, maintainAspectRatio: false, scales: { y: { beginAtZero: true } } }
            });
        }
    <?php endif; ?>
});
</script>
