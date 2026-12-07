<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calcula valores del formulario</title>
</head>
    <body>
    <?php
        if ($_REQUEST['operacion'] == 'sumar') {
            $calculo = $_REQUEST['number1'] + $_REQUEST['number2'];
            $op = "+";
        } else {
        $calculo = $_REQUEST['number1'] - $_REQUEST['number2'];
        $op = "-";
        }
        echo $_REQUEST['number1'] . " " . $op . " " . $_REQUEST['number2'] . " = " . $calculo;
    ?>
</body>
</html>
