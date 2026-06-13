<?php
include("config.php");

if (!isset($_SESSION["usuario"]) || $_SESSION["rol"] != "administrador") {
    header("Location: login.php");
    exit();
}
?>

<<h1>El Dragón Negro</h1>
<h2>Panel de Administración</h2>

<p>Bienvenido administrador: <?php echo $_SESSION["usuario"]; ?></p>

<p>Desde aquí puedes administrar usuarios y revisar mensajes de clientes.</p>

<a href="crear_usuario.php">Crear Usuario</a><br><br>
<a href="ver_usuarios.php">Ver Usuarios</a><br><br>
<a href="contacto.php">Formulario de Pedido / Contacto</a><br><br>
<a href="ver_contactos.php">Ver Mensajes de Clientes</a><br><br>
<a href="logout.php">Cerrar Sesión</a>