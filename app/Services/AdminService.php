<?php

namespace App\NovaDigital\Services;

use App\NovaDigital\Core\Database;
use PDO;

class AdminService
{
    /**
     * Coleta as métricas gerais do banco de dados para popular os cards da Dashboard
     */
    public function getDashboardStats(): array
    {
        $db = Database::connect();
        
        // 1. Contagem de Projetos Ativos (Tabela: projetos)
        $stmtProjetos = $db->query("SELECT COUNT(*) as total FROM projetos");
        $totalProjetos = $stmtProjetos->fetch()['total'] ?? 0;

        // 2. Contagem de Leads Capturados (Tabela correta: site_leads)
        $stmtLeads = $db->query("SELECT COUNT(*) as total FROM site_leads");
        $totalLeads = $stmtLeads->fetch()['total'] ?? 0;

        // 3. Contagem de Postagens no Blog (Tabela correta: blog_posts)
        $stmtBlog = $db->query("SELECT COUNT(*) as total FROM blog_posts");
        $totalBlog = $stmtBlog->fetch()['total'] ?? 0;

        return [
            'total_projetos' => $totalProjetos,
            'total_leads'    => $totalLeads,
            'total_blog'     => $totalBlog,
            'atualizado_em'  => date('H:i')
        ];
    }
        /**
     * Busca todas as métricas operacionais e calcula indicadores financeiros
     */
    public function getMetricasOperacionais(): array
    {
        $db = Database::connect();
        
        // Faz um JOIN simples para trazer o nome do projeto se você tiver uma tabela de projetos relacionada
        $query = "SELECT m.*, p.nome as projeto_nome 
                  FROM projeto_metricas m 
                  LEFT JOIN projetos p ON m.projeto_id = p.id 
                  ORDER BY m.data_registro DESC";
                  
        $stmt = $db->query($query);
        $registros = $stmt->fetchAll();

        // Tratamento de dados e cálculo de indicadores de BI
        foreach ($registros as &$reg) {
            // Se o projeto_id não achar um nome correspondente
            if (empty($reg['projeto_nome'])) {
                $reg['projeto_nome'] = "Projeto #" . $reg['projeto_id'];
            }

            // Garante o cálculo do ROI (Faturamento - Investimento) / Investimento
            $investimento = (float)$reg['investido_anuncios'];
            $faturamento = (float)$reg['faturamento'];
            
            $reg['lucro_liquido'] = $faturamento - $investimento;
            $reg['roi'] = $investimento > 0 ? (($faturamento - $investimento) / $investimento) * 100 : 0;
            
            // Taxa de Conversão de Visitantes para Leads
            $visitantes = (int)$reg['visitantes'];
            $leads = (int)$reg['leads'];
            $reg['taxa_conversao'] = $visitantes > 0 ? ($leads / $visitantes) * 100 : 0;
        }

        return $registros;
    }

        /**
     * Busca a lista de todos os projetos para alimentar o select do formulário
     */
    public function getProjetosLista(): array
    {
        $db = Database::connect();
        $stmt = $db->query("SELECT id, nome FROM projetos ORDER BY nome ASC");
        return $stmt->fetchAll();
    }

    /**
     * Salva um novo registro de métricas operacionais no banco de dados
     */
    public function salvarMetricas(array $dados): bool
    {
        $db = Database::connect();
        
        $query = "INSERT INTO projeto_metricas 
                  (projeto_id, data_registro, visitantes, leads, clientes, faturamento, investido_anuncios) 
                  VALUES (:projeto_id, :data_registro, :visitantes, :leads, :clientes, :faturamento, :investido_anuncios)";
                  
        $stmt = $db->prepare($query);
        
        return $stmt->execute([
            'projeto_id'         => $dados['projeto_id'],
            'data_registro'      => $dados['data_registro'],
            'visitantes'         => $dados['visitantes'],
            'leads'              => $dados['leads'],
            'clientes'           => $dados['clientes'],
            'faturamento'        => $dados['faturamento'],
            'investido_anuncios' => $dados['investido_anuncios']
        ]);
    }
        /**
     * Retorna a listagem completa de todos os projetos cadastrados
     */
    public function getProjetosCompletos(): array
    {
        $db = Database::connect();
        $stmt = $db->query("SELECT * FROM projetos ORDER BY created_at DESC");
        return $stmt->fetchAll();
    }

    /**
     * Filtra o histórico de métricas operacionais vinculadas a um único projeto específico
     */
    public function getMetricasPorProjeto(int $projetoId): array
    {
        $db = Database::connect();
        $stmt = $db->prepare("SELECT m.*, p.nome as projeto_nome 
                              FROM projeto_metricas m 
                              INNER JOIN projetos p ON m.projeto_id = p.id 
                              WHERE m.projeto_id = :projeto_id 
                              ORDER BY m.data_registro ASC");
        $stmt->execute(['projeto_id' => $projetoId]);
        $registros = $stmt->fetchAll();

        foreach ($registros as &$reg) {
            $investimento = (float)$reg['investido_anuncios'];
            $faturamento = (float)$reg['faturamento'];
            $reg['lucro_liquido'] = $faturamento - $investimento;
            $reg['roi'] = $investimento > 0 ? (($faturamento - $investimento) / $investimento) * 100 : 0;
            $reg['taxa_conversao'] = (int)$reg['visitantes'] > 0 ? ((int)$reg['leads'] / (int)$reg['visitantes']) * 100 : 0;
        }
        return $registros;
    }
        /**
     * Insere um novo contrato/projeto no banco de dados
     */
    public function salvarNovoProjeto(array $dados): bool
    {
        $db = Database::connect();
        
        $query = "INSERT INTO projetos 
                  (nome, cliente, valor_contrato, valor_recebido, parcelas, status, data_inicio, prazo_final, data_entrega) 
                  VALUES (:nome, :cliente, :valor_contrato, :valor_recebido, :parcelas, :status, :data_inicio, :prazo_final, :data_entrega)";
                  
        $stmt = $db->prepare($query);
        
        return $stmt->execute([
            'nome'           => $dados['nome'],
            'cliente'        => $dados['cliente'],
            'valor_contrato' => $dados['valor_contrato'],
            'valor_recebido' => $dados['valor_recebido'],
            'parcelas'       => $dados['parcelas'],
            'status'         => $dados['status'],
            'data_inicio'    => !empty($dados['data_inicio']) ? $dados['data_inicio'] : null,
            'prazo_final'    => !empty($dados['prazo_final']) ? $dados['prazo_final'] : null,
            'data_entrega'   => !empty($dados['data_entrega']) ? $dados['data_entrega'] : null
        ]);
    }
        /**
     * Busca todas as postagens ativas do blog
     */
    public function getBlogPosts(): array
    {
        $db = Database::connect();
        $stmt = $db->query("SELECT * FROM blog_posts ORDER BY created_at DESC");
        return $stmt->fetchAll();
    }
    /**
     * Salva um novo lead comercial capturado pelo formulário público do site
     */
    public function salvarNovoLead(array $dados): bool
    {
        $db = Database::connect();
        $query = "INSERT INTO site_leads (nome, email, telefone, mensagem, created_at) 
                  VALUES (:nome, :email, :telefone, :mensagem, NOW())";
        $stmt = $db->prepare($query);
        return $stmt->execute([
            'nome'     => $dados['nome'],
            'email'    => $dados['email'],
            'telefone' => $dados['telefone'],
            'mensagem' => $dados['mensagem']
        ]);
    }


}
