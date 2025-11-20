<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    
        $true = true;
        $false = false;

        echo "<pre>";

            echo "<h2>Tabela verdade</h2>";

            echo "<p>Verdadeiro e falso:</p>";
            var_dump($true && $false);

            echo "<p>Verdadeiro ou falso:</p>";
            var_dump($true || $false);

            echo "<p>Não verdadeiro</p>";
            var_dump(!$true);            
            
            echo "<p>Não falso</p>";
            var_dump(!$false);
        
        echo "</pre>";

    ?>  
</body>
</html> 