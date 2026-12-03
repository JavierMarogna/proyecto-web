<?php require 'conexion.php';

$id = $_GET['id'];

$stmt = mysqli_prepare($conexion, 'SELECT * FROM usuarios WHERE id = ?');
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$resultado = mysqli_stmt_get_result($stmt);
$fila  = mysqli_fetch_assoc($resultado);

if (!$fila) {
    die('El usuario no existe.');
}
?>
<h1><?php echo htmlspecialchars($fila['nombre']); ?></h1>
<p>Foto:</p>
<img src="<?php echo $fila['foto']; ?>" alt="Imagen" onerror="this.onerror=null; this.src='iconos/perfil.gif';">
<p><a href="home.php">← Volver al listado</a></p>