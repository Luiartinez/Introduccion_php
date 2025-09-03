<!DOCTYPE html>
<html lang="es">
<head>
   <title>Variables predefinidas</title>
   <meta charset="utf-8" />
   <meta name="viewport" 
       content="width=device-width,user-scalable=no,initial-scale=1.0,maximum-scale=1.0,minimum-scale=1.0" />
   <link rel="stylesheet" href="css/predefinidas.css" />
   <script src="js/modernizr.custom.lite.js"></script>
</head>
<body>
   <?php
   printf("<div id=\"contenedor\">\n");
   printf("<header>\n");
   printf("\t<h1>Variables predefinidas - Matrices superglobales</h1>\n");
   printf("\t<img src=\"img/bg-header.png\" alt=\"Variables predefinidas\" title=\"Variables predefinidas\">\n");
   printf("</header>\n");
   printf("<section>\n");
   printf("<article>\n");
   printf("\t<p>En esta página se ilustrará cómo se utilizan algunas variables predefinidas\n");
   printf("\t\ten el lenguaje PHP. Estas variables están disponibles para cualquier script\n");
   printf("\t\tque se ejecute y las utilice.</p>\n");
   printf("\t<p>El valor de estas variables dependerá del servidor sobre el que se ejecuten, \n");
   printf("\t\tde la versión de este y de la configuración que tenga.</p>\n");
   printf("<h3>Ejemplos de utilización:</h3>\n");
   printf("<ul><b>El nombre del servidor donde se está ejecutando este script es: <b>\$_SERVER['SERVER_NAME'] . $x</li></br></li>\n", $_SERVER['SERVER_NAME']);
   printf("<li>El puerto del servidor web para la comunicación <b>\$_SERVER['SERVER_PORT'] . $x</li></br></li>\n", $_SERVER['SERVER_PORT']);
   printf("<li>El software que está utilizando es: <b>\$_SERVER['SERVER_SOFTWARE'] . $x</li></br></li>\n", $_SERVER['SERVER_SOFTWARE']);
   printf("<li>El protocolo de comunicación utilizado por el servidor web para la página solicitada <b>\$_SERVER['SERVER_PROTOCOL'] . $x</li></br></li>\n", $_SERVER['SERVER_PROTOCOL']);
   printf("<li>El puerto de la página desde que el servidor web para la comunicación HTTP es: <b>\$_SERVER['SERVER_PORT'] . $x</li></br></li>\n", $_SERVER['SERVER_PORT']);
   printf("<li>El nombre del servidor donde se está ejecutando este script <b>\$_SERVER['SERVER_NAME'] . $x</li></br></li>\n", $_SERVER['SERVER_NAME']);
   printf("<li>La ruta del script actual en el servidor es: <b>\$_SERVER['SCRIPT_NAME'] . $x</li></br></li>\n", $_SERVER['SCRIPT_NAME']);
   printf("<li>El nombre del archivo que se está ejecutando actualmente: <b>\$_SERVER['SCRIPT_FILENAME'] . $x</li></br></li>\n", $_SERVER['SCRIPT_FILENAME']);

   $query_string = !empty($_SERVER['QUERY_STRING']) ? $_SERVER['QUERY_STRING'] : "(no existe)";
   printf("<li>La lista de parámetros de la petición de la página (si no existe devuelve vacío): <b>\$_SERVER['QUERY_STRING'] . $x</li></br></li>\n", $query_string);
   printf("<li>El URL que se empleó para acceder a la página es: <b>\$_SERVER['REQUEST_URI'] . $x</li></br></li>\n", $_SERVER['REQUEST_URI']);
   printf("<li>El puerto remoto empleado por el equipo del usuario para comunicarse con el servidor es: <b>\$_SERVER['REMOTE_PORT'] . $x</li></br></li>\n",
   $_SERVER['REMOTE_PORT']);
   ?>
   printf("<li>El idioma definido por el navegador de tu computadora es: <b>\$_SERVER['HTTP_ACCEPT_LANGUAGE'] . $x</li></br></li>\n",
   $_SERVER['HTTP_ACCEPT_LANGUAGE']);
   ?>
   printf("<li>Estás viendo esta página en un navegador: <b>\$_SERVER['HTTP_USER_AGENT'] . $x</li></br></li>\n", $_SERVER['HTTP_USER_AGENT']);
   printf("<li>El puerto de comunicación con el servidor de la computadora que está utilizando es: <b>\$_SERVER['REMOTE_PORT'] . $x</li></br></li>\n",
   $_SERVER['REMOTE_PORT']);
   ?>
   printf("<li>La ubicación y el nombre del archivo que contiene el script que estás ejecutando es: <b>\$_SERVER['PHP_SELF'] . $x</li></br></li><b></ul>",
   $_SERVER['PHP_SELF']);
   ?>
   printf("</article>\n");
   printf("</section>\n");
   printf("</div>\n");
   ?>
</body>
</html>