<?php
session_start();
?>
 <!DOCTYPE html>
 <html lang="pt-br">
 <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
 </head>
 <body>
    <form action="processa.php" method="GET">
        <input type="text" name="cep" placeholder="CEP"><br><br>
        <input type="submit" value="Enviar">
    </form>
 </body>
 </html>
