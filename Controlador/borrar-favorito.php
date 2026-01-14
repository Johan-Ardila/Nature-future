<?php
require_once 'db.php';

$id = $_GET['id'];

// Prepare and execute the query to delete the row
$stmt = $conexion->prepare("DELETE FROM plantasfav WHERE idplantasfav = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

// Check if the deletion was successful
if ($stmt->affected_rows > 0) {
    ?> 
    <script> console.log("Planta favorita eliminada correctamente");</script> 
    <?php  
    header('Location: /proyections/vista/8.php');
    exit;
} else {
    ?> 
    <script> console.log("Error al eliminar planta favorita: ");</script> 
    <?php 
    header('Location: /proyections/vista/8.php');
}

$stmt->close();
?>