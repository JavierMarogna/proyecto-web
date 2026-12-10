<?php require 'guardia.php';
require 'conexion.php';

$id = $_POST['id'];
$nombre = $_POST['nombre'];
$foto = $_POST['foto'];

$stmt = mysqli_prepare($conexion,'UPDATE usuarios SET nombre = ?, foto = ? WHERE id = ?');
mysqli_stmt_bind_param($stmt, 'ssi', $nombre, $foto, $id);
mysqli_stmt_execute($stmt);

header('Location: home.php?ok=guardado');
exit;
?>