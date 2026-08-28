<?php

namespace App\NovaDigital\Services;

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

class MailService
{
    private function configurar(): PHPMailer
    {
        // Lê as linhas do .env dinamicamente
        $envPath = __DIR__ . '/../../.env';
        $config = [];
        if (file_exists($envPath)) {
            $lines = file($envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
            foreach ($lines as $line) {
                if (strpos(trim($line), '#') === 0) continue;
                list($name, $value) = explode('=', $line, 2);
                $config[trim($name)] = trim($value, '"\' ');
            }
        }

        $mail = new PHPMailer(true);
        $mail->isSMTP();
        $mail->Host       = $config['MAIL_HOST'] ?? '';
        $mail->SMTPAuth   = true;
        $mail->Username   = $config['MAIL_USER'] ?? '';
        $mail->Password   = $config['MAIL_PASS'] ?? '';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        $mail->Port       = (int)($config['MAIL_PORT'] ?? 465);
        $mail->setFrom($config['MAIL_USER'] ?? '', $config['MAIL_FROM_NAME'] ?? '8ou80');
        $mail->isHTML(true);
        $mail->CharSet = 'UTF-8';

        return $mail;
    }

    /**
     * Envia o Relatório de Lead para o Administrador da Agência
     */
    public function enviarAlertaAdmin(array $dados): void
    {
        try {
            $mail = $this->configurar();
            $mail->addAddress($mail->Username); // Envia para o seu próprio e-mail
            $mail->Subject = "🔥 Novo Lead Capturado - " . htmlspecialchars($dados['nome']);
            
            $mail->Body = "
                <div style='font-family:sans-serif; padding:20px; color:#333; background:#f8fafc; border:1px solid #e2e8f0;'>
                    <h2 style='color:#1e3a8a;'>Notificação de Oportunidade Comercial</h2>
                    <p>Um novo lead preencheu o formulário de contato no site institucional público:</p>
                    <hr style='border:none; border-top:1px solid #cbd5e1; margin:20px 0;'>
                    <p><strong>Nome:</strong> " . htmlspecialchars($dados['nome']) . "</p>
                    <p><strong>E-mail:</strong> " . htmlspecialchars($dados['email']) . "</p>
                    <p><strong>Telefone:</strong> " . htmlspecialchars($dados['telefone']) . "</p>
                    <p><strong>Mensagem Enviada:</strong><br><br><em>" . nl2br(htmlspecialchars($dados['mensagem'])) . "</em></p>
                </div>";
                
            $mail->send();
        } catch (Exception $e) {
            error_log("Falha ao enviar e-mail para o administrador: " . $e->getMessage());
        }
    }

    /**
     * Envia a Carta de Boas-Vindas Premium para o Cliente
     */
    public function enviarBoasVindasCliente(string $clienteEmail, string $clienteNome): void
    {
        try {
            $mail = $this->configurar();
            $mail->addAddress($clienteEmail, $clienteNome);
            $mail->Subject = "Bem-vindo à 8ou80 Soluções Digitais 🚀";
            
            $mail->Body = "
                <div style='font-family:sans-serif; max-width:600px; margin:0 auto; padding:30px; background:#fff; border:1px solid #e2e8f0; border-radius:8px;'>
                    <div style='text-align:center; margin-bottom:20px;'>
                        <h2 style='color:#1e3a8a; margin:0;'>8ou80<span style='color:#d4af37;'>.</span></h2>
                    </div>
                    <p>Olá, <strong>" . htmlspecialchars($clienteNome) . "</strong>,</p>
                    <p>Seja muito bem-vindo à <strong>8ou80 Soluções Digitais</strong>! É um grande prazer receber o seu contato.</p>
                    <p>Confirmamos o recebimento dos dados do seu projeto com sucesso em nossa central de inteligência. Nosso time de engenharia técnica e BI já iniciou a análise preliminar do escopo da sua mensagem.</p>
                    <p>Nas próximas horas, um dos nossos gestores comerciais entrará em contato diretamente com você via WhatsApp ou e-mail para apresentar um diagnóstico gratuito e personalizado.</p>
                    <div style='background:#f8fafc; padding:15px; border-left:4px solid #d4af37; margin:20px 0; font-size:14px; color:#4a5568;'>
                        <strong>Dica:</strong> Se precisar de agilidade imediata, nosso canal de atendimento direto via WhatsApp corporativo está sempre ativo pelo botão flutuante em nosso site.
                    </div>
                    <p>Agradecemos a confiança em nossa engenharia de crescimento.</p>
                    <br>
                    <p style='margin:0; font-size:14px; color:#64748b;'>Atenciosamente,</p>
                    <p style='margin:0; font-weight:bold; color:#1e3a8a;'>Diretoria de Relacionamento Comercial</p>
                    <p style='margin:0; font-size:12px; color:#94a3b8;'>8ou80 Soluções Digitais - Ecossistemas de Alta Performance</p>
                </div>";
                
            $mail->send();
        } catch (Exception $e) {
            error_log("Falha ao enviar e-mail de boas-vindas: " . $e->getMessage());
        }
    }
}
