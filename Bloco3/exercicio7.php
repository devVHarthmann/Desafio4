
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ler dia da semana</title>
</head>
<body>
    <form action="" method="post">
        <h3>Dia da semana</h3>
        <input type="number" name="dia" placeholder="Digite um número de 1 a 7">
        <button type="submit">Verificar</button>
    </form>
    <?php
    if($_SERVER["REQUEST_METHOD"] == "POST"){
        if(isset($_POST["dia"])){
            $dia = $_POST["dia"];
            switch($dia){
                case 1:
                    echo "Domingo";
                    break;
                case 2:
                    echo "Segunda-feira";
                    break;
                case 3:
                    echo "Terça-feira";
                    break;
                case 4:
                    echo "Quarta-feira";
                    break;
                case 5:
                    echo "Quinta-feira";
                    break;
                case 6:
                    echo "Sexta-feira";
                    break;
                case 7:
                    echo "Sábado";
                    break;
                default:
                    echo "Número inválido. Por favor, digite um número de 1 a 7.";
            }
        }else{
            echo "Por favor, insira um número para o dia da semana.";
        }
    }
?>
</body>
</html>