<?php
include("config.php");

if (!isset($_SESSION["usuario"])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nombre = $_POST["nombre"];
    $correo = $_POST["correo"];
    $mensaje = $_POST["mensaje"];

    $sql = "INSERT INTO contacto(nombre, correo, mensaje)
            VALUES (?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $nombre, $correo, $mensaje);

    if($stmt->execute()){
        echo "Mensaje enviado correctamente";
    }
}
?>
<h1>El Dragón Negro</h1>
<h2>Pedido / Contacto</h2>

<form method="POST">
Nombre del cliente:<br>
<input type="text" name="nombre" required><br><br>

Correo o contacto:<br>
<input type="email" name="correo" required><br><br>

Pedido o mensaje:<br>
<textarea name="mensaje" required></textarea><br><br>

<button type="submit">Enviar pedido</button>



</form>

<br>

<a href="dashboard_admin.php">Volver</a>