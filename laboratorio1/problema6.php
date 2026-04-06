<html>
    <head>
        <title>Calculadora</title>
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
            input, select {
                margin: 10px;
                padding: 5px;
            }
        </style>
    </head>
    <body>
        <form method="post" action="problema6.php">
            Número 1: 
            <input type="text" name="num1" id="num1"><br>
            Número 2: 
            <input type="text" name="num2" id="num2"><br>
            Operación:
            <select name="operacion">
                <option value="suma">Suma</option>
                <option value="resta">Resta</option>
                <option value="multiplicacion">Multiplicación</option>
            </select><br>
            <input type="submit" value="Calcular">
        </form>
    </body>
</html>

<?php
if (isset($_POST['num1']) && isset($_POST['num2']) && isset($_POST['operacion'])) {
    $num1 = $_POST['num1'];
    $num2 = $_POST['num2'];
    $operacion = $_POST['operacion'];
    if (is_numeric($num1) && is_numeric($num2)) {
        if ($operacion == "suma") {
            $resultado = $num1 + $num2;
            echo "<br>Resultado:$resultado";
        } elseif ($operacion == "resta") {
            $resultado = $num1 - $num2;
            echo "<br>Resultado:$resultado";
        } elseif ($operacion == "multiplicacion") {
            $resultado = $num1 * $num2;
            echo "<br>Resultado:$resultado";
        }
    } else {
        echo "<br>Por favor ingrese números válidos.";
    }
}
?>