<?php
session_start();

if (empty($_SESSION['Usuario_Nombre']) ) {
    header('Location: cerrarsesion.php');
    exit;
}

require_once 'funciones/conexion.php';
$MiConexion=ConexionBD(); 

require_once 'funciones/validar_registro_productos.php'; 
require_once 'funciones/insertar_productos.php';


$Mensaje='';
$Estilo='warning';
if (!empty($_POST['BotonRegistrarProducto'])){
    //estoy en condiciones de poder validar los datos
    $Mensaje=Validar_Productos();
    if (empty($Mensaje)) {
        if (InsertarProductos($MiConexion) != false) {
            $Mensaje = '<p style="color: #ff0000" text-align"center">'.'Se ha registrado correctamente.' .'</p><br>';
            $_POST = array(); 
            $Estilo = 'success';
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Registro de Mercaderia</title>
    <link rel="stylesheet" href="css\listado.css">
</head>
<body>
    <div id="container">
        <h1>Registro de Ingreso de Mercader&iacute;a</h1>
        
        <form role="form" method="post">
            <div class="elem-group-dato">
                <?php if (!empty($Mensaje)) { ?>
                    <div class="alert alert-<?php echo $Estilo; ?> alert-dismissable">
                        <?php echo $Mensaje; ?>
                    </div>
                <?php } ?>
                <br>
                <div>
                    <label>Nombre del Art&iacute;culo:</label>
                    <input type="text" id="nombre" name="Nombre" 
                    value="<?php echo !empty($_POST['Nombre']) ? $_POST['Nombre'] : ''; ?>" 
                    placeholder="Ej: Shampoo PH Neutro">
                </div>
                <br>
                <div>
                    <label>Descripci&oacute;n:</label>
                    <input type="text" id="descripcion" name="Descripcion" size="50"
                    value="<?php echo !empty($_POST['Descripcion']) ? $_POST['Descripcion'] : ''; ?>">
                </div>
                <br>
                <div>
                    <label>Precio del Art&iacute;culo:</label>
                    <input type="text" id="precio" name="Precio"
                    value="<?php echo !empty($_POST['Precio']) ? $_POST['Precio'] : ''; ?>" placeholder="Ej: 150868,02">
                </div>
                <br>
                <div>
                    <label>Cantidad:</label>
                    <input type="number" id="stock" name="Stock" min="1" 
                    value="<?php echo !empty($_POST['Stock']) ? $_POST['Stock'] : ''; ?>">
                </div>
                <br>
                <div>
                    <label>Categor&iacute;a del Art&iacute;culo:</label>
                    <input type="text" id="categoria" name="Categoria"
                    value="<?php echo !empty($_POST['Categoria']) ? $_POST['Categoria'] : ''; ?>" placeholder="Ej: Accesorios">
                </div>
                <br>
                <br>
                <div class="botonera">
                    <button type="submit" class="button" value="Registrar" name="BotonRegistrarProducto">Guardar Registro</button>
                </div>
            </div>
        </form>
    </div>
</body>
</html>