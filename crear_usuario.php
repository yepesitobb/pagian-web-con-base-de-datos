<?php
include("config.php");

if (!isset($_SESSION["usuario"]) || $_SESSION["rol"] != "administrador") {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario = $_POST["usuario"];
    $password = $_POST["password"];
    $rol = $_POST["rol"];

    $password_cifrada = password_hash($password, PASSWORD_DEFAULT);

    $sql = "INSERT INTO usuarios (usuario, password, rol) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $usuario, $password_cifrada, $rol);

    if ($stmt->execute()) {
        echo "Usuario creado correctamente<br>";
    } else {
        echo "Error al crear usuario";
    }
}
?>

<h1>Crear Usuario</h1>

<form method="POST">
    Usuario:
    <input type="text" name="usuario" required><br><br>

    Contraseña:
    <input type="password" name="password" required><br><br>

    Rol:
    <select name="rol">
        <option value="administrador">Administrador</option>
        <option value="invitado">Invitado</option>
    </select><br><br>

    <button type="submit">Crear usuario</button>
</form>

<br>
<a href="dashboard_admin.php">Volver</a>