
<?php
include("config.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $usuario = $_POST["usuario"];
    $password = $_POST["password"];

    $sql = "SELECT * FROM usuarios WHERE usuario = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $usuario);
    $stmt->execute();

    $resultado = $stmt->get_result();

    if ($resultado->num_rows == 1) {

        $fila = $resultado->fetch_assoc();

      if (password_verify($password, $fila["password"])) {

            $_SESSION["id"] = $fila["id"];
            $_SESSION["usuario"] = $fila["usuario"];
            $_SESSION["rol"] = $fila["rol"];

            if ($fila["rol"] == "administrador") {
                header("Location: dashboard_admin.php");
            } else {
                header("Location: dashboard_invitado.php");
            }

            exit();
        }
    }

    $error = "Usuario o contraseña incorrectos";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
</head>
<body>

<h2>Iniciar Sesión</h2>

<?php
if(isset($error)){
    echo "<p style='color:red;'>$error</p>";
}
?>

<form method="POST">

    Usuario:
    <input type="text" name="usuario" required>
    <br><br>

    Contraseña:
    <input type="password" name="password" required>
    <br><br>

    <button type="submit">Entrar</button>

</form>

</body>
</html>