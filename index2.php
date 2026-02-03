<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi primera app en WorkPress</title>
</head>
<body>
        <?php

        $nombre =$_REQUEST['nombre'];

        $email =$_REQUEST['email'];
        echo $nombre.''.$email;
        ?>
</body>
</html>