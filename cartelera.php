<?php require 'conexion.php'; ?>
<?php
$resultado = mysqli_query($conexion, 'SELECT * FROM juegos');
while ($fila = mysqli_fetch_assoc($resultado)) {
?>
  <article class="juegos">
    <h2><?php echo htmlspecialchars($fila['nombre']); ?></h2>
    <a href="jugar.php?id=<?php echo $fila['id']; ?>">
      <img class="caratula" src="<?php echo $fila['portada']; ?>" alt="Imagen" onerror="this.onerror=null; this.src='iconos/caratula.gif'";>
    </a>
  </article>
<?php } ?>