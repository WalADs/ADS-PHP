<!DOCTYPE html>
<html lang="pt-br">

<head>

    <meta charset="UTF-8">

    <title>Resultado - Sequência de Collatz</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

<div class="container">

<?php

$numero = intval($_POST["numero"]);

if($numero <= 0)
{
    echo "<h2>Número inválido.</h2>";

    echo "<a class='voltar' href='index.html'>Voltar</a>";

    exit();
}

$valorOriginal = $numero;

$sequencia = $numero;

$maiorValor = $numero;

$passos = 0;

while($numero != 1)
{
    if($numero % 2 == 0)
    {
        $numero = $numero / 2;
    }
    else
    {
        $numero = ($numero * 3) + 1;
    }

    if($numero > $maiorValor)
    {
        $maiorValor = $numero;
    }

    $sequencia .= " → " . $numero;

    $passos++;
}

?>

<div class="resultado">

    <h1>Resultado da Sequência de Collatz</h1>

    <p>

        <strong>Número Informado:</strong>

        <?php echo $valorOriginal; ?>

    </p>

    <br>

    <p>

        <strong>Quantidade de Passos:</strong>

        <?php echo $passos; ?>

    </p>

    <br>

    <p>

        <strong>Maior Valor Encontrado:</strong>

        <?php echo $maiorValor; ?>

    </p>

    <br>

    <div class="sequencia">

        <strong>Sequência Gerada:</strong>

        <br><br>

        <?php echo $sequencia; ?>

    </div>

    <a class="voltar" href="index.html">

        Voltar

    </a>

</div>

</div>

</body>

</html>
