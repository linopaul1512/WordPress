<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio n°1</title>
</head>
<body>
        <?php

        $numero1 =$_REQUEST['numero1'];

        $numero2 =$_REQUEST['numero2'];

        //operaciones
 
        $suma = $numero1 + $numero2;
        echo('El resultado de la suma de los dos números es: '.$suma.'<br>');

        $resta = $numero1 - $numero2;
        echo('El resultado de la resta de los dos números es: '.$resta.'<br>');

        $multiplicacion = $numero1 * $numero2;
        echo('El resultado de la multiplicación de los dos números es: '.$multiplicacion.'<br>');

        if ($numero2 != 0) {
            $division = $numero1 / $numero2;
            echo('El resultado de la división de los dos números es: '.$division.'<br>');
        } else {
            echo('No se puede dividir por cero.<br>');
        }


        ?>
</body>
</html>