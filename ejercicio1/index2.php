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

        $edad =$_REQUEST['edad'];

        
        if ($edad >= 18){
            echo('Es mayor de edad');
        }
        else
        echo('Es menor de edad');

        echo ' '.$nombre.' '.$edad;

        ?>
</body>
</html>