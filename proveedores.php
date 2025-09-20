<?php
session_start();

if (empty($_SESSION['Usuario_Nombre']) ) {
    header('Location: cerrarsesion.php');
    exit;
}

require_once 'funciones/conexion.php';
$MiConexion=ConexionBD(); 

require_once 'funciones/validar_registro_proveedor.php'; 
require_once 'funciones/insertar_proveedor.php';


$Mensaje='';
$Estilo='warning';
if (!empty($_POST['BotonRegistrarProveedor'])){
    //estoy en condiciones de poder validar los datos
    $Mensaje=Validar_Proveedor();
    if (empty($Mensaje)) {
        if (InsertarProveedor($MiConexion) != false) {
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
    <title>Registro de Proveedor</title>
    <link rel="stylesheet" href="css\listado.css">
</head>
<body>
    <div id="container">
        <h1>Registro Proveedor</h1>
        
        <form role="form" method="post">
            <div class="elem-group-dato">
                <?php if (!empty($Mensaje)) { ?>
                    <div class="alert alert-<?php echo $Estilo; ?> alert-dismissable">
                        <?php echo $Mensaje; ?>
                    </div>
                <?php } ?>
                <div>
                    <label>Nombre del Proveedor:</label>
                    <input type="text" id="nombre" name="Nombre" 
                    value="<?php echo !empty($_POST['Nombre']) ? $_POST['Nombre'] : ''; ?>" 
                    placeholder="Ej: Shampoo">
                </div>
                <br>
                <div>
                    <label>Email:</label>
                    <input type="email" id="email" name="Email" size="50"
                    value="<?php echo !empty($_POST['Email']) ? $_POST['Email'] : ''; ?>"
                    placeholder="jose@gmail.com">
                </div>
                <br>
                <div>
                    <label>Ingresos Brutos:</label>
                    <input type="text" name="IngresoBruto" id="ingresoBruto" value="<?php echo !empty($_POST['IngresoBruto']) ? $_POST['IngresoBruto'] : ''; ?>"
                    placeholder="Ingrese el dato.">
                </div>
                <br>
                <div>
                    <label>N&uacute;mero Telef&oacute;nico:</label>
                    <input type="tel" name="Telefono" id="telefono" value="<?php echo !empty($_POST['Telefono']) ? $_POST['Telefono'] : ''; ?>"
                        placeholder="3513447819">
                </div>
                <br>
                <div>
                    <label>Domicilio:</label>
                    <input type="text" name="Direccion" id="direccion" value="<?php echo !empty($_POST['Direccion']) ? $_POST['Direccion'] : ''; ?>"
                        placeholder="San Martin 59 Centro">
                </div>
                <br>
                <br>
                <div class="botonera">
                    <button type="submit" class="button" value="Registrar" name="BotonRegistrarProveedor">Guardar Registro</button>
                </div>
            </div>
        </form>
    </div>
</body>
</html>