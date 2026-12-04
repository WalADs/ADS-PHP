
<?php

ini_set('display_errors', 1);
error_reporting(E_ALL);

// Verifica se o formulário foi enviado pelo método POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("Acesso inválido. Envie o formulário primeiro.");
}

// Recebe os dados do formulário
$valor = trim($_POST['valor'] ?? '');
$taxa = trim($_POST['taxa'] ?? '');
$meses = trim($_POST['meses'] ?? '');

// Valida se os campos foram preenchidos e são numéricos
if (
    $valor === '' || $taxa === '' || $meses === '' ||
    !is_numeric($valor) ||
    !is_numeric($taxa) ||
    filter_var($meses, FILTER_VALIDATE_INT) === false
) {
    die("Erro: preencha todos os campos com valores válidos.");
}

// Converte os valores para os tipos corretos
$valor = (float) $valor;
$taxa = (float) $taxa;
$meses = (int) $meses;

// Valida os limites dos valores
if ($valor <= 0 || $taxa < 0 || $meses < 1 || $meses > 60) {
    die("Erro: informe um valor maior que zero, taxa não negativa e meses entre 1 e 60.");
}

// Inicializa o saldo e o total de juros
$saldo = $valor;
$totalJuros = 0;

// Função para formatar os valores como moeda brasileira
function moeda($valor) {
    return "R$ " . number_format($valor, 2, ',', '.');
}

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Resultado do Investimento</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="container">

        <h1>Resultado do Investimento</h1>

        <p>
            <strong>Valor inicial:</strong>
            <?= moeda($valor) ?>
        </p>

        <p>
            <strong>Taxa mensal:</strong>
            <?= number_format($taxa, 2, ',', '.') ?>%
        </p>

        <p>
            <strong>Período:</strong>
            <?= $meses ?> meses
        </p>

        <h2>Rendimento mês a mês</h2>

        <table>

            <thead>
                <tr>
                    <th>Mês</th>
                    <th>Saldo inicial</th>
                    <th>Juros do mês</th>
                    <th>Saldo final</th>
                </tr>
            </thead>

            <tbody>

                <?php

                // Calcula o rendimento mês a mês usando for
                for ($mes = 1; $mes <= $meses; $mes++) {

                    // Guarda o saldo antes dos juros
                    $saldoInicial = $saldo;

                    // Calcula os juros do mês
                    $jurosMes = $saldoInicial * ($taxa / 100);

                    // Atualiza o saldo
                    $saldo = $saldoInicial + $jurosMes;

                    // Acumula os juros do período
                    $totalJuros += $jurosMes;

                    // Exibe os dados do mês na tabela
                    echo "<tr>";

                    echo "<td>" . $mes . "</td>";

                    echo "<td>" . moeda($saldoInicial) . "</td>";

                    echo "<td>" . moeda($jurosMes) . "</td>";

                    echo "<td>" . moeda($saldo) . "</td>";

                    echo "</tr>";
                }

                ?>

            </tbody>

        </table>

        <h2>Resumo do investimento</h2>

        <p>
            <strong>Total de juros acumulados:</strong>
            <?= moeda($totalJuros) ?>
        </p>

        <h3>
            Saldo final: <?= moeda($saldo) ?>
        </h3>

        <a href="index.html">Voltar</a>

    </div>

</body>
</html>
