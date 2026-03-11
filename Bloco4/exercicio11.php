<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Somatório de um a N</title>
</head>
<body>
    <form action="" method="post">
        <h3>Somatório de um a N</h3>
        <input type="number" name="n" placeholder="Digite um número">
        <button type="submit">Calcular Somatório</button>
    </form>
    <?php
        if($_SERVER["REQUEST_METHOD"] == "POST"){
            if(isset($_POST["n"])){
                $n = $_POST["n"];
                $soma = 0;
                for($i = 1; $i <= $n; $i++){
                    $soma += $i;
                }
                echo "O somatório de 1 a $n é $soma.";
            }else{
                echo "Por favor, insira um número válido.";
            }
        }
    ?>
</body>
</html>