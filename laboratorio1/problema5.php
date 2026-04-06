<html>
    <head>
        <title>Formulario de entrada del dato</title>
    </head>
    <body>
        <form method="post" action="problema5.php">
            Ingrese su nombre: <input type="text" name="nombre" id="nombre"><br>
            <br>
            <br>
            Ingrese su edad: <input type="text" name="edad" id="edad"><br>
            <br>
            <br>
            <input type="submit" value="confirmar">
        </form>
    </body>
</html>

<?php
if (isset($_REQUEST['nombre']) && isset($_POST['edad'])) {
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
}
?>