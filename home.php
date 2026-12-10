<?php
require 'guardia.php';

//$nombre_perfil = $_SESSION["nombre"];
//$foto_perfil = $_SESSION["foto"];
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="iconos/perfil.gif">
    <link rel="stylesheet" href="estilos/style.css">
    <title>Pagina principal</title>
</head>
<body>
    <?php include'includes/header.php' ?>
</body>

<?php
$aviso = $_GET['ok'] ?? '';

if ($aviso === 'guardado') { echo '<p class="aviso">Los cambios se guardaron.</p>'; }
if ($aviso === 'borrado')  { echo '<p class="aviso">La fila se borró.</p>'; }
?>
<div style="display: flex;flex-direction: row;justify-content: space-around;align-items: center;">
<?php include'cartelera.php'?>
</div>
<?php include'includes/footer.php'?>
</html>