<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fatorial de um número</title>
</head>
<body>
    <form action="" method="post">
        <h3>Fatorial de um número</h3>
        <input type="number" name="numero" placeholder="Digite um número">
        <button type="submit">Calcular Fatorial</button>
    </form>
    <?php
        if($_SERVER["REQUEST_METHOD"] == "POST"){
            if(isset($_POST["numero"])){
                $numero = $_POST["numero"];
                $fatorial = 1;
                for($i = 1; $i <= $numero; $i++){
                    $fatorial *= $i;
                }
                echo "O fatorial de $numero é $fatorial.";
            }else{
                echo "Por favor, insira um número válido.";
            }
        }
    ?>
</body>
</html>