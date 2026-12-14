<?php

include_once(dirname(__FILE__) . "/cabecera.php");
//controlador
$barra = [
    [
        "TEXTO" => "index"
    ]
];
$usuario=getenv("MYSQL_USER");
if($acceso->hayUsuario()){
    $mensaje = "Hola, " . $acceso->getNombre() . ". Usa el menú para ir a las distintas páginas";
}
else{
    $mensaje = "Bienvenido. Inicia sesión para poder ver el resto de la aplicación";
}
/**
 * Datos para la vista
 */
$datos = [
    "mensaje" => $mensaje
];
//dibuja la plantilla de la vista
inicioCabecera("Inicio");
cabecera();
finCabecera();
inicioCuerpo("Relación 8", $barra);
cuerpo($datos);  //llamo a la vista
finCuerpo();
// **********************************************************

//vista
function cabecera() 
{}

//vista
function cuerpo(array $datos)
{
?>
    <br><br>
    <p><?php echo $datos["mensaje"]?></p>
<?php
}
