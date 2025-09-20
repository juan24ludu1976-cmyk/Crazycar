<?php
session_start();

if (empty($_SESSION['Usuario_Nombre']) ) {
    header('Location: cerrarsesion.php');
    exit;
}

require_once 'funciones/conexion.php';
$MiConexion = ConexionBD();

require_once 'funciones/select_localidades.php';

//voy a ir listando lo necesario para trabajar en este script: 
$ListadoLocalidades = Listar_Localidades($MiConexion);
$CantidadLocalidades = count($ListadoLocalidades);

require_once 'funciones/select_provincias.php';

$ListadoProvincias = Listar_Provincias($MiConexion);
$CantidadProvincias = count($ListadoProvincias);

require_once 'funciones/select_iva.php';

$ListadoIva = Listar_Iva($MiConexion);
$CantidadIva = count($ListadoIva);

require_once 'funciones/validacion_registro_usuario.php';
require_once 'funciones/alta_usuarios.php';

$Mensaje = '';
$Estilo = 'warning';
if (!empty($_POST['BotonRegistrarUsuario'])) {
    //estoy en condiciones de poder validar los datos
    $Mensaje = Validar_Datos();
    if (empty($Mensaje)) {
        if (AltaUsuarios($MiConexion) != false) {
            $Mensaje = 'Se ha registrado correctamente.';
            $_POST = array();
            $Estilo = 'success';
        }
    }
}
?>
<!DOCTYPE html>

<head>
    <title>Alta Usuario</title>
    <link rel="stylesheet" href="css/abm_usuarios.css">
</head>

<body class="form-body">
    <div id="container">
        <form role="form" method='post'>
            <div class="elem-group-dato">

                <?php if (!empty($Mensaje)) { ?>
                    <div class="alert alert-<?php echo $Estilo; ?> alert-dismissable">
                        <?php echo $Mensaje; ?>
                    </div>
                <?php } ?>

                <div>
                    <label>Nombre:</label>
                    <input type="text" name="Nombre" id="nombre"
                        value="<?php echo !empty($_POST['Nombre']) ? $_POST['Nombre'] : ''; ?>"
                        placeholder="Jose Daniel">
                    <label>Apellido:</label>
                    <input type="text" name="Apellido" id="apellido"
                        value="<?php echo !empty($_POST['Apellido']) ? $_POST['Apellido'] : ''; ?>"
                        placeholder="Castro">
                </div>

                <div>
                    <label for="Dni">DNI:</label>
                    <input type="text" name="Dni" id="dni" value="<?php echo !empty($_POST['Dni']) ? $_POST['Dni'] : ''; ?>"
                        placeholder="Ingrese DNI sin puntos ni espacios">
                    <label>Domicilio:</label>
                    <input type="text" name="Direccion" id="direccion"
                        value="<?php echo !empty($_POST['Direccion']) ? $_POST['Direccion'] : ''; ?>"
                        placeholder="San Martin 59 Centro">
                </div>

                <div>
                    <label for="Cp">CP:</label>
                    <input type="text" name="Cp" id="cp" value="<?php echo !empty($_POST['Cp']) ? $_POST['Cp'] : ''; ?>"
                        pattern="\d{4}" placeholder="5016">
                    <label>Email:</label>
                    <input type="email" name="Email" id="email"
                        value="<?php echo !empty($_POST['Email']) ? $_POST['Email'] : ''; ?>"
                        placeholder="jose@gmail.com">
                </div>

                <div>
                    <label>N&uacute;mero Telef&oacute;nico:</label>
                    <input type="tel" name="Telefono" id="telefono"
                        value="<?php echo !empty($_POST['Telefono']) ? $_POST['Telefono'] : ''; ?>"
                        placeholder="3513447819">
                    <label>CUIT:</label>
                    <input type="cuit" name="Cuit" id="cuit" value=""
                        placeholder="Ingrese CUIT">
                </div>

                <div>
                    <label>Ingreso Bruto:</label>
                    <input type="IngresoBruto" name="IngresoBruto" id="IngresoBruto" value=""
                        placeholder="Ingrese el dato si corresponde">
                    <label>Clave:</label>
                    <input type="password" name="Clave" id="clave" value=""
                        placeholder="Ingrese Clave">
                </div>

                <div class="selector">
                    <label>Provincia</label>
                    <select name="Provincia" id="provincia">
                        <option value="">Selecciona...</option>
                        <?php
                        $selected = '';
                        for ($i = 0; $i < $CantidadProvincias; $i++) {
                            if (!empty($_POST['Provincia']) && $_POST['Provincia'] ==  $ListadoProvincias[$i]['ID']) {
                                $selected = 'selected';
                            } else {
                                $selected = '';
                            }
                        ?>
                            <option value="<?php echo $ListadoProvincias[$i]['ID']; ?>" <?php echo $selected; ?>>
                                <?php echo $ListadoProvincias[$i]['NOMBRE']; ?>
                            </option>
                        <?php } ?>
                    </select>

                    <label>Localidad</label>
                    <select name="Localidad" id="localidad">
                        <option value="">Selecciona...</option>
                        <?php
                        $selected = '';
                        for ($i = 0; $i < $CantidadLocalidades; $i++) {
                            if (!empty($_POST['Localidad']) && $_POST['Localidad'] ==  $ListadoLocalidades[$i]['ID']) {
                                $selected = 'selected';
                            } else {
                                $selected = '';
                            }
                        ?>
                            <option value="<?php echo $ListadoLocalidades[$i]['ID']; ?>" <?php echo $selected; ?>>
                                <?php echo $ListadoLocalidades[$i]['NOMBRE']; ?>
                            </option>
                        <?php } ?>
                    </select>
                    <label>Iva</label>
                    <select name="Iva" id="iva">
                        <option value="">Selecciona...</option>
                        <?php
                        $selected = '';
                        for ($i = 0; $i < $CantidadIva; $i++) {
                            if (!empty($_POST['Iva']) && $_POST['Iva'] ==  $ListadoIva[$i]['ID']) {
                                $selected = 'selected';
                            } else {
                                $selected = '';
                            }
                        ?>
                            <option value="<?php echo $ListadoIva[$i]['ID']; ?>" <?php echo $selected; ?>>
                                <?php echo $ListadoIva[$i]['NOMBRE']; ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>

                <div>
                    <label class="sexo">Sexo:</label>
                    <br />
                    <label class="radio-inline">
                        <input type="radio" name="Sexo" id="SexoF"
                            value="F"
                            <?php echo (!empty($_POST['Sexo']) && $_POST['Sexo'] == 'F') ? 'checked' : ''; ?>>Femenino
                    </label>
                    <label class="radio-inline">
                        <input type="radio" name="Sexo" id="SexoM"
                            value="M"
                            <?php echo (!empty($_POST['Sexo']) && $_POST['Sexo'] == 'M') ? 'checked' : ''; ?>>Masculino
                    </label>
                    <label class="radio-inline">
                        <input type="radio" name="Sexo" id="SexoO"
                            value="O"
                            <?php echo (!empty($_POST['Sexo']) && $_POST['Sexo'] == 'O') ? 'checked' : ''; ?>>Otro
                    </label>
                </div>

                <div>
                    <label>Subi tu avatar</label>
                    <input type="file" name="Imagen" id="imagen"
                        value="<?php echo !empty($_POST['Imagen']) ? $_POST['Imagen'] : ''; ?>"
                        placeholder="Ingrese su Avatar">
                </div>

                <div class="botonera">
                    <button type="button" class="button" value="Regresar" name="regresar" onclick="window.history.go(-2)">Ingresar</button>
                    <button type="submit" class="button" value="Registrar" name="BotonRegistrarUsuario">Registrarme</button>
                </div>
            </div>
        </form>
    </div>
</body>
</html>