<html>
<head>
    <title>Formulario de entrada del dato</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f8;
        }

        form {
            width: 300px;
            margin: 100px auto 20px auto;
            padding: 20px;
            background-color: #ffffff;
            border-radius: 10px;
            box-shadow: 0px 0px 10px rgba(0,0,0,0.1);
        }

        input[type="text"] {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        input[type="submit"] {
            width: 100%;
            padding: 10px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        input[type="submit"]:hover {
            background-color: #45a049;
        }

        .resultado {
            width: 300px;
            margin: 0 auto;
            padding: 15px;
            text-align: center;
            background-color: #e8f5e9;
            border-radius: 10px;
            box-shadow: 0px 0px 8px rgba(0,0,0,0.1);
            font-weight: bold;
        }
    </style>
</head>

<body>

    <form method="post" action="">
        Ingrese su nombre:
        <input type="text" name="nombre" id="nombre">

        Ingrese su edad:
        <input type="text" name="edad" id="edad">

        <input type="submit" value="Confirmar">
    </form>

    <?php
    if (isset($_REQUEST['nombre']) && isset($_POST['edad'])) {
        echo "<div class='resultado'>";

        $Nombre = ucfirst($_REQUEST['nombre']);
        echo "El nombre es: $Nombre.<br>";

        $Edad = $_POST["edad"];
        if (filter_var($Edad, FILTER_VALIDATE_INT) !== false) {
            if ($Edad >= 18) {
                echo "Usted puede votar en las proximas elecciones 2028.";
            } else {
                echo "Usted no es mayor de edad.";
            }
        } else {
            echo "Por favor ingrese una edad válida (número entero).";
        }

        echo "</div>";
    }
    ?>

</body>
</html>