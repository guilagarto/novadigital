<?php

namespace App\NovaDigital\Middleware;

class AuthMiddleware
{
    /**
     * Valida se a sessão do usuário está ativa no navegador
     */
    public static function handle(): void
    {
        // Inicia a sessão caso ela ainda não tenha sido aberta pelo PHP
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Se a variável de controle do admin não existir na sessão, barra o acesso
        if (!isset($_SESSION['user_logged']) || $_SESSION['user_logged'] !== true) {
            // Usa a constante global URL_BASE para o redirecionamento nunca quebrar
            header("Location: " . URL_BASE . "login");
            exit;
        }
    }
}
