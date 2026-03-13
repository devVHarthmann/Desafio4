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
        <input type="number" name="notas[]" id="" step="any">
        <input type="number" name="notas[]" id="" step="any">
        <input type="number" name="notas[]" id="" step="any">
        <input type="number" name="notas[]" id="" step="any">
        <input type="number" name="notas[]" id="" step="any">
        <button type="submit">Calcular Média</button>
    </form>
    <?php
        if($_SERVER["REQUEST_METHOD"] == "POST"){
            if(isset($_POST["notas"]) && is_array($_POST["notas"])){
                $notas = $_POST["notas"];
                $soma = 0;
                foreach($notas as $nota){
                    $soma += $nota;
                }
                $media = $soma / count($notas);
                echo "A média das notas é: " . $media;
            }else{
                echo "Por favor, insira as notas corretamente.";
            }
        }
    
    ?>
</body>

</html>