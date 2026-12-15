<?php 
include_once(dirname(__FILE__) . "/../../cabecera.php");
 
//controlador

/**
 * Control de acceso para que solo entren usuarios registrados con permiso 3
 */
if(!$acceso->hayUsuario()){
    header("Location: /aplicacion/acceso/login.php");
    exit;
}
if(!$acceso->puedePermiso(3)){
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
        "TEXTO"=>"Nuevo usuario"
    ]
];

/**
 * Tipos de imagen permitidas y la extensión
 */
const TIPOS_FOTO=[
    "image/jpeg"=>".jpg",
    "image/png"=>".png"
];

/**
 * Roles que se pueden elegir
 */
$roles=$acl->dameRoles();

/**
 * Valores para el formulario
 */
$valores=[
    "nick"=>"",
    "nombre"=>"",
    "nif"=>"",
    "direccion"=>"",
    "poblacion"=>"",
    "provincia"=>"",
    "cp"=>"",
    "fecha_nacimiento"=>"",
    "role"=>""
];

$errores=[];

if(isset($_POST["crear"])){
    $valores["nick"]=isset($_POST["nick"])?mb_strtolower(trim($_POST["nick"])):"";
    $valores["nombre"]=isset($_POST["nombre"])?mb_trim($_POST["nombre"]):"";
    $valores["nif"]=isset($_POST["nif"])?mb_trim($_POST["nif"]):"";
    $valores["direccion"]=isset($_POST["direccion"])?mb_trim($_POST["direccion"]):"";
    $valores["poblacion"]=isset($_POST["poblacion"])?mb_trim($_POST["poblacion"]):"";
    $valores["provincia"]=isset($_POST["provincia"])?mb_trim($_POST["provincia"]):"";
    $valores["cp"]=isset($_POST["cp"])?trim($_POST["cp"]):"";
    $valores["fecha_nacimiento"]=isset($_POST["fecha_nacimiento"])?mb_trim($_POST["fecha_nacimiento"]):"";
    $valores["role"]=isset($_POST["role"])?$_POST["role"]:"";
    $contrasenia=isset($_POST["contrasenia"])?$_POST["contrasenia"]:"";
    $repetirContrasenia=isset($_POST["repetir"])?$_POST["repetir"]:"";

    /**
     * Validaciones
     */
    $auxNick=$valores["nick"];
    if($auxNick===""){
        $errores["nick"]="El nick es obligatorio";
    }
    else if(!validaCadena($auxNick, 50, "")){
        $errores["nick"]="El nick no puede tener más de 50 caracteres";
    }
    else if($acl->existeUsuario($auxNick)){
        $errores["nick"]="Ya existe un usuario con ese nick";
    }
 
    $auxNombre=$valores["nombre"];
    if(!validaCadena($auxNombre, 50, "")){
        $errores["nombre"]="El nombre no puede tener más de 50 caracteres";
    }
 
    if($contrasenia===""){
        $errores["contrasenia"]="La contraseña es obligatoria";
    }
    else if(!validaCadena($contrasenia, 50, "")){
        $errores["contrasenia"]="La contraseña no puede tener más de 50 caracteres";
    }
    else if($contrasenia!==$repetirContrasenia){
        $errores["contrasenia"]="Las contraseñas no coinciden";
    }
 
    $auxNif=$valores["nif"];
    if($auxNif!=="" && !validaExpresion($auxNif, "/^[A-Za-z\d]\d{7}[A-Za-z]$/", "")){
        $errores["nif"]="El NIF tiene que tener el formato 99999999A o A9999999A";
    }
 
    $auxDirec=$valores["direccion"];
    if(!validaCadena($auxDirec, 50, "")){
        $errores["direccion"]="La dirección no puede tener más de 50 caracteres";
    }
 
    $auxPoblacion=$valores["poblacion"];
    if(!validaCadena($auxPoblacion, 30, "")){
        $errores["poblacion"]="La población no puede tener más de 30 caracteres";
    }
 
    $auxProvincia=$valores["provincia"];
    if(!validaCadena($auxProvincia, 30, "")){
        $errores["provincia"]="La provincia no puede tener más de 30 caracteres";
    }
 
    $auxCp=$valores["cp"];
    if($auxCp!=="" && !validaExpresion($auxCp, "/^\d{5}$/", "")){
        $errores["cp"]="El código postal tiene que tener 5 cifras";
    }
 
    $auxFechNac=$valores["fecha_nacimiento"];
    if($auxFechNac===""){
        $errores["fecha_nacimiento"]="La fecha de nacimiento es obligatoria";
    }
    else if(!validaFecha($auxFechNac, "")){
        $errores["fecha_nacimiento"]="La fecha tiene que tener el formato dd/mm/aaaa";
    }
    else if(DateTime::createFromFormat("d/m/Y", $auxFechNac)>new DateTime()){
        $errores["fecha_nacimiento"]="La fecha no puede ser posterior a hoy";
    }
 
    if(!validaRango($valores["role"], $roles, 2)){
        $errores["role"]="El rol elegido no es válido";
    }

    $hayFoto=false;
    if(isset($_FILES["foto"]) && $_FILES["foto"]["error"]===0){
        if(!validaRango($_FILES["foto"]["type"], TIPOS_FOTO, 2)){
            $errores["foto"]="La foto tiene que ser jpg o png";
        }
        else{
            $hayFoto=true;
        }
    }

    if(count($errores)===0){
        $nombreFoto="";
        if($hayFoto){
            $nombreFoto=$valores["nick"] . TIPOS_FOTO[$_FILES["foto"]["type"]];
            if(!move_uploaded_file($_FILES["foto"]["tmp_name"], RUTABASE . "/imagenes/fotos/" . 
                    $nombreFoto)){
                $nombreFoto="";
            }
        }
        if($valores["cp"]===""){
            $valores["cp"]="00000";
        }
        $fechaBD=DateTime::createFromFormat("d/m/Y", $valores["fecha_nacimiento"])->format("Y-m-d");
        if(!$acl->anadirUsuario($valores["nombre"], $valores["nick"], $contrasenia, (int)$valores["role"])){
            $errores["general"]="No se ha podido crear el usuario en la ACL";
        }
        else{
            $conexion=new mysqli($bdServidor, $bdUsuario, $bdContrasenia, $bd);
            if($conexion->connect_errno){
                paginaError("No se ha podido conectar con la base de datos");
                exit;
            }
            $conexion->set_charset("utf8");
 
            $sentencia=$conexion->prepare("INSERT INTO usuarios " .
                "(nick, nombre, nif, direccion, poblacion, provincia, cp, fecha_nacimiento, foto) " .
                    "VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $sentencia->bind_param("sssssssss", $valores["nick"], $valores["nombre"], $valores["nif"],
                $valores["direccion"], $valores["poblacion"], $valores["provincia"], $valores["cp"],
                $fechaBD, $nombreFoto);
            $sentencia->execute();
 
            if($conexion->errno!=0){
                $errores["general"]="No se ha podido guardar el usuario";
                $conexion->close();
            }
            else{
                $codUsuario=$conexion->insert_id;
                $conexion->close();
                header("Location: /aplicacion/usuarios/verUsuario.php?id=" . $codUsuario);
                exit;
            }
        }
    }
}

/**
 * Datos para la vista
 */
$datos=[
    "valores"=>$valores,
    "roles"=>$roles
];

//dibuja la plantilla de la vista
inicioCabecera("Nuevo usuario");
cabecera();
finCabecera();
inicioCuerpo("Relación 9", $barra);
cuerpo($datos, $errores);  //llamo a la vista
finCuerpo();
// **********************************************************
 
//vista
 
function cabecera(): void 
{
}
 
function cuerpo(array $datos, array $errores): void{
    $valores=$datos["valores"];
    ?>
    <h2>NUEVO USUARIO</h2>
    <?php
    if(isset($errores["general"])){
        echo "<div class='error'>" . $errores["general"] . "</div>";
    }
    ?>
    <form action="/aplicacion/usuarios/nuevoUsuario.php" method="post" enctype="multipart/form-data">
        <label for="nick">Nick:</label>
        <input type="text" id="nick" name="nick" value="<?php echo $valores["nick"]?>">
        <?php if(isset($errores["nick"])){
            echo "<span class='error'>" . $errores["nick"] . "</span>";
        } ?>
        <br>
        <label for="nombre">Nombre:</label>
        <input type="text" id="nombre" name="nombre" value="<?php echo $valores["nombre"]?>">
        <?php if(isset($errores["nombre"])){
            echo "<span class='error'>" . $errores["nombre"] . "</span>";
        } ?>
        <br>
        <label for="contrasenia">Contraseña:</label>
        <input type="password" id="contrasenia" name="contrasenia">
        <?php if(isset($errores["contrasenia"])){
            echo "<span class='error'>" . $errores["contrasenia"] . "</span>";
        } ?>
        <br>
        <label for="repetir">Repetir contraseña:</label>
        <input type="password" id="repetir" name="repetir">
        <br>
        <label for="nif">Nif:</label>
        <input type="text" id="nif" name="nif" value="<?php echo $valores["nif"]?>">
        <?php if(isset($errores["nif"])){
            echo "<span class='error'>" . $errores["nif"] . "</span>";
        } ?>
        <br>
        <label for="direccion">Dirección:</label>
        <input type="text" id="direccion" name="direccion" value="<?php echo $valores["direccion"]?>">
        <?php if(isset($errores["direccion"])){
            echo "<span class='error'>" . $errores["direccion"] . "</span>";
        } ?>
        <br>
        <label for="poblacion">Población:</label>
        <input type="text" id="poblacion" name="poblacion" value="<?php echo $valores["poblacion"]?>">
        <?php if(isset($errores["poblacion"])){
            echo "<span class='error'>" . $errores["poblacion"] . "</span>";
        } ?>
        <br>
        <label for="provincia">Provincia:</label>
        <input type="text" id="provincia" name="provincia" value="<?php echo $valores["provincia"]?>">
        <?php if(isset($errores["provincia"])){
            echo "<span class='error'>" . $errores["provincia"] . "</span>";
        } ?>
        <br>
        <label for="cp">Código postal:</label>
        <input type="text" id="cp" name="cp" value="<?php echo $valores["cp"]?>">
        <?php if(isset($errores["cp"])){
            echo "<span class='error'>" . $errores["cp"] . "</span>";
        } ?>
        <br>
        <label for="fecha_nacimiento">Fecha Nacimiento:</label>
        <input type="text" id="fecha_nacimiento" name="fecha_nacimiento" value="<?php echo $valores["fecha_nacimiento"]?>"> (formato dd/mm/aaaa)
        <?php if(isset($errores["fecha_nacimiento"])){
            echo "<span class='error'>" . $errores["fecha_nacimiento"] . "</span>";
        } ?>
        <br>
        <label for="role">Rol:</label>
        <select id="role" name="role">
            <?php
            foreach($datos["roles"] as $codigo=>$nombre){
                $seleccionado=($codigo==$valores["role"])?" selected":"";
                echo "<option value='" . $codigo . "'" . $seleccionado . ">" . $nombre . "</option>";
            }
            ?>
        </select>
        <?php if(isset($errores["role"])){
            echo "<span class='error'>" . $errores["role"] . "</span>";
        } ?>
        <br><br>
        <label for="foto">Foto:</label>
        <input type="file" id="foto" name="foto">
        <?php if(isset($errores["foto"])){
            echo "<span class='error'>" . $errores["foto"] . "</span>";
        } ?>
        <br><br>
        <input type="submit" name="crear" value="Crear">
    </form>
    <br>
    <a href="/aplicacion/usuarios/index.php">Volver a usuarios</a>
    <?php
}
