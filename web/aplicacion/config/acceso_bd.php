<?php 
/**
 * Datos de la conexión a la base de datos
 * Se leen de las variables de .env las cuales no se subirían a ningún sitio
 * y sería más seguro 
 */
$bdServidor = getenv("MYSQL_HOST");
$bdUsuario = getenv("MYSQL_USER");
$bdContrasenia = getenv("MYSQL_PASSWORD");
$bd = getenv("MYSQL_DATABASE");
