<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi primera app en WorkPress</title>
</head>
<body>
    <h1>Lino Benavides</h1>

     <h2>Formulario de Registro</h2>
    
    <form action="index2.php" method="post">
        
        <label for="nombre">Nombre:</label><br>
        <input type="text" id="nombre" name="nombre" placeholder="Tu nombre" required><br><br>
        
        <label for="email">Email:</label><br>
        <input type="email" id="email" name="email" placeholder="correo@ejemplo.com" required><br><br>
        
        <button type="submit" value="Enviar">Enviar</button>
    
</body>
</html>