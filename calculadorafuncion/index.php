<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculadora con funciones</title>
</head>
<body>

     <h2>Calculara con funciones</h2>
    
    <form action="index2.php" method="post">
        
        
        <label for="numero1">Número 1:</label><br>
        <input type="number" id="numero1" name="numero1" placeholder="número 1" required><br><br>
        
        <label for="numero2">Número 2:</label><br>
        <input type="number" id="numero2" name="numero2" placeholder="número 2" required><br><br>

        <input type="radio" name="radio" value="suma">sumar
        <br>
        <input type="radio" name="radio" value="resta">restar
        <br>
        <input type="radio" name="radio" value="multiplicacion">multiplicar
        <br>       
          <input type="radio" name="radio" value="division">dividir
        <br>      
        <button type="submit" value="operar">operar</button>    
</body>
</html>