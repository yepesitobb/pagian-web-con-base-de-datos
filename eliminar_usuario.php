<?php
include("config.php");

if ($_SESSION["rol"] != "administrador") {
    header("Location: login.php");
    exit();
}

$id = $_GET["id"];

$sql = "DELETE FROM usuarios WHERE id=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();

header("Location: ver_usuarios.php");
?>