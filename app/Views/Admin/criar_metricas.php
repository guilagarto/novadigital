<div style="max-width: 700px; margin: 0 auto; background: #fff; padding: 30px; border-radius: 8px; border: 1px solid #e2e8f0; box-shadow: 0 4px 6px rgba(0,0,0,0.02);">
    <h2 style="color: var(--admin-topo); margin-bottom: 5px;">➕ Inserir Métricas de Performance</h2>
    <p style="color: #64748b; font-size: 14px; margin-bottom: 25px;">Lance os dados operacionais do período para alimentar os relatórios de BI automaticamente.</p>

    <form action="<?= $url_base ?>admin/metricas/salvar" method="POST" style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
        
        <!-- Campo Projeto Dinâmico -->
        <div style="grid-column: span 2;">
            <label style="display: block; font-size: 14px; font-weight: 600; margin-bottom: 6px; color: var(--admin-texto);">Selecione o Projeto Relacionado</label>
            <select name="projeto_id" required style="width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 4px; font-size: 14px; background: #fff;">
                <option value="">-- Escolha um projeto cadastrado --</option>
                <?php foreach ($projetos as $proj): ?>
                    <option value="<?= $proj['id'] ?>"><?= htmlspecialchars($proj['nome']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div>
            <label style="display: block; font-size: 14px; font-weight: 600; margin-bottom: 6px; color: var(--admin-texto);">Data de Registro</label>
            <input type="date" name="data_registro" required value="<?= date('Y-m-d') ?>" style="width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 4px; font-size: 14px;">
        </div>

        <div>
            <label style="display: block; font-size: 14px; font-weight: 600; margin-bottom: 6px; color: var(--admin-texto);">Total de Visitantes (Tráfego)</label>
            <input type="number" name="visitantes" required min="0" placeholder="Ex: 5000" style="width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 4px; font-size: 14px;">
        </div>

        <div>
            <label style="display: block; font-size: 14px; font-weight: 600; margin-bottom: 6px; color: var(--admin-texto);">Leads Gerados</label>
            <input type="number" name="leads" required min="0" placeholder="Ex: 400" style="width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 4px; font-size: 14px;">
        </div>

        <div>
            <label style="display: block; font-size: 14px; font-weight: 600; margin-bottom: 6px; color: var(--admin-texto);">Novos Clientes Convertidos</label>
            <input type="number" name="clientes" required min="0" placeholder="Ex: 20" style="width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 4px; font-size: 14px;">
        </div>

        <div>
            <label style="display: block; font-size: 14px; font-weight: 600; margin-bottom: 6px; color: var(--admin-texto);">Investimento em Anúncios (R$)</label>
            <input type="number" step="0.01" name="investido_anuncios" required placeholder="0.00" style="width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 4px; font-size: 14px;">
        </div>

        <div>
            <label style="display: block; font-size: 14px; font-weight: 600; margin-bottom: 6px; color: var(--admin-texto);">Faturamento Bruto Gerado (R$)</label>
            <input type="number" step="0.01" name="faturamento" required placeholder="0.00" style="width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 4px; font-size: 14px;">
        </div>

        <!-- Botões de Ação -->
        <div style="grid-column: span 2; display: flex; justify-content: flex-end; gap: 15px; margin-top: 10px;">
            <a href="<?= $url_base ?>admin/metricas" style="background: #e2e8f0; color: #475569; text-decoration: none; padding: 12px 24px; border-radius: 4px; font-weight: bold; font-size: 14px;">Cancelar</a>
            <button type="submit" style="background: #10b981; color: white; border: none; padding: 12px 24px; border-radius: 4px; font-weight: bold; font-size: 14px; cursor: pointer;">Salvar Métricas</button>
        </div>
    </form>
</div>
