<?php require 'conexion.php'; ?>
<?php
$resultado = mysqli_query($conexion, 'SELECT * FROM usuarios');
while ($fila = mysqli_fetch_assoc($resultado)) {
?>

  <article>
    <p><?php echo htmlspecialchars($fila['nombre']); ?></p>
    <img class="perfil" src="<?php echo $fila['foto']; ?>" ><br>
    <a href="ficha.php?id=<?php echo $fila['id']; ?>">Ver</a><br>
    <a href="editar.php?id=<?php echo $fila['id']; ?>">Editar</a><br>
    <a href="borrar.php?id=<?php echo $fila['id']; ?>">Borrar</a><br>
  </article>

<?php } ?>