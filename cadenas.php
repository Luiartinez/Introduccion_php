<!DOCTYPE html>
<html lang="es">
<head>
    <title>Tipos de datos en PHP</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,user-scalable=no, initial-scale=1.0,maximum-scale=1.0,minimum-scale=1.0">
    <link rel="stylesheet" href="css/cadenas.css" />
</head>
<body>
<?php
    $title = "Tipos de datos en PHP";
    printf("<header>\n");
    printf("<h1>%title</h1>\n");
    printf("</header>\n");
    
    // varios tipos de números
    $a = 536; # número decimal
    $a = -256; # un número decimal negativo
    $a = 0123; # número octal (equivalente al 83 decimal)
    $a = 0x1A; # número hexadecimal (equivalente al 26 decimal)
    echo "<section>\n";
    echo "<article>\n";
    echo "<h2>\nVista hexadecimal</br>\n";
    
    //ejemplos de números con punto decimal
    $a = 1.234;
    $a = 1.2e3;
    $a = 7E-10; // (notación científica)
    echo "</article>\n";
    
    //ejemplos con cadenas de texto
    $proverbio = <<<PRO
        <article>
        <h2>
        "Aquel que pregunta es un tonto por un momento,
        pero el que no pregunta, permanecerá tonto para siempre."
        </h2>
        </article>
PRO;
    
    $str = <<<EDQ
        <p>
        Este es un ejemplo de cadena extendida multilas líneas
        usando sintaxis de documento incrustado, conocida también como
        sintaxis HERE DOC usada en el lenguaje Perl.(or ?? )proverbio
        </p>
        </body>
EDQ;
    
    $str4 = "responsive\n";
    $str4 .= "está es el curso de ";
    $str4 .= "Desarrollo de Aplicaciones Web con Software Interpretado en el Servidor.</span>\n";
    printf("<article>\n");
    printf("<h2>Bienvenida: %s</h2>\n", $str4);
    echo $str;
    echo "</article>\n";
    echo "</section>\n";
?>

<?php
$doctype = "<!DOCTYPE html>\n";
echo $doctype;
$html = "<html lang=\"es\">\n";
$html .= "<head>\n";
$html .= "\t<title>Generación de código HTML con PHP</title>\n";
$html .= "\t<meta charset=\"utf-8\">\n";
$html .= "\t<meta name=\"viewport\" content=\"width=device-width,user-scalable=no,initial-scale=1.0,maximum-scale=1.0,minimum-scale=1.0\"/>\n";
$html .= "\t<link rel=\"stylesheet\" href=\"http://fonts.googleapis.com/css?family=Hammersmith+One\" />\n";
$html .= "\t<link rel=\"stylesheet\" href=\"http://fonts.googleapis.com/css?family=Hammersmith+One\" />\n";
$html .= "\t<script src=\"js/modernizr.custom.lis.js\"></script>\n";
//Agregando estilo
$html .= "\t<style type=\"text/css\">\n";
$html .= "\tbody {\n";
$html .= "\t\tbackground-image:url(img/normaltapiz.gif);\n";
$html .= "\t\tbackground-repeat:repeat-y;\n";
$html .= "\t\tbackground-color:#DFFCF6;\n";
$html .= "\t\tfont-size:16px;\n";
$html .= "\t\tmargin-left:175px;\n";
$html .= "\t}\n";
$html .= "\th1 {\n";
$html .= "\t\ttext-align:center;\n";
$html .= "\t\tfont-family:\"Hammersmith One\";\n";
$html .= "\t\tfont-weight:900;\n";
$html .= "\t\tfont-size:2.5em;\n";
$html .= "\t\tcolor:#163090;\n";
$html .= "\t}\n";
$html .= "\tul {\n";
$html .= "\t\tlist-style-type: none;\n";
$html .= "\t\tmargin: 0px;\n";
$html .= "\t}\n";
$html .= "\tul li {\n";
$html .= "\t\tbackground-image: url(img/blue-apple.gif);\n";
$html .= "\t\tbackground-repeat: no-repeat;\n";
$html .= "\t\tbackground-position: 0 center;\n";
$html .= "\t\tpadding-left: 20px;\n";
$html .= "\t}\n";
$html .= "\tp,li {\n";
$html .= "\t\tfont-family:\"Century Gothic\";\n";
$html .= "\t\tfont-weight:400;\n";
$html .= "\t\tfont-size:1em;\n";
$html .= "\t\tcolor:#16309a;\n";
$html .= "\t}\n";
$html .= "</style>\n";
$html .= "</head>\n";
$html .= "<body>\n";
$html .= "<header>\n";
$html .= "\t<h1>Tecnologias del lado del servidor</h1>\n";
$html .= "</header>\n";
$html .= "<section>\n";
$html .= "<article>\n";
$html .= "\t<p>\n";
$html .= "\t\tExisten varias tecnologias, entre ellas lenguajes, \n";
$html .= "\t\tpara realizar scripts que se \n";
$html .= "\t\tejecutan del lado del servidor. \n";
$html .= "\t\tEntre los más destacados podemos mencionar:\n";
$html .= "\t</p>\n";
$html .= "\t<ul>\n";
$html .= "\t\t<li>PHP (Hypertext PreProcessor)</li>\n";
$html .= "\t\t<li>ASP (Active Server Pages)</li>\n";
$html .= "\t\t<li>JSP (Java Servlet Pages)</li>\n";
$html .= "\t\t<li>CGI (Common Gateway Interface)</li>\n";
$html .= "\t</ul>\n";
$html .= "</article>\n";
$html .= "</section>\n";
$html .= "</body>\n";
$html .= "</html>\n";
echo $html;
?>
</body>
</html>