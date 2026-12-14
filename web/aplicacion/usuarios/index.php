<?php 
include_once(dirname(__FILE__) . "/../../cabecera.php");

//controlador

/**
 * Control de acceso para que solo entren usuarios registrados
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
 * Barra de ubicación e inicio
 */
$barra = [
    [
        "TEXTO" => "Inicio",
        "ENLACE" => "/index.php"
    ],
    [
        "TEXTO" => "Usuarios"
    ]
];

/**
 * Foto que se muestra cuando un usuario no tiene ninguna
 */
const FOTO="/imagenes/fotos/defecto.png";

/**
 * Conexión a la base de datos con los datos de acceso_bd.php 
 */
$conexion=new mysqli($bdServidor, $bdUsuario, $bdContrasenia, $bd);
if ($conexion->connect_errno) {
    paginaError("No se ha podido conectar con la base de datos");
    exit;
}
$conexion->set_charset("utf8");

/**
 * Consulta de todos los usuarios
 */
$sentencia = "SELECT cod_usuario, nick, nombre, fecha_nacimiento, provincia, borrado, foto " .
                "FROM usuarios";
 
$consulta = $conexion->query($sentencia);
if (!$consulta) {
    paginaError("Error al consultar los usuarios");
    exit;
}

/**
 * Se recorren las filas y se preparan los datos como se van a mostrar
 */
$usuarios=[];
while($fila=$consulta->fetch_assoc()){
    $fecha=DateTime::createFromFormat("Y-m-d", $fila["fecha_nacimiento"]);
    $fila["fecha_nacimiento"]=$fecha->format("d/m/Y");
    if($fila["borrado"]==1){
        $fila["borrado"]="Sí";
    }
    else{
        $fila["borrado"]="No";
    }
    /**
     * Foto
     */
    if($fila["foto"]===""){
        $fila["foto"]=FOTO;
    }
    else{
        $fila["foto"]="/imagenes/fotos/". $fila["foto"];
    }
    $usuarios[]=$fila;
}
$conexion->close();

/**
 * Datos para la vista
 */
$datos=[
    "usuarios"=>$usuarios,
    "puedeEditar"=>$acceso->puedePermiso(3)
];

//dibuja la plantilla de la vista
inicioCabecera("Usuarios");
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
    ?>
    <h2>Usuarios</h2>
    <table>
        <tr>
            <th>Nick</th>
            <th>Nombre</th>
            <th>Fecha Nacimiento</th>
            <th>Provincia</th>
            <th>Borrado</th>
            <th>Foto</th>
            <th>Operaciones</th>
        </tr>
        <?php 
        foreach($datos["usuarios"] as $usuario){
            ?>
            <tr>
                <td><?php echo $usuario["nick"]?></td>
                <td><?php echo $usuario["nombre"]?></td>
                <td><?php echo $usuario["fecha_nacimiento"]?></td>
                <td><?php echo $usuario["provincia"]?></td>
                <td><?php echo $usuario["borrado"]?></td>
                <td><img src="<?php echo $usuario["foto"]?>" alt="Foto" width="100" height="100"></td>
                <td><a href="/aplicacion/usuarios/verUsuario.php?id=<?php echo $usuario["cod_usuario"]?>">
                    <img src="/imagenes/24x24/ver.png" alt="Ver" title="Ver usuario">
                    </a>
                    <?php 
                    if($datos["puedeEditar"]){
                        ?>
                        <a href="/aplicacion/usuarios/modificarUsuario.php?id=<?php echo $usuario["cod_usuario"]?>">
                        <img src="/imagenes/24x24/modificar.png" alt="Modificar" title="Modificar usuario">
                        </a>
                        <a href="/aplicacion/usuarios/borrarUsuario.php?id=<?php echo $usuario["cod_usuario"]?>">
                        <img src="/imagenes/24x24/borrar.png" alt="Borrar" title="Borrar usuario">
                        </a>
                        <?php
                    }
                    ?>
                </td>
            </tr>
            <?php
        }
        ?>
    </table>
    <?php
    if($datos["puedeEditar"]){
        ?>
        <br>
        <a href="/aplicacion/usuarios/nuevoUsuario.php">
            <img src="/imagenes/24x24/nuevo.png" alt="Nuevo"> Añadir Usuario
        </a>
        <?php
    }
}