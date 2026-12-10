<?php //require 'guardia.php';
require 'conexion.php'; ?>

<form method="POST" action="procesar_formulario_usuarios.php">
  <label>Nombre: <input type="text" name="nombre" placeholder="Ingrese nombre de usuario" required></label><br>
  <label>Foto: <input type="url" name="foto" placeholder="Ingrese URL de la imagen"></label><br>
  <label>Contraseña: <input type="text" name="clave" placeholder="Ingrese contraseña" require></label><br>
  <button>Guardar</button>
</form>