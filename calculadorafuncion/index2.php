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

        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            if (isset($_POST['radio'])) {
                $operacionseleccionada = $_POST['radio'];

                if ($operacionseleccionada == 'suma') {
                    Sumar($numero1, $numero2);
                } 
                elseif ($operacionseleccionada == 'resta') {
                    Restar($numero1, $numero2);
                }
                elseif($operacionseleccionada == 'multiplicacion'){
                    Multiplicacion($numero1, $numero2);
                }
                elseif($operacionseleccionada == 'division'){
                    if ($numero2 != 0) {
                        Division($numero1, $numero2);
                    } else {
                        echo('No se puede dividir por cero.<br>');
                    }
                }
            } else {
                echo "No se seleccionó ningún tipo de operación.";
            }
        }





        function Sumar($numero1, $numero2){
            $suma = $numero1 + $numero2;
            echo('El resultado de la suma de los dos números es: '.$suma);
        }
        
        function Restar($numero1, $numero2){
            $resta = $numero1 + $numero2;
            echo('El resultado de la resta de los dos números es: '.$resta);
        }
        
        function Multiplicacion($numero1, $numero2){
            $multiplicacion = $numero1 * $numero2;
            echo('El resultado de la multiplicacion de los dos números es: '.$multiplicacion);
        }

        function Division($numero1, $numero2){
            $division = $numero1 / $numero2;
            echo('El resultado de la division de los dos números es: '.$division);
        }

 

        ?>
</body>
</html>