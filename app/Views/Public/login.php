<div style="max-width: 400px; margin: 60px auto; background: #fff; padding: 30px; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); border: 1px solid #e2e8f0;">
    <h2 style="text-align: center; color: var(--azul-metalico); margin-bottom: 20px;">Acesso ao Sistema</h2>

    <!-- Exibe alertas caso o controller injete uma mensagem de erro -->
    <?php if (isset($erro)): ?>
        <div style="background: #fee2e2; color: #991b1b; padding: 10px; border-radius: 4px; font-size: 14px; margin-bottom: 15px; border: 1px solid #fca5a5;">
            <?= htmlspecialchars($erro) ?>
        </div>
    <?php endif; ?>

    <!-- 🚀 FORMULÁRIO SEGURO: Aponta dinamicamente via POST usando a constante absoluta -->
    <form action="<?= $url_base ?>login" method="POST" style="display: flex; flex-direction: column; gap: 15px;">
        <div>
            <label style="display: block; font-size: 14px; font-weight: 500; margin-bottom: 5px; color: var(--cinza-texto);">E-mail Corporativo</label>
            <input type="email" name="email" required style="width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 4px; font-size: 15px;">
        </div>

        <div>
            <label style="display: block; font-size: 14px; font-weight: 500; margin-bottom: 5px; color: var(--cinza-texto);">Senha de Acesso</label>
            <input type="password" name="password" required style="width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 4px; font-size: 15px;">
        </div>

        <button type="submit" style="background: var(--azul-metalico); color: #fff; border: none; padding: 12px; border-radius: 4px; font-weight: bold; font-size: 15px; cursor: pointer; transition: background 0.2s; margin-top: 5px;">
            Entrar no Painel
        </button>
    </form>
</div>
