<?php

require_once(__DIR__ . "/../funciones/user-funtions.php");

session_start();

$usuario = verificarUsuarioAutenticadoJPB();
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Formulario de Login</title>
</head>

<body>
    <h1>Formulario de Login</h1>

    <a id="enlace_listado" href="../index.php">Ver las visitas</a>

<?php if (is_array($usuario)): // ya logeado?>

    <p id="mensaje_ya_autenticado">Ya has iniciado sesión como
        <strong id="usuario_autenticado"><?= htmlspecialchars($usuario['nombre']) ?></strong>
        (<span id="rol_usuario"><?= htmlspecialchars($usuario['rol']) ?></span>).</p>
    <p><a id="enlace_logout" href="cerrarsesion.php">Cerrar sesión</a></p>

<?php elseif ($usuario === -2): // si caduca por inactividad ?>

    <p id="mensaje_sesion_expirada">Tu sesion anterior ha expirado por inactividad. Vuelve a iniciar sesión.</p>
    <form id="form_login" action="procesarlogin.php" method="POST">
        <div>
            <label for="login">Usuario</label>
            <input type="text" id="login" name="login">
        </div>
        <div>
            <label for="contraseña">Contraseña</label>
            <input type="password" id="contraseña" name="contraseña">
        </div>
        <button id="boton_login" type="submit">Entrar</button>
    </form>

<?php else: // sin logear?>
    
    <form id="form_login" action="procesarlogin.php" method="POST">
        <div>
            <label for="login">Usuario</label>
            <input type="text" id="login" name="login">
        </div>
        <div>
            <label for="contraseña">Contraseña</label>
            <input type="password" id="contraseña" name="contraseña">
        </div>
        <button id="boton_login" type="submit">Entrar</button>
    </form>
<?php endif; ?>

    <hr>
    <footer>
        <p>
            Desarrollo Web en Entorno Servidor - Tarea 2 - Alumno
            <b>Juan Pedro Buger ®</b>
        </p>
    </footer>
</body>

</html>