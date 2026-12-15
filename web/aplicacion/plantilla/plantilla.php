<?php

function paginaError(string $mensaje)
{
  header("HTTP/1.0 404 $mensaje");
  inicioCabecera("PRACTICA");
  finCabecera();
  inicioCuerpo("ERROR", []);
  echo "<br />\n";
  echo $mensaje;
  echo "<br />\n";
  echo "<br />\n";  echo "<br />\n";
  echo "<a href='/index.php'>Ir a la pagina principal</a>\n";
  
  finCuerpo();  
}

function inicioCabecera(string $titulo)
{
?>
<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="utf-8">

        <!-- Always force latest IE rendering engine (even in intranet) & Chrome Frame
        Remove this if you use the .htaccess -->
            <meta http-equiv="X-UA-Compatible"  content="IE=edge,chrome=1">

        <title><?php echo $titulo ?></title>
        <meta name="description" content="">
        <meta name="author" content="Administrador">

        <meta name="viewport" content="width=device-width; initial-scale=1.0">

        <!-- Replace favicon.ico & apple-touch-icon.png in the root of your domain and delete these references -->
        <link rel="shortcut icon" href="/favicon.ico">
        <link rel="apple-touch-icon" href="/apple-touch-icon.png">
        
        <link rel="stylesheet" type="text/css" href="/estilos/base.css">
<?php
}

function finCabecera(): void
{
?>
    </head>
<?php   
}

function inicioCuerpo(string $cabecera, array $ubicacion)
{
    global $acceso;

?>
    <body>
        <div id="documento">
            

            <header>
                <h1 id="titulo"><?php echo $cabecera;?></h1>
            </header>
            
            <div id="barraLogin">
                <?php 
                if($acceso->hayUsuario()){?>
                    <p>Conectado como <?php echo $acceso->getNombre()?>
                    <a href="/aplicacion/acceso/logout.php">Cerrar sesión</a></p>
                <?php
                }
                else{
                    ?>
                    <p>Sin usuario <a href="/aplicacion/acceso/login.php">Iniciar sesión</a></p>
                    <?php 
                } ?>
            </div>
            <div id="barraMenu">
                <div id="imagenHome">
                    <a href="/index.php">
                        <img src="/imagenes/24x24/home.png" alt="Inicio">
                    </a>
                </div>
                <ul>
                    <li><a href="/index.php">Inicio</a></li>
                    <?php if ($acceso->hayUsuario()) { ?>
                        <li><a href="/aplicacion/personalizar/index.php">Pag Color</a></li>
                        <li><a href="/aplicacion/texto/verTextos.php">Ver Textos</a></li>
                    <?php 
                    } 
                    ?>
                    <?php if ($acceso->puedePermiso(2)) { ?>
                        <li><a href="/aplicacion/personalizar/personalizar.php">Personalizar</a></li>
                        <li><a href="/aplicacion/usuarios/index.php">Usuarios</a></li>
                    <?php
                    } 
                    ?>
                 </ul> 
                
            </div>
            
            <div id="barraUbicacion">
                <?php 
                if($ubicacion){
                   
                    foreach($ubicacion as $elemento){
                        if(isset($elemento["ENLACE"])){
                            echo "<a href='{$elemento["ENLACE"]}'>";
                        }
                        echo $elemento["TEXTO"];
                        if(isset($elemento["ENLACE"])){
                            echo "</a>";
                        }
                        echo "&nbsp;&nbsp;";
                    }
                    if (isset($elemento["ADICIONAL"])) {
                        echo "&nbsp;&nbsp;" . $elemento["ADICIONAL"];
                    }


                    // //otra solución
                    // if(isset($elemento["ENLACE"])){
                    //     echo "<a href='{$elemento["ENLACE"]}' > ";
                    //     echo $elemento["TEXTO"];
                    //     if(isset($elemento["ADICIONAL"]))
                    //         echo $elemento["ADICIONAL"];
                    //     else
                    //         echo "&nbsp;&nbsp;";
                    //     echo "</a>";

                    // }
                    // else{
                    //     echo $elemento["TEXTO"];

                    // }
                }


                ?>

            </div>
            <div>

<?php   
}

function finCuerpo()
{
?>
                <br />
                <br />
            </div>
            <footer>
                <hr width="90%"  />  
                <div>
                    &copy; Copyright  by Ana
                </div>
            </footer>
        </div>
    </body>
</html>
<?php
}