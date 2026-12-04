<?php require 'conexion.php';
session_start();

$email = $_POST["email"];
$clave = $_POST["clave"];

$stmt = mysqli_prepare($conexion, 'SELECT nombre,clave,foto FROM usuarios WHERE nombre = ?');
mysqli_stmt_bind_param($stmt, 's', $email);
mysqli_stmt_execute($stmt);
$resultado = mysqli_stmt_get_result($stmt);
$fila  = mysqli_fetch_assoc($resultado);

if (password_verify($clave, $fila['clave'])) {
    $_SESSION["nombre"]=$fila['nombre'];
    $_SESSION["foto"]=$fila['foto'];
    header("Location: home.php");
    exit;
}
else
{
    header("Location: index.php?error=incorrecto");
    exit;
}
?>