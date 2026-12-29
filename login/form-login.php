<?php

require_once(__DIR__ . "/../funciones/user-funtions.php");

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

    <p id="mensaje_ya_autenticado" style="display:none">Ya has iniciado sesión como <strong id="usuario_autenticado"></strong> (<span id="rol_usuario"></span>).</p>
    <p id="p_logout" style="display:none"><a id="enlace_logout" href="cerrarsesion.php">Cerrar sesión</a></p>

    <p id="mensaje_sesion_expirada" style="display:none">Tu sesión anterior ha expirado por inactividad. Vuelve a iniciar sesión.</p>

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

    <hr>
    <footer>
      <p>
        Desarrollo Web en Entorno Servidor - Tarea 2 - Alumno
        <b>Juan Pedro Buger ®</b>
      </p>
    </footer>
</body>
</html>