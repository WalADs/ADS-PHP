
<?php

// Verifica se o formulário foi enviado pelo método POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("Acesso inválido. Envie o formulário primeiro.");
}

// Recebe os dados do formulário
$nome = trim($_POST['nome'] ?? '');
$plano = $_POST['plano'] ?? '';
$pagamento = $_POST['pagamento'] ?? '';

// Validação dos campos
if ($nome === '' || $plano === '' || $pagamento === '') {
    die("Erro: preencha todos os campos.");
}

// Primeiro switch: define os dados do plano
switch ($plano) {

    case 'B':
        $nomePlano = "Básico";
        $valorMensal = 19.90;
        $telas = 1;
        $qualidade = "HD";
        break;

    case 'P':
        $nomePlano = "Padrão";
        $valorMensal = 34.90;
        $telas = 2;
        $qualidade = "Full HD";
        break;

    case 'R':
        $nomePlano = "Premium";
        $valorMensal = 49.90;
        $telas = 4;
        $qualidade = "4K";
        break;

    case 'F':
        $nomePlano = "Família";
        $valorMensal = 59.90;
        $telas = 6;
        $qualidade = "4K";
        break;

    default:
        die("Opção inválida: plano não encontrado.");
}

// Segundo switch: define o período e o desconto
switch ($pagamento) {

    case 'mensal':
        $formaPagamento = "Mensal";
        $meses = 1;
        $descontoPercentual = 0;
        break;

    case 'semestral':
        $formaPagamento = "Semestral";
        $meses = 6;
        $descontoPercentual = 0.10;
        break;

    case 'anual':
        $formaPagamento = "Anual";
        $meses = 12;
        $descontoPercentual = 0.20;
        break;

    default:
        die("Opção inválida: forma de pagamento não encontrada.");
}

// Calcula os valores
$valorSemDesconto = $valorMensal * $meses;

$valorDesconto = $valorSemDesconto * $descontoPercentual;

$valorFinal = $valorSemDesconto - $valorDesconto;

// Formata os valores como moeda brasileira
function moeda($valor) {
    return "R$ " . number_format($valor, 2, ',', '.');
}

?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultado da Simulação</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <main class="container">

        <h1>Resumo da Simulação</h1>

        <p>
            <strong>Cliente:</strong>
            <?= htmlspecialchars($nome, ENT_QUOTES, 'UTF-8') ?>
        </p>

        <p>
            <strong>Plano:</strong>
            <?= $nomePlano ?>
        </p>

        <p>
            <strong>Telas simultâneas:</strong>
            <?= $telas ?>
        </p>

        <p>
            <strong>Qualidade:</strong>
            <?= $qualidade ?>
        </p>

        <p>
            <strong>Forma de pagamento:</strong>
            <?= $formaPagamento ?>
        </p>

        <hr>

        <p>
            <strong>Valor sem desconto:</strong>
            <?= moeda($valorSemDesconto) ?>
        </p>

        <p>
            <strong>Desconto:</strong>
            <?= moeda($valorDesconto) ?>
        </p>

        <h2>
            Total a pagar: <?= moeda($valorFinal) ?>
        </h2>

        <a href="index.html">Voltar</a>

    </main>

</body>
</html>
