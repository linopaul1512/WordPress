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




        //Deduccción  de nivel estudios
 
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            if (isset($_POST['radio'])) {
                $nivelseleccionado = $_POST['radio'];

                if ($nivelseleccionado == '1') {
                    echo($nombre.' '.'No tiene nivel de estudios');
                } elseif ($nivelseleccionado == '2') {
                    echo($nombre.' '.'Tiene solo estudios primarios');
                }elseif ($nivelseleccionado == '3') {
                    echo($nombre.' '.'Posee estudios secundarios');
                }
            } else {
                echo "No se seleccionó ningún tipo de operación.";
            }
        }
        ?>
</body>
</html>