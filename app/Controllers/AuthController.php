<?php

namespace App\NovaDigital\Controllers;

use App\NovaDigital\Core\Controller;
use App\NovaDigital\Core\Database;
use PDO;

class AuthController extends Controller
{
    /**
     * Exibe o formulário de login
     */
    public function mostrarLogin(): void
    {
        if (session_status() === PHP_SESSION_NONE) session_start();
        
        // Se já estiver logado, joga direto pra dashboard se tentar entrar na tela de login
        if (isset($_SESSION['user_logged'])) {
            header("Location: " . URL_BASE . "/admin");
            exit;
        }

        $this->view('Public/login', ['title' => 'Acesso ao Painel | 8ou80'], 'main');
    }

    /**
     * Processa a autenticação do formulário (POST)
     */
    public function logar(): void
    {
        if (session_status() === PHP_SESSION_NONE) session_start();

        $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
        $password = filter_input(INPUT_POST, 'password', FILTER_DEFAULT);

        if (!$email || !$password) {
            $this->view('Public/login', ['erro' => 'Preencha todos os campos corretamente!'], 'main');
            return;
        }

        // Conecta ao banco de dados existente
        $db = Database::connect();
        
        // 🚨 ATENÇÃO: Ajuste os nomes 'usuarios', 'email' e 'senha' para bater com seu banco atual
        $stmt = $db->prepare("SELECT * FROM usuarios WHERE email = :email LIMIT 1");
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch();

        // Se o usuário existir e a senha bater (suporta password_hash nativo do PHP)
        if ($user && (password_verify($password, $user['senha']) || $password === $user['senha'])) {
            
            // Grava os dados na sessão segura do servidor
            $_SESSION['user_logged'] = true;
            $_SESSION['user_id']     = $user['id'];
            $_SESSION['user_name']   = $user['nome'] ?? 'Administrador';

            // Redireciona com sucesso para a Dashboard usando caminho absoluto
            header("Location: " . URL_BASE . "admin");
            exit;
        }

        // Se falhar, recarrega a tela exibindo mensagem de erro amigável
        $this->view('Public/login', ['erro' => 'E-mail ou senha incorretos!'], 'main');
    }

    /**
     * Finaliza a sessão (Logout)
     */
    public function logout(): void
    {
        if (session_status() === PHP_SESSION_NONE) session_start();
        session_destroy();
        header("Location: " . URL_BASE . "login");
        exit;
    }
}
