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
 * Filtro de borrado y de ordenación
 */
const OPCIONES_BORRADO = [
    "todos"=>"Todos",
    "si"=>"Sí",
    "no"=>"No"
];
const OPCIONES_ORDEN = [
    "nick"=>"Nick",
    "nombre"=>"Nombre",
    "fecha_nacimiento"=>"Fecha nacimiento",
    "provincia"=>"Provincia"
];

/**
 * Valores del filtro
 */
$filtro=[
    "nick"=>"",
    "provincia"=>"",
    "borrado"=>"todos",
    "orden"=>"nick"
];
if(isset($_POST["filtrar"])){
    $filtro["nick"]=isset($_POST["nick"])?mb_trim($_POST["nick"]):"";
    if (!validaCadena($filtro["nick"], 50, "")){
        $filtro["nick"] = "";
    }
    $filtro["provincia"]=isset($_POST["provincia"])?trim($_POST["provincia"]):"";
    if (!validaCadena($filtro["provincia"], 30, "")){
        $filtro["provincia"]="";
    }
 
    $filtro["borrado"]=isset($_POST["borrado"]) ? $_POST["borrado"]:"todos";
    if (!validaRango($filtro["borrado"], OPCIONES_BORRADO, 2)) {
        $filtro["borrado"]="todos";
    }
 
    $filtro["orden"]=isset($_POST["orden"])?$_POST["orden"]:"nick";
    if (!validaRango($filtro["orden"], OPCIONES_ORDEN, 2)) {
        $filtro["orden"]="nick";
    }
}
/*
 * Conexión a la base de datos con los datos de acceso_bd.php 
 */
$conexion=new mysqli($bdServidor, $bdUsuario, $bdContrasenia, $bd);
if ($conexion->connect_errno) {
    paginaError("No se ha podido conectar con la base de datos");
    exit;
}
$conexion->set_charset("utf8");

/**
 * Consulta de los usuarios con el filtro y la ordenación que se ha elegido
 */
$sentencia="SELECT cod_usuario, nick, nombre, fecha_nacimiento, provincia, borrado, foto " .
                "FROM usuarios WHERE 1=1";
if($filtro["nick"]!==""){
    $sentencia.=" AND nick LIKE '%" . $conexion->escape_string($filtro["nick"]) . "%'";
}
if($filtro["provincia"]!==""){
    $sentencia.=" AND provincia LIKE '%" . $conexion->escape_string($filtro["provincia"]) . "%'";
}
if($filtro["borrado"]==="si"){
    $sentencia.=" AND borrado=1";
}
else if($filtro["borrado"]==="no"){
    $sentencia.=" AND borrado=0";
}
$sentencia.=" ORDER BY " . $filtro["orden"];
 
$consulta = $conexion->query($sentencia);
if($conexion->errno!=0){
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
    "filtro"=>$filtro,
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
    <form action="/aplicacion/usuarios/index.php" method="post">
        <fieldset>
            <legend>Filtrado de Usuarios</legend>
            <label for="nick">Nick:</label>
            <input type="text" id="nick" name="nick" value="<?php echo $datos["filtro"]["nick"]?>">
            <br>
            <label for="provincia">Provincia:</label>
            <input type="text" id="provincia" name="provincia" value="<?php echo $datos["filtro"]["provincia"]?>">
            <br>
            <label for="borrado">Borrado:</label>
            <select id="borrado" name="borrado">
                <?php
                foreach (OPCIONES_BORRADO as $valor => $texto) {
                    $seleccionado=($valor===$datos["filtro"]["borrado"])?" selected":"";
                    echo "<option value='" . $valor . "'" . $seleccionado . ">" . $texto . "</option>";
                }
                ?>
            </select>
            <br>
            <label for="orden">Ordenar por:</label>
            <select id="orden" name="orden">
                <?php
                foreach (OPCIONES_ORDEN as $valor => $texto) {
                    $seleccionado=($valor===$datos["filtro"]["orden"])?" selected":"";
                    echo "<option value='" . $valor . "'" . $seleccionado . ">" . $texto . "</option>";
                }
                ?>
            </select>
            <br><br>
            <input type="submit" name="filtrar" value="Filtrar">
        </fieldset>
    </form>
    <br>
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