<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title ?? '8ou80 | Nova Digital'); ?></title>
    
    <style>
        :root {
            --azul-metalico: #1e3a8a;
            --dourado: #d4af37;
            --preto: #111111;
            --branco: #ffffff;
            --cinza-claro: #f8fafc;
            --cinza-texto: #4a5568;
        }
        
        * { 
            box-sizing: border-box; 
            margin: 0; 
            padding: 0; 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
        }
        
        body { 
            background-color: var(--cinza-claro); 
            color: var(--preto); 
            line-height: 1.6; 
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        
        /* Menu de Navegação Premium */
        header { 
            background: var(--preto); 
            border-bottom: 2px solid var(--dourado); 
            position: sticky; 
            top: 0; 
            z-index: 1000; 
        }
        
        .nav-container { 
            max-width: 1100px; 
            margin: 0 auto; 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            padding: 20px; 
        }
        
        .logo { 
            font-size: 24px; 
            font-weight: bold; 
            color: var(--branco); 
            text-decoration: none; 
            letter-spacing: 1px; 
        }
        
        .logo span { 
            color: var(--dourado); 
        }
        
        nav { 
            display: flex; 
            gap: 20px; 
            align-items: center;
        }
        
        nav a { 
            color: var(--branco); 
            text-decoration: none; 
            font-size: 15px; 
            font-weight: 500; 
            transition: color 0.3s; 
        }
        
        nav a:hover { 
            color: var(--dourado); 
        }

        .btn-painel {
            border: 1px solid var(--dourado); 
            padding: 4px 12px; 
            border-radius: 4px; 
            color: var(--dourado); 
            font-weight: bold;
        }

        .btn-painel:hover {
            background: var(--dourado);
            color: var(--preto);
        }

        /* Área de Conteúdo Dinâmico */
        .container { 
            flex: 1;
            max-width: 1100px; 
            margin: 0 auto; 
            padding: 40px 20px; 
        }
        
        /* Rodapé em conformidade com Google AdSense */
        footer { 
            background: var(--preto); 
            color: #718096; 
            text-align: center; 
            padding: 40px 20px; 
            font-size: 14px; 
            border-top: 1px solid #222; 
        }
        
        .footer-links {
            margin-bottom: 20px; 
            display: flex; 
            justify-content: center; 
            gap: 25px; 
            flex-wrap: wrap;
        }
        
        .footer-links a {
            color: #a0aec0; 
            text-decoration: none; 
            font-size: 13px; 
            font-weight: 500; 
            transition: color 0.2s;
        }
        
        .footer-links a:hover {
            color: var(--dourado);
        }
        
        .copyright {
            color: #4a5568; 
            font-size: 12px; 
            letter-spacing: 0.5px;
        }

        /* Botão Flutuante do WhatsApp Blindado */
        .whatsapp-float {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background-color: #25d366;
            color: white;
            border-radius: 50%;
            width: 60px;
            height: 60px;
            display: flex;
            justify-content: center;
            align-items: center;
            box-shadow: 0 4px 10px rgba(0,0,0,0.3);
            text-decoration: none;
            z-index: 1000;
            transition: transform 0.3s;
        }

        .whatsapp-float:hover {
            transform: scale(1.1);
        }
        
        /* Ajustes Estritos para Celular */
        @media (max-width: 768px) {
            .nav-container { flex-direction: column; gap: 15px; text-align: center; }
            nav { flex-wrap: wrap; justify-content: center; gap: 12px; }
            nav a { font-size: 14px; }
        }
    </style>
</head>
<body>

    <header>
        <div class="nav-container">
            <!-- 🚀 LINKS BLINDADOS: Todos usam o prefixo absoluto $url_base -->
            <a href="<?= $url_base ?>/" class="logo">8ou80<span>.</span></a>
            <nav>
                <a href="<?= $url_base ?>/">Home</a>
                <a href="<?= $url_base ?>/solucoes">Soluções</a>
                <a href="<?= $url_base ?>/cases">Cases</a>
                <a href="<?= $url_base ?>/blog">Blog</a>
                <a href="<?= $url_base ?>/sobre">Sobre</a>
                <a href="<?= $url_base ?>/contato">Contato</a>
                <a href="<?= $url_base ?>/login" class="btn-painel">Painel &rarr;</a>
            </nav>
        </div>
    </header>

    <!-- 🎛️ INJEÇÃO DINÂMICA DA VIEW INTERNA -->
    <main class="container">
        <?php if (isset($content)) { require_once $content; } ?>
    </main>

    <footer>
        <div class="footer-links">
            <a href="<?= $url_base ?>/politica-de-privacidade">Política de Privacidade</a>
            <span style="color: #4a5568;">|</span>
            <a href="<?= $url_base ?>/termos-de-uso">Termos de Uso</a>
        </div>
        <div class="copyright">
            &copy; <?= date('Y'); ?> <strong style="color: #fff;">8ou80 Soluções Digitais</strong>. Todos os direitos reservados.
        </div>
    </footer>

    <!-- 🟢 BOTÃO DO WHATSAPP COM URL ABSOLUTA EXTERNA (Nunca quebra) -->
    <a href="https://wa.me" target="_blank" class="whatsapp-float">
        <svg viewBox="0 0 32 32" style="width:32px; height:32px; fill:white;">
            <path d="M16 2a14 14 0 0 0-12.1 21L2 29l8.2-2.1A14 14 0 1 0 16 2zm7.6 20c-.3.9-1.7 1.7-2.4 1.8-.6.1-1.3.2-3.8-.8a15.8 15.8 0 0 1-6.6-5.8c-1-1.3-1.6-3-1.6-4.7 0-2.4 1.2-3.5 1.7-4 .4-.4.9-.6 1.4-.6h.5c.4 0 .8 0 1.1.8.4.9 1.3 3.1 1.4 3.3.1.2.1.5 0 .7a3 3 0 0 1-.5.8c-.2.2-.4.5-.2.8a10.6 10.6 0 0 0 2.6 3.2 8.8 8.8 0 0 0 3.8 2.3c.4.2.6.2.9-.1.3-.3 1.2-1.4 1.5-1.9.3-.4.6-.4 1-.2.4.2 2.5 1.2 3 1.4s.7.3.8.5c.2.4.2 1.8-.2 2.6z"/>
        </svg>
    </a>

</body>
</html>
