<?php
include("config.php");

if (!isset($_SESSION["usuario"]) || $_SESSION["rol"] != "invitado") {
    header("Location: login.php");
    exit();
}
?>

<h1>El Dragón Negro</h1>
<h2>Panel de Cliente Invitado</h2>

<p>Bienvenido: <?php echo $_SESSION["usuario"]; ?></p>

<p>Menú disponible: arroz chino, chop suey, pollo agridulce, rollitos primavera y combos familiares.</p>

<p>Como invitado solo puedes visualizar información y enviar mensajes o pedidos.</p>

<a href="contacto.php">Enviar Pedido / Mensaje</a><br><br>
<a href="logout.php">Cerrar Sesión</a>