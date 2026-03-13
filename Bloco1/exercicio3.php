<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['distanciaPercorrida']) && isset($_POST['combustivelGasto'])) {
        $distanciaPercorrida = $_POST['distanciaPercorrida'];
        $combustivelGasto = $_POST['combustivelGasto'];
    } else {
        $erro = "Por favor, preencha todos os campos.";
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
        <input type="number" name="distanciaPercorrida" placeholder="Distância Percorrida">
        <input type="number" name="combustivelGasto" placeholder="Combustível Gasto">
        <button type="submit">Calcular Consumo Médio</button>
    </form>
    <?php
    if (isset($erro)) {
        echo "<p style='color: red;'>$erro</p>";
    } elseif (isset($distanciaPercorrida) && isset($combustivelGasto)) {
        if ($combustivelGasto != 0) {
            $consumoMedio = $distanciaPercorrida / $combustivelGasto;
            echo "<p>O consumo médio é: " . number_format($consumoMedio, 2) . " km/l</p>";
        } else {
            echo "<p style='color: red;'>O combustível gasto não pode ser zero.</p>";
        }
    }
    ?>
</body>

</html>