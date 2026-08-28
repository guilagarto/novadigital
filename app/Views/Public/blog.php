<div style="margin-bottom: 40px; text-align: center;">
    <h1 style="font-size: 32px; color: var(--azul-metalico); margin-bottom: 10px;">Blog de Inteligência Digital</h1>
    <p style="color: var(--cinza-texto); font-size: 16px; max-width: 600px; margin: 0 auto;">Acompanhe artigos exclusivos sobre engenharia web, cultura de BI, métricas e estratégias de tráfego.</p>
</div>

<div class="card-grid">
    <?php if (empty($posts)): ?>
        <p style="text-align: center; color: #94a3b8; grid-column: span 3; padding: 40px;">Nenhum artigo publicado no momento.</p>
    <?php else: ?>
        <?php foreach ($posts as $post): ?>
            <div class="card" style="display: flex; flex-direction: column; justify-content: space-between;">
                <div>
                    <span style="font-size: 11px; color: var(--dourado); font-weight: bold; text-transform: uppercase;">⚡ Artigo Técnico</span>
                    <h3 style="color: var(--azul-metalico); margin: 10px 0 12px 0; font-size: 18px; line-height: 1.4;"><?= htmlspecialchars($post['titulo'] ?? $post['title']) ?></h3>
                    <p style="color: var(--cinza-texto); font-size: 14px; margin-bottom: 15px;">
                        <?= htmlspecialchars(mb_strimwidth(strip_tags($post['conteudo'] ?? $post['content']), 0, 130, '...')) ?>
                    </p>
                </div>
                <div style="display: flex; justify-content: space-between; align-items: center; border-top: 1px solid #f1f5f9; padding-top: 12px; margin-top: 10px;">
                    <span style="font-size: 12px; color: #94a3b8;"><?= date('d/m/Y', strtotime($post['created_at'])) ?></span>
                    <a href="<?= $url_base ?>blog/artigo?id=<?= $post['id'] ?>" style="color: var(--azul-metalico); text-decoration: none; font-weight: bold; font-size: 14px;">Ler Mais &rarr;</a>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>
