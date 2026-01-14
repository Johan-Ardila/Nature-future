<?php 
include ('conex3.php');

	$usuario = $_POST['Usuario']; 
	$TipoDoc = $_POST['TipoDoc'];
	$Tipousua = $_POST['TipoUsua'];
	$Nombre = $_POST['Nombre'];
	$Apellidos = $_POST['Apellido'];
	$clave = $_POST['Email'];
	$Cel = $_POST['Tel'];
	$correo = $_POST['Contraseña'];



$eje = $conexion -> query("UPDATE usuario SET id_usuario='$usuario',
            id_tipodoc='$TipoDoc', 
            nombreUsua='$Nombre', 
            apellidoUsua='$Apellidos', 
            PaswordUsua='$clave', 
            EmailUsua='$correo',
            TelUsua='$Cel', 
            id_TipoUsua='$Tipousua' 
            WHERE id_usuario = $usuario");



if ($eje) {
	echo "<script>
	alert('El registro ha sido Modificado');
	location.href='../Vista/App/User/usuarios.php';
	</script>";
}else{
	echo "<script>
	alert('El registro no pudo ser Modificado');
	location.href='../Vista/App/User/usuarios.php';
	</script>";
}


 ?>