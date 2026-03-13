<?php
$maior = null;
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["numeros"]) && !empty($_POST["numeros"]) && is_array($_POST["numeros"])) {
        $numeros = $_POST["numeros"];
    } else {
        $erro = "Por favor, preencha todos os campos com números.";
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
        <input type="number" name="numeros[]" id="" required>
        <input type="number" name="numeros[]" id="" required>
        <input type="number" name="numeros[]" id="" required>
        <input type="number" name="numeros[]" id="" required>
        <input type="number" name="numeros[]" id="" required>
        <button type="submit">Enviar</button>
    </form>
    <?php
    if (!empty($erro)) {
        echo $erro;
    } else {
        foreach ($numeros as $numero) {
            if ($maior < $numero) {
                $maior = $numero;
            }
        }
        echo $maior;
    }



    ?>
</body>

</html>