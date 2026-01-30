<?php
// Simula um ambiente de desenvolvimento (desligar em produção)
ini_set('display_errors', 1);
error_reporting(E_ALL);

// --- Validação de Segurança: Checar se o formulário foi enviado (método POST) ---
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: erro.html");
    exit();
}

// --- Coleta e Limpeza dos Dados ---
$nome = htmlspecialchars(trim($_POST["nome"]));
$telefone = htmlspecialchars(trim($_POST["telefone"]));
$tipo_produto = htmlspecialchars(trim($_POST["tipo-produto"]));
$data_evento = htmlspecialchars(trim($_POST["data-evento"]));
$termos = isset($_POST["termos"]) ? true : false;

// Campos opcionais
$sabor_massa = isset($_POST["sabor-massa"]) ? htmlspecialchars(trim($_POST["sabor-massa"])) : "Não especificado";
$quantidade = isset($_POST["quantidade"]) ? htmlspecialchars(trim($_POST["quantidade"])) : "Não especificado";
$personalizacao = isset($_POST["personalizacao"]) ? htmlspecialchars(trim($_POST["personalizacao"])) : "Nenhuma";

// --- Validação Mínima no Lado do Servidor ---
if (empty($nome) || empty($telefone) || empty($tipo_produto) || empty($data_evento) || !$termos) {
    header("Location: erro.html?causa=campos_invalidos");
    exit();
}

// --- Montagem do E-mail para a Padaria ---
$destinatario = "pedidos@padariadobairro.com.br";
$titulo_email = "Novo Pedido de Encomenda: " . $tipo_produto;

$corpo_email = "Você recebeu uma nova encomenda através do site!\n\n";
$corpo_email .= "=================================\n";
$corpo_email .= "DADOS DO CLIENTE\n";
$corpo_email .= "=================================\n";
$corpo_email .= "Nome: " . $nome . "\n";
$corpo_email .= "Telefone (WhatsApp): " . $telefone . "\n";
$corpo_email .= "Data do Evento/Retirada: " . date("d/m/Y", strtotime($data_evento)) . "\n\n";

$corpo_email .= "=================================\n";
$corpo_email .= "DETALHES DO PEDIDO\n";
$corpo_email .= "=================================\n";
$corpo_email .= "Produto Principal: " . $tipo_produto . "\n";
$corpo_email .= "Sabor/Massa: " . $sabor_massa . "\n";
$corpo_email .= "Quantidade/Tamanho: " . $quantidade . "\n";
$corpo_email .= "Personalização: " . $personalizacao . "\n";
$corpo_email .= "\n---\nPedido gerado em: " . date("d/m/Y H:i:s") . "\n";

// --- Cabeçalhos do E-mail ---
$headers = "From: Sistema de Pedidos <noreply@padariadobairro.com.br>\r\n";
$headers .= "Reply-To: " . $nome . " <" . $email . ">\r\n"; // Usa o email do cliente para resposta
$headers .= "Content-Type: text/plain; charset=UTF-8\r\n";
$headers .= "X-Mailer: PHP/" . phpversion();

// --- Simulação do Envio ---
// Em produção, a linha `$enviado = mail(...)` seria usada.
$simulacao_sucesso = true; // Forçamos o sucesso para a simulação

if ($simulacao_sucesso) {
    // Redireciona para a página de sucesso
    header("Location: sucesso.html");
    exit();
} else {
    // Redireciona para a página de erro
    header("Location: erro.html?causa=falha_envio");
    exit();
}
?>
