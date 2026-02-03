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
 
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            if (isset($_POST['radio'])) {
                $operacionseleccionada = $_POST['radio'];

                if ($operacionseleccionada == 'suma') {
                    $suma = $numero1 + $numero2;
                    echo('El resultado de la suma de los dos números es: '.$suma);
                } elseif ($operacionseleccionada == 'resta') {
                    $resta = $numero1 - $numero2;
                    echo('El resultado de la resta de los dos números es: '.$resta);
                }
            } else {
                echo "No se seleccionó ningún tipo de operación.";
            }
        }
        ?>
</body>
</html>