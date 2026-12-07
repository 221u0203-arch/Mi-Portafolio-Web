<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ciclos</title>
</head>
<body>

<?php

echo "Ciclo FOR";

for ($i = 1; $i <= 5; $i++) {
    echo "<br>";
    echo $i;
}

echo "<br>";
echo "Ciclo WHILE";

$var = 1;

while ($var <= 5) {
    echo "<br>";
    echo $var;
    $var++;
}

echo "<br>";
echo "Ciclo DO";

$variable = 1;

do {
    echo "<br>";
    echo $variable;
    $variable++;
} while ($variable <= 5);

?>

</body>
</html>
