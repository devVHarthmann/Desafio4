<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['numero']) && !empty($_POST['numero'])) {
        $numero = $_POST['numero'];
        if ($numero % 2 == 0) {
            echo "O número $numero é par.";
        } else {
            echo "O número $numero é ímpar.";
        }
    } else {
        echo "Por favor, insira um número válido.";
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
        <h3>Par ou ímpar</h3>
        <input type="number" name="numero" placeholder="Digite um número">
        <button type="submit">Verificar</button>
    </form>
</body>

</html>