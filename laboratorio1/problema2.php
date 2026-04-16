<html>
<head>
    <title>Convertidor de Pulgadas a Centímetros</title>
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
            background-color: #2196F3;
            color: white;
            cursor: pointer;
        }

        input[type="submit"]:hover {
            background-color: #1976D2;
        }

        .resultado {
            margin-top: 20px;
            padding: 15px;
            display: inline-block;
            background-color: #e3f2fd;
            border: 1px solid #2196F3;
            border-radius: 10px;
            color: #0d47a1;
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
        <h2>Convertidor</h2>
        Ingrese las pulgadas: <br>
        <input type="text" name="pulgadas" id="pulgadas"><br>
        <input type="submit" value="Convertir">
    </form>

    <br>

    <?php
    if (isset($_POST['pulgadas'])) {
        $pulgadas = $_POST['pulgadas'];

        if (is_numeric($pulgadas)) {
            $centimetros = $pulgadas * 2.54;

            echo "<div class='resultado'>";
            echo "Resultado: " . number_format($centimetros, 2) . " centímetros";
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