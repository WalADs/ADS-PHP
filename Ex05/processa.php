<?php

ini_set('display_errors', 1);
error_reporting(E_ALL);

// Verifica se o formulário foi enviado pelo método POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("Acesso inválido. Envie o formulário primeiro.");
}

// Recebe os dados do formulário
$vendedor = trim($_POST['vendedor'] ?? '');
$meta = trim($_POST['meta'] ?? '');
$vendas = $_POST['vendas'] ?? [];

// Valida os campos principais
if (
    $vendedor === '' ||
    $meta === '' ||
    !is_numeric($meta) ||
    !is_array($vendas) ||
    count($vendas) !== 6
) {
    die("Erro: preencha todos os campos corretamente.");
}

// Converte a meta para número
$meta = (float) $meta;

// Valida a meta
if ($meta <= 0) {
    die("Erro: a meta mensal deve ser maior que zero.");
}

// Valida e converte as vendas
for ($i = 0; $i < count($vendas); $i++) {

    if ($vendas[$i] === '' || !is_numeric($vendas[$i])) {
        die("Erro: informe um valor válido para todos os meses.");
    }

    $vendas[$i] = (float) $vendas[$i];

    if ($vendas[$i] < 0) {
        die("Erro: os valores de venda não podem ser negativos.");
    }
}

// Vetor com os nomes dos meses
$meses = [
    "Janeiro",
    "Fevereiro",
    "Março",
    "Abril",
    "Maio",
    "Junho"
];

// Inicializa os valores do relatório
$totalVendas = 0;
$mesesAtingidos = 0;

// Inicializa o melhor e o pior mês com o primeiro valor
$maiorVenda = $vendas[0];
$menorVenda = $vendas[0];

$melhorMes = $meses[0];
$piorMes = $meses[0];

// Função para formatar valores em moeda brasileira
function moeda($valor) {
    return "R$ " . number_format($valor, 2, ',', '.');
}

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Resultado do Relatório de Vendas</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="container">

        <h1>Relatório Semestral de Vendas</h1>

        <p>
            <strong>Vendedor:</strong>
            <?= htmlspecialchars($vendedor, ENT_QUOTES, 'UTF-8') ?>
        </p>

        <p>
            <strong>Meta mensal:</strong>
            <?= moeda($meta) ?>
        </p>

        <h2>Desempenho mensal</h2>

        <table>

            <thead>
                <tr>
                    <th>Mês</th>
                    <th>Venda (R$)</th>
                    <th>% da meta</th>
                    <th>Situação</th>
                </tr>
            </thead>

            <tbody>

                <?php

                // Percorre as vendas e calcula os resultados
                for ($i = 0; $i < count($vendas); $i++) {

                    $venda = $vendas[$i];

                    // Calcula o percentual da meta atingido
                    $percentual = ($venda / $meta) * 100;

                    // Classifica o desempenho do mês
                    if ($venda >= $meta) {

                        $situacao = "Meta atingida";
                        $classe = "atingida";

                        $mesesAtingidos++;

                    } elseif ($venda >= ($meta * 0.80)) {

                        $situacao = "Próximo da meta";
                        $classe = "proxima";

                    } else {

                        $situacao = "Abaixo da meta";
                        $classe = "abaixo";
                    }

                    // Acumula o total de vendas
                    $totalVendas += $venda;

                    // Verifica a maior venda
                    if ($venda > $maiorVenda) {

                        $maiorVenda = $venda;
                        $melhorMes = $meses[$i];
                    }

                    // Verifica a menor venda
                    if ($venda < $menorVenda) {

                        $menorVenda = $venda;
                        $piorMes = $meses[$i];
                    }

                    // Exibe os dados do mês
                    echo "<tr>";

                    echo "<td>" . $meses[$i] . "</td>";

                    echo "<td>" . moeda($venda) . "</td>";

                    echo "<td>" . number_format($percentual, 2, ',', '.') . "%</td>";

                    echo "<td class='" . $classe . "'>" . $situacao . "</td>";

                    echo "</tr>";
                }

                // Calcula a média mensal
                $mediaMensal = $totalVendas / count($vendas);

                ?>

            </tbody>

        </table>

        <h2>Resumo do semestre</h2>

        <p>
            <strong>Total de vendas:</strong>
            <?= moeda($totalVendas) ?>
        </p>

        <p>
            <strong>Média mensal:</strong>
            <?= moeda($mediaMensal) ?>
        </p>

        <p>
            <strong>Melhor mês:</strong>
            <?= $melhorMes ?> — <?= moeda($maiorVenda) ?>
        </p>

        <p>
            <strong>Pior mês:</strong>
            <?= $piorMes ?> — <?= moeda($menorVenda) ?>
        </p>

        <p>
            <strong>Metas atingidas:</strong>
            <?= $mesesAtingidos ?> de 6 meses
        </p>

        <h3>
            <?php

            // Avalia o desempenho geral do semestre
            if ($mesesAtingidos >= 4) {

                echo "Desempenho excelente – elegível a bônus";

            } else {

                echo "Desempenho abaixo do esperado";
            }

            ?>
        </h3>

        <a href="index.html">Voltar</a>

    </div>

</body>
</html>