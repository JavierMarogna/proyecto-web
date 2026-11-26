<?php require 'conexion.php';

$nombre = $_POST['nombre'];
$foto = $_POST['foto'];

$stmt = mysqli_prepare($conexion,
    'INSERT INTO jugadores (nombre, foto) VALUES (?, ?)');
mysqli_stmt_bind_param($stmt, 'ss', $nombre, $foto);

if (!mysqli_stmt_execute($stmt)) {
    die('No se pudo guardar: ' . mysqli_stmt_error($stmt));
}

header('Location: home.php');
?>