<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["itens"]) && !empty($_POST["itens"]) && is_array($_POST["itens"])) {
        $listaItens = $_POST["itens"];
    } else {
        $erro = "Por favor, selecione pelo menos um item da lista de compras.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de compras</title>
</head>

<body>
    <form action="" method="post">
        <h3>Lista de compras</h3>
        <input type="checkbox" value="Arroz" name="itens[]"><label for="itens[]">Arroz</label>
        <input type="checkbox" value="Feijão" name="itens[]"><label for="itens[]">Feijão</label>
        <input type="checkbox" value="Carne" name="itens[]"><label for="itens[]">Carne</label>
        <button type="submit">Listar</button>
    </form>
    <?php
    $i = 1;
    if(!empty($erro) || empty($listaItens)){
        echo $erro; 
    } else {
        echo "Itens selecionados: <br>";
        foreach ($listaItens as $item) {
            echo "$i. $item <br>";
            $i++;
        }
    }
    ?>
</body>

</html>