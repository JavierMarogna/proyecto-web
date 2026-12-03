<?php require 'conexion.php';

$id = $_POST['id'];

$stmt = mysqli_prepare($conexion, 'DELETE FROM usuarios WHERE id = ?');
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);

header('Location: home.php?ok=borrado');
exit;
?>