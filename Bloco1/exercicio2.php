<?php
$valorRecebido = 0.0;
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['converterRS']) && !empty($_POST['converterRS']) && $_POST['converterRS'] > 0) {
        $valorRecebido = $_POST['converterRS'];
    } else {
        $erro = "O campo R$ é obrigatório e deve ser positivo";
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
        <h3>Converter R$ em $</h3>
        <input type="number" name="converterRS" id="" step="any">
        <button type="submit">Converter</button>
    </form>
    <?php
    if (!empty($erro)) {
        echo $erro;
    } else {
        $valorRecebido = number_format($valorRecebido, 2, ".", "");
        $valorDolar = number_format($valorRecebido / 5.20, 2, ".", "");
        echo "R$$valorRecebido = $$valorDolar";
    }
    ?>
</body>

</html>