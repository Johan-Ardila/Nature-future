<?php
include("db.php");

$servidor  = "localhost";
$usuario = "root";
$clave = "";
$basededatos = "Nature-future";

$conn = new mysqli($servidor, $usuario, $clave, $basededatos);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$nombre = $_POST['nombre'];
$nombrecientifico = $_POST['nombrecientifico'];
$descripcion = $_POST['descripcion'];
$tipo_planta = $_POST['tipo_planta'];
$tipo_clima = $_POST['tipo_clima'];
$metodosiembra = $_POST['metodosiembra'];
$foto = $_POST['foto'];

// Verificar si el valor idtipoplanta existe en la tabla tiposplanta
$query = "SELECT idtipoplanta FROM tiposplanta WHERE idtipoplanta = '$tipo_planta'";
$result = $conn->query($query);

if ($result->num_rows > 0) {
    // El valor idtipoplanta existe, proceder con la inserción de una nueva fila en la tabla planta
    $sql = "INSERT INTO planta (idtipoplanta, nombre, nombrecientifico, descripcion, idtipoclima, foto, metodosiembra) VALUES ('$tipo_planta','$nombre','$nombrecientifico','$descripcion','$tipo_clima','$foto','$metodosiembra')";
    if ($conn->query($sql) === TRUE) {
        header('Location: /proyections/vista/2.php');
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
} else {
    // El valor idtipoplanta no existe, insertar una nueva fila en la tabla tiposplanta primero
    $query = "INSERT INTO tiposplanta (idtipoplanta, descripciontipoplanta) VALUES (NULL, '$descripciontipoplanta')";
    $conn->query($query);
    
    // Obtener el ID de la fila recién insertada en la tabla tiposplanta
    $idtipoplanta = $conn->insert_id;
    
    // Luego, insertar una nueva fila en la tabla planta
    $sql = "INSERT INTO planta (idtipoplanta, nombre, nombrecientifico, descripcion, idtipoclima, foto, metodosiembra) VALUES ('$idtipoplanta','$nombre','$nombrecientifico','$descripcion','$tipo_clima','$foto','$metodosiembra')";
    if ($conn->query($sql) === TRUE) {
        header('Location: /proyections/vista/2.php');
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

// Close the connection
$conn->close();
?>