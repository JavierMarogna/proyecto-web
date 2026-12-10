<?php require 'guardia.php';
require 'conexion.php';

$id = $_GET['id'];

$stmt = mysqli_prepare($conexion, 'SELECT * FROM usuarios WHERE id = ?');
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$resultado = mysqli_stmt_get_result($stmt);
$fila  = mysqli_fetch_assoc($resultado);
?>

<p>¿Borrar <strong><?php echo htmlspecialchars($fila['nombre']); ?></strong>?
   Esta acción no se puede deshacer.</p>

<form method="POST" action="procesar_borrar_usuarios.php">
  <input type="hidden" name="id" value="<?php echo $fila['id']; ?>">
  <button>Sí, borrar</button>
</form>
<p><a href="home.php">Cancelar</a></p>