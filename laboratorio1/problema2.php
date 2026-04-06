<html>
    <head>
        <title>Convertidor de Pulgadas a Centímetros</title>
        <style>
            body {
                font-family: Arial;
                text-align: center;
                margin-top: 50px;
            }
            form {
                display: inline-block;
                padding: 20px;
                border: 1px solid #ccc;
                border-radius: 10px;
            }
            input {
                margin: 10px;
                padding: 5px;
            }
        </style>
    </head>
    <body>
        <form method="post" action="problema2.php">
            Ingrese las pulgadas: 
            <input type="text" name="pulgadas" id="pulgadas"><br>

            <input type="submit" value="Convertir">
        </form>
    </body>
</html>

<?php
if (isset($_POST['pulgadas'])) {
    $pulgadas = $_POST['pulgadas'];
    if (is_numeric($pulgadas)) {
        $centimetros = $pulgadas * 2.54;
        echo "<br>Resultado: $centimetros centímetros";
    } else {
        echo "<br>Por favor ingrese un valor numérico válido.";
    }
}
?>