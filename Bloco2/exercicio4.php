<?php
$valorRecebido = 0.0;
$n1 = 0;
$n2 = 0;
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['n1']) && $_POST['n1'] >= 0 && $_POST['n1'] <= 10 && isset($_POST['n2']) &&  $_POST['n2'] >= 0 && $_POST['n2'] <= 10) {
        $n1 = $_POST['n1'];
        $n2 = $_POST['n2'];
    } else {
        $erro = "Os campos são obrigatórios e devem ser positivos entre 0 e 10";
    }
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <form action="" method="post">
        <h3>Calcular Média</h3>
        <input type="number" name="n1" id="" step="any">
        <input type="number" name="n2" id="" step="any">
        <button type="submit">Calcular Média</button>
    </form>
    <?php
    if (!empty($erro)) {
        echo $erro;
    } else {
        $media = number_format(($n1 + $n2) / 2, 1, ".", "");
        echo "Média: $media";
    }
    ?>
</body>

</html>