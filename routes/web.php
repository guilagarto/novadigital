<?php

use App\NovaDigital\Core\Router;
use App\NovaDigital\Controllers\MarketingController;
use App\NovaDigital\Controllers\AuthController;
use App\NovaDigital\Controllers\AdminController;
use App\NovaDigital\Controllers\MetricController;
use App\NovaDigital\Controllers\ProjectController;

$router = new Router();

// ==========================================
// 🌐 ÁREA INSTITUCIONAL PÚBLICA
// ==========================================
$router->get('/', [MarketingController::class, 'index']);
$router->get('/solucoes', [MarketingController::class, 'solucoes']);
$router->get('/cases', [MarketingController::class, 'cases']);
$router->get('/blog', [MarketingController::class, 'blog']);
$router->get('/sobre', [MarketingController::class, 'sobre']);
$router->get('/contato', [MarketingController::class, 'contato']);

// 🚀 PROCESSAMENTO DO FORMULÁRIO DE CONTATO (CRM & EMAIL)
$router->post('/contato/enviar', [MarketingController::class, 'enviarContato']);

// --- POLÍTICAS DE CONFORMIDADE OBRIGATÓRIAS (GOOGLE ADSENSE) ---
$router->get('/politica-de-privacidade', [MarketingController::class, 'politicaPrivacidade']);
$router->get('/termos-de-uso', [MarketingController::class, 'termosUso']);

// ==========================================
// 🔑 CONTROLE DE ACESSO (AUTENTICAÇÃO)
// ==========================================
$router->get('/login', [AuthController::class, 'mostrarLogin']);
$router->post('/login', [AuthController::class, 'logar']);
$router->get('/logout', [AuthController::class, 'logout']);

// ==========================================
// 🎛️ PAINEL ADMINISTRATIVO E PRIVADO (BI)
// ==========================================
$router->get('/admin', [AdminController::class, 'dashboard']);

// --- MÓDULO DE GESTÃO DE CONTRATOS (CRUD PROJETOS) ---
$router->get('/admin/projetos', [ProjectController::class, 'index']);
$router->get('/admin/projetos/criar', [ProjectController::class, 'criar']);
$router->post('/admin/projetos/salvar', [ProjectController::class, 'salvar']);

// --- MÓDULO DE MÉTRICAS OPERACIONAIS E BI GRAPHICS ---
$router->get('/admin/metricas', [MetricController::class, 'index']);
$router->get('/admin/metricas/criar', [MetricController::class, 'criar']);
$router->post('/admin/metricas/salvar', [MetricController::class, 'salvar']);

// Executa o motor mapeado acima
$router->run();
