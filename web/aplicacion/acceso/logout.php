<?php 
/**
 * Cerrar sesión 
 * Solo quita el registro del usuario validado
 */
include_once(dirname(__FILE__). "/../../cabecera.php");
$acceso->quitarRegistroUsuario();
header("Location: /index.php");
exit;