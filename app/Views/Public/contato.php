<div style="max-width: 600px; margin: 0 auto; background: #fff; padding: 40px; border-radius: 8px; border: 1px solid #e2e8f0; box-shadow: 0 4px 6px rgba(0,0,0,0.02);">
    <div style="text-align: center; margin-bottom: 30px;">
        <h2 style="color: var(--azul-metalico); margin-bottom: 5px;">Fale Conosco</h2>
        <p style="color: var(--cinza-texto); font-size: 14px;">Preencha os campos abaixo e nosso time comercial fará um diagnóstico gratuito.</p>
    </div>

    <!-- Formulário apontando via POST usando a constante absoluta da URL -->
       <?php if (isset($_GET['sucesso'])): ?>
        <div style="background: #dcfce7; color: #15803d; padding: 15px; border-radius: 4px; font-size: 14px; margin-bottom: 20px; border: 1px solid #bbf7d0; text-align: center; font-weight: bold;">
            🚀 Mensagem enviada com sucesso! Nosso time fará um diagnóstico em breve.
        </div>
    <?php endif; ?>

    <form action="<?= $url_base ?>contato/enviar" method="POST" style="display: flex; flex-direction: column; gap: 20px;">
        <div>
            <label style="display: block; font-size: 14px; font-weight: 600; margin-bottom: 6px; color: var(--preto);">Seu Nome Completo</label>
            <input type="text" name="nome" required placeholder="Ex: Guilherme Silva" style="width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 4px; font-size: 14px;">
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
            <div>
                <label style="display: block; font-size: 14px; font-weight: 600; margin-bottom: 6px; color: var(--preto);">E-mail Corporativo</label>
                <input type="email" name="email" required placeholder="Ex: nome@empresa.com" style="width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 4px; font-size: 14px;">
            </div>
            <div>
                <label style="display: block; font-size: 14px; font-weight: 600; margin-bottom: 6px; color: var(--preto);">Telefone / WhatsApp</label>
                <input type="tel" name="telefone" required placeholder="Ex: (11) 99999-9999" style="width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 4px; font-size: 14px;">
            </div>
        </div>

        <div>
            <label style="display: block; font-size: 14px; font-weight: 600; margin-bottom: 6px; color: var(--preto);">Como podemos te ajudar?</label>
            <textarea name="mensagem" required rows="4" placeholder="Descreva brevemente o escopo do seu projeto ou necessidade..." style="width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 4px; font-size: 14px; resize: vertical;"></textarea>
        </div>

        <button type="submit" style="background: var(--azul-metalico); color: white; border: none; padding: 12px 20px; border-radius: 4px; font-weight: bold; font-size: 15px; cursor: pointer; transition: background 0.2s; text-align: center;">
            Enviar Mensagem &rarr;
        </button>
    </form>
</div>
