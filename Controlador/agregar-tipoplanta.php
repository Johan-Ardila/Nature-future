<?php

  $conn = mysqli_connect("localhost","root","","Nature-future");


  if (!$conn) {
    die("Error de conexión: " . mysqli_connect_error());
  }

   if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $descripcion = $_POST["descripcion"];

    $stmt = $conn->prepare("INSERT INTO  tiposplanta ( descripciontipoplanta ) VALUES (?)");
    $stmt->bind_param("s", $descripcion);

    if ($stmt->execute()) { 
      ?> 
    <script> console.log("Datos insertados correctamente");</script> 
     <?php  
     header('Location: /proyections/vista/3.php');
     exit;
  } else {
      ?> 
      <script> console.log("Error al insertar datos: ");</script> 
       <?php 
        header('Location: /proyections/vista/3.php');
  }


    $stmt->close();
  }

  $conn->close();
?>