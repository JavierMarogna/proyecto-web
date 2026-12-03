<?php require 'conexion.php';

$nombre = $_POST['nombre'];
$foto = $_POST['foto'];
$clave = $_POST['clave'];
$hash = password_hash($clave, PASSWORD_DEFAULT);

if ($foto == "") {
    $foto = 'iconos/perfil.gif';
}

$stmt = mysqli_prepare($conexion,
'INSERT INTO usuarios (nombre, foto, clave) VALUES (?, ?, ?)');
mysqli_stmt_bind_param($stmt, 'sss', $nombre, $foto, $hash);

if (!mysqli_stmt_execute($stmt)) {
    die('No se pudo guardar: ' . mysqli_stmt_error($stmt));
}

header('Location: home.php');
exit;
?>