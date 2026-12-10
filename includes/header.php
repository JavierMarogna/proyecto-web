<?php
$nombre_perfil = $_SESSION["nombre"];
$foto_perfil = $_SESSION["foto"];
$id_perfil = $_SESSION["id"];
?>

<header>
<img src="iconos/icono_pagina.png" alt="" style="height: 100%;">
<div style="width: 80px;">
    <a href="ficha.php?id=<?php echo $id_perfil; ?>">
        <img src=" <?php echo $foto_perfil;?> " alt="Foto" onerror="this.onerror=null; this.src='iconos/perfil.gif'";
        style="width: 70px; height: 70px; border:solid 1px black; border-radius: 50%; margin: 5px;">
    </a>
    <!-- <p>nombre: <?php echo $nombre_perfil;?> </p>-->
</div>
</header>