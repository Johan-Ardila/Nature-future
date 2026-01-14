<?php

  $conn = mysqli_connect("localhost","root","","Nature-future");


  if (!$conn) {
    die("Error de conexión: " . mysqli_connect_error());
  }

   if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $descripciontipousuario = $_POST["descripciontipousuario"];

    $stmt = $conn->prepare("INSERT INTO tipousuario (descripciontipousuario) VALUES (?)");
    $stmt->bind_param("s", $descripciontipousuario);

    if ($stmt->execute()) { 
      ?> 
    <script> console.log("Datos insertados correctamente");</script> 
     <?php  
     header('Location: /proyections/vista/7.php');
     exit;
  } else {
      ?> 
      <script> console.log("Error al insertar datos: ");</script> 
       <?php 
        header('Location: /proyections/vista/7.php');
  }


    $stmt->close();
  }

  $conn->close();
?>