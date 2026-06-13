<?php
include("config.php");

if ($_SESSION["rol"] != "administrador") {
    header("Location: login.php");
    exit();
}

$resultado = $conn->query("SELECT * FROM usuarios");
?>

<h1>Lista de Usuarios</h1>

<table border="1">
<tr>
    <th>ID</th>
    <th>Usuario</th>
    <th>Rol</th>
    <th>Acciones</th>
</tr>

<?php while($fila = $resultado->fetch_assoc()) { ?>

<tr>
    <td><?php echo $fila["id"]; ?></td>
    <td><?php echo $fila["usuario"]; ?></td>
    <td><?php echo $fila["rol"]; ?></td>
    <td>
        <a href="eliminar_usuario.php?id=<?php echo $fila["id"]; ?>">
            Eliminar
        </a>
    </td>
</tr>

<?php } ?>

</table>

<br>
<a href="dashboard_admin.php">Volver</a>