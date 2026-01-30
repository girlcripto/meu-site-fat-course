<?php
// Simula um ambiente de desenvolvimento (desligar em produção)
ini_set('display_errors', 1);
error_reporting(E_ALL);

// --- Validação de Segurança: Checar se o formulário foi enviado (método POST) ---
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    // Se não for POST, redireciona para a página de erro ou inicial
    header("Location: erro.html");
    exit();
}

// --- Coleta e Limpeza dos Dados ---
// A função htmlspecialchars() previne ataques de Cross-Site Scripting (XSS)
$nome = htmlspecialchars(trim($_POST["nome"]));
$email = htmlspecialchars(trim($_POST["email"]));
$telefone = htmlspecialchars(trim($_POST["telefone"])); // Opcional
$assunto = htmlspecialchars(trim($_POST["assunto"]));
$mensagem = htmlspecialchars(trim($_POST["mensagem"]));
$termos = isset($_POST["termos"]) ? true : false;

// --- Validação Mínima no Lado do Servidor ---
// Garante que campos obrigatórios e o checkbox de termos não estão vazios
if (empty($nome) || empty($email) || empty($assunto) || empty($mensagem) || !$termos) {
    // Redireciona para uma página de erro se a validação falhar
    // Poderíamos adicionar uma mensagem de erro mais específica na URL, se desejado
    header("Location: erro.html?causa=campos_invalidos");
    exit();
}

// --- Montagem do E-mail ---
$destinatario = "contato@padariadobairro.com.br"; // E-mail que receberá a mensagem
$titulo_email = "Nova Mensagem do Site: " . $assunto;

$corpo_email = "Você recebeu uma nova mensagem através do formulário de contato do site.\n\n";
$corpo_email .= "=================================\n";
$corpo_email .= "Nome: " . $nome . "\n";
$corpo_email .= "Email: " . $email . "\n";
if (!empty($telefone)) {
    $corpo_email .= "Telefone: " . $telefone . "\n";
}
$corpo_email .= "Assunto: " . $assunto . "\n";
$corpo_email .= "=================================\n\n";
$corpo_email .= "Mensagem:\n";
$corpo_email .= $mensagem;
$corpo_email .= "\n\n---\nEnviado em: " . date("d/m/Y H:i:s") . "\n";

// --- Cabeçalhos do E-mail ---
// Essencial para que o e-mail não seja marcado como SPAM
$headers = "From: " . $nome . " <" . $email . ">\r\n";
$headers .= "Reply-To: " . $email . "\r\n";
$headers .= "Content-Type: text/plain; charset=UTF-8\r\n";
$headers .= "X-Mailer: PHP/" . phpversion();

// --- Simulação do Envio ---
// A função mail() do PHP é notoriamente difícil de configurar em ambientes de desenvolvimento
// e geralmente é bloqueada por padrão. Nós vamos simular o sucesso aqui.
// Em um servidor de produção (Hostinger, etc.), a linha abaixo funcionaria se o SMTP estiver configurado.

// $enviado = mail($destinatario, $titulo_email, $corpo_email, $headers);
$simulacao_sucesso = true; // Forçamos o sucesso para a simulação

if ($simulacao_sucesso) {
    // Se o e-mail for enviado (ou simulado) com sucesso, redireciona para a página de sucesso
    header("Location: sucesso.html");
    exit();
} else {
    // Se houver uma falha no envio, redireciona para a página de erro
    header("Location: erro.html?causa=falha_envio");
    exit();
}
?>
