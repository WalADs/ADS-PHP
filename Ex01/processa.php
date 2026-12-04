<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">

    <title>Resultado</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

<div class="container">

<?php

$nome = $_POST["nome"];

$p1 = $_POST["p1"];
$p2 = $_POST["p2"];

$trab = $_POST["trab"];

$freq = $_POST["freq"];

$media = (($p1*3)+($p2*4)+($trab*3))/10;

echo "<h2>Resultado</h2>";

echo "Aluno: $nome <br><br>";

echo "Média: "
     . number_format($media,2,",",".")
     . "<br><br>";

if($freq < 75)
{
    echo "<h3>Reprovado por falta</h3>";
}
elseif($media >= 6)
{
    echo "<h3>Aprovado</h3>";
}
elseif($media >= 4)
{
    $exame = 10 - $media;

    echo "<h3>Exame Final</h3>";

    echo "Precisa tirar "
         . number_format($exame,2,",",".")
         . " no exame.";
}
else
{
    echo "<h3>Reprovado por nota</h3>";
}

?>

<br><br>

<a href="index.html">Voltar</a>

</div>

</body>
</html>