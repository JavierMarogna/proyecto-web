# Pruebas
|#|Casos|Resultados esperados|Resultados obtenidos|
|-|-|-|-|
|1|Alta con todos los campos correctos|Usuario se crea correctamente||
|2|Alta sin nombre|No permite enviar el formulario y muestra un mensaje||
|3|Alta sin contraseña|No permite enviar el formulario y muestra un mensaje||
|4|Alta sin foto de perfil|Usuario se crea con una foto predeterminada||
|5|Login con datos correctos|Ingresa a la pagina principal con una sesion||
|6|Login con datos alterados(datos incorrectos, simbolos, mayusculas donde no van, etc)|Vuelve al loging y no inicia sesion||
|7|Ingresar a las paginas con "guardia.php" sin sesion|No permite ingrasar y lleva al login||
|8|Borrar un usuario con el que se inicio sesion|Borra al usuario de la tabla de usuarios y cierra la sesion||