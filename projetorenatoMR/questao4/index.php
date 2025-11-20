<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    
        $num = "10";

        echo "<pre>";

            var_dump($num);

            $num = (int) $num;
            var_dump($num);

            $num = (float) $num;
            var_dump($num);

            $num = (bool) $num;
            var_dump($num);
        
        echo "</pre>";

    ?>  
</body>
</html>