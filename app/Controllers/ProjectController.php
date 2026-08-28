<?php

namespace App\NovaDigital\Controllers;

use App\NovaDigital\Core\Controller;
use App\NovaDigital\Services\AdminService;
use App\NovaDigital\Middleware\AuthMiddleware;

class ProjectController extends Controller
{
    private AdminService $adminService;

    public function __construct()
    {
        $this->adminService = new AdminService();
    }

    /**
     * Exibe a listagem de projetos com sistema de filtro gráfico unificado
     */
    public function index(): void
    {
        AuthMiddleware::handle();

        // 1. Busca a lista de projetos e contratos para renderizar a tabela e o select de filtros
        $dados['projetos'] = $this->adminService->getProjetosCompletos();
        
        // 2. Captura se há um projeto selecionado no filtro de BI
        $projetoFiltradoId = filter_input(INPUT_GET, 'projeto_id', FILTER_VALIDATE_INT);
        
        $dados['projeto_selecionado'] = $projetoFiltradoId;
        $dados['metricas_filtradas'] = [];

        // 3. Se houver filtro ativo, busca o histórico de performance exclusivo dele
        if ($projetoFiltradoId) {
            $dados['metricas_filtradas'] = $this->adminService->getMetricasPorProjeto($projetoFiltradoId);
        }

        $dados['title'] = 'Gerenciamento de Projetos e Contratos | 8ou80';
        $this->view('Admin/projetos', $dados, 'admin');
    }
        /**
     * Exibe o formulário de cadastro de novo projeto
     */
    public function criar(): void
    {
        AuthMiddleware::handle();

        $dados['title'] = 'Cadastrar Novo Contrato | 8ou80';
        $this->view('Admin/criar_projeto', $dados, 'admin');
    }

    /**
     * Processa a inserção do contrato no banco de dados
     */
    public function salvar(): void
    {
        AuthMiddleware::handle();

        // Captura, filtra e sanitiza os inputs do formulário
        $dadosForm = [
            'nome'           => filter_input(INPUT_POST, 'nome', FILTER_DEFAULT),
            'cliente'        => filter_input(INPUT_POST, 'cliente', FILTER_DEFAULT),
            'valor_contrato' => filter_input(INPUT_POST, 'valor_contrato', FILTER_VALIDATE_FLOAT),
            'valor_recebido' => filter_input(INPUT_POST, 'valor_recebido', FILTER_VALIDATE_FLOAT),
            'parcelas'       => filter_input(INPUT_POST, 'parcelas', FILTER_VALIDATE_INT),
            'status'         => filter_input(INPUT_POST, 'status', FILTER_DEFAULT),
            'data_inicio'    => filter_input(INPUT_POST, 'data_inicio', FILTER_DEFAULT),
            'prazo_final'    => filter_input(INPUT_POST, 'prazo_final', FILTER_DEFAULT),
            'data_entrega'   => filter_input(INPUT_POST, 'data_entrega', FILTER_DEFAULT),
        ];

        // Executa o salvamento e redireciona de volta para a listagem
        if ($this->adminService->salvarNovoProjeto($dadosForm)) {
            header("Location: " . URL_BASE . "admin/projetos");
            exit;
        }

        die("Erro crítico ao tentar salvar o novo projeto no banco de dados.");
    }

}
