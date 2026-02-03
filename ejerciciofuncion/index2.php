<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio n°1</title>
</head>
<body>
        <?php

        $nombre =$_REQUEST['nombre'];
        $clave1 =$_REQUEST['clave1'];
        $clave2 =$_REQUEST['clave2'];

        function CompararClaves($nombre, $clave1, $clave2){
            if($clave1 == $clave2)
                echo('Las claves son idénticas');
            else
                echo('Las claves son diferentes');

        }
        
        CompararClaves($nombre, $clave1, $clave2);



        ?>
</body>
</html>