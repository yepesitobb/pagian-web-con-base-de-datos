<?php
include("config.php");

if ($_SESSION["rol"] != "administrador") {
    header("Location: login.php");
    exit();
}

$resultado = $conn->query("SELECT * FROM contacto");
?>

<h1>Mensajes Recibidos</h1>

<table border="1">

<tr>
    <th>ID</th>
    <th>Nombre</th>
    <th>Correo</th>
    <th>Mensaje</th>
    <th>Fecha</th>
</tr>

<?php while($fila = $resultado->fetch_assoc()) { ?>

<tr>
    <td><?php echo $fila["id"]; ?></td>
    <td><?php echo $fila["nombre"]; ?></td>
    <td><?php echo $fila["correo"]; ?></td>
    <td><?php echo $fila["mensaje"]; ?></td>
    <td><?php echo $fila["fecha"]; ?></td>
</tr>

<?php } ?>

</table>

<br>
<a href="dashboard_admin.php">Volver</a>