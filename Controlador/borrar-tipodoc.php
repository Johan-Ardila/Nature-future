<?php
require_once 'db.php';

$id = $_GET['id'];
$query = "DELETE FROM tipodocumento WHERE idtipodoc = $id";
mysqli_query($conexion, $query);

header("Location: /proyections/vista/6.php");
exit;
?>