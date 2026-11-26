<?php require 'conexion.php'; ?>

<form method="POST" action="procesar_formulario.php">
  <label>Nombre: <input type="text" name="nombre" required></label><br>
  <label>Foto: <input type="text" name="foto"></label><br>
  <button>Guardar</button>
</form>