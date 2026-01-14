<?php
require_once 'db.php';

$id = $_GET['id'];
$query = "DELETE FROM `tipoclima` WHERE idtipoclima = $id";
mysqli_query($conexion, $query);

header("Location: /proyections/vista/4.php");
exit;
?>