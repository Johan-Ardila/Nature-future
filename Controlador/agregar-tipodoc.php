<?php

  $conn = mysqli_connect("localhost","root","","Nature-future");


  if (!$conn) {
    die("Error de conexión: " . mysqli_connect_error());
  }

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $stmt = $conn->prepare("INSERT INTO tipodocumento (descripciontipodoc) VALUES (?)");


    $stmt->bind_param("s", $descripciontipodoc);


    $descripciontipodoc = $_POST["descripciontipodoc"];


    $stmt->execute();

    if ($stmt->affected_rows > 0) {
        header("Location: /proyections/vista/6.php");
    } else {
        echo "Error al agregar registro";
    }
}

$conn->close();
?>