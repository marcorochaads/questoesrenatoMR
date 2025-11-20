21.
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Atividade 21</title>
</head>
<body>

    <form action="" method="POST">
        Email: <input type="email" name="email"> <br>
        Senha: <input type="password" name="senha"> <br>
        <input type="submit" value="Enviar">
    </form>

<?php

    if($_POST) {
        echo "<hr>";
        echo "Dados recebidos pelo PHP:<br>";
        print_r($_POST);
    }
?>

</body>
</html>