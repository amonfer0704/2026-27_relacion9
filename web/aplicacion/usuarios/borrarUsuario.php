<?php 
include_once(dirname(__FILE__) . "/../../cabecera.php");
 
//controlador
 
/**
 * Control de acceso: borrar necesita los permisos 2 y 3
 */
if(!$acceso->hayUsuario()){
    header("Location: /aplicacion/acceso/login.php");
    exit;
}
if(!$acceso->puedePermiso(2) || !$acceso->puedePermiso(3)){
    paginaError("No tienes permiso para entrar en esta página");
    exit;
}
 
/**
 * Barra de ubicación
 */
$barra=[
    [
        "TEXTO"=>"Inicio",
        "ENLACE"=>"/index.php"
    ],
    [
        "TEXTO"=>"Usuarios",
        "ENLACE"=>"/aplicacion/usuarios/index.php"
    ],
    [
        "TEXTO"=>"Borrar usuario"
    ]
];
 
/**
 * Foto que se muestra cuando un usuario no tiene ninguna
 */
const FOTO="/imagenes/fotos/defecto.png";
 
/**
 * Id del usuario que se va a borrar
 */
$id=0;
if(isset($_REQUEST["id"])){
    try{
        $id=$_REQUEST["id"];
        if(!validaEntero($id, 1, 10000000, 0)){
            $id=0;
        }
    }
    catch(TypeError $e){
        $id=0;
    }
}
if($id===0){
    paginaError("El usuario indicado no es válido");
    exit;
}
 
/**
 * Conexión a la base de datos con los datos de acceso_bd.php
 */
$conexion=new mysqli($bdServidor, $bdUsuario, $bdContrasenia, $bd);
if($conexion->connect_errno){
    paginaError("No se ha podido conectar con la base de datos");
    exit;
}
$conexion->set_charset("utf8");
 
/**
 * Datos del usuario
 */
$sentencia=$conexion->prepare("SELECT * FROM usuarios WHERE cod_usuario=?");
if($conexion->errno!=0){
    paginaError("Error al consultar el usuario");
    exit;
}
$sentencia->bind_param("i", $id);
$sentencia->execute();
$consulta=$sentencia->get_result();
$usuario=$consulta->fetch_assoc();
 
if(is_null($usuario)){
    $conexion->close();
    paginaError("El usuario indicado no existe");
    exit;
}

/**
 * Código del usuario
 */
$codAcl=$acl->getCodUsuario($usuario["nick"]);
 
$mensaje="";

/**
 * Borrado al pulsar el botón
 */
if(isset($_POST["borrar"])){
    if($usuario["nick"]===$acceso->getNick()){
        $mensaje="No puedes borrar el usuario con el que has iniciado sesión";
    }
    else{
        $sentencia=$conexion->prepare("UPDATE usuarios SET borrado=1 WHERE cod_usuario=?");
        $sentencia->bind_param("i", $id);
        $sentencia->execute();
 
        if($conexion->errno!=0){
            $mensaje="No se ha podido borrar el usuario";
        }
        else{
            if($codAcl!==false){
                $acl->setBorrado($codAcl, true);
            }
            $conexion->close();
            header("Location: /aplicacion/usuarios/index.php");
            exit;
        }
    }
}
$conexion->close();
 
/**
 * Datos preparados para mostrar
 */
$fecha=DateTime::createFromFormat("Y-m-d", $usuario["fecha_nacimiento"]);
$usuario["fecha_nacimiento"]=$fecha->format("d/m/Y");
 
if($usuario["foto"]===""){
    $usuario["foto"]=FOTO;
}
else{
    $usuario["foto"]="/imagenes/fotos/" . $usuario["foto"];
}
 
/**
 * Datos para la vista
 */
$datos=[
    "usuario"=>$usuario,
    "yaBorrado"=>$usuario["borrado"]==1,
    "mensaje"=>$mensaje
];
 
//dibuja la plantilla de la vista
inicioCabecera("Borrar usuario");
cabecera();
finCabecera();
inicioCuerpo("Relación 9", $barra);
cuerpo($datos);  //llamo a la vista
finCuerpo();
// **********************************************************
 
//vista
 
function cabecera(): void 
{
}
 
function cuerpo(array $datos): void{
    $usuario=$datos["usuario"];
    ?>
    <h2>Borrar usuario</h2>
    <?php
    if($datos["mensaje"]!==""){
        echo "<div class='error'>" . $datos["mensaje"] . "</div>";
    }
    ?>
    <label for="nick">Nick:</label>
    <input type="text" id="nick" value="<?php echo $usuario["nick"]?>" readonly>
    <br>
    <label for="nombre">Nombre:</label>
    <input type="text" id="nombre" value="<?php echo $usuario["nombre"]?>" readonly>
    <br>
    <label for="provincia">Provincia:</label>
    <input type="text" id="provincia" value="<?php echo $usuario["provincia"]?>" readonly>
    <br>
    <label for="fecha">Fecha Nacimiento:</label>
    <input type="text" id="fecha" value="<?php echo $usuario["fecha_nacimiento"]?>" readonly>
    <br><br>
    <img src="<?php echo $usuario["foto"]?>" alt="Foto" width="100" height="100">
    <br><br>
    <?php
    if($datos["yaBorrado"]){
        echo "<p>Este usuario ya está borrado.</p>";
    }
    else{
        ?>
        <p>¿Seguro que quieres borrar este usuario?</p>
        <form method="post" action="/aplicacion/usuarios/borrarUsuario.php">
            <input type="hidden" name="id" value="<?php echo $usuario["cod_usuario"]?>">
            <input type="submit" name="borrar" value="Borrar">
        </form>
        <?php
    }
    ?>
    <br>
    <a href="/aplicacion/usuarios/verUsuario.php?id=<?php echo $usuario["cod_usuario"]?>">
        <img src="/imagenes/24x24/ver.png" alt="Ver">Ver Usuario
    </a>
    <a href="/aplicacion/usuarios/index.php">Volver a usuarios</a>
    <?php
}