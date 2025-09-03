<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Conversión de cadenas</title>
    <link rel="stylesheet" href="css/fonts.css" />
    <link rel="stylesheet" href="css/estilos2.css" />
</head>
<body>
<?php
    // Definir constantes y variables
    define("SALTO", "<br>\n");
    $val = 20;       // número entero
    $str = "50";     // cadena
    $cad = "Hola";   // cadena extra
    $num = 100;      // número extra

    // Creando el contenedor
    echo "<div>\n";

    // Header
    echo "<header>\n";
    echo "\t<h1>Trabajando con los tipos de datos de PHP</h1>\n";
    echo "\t<h2>Versión: 1.0</h2>\n";
    echo "\t<h3>Operaciones</h3>\n";
    echo "\t<h3>Val = ". $val ."</h3>\n";
    echo "\t<h3>Str = ". $str ."</h3>\n";
    echo "\t<h3>Cad = ". $cad ."</h3>\n";
    echo "\t<h3>Num = ". $num ."</h3>\n";
    echo "</header>\n";

    echo "<main>\n<section>\n";

    // Primera operación
    $conca1 = $val . $val;
    echo "<article>\n";
    echo "\t<h3>Concatenación Val . Val = $conca1</h3>\n";
    echo "\t<p>Tipo de datos: <span>". gettype($conca1) ."</span></p>" . SALTO;
    echo "</article>\n";

    // Segunda operación
    $conca2 = $str . $cad;
    echo "<article>\n";
    echo "<p>El valor de \$conca2 = \$str . \$cad es: <span>$str . $cad</span></p>\n";
    echo "<p>Tipo de datos: <span>". gettype($conca2) ."</span></p>" . SALTO;
    echo "</article>\n";

    // Tercera operación
    $conca3 = $val + $cad; // "Hola" se convierte en 0
    echo "<article>\n";
    echo "<p>El valor de \$conca3 = \$val + \$cad es: <span>$conca3</span></p>\n";
    echo "<p>Tipo de datos: <span>". gettype($conca3) ."</span></p>" . SALTO;
    echo "</article>\n";

    // Cuarta operación
    $conca4 = $val + $str;
    echo "<article>\n";
    echo "<p>El valor de \$conca4 = \$val + \$str es: <span>$conca4</span></p>\n";
    echo "<p>Tipo de datos: <span>". gettype($conca4) ."</span></p>" . SALTO;
    echo "</article>\n";

    // Quinta operación
    $concat = $cad + $str;
    echo "<article>\n";
    echo "<p>El valor de \$concat = \$cad + \$str es: <span>$concat</span></p>\n";
    echo "<p>Tipo de datos: <span>". gettype($concat) ."</span></p>" . SALTO;
    echo "</article>\n";

    // Sexta operación
    $concat = $num + $str;
    echo "<article>\n";
    echo "<p>El valor de \$concat = \$num + \$str es: <span>$concat</span></p>\n";
    echo "<p>Tipo de datos: <span>". gettype($concat) ."</span></p>" . SALTO;
    echo "</article>\n";

    // Séptima operación
    $concat = $num + $cad;
    echo "<article>\n";
    echo "<p>El valor de \$concat = \$num + \$cad es: <span>$concat</span></p>\n";
    echo "<p>Tipo de datos: <span>". gettype($concat) ."</span></p>" . SALTO;
    echo "</article>\n";

    echo "</section>\n</main>\n";
    echo "</div>\n";
?>
</body>
</html>
