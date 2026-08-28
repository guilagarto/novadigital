<?php

namespace App\NovaDigital\Core;

class Controller
{
    /**
     * Renderiza uma view embutida dentro de um layout específico de forma independente.
     * 
     * @param string $view Caminho da view (Ex: 'Public/sobre' ou 'Admin/dashboard')
     * @param array $data Dados que serão passados para dentro da página HTML
     * @param string $layout Nome do arquivo de layout (Ex: 'main' ou 'admin')
     */
    protected function view(string $view, array $data = [], string $layout = 'main'): void
    {
        // 🚀 INJEÇÃO DINÂMICA CRUCIAL:
        // Garante que a variável $url_base esteja disponível em todas as páginas do sistema
        $data['url_base'] = URL_BASE;

        // Transforma as chaves do array de dados em variáveis limpas para o HTML
        extract($data);

        // Define a pasta base apontando direto para as Views
        $baseViewsDir = dirname(__DIR__) . '/Views/';
        
        // Monta os caminhos absolutos dos arquivos físicos no servidor
        $viewFile = $baseViewsDir . $view . '.php';
        $layoutFile = $baseViewsDir . 'layouts/' . $layout . '.php';

        // Validação de segurança: Verifica se o arquivo da página interna existe
        if (!file_exists($viewFile)) {
            http_response_code(500);
            die("<h3>Erro de View Não Encontrada</h3>O arquivo da página não existe neste caminho:<br><br><code style='background:#eee;padding:5px;display:block;'>{$viewFile}</code>");
        }

        // Criamos uma variável de controle para o arquivo de layout dar require nela internamente
        $content = $viewFile;

        // Se o arquivo de layout (main ou admin) existir, carrega ele com a view embutida
        if (file_exists($layoutFile)) {
            require_once $layoutFile;
        } else {
            // Caso o layout não exista por algum motivo, renderiza a página pura em segurança
            require_once $viewFile;
        }
    }
}
