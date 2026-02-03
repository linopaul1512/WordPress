<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejericio n°2</title>
</head>
<body>

    <h1>Lino Benavides</h1>

     <h2>Formulario de Nivel de estudios</h2>
    
    <form action="index2.php" method="post">
        
        <label for="nombre">Nombre:</label><br>
        <input type="text" id="nombre" name="nombre" placeholder="Tu nombre" required><br><br>
        
        <input type="radio" name="radio" value="1">No tiene estudios
        <br>
        <input type="radio" name="radio" value="2">Estudios primarios
        <br>
        <input type="radio" name="radio" value="3">Estudios secundarios
        <br>
        
        <button type="submit" value="Enviar">Enviar</button>
    
</body>
</html>