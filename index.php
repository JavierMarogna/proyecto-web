<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="estilos/style.css">
</head>
<body>
    <div id="formulario">
    <form action="login.php" method="post">
        <div>
            <label>Usuario</label>
            <input type="text" name="email" placeholder="ingrese usuario" required>
        </div>
        <div>
            <label>Contraseña</label>
            <input type="password" name="clave" placeholder="ingrese contraseña" required> 
        </div>
        <input type="submit" value="ingresar"><br><br>
        <a class="boton" href="formulario.php">Crear usuario</a>
    </form>
    <?php
    $aviso = $_GET['ok'] ?? '';

    if ($aviso === 'guardado') { echo '<p class="aviso">Los cambios se guardaron</p>'; }
    if ($aviso === 'borrado')  { echo '<p class="aviso">El usuario se borró</p>'; }
    
    if (isset($_GET['error']) && $_GET['error'] == 'incorrecto') {
        echo '<p style="color: red; background-color: rgb(224, 186, 186); border-radius: 2px;">Credenciales incorrectas</p>';
    }
    ?>
    </div>
</body>
</html>