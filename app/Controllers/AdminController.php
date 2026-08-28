<?php

namespace App\NovaDigital\Controllers;

use App\NovaDigital\Core\Controller;
use App\NovaDigital\Services\AdminService;
use App\NovaDigital\Middleware\AuthMiddleware;

class AdminController extends Controller
{
    private AdminService $adminService;

    public function __construct()
    {
        $this->adminService = new AdminService();
    }

    /**
     * Renderiza a página principal do Painel
     */
    public function dashboard(): void
    {
        // 🔒 PROTEÇÃO TOTAL: Se o usuário tentar acessar direto sem login, o Middleware intercepta e expulsa
        AuthMiddleware::handle();

        // Dispara o Service para coletar dados reais do banco
        $estatisticas = $this->adminService->getDashboardStats();

        // Adiciona um título dinâmico ao escopo
        $estatisticas['title'] = 'Visão Geral do Painel | 8ou80';

        // Renderiza passando a view correspondente, o array de dados e chamando o layout privado 'admin'
        $this->view('Admin/dashboard', $estatisticas, 'admin');
    }
}
