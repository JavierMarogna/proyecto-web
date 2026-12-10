<?php require 'guardia.php';
require 'conexion.php';

$id = $_GET['id'];

$stmt = mysqli_prepare($conexion, 'SELECT * FROM usuarios WHERE id = ?');
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$resultado = mysqli_stmt_get_result($stmt);
$fila  = mysqli_fetch_assoc($resultado);

$ro = $fila['rol'];
if ($ro == 1) {
    $rol = "admin";
}
else
{
    $rol = "usuario";
}

if (!$fila) {
    die('El usuario no existe.');
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perfil</title>
    <link rel="stylesheet" href="estilos/style.css">
</head>
<body style="display: flex; align-content: stretch; align-items: center; flex-direction: column; justify-content: space-around;">
    <br>
    <img src="<?php echo $fila['foto']; ?>" alt="Imagen" onerror="this.onerror=null; this.src='iconos/perfil.gif';" style="width: 300px; height: 300px; border-radius:50%; border: solid 1px black;">
    <br><br><br>
    <div style="width:50%; padding: 20px; background-color: rgb(196, 217, 217); border-radius: 10px;">
        <h1 style="margin-top: 0;"><?php echo htmlspecialchars($fila['nombre']); ?></h1>
        <p><?php echo htmlspecialchars($rol)?></p>
        <a class="boton" href="editar.php?id=<?php echo $fila['id']; ?>">Editar perfil</a>
        <a class="boton" href="borrar.php?id=<?php echo $fila['id']; ?>">Borrar perfil</a>
        <a class="boton" href="home.php">Volver al menu principal</a>
        <a class="boton" href="logout.php">Cerrar sesion</a>
    </div>
</body>
</html>