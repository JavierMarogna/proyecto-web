<?php require 'guardia.php';
require 'conexion.php';

$id = $_GET['id'];

$stmt = mysqli_prepare($conexion, 'SELECT * FROM usuarios WHERE id = ?');
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$resultado = mysqli_stmt_get_result($stmt);
$fila  = mysqli_fetch_assoc($resultado);
?>

<form method="POST" action="procesar_editar_usuarios.php">
  <input type="hidden" name="id" value="<?php echo $fila['id']; ?>">

  <label>Nombre:
    <input type="text" name="nombre" value="<?php echo htmlspecialchars($fila['nombre']); ?>" required>
  </label>

  <label>Foto:
    <input type="url" name="foto" value="<?php echo htmlspecialchars($fila['foto']); ?>">
  </label>

  <button>Guardar cambios</button>
</form>