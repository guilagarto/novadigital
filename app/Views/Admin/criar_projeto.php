<div style="max-width: 800px; margin: 0 auto; background: #fff; padding: 30px; border-radius: 8px; border: 1px solid #e2e8f0; box-shadow: 0 4px 6px rgba(0,0,0,0.02);">
    <h2 style="color: var(--admin-topo); margin-bottom: 5px;">➕ Cadastrar Novo Contrato Corporativo</h2>
    <p style="color: #64748b; font-size: 14px; margin-bottom: 25px;">Insira as especificações comerciais e prazos do projeto para inclusão no escopo do BI.</p>

    <!-- FORMULÁRIO SEGURO COM PARÂMETROS ABSOLUTOS -->
    <form action="<?= $url_base ?>admin/projetos/salvar" method="POST" style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
        
        <div style="grid-column: span 2;">
            <label style="display: block; font-size: 14px; font-weight: 600; margin-bottom: 6px; color: var(--admin-texto);">Nome do Projeto / Campanha</label>
            <input type="text" name="nome" required placeholder="Ex: Desenvolvimento de E-commerce ou Tráfego Pago" style="width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 4px; font-size: 14px;">
        </div>

        <div>
            <label style="display: block; font-size: 14px; font-weight: 600; margin-bottom: 6px; color: var(--admin-texto);">Nome do Cliente</label>
            <input type="text" name="cliente" required placeholder="Ex: Lojas Alfa ou Clínica Sorriso" style="width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 4px; font-size: 14px;">
        </div>

        <div>
            <label style="display: block; font-size: 14px; font-weight: 600; margin-bottom: 6px; color: var(--admin-texto);">Status Inicial</label>
            <select name="status" required style="width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 4px; font-size: 14px; background: #fff;">
                <option value="Planejamento">Planejamento</option>
                <option value="Em Desenvolvimento">Em Desenvolvimento</option>
                <option value="Concluído">Concluído</option>
                <option value="Pausado">Pausado</option>
            </select>
        </div>

        <div>
            <label style="display: block; font-size: 14px; font-weight: 600; margin-bottom: 6px; color: var(--admin-texto);">Valor Total do Contrato (R$)</label>
            <input type="number" step="0.01" min="0" name="valor_contrato" required placeholder="0.00" style="width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 4px; font-size: 14px;">
        </div>

        <div>
            <label style="display: block; font-size: 14px; font-weight: 600; margin-bottom: 6px; color: var(--admin-texto);">Valor Já Recebido (R$)</label>
            <input type="number" step="0.01" min="0" name="valor_recebido" required placeholder="0.00" style="width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 4px; font-size: 14px;">
        </div>

        <div>
            <label style="display: block; font-size: 14px; font-weight: 600; margin-bottom: 6px; color: var(--admin-texto);">Quantidade de Parcelas</label>
            <input type="number" min="1" name="parcelas" value="1" required style="width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 4px; font-size: 14px;">
        </div>

        <div>
            <label style="display: block; font-size: 14px; font-weight: 600; margin-bottom: 6px; color: var(--admin-texto);">Data de Início</label>
            <input type="date" name="data_inicio" style="width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 4px; font-size: 14px;">
        </div>

        <div>
            <label style="display: block; font-size: 14px; font-weight: 600; margin-bottom: 6px; color: var(--admin-texto);">Prazo Final (Previsão)</label>
            <input type="date" name="prazo_final" style="width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 4px; font-size: 14px;">
        </div>

        <div>
            <label style="display: block; font-size: 14px; font-weight: 600; margin-bottom: 6px; color: var(--admin-texto);">Data Real de Entrega (Se houver)</label>
            <input type="date" name="data_entrega" style="width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 4px; font-size: 14px;">
        </div>

        <!-- Botões de Ação -->
        <div style="grid-column: span 2; display: flex; justify-content: flex-end; gap: 15px; margin-top: 15px; border-top: 1px solid #f1f5f9; padding-top: 20px;">
            <a href="<?= $url_base ?>admin/projetos" style="background: #e2e8f0; color: #475569; text-decoration: none; padding: 12px 24px; border-radius: 4px; font-weight: bold; font-size: 14px;">Cancelar</a>
            <button type="submit" style="background: var(--admin-azul); color: white; border: none; padding: 12px 24px; border-radius: 4px; font-weight: bold; font-size: 14px; cursor: pointer;">Cadastrar Projeto</button>
        </div>
    </form>
</div>
