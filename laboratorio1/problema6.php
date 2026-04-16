<html>
<head>
    <title>Calculadora</title>
    <style>
        body {
            font-family: Arial;
            text-align: center;
            margin-top: 50px;
            background-color: #f4f6f9;
        }

        form {
            display: inline-block;
            padding: 20px;
            border: 1px solid #ccc;
            border-radius: 10px;
            background-color: #ffffff;
            box-shadow: 0px 4px 8px rgba(0,0,0,0.1);
        }

        input, select {
            margin: 10px;
            padding: 8px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }

        input[type="submit"] {
            background-color: #673AB7;
            color: white;
            border: none;
            cursor: pointer;
        }

        input[type="submit"]:hover {
            background-color: #5e35b1;
        }

        .resultado {
            margin-top: 20px;
            padding: 15px;
            display: inline-block;
            background-color: #ede7f6;
            border: 1px solid #673AB7;
            border-radius: 10px;
            color: #4527a0;
            font-weight: bold;
        }

        .error {
            margin-top: 20px;
            padding: 15px;
            display: inline-block;
            background-color: #fdecea;
            border: 1px solid #e53935;
            border-radius: 10px;
            color: #c62828;
            font-weight: bold;
        }
    </style>
</head>

<body>

    <form method="post" action="">
        <h2>Calculadora</h2>

        Número 1:<br>
        <input type="text" name="num1" id="num1"><br>

        Número 2:<br>
        <input type="text" name="num2" id="num2"><br>

        Operación:<br>
        <select name="operacion">
            <option value="suma">Suma</option>
            <option value="resta">Resta</option>
            <option value="multiplicacion">Multiplicación</option>
        </select><br>

        <input type="submit" value="Calcular">
    </form>

    <br>

    <?php
    if (isset($_POST['num1']) && isset($_POST['num2']) && isset($_POST['operacion'])) {
        $num1 = $_POST['num1'];
        $num2 = $_POST['num2'];
        $operacion = $_POST['operacion'];

        if (is_numeric($num1) && is_numeric($num2)) {

            if ($operacion == "suma") {
                $resultado = $num1 + $num2;
            } elseif ($operacion == "resta") {
                $resultado = $num1 - $num2;
            } elseif ($operacion == "multiplicacion") {
                $resultado = $num1 * $num2;
            }

            echo "<div class='resultado'>";
            echo "Resultado: " . number_format($resultado, 2);
            echo "</div>";

        } else {
            echo "<div class='error'>";
            echo "Por favor ingrese números válidos.";
            echo "</div>";
        }
    }
    ?>

</body>
</html>