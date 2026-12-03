<?php
session_start();

if ($_SESSION["nombre"]==null && $_SESSION["apellido"]==null){
    header('Location: index.php'); 
}
?>

<!-- Idea de pagina: -->

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="iconos/perfil.gif">
    <link rel="stylesheet" href="estilos/style.css">
    <title>Pagina principal</title>
</head>
<?php include'includes/header.php' ?>
<body>
    <div class="tex1">
    nombre:<?php echo $_SESSION["nombre"];?><br>
    apellido:<?php echo $_SESSION["apellido"];?><br>
    </div>
</body>

<?php
$aviso = $_GET['ok'] ?? '';

if ($aviso === 'guardado') { echo '<p class="aviso">Los cambios se guardaron.</p>'; }
if ($aviso === 'borrado')  { echo '<p class="aviso">La fila se borró.</p>'; }
?>

<?php include'cartelera.php'?>

<?php include'formulario.php'?>
<a href="logout.php">salir</a>
<?php include'includes/footer.php'?>
</html>