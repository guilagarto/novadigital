<?php

namespace App\NovaDigital\Core;

class Router
{
    private array $routes = [];

    /**
     * Registra uma rota do tipo GET
     */
    public function get(string $path, array $handler): void
    {
        $this->routes['GET'][$path] = $handler;
    }

    /**
     * Registra uma rota do tipo POST
     */
    public function post(string $path, array $handler): void
    {
        $this->routes['POST'][$path] = $handler;
    }

    /**
     * Limpa a URL atual removendo os caminhos do servidor local (XAMPP)
     */
    private function parseUri(): string
    {
        $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

        // Se estiver no localhost, remove os prefixos de subpasta (/novadigital/public ou /novadigital)
        if ($_SERVER['SERVER_NAME'] === 'localhost' || $_SERVER['SERVER_NAME'] === '127.0.0.1') {
            $uri = preg_replace('/^\/novadigital\/public/i', '', $uri);
            $uri = preg_replace('/^\/novadigital/i', '', $uri);
        }

        // Garante formatação com barra limpa no início e sem barras extras no fim (Ex: "/" ou "/sobre")
        return '/' . trim($uri, '/');
    }

    /**
     * Executa a rota correspondente à requisição atual
     */
    public function run(): void
    {
        $method = $_SERVER['REQUEST_METHOD'];
        $uri = $this->parseUri();

        // 1. Verifica se a rota existe no mapa para o método HTTP atual
        if (isset($this->routes[$method][$uri])) {
            [$controllerClass, $action] = $this->routes[$method][$uri];

            // 2. Segurança: Verifica se o Composer localizou a classe do Controller
            if (!class_exists($controllerClass)) {
                http_response_code(500);
                die("<h3>Erro Estrutural</h3>O Composer não encontrou a classe: <br><code>{$controllerClass}</code>");
            }

            // 3. Segurança: Verifica se o método/função existe dentro do Controller
            $controller = new $controllerClass();
            if (!method_exists($controller, $action)) {
                http_response_code(500);
                die("<h3>Erro de Método</h3>O método <code>public function {$action}()</code> não foi criado no controlador.");
            }

            // Executa dinamicamente a ação requisitada
            $controller->$action();
            return;
        }

        // Se a rota não existir no arquivo web.php, exibe o 404 limpo
        http_response_code(404);
        echo "<h3 style='font-family:sans-serif;text-align:center;margin-top:50px;'>Página Não Encontrada (404)</h3>";
        echo "<p style='font-family:sans-serif;text-align:center;color:#666;'>A rota <strong>" . htmlspecialchars($uri) . "</strong> não foi mapeada no sistema.</p>";
    }
}
