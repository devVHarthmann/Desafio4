<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['dataNasc']) && !empty($_POST['dataNasc']) && date('Y', strtotime($_POST['dataNasc'])) <= 2026) {
        $dataRecieved = 2026 - date('Y', strtotime($_POST['dataNasc']));

    } else {
        $erro = "Data de nascimento é obrigatória e deve ser menor ou igual a 2026";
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
        <h3>Verificar Idade</h3>
        <input type="date" name="dataNasc" id="">
        <button type="submit">Verificar Idade</button>
    </form>
    <?php
    if (!empty($erro)) {
        echo $erro;
    } else if (18 <= $dataRecieved && $dataRecieved < 70) {
        echo "Voto obrigatório";
    } else if (16 <= $dataRecieved && $dataRecieved < 18 || $dataRecieved >= 70) {
        echo "Voto Facultativo";
    } else if ($dataRecieved < 16) {
        echo "Não pode votar";
    }
    ?>
</body>

</html>