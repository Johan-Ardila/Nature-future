<?php
require_once 'db.php';

$id = $_GET['id'];
$query = "DELETE FROM tipousuario WHERE idtipousuario = $id";
mysqli_query($conexion, $query);

header("Location: /proyections/vista/7.php");
exit;
?>