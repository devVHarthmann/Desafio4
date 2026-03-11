<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sequência de Pares (Intervalo)</title>
</head>
<body>
    form action="" method="post">
        <h3>Sequência de Pares (Intervalo)</h3>
        <input type="number" name="n1" placeholder="Digite o primeiro número">
        <input type="number" name="n2" placeholder="Digite o segundo número">
        <button type="submit">Gerar Sequência</button>
        <?php
            if($_SERVER["REQUEST_METHOD"] == "POST"){
                if(isset($_POST["n1"]) && isset($_POST["n2"])){
                    $n1 = $_POST["n1"];
                    $n2 = $_POST["n2"];
                    echo "Números pares entre $n1 e $n2: ";
                    for($i = $n1; $i <= $n2; $i++){
                        if($i % 2 == 0){
                            echo "$i ";
                        }
                    }
                }else{
                    echo "Por favor, insira ambos os números.";
                }
            }else{
                echo "Por favor, insira os números para gerar a sequência.";
            }
        
        
        ?>
</body>
</html>