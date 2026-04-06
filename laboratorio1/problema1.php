<html>
    <head>
        <title>Área de una Circunferencia</title>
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
        <form method="post" action="problema1.php">
            Ingrese el radio: 
            <input type="text" name="radio" id="radio"><br>
            <input type="submit" value="Calcular">
        </form>
    </body>
</html>

<?php
if (isset($_POST['radio'])) {
    $radio = $_POST['radio'];
    if (is_numeric($radio)) {
        $area = pi() * pow($radio, 2);
        $perimetro = 2 * pi() * $radio;
        echo "<br>El área de la circunferencia es: " . number_format($area, 2);
        echo "<br>El perímetro de la circunferencia es: " . number_format($perimetro, 2);
    } else {
        echo "<br>Por favor ingrese un valor numérico válido.";
    }
}
?>