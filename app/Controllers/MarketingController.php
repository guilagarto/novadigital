<?php

namespace App\NovaDigital\Controllers;

use App\NovaDigital\Core\Controller;
use App\NovaDigital\Services\AdminService;

class MarketingController extends Controller
{
    private AdminService $adminService;

    public function __construct()
    {
        $this->adminService = new AdminService();
    }

    /**
     * Renderiza a Página Inicial
     */
    public function index(): void
    {
        $this->view('Public/home', ['title' => '80u80 | Soluções Digitais Modernas'], 'main');
    }

    /**
     * Renderiza a página de Soluções
     */
    public function solucoes(): void
    {
        $this->view('Public/solucoes', ['title' => 'Nossas Soluções | 80u80'], 'main');
    }

    /**
     * Renderiza a página de Casos de Sucesso
     */
    public function cases(): void
    {
        $this->view('Public/cases', ['title' => 'Casos de Sucesso | 80u80'], 'main');
    }

    /**
     * Renderiza a listagem de posts do Blog (Tabela: blog_posts)
     */
    public function blog(): void
    {
        $dados['posts'] = $this->adminService->getBlogPosts();
        $dados['title'] = 'Blog Oficial | 80u80';
        $this->view('Public/blog', $dados, 'main');
    }

    /**
     * Renderiza a visualização interna de um Artigo do Blog
     */
    public function artigo(): void
    {
        $dados['title'] = 'Artigo Técnico | 80u80';
        $this->view('Public/post', $dados, 'main');
    }

    /**
     * Renderiza a página Institucional Sobre
     */
    public function sobre(): void
    {
        $this->view('Public/sobre', ['title' => 'Sobre a Empresa | 80u80'], 'main');
    }

    /**
     * Renderiza a página pública de Contato
     */
    public function contato(): void
    {
        $this->view('Public/contato', ['title' => 'Fale Conosco | 80u80'], 'main');
    }

    /**
     * Processa o envio do formulário de contato e salva em site_leads (POST)
     */
        /**
     * Processa o envio do formulário de contato, salva em site_leads e dispara e-mails (POST)
     */
    public function enviarContato(): void
    {
        $dadosForm = [
            'nome'     => filter_input(INPUT_POST, 'nome', FILTER_DEFAULT),
            'email'    => filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL),
            'telefone' => filter_input(INPUT_POST, 'telefone', FILTER_DEFAULT),
            'mensagem' => filter_input(INPUT_POST, 'mensagem', FILTER_DEFAULT)
        ];

        if (empty($dadosForm['nome']) || !$dadosForm['email']) {
            die("Dados obrigatórios inválidos.");
        }

        // 1. Salva os dados de captação de forma física na tabela site_leads do banco
        if ($this->adminService->salvarNovoLead($dadosForm)) {
            
            // 2. Instancia o serviço de disparos de e-mail baseado em SMTP
            $mailService = new \App\NovaDigital\Services\MailService();
            
            // 🔥 DISPARO DUPLO AUTOMATIZADO
            // Envia os dados completos do formulário para o seu e-mail corporativo
            $mailService->enviarAlertaAdmin($dadosForm);
            
            // Envia a carta premium com design de boas-vindas para a caixa do cliente
            $mailService->enviarBoasVindasCliente($dadosForm['email'], $dadosForm['nome']);

            // 3. Redireciona exibindo o alerta verde de sucesso na tela
            header("Location: " . URL_BASE . "contato?sucesso=true");
            exit;
        }

        die("Erro operacional ao tentar salvar o lead comercial.");
    }


    /**
     * Conformidade Google AdSense: Política de Privacidade
     */
    public function politicaPrivacidade(): void
    {
        $this->view('Public/politica', ['title' => 'Política de Privacidade | 80u80'], 'main');
    }

    /**
     * Conformidade Google AdSense: Termos de Uso
     */
    public function termosUso(): void
    {
        $this->view('Public/termos', ['title' => 'Termos de Uso | 80u80'], 'main');
    }
}
