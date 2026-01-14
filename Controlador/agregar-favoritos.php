<?php

$conn = mysqli_connect("localhost","root","","Nature-future");

if (!$conn) {
  die("Error de conexión: " . mysqli_connect_error());
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $idplanta = $_POST["idplanta"];
    $username = $_POST["username"];
  
    // Verificar si el usuario existe en la tabla usuario
    $stmt = $conn->prepare("SELECT idusuario FROM usuario WHERE name = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $stmt->store_result();
  
    if ($stmt->num_rows > 0) {
      // El usuario existe, obtener el ID del usuario
      $stmt->bind_result($idusuario);
      $stmt->fetch();
  
      // Verificar si la planta ya existe en la tabla plantasfav
      $stmt = $conn->prepare("SELECT * FROM plantasfav WHERE idplanta = ? AND idusuario = ?");
      $stmt->bind_param("ii", $idplanta, $idusuario);
      $stmt->execute();
      $stmt->store_result();
  
      if ($stmt->num_rows > 0) {
        // La planta ya existe, mostrar mensaje de error
          ?>
          <script>
              alert("La planta ya esta en favoritos");
          </script> 
          <?php  
          header('Location: /proyections/vista/8.php');
        exit;
      } else {
        // La planta no existe, insertarla en la tabla plantasfav
        $stmt = $conn->prepare("INSERT INTO plantasfav (idplanta, idusuario) VALUES (?, ?)");
        $stmt->bind_param("ii", $idplanta, $idusuario);
        if ($stmt->execute()) { 
          echo "Planta favorita agregada correctamente";
          header('Location: /proyections/vista/8.php');
          exit;
        } else { 
          error_log("Error al agregar planta favorita");
          header('Location: /proyections/vista/8.php');
          exit;
        }
      }
    } else {
      // El usuario no existe, mostrar mensaje de error
      echo "Error: El usuario no existe";
      header('Location: /proyections/vista/8.php');
      exit;
    }
  
    $stmt->close();
  }
?>