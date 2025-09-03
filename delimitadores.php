<!DOCTYPE html>
<html lang="es">
<head>
    <title>Delimitadores de código PHP</title>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0"/>
    <link rel="stylesheet" href="css/fonts.css"/>
    <link rel="stylesheet" href="css/tabs.css"/>
    <link rel="stylesheet" href="css/delimiters.css"/>
    <script src="js/modernirr.custom.lis.js"></script>
</head>

<body>
    <header>
    <h1>Los delimitadores de código PHP</h1>
    </header>
    <section>
    <article>
echo "<div>\n";
echo "<p class=\"shorttag\">";
echo "Este texto también está escrito con PHP, utilizando las etiquetas ";
echo "cortas, <br>\n que son: &lt;? ... ?&gt;";
echo "</p>\n";
echo "</div>\n";
echo "</div>\n";
    <div class="contenedor-tabs">
    <?php
    echo "<span class=\"diana\" id=\"una\"></span>\n";
    echo "<div class=\"tab\">\n";
    echo "<a href=\"#una\" class=\"tab-e\">Estilo XML</a>\n";
    echo "<div class=\"first\">\n";
    echo "<p class=\"wmtan\">";
    echo "Este texto está escrito en PHP, utilizando las etiquetas más ";
    echo "usuales y recomendadas para delimitar el código PHP, que son: ";
    echo "&lt;?php ... ?&gt;.<br>\n";
    echo "</p>\n";
    echo "</div>\n";
    echo "</div>\n";

    echo "<span class=\"diana\" id=\"tres\"></span>\n";
    echo "<div class=\"tab\">\n";
    echo "<a href=\"#tres\" class=\"tab-e\">Etiquetas cortas</a>\n";
    echo "<div>\n";
    echo "<p class=\"shorttag\">";
    echo "Este texto también está escrito con PHP, utilizando las etiquetas ";
    echo "cortas, <br>\n que son: &lt;? ... ?&gt;";
    echo "</p>\n";
    echo "</div>\n";
    echo "</div>\n";
    ?>
    </div>
</article>
<article class="paragraph">
<p>

Usted está en la libertad de decidir cuál de estos delimitadores utilizará en sus scripts PHP. Sin embargo, la recomendación es utilizar siempre el primer tipo de delimitadores, conocido como delimitador estilo XML, a menos que no tenga otra opción.

</p>
</article>
</section>
</body>
</html>