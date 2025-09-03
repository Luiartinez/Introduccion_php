<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Parte HTML y parte PHP</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>Demonstracion HTML y PHP</h1>
        </header>
        
        <!-- Parte de la página web generada con HTML -->
        <main>
            <article id="html">
                <div class="text">
                    <p>
                        &lt;!DOCTYPE html&gt;<br/>
                        &lt;html&gt;<br/>
                        ...
                    </p>
                    <p>Parte de HTML normal.</p>
                     <div class="img">
                    <img src="https://cdn-icons-png.flaticon.com/512/732/732212.png" alt="Logo de HTML5">
                </div>
                </div>
            </article>
              <?php
            // Parte de la página generada con lenguaje PHP
            echo "<article id=\"php\">\n";
            echo "<h2>Parte PHP</h2>\n";
            echo "<div class=\"text\">\n";
            echo "<p>&lt;?php<br />\n";
            echo "...<br />\n";
            echo "Parte con PHP.</p>\n";
            echo "<p>?&gt;</p>\n";
            echo "</div>\n";
            echo "<div class=\"img\">\n";
            echo "<img src=\"https://cdn-icons-png.flaticon.com/512/919/919830.png\" alt=\"Logo de PHP\" />\n";
            echo "</div>\n";
            echo "</article>\n";
            ?>            
            <!-- Aquí iría la parte PHP -->
        </main>
         <footer>
            <div class="text">
                <p>
                <?php echo "Facultad de Ingeniería - Desarrollo de Aplicaciones Web con Software Interpretado en el Servidor"; ?>
                </p>
            </div>
        </footer>
    </div>
    <!-- fin del div class="container" -->
    </div>
</body>
</html>