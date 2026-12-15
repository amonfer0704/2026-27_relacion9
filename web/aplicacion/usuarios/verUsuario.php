<?php 
include_once(dirname(__FILE__) . "/../../cabecera.php");
 
//controlador
 
/**
 * Control de acceso para que solo entren usuarios registrados con permiso 2
 */
if(!$acceso->hayUsuario()){
    header("Location: /aplicacion/acceso/login.php");
    exit;
}
if(!$acceso->puedePermiso(2)){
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
        "TEXTO"=>"Ver usuario"
    ]
];
 
/**
 * Foto que se muestra cuando un usuario no tiene ninguna
 */
const FOTO="/imagenes/fotos/defecto.png";
 
/**
 * Id del usuario que se usa en la URL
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
 * Consulta del usuario preparada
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
$conexion->close();
 
if(is_null($usuario)){
    paginaError("El usuario indicado no existe");
    exit;
}

/**
 * Preparar los datos como se van a mostrar en la página
 */
$fecha=DateTime::createFromFormat("Y-m-d", $usuario["fecha_nacimiento"]);
$usuario["fecha_nacimiento"]=$fecha->format("d/m/Y");
 
if($usuario["borrado"]==1){
    $usuario["borrado"]="Sí";
}
else{
    $usuario["borrado"]="No";
}
 
if($usuario["foto"]===""){
    $usuario["foto"]=FOTO;
}
else{
    $usuario["foto"]="/imagenes/fotos/" . $usuario["foto"];
}

/**
 * Rol del usuario que se busca en base a su nick
 */
$usuario["role"]="";
$codAcl=$acl->getCodUsuario($usuario["nick"]);
if($codAcl!==false) {
    $codRole=$acl->getUsuarioRole($codAcl);
    $roles=$acl->dameRoles();
    if($codRole!==false && isset($roles[$codRole])){
        $usuario["role"]=$roles[$codRole];
    }
}

/**
 * Datos para la vista
 */
$datos=[
    "usuario"=>$usuario,
    "puedeEditar"=>$acceso->puedePermiso(3)
];


//dibuja la plantilla de la vista
inicioCabecera("Ver usuario");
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
    <h2>Datos del usuario</h2>
    <label for="nick">Nick:</label>
    <input type="text" id="nick" value="<?php echo $usuario["nick"]?>" readonly>
    <br>
    <label for="nombre">Nombre:</label>
    <input type="text" id="nombre" value="<?php echo $usuario["nombre"]?>" readonly>
    <br>
    <label for="nif">Nif:</label>
    <input type="text" id="nif" value="<?php echo $usuario["nif"]?>" readonly>
    <br>
    <label for="direccion">Dirección:</label>
    <input type="text" id="direccion" value="<?php echo $usuario["direccion"]?>" readonly>
    <br>
    <label for="poblacion">Población:</label>
    <input type="text" id="poblacion" value="<?php echo $usuario["poblacion"]?>" readonly>
    <br>
    <label for="provincia">Provincia:</label>
    <input type="text" id="provincia" value="<?php echo $usuario["provincia"]?>" readonly>
    <br>
    <label for="cp">Código postal:</label>
    <input type="text" id="cp" value="<?php echo $usuario["cp"]?>" readonly>
    <br>
    <label for="fecha">Fecha Nacimiento:</label>
    <input type="text" id="fecha" value="<?php echo $usuario["fecha_nacimiento"]?>" readonly>
    <br>
    <label for="role">Rol:</label>
    <input type="text" id="role" value="<?php echo $usuario["role"]?>" readonly>
    <br>
    <label for="borrado">Borrado:</label>
    <input type="text" id="borrado" value="<?php echo $usuario["borrado"]?>" readonly>
    <br><br>
    <label>Foto:</label>
    <br>
    <img src="<?php echo $usuario["foto"]?>" alt="Foto" width="100" height="100">
    <br><br>
    <?php
    if($datos["puedeEditar"]){
        ?>
        <a href="/aplicacion/usuarios/modificarUsuario.php?id=<?php echo $usuario["cod_usuario"]?>">
            <img src="/imagenes/24x24/modificar.png" alt="Modificar">Modificar Usuario
        </a>
        <br>
        <a href="/aplicacion/usuarios/borrarUsuario.php?id=<?php echo $usuario["cod_usuario"]?>">
            <img src="/imagenes/24x24/borrar.png" alt="Borrar">Borrar Usuario
        </a>
        <br>
        <?php
    }
    ?>
    <a href="/aplicacion/usuarios/index.php">Volver a usuarios</a>
    <?php
}