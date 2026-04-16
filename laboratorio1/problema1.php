<html>
<head>
    <title>Área de una Circunferencia</title>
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

        input[type="text"] {
            margin: 10px;
            padding: 8px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }

        input[type="submit"] {
            padding: 8px 15px;
            border: none;
            border-radius: 5px;
            background-color: #4CAF50;
            color: white;
            cursor: pointer;
        }

        input[type="submit"]:hover {
            background-color: #45a049;
        }

        .resultado {
            margin-top: 20px;
            padding: 15px;
            display: inline-block;
            background-color: #e8f5e9;
            border: 1px solid #4CAF50;
            border-radius: 10px;
            color: #2e7d32;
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
        <h2>Calcular Área y Perímetro</h2>
        Ingrese el radio: <br>
        <input type="text" name="radio" id="radio"><br>
        <input type="submit" value="Calcular">
    </form>

    <br>

    <?php
    if (isset($_POST['radio'])) {
        $radio = $_POST['radio'];

        if (is_numeric($radio)) {
            $area = pi() * pow($radio, 2);
            $perimetro = 2 * pi() * $radio;

            echo "<div class='resultado'>";
            echo "El área de la circunferencia es: " . number_format($area, 2) . "<br>";
            echo "El perímetro de la circunferencia es: " . number_format($perimetro, 2);
            echo "</div>";
        } else {
            echo "<div class='error'>";
            echo "Por favor ingrese un valor numérico válido.";
            echo "</div>";
        }
    }
    ?>

</body>
</html>