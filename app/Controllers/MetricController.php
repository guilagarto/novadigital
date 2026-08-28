<?php

namespace App\NovaDigital\Controllers;

use App\NovaDigital\Core\Controller;
use App\NovaDigital\Services\AdminService;
use App\NovaDigital\Middleware\AuthMiddleware;

class MetricController extends Controller
{
    private AdminService $adminService;

    public function __construct()
    {
        $this->adminService = new AdminService();
    }

    public function index(): void
    {
        AuthMiddleware::handle();

        $dados['metricas'] = $this->adminService->getMetricasOperacionais();
        $dados['title'] = 'Métricas Operacionais | 80u80';

        $this->view('Admin/metricas', $dados, 'admin');
    }
}
